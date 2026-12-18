<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Studentdetails API Controller
 * API Key: student-details-api-secret-key-2026
 */
class Studentdetails extends CI_Controller
{
    private $valid_keys = [
        'student-details-api-secret-key-2026',
        'miki-external-secret-key-2024',
        'system-admin-api-key-2026'
    ];

    private function _check_auth()
    {
        $api_key = $this->input->get_request_header('X-API-Key', true);
        if (empty($api_key)) {
            $api_key = $this->input->get('api_key');
        }
        if (empty($api_key)) {
            $api_key = $this->input->get('X-API-Key');
        }
        if (empty($api_key)) {
            $auth = $this->input->get_request_header('Authorization', true);
            if ($auth && preg_match('/Bearer\s+(.*)$/i', $auth, $m)) {
                $api_key = trim($m[1]);
            }
        }
        if (empty($api_key) && isset($_SERVER['HTTP_X_API_KEY'])) {
            $api_key = $_SERVER['HTTP_X_API_KEY'];
        }

        if (!empty($api_key) && in_array($api_key, $this->valid_keys)) {
            return true;
        }
        if (!empty($api_key)) {
            $session = $this->db->select('expired_at')->from('users_authentication')->where('token', $api_key)->get()->row();
            if ($session && $session->expired_at >= date('Y-m-d H:i:s')) {
                return true;
            }
        }
        $this->output->set_status_header(401)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Unauthorized - Invalid or missing X-API-Key']));
        exit;
    }

