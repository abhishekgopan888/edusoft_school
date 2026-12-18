<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'controllers/api/Base.php';

class Library extends Base
{
    public $swagger_meta = [
        'tag' => 'Library',
        'description' => 'Endpoints for retrieving library books and issued/returned book records.',
        'methods' => [
            'index' => [
                'path' => '/api/library',
                'summary' => 'Get library books catalog',
                'description' => 'Retrieves library books with title, book_no, isbn_no, subject, author, publish, rack_no, qty, available status, and optional student issued books.',
                'http_method' => 'get',
                'security' => [['BearerAuth' => []], ['ApiKeyAuth' => []], []],
                'parameters' => [
                    ['name' => 'id', 'in' => 'query', 'required' => false, 'description' => 'Filter by Book ID', 'schema' => ['type' => 'integer', 'example' => 1]],
                    ['name' => 'student_id', 'in' => 'query', 'required' => false, 'description' => 'If provided, returns books issued to this student as well', 'schema' => ['type' => 'integer', 'example' => 825]],
                    ['name' => 'search', 'in' => 'query', 'required' => false, 'description' => 'Search by book_title, book_no, isbn_no, or author', 'schema' => ['type' => 'string']],
                    ['name' => 'limit', 'in' => 'query', 'required' => false, 'description' => 'Max records (default 50, max 200)', 'schema' => ['type' => 'integer', 'example' => 50]],
                    ['name' => 'offset', 'in' => 'query', 'required' => false, 'description' => 'Offset (default 0)', 'schema' => ['type' => 'integer', 'example' => 0]],
                ],
                'responses' => [
                    '200' => ['description' => 'Library books retrieved successfully'],
                    '401' => ['description' => 'Unauthorized']
                ]
            ],
            'issued' => [
                'path' => '/api/library/issued',
                'summary' => 'Get issued library books',
                'description' => 'Retrieves issued and returned book records with member and student/staff details.',
                'http_method' => 'get',
                'security' => [['BearerAuth' => []], ['ApiKeyAuth' => []], []],
                'parameters' => [
                    ['name' => 'student_id', 'in' => 'query', 'required' => false, 'description' => 'Filter by Student ID', 'schema' => ['type' => 'integer', 'example' => 825]],
                    ['name' => 'member_id', 'in' => 'query', 'required' => false, 'description' => 'Filter by Library Member ID', 'schema' => ['type' => 'integer', 'example' => 1]],
                    ['name' => 'is_returned', 'in' => 'query', 'required' => false, 'description' => 'Filter by return status (0 = issued, 1 = returned)', 'schema' => ['type' => 'integer', 'example' => 0]],
                    ['name' => 'limit', 'in' => 'query', 'required' => false, 'description' => 'Max records (default 50, max 200)', 'schema' => ['type' => 'integer', 'example' => 50]],
                    ['name' => 'offset', 'in' => 'query', 'required' => false, 'description' => 'Offset (default 0)', 'schema' => ['type' => 'integer', 'example' => 0]],
                ],
                'responses' => [
                    '200' => ['description' => 'Issued books retrieved successfully'],
                    '401' => ['description' => 'Unauthorized']
                ]
            ]
        ]
    ];

    public function index()
    {
        $this->_check_auth([], false);

        $id         = $this->input->get('id');
        $student_id = $this->input->get('student_id');
        $search     = $this->input->get('search') ?? $this->input->get('q');
        $limit      = min(200, max(1, (int)($this->input->get('limit') ?: 50)));
        $offset     = max(0, (int)($this->input->get('offset') ?: 0));

        $books = [];
        if ($this->db->table_exists('books')) {
            $this->db->from('books');
            if (!empty($id)) {
                $this->db->where('id', (int)$id);
            }
            if (!empty($search)) {
                $esc = $this->db->escape_like_str(trim($search));
                $this->db->where("(book_title LIKE '%{$esc}%' OR book_no LIKE '%{$esc}%' OR isbn_no LIKE '%{$esc}%' OR author LIKE '%{$esc}%')", null, false);
            }
            $this->db->order_by('id', 'DESC');
            $books = $this->db->limit($limit, $offset)->get()->result_array();
            foreach ($books as &$b) {
                $b['id'] = (int)$b['id'];
            }
            unset($b);
        }

        $response = [
            'total' => count($books),
            'books' => $books
        ];

        if (!empty($student_id)) {
            $response['issued_books'] = $this->_fetch_issued_books((int)$student_id, null, null, $limit, $offset);
        }

        $this->_success('Library books retrieved successfully', $response);
    }

    public function issued()
    {
        $this->_check_auth([], false);

        $student_id  = $this->input->get('student_id');
        $member_id   = $this->input->get('member_id');
        $is_returned = $this->input->get('is_returned');
        $limit       = min(200, max(1, (int)($this->input->get('limit') ?: 50)));
        $offset      = max(0, (int)($this->input->get('offset') ?: 0));

        $issued = $this->_fetch_issued_books($student_id, $member_id, $is_returned, $limit, $offset);

        $this->_success('Issued books retrieved successfully', [
            'total'        => count($issued),
            'issued_books' => $issued
        ]);
    }

    private function _fetch_issued_books($student_id = null, $member_id = null, $is_returned = null, $limit = 50, $offset = 0)
    {
        if (!$this->db->table_exists('book_issues') || !$this->db->table_exists('books')) {
            return [];
        }

        $this->db->select('
            bi.id as issue_id,
            bi.book_id,
            bi.member_id,
            bi.issue_date,
            bi.duereturn_date,
            bi.return_date,
            bi.is_returned,
            b.book_title,
            b.book_no,
            b.isbn_no,
            b.author,
            lm.library_card_no,
            lm.member_type,
            lm.member_id as person_id
        ')
        ->from('book_issues bi')
        ->join('books b', 'b.id = bi.book_id', 'left')
        ->join('libarary_members lm', 'lm.id = bi.member_id', 'left');

        if (!empty($student_id)) {
            $this->db->where('lm.member_type', 'student')->where('lm.member_id', (int)$student_id);
        }
        if (!empty($member_id)) {
            $this->db->where('bi.member_id', (int)$member_id);
        }
        if ($is_returned !== null && $is_returned !== '') {
            $this->db->where('bi.is_returned', (int)$is_returned);
        }

        $this->db->order_by('bi.id', 'DESC');
        return $this->db->limit($limit, $offset)->get()->result_array();
    }
}
