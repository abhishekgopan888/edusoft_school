<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Auth_model extends CI_Model
{

    public $client_service               = "smartschool";
    public $auth_key                     = "schoolAdmin@";
    public $security_authentication_flag = 0;

    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('user_model', 'setting_model', 'student_model'));
    }

    public function check_auth_client()
    {
        $client_service = $this->input->get_request_header('Client-Service', true);
        $auth_key       = $this->input->get_request_header('Auth-Key', true);
        if ($client_service == $this->client_service && $auth_key == $this->auth_key) {
            return true;
        } else {
            return json_output(200, array('status' => 0, 'message' => 'Unauthorized.'));
        }
    }

    public function login($username, $password, $app_key)
    {
        $resultdata = $this->setting_model->getSetting();

        // --- Check staff/admin login first (email + bcrypt password in staff table) ---
        $staff_user = $this->checkStaffLogin($username, $password);
        if ($staff_user) {
            $staff_role = !empty($staff_user->role_name) ? strtolower($staff_user->role_name) : 'admin';
            $token      = $this->getToken();
            $expired_at = date('Y-m-d H:i:s', strtotime('+8760 hours'));
            $this->db->insert('users_authentication', array('users_id' => $staff_user->id, 'token' => $token, 'expired_at' => $expired_at));

            $transport_info = $this->_get_transport_route_details($staff_user, null);

            return array(
                'status'        => 1,
                'message'       => 'Successfully login.',
                'id'            => $staff_user->id,
                'token'         => $token,
                'role'          => $staff_role,
                'bus_id'        => $transport_info['bus_id'],
                'bus_number'    => $transport_info['bus_number'],
                'route_id'      => $transport_info['route_id'],
                'route_details' => $transport_info['route_details'],
                'record'        => array(
                    'id'         => $staff_user->id,
                    'name'       => $staff_user->name,
                    'email'      => $staff_user->email,
                    'role'       => $staff_role,
                    'bus_id'     => $transport_info['bus_id'],
                    'bus_number' => $transport_info['bus_number'],
                    'route_id'   => $transport_info['route_id'],
                ),
            );
        }

        // --- Fall back to student/parent login ---
        if ($resultdata->student_panel_login) {
            $q = $this->checkLogin($username, $password);
        } else {
            return array('status' => 0, 'message' => 'Your account is suspended');
        }

        if (empty($q)) {
            return array('status' => 0, 'message' => 'Invalid Username or Password');
        } else {

            if ($q->is_active == "yes") {
                if ($q->role == "student") {

                    $result = $this->user_model->read_user_information($q->id);

                    if ($result != false) {

                        $setting_result = $this->setting_model->get();

                        if ($result->currency_id == 0) {
                            $currency_symbol    = $setting_result[0]['currency_symbol'];
                            $currency           = $setting_result[0]['currency'];
                            $currency_short_name           = $setting_result[0]['short_name'];
                             
                        } else {
                             
                            $currencyarray = $this->user_model->getstudentcurrentcurrency($result->user_id);
                            $currency               = $currencyarray[0]->id;
                            $currency_symbol        = $currencyarray[0]->symbol;
                            $currency_short_name        = $currencyarray[0]->short_name;
                        }
                        
                        if ($result->lang_id == 0) {
                            $lang_id    = $setting_result[0]['lang_id'];
                            $language   = $setting_result[0]['language'];
                            $short_code = $setting_result[0]['short_code'];
                        } else {
                            $lang_id    = $result->lang_id;
                            $curentlang = $this->user_model->getstudentcurrentlanguage($result->user_id);
                            $language   = $curentlang[0]->language;
                            $short_code = $curentlang[0]->short_code;
                        }

                        if ($result->role == "student") {

                            $last_login = date('Y-m-d H:i:s');
                            $token      = $this->getToken();
                            $expired_at = date("Y-m-d H:i:s", strtotime('+8760 hours'));
                            $this->db->trans_start();
                            $this->db->insert('users_authentication', array('users_id' => $q->id, 'token' => $token, 'expired_at' => $expired_at));

                            $updateData = array(
                                'app_key' => $app_key,
                            );

                            $this->db->where('id', $result->user_id);
                            $this->db->update('students', $updateData);
                            $fullname = getFullName($result->firstname, $result->middlename, $result->lastname, $setting_result[0]['middlename'], $setting_result[0]['lastname']);

                            if (empty($fullname)) {$fullname = '';}

                            $session_data = array(
                                'id'              => $result->id,
                                'student_id'      => $result->user_id,
                                'admission_no'    => $result->admission_no,
                                'role'            => $result->role,
                                'mobileno'        => $result->mobileno,
                                'email'           => $result->email,
                                'username'        => $fullname,
                                'class'           => $result->class,
                                'section'         => $result->section,
                                'date_format'     => $setting_result[0]['date_format'],
                                'currency_symbol' => $currency_symbol,
                                'currency_short_name'      => $currency_short_name,
                                'currency_id'     => $currency,                                
                                'timezone'        => $setting_result[0]['timezone'],
                                'sch_name'        => $setting_result[0]['name'],
                                'language'        => array('lang_id' => $lang_id, 'language' => $language, 'short_code' => $short_code),
                                'is_rtl'          => $setting_result[0]['is_rtl'],
                                'theme'           => $setting_result[0]['theme'],
                                'image'           => $result->image,
                                'student_session_id'           => $result->student_session_id,
                                'start_week'      => $setting_result[0]['start_week'],
                                'superadmin_restriction'      => $setting_result[0]['superadmin_restriction'],
                            );
                            $this->session->set_userdata('student', $session_data);
                            if ($this->db->trans_status() === false) {
                                $this->db->trans_rollback();

                                return array('status' => 0, 'message' => 'Internal server error.');
                            } else {
                                $this->db->trans_commit();
                                $transport_info = $this->_get_transport_route_details(null, $result->student_session_id);
                                $session_data['bus_id']     = $transport_info['bus_id'];
                                $session_data['bus_number'] = $transport_info['bus_number'];
                                $session_data['route_id']   = $transport_info['route_id'];
                                return array(
                                    'status'        => 1,
                                    'message'       => 'Successfully login.',
                                    'id'            => $q->id,
                                    'token'         => $token,
                                    'role'          => $q->role,
                                    'bus_id'        => $transport_info['bus_id'],
                                    'bus_number'    => $transport_info['bus_number'],
                                    'route_id'      => $transport_info['route_id'],
                                    'route_details' => $transport_info['route_details'],
                                    'record'        => $session_data
                                );
                            }
                        }
                    } else {
                        return array('status' => 0, 'message' => 'Your account is suspended');
                    }
                } else if ($q->role == "parent") {
                    $login_post = array(
                        'username' => $username,
                        'password' => $password,
                    );                  
                    
                        $resultdata    = $this->setting_model->getSetting();                    
         
                        if ($resultdata->parent_panel_login) {
                            $result = $this->user_model->checkLoginParent($login_post);
                        } else {
                            $result = false;
                        }                   
                    
                    if ($result != false) {
                        
                        
                    $curentlang = $this->user_model->getstudentcurrentlanguage($result->id);
                    $setting_result = $this->setting_model->get();

                    if (empty($curentlang)) {
                        $lang_id    = $setting_result[0]['lang_id'];
                        $language   = $setting_result[0]['language'];
                        $short_code = $setting_result[0]['short_code'];
                    } else {
                        $lang_id    = $curentlang[0]->lang_id;
                        $language   = $curentlang[0]->language;
                        $short_code = $curentlang[0]->short_code;
                    }

                    if ($result->role == "parent") {                        

                        $last_login = date('Y-m-d H:i:s');
                        $token      = $this->getToken();
                        $expired_at = date("Y-m-d H:i:s", strtotime('+8760 hours'));

                        $this->db->insert('users_authentication', array('users_id' => $q->id, 'token' => $token, 'expired_at' => $expired_at));

                        if ($result->guardian_relation == "Father") {
                            $image = $result->father_pic;
                        } else if ($result->guardian_relation == "Mother") {
                            $image = $result->mother_pic;
                        } else {
                            $image = $result->guardian_pic;
                        }

                        $guardian_name = $result->guardian_name;
                        if (empty($guardian_name)) {$guardian_name = '';}

                        $session_data = array(
                            'id'              => $result->id,
                            'role'            => $result->role,
                            'username'        => $guardian_name,
                            'student_session_id'           => $result->student_session_id,
                            'date_format'     => $setting_result[0]['date_format'],
                            'timezone'        => $setting_result[0]['timezone'],
                            'sch_name'        => $setting_result[0]['name'],
                            'currency_symbol' => $setting_result[0]['currency_symbol'],
                            'currency_short_name' => $setting_result[0]['currency_short_name'],                        
                            'language'        => array('lang_id' => $lang_id, 'language' => $language, 'short_code' => $short_code),
                            'is_rtl'          => $setting_result[0]['is_rtl'],
                            'theme'           => $setting_result[0]['theme'],
                            'image'           => $image,
                            'start_week'      => $setting_result[0]['start_week'],
                            'superadmin_restriction'      => $setting_result[0]['superadmin_restriction'],
                        );

                        $user_id        = ($result->id);
                        $students_array = $this->student_model->read_siblings_students($user_id);
                        $child_student  = array();
                        $update_student = array();
                        foreach ($students_array as $std_key => $std_val) {
                            $child = array(
                                'student_id' => $std_val->id,
                                'class'      => $std_val->class,
                                'section'    => $std_val->section,
                                'class_id'   => $std_val->class_id,
                                'section_id' => $std_val->section_id,
                                'name'       => $std_val->firstname . " " . $std_val->lastname,
                                'image'      => $std_val->image,
                                'student_session_id'      => $std_val->student_session_id,
								'admission_no'      => $std_val->admission_no,
                            );
                            $child_student[] = $child;
                            $stds            = array(
                                'id'             => $std_val->id,
                                'parent_app_key' => $app_key,
                            );
                            $update_student[] = $stds;
                        }
                        if (!empty($update_student)) {
                            $this->db->update_batch('students', $update_student, 'id');
                        }

                        $session_data['parent_childs'] = $child_student;
                        $this->session->set_userdata('student', $session_data);

                        $first_ss_id = !empty($child_student[0]['student_session_id']) ? $child_student[0]['student_session_id'] : $result->student_session_id;
                        $transport_info = $this->_get_transport_route_details(null, $first_ss_id);
                        $session_data['bus_id']     = $transport_info['bus_id'];
                        $session_data['bus_number'] = $transport_info['bus_number'];
                        $session_data['route_id']   = $transport_info['route_id'];

                        return array(
                            'status'        => 1,
                            'message'       => 'Successfully login.',
                            'id'            => $q->id,
                            'token'         => $token,
                            'role'          => $q->role,
                            'bus_id'        => $transport_info['bus_id'],
                            'bus_number'    => $transport_info['bus_number'],
                            'route_id'      => $transport_info['route_id'],
                            'route_details' => $transport_info['route_details'],
                            'record'        => $session_data
                        );
                        
                    }else{
                        return array('status' => 0, 'message' => 'Invalid Username or Password');
                    }
                    
                    }else{
                        return array('status' => 0, 'message' => 'Your account is suspended');
                    }                    
                    
                }
            } else {
                return array('status' => '0', 'message' => 'Your account is disabled please contact to administrator');
            }
        }
    }

    /**
     * Check login for staff / admin users.
     * The staff table stores email + bcrypt password directly.
     * NOTE: The password column may contain two hashes concatenated (120 chars).
     * password_verify() needs only the first 60 chars (a single bcrypt hash).
     */
    public function checkStaffLogin($username, $password)
    {
        $this->db->select('staff.id, staff.name, staff.email, staff.password, roles.name as role_name, roles.id as role_id');
        $this->db->from('staff');
        $this->db->join('staff_roles', 'staff_roles.staff_id = staff.id', 'left');
        $this->db->join('roles', 'roles.id = staff_roles.role_id', 'left');
        $this->db->where('staff.email', $username);
        $this->db->where('staff.is_active', 1);
        $this->db->limit(1);
        $query = $this->db->get();

        if ($query === false) {
            return false;
        }

        if ($query->num_rows() == 1) {
            $staff = $query->row();
            // Take only the first 60 chars in case of double-concatenated hash
            $hash = substr($staff->password, 0, 60);
            if (password_verify($password, $hash)) {
                return $staff;
            }
        }
        return false;
    }

    public function checkLogin($username, $password)
    {
        $resultdata    = $this->setting_model->get();
        $student_login = json_decode($resultdata[0]['student_login']);
        $parent_login  = json_decode($resultdata[0]['parent_login']);
        
        $this->db->select('users.id as id, username, password,role,users.is_active as is_active,lang_id');
        $this->db->from('users');
        $this->db->join('students', 'students.id = users.user_id');
        $this->db->where('password', $password);
        
        $this->db->group_start();        
        $this->db->where('username', $username); 
        
        if(!empty($student_login)){
            if (in_array("admission_no", $student_login)) {
                $this->db->or_where('students.admission_no', $username);
            }
            if (in_array("mobile_number", $student_login)) {
                $this->db->or_where('students.mobileno', $username);
            }
            if (in_array("email", $student_login)) {
                $this->db->or_where('students.email', $username);
            }
        }
        
        $this->db->group_end();
        
        $this->db->limit(1);
        $query = $this->db->get();

        if ($query->num_rows() == 1) {
            return $query->row();
        } else {

            $this->db->select('users.id as id, username, password,role,users.is_active as is_active,lang_id');
            $this->db->from('users');
            $this->db->join('students', 'students.parent_id = users.id');
            $this->db->where('password', $password);                       
            
            $this->db->group_start();            
            $this->db->where('username', $username); 
            
            if(!empty($parent_login)){
                if (in_array("mobile_number", $parent_login)) {
                    $this->db->or_where('students.guardian_phone', $username);
                }
                if (in_array("email", $parent_login)) {
                    $this->db->or_where('students.guardian_email', $username);
                }
            }
            
            $this->db->group_end();
            
            $this->db->limit(1);
            $query = $this->db->get();
            if ($query->num_rows() == 1) {
                return $query->row();
            } else {
                return false;
            }
        }
    }

    public function getToken($randomIdLength = 10)
    {
        $token = '';
        do {
            $bytes = rand(1, $randomIdLength);
            $token .= str_replace(
                ['.', '/', '='], '', base64_encode($bytes)
            );
        } while (strlen($token) < $randomIdLength);
        return $token;
    }

    public function logout($deviceToken)
    {
        $users_id = $this->input->get_request_header('User-ID', true);
        $token    = $this->input->get_request_header('Authorization', true);
        $this->session->unset_userdata('student');
        $this->session->sess_destroy();
        $this->db->where('app_key', $deviceToken)->update('students', array('app_key' => null));
        $this->db->where('users_id', $users_id)->where('token', $token)->delete('users_authentication');
        return array('status' => 200, 'message' => 'Successfully logout.');
    }

    public function auth()
    {
        if ($this->security_authentication_flag) {
            $users_id = $this->input->get_request_header('User-ID', true);
            $token    = $this->input->get_request_header('Authorization', true);
            $q        = $this->db->select('expired_at')->from('users_authentication')->where('users_id', $users_id)->where('token', $token)->get()->row();
            if ($q == "") {
                return json_output(401, array('status' => 401, 'message' => 'Unauthorized.'));
            } else {
                if ($q->expired_at < date('Y-m-d H:i:s')) {
                    return json_output(401, array('status' => 401, 'message' => 'Your session has been expired.'));
                } else {
                    $updated_at = date('Y-m-d H:i:s');
                    $expired_at = date("Y-m-d H:i:s", strtotime('+8760 hours'));
                    $this->db->where('users_id', $users_id)->where('token', $token)->update('users_authentication', array('expired_at' => $expired_at, 'updated_at' => $updated_at));
                    return array('status' => 200, 'message' => 'Authorized.');
                }
            }
        } else {
            return array('status' => 200, 'message' => 'Authorized.');
        }
    }

    private function _get_transport_route_details($staff_user = null, $student_session_id = null)
    {
        $assigned_bus_id     = null;
        $assigned_bus_number = null;
        $assigned_route_id   = null;

        // 1. Resolve assigned bus_id & route_id for student/parent
        if (!empty($student_session_id) && $this->db->table_exists('student_session')) {
            $ss = $this->db->select('vr.vehicle_id, vr.route_id, v.vehicle_no, rpp.transport_route_id')
                ->from('student_session ss')
                ->join('vehicle_routes vr', 'vr.id = ss.vehroute_id', 'left')
                ->join('vehicles v', 'v.id = vr.vehicle_id', 'left')
                ->join('route_pickup_point rpp', 'rpp.id = ss.route_pickup_point_id', 'left')
                ->where('ss.id', (int)$student_session_id)
                ->get()->row_array();
            if ($ss) {
                $assigned_bus_id     = !empty($ss['vehicle_id']) ? (int)$ss['vehicle_id'] : null;
                $assigned_bus_number = !empty($ss['vehicle_no']) ? $ss['vehicle_no'] : null;
                $assigned_route_id   = !empty($ss['route_id']) ? (int)$ss['route_id'] : (!empty($ss['transport_route_id']) ? (int)$ss['transport_route_id'] : null);
            }
        }

        // 2. Resolve assigned bus_id & route_id for staff (driver / attender)
        $role = '';
        $matched_driver_id = null;
        $matched_attender_ids = [];

        if ($staff_user !== null) {
            $role = !empty($staff_user->role_name) ? strtolower($staff_user->role_name) : '';
            $name = !empty($staff_user->name) ? trim($staff_user->name) : '';
            $first_name = $name !== '' ? explode(' ', $name)[0] : '';

            if ($role === 'driver' && $this->db->table_exists('drivers')) {
                $this->db->select('id')->from('drivers');
                if (!empty($name)) {
                    $this->db->group_start()
                        ->like('driver_name', $name)
                        ->or_like('driver_name', $first_name)
                        ->group_end();
                }
                $drv = $this->db->limit(1)->get()->row_array();
                if ($drv) {
                    $matched_driver_id = (int)$drv['id'];
                    if ($this->db->table_exists('vehicle_routes')) {
                        $vr = $this->db->select('vr.vehicle_id, vr.route_id, v.vehicle_no')
                            ->from('vehicle_routes vr')
                            ->join('vehicles v', 'v.id = vr.vehicle_id', 'left')
                            ->group_start()
                                ->where('vr.driver_id', $matched_driver_id)
                                ->or_where('v.driver_id', $matched_driver_id)
                            ->group_end()
                            ->limit(1)->get()->row_array();
                        if ($vr) {
                            $assigned_bus_id     = !empty($vr['vehicle_id']) ? (int)$vr['vehicle_id'] : null;
                            $assigned_bus_number = !empty($vr['vehicle_no']) ? $vr['vehicle_no'] : null;
                            $assigned_route_id   = !empty($vr['route_id']) ? (int)$vr['route_id'] : null;
                        }
                    }
                }
            } elseif ($role === 'attender' && $this->db->table_exists('attenders')) {
                $this->db->select('id')->from('attenders');
                $this->db->group_start();
                if (!empty($name)) {
                    $this->db->like('attender_name', $name);
                    if (!empty($first_name) && $first_name !== $name) {
                        $this->db->or_like('attender_name', $first_name);
                    }
                }
                if (!empty($staff_user->id)) {
                    $this->db->or_where('note', 'Staff ID: ' . (int)$staff_user->id);
                }
                $this->db->group_end();
                $att_rows = $this->db->get()->result_array();
                foreach ($att_rows as $ar) {
                    $matched_attender_ids[] = (int)$ar['id'];
                }
                if (!empty($matched_attender_ids) && $this->db->table_exists('vehicle_routes')) {
                    $vr = $this->db->select('vr.vehicle_id, vr.route_id, v.vehicle_no')
                        ->from('vehicle_routes vr')
                        ->join('vehicles v', 'v.id = vr.vehicle_id', 'left')
                        ->where_in('vr.attender_id', $matched_attender_ids)
                        ->limit(1)->get()->row_array();
                    if ($vr) {
                        $assigned_bus_id     = !empty($vr['vehicle_id']) ? (int)$vr['vehicle_id'] : null;
                        $assigned_bus_number = !empty($vr['vehicle_no']) ? $vr['vehicle_no'] : null;
                        $assigned_route_id   = !empty($vr['route_id']) ? (int)$vr['route_id'] : null;
                    }
                }
            }
        }

        // 3. Fetch only matching route details with bus, driver, attender, and stops
        $route_details = [];
        $should_query_routes = true;
        if ($role === 'attender' && empty($matched_attender_ids)) {
            $should_query_routes = false;
        } elseif ($role === 'driver' && empty($matched_driver_id)) {
            $should_query_routes = false;
        } elseif (!empty($student_session_id) && empty($assigned_route_id)) {
            $should_query_routes = false;
        }

        if ($should_query_routes && $this->db->table_exists('transport_route')) {
            $stops_by_route = [];
            if ($this->db->table_exists('route_pickup_point')) {
                $has_point_type   = $this->db->field_exists('point_type', 'route_pickup_point');
                $has_order_number = $this->db->field_exists('order_number', 'route_pickup_point');
                $has_latitude     = $this->db->table_exists('pickup_point') && $this->db->field_exists('latitude', 'pickup_point');
                $has_longitude    = $this->db->table_exists('pickup_point') && $this->db->field_exists('longitude', 'pickup_point');

                $select_cols = 'rpp.id as route_pickup_point_id, rpp.transport_route_id, rpp.pickup_point_id, pp.name as pickup_point_name, rpp.pickup_time, rpp.fees, rpp.destination_distance';
                $select_cols .= $has_order_number ? ', rpp.order_number' : ', 1 as order_number';
                $select_cols .= $has_point_type ? ', rpp.point_type' : ', "stop" as point_type';
                $select_cols .= $has_latitude ? ', pp.latitude' : ', NULL as latitude';
                $select_cols .= $has_longitude ? ', pp.longitude' : ', NULL as longitude';

                $this->db->select($select_cols)
                    ->from('route_pickup_point rpp')
                    ->join('pickup_point pp', 'pp.id = rpp.pickup_point_id', 'left')
                    ->order_by('rpp.transport_route_id', 'ASC');
                if ($has_order_number) {
                    $this->db->order_by('rpp.order_number', 'ASC');
                } else {
                    $this->db->order_by('rpp.id', 'ASC');
                }
                $stops_raw = $this->db->get()->result_array();
                foreach ($stops_raw as $sp) {
                    $tr_id = (int)$sp['transport_route_id'];
                    $stops_by_route[$tr_id][] = [
                        'route_pickup_point_id' => (int)$sp['route_pickup_point_id'],
                        'pickup_point_id'       => !empty($sp['pickup_point_id']) ? (int)$sp['pickup_point_id'] : null,
                        'pickup_point_name'     => (string)$sp['pickup_point_name'],
                        'pickup_time'           => (string)$sp['pickup_time'],
                        'fees'                  => $sp['fees'],
                        'destination_distance'  => $sp['destination_distance'],
                        'order_number'          => !empty($sp['order_number']) ? (int)$sp['order_number'] : 1,
                        'point_type'            => !empty($sp['point_type']) ? $sp['point_type'] : 'stop',
                        'latitude'              => $sp['latitude'],
                        'longitude'             => $sp['longitude']
                    ];
                }
            }

            $this->db->select('
                tr.id as route_id,
                tr.route_title,
                tr.note,
                tr.is_active,
                vr.vehicle_id as bus_id,
                v.vehicle_no as bus_number,
                v.vehicle_model,
                v.max_seating_capacity,
                COALESCE(vr.driver_id, v.driver_id) as driver_id,
                COALESCE(d_vr.driver_name, d_v.driver_name) as driver_name,
                COALESCE(d_vr.contact, d_v.contact) as driver_contact,
                vr.attender_id,
                att.attender_name
            ')
            ->from('transport_route tr')
            ->join('vehicle_routes vr', 'vr.route_id = tr.id', 'left')
            ->join('vehicles v', 'v.id = vr.vehicle_id', 'left')
            ->join('drivers d_vr', 'd_vr.id = vr.driver_id', 'left')
            ->join('drivers d_v', 'd_v.id = v.driver_id', 'left')
            ->join('attenders att', 'att.id = vr.attender_id', 'left');

            if ($role === 'attender' && !empty($matched_attender_ids)) {
                $this->db->where_in('vr.attender_id', $matched_attender_ids);
            } elseif ($role === 'driver' && !empty($matched_driver_id)) {
                $this->db->group_start()
                    ->where('vr.driver_id', $matched_driver_id)
                    ->or_where('v.driver_id', $matched_driver_id)
                    ->group_end();
            } elseif (!empty($assigned_route_id)) {
                $this->db->where('tr.id', $assigned_route_id);
            }

            $routes_raw = $this->db->order_by('tr.id', 'ASC')->get()->result_array();

            foreach ($routes_raw as $r) {
                $rid = (int)$r['route_id'];
                $route_details[] = [
                    'route_id'             => $rid,
                    'route_title'          => (string)$r['route_title'],
                    'note'                 => $r['note'],
                    'is_active'            => $r['is_active'],
                    'bus_id'               => !empty($r['bus_id']) ? (int)$r['bus_id'] : null,
                    'bus_number'           => $r['bus_number'],
                    'vehicle_model'        => $r['vehicle_model'],
                    'max_seating_capacity' => $r['max_seating_capacity'],
                    'driver_id'            => !empty($r['driver_id']) ? (int)$r['driver_id'] : null,
                    'driver_name'          => $r['driver_name'],
                    'driver_contact'       => $r['driver_contact'],
                    'attender_id'          => !empty($r['attender_id']) ? (int)$r['attender_id'] : null,
                    'attender_name'        => $r['attender_name'],
                    'stops'                => isset($stops_by_route[$rid]) ? $stops_by_route[$rid] : []
                ];
            }
        }

        return [
            'bus_id'        => $assigned_bus_id,
            'bus_number'    => $assigned_bus_number,
            'route_id'      => $assigned_route_id,
            'route_details' => $route_details
        ];
    }

}
