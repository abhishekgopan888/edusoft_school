<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Student extends Admin_Controller
{

    public $sch_setting_detail = array();
    private $ai_insights_url = 'http://13.235.134.150:8002/api/generate-insights';

    public function __construct()
    {
        parent::__construct();
        $this->load->library('SaasValidation');
        $this->load->library('media_storage');
        $this->config->load('app-config');
        $this->config->load("payroll");
        $this->load->library('smsgateway');
        $this->load->library('mailsmsconf');
        $this->load->library('encoding_lib');
        $this->load->model("classteacher_model");
        $this->load->model(array("timeline_model", "student_edit_field_model", 'transportfee_model', 'marksdivision_model', 'module_model'));
        $this->blood_group = $this->config->item('bloodgroup');
        $this->sch_setting_detail = $this->setting_model->getSetting();
        $this->role;
        $this->staff_attendance = $this->config->item('staffattendance');
    }

    public function index()
    {
        $data['title'] = 'Student List';
        $student_result = $this->student_model->get();
        $data['studentlist'] = $student_result;
        $this->load->view('layout/header', $data);
        $this->load->view('student/studentList', $data);
        $this->load->view('layout/footer', $data);
    }

    public function multiclass()
    {
        if (!$this->rbac->hasPrivilege('multi_class_student', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/multiclass');
        $data['title'] = 'student fees';
        $data['title'] = 'student fees';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $data['sch_setting'] = $this->sch_setting_detail;

        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
        } else {
            $class = $this->class_model->get();
            $data['classlist'] = $class;
            $data['student_due_fee'] = array();
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $data['classes'] = $this->classsection_model->allClassSections();
            $students = $this->studentsession_model->searchMultiStudentByClassSection($class_id, $section_id);
            $data['students'] = $students;
        }
        $this->load->view('layout/header', $data);
        $this->load->view('student/multiclass', $data);
        $this->load->view('layout/footer', $data);
    }

    public function download($student_id, $doc_id)
    {
        $this->load->helper('download');
        $doc_details = $this->student_model->studentdocbyid($doc_id);
        $this->media_storage->filedownload($doc_details['doc'], "uploads/student_documents/" . $student_id);
    }

    public function view($id)
    {
        if (!$this->rbac->hasPrivilege('student', 'can_view')) {
            access_denied();
        }

        $userdata = $this->customlib->getUserData();
        $data['role_id'] = $userdata["role_id"];

        $data['marks_division'] = $this->marksdivision_model->get();

        $data['title'] = $this->lang->line('student_details');
        $student = $this->student_model->get($id);



        $data['gradeList'] = $this->grade_model->get();
        $studentSession = $this->student_model->getStudentSession($id);

        $data["timeline_list"] = $this->timeline_model->getStudentTimeline($id, $status = '');

        $data['sch_setting'] = $this->sch_setting_detail;

        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['next_admission_no'] = $this->student_model->generate_unique_admission_no($this->sch_setting_detail);
        $data['filetype'] = $this->filetype_model->get();
        $data['student_timeline'] = $this->sch_setting_detail->student_timeline;
        $data["session"] = $studentSession["session"];
        $student_due_fee = $this->studentfeemaster_model->getStudentFees($student['student_session_id']);
        $student_discount_fee = $this->feediscount_model->getStudentFeesDiscount($student['student_session_id']);
        $data['student_discount_fee'] = $student_discount_fee;
        $data['student_due_fee'] = $student_due_fee;
        $data['siblings'] = $this->student_model->getMySiblings($student['parent_id'], $student['id']);

        $data['student_doc'] = $this->student_model->getstudentdoc($id);

        $transport_fees = [];

        $data['superadmin_visible'] = $this->customlib->superadmin_visible();

        $getStaffRole = $this->customlib->getStaffRole();
        $data['staffrole'] = json_decode($getStaffRole);

        if ($this->module_lib->hasModule('behaviour_records')) {
            //------- Behaviour Report Start--------

            $this->load->model("studentincidents_model");

            // This is used to get assign incident record of student by student id
            $data['assignstudent'] = $this->studentincidents_model->studentbehaviour($id);

            // This is used to get total points of student by student id
            $total_points = $this->studentincidents_model->totalpoints($id);
            $student['total_points'] = $total_points['totalpoints'];

            //------- Behaviour Report End----------
        }

        // ------------- CBSE Exam Start ---------------------
        if ($this->module_lib->hasModule('cbseexam') && file_exists(APPPATH . 'models/cbseexam/Cbseexam_exam_model.php')) {

            $this->load->model("cbseexam/cbseexam_exam_model");
            $this->load->model("cbseexam/cbseexam_grade_model");
            $this->load->model("cbseexam/cbseexam_assessment_model");


            $exam_list = $this->cbseexam_exam_model->getStudentExamByStudentSession($student['student_session_id']);

            $student_exams = [];
            if (!empty($exam_list)) {
                foreach ($exam_list as $exam_key => $exam_value) {

                    $exam_subjects = $this->cbseexam_exam_model->getexamsubjects($exam_value->cbse_exam_id);
                    $exam_value->{"subjects"} = $exam_subjects;
                    $exam_value->{"grades"} = $this->cbseexam_grade_model->getGraderangebyGradeID($exam_value->cbse_exam_grade_id);
                    $exam_value->{"exam_assessments"} = $this->cbseexam_assessment_model->getWithAssessmentTypeByAssessmentID($exam_value->cbse_exam_assessment_id);

                    $exam_value->{"exam_subject_assessments"} = $this->cbseexam_assessment_model->getSubjectAssessmentsByExam($exam_subjects);

                    $cbse_exam_result = $this->cbseexam_exam_model->getStudentResultByExamId($exam_value->cbse_exam_id, [$exam_value->student_session_id]);

                    $students = [];
                    $student_rank = "";

                    if (!empty($cbse_exam_result)) {

                        foreach ($cbse_exam_result as $student_key => $student_value) {
                            $student_rank = $student_value->rank;

                            if (!empty($students)) {

                                if (!array_key_exists($student_value->subject_id, $students['subjects'])) {

                                    $new_subject = [
                                        'subject_id' => $student_value->subject_id,
                                        'subject_name' => $student_value->subject_name,
                                        'subject_code' => $student_value->subject_code,
                                        'exam_assessments' => [
                                            $student_value->cbse_exam_assessment_type_id => [
                                                'cbse_exam_assessment_type_name' => $student_value->cbse_exam_assessment_type_name,
                                                'cbse_exam_assessment_type_id' => $student_value->cbse_exam_assessment_type_id,
                                                'cbse_exam_assessment_type_code' => $student_value->cbse_exam_assessment_type_code,
                                                'maximum_marks' => $student_value->maximum_marks,
                                                'cbse_student_subject_marks_id' => $student_value->cbse_student_subject_marks_id,
                                                'marks' => $student_value->marks,
                                                'note' => $student_value->note,
                                                'is_absent' => $student_value->is_absent,
                                            ],
                                        ],
                                    ];

                                    $students['subjects'][$student_value->subject_id] = $new_subject;
                                } elseif (!array_key_exists($student_value->cbse_exam_assessment_type_id, $students['subjects'][$student_value->subject_id]['exam_assessments'])) {

                                    $new_assesment = [
                                        'cbse_exam_assessment_type_name' => $student_value->cbse_exam_assessment_type_name,
                                        'cbse_exam_assessment_type_id' => $student_value->cbse_exam_assessment_type_id,
                                        'cbse_exam_assessment_type_code' => $student_value->cbse_exam_assessment_type_code,
                                        'maximum_marks' => $student_value->maximum_marks,
                                        'cbse_student_subject_marks_id' => $student_value->cbse_student_subject_marks_id,
                                        'marks' => $student_value->marks,
                                        'note' => $student_value->note,
                                        'is_absent' => $student_value->is_absent,
                                    ];

                                    $students['subjects'][$student_value->subject_id]['exam_assessments'][$student_value->cbse_exam_assessment_type_id] = $new_assesment;
                                }
                            } else {

                                $students['subjects'] = [
                                    $student_value->subject_id => [
                                        'subject_id' => $student_value->subject_id,
                                        'subject_name' => $student_value->subject_name,
                                        'subject_code' => $student_value->subject_code,
                                        'exam_assessments' => [
                                            $student_value->cbse_exam_assessment_type_id => [
                                                'cbse_exam_assessment_type_name' => $student_value->cbse_exam_assessment_type_name,
                                                'cbse_exam_assessment_type_id' => $student_value->cbse_exam_assessment_type_id,
                                                'cbse_exam_assessment_type_code' => $student_value->cbse_exam_assessment_type_code,
                                                'maximum_marks' => $student_value->maximum_marks,
                                                'cbse_student_subject_marks_id' => $student_value->cbse_student_subject_marks_id,
                                                'marks' => $student_value->marks,
                                                'note' => $student_value->note,
                                                'is_absent' => $student_value->is_absent,

                                            ],

                                        ],
                                    ],
                                ];
                            }
                        }
                    }
                    $exam_value->{"rank"} = $student_rank;
                    $exam_value->{"exam_data"} = $students;
                }
            }

            $data['exams'] = $exam_list;
        }
        // ------------- CBSE Exam End---------------------

        $module = $this->module_model->getPermissionByModulename('transport');
        if ($module['is_active']) {

            $transport_fees = $this->studentfeemaster_model->getStudentTransportFees($student['student_session_id'], $student['route_pickup_point_id']);
        }

        $data['transport_fees'] = $transport_fees;

        $data['student_doc_id'] = $id;
        $data['category_list'] = $this->category_model->get();

        $student_syllabus = !empty($student['syllabus']) ? $student['syllabus'] : $this->subjectgroup_model->getSyllabusByClassSection($student['class_id'], $student['section_id']);
        $data['student_syllabus'] = $student_syllabus;
        $data['student'] = $student;

        $data["class_section"] = $this->student_model->getClassSection($student["class_id"]);
        $session = $this->setting_model->getCurrentSession();

        $data["studentlistbysection"] = $this->student_model->getStudentClassSection($student["class_id"], $session);

        $data['guardian_credential'] = $this->student_model->guardian_credential($student['parent_id']);

        $data['reason'] = $this->disable_reason_model->get();

        if ($student['is_active'] = 'no') {
            $data['reason_data'] = $this->disable_reason_model->get($student['dis_reason']);
        }

        $data['exam_result'] = $this->examgroupstudent_model->searchStudentExams($student['student_session_id'], true, true);
        $data['exam_grade'] = $this->grade_model->getGradeDetails();

        $data['yearlist'] = $this->stuattendence_model->attendanceYearCount();

        $startmonth = $this->setting_model->getStartMonth();
        $monthlist = $this->customlib->getMonthDropdown($startmonth);
        $data["monthlist"] = $monthlist;

        $data['attendencetypeslist'] = $this->attendencetype_model->get();

        $year = date("Y");

        $input = $this->setting_model->getCurrentSessionName();
        list($a, $b) = explode('-', $input);
        $start_year = $a;
        if (strlen($b) == 2) {
            $Next_year = substr($a, 0, 2) . $b;
        } else {
            $Next_year = $b;
        }

        $start_end_month = $this->startmonthandend();

        $session_year_start = date("Y-m-01", strtotime($start_year . '-' . $start_end_month[0] . '-01'));
        $session_year_end = date("Y-m-t", strtotime($Next_year . '-' . $start_end_month[1] . '-01'));

        $data["countAttendance"] = $this->countAttendance($session_year_start, $student['student_session_id']);

        foreach ($monthlist as $key => $value) {

            $datemonth = date("m", strtotime($key));
            $date_each_month = date($start_year . '-' . $datemonth . '-01');
            $date_end = date('t', strtotime($date_each_month));

            for ($n = 1; $n <= $date_end; $n++) {
                $att_date = sprintf("%02d", $n);
                $attendence_array[] = $att_date;
                $datemonth = date("m", strtotime($key));
                $att_dates = $start_year . "-" . $datemonth . "-" . sprintf("%02d", $n);

                $date_array[] = $att_dates;
                $res[$att_dates] = $this->stuattendence_model->studentattendance($att_dates, $student['student_session_id']);
            }

            $start_year = ($datemonth == 12) ? $Next_year : $start_year;
        }

        $data["session_year_start"] = $session_year_start;
        $data["session_year_end"] = $session_year_end;
        $data["resultlist"] = $res;
        $data['googledrivepickersetting'] = $this->student_model->getgoogledrivepickersetting();

        $this->load->view('layout/header', $data);
        $this->load->view('student/studentShow', $data);
        $this->load->view('layout/footer', $data);
    }

    public function exportformat()
    {
        $this->load->helper('download');
        $filepath = "./backend/import/import_student_sample_file.csv";
        $data = file_get_contents($filepath);
        $name = 'import_student_sample_file.csv';

        force_download($name, $data);
    }

    public function delete($id)
    {
        if (!$this->rbac->hasPrivilege('student', 'can_delete')) {
            access_denied();
        }
        $this->student_model->remove($id);
        $this->session->set_flashdata('msg', '<i class="fa fa-check-square-o" aria-hidden="true"></i> ' . $this->lang->line('delete_message') . '');
        redirect('student/search');
    }

    public function doc_delete($id, $student_id)
    {
        $row = $this->student_model->studentdocbyid($id);
        if ($row['doc'] != '') {
            $delete_file_size = $this->media_storage->getUploadedFileSize($row['doc'], "/uploads/student_documents/$student_id");
            $this->saasvalidation->deleteResouceQuota('storage', $delete_file_size);
            $this->media_storage->filedelete($row['doc'], "uploads/student_documents/$student_id/");
        }
        $this->student_model->doc_delete($id);
        $this->session->set_flashdata('msg', $this->lang->line('delete_message'));
        redirect('student/view/' . $student_id);
    }

    public function validateCanUploadFile($str, $params_string)
    {
        $params_array = array_map('trim', explode(',', $params_string));

        return $this->saasvalidation->validateCanUploadFile($str, $params_array);
    }


    public function create()
    {
        if (!$this->rbac->hasPrivilege('student', 'can_add')) {
            access_denied();
        }
        if ($this->sch_setting_detail->student_form_multi_class == 'enabled') {
            $total_rows = $this->input->post('multiclass') ?? [];
            $data["total_rows"] = $total_rows;
        }

        $data["month"] = $this->customlib->getMonthDropdown();
        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/create');
        $genderList = $this->customlib->getGender();
        $data['genderList'] = $genderList;
        $data['sch_setting'] = $this->sch_setting_detail;
        $data['title'] = 'Add Student';
        $data['title_list'] = 'Recently Added Student';
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['next_admission_no'] = $this->student_model->generate_unique_admission_no($this->sch_setting_detail);
        $data['filetype'] = $this->filetype_model->get();
        $data["student_categorize"] = 'class';
        $session = $this->setting_model->getCurrentSession();
        $data['feesessiongroup_model'] = $this->feesessiongroup_model->getFeesByGroup();
        $data['transport_fees'] = $this->transportfee_model->getSessionFees($session);
        $student_result = $this->student_model->getRecentRecord();
        $data['studentlist'] = $student_result;
        $class = $this->class_model->get('', $classteacher = 'yes');

        $data['classlist'] = $class;
        $userdata = $this->customlib->getUserData();
        $category = $this->category_model->get();
        $data['categorylist'] = $category;
        $houses = $this->student_model->gethouselist();
        $data['houses'] = $houses;
        $data["bloodgroup"] = $this->blood_group;
        $hostelList = $this->hostel_model->get();
        $data['hostelList'] = $hostelList;
        $vehroute_result = $this->vehroute_model->getRouteVehiclesList();
        $data['vehroutelist'] = $vehroute_result;

        //fees discount
        $feesdiscount_result = $this->feediscount_model->get();
        $data['feediscountList'] = $feesdiscount_result;
        //fees discount

        $custom_fields = $this->customfield_model->getByBelong('students');

        foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
            if ($custom_fields_value['validation']) {
                $custom_fields_id = $custom_fields_value['id'];
                $custom_fields_name = $custom_fields_value['name'];
                $this->form_validation->set_rules("custom_fields[students][" . $custom_fields_id . "]", $custom_fields_name, 'trim|required');
            }
        }

        $storage_array = "image,father_pic,mother_pic,guardian_pic,first_doc,second_doc,fourth_doc,fifth_doc";
        $this->form_validation->set_rules('validate_resource', $this->lang->line('student'), "callback_validateCanAddNewResource[no_of_student,1]");
        $this->form_validation->set_rules('validate_storage', $this->lang->line('storage'), "callback_validateCanUploadFile[$storage_array]");
        $this->form_validation->set_rules('image', $this->lang->line('image'), 'callback_handle_upload[file]');
        $this->form_validation->set_rules('first_doc', $this->lang->line('image'), 'callback_handle_uploadfordoc[first_doc]');
        $this->form_validation->set_rules('second_doc', $this->lang->line('image'), 'callback_handle_uploadfordoc[second_doc]');
        $this->form_validation->set_rules('fourth_doc', $this->lang->line('image'), 'callback_handle_uploadfordoc[fourth_doc]');
        $this->form_validation->set_rules('fifth_doc', $this->lang->line('image'), 'callback_handle_uploadfordoc[fifth_doc]');
        $this->form_validation->set_rules('firstname', $this->lang->line('first_name'), 'trim|required|callback_validate_capital_name|xss_clean');
        if ($this->sch_setting_detail->lastname) {
            $this->form_validation->set_rules('lastname', $this->lang->line('last_name'), 'trim|required|callback_validate_capital_name|xss_clean');
        }
        $this->form_validation->set_rules('syllabus', $this->lang->line('syllabus') ? $this->lang->line('syllabus') : 'Syllabus', 'trim|required|xss_clean');
        $this->form_validation->set_rules('gender', $this->lang->line('gender'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('dob', $this->lang->line('date_of_birth'), 'trim|required|callback_validate_past_dob|xss_clean');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        if ($this->sch_setting_detail->roll_no) {
            $this->form_validation->set_rules('roll_no', $this->lang->line('roll_number'), 'trim|required|callback_validate_unique_class_roll_no|xss_clean');
        }
        if ($this->sch_setting_detail->current_address) {
            $this->form_validation->set_rules('current_address', $this->lang->line('current_address'), 'trim|required|min_length[5]|xss_clean');
        }

        if ($this->sch_setting_detail->guardian_name) {
            $this->form_validation->set_rules('guardian_name', $this->lang->line('guardian_name'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('guardian_is', $this->lang->line('guardian'), 'trim|required|xss_clean');
        }

        $email_rules = array(
            'trim',
            'valid_email',
            'callback_validate_gmail_email',
            array('check_student_email_exists', array($this->student_model, 'check_student_email_exists')),
        );
        if ($this->sch_setting_detail->student_email) {
            array_unshift($email_rules, 'required');
        }
        $this->form_validation->set_rules(
            'email',
            $this->lang->line('email'),
            $email_rules
        );

        $student_login = json_decode($this->sch_setting_detail->student_login);
        if ($this->sch_setting_detail->student_login != "null" && $this->sch_setting_detail->student_login != "") {
            if (in_array('mobile_number', $student_login)) {
                $this->form_validation->set_rules(
                    'mobileno',
                    $this->lang->line('mobile_no'),
                    array('trim', 'required', 'numeric', 'exact_length[10]', 'xss_clean', array('check_student_mobile_exists', array($this->student_model, 'check_student_mobile_no_exists')), )
                );
            } else {
                $mob_rules = $this->sch_setting_detail->mobile_no ? 'trim|required|numeric|exact_length[10]|xss_clean' : 'trim|numeric|exact_length[10]|xss_clean';
                $this->form_validation->set_rules('mobileno', $this->lang->line('mobile_no'), $mob_rules);
            }
        } else {
            $mob_rules = $this->sch_setting_detail->mobile_no ? 'trim|required|numeric|exact_length[10]|xss_clean' : 'trim|numeric|exact_length[10]|xss_clean';
            $this->form_validation->set_rules('mobileno', $this->lang->line('mobile_no'), $mob_rules);
        }

        if ($this->sch_setting_detail->parent_login != "null" && $this->sch_setting_detail->student_login != "") {

            $parent_login = json_decode($this->sch_setting_detail->parent_login);
            if (in_array('guardian_phone', $parent_login)) {
                $this->form_validation->set_rules(
                    'guardian_phone',
                    $this->lang->line('guardian_phone'),
                    array('trim', 'required', 'numeric', 'exact_length[10]', 'xss_clean', array('check_parent_mobile_exists', array($this->student_model, 'check_parent_mobile_no_exists')), )
                );
            } else {
                if ($this->sch_setting_detail->guardian_phone) {
                    $this->form_validation->set_rules('guardian_phone', $this->lang->line('guardian_phone'), 'trim|required|numeric|exact_length[10]|xss_clean');
                } else {
                    $this->form_validation->set_rules('guardian_phone', $this->lang->line('guardian_phone'), 'trim|numeric|exact_length[10]|xss_clean');
                }
            }
        } else {
            if ($this->sch_setting_detail->guardian_phone) {
                $this->form_validation->set_rules('guardian_phone', $this->lang->line('guardian_phone'), 'trim|required|numeric|exact_length[10]|xss_clean');
            } else {
                $this->form_validation->set_rules('guardian_phone', $this->lang->line('guardian_phone'), 'trim|numeric|exact_length[10]|xss_clean');
            }
        }

        $this->form_validation->set_rules('father_phone', $this->lang->line('father_phone'), 'trim|numeric|exact_length[10]|xss_clean');
        $this->form_validation->set_rules('mother_phone', $this->lang->line('mother_phone'), 'trim|numeric|exact_length[10]|xss_clean');

        $sibling_id = $this->input->post('sibling_id');
        if ($sibling_id > 0) {
        } else {
            $this->form_validation->set_rules(
                'guardian_email',
                $this->lang->line('guardian_email'),
                array(
                    'valid_email',
                    array('check_guardian_email_exists', array($this->student_model, 'check_guardian_email_exists')),
                )
            );
        }

        if (!$this->sch_setting_detail->adm_auto_insert) {
            $posted_adm = trim((string) $this->input->post('admission_no'));
            if ($posted_adm !== '') {
                $this->form_validation->set_rules('admission_no', $this->lang->line('admission_no'), 'trim|required|xss_clean|is_unique[students.admission_no]');
            }
        }

        //mulit class validation and enable disabled consition
        if ($this->sch_setting_detail->student_form_multi_class == 'enabled') {

            $multiclass_rows = $this->input->post('multiclass');

            if (!empty($multiclass_rows)) {
                $combos = [];  // To track class-section pairs

                // Track main class-section pair if present
                $class_n = $this->input->post('class_id');
                $section_n = $this->input->post('section_id');

                if (!IsNullOrEmptyString($class_n) && !IsNullOrEmptyString($section_n)) {
                    $combo_key = $class_n . '-' . $section_n;
                    $combos[] = $combo_key;
                }

                foreach ($multiclass_rows as $class_index => $class_value) {
                    $class_a = trim($class_value['class']);
                    $section_a = trim($class_value['section']);
                    $this->form_validation->set_rules("multiclass[$class_index][class]", $this->lang->line('class'), 'required');
                    $this->form_validation->set_rules("multiclass[$class_index][section]", $this->lang->line('section'), 'required');

                    if (!IsNullOrEmptyString($class_a) && !IsNullOrEmptyString($section_a)) {
                        $combo_key = $class_a . '-' . $section_a;

                        if (in_array($combo_key, $combos)) {

                            $this->form_validation->set_rules("multiclass[$class_index][class]", $this->lang->line('class') . " ($class_index)", 'callback_duplicate_class_section');
                        } else {
                            $combos[] = $combo_key;
                        }
                    }
                }
            }
        }



        $transport_feemaster_id = $this->input->post('transport_feemaster_id');
        if (!empty($transport_feemaster_id)) {
            $this->form_validation->set_rules('vehroute_id', $this->lang->line('route_list'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('route_pickup_point_id', $this->lang->line('pickup_point'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('transport_feemaster_id[]', $this->lang->line('fees_month'), 'trim|required|xss_clean');
        }

        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('student/studentCreate', $data);
            $this->load->view('layout/footer', $data);
        } else {

            try {
                $custom_field_post = $this->input->post("custom_fields[students]");
                $custom_value_array = array();
                if (!empty($custom_field_post)) {

                    foreach ($custom_field_post as $key => $value) {
                        $check_field_type = $this->input->post("custom_fields[students][" . $key . "]");
                        $field_value = is_array($check_field_type) ? implode(",", $check_field_type) : $check_field_type;
                        $array_custom = array(
                            'belong_table_id' => 0,
                            'custom_field_id' => $key,
                            'field_value' => $field_value,
                        );
                        $custom_value_array[] = $array_custom;
                    }
                }

                $class_id = $this->input->post('class_id');
                $section_id = $this->input->post('section_id');
                $syllabus = trim((string) $this->input->post('syllabus'));
                if ($syllabus === '' && !empty($class_id) && !empty($section_id)) {
                    $syllabus = $this->subjectgroup_model->getSyllabusByClassSection($class_id, $section_id);
                }
                $fees_discount = $this->input->post('fees_discount');
                $route_pickup_point_id = $this->input->post('route_pickup_point_id');
                $vehroute_id = $this->input->post('vehroute_id');

                if (empty($vehroute_id)) {
                    $vehroute_id = null;
                }
                $hostel_room_id = $this->input->post('hostel_room_id');

                if (empty($route_pickup_point_id)) {
                    $route_pickup_point_id = null;
                }

                if (empty($hostel_room_id)) {
                    $hostel_room_id = 0;
                }

                $data_insert = array(
                    'firstname' => $this->input->post('firstname'),
                    'rte' => $this->input->post('rte'),
                    'state' => $this->input->post('state'),
                    'city' => $this->input->post('city'),
                    'pincode' => $this->input->post('pincode'),
                    'cast' => $this->input->post('cast'),
                    'previous_school' => $this->input->post('previous_school'),
                    'dob' => $this->customlib->dateFormatToYYYYMMDD($this->input->post('dob')),
                    'current_address' => $this->input->post('current_address'),
                    'permanent_address' => $this->input->post('permanent_address'),
                    'adhar_no' => $this->input->post('adhar_no'),
                    'samagra_id' => $this->input->post('samagra_id'),
                    'bank_account_no' => $this->input->post('bank_account_no'),
                    'bank_name' => $this->input->post('bank_name'),
                    'ifsc_code' => $this->input->post('ifsc_code'),
                    'guardian_email' => $this->input->post('guardian_email'),
                    'gender' => $this->input->post('gender'),
                    'guardian_name' => $this->input->post('guardian_name'),
                    'guardian_relation' => $this->input->post('guardian_relation'),
                    'guardian_phone' => $this->input->post('guardian_phone'),
                    'guardian_address' => $this->input->post('guardian_address'),
                    'hostel_room_id' => $hostel_room_id,
                    'syllabus' => $syllabus,
                    'note' => $this->input->post('note'),
                    'is_active' => 'yes',
                );

                if ($this->sch_setting_detail->guardian_occupation) {
                    $data_insert['guardian_occupation'] = $this->input->post('guardian_occupation');
                }

                $house = $this->input->post('house');
                $blood_group = $this->input->post('blood_group');
                $measurement_date = $this->input->post('measure_date');
                $roll_no = $this->input->post('roll_no');
                $lastname = $this->input->post('lastname');
                $middlename = $this->input->post('middlename');
                $category_id = $this->input->post('category_id');
                $religion = $this->input->post('religion');
                $mobileno = $this->input->post('mobileno');
                $email = $this->input->post('email');
                $admission_date = $this->input->post('admission_date');
                $height = $this->input->post('height');
                $weight = $this->input->post('weight');
                $father_name = $this->input->post('father_name');
                $father_phone = $this->input->post('father_phone');
                $father_occupation = $this->input->post('father_occupation');
                $mother_name = $this->input->post('mother_name');
                $mother_phone = $this->input->post('mother_phone');
                $mother_occupation = $this->input->post('mother_occupation');

                if ($this->sch_setting_detail->guardian_name) {
                    $data_insert['guardian_is'] = $this->input->post('guardian_is');
                }
                if (isset($measurement_date)) {
                    $data_insert['measurement_date'] = $this->customlib->dateFormatToYYYYMMDD($this->input->post('measure_date'));
                }
                if (isset($house)) {
                    $data_insert['school_house_id'] = $this->input->post('house');
                }
                if (isset($blood_group)) {
                    $data_insert['blood_group'] = $this->input->post('blood_group');
                }
                if (isset($roll_no)) {
                    $data_insert['roll_no'] = $this->input->post('roll_no');
                }
                if (isset($lastname)) {
                    $data_insert['lastname'] = $this->input->post('lastname');
                }
                if (isset($middlename)) {
                    $data_insert['middlename'] = $this->input->post('middlename');
                }
                if (isset($category_id)) {
                    $data_insert['category_id'] = $this->input->post('category_id');
                }
                if (isset($religion)) {
                    $data_insert['religion'] = $this->input->post('religion');
                }
                if (isset($mobileno)) {
                    $data_insert['mobileno'] = $this->input->post('mobileno');
                }
                if (isset($email)) {
                    $data_insert['email'] = $this->input->post('email');
                }
                if (isset($admission_date)) {
                    $data_insert['admission_date'] = $this->customlib->dateFormatToYYYYMMDD($this->input->post('admission_date'));
                }
                if (isset($height)) {
                    $data_insert['height'] = $this->input->post('height');
                }
                if (isset($weight)) {
                    $data_insert['weight'] = $this->input->post('weight');
                }
                if (isset($father_name)) {
                    $data_insert['father_name'] = $this->input->post('father_name');
                }
                if (isset($father_phone)) {
                    $data_insert['father_phone'] = $this->input->post('father_phone');
                }
                if (isset($father_occupation)) {
                    $data_insert['father_occupation'] = $this->input->post('father_occupation');
                }
                if (isset($mother_name)) {
                    $data_insert['mother_name'] = $this->input->post('mother_name');
                }
                if (isset($mother_phone)) {
                    $data_insert['mother_phone'] = $this->input->post('mother_phone');
                }
                if (isset($mother_occupation)) {
                    $data_insert['mother_occupation'] = $this->input->post('mother_occupation');
                }

                $fee_session_group_id = $this->input->post('fee_session_group_id');

                $insert = true;
                $data_setting = array();
                $data_setting['id'] = $this->sch_setting_detail->id;
                $data_setting['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
                $data_setting['adm_update_status'] = $this->sch_setting_detail->adm_update_status;
                $admission_no = 0;

                if ($this->sch_setting_detail->adm_auto_insert || trim((string) $this->input->post('admission_no')) === '') {
                    $admission_no = $this->student_model->generate_unique_admission_no($this->sch_setting_detail);
                    $data_insert['admission_no'] = $admission_no;
                } else {
                    $posted_adm = trim((string) $this->input->post('admission_no'));
                    if ($this->student_model->check_adm_exists($posted_adm)) {
                        $posted_adm = $this->student_model->generate_unique_admission_no($this->sch_setting_detail);
                    }
                    $admission_no = $posted_adm;
                    $data_insert['admission_no'] = $admission_no;
                }

                if (empty($_FILES["image"])) {
                    if ($this->input->post('gender') == 'Female') {
                        $data_insert['image'] = 'uploads/student_images/default_female.jpg';
                    } else {
                        $data_insert['image'] = 'uploads/student_images/default_male.jpg';
                    }
                }

                $storage_array = ['image', 'father_pic', 'mother_pic', 'guardian_pic', 'first_doc', 'second_doc', 'fourth_doc', 'fifth_doc'];

                $this->saasvalidation->updateStorageLimit('storage', $storage_array);

                $this->saasvalidation->updateResouceQuota('no_of_student', 1);


                if ($insert) {
                    $data_insert['created_by'] = $this->session->userdata['admin']['id'];
                    $student_session = array(
                        'student_id' => NULL,
                        'class_id' => $class_id,
                        'section_id' => $section_id,
                        'session_id' => $session,
                        'fees_discount' => $fees_discount,
                        'route_pickup_point_id' => $route_pickup_point_id,
                        'vehroute_id' => $vehroute_id,
                    );
                    $fees_discounts = $this->input->post('discount_id');
                    $transport_feemaster = $this->input->post('transport_feemaster_id');
                    $sibling_id = $this->input->post('sibling_id');

                    if ($this->sch_setting_detail->student_form_multi_class == 'enabled') {
                        $multiclass_data = $this->input->post('multiclass');
                    } else {
                        $multiclass_data = "";
                    }
                    $trns_data_insert = array();

                    if (!empty($transport_feemaster)) {
                        foreach ($transport_feemaster as $transport_feemaster_key => $transport_feemaster_value) {
                            $trns_data_insert[] = array(
                                'student_session_id' => NULL,
                                'route_pickup_point_id' => $route_pickup_point_id,
                                'transport_feemaster_id' => $transport_feemaster_value,
                            );
                        }
                    }

                    $response_json = $this->student_model->addNewMethod($data_insert, $data_setting, $custom_value_array, $student_session, $fee_session_group_id, $fees_discounts, $trns_data_insert, $sibling_id, $multiclass_data);

                    $response = json_decode($response_json, true);
                    $external_registration_failed = false;
                    $external_error_message = '';

                    if ($response['status']) {
                        $student_id = $response['data']['student_id'];
                        $student_class_name = '';
                        $division_name = '';
                        if (!empty($class_id)) {
                            $class_row = $this->db->select('class')->from('classes')->where('id', $class_id)->get()->row();
                            if ($class_row) {
                                $student_class_name = $class_row->class;
                            }
                        }
                        if (!empty($section_id)) {
                            $section_row = $this->db->select('section')->from('sections')->where('id', $section_id)->get()->row();
                            if ($section_row) {
                                $division_name = $section_row->section;
                            }
                        }

                        $student_data = [
                            'firstname' => $this->input->post('firstname'),
                            'lastname' => $this->input->post('lastname'),
                            'permanent_address' => $this->input->post('permanent_address'),
                            'current_address' => $this->input->post('current_address'),
                            'dob' => $this->customlib->dateFormatToYYYYMMDD($this->input->post('dob')),
                            'mobileno' => $this->input->post('mobileno'),
                            'guardian_name' => $this->input->post('guardian_name'),
                            'guardian_phone' => $this->input->post('guardian_phone'),
                        ];

                        // Determine base URL (hard‑coded fallback)
                        $base_url = $this->input->get('base_url')
                            ? $this->input->get('base_url')
                            : ($this->input->post('base_url') ? $this->input->post('base_url') : 'http://13.235.134.150:8000');

                        // Pull student_id and password from the local add‑student response
                        $student_id = $response['data']['student_id'] ?? '';
                        $user_password = $response['data']['student_password'] ?? '';
                        // Ensure latest code is used
                        if (function_exists('opcache_reset')) {
                            opcache_reset();
                        }

                        $student_phone = !empty($student_data['mobileno']) ? $student_data['mobileno'] : '';
                        $guardian_phone = !empty($student_data['guardian_phone']) ? $student_data['guardian_phone'] : '';
                        $admission_no = !empty($response['data']['admission_no'])
                            ? $response['data']['admission_no']
                            : trim((string)$this->input->post('admission_no'));
                        if (empty($admission_no) && !empty($student_id)) {
                            $saved_student = $this->student_model->get($student_id);
                            if (!empty($saved_student['admission_no'])) {
                                $admission_no = $saved_student['admission_no'];
                            }
                        }

                        // Call external registration, supplying the generated credentials
                        $external_registration_result = $this->send_external_student_registration([
                            'name' => trim($student_data['firstname'] . ' ' . $student_data['lastname']),
                            'admission_no' => $admission_no,
                            'student_class' => $student_class_name,
                            'division' => $division_name,
                            'syllabus' => $syllabus,
                            'address' => !empty($student_data['permanent_address'])
                                ? $student_data['permanent_address']
                                : $student_data['current_address'],
                            'dob' => $student_data['dob'],
                            'student_phone' => $student_phone,
                            'phone_number' => $student_phone,
                            'mobileno' => $student_phone,
                            'guardian_name' => !empty($student_data['guardian_name']) ? $student_data['guardian_name'] : '',
                            'guardian_phone' => $guardian_phone,
                            'link' => 'https://school.onedusoft.in/site/userlogin'
                        ], $base_url, [
                            'username' => $this->student_login_prefix . $student_id,
                            'password' => $user_password,
                            'admission_no' => $admission_no,
                            'syllabus' => $syllabus
                        ]);


                        if (!$external_registration_result['success']) {
                            $external_registration_failed = true;
                            $external_error_message = $external_registration_result['message'];
                            $this->session->set_flashdata('error_message', $external_error_message);
                            $this->session->set_flashdata('error_msg', $external_error_message);
                            $this->session->set_flashdata('msg', '<div class="alert alert-warning">' . $external_error_message . '</div>');
                        }

                        $insert_id = $response['data']['student_id'];
                        $student_session_id = $response['data']['student_session_id'];
                        $parent_password = $response['data']['parent_password'];
                        $user_password = $response['data']['student_password'];




                        $upload_fields = [
                            "image" => "./uploads/student_images/",
                            "father_pic" => "./uploads/student_images/",
                            "mother_pic" => "./uploads/student_images/",
                            "guardian_pic" => "./uploads/student_images/",
                        ];

                        $update_student_data = [];
                        $total_image_failed_size = 0;

                        foreach ($upload_fields as $field_name => $upload_path) {

                            $update_student_data[$field_name] = null;

                            if (isset($_FILES[$field_name]) && !empty($_FILES[$field_name]['name'])) {
                                $img_name = $this->media_storage->fileupload($field_name, $upload_path);

                                if (IsNullOrEmptyString($img_name)) {

                                    $total_image_failed_size += $this->media_storage->getTmpFileSize($field_name);
                                    continue;
                                }


                                $update_student_data[$field_name] = str_replace('./', '', $upload_path) . $img_name;
                            }
                        }


                        if ($total_image_failed_size > 0) {
                            $this->saasvalidation->deleteResouceQuota('storage', $total_image_failed_size);
                        }


                        $this->student_model->studentUpdateByID($insert_id, $update_student_data);

                        $upload_dir_path = $this->customlib->getFolderPath() . './uploads/student_documents/' . $insert_id . '/';
                        $upload_directory = './uploads/student_documents/' . $insert_id . '/';
                        if (!is_dir($upload_dir_path) && !mkdir($upload_dir_path, 0755, true)) {
                            die("Error creating folder $upload_dir_path");
                        }

                        $docs = [
                            'first_doc' => 'first_title',
                            'second_doc' => 'second_title',
                            'fourth_doc' => 'fourth_title',
                            'fifth_doc' => 'fifth_title',
                        ];

                        $insert_student_docs = [];
                        $total_documents_failed_size = 0;

                        foreach ($docs as $file_field => $title_field) {
                            if (isset($_FILES[$file_field]) && !empty($_FILES[$file_field]['name'])) {
                                $title = $this->input->post($title_field);
                                $uploaded_file = $this->media_storage->fileupload($file_field, $upload_directory);

                                if (IsNullOrEmptyString($uploaded_file)) {

                                    $total_documents_failed_size += $this->media_storage->getTmpFileSize($file_field);
                                    continue;
                                }


                                $insert_student_docs[] = [
                                    'student_id' => $insert_id,
                                    'title' => $title,
                                    'doc' => $uploaded_file,
                                ];
                            }
                        }


                        if ($total_documents_failed_size > 0) {
                            $this->saasvalidation->deleteResouceQuota('storage', $total_documents_failed_size);
                        }

                        // Insert all successful documents at once
                        if (!empty($insert_student_docs)) {
                            $this->student_model->addBulkInsertdoc($insert_student_docs);
                        }


                        $sender_details = array('student_id' => $insert_id, 'student_phone' => $this->input->post('mobileno'), 'guardian_phone' => $this->input->post('guardian_phone'), 'student_email' => $this->input->post('email'), 'guardian_email' => $this->input->post('guardian_email'), 'student_session_id' => $student_session_id);

                        $this->mailsmsconf->mailsms('student_admission', $sender_details);

                        $student_login_detail = array('id' => $insert_id, 'credential_for' => 'student', 'first_name' => $this->input->post('firstname'), 'last_name' => $this->input->post('lastname'), 'username' => $this->student_login_prefix . $insert_id, 'password' => $user_password, 'contact_no' => $this->input->post('mobileno'), 'email' => $this->input->post('email'), 'admission_no' => $data_insert['admission_no'], 'student_session_id' => $student_session_id);

                        $this->mailsmsconf->mailsms('student_login_credential', $student_login_detail);

                        if ($sibling_id > 0) {
                        } else {
                            $parent_login_detail = array('id' => $insert_id, 'credential_for' => 'parent', 'username' => $this->parent_login_prefix . $insert_id, 'password' => $parent_password, 'contact_no' => $this->input->post('guardian_phone'), 'email' => $this->input->post('guardian_email'), 'admission_no' => $data_insert['admission_no'], 'student_session_id' => $student_session_id);
                            $this->mailsmsconf->mailsms('student_login_credential', $parent_login_detail);
                        }



                        $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('success_message') . '</div>');
                        redirect('student/create');
                    } else {
                        $err_msg = !empty($response['message']) ? $response['message'] : 'Failed to register student. Please try again.';
                        $this->session->set_flashdata('msg', '<div class="alert alert-danger">' . $err_msg . '</div>');
                        redirect('student/create');
                    }
                } else {

                    $data['error_message'] = $this->lang->line('admission_no') . ' ' . $admission_no . ' ' . $this->lang->line('already_exists');
                    $this->load->view('layout/header', $data);
                    $this->load->view('student/studentCreate', $data);
                    $this->load->view('layout/footer', $data);
                }
            } catch (Exception $e) {
                // Print the exception message for debugging or logging purposes
                echo 'Error: ' . $e->getMessage();
            }
        }
    }

    public function duplicate_class_section($value)
    {
        $this->form_validation->set_message('duplicate_class_section', $this->lang->line('class_with_same_section_already_taken'));
        return false;
    }


    // public function create()
    // {
    //     if (!$this->rbac->hasPrivilege('student', 'can_add')) {
    //         access_denied();
    //     }

    //     $data["month"] = $this->customlib->getMonthDropdown();
    //     $this->session->set_userdata('top_menu', 'Student Information');
    //     $this->session->set_userdata('sub_menu', 'student/create');
    //     $genderList                    = $this->customlib->getGender();
    //     $data['genderList']            = $genderList;
    //     $data['sch_setting']           = $this->sch_setting_detail;
    //     $data['title']                 = 'Add Student';
    //     $data['title_list']            = 'Recently Added Student';
    //     $data['adm_auto_insert']       = $this->sch_setting_detail->adm_auto_insert;
    //     $data["student_categorize"]    = 'class';
    //     $session                       = $this->setting_model->getCurrentSession();
    //     $data['feesessiongroup_model'] = $this->feesessiongroup_model->getFeesByGroup();
    //     $data['transport_fees']        = $this->transportfee_model->getSessionFees($session);
    //     $student_result                = $this->student_model->getRecentRecord();
    //     $data['studentlist']           = $student_result;
    //     $class                         = $this->class_model->get('', $classteacher = 'yes');

    //     $data['classlist']       = $class;
    //     $userdata                = $this->customlib->getUserData();
    //     $category                = $this->category_model->get();
    //     $data['categorylist']    = $category;
    //     $houses                  = $this->student_model->gethouselist();
    //     $data['houses']          = $houses;
    //     $data["bloodgroup"]      = $this->blood_group;
    //     $hostelList              = $this->hostel_model->get();
    //     $data['hostelList']      = $hostelList;
    //     $vehroute_result         = $this->vehroute_model->getRouteVehiclesList();
    //     $data['vehroutelist']    = $vehroute_result;

    //     //fees discount
    //     $feesdiscount_result     = $this->feediscount_model->get();
    //     $data['feediscountList'] = $feesdiscount_result;
    //     //fees discount

    //     $custom_fields           = $this->customfield_model->getByBelong('students');

    //     foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
    //         if ($custom_fields_value['validation']) {
    //             $custom_fields_id   = $custom_fields_value['id'];
    //             $custom_fields_name = $custom_fields_value['name'];
    //             $this->form_validation->set_rules("custom_fields[students][" . $custom_fields_id . "]", $custom_fields_name, 'trim|required');
    //         }
    //     }

    //     $this->form_validation->set_rules('file', $this->lang->line('image'), 'callback_handle_upload[file]');
    //     $this->form_validation->set_rules('first_doc', $this->lang->line('image'), 'callback_handle_uploadfordoc[first_doc]');
    //     $this->form_validation->set_rules('second_doc', $this->lang->line('image'), 'callback_handle_uploadfordoc[second_doc]');
    //     $this->form_validation->set_rules('fourth_doc', $this->lang->line('image'), 'callback_handle_uploadfordoc[fourth_doc]');
    //     $this->form_validation->set_rules('fifth_doc', $this->lang->line('image'), 'callback_handle_uploadfordoc[fifth_doc]');
    //     $this->form_validation->set_rules('firstname', $this->lang->line('first_name'), 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('gender', $this->lang->line('gender'), 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('dob', $this->lang->line('date_of_birth'), 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
    //     $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');

    //     if ($this->sch_setting_detail->guardian_name) {
    //         $this->form_validation->set_rules('guardian_name', $this->lang->line('guardian_name'), 'trim|required|xss_clean');
    //         $this->form_validation->set_rules('guardian_is', $this->lang->line('guardian'), 'trim|required|xss_clean');
    //     }

    //     $this->form_validation->set_rules(
    //         'email',
    //         $this->lang->line('email'),
    //         array(
    //             'valid_email',
    //             array('check_student_email_exists', array($this->student_model, 'check_student_email_exists')),
    //         )
    //     );

    //     $student_login = json_decode($this->sch_setting_detail->student_login);
    //     if ($this->sch_setting_detail->student_login != "null" && $this->sch_setting_detail->student_login != "") {
    //         if (in_array('mobile_number', $student_login)) {
    //             $this->form_validation->set_rules(
    //                 'mobileno',
    //                 $this->lang->line('mobile_no'),
    //                 array('xss_clean', array('check_student_mobile_exists', array($this->student_model, 'check_student_mobile_no_exists')),)
    //             );
    //         }
    //     }

    //     if ($this->sch_setting_detail->parent_login != "null" && $this->sch_setting_detail->student_login != "") {

    //         $parent_login = json_decode($this->sch_setting_detail->parent_login);
    //         if (in_array('guardian_phone', $parent_login)) {
    //             $this->form_validation->set_rules(
    //                 'guardian_phone',
    //                 $this->lang->line('guardian_phone'),
    //                 array('xss_clean', array('check_parent_mobile_exists', array($this->student_model, 'check_parent_mobile_no_exists')),)
    //             );
    //         } else {
    //             if ($this->sch_setting_detail->guardian_phone) {
    //                 $this->form_validation->set_rules('guardian_phone', $this->lang->line('guardian_phone'), 'trim|required|xss_clean');
    //             }
    //         }
    //     }

    //     $sibling_id = $this->input->post('sibling_id');
    //     if ($sibling_id > 0) {
    //     } else {
    //         $this->form_validation->set_rules(
    //             'guardian_email',
    //             $this->lang->line('guardian_email'),
    //             array(
    //                 'valid_email',
    //                 array('check_guardian_email_exists', array($this->student_model, 'check_guardian_email_exists')),
    //             )
    //         );
    //     }

    //     if (!$this->sch_setting_detail->adm_auto_insert) {
    //         $this->form_validation->set_rules('admission_no', $this->lang->line('admission_no'), 'trim|required|xss_clean|is_unique[students.admission_no]');
    //     }

    //     $transport_feemaster_id = $this->input->post('transport_feemaster_id');
    //     if (!empty($transport_feemaster_id)) {
    //         $this->form_validation->set_rules('vehroute_id', $this->lang->line('route_list'), 'trim|required|xss_clean');
    //         $this->form_validation->set_rules('route_pickup_point_id', $this->lang->line('pickup_point'), 'trim|required|xss_clean');
    //         $this->form_validation->set_rules('transport_feemaster_id[]', $this->lang->line('fees_month'), 'trim|required|xss_clean');
    //     }

    //     if ($this->form_validation->run() == false) {

    //         $this->load->view('layout/header', $data);
    //         $this->load->view('student/studentCreate', $data);
    //         $this->load->view('layout/footer', $data);
    //     } else {

    //         // try {

    //         // $saas_response=$this->saasvalidation->updateResouceQuota('no_of_student', 1);
    //         // if($saas_response){			

    //         $custom_field_post  = $this->input->post("custom_fields[students]");
    //         $custom_value_array = array();
    //         if (!empty($custom_field_post)) {

    //             foreach ($custom_field_post as $key => $value) {
    //                 $check_field_type = $this->input->post("custom_fields[students][" . $key . "]");
    //                 $field_value      = is_array($check_field_type) ? implode(",", $check_field_type) : $check_field_type;
    //                 $array_custom     = array(
    //                     'belong_table_id' => 0,
    //                     'custom_field_id' => $key,
    //                     'field_value'     => $field_value,
    //                 );
    //                 $custom_value_array[] = $array_custom;
    //             }
    //         }

    //         $class_id              = $this->input->post('class_id');
    //         $section_id            = $this->input->post('section_id');
    //         $fees_discount         = $this->input->post('fees_discount');
    //         $route_pickup_point_id = $this->input->post('route_pickup_point_id');
    //         $vehroute_id           = $this->input->post('vehroute_id');

    //         if (empty($vehroute_id)) {
    //             $vehroute_id = null;
    //         }
    //         $hostel_room_id = $this->input->post('hostel_room_id');

    //         if (empty($route_pickup_point_id)) {
    //             $route_pickup_point_id = null;
    //         }

    //         if (empty($hostel_room_id)) {
    //             $hostel_room_id = 0;
    //         }

    //         $data_insert = array(
    //             'firstname'         => $this->input->post('firstname'),
    //             'rte'               => $this->input->post('rte'),
    //             'state'             => $this->input->post('state'),
    //             'city'              => $this->input->post('city'),
    //             'pincode'           => $this->input->post('pincode'),
    //             'cast'              => $this->input->post('cast'),
    //             'previous_school'   => $this->input->post('previous_school'),
    //             'dob'               => $this->customlib->dateFormatToYYYYMMDD($this->input->post('dob')),
    //             'current_address'   => $this->input->post('current_address'),
    //             'permanent_address' => $this->input->post('permanent_address'),
    //             'adhar_no'          => $this->input->post('adhar_no'),
    //             'samagra_id'        => $this->input->post('samagra_id'),
    //             'bank_account_no'   => $this->input->post('bank_account_no'),
    //             'bank_name'         => $this->input->post('bank_name'),
    //             'ifsc_code'         => $this->input->post('ifsc_code'),
    //             'guardian_email'    => $this->input->post('guardian_email'),
    //             'gender'            => $this->input->post('gender'),
    //             'guardian_name'     => $this->input->post('guardian_name'),
    //             'guardian_relation' => $this->input->post('guardian_relation'),
    //             'guardian_phone'    => $this->input->post('guardian_phone'),
    //             'guardian_address'  => $this->input->post('guardian_address'),
    //             'hostel_room_id'    => $hostel_room_id,
    //             'note'              => $this->input->post('note'),
    //             'is_active'         => 'yes',
    //         );

    //         if ($this->sch_setting_detail->guardian_occupation) {
    //             $data_insert['guardian_occupation'] = $this->input->post('guardian_occupation');
    //         }

    //         $house             = $this->input->post('house');
    //         $blood_group       = $this->input->post('blood_group');
    //         $measurement_date  = $this->input->post('measure_date');
    //         $roll_no           = $this->input->post('roll_no');
    //         $lastname          = $this->input->post('lastname');
    //         $middlename        = $this->input->post('middlename');
    //         $category_id       = $this->input->post('category_id');
    //         $religion          = $this->input->post('religion');
    //         $mobileno          = $this->input->post('mobileno');
    //         $email             = $this->input->post('email');
    //         $admission_date    = $this->input->post('admission_date');
    //         $height            = $this->input->post('height');
    //         $weight            = $this->input->post('weight');
    //         $father_name       = $this->input->post('father_name');
    //         $father_phone      = $this->input->post('father_phone');
    //         $father_occupation = $this->input->post('father_occupation');
    //         $mother_name       = $this->input->post('mother_name');
    //         $mother_phone      = $this->input->post('mother_phone');
    //         $mother_occupation = $this->input->post('mother_occupation');

    //         if ($this->sch_setting_detail->guardian_name) {
    //             $data_insert['guardian_is'] = $this->input->post('guardian_is');
    //         }
    //         if (isset($measurement_date)) {
    //             $data_insert['measurement_date'] = $this->customlib->dateFormatToYYYYMMDD($this->input->post('measure_date'));
    //         }
    //         if (isset($house)) {
    //             $data_insert['school_house_id'] = $this->input->post('house');
    //         }
    //         if (isset($blood_group)) {
    //             $data_insert['blood_group'] = $this->input->post('blood_group');
    //         }
    //         if (isset($roll_no)) {
    //             $data_insert['roll_no'] = $this->input->post('roll_no');
    //         }
    //         if (isset($lastname)) {
    //             $data_insert['lastname'] = $this->input->post('lastname');
    //         }
    //         if (isset($middlename)) {
    //             $data_insert['middlename'] = $this->input->post('middlename');
    //         }
    //         if (isset($category_id)) {
    //             $data_insert['category_id'] = $this->input->post('category_id');
    //         }
    //         if (isset($religion)) {
    //             $data_insert['religion'] = $this->input->post('religion');
    //         }
    //         if (isset($mobileno)) {
    //             $data_insert['mobileno'] = $this->input->post('mobileno');
    //         }
    //         if (isset($email)) {
    //             $data_insert['email'] = $this->input->post('email');
    //         }
    //         if (isset($admission_date)) {
    //             $data_insert['admission_date'] = $this->customlib->dateFormatToYYYYMMDD($this->input->post('admission_date'));
    //         }
    //         if (isset($height)) {
    //             $data_insert['height'] = $this->input->post('height');
    //         }
    //         if (isset($weight)) {
    //             $data_insert['weight'] = $this->input->post('weight');
    //         }
    //         if (isset($father_name)) {
    //             $data_insert['father_name'] = $this->input->post('father_name');
    //         }
    //         if (isset($father_phone)) {
    //             $data_insert['father_phone'] = $this->input->post('father_phone');
    //         }
    //         if (isset($father_occupation)) {
    //             $data_insert['father_occupation'] = $this->input->post('father_occupation');
    //         }
    //         if (isset($mother_name)) {
    //             $data_insert['mother_name'] = $this->input->post('mother_name');
    //         }
    //         if (isset($mother_phone)) {
    //             $data_insert['mother_phone'] = $this->input->post('mother_phone');
    //         }
    //         if (isset($mother_occupation)) {
    //             $data_insert['mother_occupation'] = $this->input->post('mother_occupation');
    //         }

    //         $fee_session_group_id = $this->input->post('fee_session_group_id');

    //         $insert                            = true;
    //         $data_setting                      = array();
    //         $data_setting['id']                = $this->sch_setting_detail->id;
    //         $data_setting['adm_auto_insert']   = $this->sch_setting_detail->adm_auto_insert;
    //         $data_setting['adm_update_status'] = $this->sch_setting_detail->adm_update_status;
    //         $admission_no                      = 0;

    //         if ($this->sch_setting_detail->adm_auto_insert) {
    //             if ($this->sch_setting_detail->adm_update_status) {

    //                 $admission_no = $this->sch_setting_detail->adm_prefix . $this->sch_setting_detail->adm_start_from;

    //                 $last_student = $this->student_model->lastRecord();
    //                 if (!empty($last_student)) {

    //                     $last_admission_digit = str_replace($this->sch_setting_detail->adm_prefix, "", $last_student->admission_no);

    //                     $admission_no                = $this->sch_setting_detail->adm_prefix . sprintf("%0" . $this->sch_setting_detail->adm_no_digit . "d", $last_admission_digit + 1);
    //                     $data_insert['admission_no'] = $admission_no;
    //                 } else {
    //                     $admission_no                = $this->sch_setting_detail->adm_prefix . $this->sch_setting_detail->adm_start_from;
    //                     $data_insert['admission_no'] = $admission_no;
    //                 }
    //             } else {
    //                 $admission_no                = $this->sch_setting_detail->adm_prefix . $this->sch_setting_detail->adm_start_from;
    //                 $data_insert['admission_no'] = $admission_no;
    //             }

    //             $admission_no_exists = $this->student_model->check_adm_exists($admission_no);
    //             if ($admission_no_exists) {
    //                 $insert = false;
    //             }
    //         } else {
    //             $data_insert['admission_no'] = $this->input->post('admission_no');
    //         }

    //         if (empty($_FILES["file"])) {
    //             if ($this->input->post('gender') == 'Female') {
    //                 $data_insert['image'] = 'uploads/student_images/default_female.jpg';
    //             } else {
    //                 $data_insert['image'] = 'uploads/student_images/default_male.jpg';
    //             }
    //         }

    //         if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
    //             $img_name             = $this->media_storage->fileupload("file", "./uploads/student_images/");
    //             $data_insert['image'] = "uploads/student_images/" . $img_name;
    //         }

    //         if (isset($_FILES["father_pic"]) && !empty($_FILES['father_pic']['name'])) {
    //             $img_name                  = $this->media_storage->fileupload("father_pic", "./uploads/student_images/");
    //             $data_insert['father_pic'] = "uploads/student_images/" . $img_name;
    //         }

    //         if (isset($_FILES["mother_pic"]) && !empty($_FILES['mother_pic']['name'])) {
    //             $img_name                  = $this->media_storage->fileupload("mother_pic", "./uploads/student_images/");
    //             $data_insert['mother_pic'] = "uploads/student_images/" . $img_name;
    //         }

    //         if (isset($_FILES["guardian_pic"]) && !empty($_FILES['guardian_pic']['name'])) {
    //             $img_name                    = $this->media_storage->fileupload("guardian_pic", "./uploads/student_images/");
    //             $data_insert['guardian_pic'] = "uploads/student_images/" . $img_name;
    //         }

    //         if ($insert) {
    //             $data_insert['created_by'] = $this->session->userdata['admin']['id'];

    //             $insert_id = $this->student_model->add($data_insert, $data_setting);
    //             if (!empty($custom_value_array)) {
    //                 $this->customfield_model->insertRecord($custom_value_array, $insert_id);
    //             }

    //             $data_new = array(
    //                 'student_id'            => $insert_id,
    //                 'class_id'              => $class_id,
    //                 'section_id'            => $section_id,
    //                 'session_id'            => $session,
    //                 'fees_discount'         => $fees_discount,
    //                 'route_pickup_point_id' => $route_pickup_point_id,
    //                 'vehroute_id'           => $vehroute_id,
    //             );
    //             $student_session_id     = $this->student_model->add_student_session($data_new);
    //             $transport_feemaster_id = $this->input->post('transport_feemaster_id');

    //             if ($fee_session_group_id) {
    //                 $this->studentfeemaster_model->assign_bulk_fees($fee_session_group_id, $student_session_id, array());
    //             }

    //             //*** assign fees discount ***//
    //             $discount_id = $this->input->post('discount_id[]');
    //             if (!empty($discount_id)) {
    //                 foreach ($discount_id as $key => $value) {
    //                     $insert_array = array(
    //                         'student_session_id' => $student_session_id,
    //                         'fees_discount_id'   => $value,
    //                     );
    //                     $this->feediscount_model->allotdiscount($insert_array);
    //                 }
    //             }
    //             //*** assign fees discount ***//

    //             if (!empty($transport_feemaster_id)) {
    //                 $trns_data_insert = array();
    //                 foreach ($transport_feemaster_id as $transport_feemaster_key => $transport_feemaster_value) {
    //                     $trns_data_insert[] = array(
    //                         'student_session_id'     => $student_session_id,
    //                         'route_pickup_point_id'  => $route_pickup_point_id,
    //                         'transport_feemaster_id' => $transport_feemaster_value,
    //                     );
    //                 }

    //                 $student_session_is = $this->studenttransportfee_model->add($trns_data_insert, $student_session_id, array(), $route_pickup_point_id);
    //             }

    //             $user_password = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);

    //             $sibling_id         = $this->input->post('sibling_id');
    //             $data_student_login = array(
    //                 'username' => $this->student_login_prefix . $insert_id,
    //                 'password' => $user_password,
    //                 'user_id'  => $insert_id,
    //                 'role'     => 'student',
    //                 'lang_id'  => $this->sch_setting_detail->lang_id,
    //             );

    //             $this->user_model->add($data_student_login);

    //             if ($sibling_id > 0) {
    //                 $student_sibling = $this->student_model->get($sibling_id);
    //                 $update_student  = array(
    //                     'id'        => $insert_id,
    //                     'parent_id' => $student_sibling['parent_id'],
    //                 );
    //                 $student_sibling = $this->student_model->add($update_student);
    //             } else {
    //                 $parent_password   = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);
    //                 $temp              = $insert_id;
    //                 $data_parent_login = array(
    //                     'username' => $this->parent_login_prefix . $insert_id,
    //                     'password' => $parent_password,
    //                     'user_id'  => 0,
    //                     'role'     => 'parent',
    //                     'childs'   => $temp,
    //                 );
    //                 $ins_parent_id  = $this->user_model->add($data_parent_login);
    //                 $update_student = array(
    //                     'id'        => $insert_id,
    //                     'parent_id' => $ins_parent_id,
    //                 );
    //                 $this->student_model->add($update_student);
    //             }

    //             $upload_dir_path  = $this->customlib->getFolderPath() . './uploads/student_documents/' . $insert_id . '/';
    //             $upload_directory = './uploads/student_documents/' . $insert_id . '/';
    //             if (!is_dir($upload_dir_path) && !mkdir($upload_dir_path, 0755, true)) {
    //                 die("Error creating folder $upload_dir_path");
    //             }

    //             if (isset($_FILES["first_doc"]) && !empty($_FILES['first_doc']['name'])) {

    //                 $first_title = $this->input->post('first_title');
    //                 $imp         = $this->media_storage->fileupload("first_doc", $upload_directory);
    //                 $data_img    = array('student_id' => $insert_id, 'title' => $first_title, 'doc' => $imp);
    //                 $this->student_model->adddoc($data_img);
    //             }

    //             if (isset($_FILES["second_doc"]) && !empty($_FILES['second_doc']['name'])) {
    //                 $second_title = $this->input->post('second_title');
    //                 $imp          = $this->media_storage->fileupload("second_doc", $upload_directory);
    //                 $data_img     = array('student_id' => $insert_id, 'title' => $second_title, 'doc' => $imp);
    //                 $this->student_model->adddoc($data_img);
    //             }

    //             if (isset($_FILES["fourth_doc"]) && !empty($_FILES['fourth_doc']['name'])) {
    //                 $fourth_title = $this->input->post('fourth_title');
    //                 $imp          = $this->media_storage->fileupload("fourth_doc", $upload_directory);
    //                 $data_img     = array('student_id' => $insert_id, 'title' => $fourth_title, 'doc' => $imp);
    //                 $this->student_model->adddoc($data_img);
    //             }

    //             if (isset($_FILES["fifth_doc"]) && !empty($_FILES['fifth_doc']['name'])) {
    //                 $fifth_title = $this->input->post('fifth_title');
    //                 $imp         = $this->media_storage->fileupload("fifth_doc", $upload_directory);
    //                 $data_img    = array('student_id' => $insert_id, 'title' => $fifth_title, 'doc' => $imp);
    //                 $this->student_model->adddoc($data_img);
    //             }

    //             $sender_details = array('student_id' => $insert_id, 'student_phone' => $this->input->post('mobileno'), 'guardian_phone' => $this->input->post('guardian_phone'), 'student_email' => $this->input->post('email'), 'guardian_email' => $this->input->post('guardian_email'), 'student_session_id' => $student_session_id);

    //             $this->mailsmsconf->mailsms('student_admission', $sender_details);

    //             $student_login_detail = array('id' => $insert_id, 'credential_for' => 'student', 'first_name' => $this->input->post('firstname'), 'last_name' => $this->input->post('lastname'), 'username' => $this->student_login_prefix . $insert_id, 'password' => $user_password, 'contact_no' => $this->input->post('mobileno'), 'email' => $this->input->post('email'), 'admission_no' => $data_insert['admission_no'], 'student_session_id' => $student_session_id);

    //             $this->mailsmsconf->mailsms('student_login_credential', $student_login_detail);

    //             if ($sibling_id > 0) {
    //             } else {
    //                 $parent_login_detail = array('id' => $insert_id, 'credential_for' => 'parent', 'username' => $this->parent_login_prefix . $insert_id, 'password' => $parent_password, 'contact_no' => $this->input->post('guardian_phone'), 'email' => $this->input->post('guardian_email'), 'admission_no' => $data_insert['admission_no'], 'student_session_id' => $student_session_id);
    //                 $this->mailsmsconf->mailsms('student_login_credential', $parent_login_detail);
    //             }

    //             //generate student id card
    //             $student_details  = $this->student_model->get($insert_id);
    //             $scan_type = $this->sch_setting_detail->scan_code_type;
    //             $this->customlib->generatebarcode($student_details['admission_no'], $student_details['id'], $scan_type);
    //             //generate student id card

    //             $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('success_message') . '</div>');
    //             redirect('student/create');
    //         } else {

    //             $data['error_message'] = $this->lang->line('admission_no') . ' ' . $admission_no . ' ' . $this->lang->line('already_exists');
    //             $this->load->view('layout/header', $data);
    //             $this->load->view('student/studentCreate', $data);
    //             $this->load->view('layout/footer', $data);
    //         }

    //     }
    // }

    public function multihandle_upload($str, $var)
    {

        if (!isset($_FILES['first_doc']['name']) || empty($_FILES['first_doc']['name'][0])) {
            $this->form_validation->set_message('multihandle_upload', $this->lang->line('the_document_field_is_required'));
            return false;
        }

        $error = $_FILES['first_doc']['error'][0];

        if ($error !== UPLOAD_ERR_OK) {

            if ($error == UPLOAD_ERR_INI_SIZE || $error == UPLOAD_ERR_FORM_SIZE) {
                $this->form_validation->set_message('multihandle_upload', $this->lang->line('no_space_left_on_disk_please_check_your_disk_space_as_per_plan'));
                return false;
            }

            $this->form_validation->set_message('multihandle_upload', "File upload error: " . $error);
            return false;
        }

        if (isset($_FILES['first_doc']['name']) && !empty($_FILES['first_doc']['name'])) {

            $image_validate = $this->config->item('file_validate');
            $result = $this->filetype_model->get();
            $file_size_shoud_be_less_than = array();
            $file_type_not_allowed = array();
            foreach ($_FILES['first_doc']['name'] as $key => $files_value) {
                $file_type = $_FILES['first_doc']['type'][$key];
                $file_size = $_FILES['first_doc']["size"][$key];
                $file_name = $_FILES['first_doc']['name'][$key];
                $allowed_extension = array_map('trim', array_map('strtolower', explode(',', $result->file_extension)));
                $allowed_mime_type = array_map('trim', array_map('strtolower', explode(',', $result->file_mime)));
                $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                $message = "";
                if ($files = filesize($_FILES['first_doc']['tmp_name'][$key])) {

                    if (!in_array($file_type, $allowed_mime_type)) {

                        $file_type_not_allowed[] = 0;
                    }
                    if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {

                        $file_type_not_allowed[] = 0;
                    }
                    if ($file_size > $result->file_size) {

                        $file_size_shoud_be_less_than[] = 0;
                    }
                } else {
                }
            }

            if (in_array(0, $file_type_not_allowed)) {

                $this->form_validation->set_message('multihandle_upload', $this->lang->line('file_type_not_allowed'));
                $file_type_not_allowed[] = 0;
                return false;
            }

            if (in_array(0, $file_size_shoud_be_less_than)) {

                $this->form_validation->set_message('multihandle_upload', $this->lang->line('file_size_shoud_be_less_than') . number_format($image_validate['upload_size'] / 1048576, 2) . " MB");
                return false;
            }
        }
        return true;
    }

    public function create_doc()
    {
        $this->form_validation->set_rules('first_title', $this->lang->line('title'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('first_doc', $this->lang->line('file'), 'callback_multihandle_upload[first_doc]');
        $storage_array = "first_doc";
        $this->form_validation->set_rules('validate_storage', $this->lang->line('storage'), "callback_validateCanUploadFile[$storage_array]");

        if ($this->form_validation->run() == false) {
            $msg = array(
                'first_title' => form_error('first_title'),
                'first_doc' => form_error('first_doc'),
                'validate_storage' => form_error('validate_storage'),
            );
            $array = array('status' => 'fail', 'error' => $msg, 'message' => '');
        } else {
            try {
                $student_id = $this->input->post('student_id');
                $first_title = $this->input->post('first_title');
                $upload_file_sizes = $this->media_storage->getTmpMultipleFileSize("first_doc");
                $this->saasvalidation->updateResouceQuota('storage', $upload_file_sizes);
                $uploaded_files = $this->media_storage->fileuploadMultiple("first_doc", './uploads/student_documents/' . $student_id . '/');

                $insert_data = [];
                if ($uploaded_files && is_array($uploaded_files)) {

                    foreach ($uploaded_files['uploaded'] as $file_name) {
                        $insert_data[] = [
                            'student_id' => $student_id,
                            'doc' => $file_name['saved_name'],
                            'title' => $first_title,
                        ];
                    }
                    $this->student_model->addMultipleDocs($insert_data);
                } else {
                    $this->saasvalidation->deleteResouceQuota('storage', $upload_file_sizes);
                }

                $msg = $this->lang->line('success_message');

                $array = array('status' => 'success', 'error' => '', 'message' => $msg);
            } catch (Exception $e) {
                $array = array('status' => 'fail', 'error' => array('exception' => $e->getMessage()), 'message' => '');
            }
        }
        echo json_encode($array);
    }

    public function handle_uploadcreate_doc()
    {
        $image_validate = $this->config->item('file_validate');
        $result = $this->filetype_model->get();

        for ($i = 0; $i < count($_FILES['first_doc']['name']); $i++) {

            if (isset($_FILES["first_doc"]) && !empty($_FILES['first_doc']['name'][$i])) {

                $file_type = $_FILES["first_doc"]['type'][$i];
                $file_size = $_FILES["first_doc"]["size"][$i];
                $file_name = $_FILES["first_doc"]["name"][$i];

                $allowed_extension = array_map('trim', array_map('strtolower', explode(',', $result->file_extension)));
                $allowed_mime_type = array_map('trim', array_map('strtolower', explode(',', $result->file_mime)));
                $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mtype = finfo_file($finfo, $_FILES['first_doc']['tmp_name'][$i]);
                finfo_close($finfo);

                if (!in_array($mtype, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_uploadcreate_doc', $this->lang->line('file_type_not_allowed'));
                    return false;
                }

                if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_uploadcreate_doc', $this->lang->line('extension_not_allowed'));
                    return false;
                }
                if ($file_size > $result->file_size) {
                    $this->form_validation->set_message('handle_uploadcreate_doc', $this->lang->line('file_size_shoud_be_less_than') . number_format($result->file_size / 1048576, 2) . " MB");
                    return false;
                }

                return true;
            } else {
                $this->form_validation->set_message('handle_uploadcreate_doc', $this->lang->line('the_document_field_is_required'));
                return false;
            }
        }
        return true;
    }


    public function handle_father_upload()
    {
        $image_validate = $this->config->item('image_validate');
        $result = $this->filetype_model->get();
        if (isset($_FILES["father_pic"]) && !empty($_FILES['father_pic']['name'])) {

            $file_type = $_FILES["father_pic"]['type'];
            $file_size = $_FILES["father_pic"]["size"];
            $file_name = $_FILES["father_pic"]["name"];

            $allowed_extension = array_map('trim', array_map('strtolower', explode(',', $result->image_extension)));
            $allowed_mime_type = array_map('trim', array_map('strtolower', explode(',', $result->image_mime)));
            $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if ($files = @getimagesize($_FILES['father_pic']['tmp_name'])) {

                if (!in_array($files['mime'], $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_father_upload', $this->lang->line('file_type_not_allowed'));
                    return false;
                }
                if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_father_upload', $this->lang->line('extension_not_allowed'));
                    return false;
                }
                if ($file_size > $result->image_size) {
                    $this->form_validation->set_message('handle_father_upload', $this->lang->line('file_size_shoud_be_less_than') . number_format($result->image_size / 1048576, 2) . " MB");
                    return false;
                }
            } else {
                $this->form_validation->set_message('handle_father_upload', $this->lang->line('file_type_extension_error_uploading_image'));
                return false;
            }

            return true;
        }
        return true;
    }

    public function handle_mother_upload()
    {
        $image_validate = $this->config->item('image_validate');
        $result = $this->filetype_model->get();
        if (isset($_FILES["mother_pic"]) && !empty($_FILES['mother_pic']['name'])) {

            $file_type = $_FILES["mother_pic"]['type'];
            $file_size = $_FILES["mother_pic"]["size"];
            $file_name = $_FILES["mother_pic"]["name"];

            $allowed_extension = array_map('trim', array_map('strtolower', explode(',', $result->image_extension)));
            $allowed_mime_type = array_map('trim', array_map('strtolower', explode(',', $result->image_mime)));
            $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if ($files = @getimagesize($_FILES['mother_pic']['tmp_name'])) {

                if (!in_array($files['mime'], $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_mother_upload', $this->lang->line('file_type_not_allowed'));
                    return false;
                }
                if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_mother_upload', $this->lang->line('extension_not_allowed'));
                    return false;
                }
                if ($file_size > $result->image_size) {
                    $this->form_validation->set_message('handle_mother_upload', $this->lang->line('file_size_shoud_be_less_than') . number_format($result->image_size / 1048576, 2) . " MB");
                    return false;
                }
            } else {
                $this->form_validation->set_message('handle_mother_upload', $this->lang->line('file_type_extension_error_uploading_image'));
                return false;
            }

            return true;
        }
        return true;
    }

    public function handle_guardian_upload()
    {
        $image_validate = $this->config->item('image_validate');
        $result = $this->filetype_model->get();
        if (isset($_FILES["guardian_pic"]) && !empty($_FILES['guardian_pic']['name'])) {

            $file_type = $_FILES["guardian_pic"]['type'];
            $file_size = $_FILES["guardian_pic"]["size"];
            $file_name = $_FILES["guardian_pic"]["name"];

            $allowed_extension = array_map('trim', array_map('strtolower', explode(',', $result->image_extension)));
            $allowed_mime_type = array_map('trim', array_map('strtolower', explode(',', $result->image_mime)));
            $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if ($files = @getimagesize($_FILES['guardian_pic']['tmp_name'])) {

                if (!in_array($files['mime'], $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_guardian_upload', $this->lang->line('file_type_not_allowed'));
                    return false;
                }
                if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_guardian_upload', $this->lang->line('extension_not_allowed'));
                    return false;
                }
                if ($file_size > $result->image_size) {
                    $this->form_validation->set_message('handle_guardian_upload', $this->lang->line('file_size_shoud_be_less_than') . number_format($result->image_size / 1048576, 2) . " MB");
                    return false;
                }
            } else {
                $this->form_validation->set_message('handle_guardian_upload', $this->lang->line('file_type_extension_error_uploading_image'));
                return false;
            }

            return true;
        }
        return true;
    }

    public function sendpassword()
    {
        $student_login_detail = array('id' => $this->input->post('student_id'), 'credential_for' => 'student', 'username' => $this->input->post('username'), 'password' => $this->input->post('password'), 'contact_no' => $this->input->post('contact_no'), 'email' => $this->input->post('email'), 'admission_no' => $this->input->post('admission_no'), 'student_session_id' => $this->input->post('student_session_id'));

        $msg = $this->mailsmsconf->mailsms('student_login_credential', $student_login_detail);
    }

    public function send_parent_password()
    {
        $parent_login_detail = array('id' => $this->input->post('student_id'), 'credential_for' => 'parent', 'username' => $this->input->post('username'), 'password' => $this->input->post('password'), 'contact_no' => $this->input->post('contact_no'), 'email' => $this->input->post('email'), 'admission_no' => $this->input->post('admission_no'), 'student_session_id' => $this->input->post('student_session_id'));

        $msg = $this->mailsmsconf->mailsms('student_login_credential', $parent_login_detail);
    }

    private function send_external_student_registration($payload, $base_url = 'http://13.235.134.150:8000', $credentials = null)
    {
        $url = rtrim($base_url, '/') . '/api/v1/register-student';

        if (!function_exists('curl_init')) {
            $message = 'cURL is not enabled on this server. Please enable cURL and try again.';
            log_message('error', $message . ' (URL: ' . $url . ')');
            return array('success' => false, 'message' => $message);
        }

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'X-API-Key: miki-external-secret-key-2024',
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        curl_setopt($ch, CURLOPT_FAILONERROR, false);

        $external_response_body = curl_exec($ch);
        $external_httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $external_errno = curl_errno($ch);
        $external_error = curl_error($ch);
        curl_close($ch);
        // Log the full registration response and HTTP code for troubleshooting
        log_message('debug', 'Register response body: ' . $external_response_body . ' | HTTP ' . $external_httpCode);

        if ($external_errno || $external_response_body === false || $external_httpCode < 200 || $external_httpCode >= 300) {
            $message = 'External registration failed';
            if ($external_errno) {
                $message .= ': ' . $external_error;
            } elseif ($external_response_body === false) {
                $message .= ': no response received';
            } else {
                $message .= ': HTTP ' . $external_httpCode . ' - ' . $external_response_body;
            }

            log_message('error', $message . ' (URL: ' . $url . ')');
            return array('success' => false, 'message' => $message);
        }

        $external_decoded = json_decode($external_response_body, true);
        // Accept integer 1, string 'success', and 'already_registered' as a successful status
        if (json_last_error() !== JSON_ERROR_NONE || empty($external_decoded['status']) || !in_array(strtolower((string) $external_decoded['status']), ['1', 'success', 'already_registered'])) {
            $message = 'External registration returned invalid response: ' . $external_response_body;
            log_message('error', $message . ' (URL: ' . $url . ')');
            return array('success' => false, 'message' => $message);
        }

        // Log the full register response to help identify the objectId field name
        log_message('debug', 'External registration response: ' . $external_response_body);

        $objectId = '';
        // Try a list of known keys for the ObjectId returned by the register‑student API.
        // This makes the extraction resilient to future changes in the response format.
        if (is_array($external_decoded)) {
            $candidates = [
                $external_decoded['student_id'] ?? null,
                $external_decoded['id'] ?? null,
                $external_decoded['data']['student_id'] ?? null,
                $external_decoded['data']['id'] ?? null,
                $external_decoded['data']['_id'] ?? null,
                $external_decoded['_id'] ?? null,
            ];
            foreach ($candidates as $cand) {
                if (!empty($cand) && preg_match('/^[a-f0-9]{24}$/i', $cand)) {
                    $objectId = $cand;
                    break;
                }
            }
        }
        // Fallback: pull any 24‑char hex string from the raw response body.
        if (empty($objectId) && preg_match('/[a-f0-9]{24}/i', $external_response_body, $matches)) {
            $objectId = $matches[0];
        }

        if (empty($objectId)) {
            log_message('error', 'Could not extract objectId from register response. Credentials will be sent without student_id. Response was: ' . $external_response_body);
        }

        if (!empty($credentials)) {
            // Debug: log URL and payload before storing credentials
            log_message('debug', 'Store‑credentials URL: ' . rtrim($base_url, '/') . '/api/v1/edusoft/store-credentials');
            $store_credentials_url = rtrim($base_url, '/') . '/api/v1/edusoft/store-credentials';
            $cred_payload = [
                'student_id'   => $objectId,
                'username'     => isset($credentials['username']) ? $credentials['username'] : '',
                'password'     => isset($credentials['password']) ? $credentials['password'] : '',
                'admission_no' => !empty($credentials['admission_no'])
                    ? $credentials['admission_no']
                    : (!empty($payload['admission_no']) ? $payload['admission_no'] : ''),
                'syllabus'     => !empty($credentials['syllabus'])
                    ? $credentials['syllabus']
                    : (!empty($payload['syllabus']) ? $payload['syllabus'] : '')
            ];

            $ch2 = curl_init($store_credentials_url);
            curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch2, CURLOPT_POST, true);
            curl_setopt($ch2, CURLOPT_POSTFIELDS, json_encode($cred_payload));
            curl_setopt($ch2, CURLOPT_HTTPHEADER, [
                'X-API-Key: edusoft-external-secret-key-2024',
                'Content-Type: application/json'
            ]);
            curl_setopt($ch2, CURLOPT_CONNECTTIMEOUT, 10);
            curl_setopt($ch2, CURLOPT_TIMEOUT, 20);
            curl_setopt($ch2, CURLOPT_FAILONERROR, false);

            $cred_response_body = curl_exec($ch2);
            $cred_httpCode = curl_getinfo($ch2, CURLINFO_HTTP_CODE);
            $cred_errno = curl_errno($ch2);
            $cred_error = curl_error($ch2);
            curl_close($ch2);
            // Log the raw response, HTTP code and any curl error
            log_message(
                'debug',
                'Credentials store response: ' . $cred_response_body .
                ' | HTTP ' . $cred_httpCode .
                ($cred_errno ? ' | Curl error: ' . $cred_error : '')
            );
            if ($cred_errno || $cred_response_body === false || $cred_httpCode < 200 || $cred_httpCode >= 300) {
                $message = 'External credentials store failed';
                if ($cred_errno) {
                    $message .= ': ' . $cred_error;
                } elseif ($cred_response_body === false) {
                    $message .= ': no response received';
                } else {
                    $message .= ': HTTP ' . $cred_httpCode . ' - ' . $cred_response_body;
                }

                log_message('error', $message . ' (URL: ' . $store_credentials_url . ')');
                return array('success' => false, 'message' => $message);
            }
        }

        return array('success' => true, 'message' => '');
    }

    private function send_external_student_update($payload, $base_url = 'http://13.235.134.150:8000')
    {
        if (!function_exists('curl_init')) {
            return array('success' => false, 'message' => 'cURL is not enabled');
        }

        $endpoints = [
            [
                'url' => rtrim($base_url, '/') . '/api/v1/edusoft/update-student',
                'key' => 'edusoft-external-secret-key-2024',
            ],
            [
                'url' => rtrim($base_url, '/') . '/api/v1/update-student',
                'key' => 'miki-external-secret-key-2024',
            ],
        ];

        $last_error = '';
        foreach ($endpoints as $ep) {
            $ch = curl_init($ep['url']);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'X-API-Key: ' . $ep['key'],
                'Content-Type: application/json'
            ]);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
            curl_setopt($ch, CURLOPT_TIMEOUT, 12);
            curl_setopt($ch, CURLOPT_FAILONERROR, false);

            $body = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $errno = curl_errno($ch);
            $err = curl_error($ch);
            curl_close($ch);

            if (!$errno && $body !== false && $code >= 200 && $code < 300) {
                log_message('debug', 'External student update synced (' . $ep['url'] . '): ' . $body);
                return array('success' => true, 'message' => '');
            }

            $last_error = $errno ? $err : ('HTTP ' . $code . ' - ' . $body);
            if ($code !== 404 && $code !== 405) {
                break;
            }
        }

        log_message('error', 'External student update failed: ' . $last_error);
        return array('success' => false, 'message' => $last_error);
    }

    public function import()
    {



        if (!$this->rbac->hasPrivilege('import_student', 'can_view')) {
            access_denied();
        }
        $data['title'] = $this->lang->line('import_student');
        $data['title_list'] = $this->lang->line('recently_added_student');
        $session = $this->setting_model->getCurrentSession();
        $class = $this->class_model->get('', $classteacher = 'yes');
        $data['classlist'] = $class;
        $userdata = $this->customlib->getUserData();

        $category = $this->category_model->get();

        $fields = array('admission_no', 'roll_no', 'firstname', 'middlename', 'lastname', 'gender', 'dob', 'category_id', 'religion', 'cast', 'mobileno', 'email', 'admission_date', 'blood_group', 'school_house_id', 'height', 'weight', 'measurement_date', 'father_name', 'father_phone', 'father_occupation', 'mother_name', 'mother_phone', 'mother_occupation', 'guardian_is', 'guardian_name', 'guardian_relation', 'guardian_email', 'guardian_phone', 'guardian_occupation', 'guardian_address', 'current_address', 'permanent_address', 'bank_account_no', 'bank_name', 'ifsc_code', 'adhar_no', 'samagra_id', 'rte', 'previous_school', 'note');

        $data["fields"] = $fields;
        $data['categorylist'] = $category;
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        if ($this->sch_setting_detail->roll_no) {
            $this->form_validation->set_rules('roll_no', $this->lang->line('roll_number'), 'trim|required|callback_validate_unique_class_roll_no|xss_clean');
        }
        $this->form_validation->set_rules('file', $this->lang->line('image'), 'callback_handle_csv_upload');


        if ($this->form_validation->run() == true) {

            $student_categorize = 'class';
            if ($student_categorize == 'class') {
                $section = 0;
            } else if ($student_categorize == 'section') {

                $section = $this->input->post('section_id');
            }
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');

            $student_class_name = '';
            $division_name = '';
            if (!empty($class_id)) {
                $class_row = $this->db->select('class')->from('classes')->where('id', $class_id)->get()->row();
                if ($class_row) {
                    $student_class_name = $class_row->class;
                }
            }
            if (!empty($section_id)) {
                $section_row = $this->db->select('section')->from('sections')->where('id', $section_id)->get()->row();
                if ($section_row) {
                    $division_name = $section_row->section;
                }
            }

            $session = $this->setting_model->getCurrentSession();


            if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
                $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
                if ($ext == 'csv') {
                    $file = $_FILES['file']['tmp_name'];
                    $this->load->library('CSVReader');
                    $result = $this->csvreader->parse_file($file);

                    if (!empty($result)) {

                        $total_rows = count($result);

                        $this->form_validation->set_rules('file', 'file', "callback_validateCanAddNewResource[no_of_student,{$total_rows}]");

                        if ($this->form_validation->run() === FALSE) {
                            $this->session->set_flashdata('msg', validation_errors());
                            redirect('student/import');
                        }

                        $rowcount = 0;
                        $fields_map = array(
                            'admission_no' => 'admission_no',
                            'roll_no' => 'roll_no',
                            'first_name' => 'firstname',
                            'firstname' => 'firstname',
                            'middlename' => 'middlename',
                            'last_name' => 'lastname',
                            'lastname' => 'lastname',
                            'gender' => 'gender',
                            'date_of_birth' => 'dob',
                            'dob' => 'dob',
                            'category' => 'category_id',
                            'category_id' => 'category_id',
                            'religion' => 'religion',
                            'caste' => 'cast',
                            'cast' => 'cast',
                            'mobile_no' => 'mobileno',
                            'mobileno' => 'mobileno',
                            'email' => 'email',
                            'admission_date' => 'admission_date',
                            'blood_group' => 'blood_group',
                            'student_house' => 'school_house_id',
                            'school_house_id' => 'school_house_id',
                            'height' => 'height',
                            'weight' => 'weight',
                            'measurement_date' => 'measurement_date',
                            'father_name' => 'father_name',
                            'father_phone' => 'father_phone',
                            'father_occupation' => 'father_occupation',
                            'mother_name' => 'mother_name',
                            'mother_phone' => 'mother_phone',
                            'mother_occupation' => 'mother_occupation',
                            'guardian_is' => 'guardian_is',
                            'guardian_name' => 'guardian_name',
                            'guardian_relation' => 'guardian_relation',
                            'guardian_email' => 'guardian_email',
                            'guardian_phone' => 'guardian_phone',
                            'guardian_occupation' => 'guardian_occupation',
                            'guardian_address' => 'guardian_address',
                            'current_address' => 'current_address',
                            'permanent_address' => 'permanent_address',
                            'bank_account_no' => 'bank_account_no',
                            'bank_name' => 'bank_name',
                            'ifsc_code' => 'ifsc_code',
                            'national_identification_no' => 'adhar_no',
                            'adhar_no' => 'adhar_no',
                            'local_identification_no' => 'samagra_id',
                            'samagra_id' => 'samagra_id',
                            'rte' => 'rte',
                            'previous_school' => 'previous_school',
                            'note' => 'note'
                        );

                        for ($i = 1; $i <= count($result); $i++) {

                            $student_data[$i] = array();
                            foreach ($fields as $field) {
                                $student_data[$i][$field] = '';
                            }

                            foreach ($result[$i] as $key => $value) {
                                $trimmed_key = strtolower(trim($key));
                                if (isset($fields_map[$trimmed_key])) {
                                    $db_field = $fields_map[$trimmed_key];
                                    $student_data[$i][$db_field] = $this->encoding_lib->toUTF8($value);
                                }
                            }

                            $student_data[$i]['is_active'] = 'yes';

                            $dob_val = '';
                            $m_val = '';
                            $adm_val = '';
                            foreach ($result[$i] as $k => $v) {
                                $lower_k = strtolower(trim($k));
                                if ($lower_k === 'dob' || $lower_k === 'date_of_birth') {
                                    $dob_val = trim($v);
                                } elseif ($lower_k === 'measurement_date') {
                                    $m_val = trim($v);
                                } elseif ($lower_k === 'admission_date') {
                                    $adm_val = trim($v);
                                }
                            }

                            $student_data[$i]['dob'] = null;
                            if ($dob_val != '') {
                                $dob_time = strtotime($dob_val);
                                if ($dob_time === false) {
                                    foreach (array('d-m-Y', 'd/m/Y', 'm-d-Y', 'm/d/Y') as $fmt) {
                                        $d = DateTime::createFromFormat($fmt, $dob_val);
                                        if ($d && $d->format($fmt) === $dob_val) {
                                            $student_data[$i]['dob'] = $d->format('Y-m-d');
                                            break;
                                        }
                                    }
                                } else {
                                    $student_data[$i]['dob'] = date('Y-m-d', $dob_time);
                                }
                            }

                            $student_data[$i]['measurement_date'] = '';
                            if ($m_val != '') {
                                $m_time = strtotime($m_val);
                                if ($m_time === false) {
                                    foreach (array('d-m-Y', 'd/m/Y', 'm-d-Y', 'm/d/Y') as $fmt) {
                                        $d = DateTime::createFromFormat($fmt, $m_val);
                                        if ($d && $d->format($fmt) === $m_val) {
                                            $student_data[$i]['measurement_date'] = $d->format('Y-m-d');
                                            break;
                                        }
                                    }
                                } else {
                                    $student_data[$i]['measurement_date'] = date('Y-m-d', $m_time);
                                }
                            }

                            $student_data[$i]['admission_date'] = null;
                            if ($adm_val != '') {
                                $adm_time = strtotime($adm_val);
                                if ($adm_time === false) {
                                    foreach (array('d-m-Y', 'd/m/Y', 'm-d-Y', 'm/d/Y') as $fmt) {
                                        $d = DateTime::createFromFormat($fmt, $adm_val);
                                        if ($d && $d->format($fmt) === $adm_val) {
                                            $student_data[$i]['admission_date'] = $d->format('Y-m-d');
                                            break;
                                        }
                                    }
                                } else {
                                    $student_data[$i]['admission_date'] = date('Y-m-d', $adm_time);
                                }
                            }

                            $roll_no = $student_data[$i]["roll_no"];
                            $adm_no = $student_data[$i]["admission_no"];
                            $mobile_no = $student_data[$i]["mobileno"];
                            $email = $student_data[$i]["email"];
                            $guardian_phone = $student_data[$i]["guardian_phone"];
                            $guardian_email = $student_data[$i]["guardian_email"];
                            $data_setting = array();
                            $data_setting['id'] = $this->sch_setting_detail->id;
                            $data_setting['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
                            $data_setting['adm_update_status'] = $this->sch_setting_detail->adm_update_status;
                            //-------------------------

                            if ($this->sch_setting_detail->adm_auto_insert) {
                                if ($this->sch_setting_detail->adm_update_status) {
                                    $last_student = $this->student_model->lastRecord();
                                    $last_admission_digit = str_replace($this->sch_setting_detail->adm_prefix, "", $last_student->admission_no);
                                    $admission_no = $this->sch_setting_detail->adm_prefix . sprintf("%0" . $this->sch_setting_detail->adm_no_digit . "d", $last_admission_digit + 1);
                                    $student_data[$i]["admission_no"] = $admission_no;
                                } else {
                                    $admission_no = $this->sch_setting_detail->adm_prefix . $this->sch_setting_detail->adm_start_from;
                                    $student_data[$i]["admission_no"] = $admission_no;
                                }

                                $admission_no_exists = $this->student_model->check_adm_exists($admission_no);
                                if ($admission_no_exists) {
                                    $insert = "";
                                } else {
                                    $insert_id = $this->student_model->add($student_data[$i], $data_setting);
                                }
                            } else {

                                if ($this->form_validation->is_unique($adm_no, 'students.admission_no')) {
                                    $insert_id = $this->student_model->add($student_data[$i], $data_setting);
                                } else {
                                    $insert_id = "";
                                }
                            }

                            //-------------------------
                            if (!empty($insert_id)) {

                                $this->saasvalidation->updateResouceQuota('no_of_student', 1);

                                $data_new = array(
                                    'student_id' => $insert_id,
                                    'class_id' => $class_id,
                                    'section_id' => $section_id,
                                    'session_id' => $session,
                                );

                                $this->student_model->add_student_session($data_new);
                                $user_password = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);
                                $sibling_id = $this->input->post('sibling_id');

                                $data_student_login = array(
                                    'username' => $this->student_login_prefix . $insert_id,
                                    'password' => $user_password,
                                    'user_id' => $insert_id,
                                    'role' => 'student',
                                );

                                $this->user_model->add($data_student_login);
                                $parent_password = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);

                                $temp = $insert_id;
                                $data_parent_login = array(
                                    'username' => $this->parent_login_prefix . $insert_id,
                                    'password' => $parent_password,
                                    'user_id' => $insert_id,
                                    'role' => 'parent',
                                    'childs' => $temp,
                                );

                                $ins_id = $this->user_model->add($data_parent_login);
                                $update_student = array(
                                    'id' => $insert_id,
                                    'parent_id' => $ins_id,
                                );

                                $this->student_model->add($update_student);
                                $sender_details = array('student_id' => $insert_id, 'contact_no' => $guardian_phone, 'email' => $guardian_email);
                                $this->mailsmsconf->mailsms('student_admission', $sender_details);

                                $student_login_detail = array('id' => $insert_id, 'credential_for' => 'student', 'username' => $this->student_login_prefix . $insert_id, 'password' => $user_password, 'contact_no' => $mobile_no, 'email' => $email, 'admission_no' => $admission_no);
                                $this->mailsmsconf->mailsms('student_login_credential', $student_login_detail);

                                $parent_login_detail = array('id' => $insert_id, 'credential_for' => 'parent', 'username' => $this->parent_login_prefix . $insert_id, 'password' => $parent_password, 'contact_no' => $guardian_phone, 'email' => $guardian_email, 'admission_no' => $admission_no);

                                $this->mailsmsconf->mailsms('student_login_credential', $parent_login_detail);
                                // var_dump($student_data[$i]);
// exit();
                                // Log credentials being sent to external API for debugging
                                log_message('debug', 'Import: credentials payload => ' . json_encode([
                                    'username' => $this->student_login_prefix . $insert_id,
                                    'password' => $user_password
                                ]));
                                // Debug: credentials array being passed to external registration
                                log_message('debug', 'Import credentials array: ' . json_encode(['username' => $this->student_login_prefix . $insert_id, 'password' => $user_password]));
                                $student_phone = !empty($student_data[$i]['mobileno']) ? $student_data[$i]['mobileno'] : '';
                                $guardian_phone = !empty($student_data[$i]['guardian_phone']) ? $student_data[$i]['guardian_phone'] : '';

                                $import_adm_no = !empty($admission_no) ? $admission_no : (!empty($student_data[$i]['admission_no']) ? $student_data[$i]['admission_no'] : '');
                                if (empty($import_adm_no) && !empty($insert_id)) {
                                    $saved_imp = $this->student_model->get($insert_id);
                                    if (!empty($saved_imp['admission_no'])) {
                                        $import_adm_no = $saved_imp['admission_no'];
                                    }
                                }

                                $import_syllabus = !empty($student_data[$i]['syllabus'])
                                    ? $student_data[$i]['syllabus']
                                    : $this->subjectgroup_model->getSyllabusByClassSection($class_id, $section_id);

                                $external_registration_result = $this->send_external_student_registration([
                                    'name' => trim($student_data[$i]['firstname'] . ' ' . $student_data[$i]['lastname']),
                                    'admission_no' => $import_adm_no,
                                    'student_class' => $student_class_name,
                                    'division' => $division_name,
                                    'syllabus' => $import_syllabus,
                                    'address' => !empty($student_data[$i]['permanent_address']) ? $student_data[$i]['permanent_address'] : $student_data[$i]['current_address'],
                                    'dob' => $student_data[$i]['dob'],
                                    'student_phone' => $student_phone,
                                    'phone_number' => $student_phone,
                                    'mobileno' => $student_phone,
                                    'guardian_name' => !empty($student_data[$i]['guardian_name']) ? $student_data[$i]['guardian_name'] : '',
                                    'guardian_phone' => $guardian_phone,
                                    'link' => 'https://school.onedusoft.in/site/userlogin'
                                ], 'http://13.235.134.150:8000', [
                                    'username' => $this->student_login_prefix . $insert_id,
                                    'password' => $user_password,
                                    'admission_no' => $import_adm_no,
                                    'syllabus' => $import_syllabus
                                ]);

                                if (!$external_registration_result['success']) {
                                    log_message('error', $external_registration_result['message']);
                                }

                                $data['csvData'] = $result;
                                $this->session->set_flashdata('msg', '<div class="alert alert-success text-center">' . $this->lang->line('students_imported_successfully') . '</div>');

                                $rowcount++;
                                $this->session->set_flashdata('msg', '<div class="alert alert-success text-center">' . $this->lang->line('total') . ' ' . count($result) . $this->lang->line('records_found_in_csv_file_total') . $rowcount . ' ' . $this->lang->line('records_imported_successfully') . '</div>');

                                //generate student id card
                                $student_details = $this->student_model->get($insert_id);
                                $scan_type = $this->sch_setting_detail->scan_code_type;
                                $this->customlib->generatebarcode($student_details['admission_no'], $student_details['id'], $scan_type);
                                //generate student id card

                            } else {

                                $this->session->set_flashdata('msg', '<div class="alert alert-danger text-center">' . $this->lang->line('record_already_exist') . '</div>');
                            }
                        }
                    } else {

                        $this->session->set_flashdata('msg', '<div class="alert alert-danger text-center">' . $this->lang->line('no_record_found') . '</div>');
                    }
                } else {

                    $this->session->set_flashdata('msg', '<div class="alert alert-danger text-center">' . $this->lang->line('please_upload_csv_file_only') . '</div>');
                }
            }

            redirect('student/import');
        }

        $this->load->view('layout/header', $data);
        $this->load->view('student/import', $data);
        $this->load->view('layout/footer', $data);
    }

    public function handle_csv_upload()
    {
        $error = "";
        if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
            $allowedExts = array('csv');
            $mimes = array(
                'text/csv',
                'text/plain',
                'application/csv',
                'text/comma-separated-values',
                'application/excel',
                'application/vnd.ms-excel',
                'application/vnd.msexcel',
                'text/anytext',
                'application/octet-stream',
                'application/txt'
            );
            $temp = explode(".", $_FILES["file"]["name"]);
            $extension = end($temp);
            if ($_FILES["file"]["error"] > 0) {
                $error .= "Error opening the file<br />";
            }
            if (!in_array($_FILES['file']['type'], $mimes)) {
                $error .= "Error opening the file<br />";
                $this->form_validation->set_message('handle_csv_upload', $this->lang->line('file_type_not_allowed'));
                return false;
            }
            if (!in_array($extension, $allowedExts)) {
                $error .= "Error opening the file<br />";
                $this->form_validation->set_message('handle_csv_upload', $this->lang->line('extension_not_allowed'));
                return false;
            }
            if ($error == "") {
                return true;
            }
        } else {
            $this->form_validation->set_message('handle_csv_upload', $this->lang->line('please_select_file'));
            return false;
        }
    }

    public function edit($id)
    {

        if (!$this->rbac->hasPrivilege('student', 'can_edit')) {
            access_denied();
        }

        if ($this->sch_setting_detail->student_form_multi_class == 'enabled') {
            $total_rows = $this->input->post('multiclass') ?? [];
            $data["total_rows"] = $total_rows;
            $teacher_data = $this->studentsession_model->getMultiClassWithTeacher($id);
            $data['teacher_data'] = $teacher_data;
        } else {
            $data['teacher_data'] = [];
        }


        $data['title'] = $this->lang->line('edit_student');
        $data['id'] = $id;
        $student = $this->student_model->get($id);
        if (empty($student['syllabus']) && !empty($student['class_id']) && !empty($student['section_id'])) {
            $student['syllabus'] = $this->subjectgroup_model->getSyllabusByClassSection($student['class_id'], $student['section_id']);
        }
        $genderList = $this->customlib->getGender();
        $data['student'] = $student;
        $data["month"] = $this->customlib->getMonthDropdown();


        $data['feesessiongroup_model'] = $this->feesessiongroup_model->getFeesByGroupByStudent($student['student_session_id']);

        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['next_admission_no'] = $this->student_model->generate_unique_admission_no($this->sch_setting_detail);
        $data['filetype'] = $this->filetype_model->get();
        $data['genderList'] = $genderList;
        $session = $this->setting_model->getCurrentSession();
        $data['transport_fees'] = $this->studenttransportfee_model->getTransportFeeByStudentSession($student['student_session_id'], $student['route_pickup_point_id']);
        $vehroute_result = $this->vehroute_model->getRouteVehiclesList();
        $data['vehroutelist'] = $vehroute_result;
        $class = $this->class_model->get();
        $setting_result = $this->setting_model->get();

        $data["student_categorize"] = 'class';
        $data['classlist'] = $class;
        $category = $this->category_model->get();
        $data['categorylist'] = $category;
        $hostelList = $this->hostel_model->get();
        $data['hostelList'] = $hostelList;
        $houses = $this->student_model->gethouselist();
        $data['houses'] = $houses;
        $data["bloodgroup"] = $this->blood_group;
        $siblings = $this->student_model->getMySiblings($student['parent_id'], $student['id']);
        $data['siblings'] = $siblings;
        $data['siblings_counts'] = count($siblings);
        $custom_fields = $this->customfield_model->getByBelong('students');
        $data['sch_setting'] = $this->sch_setting_detail;

        //***fees discount***//
        $data['student_fees_discount'] = $this->feediscount_model->getStudentFeesDiscount($student['student_session_id']); //edit
        $feesdiscount_result = $this->feediscount_model->get();
        $data['feediscountList'] = $feesdiscount_result;
        //***fees discount***//

        foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
            if ($custom_fields_value['validation']) {
                $custom_fields_id = $custom_fields_value['id'];
                $custom_fields_name = $custom_fields_value['name'];
                $this->form_validation->set_rules("custom_fields[students][" . $custom_fields_id . "]", $custom_fields_name, 'trim|required');
            }
        }

        $this->form_validation->set_rules('firstname', $this->lang->line('first_name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('dob', $this->lang->line('date_of_birth'), 'trim|required|callback_validate_past_dob|xss_clean');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        if ($this->sch_setting_detail->roll_no) {
            $this->form_validation->set_rules('roll_no', $this->lang->line('roll_number'), 'trim|required|callback_validate_unique_class_roll_no|xss_clean');
        }
        $this->form_validation->set_rules('gender', $this->lang->line('gender'), 'trim|required|xss_clean');

        if ($this->sch_setting_detail->guardian_name) {
            $this->form_validation->set_rules('guardian_name', $this->lang->line('guardian_name'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('guardian_is', $this->lang->line('guardian'), 'trim|required|xss_clean');
        }


        $email_rules = array(
            'trim',
            'valid_email',
            'callback_validate_gmail_email',
            array('check_student_email_exists', array($this->student_model, 'check_student_email_exists')),
        );
        if ($this->sch_setting_detail->student_email) {
            array_unshift($email_rules, 'required');
        }
        $this->form_validation->set_rules(
            'email',
            $this->lang->line('email'),
            $email_rules
        );


        $student_login = json_decode($this->sch_setting_detail->student_login);
        if ($this->sch_setting_detail->student_login != "null" && $this->sch_setting_detail->student_login != "") {
            if (in_array('mobile_number', $student_login)) {
                $this->form_validation->set_rules(
                    'mobileno',
                    $this->lang->line('mobile_no'),
                    array('trim', 'required', 'numeric', 'exact_length[10]', 'xss_clean', array('check_student_mobile_exists', array($this->student_model, 'check_student_mobile_no_exists')), )
                );
            } else {
                $mob_rules = $this->sch_setting_detail->mobile_no ? 'trim|required|numeric|exact_length[10]|xss_clean' : 'trim|numeric|exact_length[10]|xss_clean';
                $this->form_validation->set_rules('mobileno', $this->lang->line('mobile_no'), $mob_rules);
            }
        } else {
            $mob_rules = $this->sch_setting_detail->mobile_no ? 'trim|required|numeric|exact_length[10]|xss_clean' : 'trim|numeric|exact_length[10]|xss_clean';
            $this->form_validation->set_rules('mobileno', $this->lang->line('mobile_no'), $mob_rules);
        }

        if ($this->sch_setting_detail->parent_login != "null" && $this->sch_setting_detail->student_login != "") {
            $parent_login = json_decode($this->sch_setting_detail->parent_login);
            if (in_array('guardian_phone', $parent_login)) {
                $this->form_validation->set_rules(
                    'guardian_phone',
                    $this->lang->line('guardian_phone'),
                    array('trim', 'required', 'numeric', 'exact_length[10]', 'xss_clean', array('check_parent_mobile_exists', array($this->student_model, 'check_parent_mobile_no_exists')), )
                );
            } else {
                if ($this->sch_setting_detail->guardian_phone) {
                    $this->form_validation->set_rules('guardian_phone', $this->lang->line('guardian_phone'), 'trim|required|numeric|exact_length[10]|xss_clean');
                } else {
                    $this->form_validation->set_rules('guardian_phone', $this->lang->line('guardian_phone'), 'trim|numeric|exact_length[10]|xss_clean');
                }
            }
        } else {
            if ($this->sch_setting_detail->guardian_phone) {
                $this->form_validation->set_rules('guardian_phone', $this->lang->line('guardian_phone'), 'trim|required|numeric|exact_length[10]|xss_clean');
            } else {
                $this->form_validation->set_rules('guardian_phone', $this->lang->line('guardian_phone'), 'trim|numeric|exact_length[10]|xss_clean');
            }
        }

        $this->form_validation->set_rules('father_phone', $this->lang->line('father_phone'), 'trim|numeric|exact_length[10]|xss_clean');
        $this->form_validation->set_rules('mother_phone', $this->lang->line('mother_phone'), 'trim|numeric|exact_length[10]|xss_clean');

        if (!$this->sch_setting_detail->adm_auto_insert) {

            $this->form_validation->set_rules('admission_no', $this->lang->line('admission_no'), array('required', array('check_admission_no_exists', array($this->student_model, 'valid_student_admission_no'))));
        }


        $storage_array = "image,father_pic,mother_pic,guardian_pic";
        $this->form_validation->set_rules('validate_storage', $this->lang->line('storage'), "callback_validateCanUploadFile[$storage_array]");
        $this->form_validation->set_rules('image', $this->lang->line('image'), 'callback_handle_upload[file]');
        $this->form_validation->set_rules('father_pic', $this->lang->line('image'), 'callback_handle_father_upload[father_pic]');
        $this->form_validation->set_rules('mother_pic', $this->lang->line('image'), 'callback_handle_mother_upload[mother_pic]');
        $this->form_validation->set_rules('guardian_pic', $this->lang->line('image'), 'callback_handle_guardian_upload[guardian_pic]');
        $transport_feemaster_id = $this->input->post('transport_feemaster_id');

        if (!empty($transport_feemaster_id)) {
            $this->form_validation->set_rules('vehroute_id', $this->lang->line('route_list'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('route_pickup_point_id', $this->lang->line('pickup_point'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('transport_feemaster_id[]', $this->lang->line('fees_month'), 'trim|required|xss_clean');
        }

        if ($this->sch_setting_detail->student_form_multi_class == 'enabled') {

            $multiclass_rows = $this->input->post('multiclass');

            if (!empty($multiclass_rows)) {
                $combos = [];  // To track class-section pairs

                // Track main class-section pair if present
                $class_n = $this->input->post('class_id');
                $section_n = $this->input->post('section_id');

                if (!IsNullOrEmptyString($class_n) && !IsNullOrEmptyString($section_n)) {
                    $combo_key = $class_n . '-' . $section_n;
                    $combos[] = $combo_key;
                }

                foreach ($multiclass_rows as $class_index => $class_value) {
                    $class_a = trim($class_value['class']);
                    $section_a = trim($class_value['section']);


                    // Case 2: Class is filled but section is empty → require section and teacher

                    $this->form_validation->set_rules("multiclass[$class_index][class]", $this->lang->line('class'), 'required');
                    $this->form_validation->set_rules("multiclass[$class_index][section]", $this->lang->line('section'), 'required');


                    // Case 3: Both class and section are filled → validate, check for duplicates
                    if (!IsNullOrEmptyString($class_a) && !IsNullOrEmptyString($section_a)) {
                        $combo_key = $class_a . '-' . $section_a;

                        if (in_array($combo_key, $combos)) {
                            // Duplicate found – force validation failure via callback
                            $this->form_validation->set_rules("multiclass[$class_index][class]", $this->lang->line('class') . " ($class_index)", 'callback_duplicate_class_section');
                        } else {
                            $combos[] = $combo_key;
                        }
                    }

                    // Optional: Handle case if section is filled but class is not — your current logic doesn't mention this.
                }
            }
        }

        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('student/studentEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {
            try {

                $prev_fees_group = array();
                $fee_session_group = array();

                $prev_discount = array();
                $discount_id = array();

                $custom_field_post = $this->input->post("custom_fields[students]");
                if (isset($custom_field_post)) {
                    $custom_value_array = array();
                    foreach ($custom_field_post as $key => $value) {
                        $check_field_type = $this->input->post("custom_fields[students][" . $key . "]");
                        $field_value = is_array($check_field_type) ? implode(",", $check_field_type) : $check_field_type;
                        $array_custom = array(
                            'belong_table_id' => $id,
                            'custom_field_id' => $key,
                            'field_value' => $field_value,
                        );
                        $custom_value_array[] = $array_custom;
                    }
                    $this->customfield_model->updateRecord($custom_value_array, $id, 'students');
                }
                $student_id = $this->input->post('student_id');
                $student = $this->student_model->get($student_id);

                $sibling_id = $this->input->post('sibling_id');
                $siblings_counts = $this->input->post('siblings_counts');
                $siblings = $this->student_model->getMySiblings($student['parent_id'], $student_id);
                $total_siblings = count($siblings);
                $class_id = $this->input->post('class_id');
                $section_id = $this->input->post('section_id');
                $syllabus = trim((string) $this->input->post('syllabus'));
                if ($syllabus === '' && !empty($class_id) && !empty($section_id)) {
                    $syllabus = $this->subjectgroup_model->getSyllabusByClassSection($class_id, $section_id);
                }
                $hostel_room_id = $this->input->post('hostel_room_id');
                $fees_discount = $this->input->post('fees_discount');
                $route_pickup_point_id = $this->input->post('route_pickup_point_id');

                if (empty($route_pickup_point_id)) {
                    $route_pickup_point_id = null;
                }

                if (empty($hostel_room_id)) {
                    $hostel_room_id = 0;
                }
                $vehroute_id = $this->input->post('vehroute_id');
                if (empty($vehroute_id)) {
                    $vehroute_id = null;
                }
                $data = array(
                    'id' => $id,
                    'firstname' => $this->input->post('firstname'),
                    'rte' => $this->input->post('rte'),
                    'state' => $this->input->post('state'),
                    'city' => $this->input->post('city'),
                    'pincode' => $this->input->post('pincode'),
                    'cast' => $this->input->post('cast'),
                    'previous_school' => $this->input->post('previous_school'),
                    'dob' => $this->customlib->dateFormatToYYYYMMDD($this->input->post('dob')),
                    'current_address' => $this->input->post('current_address'),
                    'permanent_address' => $this->input->post('permanent_address'),
                    'adhar_no' => $this->input->post('adhar_no'),
                    'samagra_id' => $this->input->post('samagra_id'),
                    'bank_account_no' => $this->input->post('bank_account_no'),
                    'bank_name' => $this->input->post('bank_name'),
                    'ifsc_code' => $this->input->post('ifsc_code'),
                    'guardian_email' => $this->input->post('guardian_email'),
                    'gender' => $this->input->post('gender'),
                    'guardian_name' => $this->input->post('guardian_name'),
                    'guardian_relation' => $this->input->post('guardian_relation'),
                    'guardian_phone' => $this->input->post('guardian_phone'),
                    'guardian_address' => $this->input->post('guardian_address'),
                    'hostel_room_id' => $hostel_room_id,
                    'syllabus' => $syllabus,
                    'note' => $this->input->post('note'),
                    'is_active' => 'yes',
                );
                if ($this->sch_setting_detail->guardian_occupation) {
                    $data['guardian_occupation'] = $this->input->post('guardian_occupation');
                }
                $house = $this->input->post('house');
                $blood_group = $this->input->post('blood_group');
                $measurement_date = $this->input->post('measure_date');
                $roll_no = $this->input->post('roll_no');
                $lastname = $this->input->post('lastname');
                $middlename = $this->input->post('middlename');
                $category_id = $this->input->post('category_id');
                $religion = $this->input->post('religion');
                $mobileno = $this->input->post('mobileno');
                $email = $this->input->post('email');
                $admission_date = $this->input->post('admission_date');
                $height = $this->input->post('height');
                $weight = $this->input->post('weight');
                $father_name = $this->input->post('father_name');
                $father_phone = $this->input->post('father_phone');
                $father_occupation = $this->input->post('father_occupation');
                $mother_name = $this->input->post('mother_name');
                $mother_phone = $this->input->post('mother_phone');
                $mother_occupation = $this->input->post('mother_occupation');

                if ($this->sch_setting_detail->guardian_name) {
                    $data['guardian_is'] = $this->input->post('guardian_is');
                }

                if (isset($measurement_date)) {
                    $data['measurement_date'] = $this->customlib->dateFormatToYYYYMMDD($this->input->post('measure_date'));
                }

                if (isset($house)) {
                    $data['school_house_id'] = $this->input->post('house');
                }

                if (isset($blood_group)) {
                    $data['blood_group'] = $this->input->post('blood_group');
                }

                if (isset($roll_no)) {
                    $data['roll_no'] = $this->input->post('roll_no');
                }

                if (isset($lastname)) {
                    $data['lastname'] = $this->input->post('lastname');
                }

                if (isset($middlename)) {
                    $data['middlename'] = $this->input->post('middlename');
                }

                if (isset($category_id)) {
                    $data['category_id'] = $this->input->post('category_id');
                }

                if (isset($religion)) {
                    $data['religion'] = $this->input->post('religion');
                }

                if (isset($mobileno)) {
                    $data['mobileno'] = $this->input->post('mobileno');
                }

                if (isset($email)) {
                    $data['email'] = $this->input->post('email');
                }

                if (isset($admission_date)) {
                    $data['admission_date'] = $this->customlib->dateFormatToYYYYMMDD($this->input->post('admission_date'));
                }

                if (isset($height)) {
                    $data['height'] = $this->input->post('height');
                }

                if (isset($weight)) {
                    $data['weight'] = $this->input->post('weight');
                }

                if (isset($father_name)) {
                    $data['father_name'] = $this->input->post('father_name');
                }

                if (isset($father_phone)) {
                    $data['father_phone'] = $this->input->post('father_phone');
                }

                if (isset($father_occupation)) {
                    $data['father_occupation'] = $this->input->post('father_occupation');
                }

                if (isset($mother_name)) {
                    $data['mother_name'] = $this->input->post('mother_name');
                }

                if (isset($mother_phone)) {
                    $data['mother_phone'] = $this->input->post('mother_phone');
                }

                if (isset($mother_occupation)) {
                    $data['mother_occupation'] = $this->input->post('mother_occupation');
                }

                if (empty($_FILES["image"])) {
                    if ($this->input->post('gender') == 'Female') {
                        $data['image'] = 'uploads/student_images/default_female.jpg';
                    } else {
                        $data['image'] = 'uploads/student_images/default_male.jpg';
                    }
                }

                $prev_file_size = 0;
                $total_image_upload_size = 0;

                if (isset($_FILES["image"]) && !empty($_FILES['image']['name'])) {

                    $prev_file_size += $this->media_storage->getUploadedFileSize($student['image'], '');

                    $img_name = $this->media_storage->fileupload("image", "./uploads/student_images/");


                    if (!IsNullOrEmptyString($img_name)) {

                        $total_image_upload_size += $this->media_storage->getTmpFileSize('image');
                    }

                    $data['image'] = "uploads/student_images/" . $img_name;
                }

                if (isset($_FILES["father_pic"]) && !empty($_FILES['father_pic']['name'])) {

                    $prev_file_size += $this->media_storage->getUploadedFileSize($student['father_pic'], '');

                    $img_name = $this->media_storage->fileupload("father_pic", "./uploads/student_images/");


                    if (!IsNullOrEmptyString($img_name)) {

                        $total_image_upload_size += $this->media_storage->getTmpFileSize('father_pic');
                    }

                    $data['father_pic'] = "uploads/student_images/" . $img_name;
                }

                if (isset($_FILES["mother_pic"]) && !empty($_FILES['mother_pic']['name'])) {

                    $prev_file_size += $this->media_storage->getUploadedFileSize($student['mother_pic'], '');

                    $img_name = $this->media_storage->fileupload("mother_pic", "./uploads/student_images/");

                    if (!IsNullOrEmptyString($img_name)) {

                        $total_image_upload_size += $this->media_storage->getTmpFileSize('mother_pic');
                    }

                    $data['mother_pic'] = "uploads/student_images/" . $img_name;
                }

                if (isset($_FILES["guardian_pic"]) && !empty($_FILES['guardian_pic']['name'])) {

                    $prev_file_size += $this->media_storage->getUploadedFileSize($student['guardian_pic'], '');

                    $img_name = $this->media_storage->fileupload("guardian_pic", "./uploads/student_images/");

                    if (!IsNullOrEmptyString($img_name)) {

                        $total_image_upload_size += $this->media_storage->getTmpFileSize('guardian_pic');
                    }


                    $data['guardian_pic'] = "uploads/student_images/" . $img_name;
                }

                if ($prev_file_size > $total_image_upload_size) {
                    // Previous file was larger 
                    $size_difference = $prev_file_size - $total_image_upload_size;
                    $this->saasvalidation->deleteResouceQuota('storage', $size_difference);
                } elseif ($prev_file_size < $total_image_upload_size) {
                    // New file is larger 
                    $size_difference = $total_image_upload_size - $prev_file_size;
                    $this->saasvalidation->updateResouceQuota('storage', $size_difference);
                } else {
                    // File size unchanged → no quota adjustment needed

                }

                if (!$this->sch_setting_detail->adm_auto_insert) {
                    $data['admission_no'] = $this->input->post('admission_no');
                    //generate student id card
                    $student_details = $this->student_model->get($id);
                    $scan_type = $this->sch_setting_detail->scan_code_type;
                    $this->customlib->generatebarcode($data['admission_no'], $id, $scan_type);
                    //generate student id card
                }

                $data['created_by'] = $this->session->userdata['admin']['id'];
                $update_session = array(
                    'student_id' => $id,
                    'class_id' => $class_id,
                    'section_id' => $section_id,
                    'session_id' => $session,
                    'fees_discount' => $fees_discount,
                    'route_pickup_point_id' => $route_pickup_point_id,
                    'vehroute_id' => $vehroute_id,
                );

                if ($this->sch_setting_detail->student_form_multi_class == 'enabled') {
                    $this->studentsession_model->addMultiClassWithTeacher($this->input->post('multiclass'), $id, $this->input->post('class_id'), $this->input->post('section_id'));
                }

                if ($this->input->post('prev_fees_group')) {
                    $prev_fees_group = $this->input->post('prev_fees_group');
                }

                if ($this->input->post('fee_session_group_id')) {
                    $fee_session_group = $this->input->post('fee_session_group_id');
                }

                $delete_fee_session_group = array_diff($prev_fees_group, $fee_session_group);
                $add_fee_session_group = array_diff($fee_session_group, $prev_fees_group);
                $student_session_id = $this->input->post('student_session_id');
                $transport_feemaster_id = $this->input->post('transport_feemaster_id');
                $trns_data_insert = array();

                if (!empty($transport_feemaster_id)) {
                    foreach ($transport_feemaster_id as $transport_feemaster_key => $transport_feemaster_value) {
                        $trns_data_insert[] = array(
                            'student_session_id' => $student_session_id,
                            'route_pickup_point_id' => $route_pickup_point_id,
                            'transport_feemaster_id' => $transport_feemaster_value,

                        );
                    }
                }

                if (isset($siblings_counts) && ($total_siblings == $siblings_counts)) {
                    //if there is no change in sibling
                } else if (!isset($siblings_counts) && $sibling_id == 0 && $total_siblings > 0) {
                    // add for new parent
                    $parent_password = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);

                    $data_parent_login = array(
                        'username' => $this->parent_login_prefix . $student_id . "_1",
                        'password' => $parent_password,
                        'user_id' => "",
                        'role' => 'parent',
                    );

                    $update_student = array(
                        'id' => $student_id,
                        'parent_id' => 0,
                    );
                    // $ins_id = $this->user_model->addNewParent($data_parent_login, $update_student);
                } else if ($sibling_id != 0) {
                    //join to student with new parent
                    $student_sibling = $this->student_model->get($sibling_id);
                    $update_student = array(
                        'id' => $student_id,
                        'parent_id' => $student_sibling['parent_id'],
                    );
                    $student_sibling = $this->student_model->add($update_student);
                } else {
                }

                if ($this->input->post('prev_discount')) {
                    $prev_discount = $this->input->post('prev_discount[]');
                }

                if ($this->input->post('discount_id')) {
                    $discount_id = $this->input->post('discount_id[]');
                }

                $delete_discount_id = array_diff($prev_discount, $discount_id);
                $add_discount_id = array_diff($discount_id, $prev_discount);


                $this->student_model->UpdateNewMethod($data, $update_session, $add_fee_session_group, $student_session_id, $delete_fee_session_group, $trns_data_insert, $delete_discount_id, $add_discount_id);

                // Sync updated student details to Miki (Python)
                $sync_class_name = '';
                $sync_division_name = '';
                if (!empty($class_id)) {
                    $c_row = $this->db->select('class')->from('classes')->where('id', $class_id)->get()->row();
                    if ($c_row) {
                        $sync_class_name = $c_row->class;
                    }
                }
                if (!empty($section_id)) {
                    $s_row = $this->db->select('section')->from('sections')->where('id', $section_id)->get()->row();
                    if ($s_row) {
                        $sync_division_name = $s_row->section;
                    }
                }
                $sync_admission_no = trim((string)$this->input->post('admission_no'));
                if ($sync_admission_no === '' && !empty($student['admission_no'])) {
                    $sync_admission_no = (string)$student['admission_no'];
                }
                $sync_phone = (string)$this->input->post('mobileno');
                $sync_guardian_phone = (string)$this->input->post('guardian_phone');
                $sync_address = !empty($data['permanent_address']) ? $data['permanent_address'] : $data['current_address'];
                $sync_name = trim($this->input->post('firstname') . ' ' . $this->input->post('lastname'));
                $sync_base_url = $this->input->get('base_url')
                    ? $this->input->get('base_url')
                    : ($this->input->post('base_url') ? $this->input->post('base_url') : 'http://13.235.134.150:8000');

                $this->send_external_student_update([
                    'edusoft_student_id' => (string)$id,
                    'student_id'         => (string)$id,
                    'username'           => $this->student_login_prefix . $id,
                    'name'               => $sync_name,
                    'firstname'          => (string)$this->input->post('firstname'),
                    'lastname'           => (string)$this->input->post('lastname'),
                    'admission_no'       => $sync_admission_no,
                    'admission_number'   => $sync_admission_no,
                    'student_class'      => $sync_class_name,
                    'division'           => $sync_division_name,
                    'syllabus'           => $syllabus,
                    'address'            => $sync_address,
                    'dob'                => $data['dob'],
                    'student_phone'      => $sync_phone,
                    'phone_number'       => $sync_phone,
                    'mobileno'           => $sync_phone,
                    'guardian_name'      => (string)$this->input->post('guardian_name'),
                    'guardian_phone'     => $sync_guardian_phone,
                ], $sync_base_url);

                $this->session->set_flashdata('msg', '<div student="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
                redirect('student/search');
            } catch (Exception $e) {
                // Handle any errors gracefully
                $this->session->set_flashdata('msg', '<div class="alert alert-danger text-left">Error: ' . $e->getMessage() . '</div>');
                redirect('student/edit/' . $id);
            }
        }
    }

    public function bulkdelete()
    {
        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'bulkdelete');
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['next_admission_no'] = $this->student_model->generate_unique_admission_no($this->sch_setting_detail);
        $data['filetype'] = $this->filetype_model->get();
        $data['sch_setting'] = $this->sch_setting_detail;
        $data['fields'] = $this->customfield_model->get_custom_fields('students', 1);
        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            $class = $this->input->post('class_id');
            $section = $this->input->post('section_id');
            $search = $this->input->post('search');

            $data['searchby'] = "filter";
            $data['class_id'] = $this->input->post('class_id');
            $data['section_id'] = $this->input->post('section_id');
            $data['search_text'] = $this->input->post('search_text');
            $resultlist = $this->student_model->searchByClassSection($class, $section);
            $data['resultlist'] = $resultlist;
        }
        $this->load->view('layout/header', $data);
        $this->load->view('student/bulkdelete', $data);
        $this->load->view('layout/footer', $data);
    }

    public function search()
    {
        if (!$this->rbac->hasPrivilege('student', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/search');
        $data['title'] = 'Student Search';
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['next_admission_no'] = $this->student_model->generate_unique_admission_no($this->sch_setting_detail);
        $data['filetype'] = $this->filetype_model->get();
        $data['sch_setting'] = $this->sch_setting_detail;
        $data['fields'] = $this->customfield_model->get_custom_fields('students', 1);
        $class = $this->class_model->get();
        $data['classlist'] = $class;

        $this->load->view('layout/header', $data);
        $this->load->view('student/studentSearch', $data);
        $this->load->view('layout/footer', $data);
    }

    public function ajaxsearch()
    {
        $search_type = $this->input->post('search_type');
        if ($search_type == "search_filter") {
            $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        }

        if ($this->form_validation->run() == false && $search_type == "search_filter") {
            $error = array();
            if ($search_type == "search_filter") {
                $error['class_id'] = form_error('class_id');
            }

            $array = array('status' => 0, 'error' => $error);
            echo json_encode($array);
        } else {
            $search_type = $this->input->post('search_type');
            $search_text = $this->input->post('search_text');
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $params = array('class_id' => $class_id, 'section_id' => $section_id, 'search_type' => $search_type, 'search_text' => $search_text);
            $array = array('status' => 1, 'error' => '', 'params' => $params);
            echo json_encode($array);
        }
    }

    public function getByClassAndSection()
    {
        $class = $this->input->get('class_id');
        $section = $this->input->get('section_id');
        $resultlist = $this->student_model->searchByClassSection($class, $section);
        foreach ($resultlist as $key => $value) {
            $resultlist[$key]['full_name'] = $this->customlib->getFullName($value['firstname'], $value['middlename'], $value['lastname'], $this->sch_setting_detail->middlename, $this->sch_setting_detail->lastname);
            # code...
        }
        echo json_encode($resultlist);
    }

    public function getByClassAndSectionExcludeMe()
    {
        $class = $this->input->get('class_id');
        $section = $this->input->get('section_id');
        $student_id = $this->input->get('current_student_id');
        $resultlist = $this->student_model->searchByClassSectionWithoutCurrent($class, $section, $student_id);

        foreach ($resultlist as $key => $value) {
            $resultlist[$key]['full_name'] = $this->customlib->getFullName($value['firstname'], $value['middlename'], $value['lastname'], $this->sch_setting_detail->middlename, $this->sch_setting_detail->lastname);
            # code...
        }

        echo json_encode($resultlist);
    }

    public function getStudentRecordByID()
    {
        $student_id = $this->input->get('student_id');
        $resultlist = $this->student_model->get($student_id);

        foreach ($resultlist as $key => $value) {

            $resultlist['full_name'] = $this->customlib->getFullName($resultlist['firstname'], $resultlist['middlename'], $resultlist['lastname'], $this->sch_setting_detail->middlename, $this->sch_setting_detail->lastname);
        }

        echo json_encode($resultlist);
    }

    public function uploadimage($id)
    {
        $data['title'] = 'Add Image';
        $data['id'] = $id;
        $this->load->view('layout/header', $data);
        $this->load->view('student/uploadimage', $data);
        $this->load->view('layout/footer', $data);
    }

    public function doupload($id)
    {
        $config = array(
            'upload_path' => "./uploads/student_images/",
            'allowed_types' => "gif|jpg|png|jpeg|df",
            'overwrite' => true,
        );
        $config['file_name'] = $id . ".jpg";
        $this->upload->initialize($config);
        $this->load->library('upload', $config);
        if ($this->upload->do_upload()) {
            $data = array('upload_data' => $this->upload->data());
            $upload_data = $this->upload->data();
            $data_record = array('id' => $id, 'image' => $upload_data['file_name']);
            $this->setting_model->add($data_record);
            $this->load->view('upload_success', $data);
        } else {
            $error = array('error' => $this->upload->display_errors());

            $this->load->view('file_view', $error);
        }
    }

    public function getlogindetail()
    {
        if (!$this->rbac->hasPrivilege('student_login_credential_report', 'can_view')) {
            access_denied();
        }
        $student_id = $this->input->post('student_id');
        $examSchedule = $this->user_model->getStudentLoginDetails($student_id);

        foreach ($examSchedule as $key => $value) {
            $examSchedule[$key]->role = $this->lang->line(strtolower($value->role));
        }
        echo json_encode($examSchedule);
    }

    public function getUserLoginDetails()
    {
        $studentid = $this->input->post("student_id");
        $result = $this->user_model->getUserLoginDetails($studentid);
        echo json_encode($result);
    }

    public function disablestudentslist()
    {
        if (!$this->rbac->hasPrivilege('disable_student', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/disablestudentslist');
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $data["resultlist"] = array();
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['next_admission_no'] = $this->student_model->generate_unique_admission_no($this->sch_setting_detail);
        $data['filetype'] = $this->filetype_model->get();
        $data['sch_setting'] = $this->sch_setting_detail;
        $userdata = $this->customlib->getUserData();
        $carray = array();
        $reason_list = array();
        if (!empty($data["classlist"])) {
            foreach ($data["classlist"] as $ckey => $cvalue) {

                $carray[] = $cvalue["id"];
            }
        }

        $button = $this->input->post('search');
        if ($this->input->server('REQUEST_METHOD') == "GET") {
        } else {
            $class = $this->input->post('class_id');
            $section = $this->input->post('section_id');
            $search = $this->input->post('search');
            $search_text = $this->input->post('search_text');
            if (isset($search)) {
                if ($search == 'search_filter') {
                    $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
                    if ($this->form_validation->run() == false) {
                    } else {
                        $data['searchby'] = "filter";
                        $data['class_id'] = $this->input->post('class_id');
                        $data['section_id'] = $this->input->post('section_id');

                        $data['search_text'] = $this->input->post('search_text');
                        $resultlist = $this->student_model->disablestudentByClassSection($class, $section);
                        $data['resultlist'] = $resultlist;
                    }
                } else if ($search == 'search_full') {
                    $data['searchby'] = "text";

                    $data['search_text'] = trim($this->input->post('search_text'));
                    $resultlist = $this->student_model->disablestudentFullText($search_text);
                    $data['resultlist'] = $resultlist;
                }
            }
        }

        $disable_reason = $this->disable_reason_model->get();
        foreach ($disable_reason as $key => $value) {
            $id = $value['id'];
            $reason_list[$id] = $value;
        }
        $data['disable_reason'] = $reason_list;
        $this->load->view("layout/header", $data);
        $this->load->view("student/disablestudents", $data);
        $this->load->view("layout/footer", $data);
    }

    public function disablestudent($id)
    {
        $data = array('is_active' => "no", 'disable_at' => date("Y-m-d"));
        $this->student_model->disableStudent($id, $data);
        redirect("student/view/" . $id);
    }

    public function enablestudent($id)
    {
        $data = array('is_active' => "yes");
        $this->student_model->disableStudent($id, $data);
        echo "0";
    }

    public function savemulticlass()
    {
        $student_id = '';
        $message = "";
        $duplicate_record = 0;
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('student_id', $this->lang->line('student_id'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('row_count[]', 'row_count[]', 'trim|required|xss_clean');

        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            $total_rows = $this->input->post('row_count[]');
            if (!empty($total_rows)) {

                foreach ($total_rows as $key_rowcount => $row_count) {
                    $this->form_validation->set_rules('class_id_' . $row_count, $this->lang->line('class'), 'trim|required|xss_clean');
                    $this->form_validation->set_rules('section_id_' . $row_count, $this->lang->line('section'), 'trim|required|xss_clean');
                }
            }
        }

        if ($this->form_validation->run() == false) {

            $msg = array(
                'student_id' => form_error('student_id'),
                'row_count[]' => form_error('row_count[]'),
            );

            if ($this->input->server('REQUEST_METHOD') == 'POST') {
                if (!empty($total_rows)) {

                    $total_rows = $this->input->post('row_count[]');
                    foreach ($total_rows as $key_rowcount => $row_count) {

                        $msg['class_id_' . $row_count] = form_error('class_id_' . $row_count);
                        $msg['section_id_' . $row_count] = form_error('section_id_' . $row_count);
                    }
                }
            }
            if (!empty($msg)) {
                $message = $this->lang->line('something_went_wrong');
            }

            $array = array('status' => '0', 'error' => $msg, 'message' => $message);
        } else {

            $rowcount = $this->input->post('row_count[]');
            $class_section_array = array();
            $duplicate_array = array();
            foreach ($rowcount as $key_rowcount => $value_rowcount) {

                $array = array(
                    'class_id' => $this->input->post('class_id_' . $value_rowcount),
                    'session_id' => $this->setting_model->getCurrentSession(),
                    'student_id' => $this->input->post('student_id'),
                    'section_id' => $this->input->post('section_id_' . $value_rowcount),
                );

                $class_section_array[] = $array;
                $duplicate_array[] = $this->input->post('class_id_' . $value_rowcount) . "-" . $this->input->post('section_id_' . $value_rowcount);
            }

            foreach (array_count_values($duplicate_array) as $val => $c) {

                if ($c > 1) {
                    $duplicate_record = 1;
                    break;
                }
            }
            if ($duplicate_record) {
                $array = array('status' => 0, 'error' => '', 'message' => $this->lang->line('duplicate_entry'));
            } else {
                $this->studentsession_model->add($class_section_array, $this->input->post('student_id'));
                $array = array('status' => 1, 'error' => '', 'message' => $this->lang->line('success_message'));
            }
        }
        echo json_encode($array);
    }

    public function disable_reason()
    {
        $this->form_validation->set_rules('reason', $this->lang->line('reason'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('disable_date', $this->lang->line('date'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

            $msg = array(
                'reason' => form_error('reason'),
                'disable_date' => form_error('disable_date'),
            );

            $array = array('status' => 'fail', 'error' => $msg, 'message' => '');
        } else {

            $data = array(
                'dis_reason' => $this->input->post('reason'),
                'dis_note' => $this->input->post('note'),
                'id' => $this->input->post('student_id'),
                'disable_at' => $this->customlib->dateFormatToYYYYMMDD($this->input->post('disable_date')),
                'is_active' => 'no',
            );

            $this->student_model->add($data);

            $updateData = [
                'login_token' => ''
            ];

            $result = $this->user_model->studentLogout($this->input->post('student_id'), $updateData);

            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
        }
        echo json_encode($array);
    }

    public function ajax_delete()
    {
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('student[]', $this->lang->line('student'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            $msg = array(
                'student[]' => form_error('student[]')
            );
            echo json_encode(array('status' => 0, 'error' => $msg, 'message' => ''));
            return;
        }

        $students = $this->input->post('student');

        foreach ($students as $id) {
            $resultcount = $this->student_model->checkmulticlassstudentexistornot($id);
            if ($resultcount > 1) {
                $msg = array(
                    'multi_class' => $this->lang->line("this_student_is_enrolled_in_a_multi_class_please_go_to_the_student_information_multi_class_student_and_remove_the_student_from_there")
                );
                echo json_encode(array('status' => 0, 'error' => $msg, 'message' => ''));
                return;
            }
        }

        $total_student_delete = count($students);

        $total_storage_freed = 0;
        foreach ($students as $id) {
            $student = $this->student_model->get($id);

            if (!empty($student['image'])) {
                $image_filename = basename($student['image']);
                $size = $this->media_storage->getUploadedFileSize($image_filename, 'uploads/student_images');
                if (!empty($size) && $size > 0) {
                    $this->saasvalidation->deleteResouceQuota('storage', $size);
                    $total_storage_freed += $size;
                }
                $this->media_storage->filedelete($image_filename, "uploads/student_images/");
            }

            $pics = ['father_pic', 'mother_pic', 'guardian_pic'];
            foreach ($pics as $pic) {
                if (!empty($student[$pic])) {
                    $pic_filename = basename($student[$pic]);
                    $size = $this->media_storage->getUploadedFileSize($pic_filename, 'uploads/student_images');
                    if (!empty($size) && $size > 0) {
                        $this->saasvalidation->deleteResouceQuota('storage', $size);
                        $total_storage_freed += $size;
                    }
                    $this->media_storage->filedelete($pic_filename, "uploads/student_images/");
                }
            }

            $docs = $this->student_model->getstudentdoc($id);
            foreach ($docs as $doc) {
                if (!empty($doc['doc'])) {
                    $doc_filename = basename($doc['doc']);
                    $size = $this->media_storage->getUploadedFileSize($doc_filename, "/uploads/student_documents/$id");
                    if (!empty($size) && $size > 0) {
                        $this->saasvalidation->deleteResouceQuota('storage', $size);
                        $total_storage_freed += $size;
                    }
                    $this->media_storage->filedelete($doc_filename, "uploads/student_documents/$id/");
                }
            }

            $timeline_list = $this->timeline_model->getStudentTimeline($id, '');
            foreach ($timeline_list as $timeline) {
                if (!empty($timeline['document'])) {
                    $timeline_filename = basename($timeline['document']);
                    $delete_file_size = $this->media_storage->getUploadedFileSize($timeline_filename, 'uploads/student_timeline');
                    if (!empty($delete_file_size) && $delete_file_size > 0) {
                        $this->saasvalidation->deleteResouceQuota('storage', $delete_file_size);
                        $total_storage_freed += $delete_file_size;
                    }
                    $this->media_storage->filedelete($timeline_filename, "uploads/student_timeline");
                }
            }
        }
        $this->db->trans_begin();

        foreach ($students as $id) {
            $this->student_model->doc_delete($id);
        }

        $this->student_model->bulkdelete($students);

        if ($this->db->trans_status() === FALSE) {

            $this->db->trans_rollback();
            echo json_encode(array('status' => 0, 'error' => '', 'message' => $this->lang->line('error_occurred_please_try_again')));
            return;
        } else {

            $this->db->trans_commit();

            $this->saasvalidation->deleteResouceQuota('no_of_student', $total_student_delete);

            echo json_encode(array('status' => 1, 'error' => '', 'message' => $this->lang->line('delete_message')));
            return;
        }
    }

    public function ajax_disable()
    {
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('student[]', $this->lang->line('student'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            $msg = array(
                'student[]' => form_error('student[]')
            );
            echo json_encode(array('status' => 0, 'error' => $msg, 'message' => ''));
            return;
        }

        $students = $this->input->post('student');
        $disable_data = array('is_active' => 'no', 'disable_at' => date('Y-m-d'));

        $this->db->trans_begin();
        foreach ($students as $id) {
            $this->student_model->disableStudent((int) $id, $disable_data);
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            echo json_encode(array('status' => 0, 'error' => array('db' => $this->lang->line('error_occurred_please_try_again')), 'message' => ''));
            return;
        }

        $this->db->trans_commit();
        echo json_encode(array('status' => 1, 'error' => '', 'message' => 'Selected student(s) disabled successfully and moved to Inactive Students.'));
        return;
    }

    public function profilesetting()
    {
        if (!$this->rbac->hasPrivilege('student_profile_update', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'System Settings');
        $this->session->set_userdata('sub_menu', 'System Settings/profilesetting');
        $data = array();
        $data['result'] = $this->setting_model->getSetting();
        $data['fields'] = get_student_editable_fields();
        $data['inserted_fields'] = $this->student_edit_field_model->get();
        $data['result'] = $this->setting_model->getSetting();
        $this->form_validation->set_rules('sch_id', $this->lang->line('id'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == true) {

            $student_profile_edit = isset($_POST['student_profile_edit']) ? 1 : 0;

            $data_record = array(
                'id' => $this->input->post('sch_id'),
                'student_profile_edit' => $student_profile_edit,
            );

            $this->setting_model->add($data_record);
            $this->session->set_flashdata('msg', '<div class="alert alert-left">' . $this->lang->line('update_message') . '</div>');
            redirect('student/profilesetting');
        }

        $data['sch_setting_detail'] = $this->sch_setting_detail;
        $data['custom_fields'] = $this->onlinestudent_model->getcustomfields();

        //setting enable disable fields//
        $data["studentpermissionList"] = $this->student_model->get_module_status();
        //setting enable disable fields//

        $this->load->view("layout/header");
        $this->load->view("student/profilesetting", $data);
        $this->load->view("layout/footer");
    }

    //***student dashboard setting***//
    public function save_student_dashboard_settings()
    {
        $this->form_validation->set_rules('name', $this->lang->line('student'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('status', $this->lang->line('status'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('status_type', $this->lang->line('status_type'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            $msg = array(
                'status' => form_error('status'),
                'name' => form_error('name'),
                'status_type' => form_error('status_type'),
            );
            $array = array('status' => '0', 'error' => $msg, 'msg' => $this->lang->line('something_went_wrong'));
        } else {
            $status_type = $this->input->post('status_type');

            if ($status_type == 'student') {
                $insert = array(
                    'name' => $this->input->post('name'),
                    'is_student' => $this->input->post('status'),
                );
            } else if ($status_type == 'parent') {
                $insert = array(
                    'name' => $this->input->post('name'),
                    'is_parent' => $this->input->post('status'),
                );
            }

            $this->student_model->save_student_dashboard_settings($insert);
            $array = array('status' => '1', 'error' => '', 'msg' => $this->lang->line('success_message'));
        }
        echo json_encode($array);
    }

    public function changeprofilesetting()
    {
        $this->form_validation->set_rules('name', $this->lang->line('student'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('status', $this->lang->line('status'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {

            $msg = array(
                'status' => form_error('status'),
                'name' => form_error('name'),
            );

            $array = array('status' => '0', 'error' => $msg, 'msg' => $this->lang->line('something_went_wrong'));
        } else {
            $insert = array(
                'name' => $this->input->post('name'),
                'status' => $this->input->post('status'),
            );
            $this->student_edit_field_model->add($insert);
            $array = array('status' => '1', 'error' => '', 'msg' => $this->lang->line('success_message'));
        }

        echo json_encode($array);
    }

    /**
     * This function is used to view bulk mail page
     */
    public function bulkmail()
    {
        if (!$this->rbac->hasPrivilege('login_credentials_send', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Communicate');
        $this->session->set_userdata('sub_menu', 'bulk_mail');
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $data['sch_setting'] = $this->sch_setting_detail;
        $data['bulkmailto'] = $this->customlib->bulkmailto();
        $data['notificationtype'] = $this->customlib->bulkmailnotificationtype();
        $data['fields'] = $this->customfield_model->get_custom_fields('students', 1);
        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('student/bulkmail', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $class = $this->input->post('class_id');
            $section = $this->input->post('section_id');

            $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
            if ($this->form_validation->run() == false) {
            } else {
                $data['class_id'] = $this->input->post('class_id');
                $data['section_id'] = $this->input->post('section_id');
                $resultlist = $this->student_model->searchByClassSection($class, $section);
                $data['resultlist'] = $resultlist;
            }

            $this->load->view('layout/header', $data);
            $this->load->view('student/bulkmail', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    /**
     * This function is used to send bulk mail to student and Parent
     */
    public function sendbulkmail()
    {
        $this->form_validation->set_rules('student[]', $this->lang->line('student'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('message_to', $this->lang->line('message_to'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('notification_type', $this->lang->line('notification_type'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            $msg = array(
                'student[]' => form_error('student[]'),
                'message_to' => form_error('message_to'),
                'notification_type' => form_error('notification_type'),
            );
            $array = array('status' => 0, 'error' => $msg, 'message' => '');
        } else {
            $students = $this->input->post('student');
            $message_to = $this->input->post('message_to');
            $notification_type = $this->input->post('notification_type');

            foreach ($students as $students_value) {

                $student_detail = $this->user_model->student_information($students_value);

                if (($message_to == 1 && $notification_type == 1) || ($message_to == 1 && $notification_type == 3) || ($message_to == 3 && $notification_type == 3)) {

                    $sender_details = array('student_id' => $students_value, 'contact_no' => $student_detail[0]->mobileno, 'email' => $student_detail[0]->email, 'student_session_id' => $student_detail[0]->student_session_id);

                    $this->mailsmsconf->bulkmailsms('student_admission', $sender_details);
                }

                if (($message_to == 1 && $notification_type == 2) || ($message_to == 1 && $notification_type == 3) || ($message_to == 3 && $notification_type == 3) || ($message_to == 3 && $notification_type == 2)) {

                    $student_login_detail = array('display_name' => $student_detail[0]->firstname . ' ' . $student_detail[0]->lastname, 'id' => $students_value, 'credential_for' => 'student', 'username' => $student_detail[0]->username, 'password' => $student_detail[0]->password, 'contact_no' => $student_detail[0]->mobileno, 'email' => $student_detail[0]->email, 'student_session_id' => $student_detail[0]->student_session_id, 'admission_no' => $student_detail[0]->admission_no);

                    $this->mailsmsconf->bulkmailsms('student_login_credential', $student_login_detail);
                }

                if (($message_to == 2 && $notification_type == 1) || ($message_to == 2 && $notification_type == 3) || ($message_to == 3 && $notification_type == 3) || ($message_to == 3 && $notification_type == 1)) {

                    $sender_details = array('student_id' => $students_value, 'contact_no' => $student_detail[0]->guardian_phone, 'email' => $student_detail[0]->guardian_email, 'student_session_id' => $student_detail[0]->student_session_id);

                    $this->mailsmsconf->bulkmailsms('student_admission', $sender_details);
                }

                if (($message_to == 2 && $notification_type == 2) || ($message_to == 2 && $notification_type == 3) || ($message_to == 3 && $notification_type == 3) || ($message_to == 3 && $notification_type == 2)) {

                    $parent_detail = $this->user_model->read_single_child($student_detail[0]->parent_id);

                    $parent_login_detail = array('display_name' => $student_detail[0]->firstname . ' ' . $student_detail[0]->lastname, 'id' => $students_value, 'credential_for' => 'parent', 'username' => $parent_detail->username, 'password' => $parent_detail->password, 'contact_no' => $student_detail[0]->guardian_phone, 'email' => $student_detail[0]->guardian_email, 'student_session_id' => $student_detail[0]->student_session_id, 'admission_no' => $student_detail[0]->admission_no);

                    $this->mailsmsconf->bulkmailsms('student_login_credential', $parent_login_detail);
                }
            }

            $array = array('status' => 1, 'error' => '', 'message' => $this->lang->line('message_sent_successfully'));
        }
        echo json_encode($array);
    }


    public function dtstudentlist()
    {
        $currency_symbol = $this->customlib->getSchoolCurrencyFormat();
        $class = $this->input->post('class_id');
        $section = $this->input->post('section_id');
        $search_text = $this->input->post('search_text');
        $search_type = $this->input->post('srch_type');
        $classlist = $this->class_model->get();
        $classlist = $classlist;
        $carray = array();
        if (!empty($classlist)) {
            foreach ($classlist as $ckey => $cvalue) {
                $carray[] = $cvalue["id"];
            }
        }

        $sch_setting = $this->sch_setting_detail;

        if ($search_type == "search_filter") {
            $resultlist = $this->student_model->searchdtByClassSection($class, $section);
        } elseif ($search_type == "search_full") {
            $resultlist = $this->student_model->searchFullText($search_text, $carray);
        }

        $students = array();
        $students = json_decode($resultlist);

        $dt_data = array();
        $fields = $this->customfield_model->get_custom_fields('students', 1);

        if (!empty($students->data)) {
            foreach ($students->data as $student_key => $student) {

                $sectionListHtml = "<ul class='liststyle1'>";
                if (!empty($student->class_section_list)) {
                    $sections = explode(', ', $student->class_section_list);
                    foreach ($sections as $section) {
                        $sectionListHtml .= "<li style='padding: 0px 6px 2px;'>" . htmlspecialchars($section) . "</li> ";
                    }
                }
                $sectionListHtml .= "</ul>";

                $editbtn = '';
                $deletebtn = '';
                $viewbtn = '';
                $collectbtn = '';
                $print_button = "";

                $viewbtn = "<div class='d-flex gap-0-5 text-right float-right'><a href='" . base_url() . "student/view/" . $student->id . "'   class='btn btn-primary btn-xs'  data-toggle='tooltip' title='" . $this->lang->line('view') . "'><i class='fa fa-reorder'></i></a>";

                if ($this->rbac->hasPrivilege('student', 'can_edit')) {
                    $editbtn = "<a href='" . base_url() . "student/edit/" . $student->id . "'   class='btn btn-primary btn-xs'  data-toggle='tooltip' title='" . $this->lang->line('edit') . "'><i class='fa fa-pencil'></i></a>";
                }
                if ($this->module_lib->hasActive('fees_collection') && $this->rbac->hasPrivilege('collect_fees', 'can_add')) {

                    $collectbtn = "<a href='" . base_url() . "studentfee/addfee/" . $student->student_session_id . "'   class='btn btn-primary btn-xs'  data-toggle='tooltip' title='Collect Fees'><span >" . $currency_symbol . "</a>";
                }

                $loading = "<i class='fa fa-circle-o-notch fa-spin'></i>";
                $print_button = '<a type="button" class="btn btn-primary btn-xs print_student_details shadow-none" data-student_id="' . $student->id . '" data-student_name="' . $this->customlib->getFullName($student->firstname, $student->middlename, $student->lastname, $sch_setting->middlename, $sch_setting->lastname) . '" data-admission_no="' . $student->admission_no . '" data-action="download" data-placement="bottom" data-toggle="tooltip" data-original-title=" ' . $this->lang->line('print') . ' "  data-loading-text="' . $loading . '" ><i class="fa fa-print"></i></a></div>';

                $row = array();
                $row[] = $student->admission_no;
                $row[] = "<a href='" . base_url() . "student/view/" . $student->id . "'>" . $this->customlib->getFullName($student->firstname, $student->middlename, $student->lastname, $sch_setting->middlename, $sch_setting->lastname) . "</a>";
                if ($sch_setting->roll_no) {
                    $row[] = $student->roll_no;
                }
                $row[] = $sectionListHtml;

                if ($sch_setting->father_name) {
                    $row[] = $student->father_name;
                }

                $row[] = $this->customlib->dateformat($student->dob);

                if (!empty($student->gender)) {
                    $row[] = $this->lang->line(strtolower($student->gender));
                } else {
                    $row[] = '';
                }

                if ($sch_setting->category) {
                    $row[] = $student->category;
                }
                if ($sch_setting->mobile_no) {
                    $row[] = $student->mobileno;
                }

                foreach ($fields as $fields_key => $fields_value) {

                    $custom_name = $fields_value->name;
                    $display_field = $student->$custom_name;
                    if ($fields_value->type == "link") {
                        $display_field = "<a href=" . $student->$custom_name . " target='_blank'>" . $student->$custom_name . "</a>";
                    }
                    $row[] = $display_field;
                }

                $row[] = $viewbtn . '' . $editbtn . '' . $collectbtn . '' . $print_button;

                $dt_data[] = $row;
            }
        }
        $sch_setting = $this->sch_setting_detail;
        $student_detail_view = $this->load->view('student/_searchDetailView', array('sch_setting' => $sch_setting, 'students' => $students), true);
        $json_data = array(
            "draw" => intval($students->draw),
            "recordsTotal" => intval($students->recordsTotal),
            "recordsFiltered" => intval($students->recordsFiltered),
            "data" => $dt_data,
            "student_detail_view" => $student_detail_view,
        );

        echo json_encode($json_data);
    }

    //datatable function to check search parameter validation
    public function searchvalidation()
    {
        $class_id = $this->input->post('class_id');
        $section_id = $this->input->post('section_id');

        $srch_type = $this->input->post('search_type');
        $search_text = $this->input->post('search_text');

        if ($srch_type == 'search_filter') {

            $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
            if ($this->form_validation->run() == true) {

                $params = array('srch_type' => $srch_type, 'class_id' => $class_id, 'section_id' => $section_id);
                $array = array('status' => 1, 'error' => '', 'params' => $params);
                echo json_encode($array);
            } else {

                $error = array();
                $error['class_id'] = form_error('class_id');
                $array = array('status' => 0, 'error' => $error);
                echo json_encode($array);
            }
        } else {
            $params = array('srch_type' => 'search_full', 'class_id' => $class_id, 'section_id' => $section_id, 'search_text' => $search_text);
            $array = array('status' => 1, 'error' => '', 'params' => $params);
            echo json_encode($array);
        }
    }

    public function getStudentByClassSection()
    {
        $data = array();
        $cls_section_id = $this->input->post('cls_section_id');
        $data['fields'] = $this->customfield_model->get_custom_fields('students', 1);
        $student_list = $this->student_model->getStudentBy_class_section_id($cls_section_id);
        $data['student_list'] = $student_list;
        $data['sch_setting'] = $this->sch_setting_detail;
        $page = $this->load->view('reports/_getStudentByClassSection', $data, true);
        echo json_encode(array('status' => 1, 'page' => $page));
    }

    public function handle_upload($str, $var)
    {
        $image_validate = $this->config->item('image_validate');
        $result = $this->filetype_model->get();

        if (isset($_FILES[$var]) && !empty($_FILES[$var]['name'])) {

            $file_type = $_FILES[$var]['type'];
            $file_size = $_FILES[$var]["size"];
            $file_name = $_FILES[$var]["name"];

            $allowed_extension = array_map('trim', array_map('strtolower', explode(',', $result->image_extension)));
            $allowed_mime_type = array_map('trim', array_map('strtolower', explode(',', $result->image_mime)));
            $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if ($files = @getimagesize($_FILES[$var]['tmp_name'])) {

                if (!in_array($files['mime'], $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_upload', $this->lang->line('file_type_not_allowed'));
                    return false;
                }

                if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_upload', $this->lang->line('extension_not_allowed'));
                    return false;
                }

                if ($file_size > $result->image_size) {
                    $this->form_validation->set_message('handle_upload', $this->lang->line('file_size_shoud_be_less_than') . number_format($result->image_size / 1048576, 2) . " MB");
                    return false;
                }
            } else {

                $this->form_validation->set_message('handle_upload', $this->lang->line('file_type_not_allowed_or_extension_not_allowed'));
                return false;
            }

            return true;
        }

        return true;
    }

    public function handle_uploadfordoc($str, $var)
    {
        $image_validate = $this->config->item('file_validate');
        $result = $this->filetype_model->get();
        if (isset($_FILES[$var]) && !empty($_FILES[$var]['name'])) {

            $file_type = $_FILES[$var]['type'];
            $file_size = $_FILES[$var]["size"];
            $file_name = $_FILES[$var]["name"];

            $allowed_extension = array_map('trim', array_map('strtolower', explode(',', $result->file_extension)));
            $allowed_mime_type = array_map('trim', array_map('strtolower', explode(',', $result->file_mime)));
            $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mtype = finfo_file($finfo, $_FILES[$var]['tmp_name']);
            finfo_close($finfo);

            if (!in_array($mtype, $allowed_mime_type)) {
                $this->form_validation->set_message('handle_uploadfordoc', $this->lang->line('file_type_not_allowed'));
                return false;
            }

            if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                $this->form_validation->set_message('handle_uploadfordoc', $this->lang->line('extension_not_allowed'));
                return false;
            }

            if ($file_size > $result->file_size) {
                $this->form_validation->set_message('handle_uploadfordoc', $this->lang->line('file_size_shoud_be_less_than') . number_format($result->file_size / 1048576, 2) . " MB");
                return false;
            }

            return true;
        }
    }

    public function countAttendance($session_year_start, $student_session_id)
    {
        $attendencetypes = $this->attendencetype_model->getAttType();

        $record = array();
        foreach ($attendencetypes as $type_key => $type_value) {
            $record[$type_value['id']] = 0;
        }

        for ($i = 1; $i <= 12; $i++) {
            $start_month = date('Y-m-d', strtotime($session_year_start));
            $end_month = date('Y-m-t', strtotime($session_year_start));
            $session_year_start = date('Y-m-d', strtotime('+1 month', strtotime($session_year_start)));

            $attendences = $this->stuattendence_model->student_attendence_bw_date($start_month, $end_month, $student_session_id);
            if (!empty($attendences)) {
                foreach ($attendences as $attendence_key => $attendence_value) {
                    $record[$attendence_value->attendence_type_id] += 1;
                }
            }
        }

        return $record;
    }

    public function startmonthandend()
    {
        $startmonth = $this->setting_model->getStartMonth();
        if ($startmonth == 1) {
            $endmonth = 12;
        } else {
            $endmonth = $startmonth - 1;
        }
        return array($startmonth, $endmonth);
    }

    public function getAdmissionNoByGuardianEmail()
    {
        $student_id = $_POST['student_id'];
        $guardian_email = $_POST['guardian_email'];

        $student_admission_no = $this->student_model->getAdmissionNoByGuardianEmail($student_id, $guardian_email);

        if (!empty($student_admission_no['guardian_email'])) {

            echo $this->lang->line('this_guardian_email_is_already_exists_for_an_existing_student_and_their_siblings_guardian_email_if_this_student_is_also_sibling_then_add_as_sibling') . ' - ' . $this->lang->line('student') . ': ' . $student_admission_no['firstname'] . " " . $student_admission_no['middlename'] . " " . $student_admission_no['lastname'] . " (" . $student_admission_no['admission_no'] . ")";
        } else {
            echo "";
        }
    }

    public function getAdmissionNoByGuardianPhone()
    {
        $student_id = $_POST['student_id'];
        $guardian_phone = $_POST['guardian_phone'];

        $student_admission_no = $this->student_model->getAdmissionNoByGuardianPhone($student_id, $guardian_phone);

        if (!empty($student_admission_no['guardian_phone'])) {

            echo $this->lang->line('this_guardian_phone_is_already_exists_for_an_existing_student_and_their_siblings_guardian_phone_if_this_student_is_also_sibling_then_add_as_sibling') . ' - ' . $this->lang->line('student') . ': ' . $student_admission_no['firstname'] . " " . $student_admission_no['middlename'] . " " . $student_admission_no['lastname'] . " (" . $student_admission_no['admission_no'] . ")";
        } else {
            echo "";
        }
    }

    public function printStudentDetails()
    {
        $student_id = $_POST['student_id'];
        $result = $this->student_model->getRecentRecord($student_id);
        $data['student'] = $this->student_model->getStudentByClassSectionIDWithCustomfield($result['class_id'], $result['section_id'], $student_id);
        $data['sch_setting'] = $this->sch_setting_detail;
        $data['category_list'] = $this->category_model->get();
        $data['fields'] = $this->customfield_model->get_custom_fields('students');
        $html = $this->load->view('print/printStudentDetails', $data, true);
        $this->load->library('m_pdf');
        $mpdf = $this->m_pdf->load();
        $stylesheet = file_get_contents(base_url() . 'backend/dist/css/ss-print.css'); // external css        
        $mpdf->WriteHTML($stylesheet, 1); // Writing style to pdf         
        $mpdf->SetWatermarkText("", .2); // add watermark text to be show in marksheet
        $mpdf->SetDisplayMode('fullpage');
        $mpdf->showWatermarkText = true;
        $mpdf->autoScriptToLang = true;
        $mpdf->baseScript = 1;
        $mpdf->autoLangToFont = true;
        $mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);
        $content = $mpdf->Output(random_string() . '.pdf', 'I');
        return $content;
    }

    //===============ADDED GOOGLE DRIVE==================//

    public function searchvalidationtitle()
    {
        $image_first_title = $this->input->post('image_first_title');

        $this->form_validation->set_rules('image_first_title', $this->lang->line('title'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == true) {
            $params = array('image_first_title' => $image_first_title);
            $array = array('status' => 1, 'error' => '', 'params' => $params);
            echo json_encode($array);
        } else {
            $error = array();
            $error['image_first_title'] = form_error('image_first_title');
            $array = array('status' => 0, 'error' => $error);
            echo json_encode($array);
        }
    }

    public function save_image()
    {

        $student_id = $_POST['student_id'];
        $first_title = $_POST['first_title'];
        $accessToken = $_POST['accessToken'];
        $data = $_POST['data'];

        $savedFiles = [];


        $totalSize = $this->media_storage->getTmpGoogleDriveFileSize($data['docs'], $accessToken);


        $params_to_pass = "storage,$totalSize";

        $this->form_validation->set_rules(
            'validate_resource',
            'Documents',
            "callback_validateCanAddNewResource[storage,{$totalSize}]"
        );

        if ($this->form_validation->run() == false) {
            $msg = array(
                'validate_resource' => form_error('validate_resource')
            );
            $array = array('status' => 'fail', 'error' => $msg, 'message' => '');
        } else {

            $total_image_failed_size = 0;
            $this->saasvalidation->updateResouceQuota('storage', $totalSize);

            for ($i = 0; $i < count($data['docs']); $i++) {

                $file = $data['docs'][$i];

                $fileId = $file['id'];
                $fileName = $file['name'];
                $mimeType = $file['mimeType'];

                //=================rename image================//
                $name = $file['name'];
                $fileName = time() . "-" . uniqid(rand()) . "!" . $name;
                //=================rename image================//

                // Correct server-side path
                $destination = FCPATH . "uploads/student_documents/$student_id/" . $fileName;

                // Make sure folder exists
                if (!file_exists(dirname($destination))) {
                    mkdir(dirname($destination), 0777, true);
                }

                // Build API URL
                $downloadUrl = "https://www.googleapis.com/drive/v3/files/{$fileId}?alt=media";

                // Use cURL with access token
                $ch = curl_init($downloadUrl);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    "Authorization: Bearer {$accessToken}"
                ]);

                $fileData = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);

                // Save if successful
                if ($httpCode === 200 && $fileData !== false) {
                    $result = file_put_contents($destination, $fileData);


                    if ($result === false) {
                        // Add size of failed file only
                        $total_image_failed_size += $this->media_storage->getTmpGoogleDriveFileSize($fileId, $accessToken);
                        continue; // do NOT save in database
                    }


                    $savedFiles[] = $fileName;
                }

                //line added
                $data_img = array('student_id' => $student_id, 'title' => $first_title, 'doc' => $fileName);
                $this->student_model->adddoc($data_img);
                //line added
            }


            if ($total_image_failed_size > 0) {
                $this->saasvalidation->deleteResouceQuota('storage', $total_image_failed_size);
            }


            $array = ['status' => 'success', 'message' => $this->lang->line('file_upload_successfully')];
        }

        echo json_encode($array);
    }


    public function validateCanAddNewResource($input, $resource_name)
    {
        list($resource_name, $quantity) = explode(',', $resource_name);

        return $this->saasvalidation->validateCanAddNewResource($input, $resource_name, $quantity);
    }

    public function get_student_analysis($student_id = null)
    {
        header('Content-Type: application/json');

        if (empty($student_id)) {
            $student_id = $this->input->post('student_id');
            if (empty($student_id)) {
                $student_id = $this->input->get('student_id');
            }
        }

        if (empty($student_id)) {
            echo json_encode(array('status' => 'fail', 'message' => 'Student ID is required'));
            return;
        }

        $response_data = $this->_get_student_analysis_data($student_id);
        if (!$response_data) {
            echo json_encode(array('status' => 'fail', 'message' => 'Student not found'));
            return;
        }

        echo json_encode(array(
            'status' => 'success',
            'data' => $response_data,
            'insights' => isset($response_data['insights']) ? $response_data['insights'] : null
        ));
    }

    public function export_analysis($student_id = null)
    {
        if (empty($student_id)) {
            $student_id = $this->input->get('student_id');
        }
        if (empty($student_id)) {
            redirect('student/search');
        }

        $student = $this->student_model->get($student_id);
        if (empty($student)) {
            redirect('student/search');
        }

        $data['student'] = $student;
        $data['sch_setting'] = $this->sch_setting_detail;
        $data['setting'] = $this->setting_model->getSetting();
        $data['analysis'] = $this->_get_student_analysis_data($student_id);

        $this->load->view('student/print_student_analysis', $data);
    }

    private function _get_student_analysis_data($student_id)
    {
        $student = $this->student_model->get($student_id);
        if (empty($student)) {
            return false;
        }

        // Get all student_session_ids for this student
        $this->db->select('id')->from('student_session')->where('student_id', $student_id);
        $sess_query = $this->db->get();
        $sess_rows = $sess_query ? $sess_query->result_array() : array();
        $all_student_session_ids = !empty($sess_rows) ? array_column($sess_rows, 'id') : array();
        if (!empty($student['student_session_id']) && !in_array($student['student_session_id'], $all_student_session_ids)) {
            $all_student_session_ids[] = $student['student_session_id'];
        }
        if (empty($all_student_session_ids)) {
            $all_student_session_ids = array(0);
        }

        // 1. Basic Info
        $sch_setting = $this->sch_setting_detail;
        $student_name = $this->customlib->getFullName($student['firstname'], $student['middlename'], $student['lastname'], $sch_setting->middlename, $sch_setting->lastname);
        $image_url = !empty($student["image"]) ? $this->media_storage->getImageURL($student["image"]) : ($student['gender'] == 'Female' ? $this->media_storage->getImageURL("uploads/student_images/default_female.jpg") : $this->media_storage->getImageURL("uploads/student_images/default_male.jpg"));

        // 2. Attendance Analytics
        $this->db->select('student_attendences.*, attendence_type.type as att_type, attendence_type.key_value as `key`');
        $this->db->from('student_attendences');
        $this->db->join('attendence_type', 'attendence_type.id = student_attendences.attendence_type_id', 'left');
        $this->db->where_in('student_attendences.student_session_id', $all_student_session_ids);
        $this->db->order_by('student_attendences.date', 'ASC');
        $all_att = $this->db->get()->result_array();

        $present_count = 0;
        $half_day_count = 0;
        $late_count = 0;
        $absent_count = 0;
        $holiday_count = 0;
        $monthly_map = array();

        if (!empty($all_att)) {
            foreach ($all_att as $att) {
                $type_id = intval($att['attendence_type_id']);
                $date_val = $att['date'];
                $month_year_key = date('Y-m', strtotime($date_val));
                $m_name = date('F', strtotime($date_val));
                $y_val = date('Y', strtotime($date_val));

                if (!isset($monthly_map[$month_year_key])) {
                    $monthly_map[$month_year_key] = array(
                        'month' => $m_name,
                        'year' => $y_val,
                        'total_days' => 0,
                        'present' => 0,
                        'absent' => 0,
                        'late' => 0,
                        'half_day' => 0,
                        'holiday' => 0,
                        'percentage' => 0
                    );
                }

                if ($type_id == 1) { // Present
                    $present_count++;
                    $monthly_map[$month_year_key]['present']++;
                    $monthly_map[$month_year_key]['total_days']++;
                } elseif ($type_id == 3) { // Late
                    $late_count++;
                    $monthly_map[$month_year_key]['late']++;
                    $monthly_map[$month_year_key]['total_days']++;
                } elseif ($type_id == 4) { // Absent
                    $absent_count++;
                    $monthly_map[$month_year_key]['absent']++;
                    $monthly_map[$month_year_key]['total_days']++;
                } elseif ($type_id == 2 || $type_id == 6) { // Half Day
                    $half_day_count++;
                    $monthly_map[$month_year_key]['half_day']++;
                    $monthly_map[$month_year_key]['total_days']++;
                } elseif ($type_id == 5) { // Holiday
                    $holiday_count++;
                    $monthly_map[$month_year_key]['holiday']++;
                }
            }
        }

        $total_working_days = $present_count + $half_day_count + $late_count + $absent_count;
        $effective_present = $present_count + ($late_count * 0.5) + ($half_day_count * 0.5);
        $attendance_pct = ($total_working_days > 0) ? round(($effective_present / $total_working_days) * 100, 1) : 0;

        if ($total_working_days == 0) {
            $att_health = 'No Attendance Recorded Yet';
            $att_class = 'info';
        } elseif ($attendance_pct >= 85) {
            $att_health = 'Excellent';
            $att_class = 'success';
        } elseif ($attendance_pct >= 75) {
            $att_health = 'Good';
            $att_class = 'primary';
        } elseif ($attendance_pct >= 60) {
            $att_health = 'Average (Below 75%)';
            $att_class = 'warning';
        } else {
            $att_health = 'Critical / Low Attendance';
            $att_class = 'danger';
        }

        $monthly_trend = array();
        ksort($monthly_map);
        foreach ($monthly_map as $myk => $mdata) {
            $m_eff = $mdata['present'] + ($mdata['late'] * 0.5) + ($mdata['half_day'] * 0.5);
            $mdata['percentage'] = ($mdata['total_days'] > 0) ? round(($m_eff / $mdata['total_days']) * 100, 1) : 0;
            $monthly_trend[] = $mdata;
        }

        // 3. Examination Analytics
        $exams_list = array();
        $subject_marks_agg = array();
        $total_marks_obtained_all = 0;
        $total_max_marks_all = 0;

        // 3A. Standard Exam Groups
        foreach ($all_student_session_ids as $s_sess_id) {
            $exam_results = $this->examgroupstudent_model->searchStudentExams($s_sess_id, false, false);
            if (!empty($exam_results)) {
                foreach ($exam_results as $ex) {
                    $exam_name = isset($ex->exam) ? $ex->exam : (isset($ex->exam_group_name) ? $ex->exam_group_name : (isset($ex->name) ? $ex->name : 'Examination'));
                    $e_obtained = 0;
                    $e_max = 0;
                    $sub_items = array();

                    if (!empty($ex->exam_result) && isset($ex->exam_result['exam_result'])) {
                        foreach ($ex->exam_result['exam_result'] as $sub_res) {
                            $sub_name = isset($sub_res->subject_name) ? $sub_res->subject_name : (isset($sub_res->name) ? $sub_res->name : 'Subject');
                            $get_m = isset($sub_res->get_marks) ? floatval($sub_res->get_marks) : 0;
                            $max_m = (isset($sub_res->max_marks) && floatval($sub_res->max_marks) > 0) ? floatval($sub_res->max_marks) : 100;
                            $sub_pct = ($max_m > 0) ? round(($get_m / $max_m) * 100, 1) : 0;
                            $sub_grade = $this->_calculate_grade($sub_pct);

                            $sub_items[] = array(
                                'subject' => $sub_name,
                                'marks_obtained' => $get_m,
                                'max_marks' => $max_m,
                                'percentage' => $sub_pct,
                                'grade' => $sub_grade,
                                'is_absent' => isset($sub_res->is_absent) ? $sub_res->is_absent : 0
                            );

                            $e_obtained += $get_m;
                            $e_max += $max_m;

                            if (!isset($subject_marks_agg[$sub_name])) {
                                $subject_marks_agg[$sub_name] = array('obtained' => 0, 'max' => 0, 'count' => 0);
                            }
                            $subject_marks_agg[$sub_name]['obtained'] += $get_m;
                            $subject_marks_agg[$sub_name]['max'] += $max_m;
                            $subject_marks_agg[$sub_name]['count']++;
                        }
                    }

                    if ($e_max > 0 || !empty($sub_items)) {
                        $e_pct = ($e_max > 0) ? round(($e_obtained / $e_max) * 100, 1) : 0;
                        $exams_list[] = array(
                            'exam_name' => $exam_name,
                            'marks_obtained' => $e_obtained,
                            'max_marks' => $e_max,
                            'percentage' => $e_pct,
                            'grade' => $this->_calculate_grade($e_pct),
                            'status' => ($e_pct >= 40) ? 'Pass' : 'Fail',
                            'subjects' => $sub_items
                        );

                        $total_marks_obtained_all += $e_obtained;
                        $total_max_marks_all += $e_max;
                    }
                }
            }
        }

        // 3B. CBSE Exams
        if ($this->module_lib->hasModule('cbseexam') && file_exists(APPPATH . 'models/cbseexam/Cbseexam_exam_model.php')) {
            $this->load->model("cbseexam/cbseexam_exam_model");
            $this->load->model("cbseexam/cbseexam_grade_model");
            $this->load->model("cbseexam/cbseexam_assessment_model");

            foreach ($all_student_session_ids as $s_sess_id) {
                $cbse_exam_list = $this->cbseexam_exam_model->getStudentExamByStudentSession($s_sess_id);
                if (!empty($cbse_exam_list)) {
                    foreach ($cbse_exam_list as $c_exam) {
                        $c_exam_id = $c_exam->cbse_exam_id;
                        $c_exam_name = isset($c_exam->name) ? $c_exam->name : (isset($c_exam->exam) ? $c_exam->exam : 'CBSE Examination');
                        $c_res = $this->cbseexam_exam_model->getStudentResultByExamId($c_exam_id, array($s_sess_id));
                        if (!empty($c_res)) {
                            $c_obtained = 0;
                            $c_max = 0;
                            $c_sub_items = array();

                            foreach ($c_res as $c_row) {
                                $s_id = $c_row->subject_id;
                                $s_name = !empty($c_row->subject_name) ? $c_row->subject_name : 'Subject';
                                $marks = (isset($c_row->marks) && $c_row->marks !== '') ? floatval($c_row->marks) : 0;
                                $max_m = (isset($c_row->maximum_marks) && floatval($c_row->maximum_marks) > 0) ? floatval($c_row->maximum_marks) : 100;
                                $is_abs = isset($c_row->is_absent) ? $c_row->is_absent : 0;

                                $c_obtained += $marks;
                                $c_max += $max_m;

                                if (!isset($c_sub_items[$s_id])) {
                                    $c_sub_items[$s_id] = array(
                                        'subject' => $s_name,
                                        'marks_obtained' => 0,
                                        'max_marks' => 0,
                                        'percentage' => 0,
                                        'grade' => '',
                                        'is_absent' => $is_abs
                                    );
                                }
                                $c_sub_items[$s_id]['marks_obtained'] += $marks;
                                $c_sub_items[$s_id]['max_marks'] += $max_m;

                                if (!isset($subject_marks_agg[$s_name])) {
                                    $subject_marks_agg[$s_name] = array('obtained' => 0, 'max' => 0, 'count' => 0);
                                }
                                $subject_marks_agg[$s_name]['obtained'] += $marks;
                                $subject_marks_agg[$s_name]['max'] += $max_m;
                                $subject_marks_agg[$s_name]['count']++;
                            }

                            foreach ($c_sub_items as &$csi) {
                                $csi['percentage'] = ($csi['max_marks'] > 0) ? round(($csi['marks_obtained'] / $csi['max_marks']) * 100, 1) : 0;
                                $csi['grade'] = $this->_calculate_grade($csi['percentage']);
                            }
                            unset($csi);

                            if ($c_max > 0 || !empty($c_sub_items)) {
                                $c_pct = ($c_max > 0) ? round(($c_obtained / $c_max) * 100, 1) : 0;
                                $exams_list[] = array(
                                    'exam_name' => $c_exam_name,
                                    'marks_obtained' => $c_obtained,
                                    'max_marks' => $c_max,
                                    'percentage' => $c_pct,
                                    'grade' => $this->_calculate_grade($c_pct),
                                    'status' => ($c_pct >= 40) ? 'Pass' : 'Fail',
                                    'subjects' => array_values($c_sub_items)
                                );

                                $total_marks_obtained_all += $c_obtained;
                                $total_max_marks_all += $c_max;
                            }
                        }
                    }
                }
            }
        }

        // Subject Summary
        $subject_summary = array();
        foreach ($subject_marks_agg as $sName => $sData) {
            $avg_pct = ($sData['max'] > 0) ? round(($sData['obtained'] / $sData['max']) * 100, 1) : 0;
            $subject_summary[] = array(
                'subject' => $sName,
                'avg_percentage' => $avg_pct,
                'grade' => $this->_calculate_grade($avg_pct),
                'total_obtained' => $sData['obtained'],
                'total_max' => $sData['max']
            );
        }

        // Sort subjects by score
        usort($subject_summary, function ($a, $b) {
            return $b['avg_percentage'] <=> $a['avg_percentage'];
        });

        $top_subjects = array();
        $lowest_subjects = array();
        if (!empty($subject_summary)) {
            foreach (array_slice($subject_summary, 0, 2) as $ts) {
                $top_subjects[] = $ts['subject'] . ' (' . $ts['avg_percentage'] . '%)';
            }
            if (count($subject_summary) > 2) {
                $lowest_subjects[] = end($subject_summary)['subject'] . ' (' . end($subject_summary)['avg_percentage'] . '%)';
            }
        }

        $overall_exam_pct = ($total_max_marks_all > 0) ? round(($total_marks_obtained_all / $total_max_marks_all) * 100, 1) : 0;
        $overall_grade = ($total_max_marks_all > 0) ? $this->_calculate_grade($overall_exam_pct) : 'N/A';

        // 4. Fees Analytics
        $total_fee_amt = 0;
        $total_paid_amt = 0;
        $total_disc_amt = 0;
        $total_fine_amt = 0;
        $total_balance_amt = 0;

        foreach ($all_student_session_ids as $s_sess_id) {
            $student_due_fee = $this->studentfeemaster_model->getStudentFees($s_sess_id);
            if (!empty($student_due_fee)) {
                foreach ($student_due_fee as $fee) {
                    $total_fee_amt += isset($fee->amount) ? floatval($fee->amount) : 0;
                    if (!empty($fee->amount_detail)) {
                        $dep = json_decode($fee->amount_detail);
                        if (!empty($dep)) {
                            foreach ($dep as $d) {
                                $total_paid_amt += isset($d->amount) ? floatval($d->amount) : 0;
                                $total_disc_amt += isset($d->amount_discount) ? floatval($d->amount_discount) : 0;
                                $total_fine_amt += isset($d->amount_fine) ? floatval($d->amount_fine) : 0;
                            }
                        }
                    }
                }
            }
        }

        $total_balance_amt = max(0, $total_fee_amt - ($total_paid_amt + $total_disc_amt));
        if ($total_fee_amt == 0) {
            $fee_status = 'No Fees Due';
            $fee_status_class = 'success';
        } elseif ($total_balance_amt <= 0) {
            $fee_status = 'Fully Paid';
            $fee_status_class = 'success';
        } elseif ($total_paid_amt > 0) {
            $fee_status = 'Partially Paid';
            $fee_status_class = 'warning';
        } else {
            $fee_status = 'Pending / Unpaid';
            $fee_status_class = 'danger';
        }

        // 5. Behavior & Timeline
        $behavior_points = 0;
        $incident_count = 0;
        if ($this->module_lib->hasModule('behaviour_records')) {
            $this->load->model("studentincidents_model");
            $tp = $this->studentincidents_model->totalpoints($student_id);
            $behavior_points = isset($tp['totalpoints']) ? intval($tp['totalpoints']) : 0;
            $incidents = $this->studentincidents_model->studentbehaviour($student_id);
            $incident_count = !empty($incidents) ? count($incidents) : 0;
        }
        $timeline_records = $this->timeline_model->getStudentTimeline($student_id, '');
        $timeline_count = !empty($timeline_records) ? count($timeline_records) : 0;

        // 6. Automated Performance Metrics & AI Insights
        if ($total_max_marks_all > 0) {
            $composite_score = round(($overall_exam_pct * 0.7) + ($attendance_pct * 0.3), 1);
            $perf_label = ($composite_score >= 85) ? 'High Achiever' : (($composite_score >= 70) ? 'Consistent Performer' : (($composite_score >= 50) ? 'Average / Needs Guidance' : 'At-Risk / Needs Immediate Attention'));
        } else {
            if ($total_working_days > 0) {
                $composite_score = round($attendance_pct, 1);
                $perf_label = ($attendance_pct >= 85) ? 'Consistent Attendance (Assessments Pending)' : (($attendance_pct >= 70) ? 'Average Attendance (Assessments Pending)' : 'Attendance Review Required');
            } else {
                $composite_score = 0;
                $perf_label = 'New Admission / Orientation';
            }
        }

        $strengths = array();
        $focus_areas = array();

        if ($attendance_pct >= 85 && $total_working_days > 0) {
            $strengths[] = "Excellent attendance record (" . $attendance_pct . "%), indicating high consistency and dedication.";
        } elseif ($attendance_pct >= 70 && $total_working_days > 0) {
            $strengths[] = "Steady attendance pattern (" . $attendance_pct . "%) maintained across recorded working days.";
        }
        if (!empty($top_subjects)) {
            $strengths[] = "Strong mastery observed in " . implode(', ', $top_subjects) . ".";
        }
        if ($behavior_points >= 0 && $incident_count == 0) {
            $strengths[] = "Exemplary classroom discipline with zero negative behavioural incidents.";
        }
        if (empty($strengths)) {
            $strengths[] = "Active participant in daily classroom activities and school routines.";
        }

        if ($attendance_pct < 75 && $total_working_days > 0) {
            $focus_areas[] = "Attendance is at " . $attendance_pct . "%, which is below the recommended 75% threshold.";
        }
        if (!empty($lowest_subjects)) {
            $focus_areas[] = "Requires supplemental mentoring in " . implode(', ', $lowest_subjects) . " to elevate scores.";
        }
        if ($total_balance_amt > 0) {
            $focus_areas[] = "Outstanding fee balance of " . amountFormat($total_balance_amt) . " pending clearance.";
        }
        if (empty($focus_areas)) {
            $focus_areas[] = "Continue maintaining current high academic and attendance consistency into upcoming assessments.";
        }

        if ($total_max_marks_all > 0) {
            $summary_text = $student_name . " is categorized as a <strong>" . $perf_label . "</strong> with a composite performance score of <strong>" . $composite_score . "/100</strong>. Academic percentage stands at <strong>" . $overall_exam_pct . "%</strong> (" . $overall_grade . ") with an attendance health of <strong>" . $attendance_pct . "%</strong> (" . $att_health . ").";
            $recommendation = ($composite_score >= 80)
                ? "Recommended for advanced enrichment programs, inter-school competitions, and academic peer leadership roles."
                : (($composite_score >= 60)
                    ? "Recommended for structured weekly subject reviews and focused practice tests in weaker subject areas."
                    : "Schedule a dedicated parent-teacher academic review meeting and establish a daily monitored study timetable.");
        } else {
            $summary_text = $student_name . " is categorized as <strong>" . $perf_label . "</strong>. Attendance health stands at <strong>" . $attendance_pct . "%</strong> (" . $att_health . " across " . $total_working_days . " recorded working days). Formal academic examinations are currently pending for this session.";
            $recommendation = "Maintain regular attendance consistency and participate actively in upcoming formative assessments and class reviews.";
        }

        $default_insights = array(
            'summary' => $summary_text,
            'strengths' => $strengths,
            'focus_areas' => $focus_areas,
            'recommendation' => $recommendation,
            'source' => 'local_rule_engine'
        );

        $ai_payload = array(
            'student_id' => $student['id'],
            'student_name' => $student_name,
            'admission_no' => $student['admission_no'],
            'roll_no' => $student['roll_no'],
            'class' => $student['class'],
            'section' => $student['section'],
            'gender' => $student['gender'],
            'composite_score' => $composite_score,
            'performance_label' => $perf_label,
            'academic_percentage' => $overall_exam_pct,
            'academic_grade' => $overall_grade,
            'attendance_percentage' => $attendance_pct,
            'attendance_health' => $att_health,
            'total_working_days' => $total_working_days,
            'present_days' => $present_count,
            'absent_days' => $absent_count,
            'late_days' => $late_count,
            'half_days' => $half_day_count,
            'exams_count' => count($exams_list),
            'subject_summary' => $subject_summary,
            'top_subjects' => $top_subjects,
            'lowest_subjects' => $lowest_subjects,
            'fee_status' => $fee_status,
            'fee_balance' => $total_balance_amt,
            'behavior_points' => $behavior_points,
            'incident_count' => $incident_count
        );

        $final_insights = $this->_fetch_ai_insights($ai_payload, $default_insights);

        return array(
            'student' => array(
                'id' => $student['id'],
                'name' => $student_name,
                'admission_no' => $student['admission_no'],
                'roll_no' => $student['roll_no'],
                'class' => $student['class'],
                'section' => $student['section'],
                'gender' => $student['gender'],
                'dob' => (!empty($student['dob']) && $student['dob'] != '0000-00-00') ? date($sch_setting->date_format, strtotime($student['dob'])) : '',
                'image' => $image_url,
                'guardian_name' => $student['guardian_name'],
                'guardian_phone' => $student['guardian_phone'],
                'father_name' => $student['father_name'],
                'mother_name' => $student['mother_name']
            ),
            'overall_score' => array(
                'composite_score' => $composite_score,
                'performance_label' => $perf_label,
                'academic_percentage' => $overall_exam_pct,
                'academic_grade' => $overall_grade,
                'attendance_percentage' => $attendance_pct,
                'attendance_health' => $att_health,
                'attendance_class' => $att_class
            ),
            'attendance' => array(
                'total_working_days' => $total_working_days,
                'present' => $present_count,
                'late' => $late_count,
                'absent' => $absent_count,
                'half_day' => $half_day_count,
                'holiday' => $holiday_count,
                'percentage' => $attendance_pct,
                'health_status' => $att_health,
                'health_class' => $att_class,
                'monthly_trend' => $monthly_trend
            ),
            'examinations' => array(
                'exams_count' => count($exams_list),
                'total_obtained' => $total_marks_obtained_all,
                'total_max' => $total_max_marks_all,
                'overall_percentage' => $overall_exam_pct,
                'overall_grade' => $overall_grade,
                'exams_list' => $exams_list,
                'subject_summary' => $subject_summary,
                'top_subjects' => $top_subjects,
                'lowest_subjects' => $lowest_subjects
            ),
            'fees' => array(
                'total_amount' => $total_fee_amt,
                'paid_amount' => $total_paid_amt,
                'discount_amount' => $total_disc_amt,
                'fine_amount' => $total_fine_amt,
                'balance_amount' => $total_balance_amt,
                'status' => $fee_status,
                'status_class' => $fee_status_class
            ),
            'behavior' => array(
                'incident_count' => $incident_count,
                'total_points' => $behavior_points,
                'timeline_count' => $timeline_count
            ),
            'insights' => $final_insights
        );
    }

    private function _fetch_ai_insights($payload, $fallback_insights)
    {
        $insights = $fallback_insights;

        if (!function_exists('curl_init')) {
            return $insights;
        }

        $ch = curl_init($this->ai_insights_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        curl_setopt($ch, CURLOPT_TIMEOUT, 6);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response_body = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_error = curl_error($ch);
        curl_close($ch);

        if ($http_code >= 200 && $http_code < 300 && !empty($response_body)) {
            $decoded = json_decode($response_body, true);
            if (is_array($decoded)) {
                $raw_data = null;
                // 1. Root level 'insights'
                if (isset($decoded['insights']) && is_array($decoded['insights'])) {
                    $raw_data = $decoded['insights'];
                }
                // 2. Nested under 'data.insights'
                elseif (isset($decoded['data']['insights']) && is_array($decoded['data']['insights'])) {
                    $raw_data = $decoded['data']['insights'];
                }
                // 3. Directly in 'data'
                elseif (isset($decoded['data']) && is_array($decoded['data']) && (isset($decoded['data']['summary']) || isset($decoded['data']['strengths']))) {
                    $raw_data = $decoded['data'];
                }
                // 4. Directly at root level
                elseif (isset($decoded['summary']) || isset($decoded['strengths']) || isset($decoded['focus_areas']) || isset($decoded['recommendation'])) {
                    $raw_data = $decoded;
                }

                if (!empty($raw_data)) {
                    if (!empty($raw_data['summary'])) {
                        $insights['summary'] = $raw_data['summary'];
                    }
                    if (!empty($raw_data['strengths'])) {
                        $insights['strengths'] = is_array($raw_data['strengths']) ? $raw_data['strengths'] : array($raw_data['strengths']);
                    }
                    if (!empty($raw_data['focus_areas'])) {
                        $insights['focus_areas'] = is_array($raw_data['focus_areas']) ? $raw_data['focus_areas'] : array($raw_data['focus_areas']);
                    } elseif (!empty($raw_data['weaknesses'])) {
                        $insights['focus_areas'] = is_array($raw_data['weaknesses']) ? $raw_data['weaknesses'] : array($raw_data['weaknesses']);
                    }
                    if (!empty($raw_data['recommendation'])) {
                        $insights['recommendation'] = is_array($raw_data['recommendation']) ? implode(' ', $raw_data['recommendation']) : $raw_data['recommendation'];
                    } elseif (!empty($raw_data['recommendations'])) {
                        $insights['recommendation'] = is_array($raw_data['recommendations']) ? implode(' ', $raw_data['recommendations']) : $raw_data['recommendations'];
                    }
                    $insights['source'] = 'ai_endpoint';
                    $insights['ai_url'] = $this->ai_insights_url;
                }
            }
        } else {
            log_message('debug', 'AI Student Insights endpoint connection (URL: ' . $this->ai_insights_url . '): HTTP ' . $http_code . ' ' . $curl_error);
        }

        return $insights;
    }

    private function _calculate_grade($percentage)
    {
        if ($percentage >= 90)
            return 'A+';
        if ($percentage >= 80)
            return 'A';
        if ($percentage >= 70)
            return 'B+';
        if ($percentage >= 60)
            return 'B';
        if ($percentage >= 50)
            return 'C';
        if ($percentage >= 40)
            return 'D';
        return 'F';
    }

    public function validate_capital_name($str)
    {
        $val = trim((string) $str);
        if ($val === '') {
            return true;
        }
        if (!preg_match("/^[A-Z][a-zA-Z\s.']*$/", $val)) {
            $this->form_validation->set_message('validate_capital_name', 'The {field} field must start with a capital letter and contain only letters.');
            return false;
        }
        return true;
    }

    public function validate_gmail_email($str)
    {
        $val = trim((string) $str);
        if ($val === '') {
            return true;
        }
        if (!preg_match('/^[a-zA-Z0-9._%+-]+@gmail\.com$/i', $val)) {
            $this->form_validation->set_message('validate_gmail_email', 'The {field} field must be a valid @gmail.com address.');
            return false;
        }
        return true;
    }

    public function validate_unique_class_roll_no($str)
    {
        $val = trim((string) $str);
        if ($val === '') {
            return true;
        }
        $class_id = $this->input->post('class_id');
        if (!empty($class_id) && $this->student_model->check_class_roll_exists($val, $class_id)) {
            $this->form_validation->set_message('validate_unique_class_roll_no', 'This Roll Number already exists in the selected Class.');
            return false;
        }
        return true;
    }

    public function validate_past_dob($str)
    {
        $val = trim((string) $str);
        if ($val === '') {
            return true;
        }
        $ymd = $this->customlib->dateFormatToYYYYMMDD($val);
        if (empty($ymd) || strtotime($ymd) === false || strtotime($ymd) >= strtotime(date('Y-m-d'))) {
            $this->form_validation->set_message('validate_past_dob', 'The {field} field must be a date before today.');
            return false;
        }
        return true;
    }

    public function getSyllabusByClassSection()
    {
        $class_id = $this->input->get('class_id');
        $section_id = $this->input->get('section_id');
        $syllabus = $this->subjectgroup_model->getSyllabusByClassSection($class_id, $section_id);
        echo json_encode(array('syllabus' => $syllabus));
    }
}