    private function _success($message, $data = [], $code = 200)
    {
        $payload = ['status' => 'success', 'message' => $message];
        if (!empty($data) || is_array($data)) {
            $payload['data'] = $data;
        }
        $this->output->set_status_header($code)->set_content_type('application/json')
            ->set_output(json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    private function _error($message, $code = 400)
    {
        $this->output->set_status_header($code)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => $message]));
    }

    public function index()
    {
        $this->_check_auth();
        $class_id = $this->input->get('class_id');
        $section_id = $this->input->get('section_id');
        $limit = $this->input->get('limit') ? (int) $this->input->get('limit') : 100;

        $this->db->select('students.id, students.admission_no, students.roll_no, students.firstname, students.lastname, students.gender, students.dob, students.mobileno, students.email, students.current_address, students.guardian_name, students.guardian_phone, COALESCE(NULLIF(students.boarding_status, ""), "Pending") as boarding_status, classes.class, sections.section')
            ->from('students')
            ->join('student_session', 'student_session.student_id = students.id', 'left')
            ->join('classes', 'classes.id = student_session.class_id', 'left')
            ->join('sections', 'sections.id = student_session.section_id', 'left')
            ->where('students.is_active', 'yes');
        if (!empty($class_id))
            $this->db->where('student_session.class_id', $class_id);
        if (!empty($section_id))
            $this->db->where('student_session.section_id', $section_id);
        $this->db->group_by('students.id');

        $students = $this->db->limit($limit)->get()->result_array();

        // Sync today's latest boarding_point status so Boarded -> Dropped always reflects immediately
        $bp_today = [];
        if ($this->db->table_exists('boarding_point')) {
            $bp_rows = $this->db->select('studentid, status, timestamp')
                ->from('boarding_point')
                ->where('DATE(timestamp)', date('Y-m-d'))
                ->order_by('id', 'DESC')
                ->get()->result_array();
            foreach ($bp_rows as $bp) {
                $bp_sid = (int)$bp['studentid'];
                if (!isset($bp_today[$bp_sid]) && !empty($bp['status'])) {
                    $st_l = strtolower(trim($bp['status']));
                    if (in_array($st_l, ['dropped', 'deboarded', 'drop'], true)) {
                        $bp_today[$bp_sid] = 'Dropped';
                    } elseif (in_array($st_l, ['boarded', 'board'], true)) {
                        $bp_today[$bp_sid] = 'Boarded';
                    } elseif ($st_l === 'pending') {
                        $bp_today[$bp_sid] = 'Pending';
                    }
                }
            }
        }

        $summary = [
            'total'   => count($students),
            'boarded' => 0,
            'dropped' => 0,
            'pending' => 0,
        ];

        foreach ($students as &$s) {
            $sid = (int)$s['id'];
            if (isset($bp_today[$sid])) {
                $s['boarding_status'] = $bp_today[$sid];
            } else {
                $st_l = strtolower(trim((string)$s['boarding_status']));
                if (in_array($st_l, ['dropped', 'deboarded', 'drop'], true)) {
                    $s['boarding_status'] = 'Dropped';
                } elseif (in_array($st_l, ['boarded', 'board'], true)) {
                    $s['boarding_status'] = 'Boarded';
                } else {
                    $s['boarding_status'] = 'Pending';
                }
            }

            if ($s['boarding_status'] === 'Boarded') {
                $summary['boarded']++;
            } elseif ($s['boarding_status'] === 'Dropped') {
                $summary['dropped']++;
            } else {
                $summary['pending']++;
            }

            $s['full_name'] = trim($s['firstname'] . ' ' . $s['lastname']);
            $s['phone_number'] = !empty($s['mobileno']) ? $s['mobileno'] : '';
            $s['address'] = $s['current_address'];
            $s['grade'] = !empty($s['class']) ? ('Grade ' . $s['class'] . ($s['section'] ? ' ' . $s['section'] : '')) : '';
            unset($s['status']);
        }
        unset($s);

        $payload = [
            'message' => 'Students list retrieved successfully',
            'data' => [
                'summary' => $summary,
                'students' => $students
            ]
        ];

        $this->output
            ->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    public function details()
    {
        $parent_phone = $this->input->get('parent_phone') ?: $this->input->get('phone');
        $id = $this->input->get('id') ?: $this->input->get('student_id');

        if (empty($parent_phone)) {
            $this->_check_auth();
            if (empty($id)) {
                $this->_error('Student ID is required', 400);
                return;
            }
        }

        $query = $this->db->select('students.*, COALESCE(NULLIF(students.boarding_status, ""), "Pending") as boarding_status, classes.class, sections.section')
            ->from('students')
            ->join('student_session', 'student_session.student_id = students.id', 'left')
            ->join('classes', 'classes.id = student_session.class_id', 'left')
            ->join('sections', 'sections.id = student_session.section_id', 'left');

        if (!empty($id)) {
            $query->group_start()
                ->where('students.id', $id)
                ->or_where('students.admission_no', $id)
                ->or_where('students.roll_no', $id)
                ->group_end();
        }

        if (!empty($parent_phone)) {
            $clean_phone = preg_replace('/\D/', '', $parent_phone);
            $query->group_start()
                ->where('students.guardian_phone', $parent_phone)
                ->or_where('students.father_phone', $parent_phone)
                ->or_where('students.mother_phone', $parent_phone)
                ->or_where('students.mobileno', $parent_phone);
            if (!empty($clean_phone) && strlen($clean_phone) >= 10) {
                $last10 = substr($clean_phone, -10);
                $query->or_like('students.guardian_phone', $last10)
                    ->or_like('students.father_phone', $last10)
                    ->or_like('students.mother_phone', $last10)
                    ->or_like('students.mobileno', $last10);
            }
            $query->group_end();
        }

        $student = $query->get()->row_array();
        if (!$student) {
            $this->_error('Student not found', 404);
            return;
        }

        $student['full_name'] = trim($student['firstname'] . ' ' . $student['lastname']);
        $student['phone_number'] = !empty($student['mobileno']) ? $student['mobileno'] : '';
        $student['address'] = $student['current_address'];
        $student['grade'] = !empty($student['class']) ? ('Grade ' . $student['class'] . ($student['section'] ? ' ' . $student['section'] : '')) : '';

        $this->_success('Student details retrieved successfully', $student);
    }

    public function status()
    {
        $this->_check_auth();
        $json_input = json_decode(file_get_contents('php://input'), true);
        $input = is_array($json_input) && !empty($json_input) ? $json_input : ($this->input->post() ?: $this->input->get());
        if (!is_array($input)) {
            $input = [];
        }

        $student_id = trim((string)($input['student_id'] ?? $this->input->get('student_id') ?? $input['id'] ?? $this->input->get('id') ?? ''));
        $action = trim((string)($input['action'] ?? $this->input->get('action') ?? ''));
        $boarding_status = trim((string)($input['boarding_status'] ?? $this->input->get('boarding_status') ?? $input['status'] ?? $this->input->get('status') ?? ''));

        if (empty($student_id)) {
            $this->_error('student_id parameter is required', 400);
            return;
        }

        $action_norm = strtolower(preg_replace('/[\s_-]+/', ' ', $action));
        $status_norm = strtolower(preg_replace('/[\s_-]+/', ' ', $boarding_status));

        $new_status = '';
        if (in_array($action_norm, ['mark boarded', 'mark as boarded', 'boarded', 'board'], true) || in_array($status_norm, ['boarded', 'board'], true)) {
            $new_status = 'Boarded';
        } elseif (in_array($action_norm, ['mark dropped', 'mark as drop', 'mark as dropped', 'mark drop', 'dropped', 'drop', 'deboarded'], true) || in_array($status_norm, ['dropped', 'drop', 'deboarded'], true)) {
            $new_status = 'Dropped';
        } elseif (in_array($action_norm, ['mark pending', 'mark as pending', 'pending'], true) || in_array($status_norm, ['pending'], true)) {
            $new_status = 'Pending';
        } else {
            $this->_error('Invalid action or status. Allowed values: Boarded, Dropped (Mark as Drop), Pending', 400);
            return;
        }

        $student = $this->db->group_start()
            ->where('id', $student_id)
            ->or_where('admission_no', $student_id)
            ->or_where('roll_no', $student_id)
            ->group_end()
            ->get('students')->row_array();

        if (!$student) {
            $this->_error('Student not found. Please provide a valid student_id (e.g. 803, 804, 829 or Admission No)', 404);
            return;
        }

        if (!$this->db->field_exists('boarding_status', 'students')) {
            @$this->db->query("ALTER TABLE `students` ADD `boarding_status` VARCHAR(30) NULL DEFAULT 'Pending'");
        }
        if ($this->db->field_exists('boarding_status', 'students')) {
            $this->db->where('id', $student['id'])->update('students', ['boarding_status' => $new_status]);
        }

        // Also record event in boarding_point so timelines, boardingpoint, and dashboard stay in sync
        if ($this->db->table_exists('boarding_point')) {
            $busid = 0;
            $attenderid = 0;
            if ($this->db->table_exists('student_session') && $this->db->table_exists('vehicle_routes')) {
                $vr = $this->db->select('vr.vehicle_id, vr.attender_id')
                    ->from('student_session ss')
                    ->join('vehicle_routes vr', 'vr.id = ss.vehroute_id', 'left')
                    ->where('ss.student_id', $student['id'])
                    ->order_by('ss.id', 'DESC')
                    ->limit(1)
                    ->get()->row_array();
                if ($vr) {
                    $busid = !empty($vr['vehicle_id']) ? (int)$vr['vehicle_id'] : 0;
                    $attenderid = !empty($vr['attender_id']) ? (int)$vr['attender_id'] : 0;
                }
            }

            $this->db->insert('boarding_point', [
                'studentid'  => (int)$student['id'],
                'busid'      => $busid,
                'attenderid' => $attenderid,
                'status'     => strtolower($new_status),
                'timestamp'  => date('Y-m-d H:i:s')
            ]);
        }

        $this->_success('Student boarding status updated successfully', [
            'student_id' => (int) $student['id'],
            'admission_no' => $student['admission_no'],
            'student_name' => trim($student['firstname'] . ' ' . $student['lastname']),
            'phone_number' => !empty($student['mobileno']) ? $student['mobileno'] : '',
            'mobileno' => !empty($student['mobileno']) ? $student['mobileno'] : '',
            'boarding_status' => $new_status,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function search()
    {
        $this->_check_auth();
        $input = json_decode(file_get_contents('php://input'), true) ?: $this->input->post();
        $search_text = isset($input['search_text']) ? trim($input['search_text']) : '';
        if (empty($search_text)) {
            $this->_error('search_text parameter is required', 400);
            return;
        }

        $results = $this->db->select('students.id, students.admission_no, students.roll_no, students.firstname, students.lastname, students.mobileno, students.guardian_name, COALESCE(NULLIF(students.boarding_status, ""), "Pending") as boarding_status, classes.class, sections.section')
            ->from('students')
            ->join('student_session', 'student_session.student_id = students.id', 'left')
            ->join('classes', 'classes.id = student_session.class_id', 'left')
            ->join('sections', 'sections.id = student_session.section_id', 'left')
            ->where('students.is_active', 'yes')
            ->group_start()
            ->like('students.firstname', $search_text)
            ->or_like('students.lastname', $search_text)
            ->or_like('students.admission_no', $search_text)
            ->or_like('students.roll_no', $search_text)
            ->group_end()
            ->limit(50)->get()->result_array();

        foreach ($results as &$s) {
            $s['full_name'] = trim($s['firstname'] . ' ' . $s['lastname']);
            $s['phone_number'] = !empty($s['mobileno']) ? $s['mobileno'] : '';
            $s['grade'] = !empty($s['class']) ? ('Grade ' . $s['class'] . ($s['section'] ? ' ' . $s['section'] : '')) : '';
        }

        $this->_success('Search results retrieved successfully', $results);
    }

    public function register()
    {
        $this->_check_auth();
        $params = json_decode(file_get_contents('php://input'), true) ?: $this->input->post();
        $name = isset($params['name']) ? $params['name'] : '';
        $student_class = isset($params['student_class']) ? $params['student_class'] : '';
        $division = isset($params['division']) ? $params['division'] : '';
        $boarding_status = isset($params['boarding_status']) ? $params['boarding_status'] : 'Pending';

        if (empty($name) || empty($student_class) || empty($division)) {
            $this->_error('Required fields missing: name, student_class, division', 400);
            return;
        }
        $class_row = $this->db->get_where('classes', ['class' => $student_class])->row();
        if (!$class_row) {
            $this->_error('Class not found', 404);
            return;
        }
        $section_row = $this->db->get_where('sections', ['section' => $division])->row();
        if (!$section_row) {
            $this->_error('Division/Section not found', 404);
            return;
        }

        $parts = explode(' ', $name);
        $lastname = array_pop($parts);
        $firstname = implode(' ', $parts) ?: $lastname;
        if ($firstname === $lastname)
            $lastname = '';

        $admissionno = isset($params['admissionno']) ? trim((string)$params['admissionno']) : (isset($params['admission_no']) ? trim((string)$params['admission_no']) : (isset($params['admission_number']) ? trim((string)$params['admission_number']) : ''));

        $student_data = [
            'firstname' => $firstname,
            'lastname' => $lastname,
            'admission_no' => $admissionno,
            'dob' => isset($params['dob']) ? $params['dob'] : '',
            'mobileno' => isset($params['phone_number']) ? $params['phone_number'] : (isset($params['mobileno']) ? $params['mobileno'] : (isset($params['mobile_number']) ? $params['mobile_number'] : (isset($params['phone']) ? $params['phone'] : ''))),
            'current_address' => isset($params['address']) ? $params['address'] : '',
            'guardian_name' => isset($params['guardian_name']) ? $params['guardian_name'] : '',
            'guardian_phone' => isset($params['guardian_phone']) ? $params['guardian_phone'] : '',
            'boarding_status' => $boarding_status,
            'is_active' => 'yes'
        ];
        $this->db->insert('students', $student_data);
        $insert_id = $this->db->insert_id();

        if ($insert_id) {
            $this->load->model('setting_model');
            $this->db->insert('student_session', [
                'student_id' => $insert_id,
                'class_id' => $class_row->id,
                'section_id' => $section_row->id,
                'session_id' => $this->setting_model->getCurrentSession()
            ]);
            $this->_success('Student registered successfully', [
                'student_id'   => $insert_id,
                'admission_no' => $admissionno,
                'admissionno'  => $admissionno
            ], 201);
        } else {
            $this->_error('Failed to register student', 500);
        }
    }

    public function latest_boarding_point()
    {
        $student_id = $this->input->get('student_id') ?: $this->input->get('id');
        $phone_number = $this->input->get('phone_number') ?: ($this->input->get('phone') ?: $this->input->get('parent_phone'));

        if (empty($student_id) && empty($phone_number)) {
            $this->_error('student_id or phone_number is required', 400);
            return;
        }

        $student = null;
        if (!empty($student_id)) {
            $this->db->select('students.*, classes.class, sections.section, student_session.vehroute_id, student_session.route_pickup_point_id')
                ->from('students')
                ->join('student_session', 'student_session.student_id = students.id', 'left')
                ->join('classes', 'classes.id = student_session.class_id', 'left')
                ->join('sections', 'sections.id = student_session.section_id', 'left')
                ->group_start()
                ->where('students.id', $student_id)
                ->or_where('students.admission_no', $student_id)
                ->or_where('students.roll_no', $student_id)
                ->group_end();

            if (!empty($phone_number)) {
                $clean_phone = preg_replace('/\D/', '', $phone_number);
                $this->db->group_start()
                    ->where('students.guardian_phone', $phone_number)
                    ->or_where('students.father_phone', $phone_number)
                    ->or_where('students.mother_phone', $phone_number)
                    ->or_where('students.mobileno', $phone_number);
                if (!empty($clean_phone) && strlen($clean_phone) >= 10) {
                    $last10 = substr($clean_phone, -10);
                    $this->db->or_like('students.guardian_phone', $last10)
                        ->or_like('students.father_phone', $last10)
                        ->or_like('students.mother_phone', $last10)
                        ->or_like('students.mobileno', $last10);
                }
                $this->db->group_end();
            }
            $student = $this->db->get()->row_array();
        } else {
            $clean_phone = preg_replace('/\D/', '', $phone_number);
            $this->db->select('students.*, classes.class, sections.section, student_session.vehroute_id, student_session.route_pickup_point_id')
                ->from('students')
                ->join('student_session', 'student_session.student_id = students.id', 'left')
                ->join('classes', 'classes.id = student_session.class_id', 'left')
                ->join('sections', 'sections.id = student_session.section_id', 'left')
                ->group_start()
                ->where('students.guardian_phone', $phone_number)
                ->or_where('students.father_phone', $phone_number)
                ->or_where('students.mother_phone', $phone_number)
                ->or_where('students.mobileno', $phone_number);
            if (!empty($clean_phone) && strlen($clean_phone) >= 10) {
                $last10 = substr($clean_phone, -10);
                $this->db->or_like('students.guardian_phone', $last10)
                    ->or_like('students.father_phone', $last10)
                    ->or_like('students.mother_phone', $last10)
                    ->or_like('students.mobileno', $last10);
            }
            $this->db->group_end();
            $student = $this->db->order_by('students.id', 'DESC')->get()->row_array();
        }

        if (!$student) {
            $this->_error('Student not found with the provided details', 404);
            return;
        }

        $sid = $student['id'];

        // 1. Check for latest live boarding record in boarding_point table
        $latest_bp = $this->db->select('boarding_point.*, vehicles.vehicle_no, vehicles.vehicle_model, attenders.attender_name')
            ->from('boarding_point')
            ->join('vehicles', 'vehicles.id = boarding_point.busid', 'left')
            ->join('attenders', 'attenders.id = boarding_point.attenderid', 'left')
            ->where('boarding_point.studentid', $sid)
            ->order_by('boarding_point.id', 'DESC')
            ->limit(1)
            ->get()->row_array();

        // 2. Fetch assigned route & pickup point details
        $assigned_route = null;
        $assigned_pickup_point = null;
        $bus_id = !empty($latest_bp['busid']) ? $latest_bp['busid'] : 0;
        $attender_id = !empty($latest_bp['attenderid']) ? $latest_bp['attenderid'] : 0;
        $driver_id = 0;

        if (!empty($student['vehroute_id'])) {
            $vr = $this->db->select('vehicle_routes.*, transport_route.route_title')
                ->from('vehicle_routes')
                ->join('transport_route', 'transport_route.id = vehicle_routes.route_id', 'left')
                ->where('vehicle_routes.id', $student['vehroute_id'])
                ->get()->row_array();
            if ($vr) {
                $assigned_route = [
                    'vehicle_route_id' => (int) $vr['id'],
                    'route_id' => (int) $vr['route_id'],
                    'route_title' => $vr['route_title']
                ];
                if (empty($bus_id) && !empty($vr['vehicle_id'])) {
                    $bus_id = $vr['vehicle_id'];
                }
                if (empty($attender_id) && !empty($vr['attender_id'])) {
                    $attender_id = $vr['attender_id'];
                }
                if (empty($driver_id) && !empty($vr['driver_id'])) {
                    $driver_id = $vr['driver_id'];
                }
            }
        }

        if (!empty($student['route_pickup_point_id'])) {
            $rpp = $this->db->select('route_pickup_point.*, pickup_point.name as pickup_point_name')
                ->from('route_pickup_point')
                ->join('pickup_point', 'pickup_point.id = route_pickup_point.pickup_point_id', 'left')
                ->where('route_pickup_point.id', $student['route_pickup_point_id'])
                ->get()->row_array();
            if ($rpp) {
                $assigned_pickup_point = [
                    'route_pickup_point_id' => (int) $rpp['id'],
                    'pickup_point_id' => (int) $rpp['pickup_point_id'],
                    'pickup_point_name' => $rpp['pickup_point_name'],
                    'fees' => $rpp['fees'],
                    'destination_distance' => $rpp['destination_distance'],
                    'pickup_time' => isset($rpp['pickup_time']) ? $rpp['pickup_time'] : ''
                ];
            }
        }

        // 3. Bus information
        $bus_info = null;
        if (!empty($bus_id)) {
            $bus = $this->db->select('vehicles.*')->from('vehicles')->where('vehicles.id', $bus_id)->get()->row_array();
            if ($bus) {
                if (empty($driver_id) && !empty($bus['driver_id'])) {
                    $driver_id = $bus['driver_id'];
                }
                $bus_info = [
                    'id' => (int) $bus['id'],
                    'vehicle_no' => $bus['vehicle_no'],
                    'vehicle_model' => $bus['vehicle_model'],
                    'manufacture_year' => $bus['manufacture_year'],
                    'registration_number' => $bus['registration_number'],
                    'chasis_number' => $bus['chasis_number'],
                    'max_seating_capacity' => (int) $bus['max_seating_capacity'],
                    'driver_name' => isset($bus['driver_name']) ? $bus['driver_name'] : '',
                    'driver_licence' => isset($bus['driver_licence']) ? $bus['driver_licence'] : '',
                    'driver_contact' => isset($bus['driver_contact']) ? $bus['driver_contact'] : ''
                ];
            }
        }

        // 4. Driver information
        $driver_info = null;
        if (!empty($driver_id)) {
            if ($driver_id >= 100000) {
                $staff_id = (int) $driver_id - 100000;
                $staff = $this->db->select('id, name, surname, contact_no, email, local_address, permanent_address, image, employee_id')
                    ->from('staff')
                    ->where('id', $staff_id)
                    ->get()->row_array();
                if ($staff) {
                    $driver_info = [
                        'id' => (int) $driver_id,
                        'driver_name' => trim($staff['name'] . ' ' . $staff['surname']),
                        'contact' => $staff['contact_no'],
                        'licence' => '',
                        'address' => !empty($staff['local_address']) ? $staff['local_address'] : $staff['permanent_address'],
                        'status' => 'Active',
                        'driver_image' => $staff['image']
                    ];
                }
            } else {
                $drv = $this->db->get_where('drivers', ['id' => $driver_id])->row_array();
                if ($drv) {
                    $driver_info = [
                        'id' => (int) $drv['id'],
                        'driver_name' => $drv['driver_name'],
                        'contact' => $drv['contact'],
                        'licence' => $drv['licence'],
                        'age' => $drv['age'],
                        'address' => $drv['address'],
                        'status' => $drv['status'],
                        'driver_image' => $drv['driver_image']
                    ];
                }
            }
        }

        // Fallback driver from bus record if driver_model has not filled it
        if (!$driver_info && $bus_info && (!empty($bus_info['driver_name']) || !empty($bus_info['driver_contact']))) {
            $driver_info = [
                'driver_name' => $bus_info['driver_name'],
                'contact' => $bus_info['driver_contact'],
                'licence' => $bus_info['driver_licence']
            ];
        }

        // 5. Attender information
        $attender_info = null;
        if (!empty($attender_id)) {
            $att = $this->db->get_where('attenders', ['id' => $attender_id])->row_array();
            if ($att) {
                $attender_info = [
                    'id' => (int) $att['id'],
                    'attender_name' => $att['attender_name'],
                    'contact' => isset($att['contact']) ? $att['contact'] : (isset($att['phone']) ? $att['phone'] : ''),
                    'age' => isset($att['age']) ? $att['age'] : '',
                    'address' => isset($att['address']) ? $att['address'] : '',
                    'status' => isset($att['status']) ? $att['status'] : 'Active',
                    'attender_image' => isset($att['attender_image']) ? $att['attender_image'] : ''
                ];
            } else {
                // Check if staff attender
                $staff = $this->db->get_where('staff', ['id' => $attender_id])->row_array();
                if ($staff) {
                    $attender_info = [
                        'id' => (int) $staff['id'],
                        'attender_name' => trim($staff['name'] . ' ' . $staff['surname']),
                        'contact' => $staff['contact_no'],
                        'address' => !empty($staff['local_address']) ? $staff['local_address'] : $staff['permanent_address'],
                        'status' => 'Active',
                        'attender_image' => $staff['image']
                    ];
                }
            }
        }

        // 6. Assemble latest boarding point record details
        $boarding_point_data = null;
        if ($latest_bp) {
            $boarding_point_data = [
                'id' => (int) $latest_bp['id'],
                'studentid' => (int) $latest_bp['studentid'],
                'busid' => (int) $latest_bp['busid'],
                'attenderid' => (int) $latest_bp['attenderid'],
                'status' => $latest_bp['status'],
                'timestamp' => $latest_bp['timestamp'],
                'pickup_point_name' => !empty($assigned_pickup_point['pickup_point_name']) ? $assigned_pickup_point['pickup_point_name'] : ''
            ];
        } elseif ($assigned_pickup_point) {
            $boarding_point_data = [
                'id' => 0,
                'studentid' => (int) $sid,
                'busid' => (int) $bus_id,
                'attenderid' => (int) $attender_id,
                'status' => !empty($student['boarding_status']) ? $student['boarding_status'] : 'Pending',
                'timestamp' => date('Y-m-d H:i:s'),
                'pickup_point_name' => $assigned_pickup_point['pickup_point_name']
            ];
        }

        $response_data = [
            'student' => [
                'id' => (int) $student['id'],
                'admission_no' => $student['admission_no'],
                'roll_no' => $student['roll_no'],
                'student_name' => trim($student['firstname'] . ' ' . $student['lastname']),
                'phone_number' => !empty($student['mobileno']) ? $student['mobileno'] : '',
                'mobileno' => !empty($student['mobileno']) ? $student['mobileno'] : '',
                'grade' => !empty($student['class']) ? ('Grade ' . $student['class'] . ($student['section'] ? ' ' . $student['section'] : '')) : '',
                'class' => $student['class'],
                'section' => $student['section'],
                'current_address' => $student['current_address'],
                'guardian_name' => $student['guardian_name'],
                'guardian_phone' => $student['guardian_phone'],
                'father_phone' => $student['father_phone'],
                'mother_phone' => $student['mother_phone'],
                'boarding_status' => !empty($student['boarding_status']) ? $student['boarding_status'] : 'Pending',
            ],
            'latest_boarding_point' => $boarding_point_data,
            'assigned_pickup_point' => $assigned_pickup_point,
            'assigned_route' => $assigned_route,
            'bus_information' => $bus_info,
            'driver' => $driver_info,
            'attender' => $attender_info
        ];

        $this->_success('Latest student boarding point and transport information retrieved successfully', $response_data);
    }
}
