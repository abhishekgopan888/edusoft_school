<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'controllers/api/Base.php';

class Classtimetable extends Base
{
    public $swagger_meta = [
        'tag' => 'Class Timetable',
        'description' => 'Endpoints for retrieving class and teacher timetables.',
        'methods' => [
            'index' => [
                'path' => '/api/class-timetable',
                'summary' => 'Get class timetable',
                'description' => 'Retrieves class timetable slots with day, time_from, time_to, room_no, class, section, subject, and teacher details.',
                'http_method' => 'get',
                'security' => [['BearerAuth' => []], ['ApiKeyAuth' => []], []],
                'parameters' => [
                    ['name' => 'class_id', 'in' => 'query', 'required' => false, 'description' => 'Filter by Class ID', 'schema' => ['type' => 'integer', 'example' => 1]],
                    ['name' => 'section_id', 'in' => 'query', 'required' => false, 'description' => 'Filter by Section ID', 'schema' => ['type' => 'integer', 'example' => 1]],
                    ['name' => 'day', 'in' => 'query', 'required' => false, 'description' => 'Filter by Day (e.g. Monday, Tuesday)', 'schema' => ['type' => 'string', 'example' => 'Monday']],
                    ['name' => 'staff_id', 'in' => 'query', 'required' => false, 'description' => 'Filter by Teacher/Staff ID', 'schema' => ['type' => 'integer', 'example' => 1]],
                    ['name' => 'subject_id', 'in' => 'query', 'required' => false, 'description' => 'Filter by Subject ID', 'schema' => ['type' => 'integer', 'example' => 1]],
                    ['name' => 'limit', 'in' => 'query', 'required' => false, 'description' => 'Max records (default 100, max 300)', 'schema' => ['type' => 'integer', 'example' => 100]],
                    ['name' => 'offset', 'in' => 'query', 'required' => false, 'description' => 'Offset (default 0)', 'schema' => ['type' => 'integer', 'example' => 0]],
                ],
                'responses' => [
                    '200' => ['description' => 'Class timetable retrieved successfully'],
                    '401' => ['description' => 'Unauthorized']
                ]
            ]
        ]
    ];

    public function index()
    {
        $this->_check_auth([], false);

        if (!$this->db->table_exists('subject_timetable')) {
            $this->_success('Class timetable retrieved successfully', ['total' => 0, 'timetable' => []]);
            return;
        }

        $class_id   = $this->input->get('class_id');
        $section_id = $this->input->get('section_id');
        $day        = $this->input->get('day');
        $staff_id   = $this->input->get('staff_id');
        $subject_id = $this->input->get('subject_id');
        $limit      = min(300, max(1, (int)($this->input->get('limit') ?: 100)));
        $offset     = max(0, (int)($this->input->get('offset') ?: 0));

        $session_id = null;
        if ($this->db->table_exists('sch_settings')) {
            $sch = $this->db->select('session_id')->limit(1)->get('sch_settings')->row_array();
            if (!empty($sch['session_id'])) {
                $session_id = (int)$sch['session_id'];
            }
        }

        $this->db->select('
            st.id,
            st.day,
            st.time_from,
            st.time_to,
            st.room_no,
            st.class_id,
            c.class,
            st.section_id,
            sec.section,
            st.staff_id,
            sf.name as staff_name,
            sf.surname as staff_surname,
            sub.id as subject_id,
            sub.name as subject_name,
            sub.code as subject_code,
            sub.type as subject_type,
            sg.name as subject_group_name
        ')
        ->from('subject_timetable st')
        ->join('classes c', 'c.id = st.class_id', 'left')
        ->join('sections sec', 'sec.id = st.section_id', 'left')
        ->join('staff sf', 'sf.id = st.staff_id', 'left')
        ->join('subject_group_subjects sgs', 'sgs.id = st.subject_group_subject_id', 'left')
        ->join('subjects sub', 'sub.id = sgs.subject_id', 'left')
        ->join('subject_groups sg', 'sg.id = st.subject_group_id', 'left');

        if ($session_id) {
            $this->db->where('st.session_id', $session_id);
        }
        if (!empty($class_id)) {
            $this->db->where('st.class_id', (int)$class_id);
        }
        if (!empty($section_id)) {
            $this->db->where('st.section_id', (int)$section_id);
        }
        if (!empty($day)) {
            $this->db->where('LOWER(st.day)', strtolower(trim($day)));
        }
        if (!empty($staff_id)) {
            $this->db->where('st.staff_id', (int)$staff_id);
        }
        if (!empty($subject_id)) {
            $this->db->where('sub.id', (int)$subject_id);
        }

        $this->db->order_by("FIELD(st.day, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')", '', false)
                 ->order_by('st.time_from', 'ASC');
        $rows = $this->db->limit($limit, $offset)->get()->result_array();

        foreach ($rows as &$r) {
            $r['id'] = (int)$r['id'];
            $r['teacher_name'] = trim(($r['staff_name'] ?? '') . ' ' . ($r['staff_surname'] ?? ''));
        }
        unset($r);

        $this->_success('Class timetable retrieved successfully', [
            'total'     => count($rows),
            'timetable' => $rows
        ]);
    }
}
