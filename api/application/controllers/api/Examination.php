<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'controllers/api/Base.php';

class Examination extends Base
{
    public $swagger_meta = [
        'tag' => 'Examination',
        'description' => 'Endpoints for retrieving exam groups, exam schedules, and student exam results.',
        'methods' => [
            'index' => [
                'path' => '/api/examination',
                'summary' => 'Get examinations list with subject schedules',
                'description' => 'Retrieves exam groups and scheduled exams with subjects, dates, timings, max/min marks, and optional student marks.',
                'http_method' => 'get',
                'security' => [['BearerAuth' => []], ['ApiKeyAuth' => []], []],
                'parameters' => [
                    ['name' => 'exam_group_id', 'in' => 'query', 'required' => false, 'description' => 'Filter by Exam Group ID', 'schema' => ['type' => 'integer', 'example' => 1]],
                    ['name' => 'exam_id', 'in' => 'query', 'required' => false, 'description' => 'Filter by Exam ID', 'schema' => ['type' => 'integer', 'example' => 1]],
                    ['name' => 'student_id', 'in' => 'query', 'required' => false, 'description' => 'Filter by Student ID (includes student marks)', 'schema' => ['type' => 'integer', 'example' => 825]],
                    ['name' => 'limit', 'in' => 'query', 'required' => false, 'description' => 'Max exams (default 50, max 200)', 'schema' => ['type' => 'integer', 'example' => 50]],
                    ['name' => 'offset', 'in' => 'query', 'required' => false, 'description' => 'Offset (default 0)', 'schema' => ['type' => 'integer', 'example' => 0]],
                ],
                'responses' => [
                    '200' => ['description' => 'Examinations retrieved successfully'],
                    '401' => ['description' => 'Unauthorized']
                ]
            ]
        ]
    ];

    public function index()
    {
        $this->_check_auth([], false);

        if (!$this->db->table_exists('exam_group_class_batch_exams')) {
            $this->_success('Examinations retrieved successfully', ['total' => 0, 'examinations' => []]);
            return;
        }

        $exam_group_id = $this->input->get('exam_group_id');
        $exam_id       = $this->input->get('exam_id');
        $student_id    = $this->input->get('student_id');
        $limit         = min(200, max(1, (int)($this->input->get('limit') ?: 50)));
        $offset        = max(0, (int)($this->input->get('offset') ?: 0));

        $session_id = null;
        if ($this->db->table_exists('sch_settings')) {
            $sch = $this->db->select('session_id')->limit(1)->get('sch_settings')->row_array();
            if (!empty($sch['session_id'])) {
                $session_id = (int)$sch['session_id'];
            }
        }

        $this->db->select('
            e.id as exam_id,
            e.exam,
            e.date_from,
            e.date_to,
            e.is_publish,
            e.is_active,
            e.description,
            eg.id as exam_group_id,
            eg.name as exam_group_name,
            eg.exam_type,
            s.session as session_name
        ')
        ->from('exam_group_class_batch_exams e')
        ->join('exam_groups eg', 'eg.id = e.exam_group_id', 'left')
        ->join('sessions s', 's.id = e.session_id', 'left');

        if ($session_id) {
            $this->db->where('e.session_id', $session_id);
        }
        if (!empty($exam_group_id)) {
            $this->db->where('e.exam_group_id', (int)$exam_group_id);
        }
        if (!empty($exam_id)) {
            $this->db->where('e.id', (int)$exam_id);
        }
        if (!empty($student_id) && $this->db->table_exists('exam_group_students')) {
            $this->db->join('exam_group_students egs_filter', 'egs_filter.exam_group_id = e.exam_group_id', 'inner')
                     ->where('egs_filter.student_id', (int)$student_id)
                     ->group_by('e.id');
        }

        $this->db->order_by('e.id', 'DESC');
        $exams = $this->db->limit($limit, $offset)->get()->result_array();

        foreach ($exams as &$ex) {
            $ex['exam_id']       = (int)$ex['exam_id'];
            $ex['exam_group_id'] = (int)$ex['exam_group_id'];
            $ex['subjects']      = [];

            if ($this->db->table_exists('exam_group_class_batch_exam_subjects')) {
                $this->db->select('
                    es.id as exam_subject_id,
                    es.subject_id,
                    sub.name as subject_name,
                    sub.code as subject_code,
                    es.date_from,
                    es.time_from,
                    es.duration,
                    es.room_no,
                    es.max_marks,
                    es.min_marks
                ')
                ->from('exam_group_class_batch_exam_subjects es')
                ->join('subjects sub', 'sub.id = es.subject_id', 'left')
                ->where('es.exam_group_class_batch_exams_id', $ex['exam_id'])
                ->order_by('es.date_from', 'ASC')
                ->order_by('es.time_from', 'ASC');
                $subjects = $this->db->get()->result_array();

                if (!empty($student_id) && $this->db->table_exists('exam_group_exam_results') && $this->db->table_exists('exam_group_students')) {
                    $res_rows = $this->db->select('r.exam_group_class_batch_exam_subject_id, r.get_marks, r.attendence, r.note')
                        ->from('exam_group_exam_results r')
                        ->join('exam_group_students egs', 'egs.id = r.exam_group_student_id', 'inner')
                        ->where('egs.student_id', (int)$student_id)
                        ->where('egs.exam_group_id', $ex['exam_group_id'])
                        ->get()->result_array();
                    $res_map = [];
                    foreach ($res_rows as $rr) {
                        $res_map[(int)$rr['exam_group_class_batch_exam_subject_id']] = $rr;
                    }
                    foreach ($subjects as &$sb) {
                        $es_id = (int)$sb['exam_subject_id'];
                        if (isset($res_map[$es_id])) {
                            $sb['get_marks']  = $res_map[$es_id]['get_marks'];
                            $sb['attendance'] = $res_map[$es_id]['attendence'];
                            $sb['note']       = $res_map[$es_id]['note'];
                        } else {
                            $sb['get_marks']  = null;
                            $sb['attendance'] = null;
                            $sb['note']       = null;
                        }
                    }
                    unset($sb);
                }

                $ex['subjects'] = $subjects;
            }
        }
        unset($ex);

        $this->_success('Examinations retrieved successfully', [
            'total'        => count($exams),
            'examinations' => $exams
        ]);
    }
}
