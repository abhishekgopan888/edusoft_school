<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'controllers/api/Base.php';

class Students extends Base
{
    public $swagger_meta = [
        'tag' => 'Students',
        'description' => 'Endpoints for student management.',
        'methods' => [
            'register' => [
                'path' => '/v1/register-student',
                'summary' => 'Register a new student',
                'description' => 'Registers a new student into the school management system.',
                'http_method' => 'post',
                'security' => [['ApiKeyAuth' => []]],
                'requestBody' => [
                    'required' => true,
                    'content' => [
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'required' => ['name', 'student_class', 'division'],
                                'properties' => [
                                    'name' => ['type' => 'string', 'example' => 'Sophia Carter'],
                                    'admissionno' => ['type' => 'string', 'example' => '8753', 'description' => 'Student admission number (alias: admission_no)'],
                                    'admission_no' => ['type' => 'string', 'example' => '8753', 'description' => 'Student admission number'],
                                    'student_class' => ['type' => 'string', 'example' => '10'],
                                    'division' => ['type' => 'string', 'example' => 'A'],
                                    'address' => ['type' => 'string', 'example' => '123 Innovation Drive, Tech City'],
                                    'dob' => ['type' => 'string', 'format' => 'date', 'example' => '2008-04-12'],
                                    'admission_date' => ['type' => 'string', 'format' => 'date', 'example' => '2026-11-25', 'description' => 'Date of admission'],
                                    'phone_number' => ['type' => 'string', 'example' => '9876543210', 'description' => 'Student phone / mobile number'],
                                    'mobileno' => ['type' => 'string', 'example' => '9876543210', 'description' => 'Alias for student mobile number'],
                                    'guardian_name' => ['type' => 'string', 'example' => 'Michael Carter'],
                                    'guardian_phone' => ['type' => 'string', 'example' => '9876543210'],
                                    'link' => ['type' => 'string', 'format' => 'uri', 'example' => 'https://demo-academy.onedusoft.in/site/login']
                                ]
                            ]
                        ]
                    ]
                ],
                'responses' => [
                    '200' => ['description' => 'Student registered successfully'],
                    '400' => ['description' => 'Required fields missing'],
                    '401' => ['description' => 'Unauthorized - Invalid X-API-Key'],
                    '404' => ['description' => 'Class or Division/Section not found'],
                    '500' => ['description' => 'Internal Server Error']
                ]
            ],
            'update' => [
                'path' => '/v1/update-student',
                'summary' => 'Update an existing student',
                'description' => 'Updates student details in EduSoft when edited from Miki or external systems.',
                'http_method' => 'post',
                'security' => [['ApiKeyAuth' => []]],
                'requestBody' => [
                    'required' => true,
                    'content' => [
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'properties' => [
                                    'edusoft_student_id' => ['type' => 'string', 'example' => '825'],
                                    'student_id' => ['type' => 'integer', 'example' => 825],
                                    'admission_no' => ['type' => 'string', 'example' => '1020'],
                                    'name' => ['type' => 'string', 'example' => 'Sophia Carter'],
                                    'student_class' => ['type' => 'string', 'example' => '10'],
                                    'division' => ['type' => 'string', 'example' => 'A'],
                                    'syllabus' => ['type' => 'string', 'example' => 'NCERT'],
                                    'address' => ['type' => 'string', 'example' => '123 Innovation Drive'],
                                    'dob' => ['type' => 'string', 'format' => 'date', 'example' => '2008-04-12'],
                                    'phone_number' => ['type' => 'string', 'example' => '9876543210'],
                                    'guardian_name' => ['type' => 'string', 'example' => 'Michael Carter'],
                                    'guardian_phone' => ['type' => 'string', 'example' => '9876543210']
                                ]
                            ]
                        ]
                    ]
                ],
                'responses' => [
                    '200' => ['description' => 'Student updated successfully'],
                    '400' => ['description' => 'Student identifier or update fields missing'],
                    '401' => ['description' => 'Unauthorized - Invalid X-API-Key'],
                    '404' => ['description' => 'Student, Class, or Division/Section not found']
                ]
            ],
        ],
    ];

    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('student_model', 'setting_model'));
    }

    protected function _check_auth($allowed_keys = [], $required = true)
    {
        $api_key = $this->input->get_request_header('X-API-Key', true);
        if (empty($api_key)) {
            $api_key = $this->input->get('api_key') ?: $this->input->get('X-API-Key');
        }
        if (!empty($api_key) && in_array($api_key, ['miki-external-secret-key-2024', 'edusoft-external-secret-key-2024', 'system-admin-api-key-2026'])) {
            return true;
        }
        return parent::_check_auth(['miki-external-secret-key-2024'], $required);
    }

    public function register()
    {
        $this->_check_auth();

        $params = json_decode(file_get_contents('php://input'), true);

        // Required fields
        $name = isset($params['name']) ? $params['name'] : '';
        $student_class = isset($params['student_class']) ? $params['student_class'] : '';
        $division = isset($params['division']) ? $params['division'] : '';
        $address = isset($params['address']) ? $params['address'] : '';
        $dob = isset($params['dob']) ? $params['dob'] : '';
        $phone_number = isset($params['student_phone']) ? $params['student_phone'] : (isset($params['phone_number']) ? $params['phone_number'] : (isset($params['mobileno']) ? $params['mobileno'] : (isset($params['mobile_number']) ? $params['mobile_number'] : (isset($params['phone']) ? $params['phone'] : ''))));
        $guardian_name = isset($params['guardian_name']) ? $params['guardian_name'] : '';
        $guardian_phone = isset($params['guardian_phone']) ? $params['guardian_phone'] : '';
        $link = isset($params['link']) ? $params['link'] : '';
        $admissionno = isset($params['admissionno']) ? trim((string)$params['admissionno']) : (isset($params['admission_no']) ? trim((string)$params['admission_no']) : (isset($params['admission_number']) ? trim((string)$params['admission_number']) : ''));
        $admission_date = isset($params['admission_date']) ? $params['admission_date'] : (isset($params['admissiondate']) ? $params['admissiondate'] : date('Y-m-d'));

        if (empty($name) || empty($student_class) || empty($division)) {
            $this->_error('Required fields missing (name, student_class, division)', 400);
            return;
        }

        // Auto-generate admission_no if not provided and auto insert is enabled in school settings
        if ($admissionno === '') {
            $sch_setting = $this->setting_model->getSetting();
            if (!empty($sch_setting->adm_auto_insert)) {
                $last_student = $this->student_model->lastRecord();
                $last_admission_digit = !empty($last_student) ? str_replace($sch_setting->adm_prefix, "", $last_student->admission_no) : 0;
                $admissionno = $sch_setting->adm_prefix . sprintf("%0" . $sch_setting->adm_no_digit . "d", ((int)$last_admission_digit + 1));
            }
        }

        // Find class_id by class name
        $this->db->select('id');
        $this->db->where('class', $student_class);
        $class_query = $this->db->get('classes')->row();
        if (!$class_query) {
            $this->_error('Class not found', 404);
            return;
        }
        $class_id = $class_query->id;

        // Find section_id by division name
        $this->db->select('id');
        $this->db->where('section', $division);
        $section_query = $this->db->get('sections')->row();
        if (!$section_query) {
            $this->_error('Division/Section not found', 404);
            return;
        }
        $section_id = $section_query->id;

        // Split name into firstname and lastname
        $parts = explode(' ', $name);
        $lastname = array_pop($parts);
        $firstname = implode(' ', $parts);
        if (empty($firstname)) {
            $firstname = $lastname;
            $lastname = '';
        }

        $session = $this->setting_model->getCurrentSession();

        $student_data = array(
            'firstname' => $firstname,
            'lastname' => $lastname,
            'dob' => $dob,
            'mobileno' => $phone_number,
            'admission_no' => $admissionno,
            'admission_date' => $admission_date,
            'current_address' => $address,
            'guardian_name' => $guardian_name,
            'guardian_phone' => $guardian_phone,
            'is_active' => 'yes',
            'note' => 'Link: ' . $link 
        );

        // Save student
        $insert_id = $this->student_model->add($student_data);

        if ($insert_id) {
            $session_data = array(
                'student_id' => $insert_id,
                'class_id' => $class_id,
                'section_id' => $section_id,
                'session_id' => $session
            );
            $this->student_model->add_student_session($session_data);

            $this->_success('Student registered successfully', [
                'student_id'   => $insert_id,
                'admission_no' => $admissionno,
                'admissionno'  => $admissionno
            ]);
        } else {
            $this->_error('Failed to register student', 500);
        }
    }

    public function analysis()
    {
        $this->_check_auth();

        $student_id = $this->input->get('student_id');
        if (empty($student_id)) {
            $params = json_decode(file_get_contents('php://input'), true);
            $student_id = isset($params['student_id']) ? $params['student_id'] : $this->input->post('student_id');
        }

        if (empty($student_id)) {
            $this->_error('Student ID is required', 400);
            return;
        }

        $student = $this->student_model->get($student_id);
        if (empty($student)) {
            $this->_error('Student not found', 404);
            return;
        }

        if (is_array($student) && isset($student['admission_no']) && !isset($student['admissionno'])) {
            $student['admissionno'] = $student['admission_no'];
        }

        $this->load->model(array('setting_model'));
        $sch_setting = $this->setting_model->getSetting();

        $this->_success('Student analysis data retrieved successfully', [
            'student_id'   => $student_id,
            'admission_no' => isset($student['admission_no']) ? $student['admission_no'] : '',
            'admissionno'  => isset($student['admission_no']) ? $student['admission_no'] : '',
            'student'      => $student,
            'sch_setting'  => $sch_setting
        ]);
    }

    public function update()
    {
        $this->_check_auth();

        $params = json_decode(file_get_contents('php://input'), true);
        if (!is_array($params) || empty($params)) {
            $params = $this->input->post();
        }
        if (!is_array($params) || empty($params)) {
            $this->_error('Request body is required', 400);
            return;
        }

        // Resolve target student by ID, username (e.g. std825), or admission_no
        $raw_id = $params['edusoft_student_id'] ?? $params['student_id'] ?? $params['id'] ?? null;
        if (empty($raw_id) && !empty($params['username'])) {
            $raw_id = preg_replace('/[^0-9]/', '', (string)$params['username']);
        }
        $lookup_adm = trim((string)(
            $params['admission_no']
            ?? $params['admissionno']
            ?? $params['admission_number']
            ?? $params['adm_no']
            ?? $params['edusoft_student_admission_number']
            ?? $params['edusoft_admission_number']
            ?? ''
        ));

        $existing_student = null;
        if (!empty($raw_id) && is_numeric($raw_id)) {
            $existing_student = $this->db->where('id', (int)$raw_id)->get('students')->row_array();
        }
        if (!$existing_student && $lookup_adm !== '') {
            $existing_student = $this->db->where('admission_no', $lookup_adm)->get('students')->row_array();
        }

        if (!$existing_student) {
            $this->_error('Student not found', 404);
            return;
        }

        $target_id = (int)$existing_student['id'];
        $update_data = ['id' => $target_id];

        if (isset($params['firstname'])) {
            $update_data['firstname'] = trim((string)$params['firstname']);
        }
        if (isset($params['middlename'])) {
            $update_data['middlename'] = trim((string)$params['middlename']);
        }
        if (isset($params['lastname'])) {
            $update_data['lastname'] = trim((string)$params['lastname']);
        }
        if (!isset($params['firstname']) && !empty($params['name'])) {
            $parts = preg_split('/\s+/', trim((string)$params['name']));
            if (count($parts) > 1) {
                $update_data['lastname'] = array_pop($parts);
                $update_data['firstname'] = implode(' ', $parts);
            } else {
                $update_data['firstname'] = $parts[0];
            }
        }

        if ($lookup_adm !== '') {
            $update_data['admission_no'] = $lookup_adm;
        }
        if (!empty($params['dob'])) {
            $update_data['dob'] = trim((string)$params['dob']);
        }
        $phone = $params['student_phone'] ?? $params['phone_number'] ?? $params['mobileno'] ?? $params['mobile_number'] ?? $params['phone'] ?? null;
        if ($phone !== null) {
            $update_data['mobileno'] = trim((string)$phone);
        }
        if (isset($params['email'])) {
            $update_data['email'] = trim((string)$params['email']);
        }
        if (isset($params['gender'])) {
            $update_data['gender'] = trim((string)$params['gender']);
        }
        $address = $params['address'] ?? $params['current_address'] ?? null;
        if ($address !== null) {
            $update_data['current_address'] = trim((string)$address);
        }
        if (isset($params['permanent_address'])) {
            $update_data['permanent_address'] = trim((string)$params['permanent_address']);
        }
        if (isset($params['guardian_name'])) {
            $update_data['guardian_name'] = trim((string)$params['guardian_name']);
        }
        if (isset($params['guardian_phone'])) {
            $update_data['guardian_phone'] = trim((string)$params['guardian_phone']);
        }
        if (isset($params['syllabus']) && $this->db->field_exists('syllabus', 'students')) {
            $update_data['syllabus'] = trim((string)$params['syllabus']);
        }

        if (count($update_data) > 1) {
            $this->student_model->add($update_data);
        }

        // Update active student_session class / section if provided
        $student_class = $params['student_class'] ?? $params['class'] ?? null;
        $division      = $params['division'] ?? $params['section'] ?? null;
        if (!empty($student_class) || !empty($division)) {
            $session_update = [];
            if (!empty($student_class)) {
                $c_row = $this->db->select('id')->where('class', trim((string)$student_class))->get('classes')->row();
                if (!$c_row) {
                    $this->_error('Class not found', 404);
                    return;
                }
                $session_update['class_id'] = (int)$c_row->id;
            }
            if (!empty($division)) {
                $s_row = $this->db->select('id')->where('section', trim((string)$division))->get('sections')->row();
                if (!$s_row) {
                    $this->_error('Division/Section not found', 404);
                    return;
                }
                $session_update['section_id'] = (int)$s_row->id;
            }
            if (!empty($session_update)) {
                $current_session = $this->setting_model->getCurrentSession();
                $this->db->where('student_id', $target_id);
                if (!empty($current_session)) {
                    $this->db->where('session_id', $current_session);
                }
                $this->db->update('student_session', $session_update);
            }
        }

        $updated_student = $this->student_model->get($target_id);
        $this->_success('Student updated successfully', [
            'student_id'   => $target_id,
            'admission_no' => !empty($updated_student['admission_no']) ? $updated_student['admission_no'] : $existing_student['admission_no'],
            'admissionno'  => !empty($updated_student['admission_no']) ? $updated_student['admission_no'] : $existing_student['admission_no'],
        ]);
    }
}
