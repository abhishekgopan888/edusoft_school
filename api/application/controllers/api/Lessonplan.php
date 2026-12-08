<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'controllers/api/Base.php';

class Lessonplan extends Base
{
    public $swagger_meta = [
        'tag' => 'Lesson Plan',
        'description' => 'Endpoints for retrieving lesson plans and syllabus topics.',
        'methods' => [
            'index' => [
                'path' => '/api/lesson-plan',
                'summary' => 'Get lesson plans list',
                'description' => 'Retrieves lesson plan entries with class, section, subject, lesson, topic, date, time, and staff details.',
                'http_method' => 'get',
                'security' => [['BearerAuth' => []], ['ApiKeyAuth' => []], []],
                'parameters' => [
                    ['name' => 'class_id', 'in' => 'query', 'required' => false, 'description' => 'Filter by Class ID', 'schema' => ['type' => 'integer', 'example' => 1]],
                    ['name' => 'section_id', 'in' => 'query', 'required' => false, 'description' => 'Filter by Section ID', 'schema' => ['type' => 'integer', 'example' => 1]],
                    ['name' => 'subject_id', 'in' => 'query', 'required' => false, 'description' => 'Filter by Subject ID', 'schema' => ['type' => 'integer', 'example' => 1]],
                    ['name' => 'staff_id', 'in' => 'query', 'required' => false, 'description' => 'Filter by Teacher/Staff ID', 'schema' => ['type' => 'integer', 'example' => 1]],
                    ['name' => 'date', 'in' => 'query', 'required' => false, 'description' => 'Filter by exact date (YYYY-MM-DD)', 'schema' => ['type' => 'string', 'format' => 'date', 'example' => '2026-12-08']],
                    ['name' => 'date_from', 'in' => 'query', 'required' => false, 'description' => 'Filter from date (YYYY-MM-DD)', 'schema' => ['type' => 'string', 'format' => 'date']],
                    ['name' => 'date_to', 'in' => 'query', 'required' => false, 'description' => 'Filter to date (YYYY-MM-DD)', 'schema' => ['type' => 'string', 'format' => 'date']],
                    ['name' => 'limit', 'in' => 'query', 'required' => false, 'description' => 'Max records (default 50, max 200)', 'schema' => ['type' => 'integer', 'example' => 50]],
                    ['name' => 'offset', 'in' => 'query', 'required' => false, 'description' => 'Offset (default 0)', 'schema' => ['type' => 'integer', 'example' => 0]],
                ],
                'responses' => [
                    '200' => ['description' => 'Lesson plans retrieved successfully'],
                    '401' => ['description' => 'Unauthorized']
                ]
            ]
        ]
    ];

    public function index()
    {
        $this->_check_auth([], false);

        if (!$this->db->table_exists('subject_syllabus')) {
            $this->_success('Lesson plans retrieved successfully', ['total' => 0, 'lesson_plans' => []]);
            return;
        }

        $class_id   = $this->input->get('class_id');
        $section_id = $this->input->get('section_id');
        $subject_id = $this->input->get('subject_id');
        $staff_id   = $this->input->get('staff_id');
        $date       = $this->input->get('date');
        $date_from  = $this->input->get('date_from');
        $date_to    = $this->input->get('date_to');
        $limit      = min(200, max(1, (int)($this->input->get('limit') ?: 50)));
        $offset     = max(0, (int)($this->input->get('offset') ?: 0));

        $this->db->select('
            ss.id,
            ss.date,
            ss.time_from,
            ss.time_to,
            ss.presentation,
            ss.attachment,
            ss.lacture_youtube_url,
            ss.lacture_video,
            ss.sub_topic,
            ss.teaching_method,
            ss.general_objectives,
            ss.previous_knowledge,
            ss.comprehensive_questions,
            ss.status,
            ss.created_by,
            t.id as topic_id,
            t.name as topic_name,
            l.id as lesson_id,
            l.name as lesson_name,
            sub.id as subject_id,
            sub.name as subject_name,
            sub.code as subject_code,
            c.id as class_id,
            c.class,
            sec.id as section_id,
            sec.section,
            sg.name as subject_group_name,
            st.name as staff_name,
            st.surname as staff_surname
        ')
        ->from('subject_syllabus ss')
        ->join('topic t', 't.id = ss.topic_id', 'left')
        ->join('lesson l', 'l.id = t.lesson_id', 'left')
        ->join('subject_group_subjects sgs', 'sgs.id = l.subject_group_subject_id', 'left')
        ->join('subjects sub', 'sub.id = sgs.subject_id', 'left')
        ->join('subject_group_class_sections sgcs', 'sgcs.id = l.subject_group_class_sections_id', 'left')
        ->join('subject_groups sg', 'sg.id = sgcs.subject_group_id', 'left')
        ->join('class_sections cs', 'cs.id = sgcs.class_section_id', 'left')
        ->join('classes c', 'c.id = cs.class_id', 'left')
        ->join('sections sec', 'sec.id = cs.section_id', 'left')
        ->join('staff st', 'st.id = ss.created_by', 'left');

        if (!empty($class_id)) {
            $this->db->where('cs.class_id', (int)$class_id);
        }
        if (!empty($section_id)) {
            $this->db->where('cs.section_id', (int)$section_id);
        }
        if (!empty($subject_id)) {
            $this->db->where('sub.id', (int)$subject_id);
        }
        if (!empty($staff_id)) {
            $this->db->where('ss.created_by', (int)$staff_id);
        }
        if (!empty($date)) {
            $this->db->where('ss.date', $date);
        }
        if (!empty($date_from)) {
            $this->db->where('ss.date >=', $date_from);
        }
        if (!empty($date_to)) {
            $this->db->where('ss.date <=', $date_to);
        }

        $this->db->order_by('ss.date', 'DESC')->order_by('ss.id', 'DESC');
        $rows = $this->db->limit($limit, $offset)->get()->result_array();

        $main_base = preg_replace('#/api/?$#', '/', rtrim(base_url(), '/'));
        foreach ($rows as &$r) {
            $r['id'] = (int)$r['id'];
            $r['teacher_name'] = trim(($r['staff_name'] ?? '') . ' ' . ($r['staff_surname'] ?? ''));
            $r['attachment_url'] = !empty($r['attachment']) ? ($main_base . 'uploads/syllabus_attachment/' . $r['attachment']) : null;
        }
        unset($r);

        $this->_success('Lesson plans retrieved successfully', [
            'total'        => count($rows),
            'lesson_plans' => $rows
        ]);
    }
}
