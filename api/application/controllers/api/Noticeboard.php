<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'controllers/api/Base.php';

class Noticeboard extends Base
{
    public $swagger_meta = [
        'tag' => 'Noticeboard',
        'description' => 'Endpoints for retrieving school noticeboard announcements.',
        'methods' => [
            'index' => [
                'path' => '/api/noticeboard',
                'summary' => 'Get noticeboard list',
                'description' => 'Retrieves school notices/announcements with title, message, publish_date, date, attachment URL, and visibility flags.',
                'http_method' => 'get',
                'security' => [['BearerAuth' => []], ['ApiKeyAuth' => []], []],
                'parameters' => [
                    ['name' => 'id', 'in' => 'query', 'required' => false, 'description' => 'Filter by Notice ID', 'schema' => ['type' => 'integer', 'example' => 1]],
                    ['name' => 'visible_student', 'in' => 'query', 'required' => false, 'description' => 'Filter student notices (Yes/No)', 'schema' => ['type' => 'string', 'example' => 'Yes']],
                    ['name' => 'visible_parent', 'in' => 'query', 'required' => false, 'description' => 'Filter parent notices (Yes/No)', 'schema' => ['type' => 'string', 'example' => 'Yes']],
                    ['name' => 'visible_staff', 'in' => 'query', 'required' => false, 'description' => 'Filter staff notices (Yes/No)', 'schema' => ['type' => 'string', 'example' => 'Yes']],
                    ['name' => 'search', 'in' => 'query', 'required' => false, 'description' => 'Search by title or message', 'schema' => ['type' => 'string']],
                    ['name' => 'limit', 'in' => 'query', 'required' => false, 'description' => 'Max records (default 50, max 200)', 'schema' => ['type' => 'integer', 'example' => 50]],
                    ['name' => 'offset', 'in' => 'query', 'required' => false, 'description' => 'Offset (default 0)', 'schema' => ['type' => 'integer', 'example' => 0]],
                ],
                'responses' => [
                    '200' => ['description' => 'Notices retrieved successfully'],
                    '401' => ['description' => 'Unauthorized']
                ]
            ]
        ]
    ];

    public function index()
    {
        $this->_check_auth([], false);

        if (!$this->db->table_exists('send_notification')) {
            $this->_success('Notices retrieved successfully', ['total' => 0, 'notices' => []]);
            return;
        }

        $id              = $this->input->get('id');
        $visible_student = $this->input->get('visible_student');
        $visible_parent  = $this->input->get('visible_parent');
        $visible_staff   = $this->input->get('visible_staff');
        $search          = $this->input->get('search') ?? $this->input->get('q');
        $limit           = min(200, max(1, (int)($this->input->get('limit') ?: 50)));
        $offset          = max(0, (int)($this->input->get('offset') ?: 0));

        $this->db->from('send_notification');
        if (!empty($id)) {
            $this->db->where('id', (int)$id);
        }
        if (!empty($visible_student)) {
            $this->db->where('LOWER(visible_student)', strtolower(trim($visible_student)));
        }
        if (!empty($visible_parent)) {
            $this->db->where('LOWER(visible_parent)', strtolower(trim($visible_parent)));
        }
        if (!empty($visible_staff)) {
            $this->db->where('LOWER(visible_staff)', strtolower(trim($visible_staff)));
        }
        if (!empty($search)) {
            $esc = $this->db->escape_like_str(trim($search));
            $this->db->where("(title LIKE '%{$esc}%' OR message LIKE '%{$esc}%')", null, false);
        }

        $this->db->order_by('publish_date', 'DESC')->order_by('id', 'DESC');
        $rows = $this->db->limit($limit, $offset)->get()->result_array();

        $main_base = preg_replace('#/api/?$#', '/', rtrim(base_url(), '/'));
        foreach ($rows as &$r) {
            $r['id'] = (int)$r['id'];
            $r['attachment_url'] = !empty($r['attachment']) ? ($main_base . 'uploads/notice_board_images/' . $r['attachment']) : null;
        }
        unset($r);

        $this->_success('Notices retrieved successfully', [
            'total'   => count($rows),
            'notices' => $rows
        ]);
    }
}
