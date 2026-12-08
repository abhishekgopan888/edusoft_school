<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'controllers/api/Base.php';

class Visitorbook extends Base
{
    public $swagger_meta = [
        'tag' => 'Visitor Book',
        'description' => 'Endpoints for retrieving school visitor log records.',
        'methods' => [
            'index' => [
                'path' => '/api/visitor-book',
                'summary' => 'Get visitor book records',
                'description' => 'Retrieves visitor log entries with purpose, visitor name, contact, in/out times, date, meeting person, and attachment URL.',
                'http_method' => 'get',
                'security' => [['BearerAuth' => []], ['ApiKeyAuth' => []], []],
                'parameters' => [
                    ['name' => 'id', 'in' => 'query', 'required' => false, 'description' => 'Filter by Visitor record ID', 'schema' => ['type' => 'integer', 'example' => 1]],
                    ['name' => 'purpose', 'in' => 'query', 'required' => false, 'description' => 'Filter by visit purpose', 'schema' => ['type' => 'string']],
                    ['name' => 'date', 'in' => 'query', 'required' => false, 'description' => 'Filter by exact visit date (YYYY-MM-DD)', 'schema' => ['type' => 'string', 'format' => 'date']],
                    ['name' => 'date_from', 'in' => 'query', 'required' => false, 'description' => 'Filter from date (YYYY-MM-DD)', 'schema' => ['type' => 'string', 'format' => 'date']],
                    ['name' => 'date_to', 'in' => 'query', 'required' => false, 'description' => 'Filter to date (YYYY-MM-DD)', 'schema' => ['type' => 'string', 'format' => 'date']],
                    ['name' => 'search', 'in' => 'query', 'required' => false, 'description' => 'Search by visitor name, contact, or purpose', 'schema' => ['type' => 'string']],
                    ['name' => 'limit', 'in' => 'query', 'required' => false, 'description' => 'Max records (default 50, max 200)', 'schema' => ['type' => 'integer', 'example' => 50]],
                    ['name' => 'offset', 'in' => 'query', 'required' => false, 'description' => 'Offset (default 0)', 'schema' => ['type' => 'integer', 'example' => 0]],
                ],
                'responses' => [
                    '200' => ['description' => 'Visitor records retrieved successfully'],
                    '401' => ['description' => 'Unauthorized']
                ]
            ]
        ]
    ];

    public function index()
    {
        $this->_check_auth([], false);

        if (!$this->db->table_exists('visitors_book')) {
            $this->_success('Visitor records retrieved successfully', ['total' => 0, 'visitors' => []]);
            return;
        }

        $id        = $this->input->get('id');
        $purpose   = $this->input->get('purpose');
        $date      = $this->input->get('date');
        $date_from = $this->input->get('date_from');
        $date_to   = $this->input->get('date_to');
        $search    = $this->input->get('search') ?? $this->input->get('q');
        $limit     = min(200, max(1, (int)($this->input->get('limit') ?: 50)));
        $offset    = max(0, (int)($this->input->get('offset') ?: 0));

        $this->db->select('
            vb.*,
            st.name as staff_name,
            st.surname as staff_surname,
            stu.firstname as student_firstname,
            stu.lastname as student_lastname,
            stu.admission_no
        ')
        ->from('visitors_book vb')
        ->join('staff st', 'st.id = vb.staff_id', 'left')
        ->join('student_session ss', 'ss.id = vb.student_session_id', 'left')
        ->join('students stu', 'stu.id = ss.student_id', 'left');

        if (!empty($id)) {
            $this->db->where('vb.id', (int)$id);
        }
        if (!empty($purpose)) {
            $this->db->where('LOWER(vb.purpose)', strtolower(trim($purpose)));
        }
        if (!empty($date)) {
            $this->db->where('vb.date', $date);
        }
        if (!empty($date_from)) {
            $this->db->where('vb.date >=', $date_from);
        }
        if (!empty($date_to)) {
            $this->db->where('vb.date <=', $date_to);
        }
        if (!empty($search)) {
            $esc = $this->db->escape_like_str(trim($search));
            $this->db->where("(vb.name LIKE '%{$esc}%' OR vb.contact LIKE '%{$esc}%' OR vb.purpose LIKE '%{$esc}%')", null, false);
        }

        $this->db->order_by('vb.date', 'DESC')->order_by('vb.id', 'DESC');
        $rows = $this->db->limit($limit, $offset)->get()->result_array();

        $main_base = preg_replace('#/api/?$#', '/', rtrim(base_url(), '/'));
        foreach ($rows as &$r) {
            $r['id'] = (int)$r['id'];
            $r['image_url'] = !empty($r['image']) ? ($main_base . 'uploads/front_office/visitors/' . $r['image']) : null;
        }
        unset($r);

        $this->_success('Visitor records retrieved successfully', [
            'total'    => count($rows),
            'visitors' => $rows
        ]);
    }
}
