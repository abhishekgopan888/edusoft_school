<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Chapter extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('chapter_model', 'class_model', 'section_model', 'subject_model', 'subjectgroup_model'));
    }

    public function index()
    {
        $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'chapters');
        $data['title'] = $this->lang->line('chapters');

        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('subject_id', $this->lang->line('subject'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('chapter_name', $this->lang->line('chapter_name'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            $data['classlist'] = $this->class_model->get();
            $data['subjectlist'] = $this->subject_model->get();
            $data['chapterList'] = $this->chapter_model->get();
            $this->load->view('layout/header', $data);
            $this->load->view('admin/chapter/chapterList', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $subject_id = $this->input->post('subject_id');
            $chapter_no = $this->input->post('chapter_no');
            $chapter_name = $this->input->post('chapter_name');
            $description = $this->input->post('description');

            $data_insert = array(
                'class_id' => $class_id,
                'section_id' => !empty($section_id) ? $section_id : null,
                'subject_id' => $subject_id,
                'chapter_no' => $chapter_no,
                'chapter_name' => $chapter_name,
                'description' => $description,
                'is_active' => 'yes'
            );

            $this->chapter_model->add($data_insert);
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
            redirect('admin/chapter');
        }
    }

    public function edit($id)
    {
        $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'chapters');
        $data['title'] = $this->lang->line('edit_chapter');
        $data['id'] = $id;

        $chapter = $this->chapter_model->get($id);
        if (!$chapter) {
            redirect('admin/chapter');
        }
        $data['chapter'] = $chapter;

        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('subject_id', $this->lang->line('subject'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('chapter_name', $this->lang->line('chapter_name'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            $data['classlist'] = $this->class_model->get();
            $data['subjectlist'] = $this->subject_model->get();
            $data['chapterList'] = $this->chapter_model->get();
            $this->load->view('layout/header', $data);
            $this->load->view('admin/chapter/chapterEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $subject_id = $this->input->post('subject_id');
            $chapter_no = $this->input->post('chapter_no');
            $chapter_name = $this->input->post('chapter_name');
            $description = $this->input->post('description');

            $data_update = array(
                'id' => $id,
                'class_id' => $class_id,
                'section_id' => !empty($section_id) ? $section_id : null,
                'subject_id' => $subject_id,
                'chapter_no' => $chapter_no,
                'chapter_name' => $chapter_name,
                'description' => $description
            );

            $this->chapter_model->edit($data_update);
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
            redirect('admin/chapter');
        }
    }

    public function delete($id)
    {
        $this->chapter_model->remove($id);
        $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('delete_message') . '</div>');
        redirect('admin/chapter');
    }

    public function getChaptersBySubject()
    {
        $class_id = $this->input->post('class_id');
        $section_id = $this->input->post('section_id');
        $subject_id = $this->input->post('subject_id');

        $chapters = $this->chapter_model->getByClassSectionSubject($class_id, $section_id, $subject_id);
        echo json_encode($chapters);
    }

    public function bulk_upload_pdf()
    {
        $class_id = $this->input->post('bulk_class_id');
        $section_id = $this->input->post('bulk_section_id');
        $subject_id = $this->input->post('bulk_subject_id');

        if (empty($class_id) || empty($subject_id)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger text-left">Please select Class and Subject for PDF bulk upload.</div>');
            redirect('admin/chapter');
        }

        if (!isset($_FILES['syllabus_pdf']) || empty($_FILES['syllabus_pdf']['name'])) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger text-left">Please select a PDF file to upload.</div>');
            redirect('admin/chapter');
        }

        if ($_FILES['syllabus_pdf']['error'] !== UPLOAD_ERR_OK) {
            $upload_err = (int) $_FILES['syllabus_pdf']['error'];
            if ($upload_err === UPLOAD_ERR_INI_SIZE || $upload_err === UPLOAD_ERR_FORM_SIZE) {
                $msg = 'PDF file is too large. Current server upload_max_filesize limit is <strong>' . ini_get('upload_max_filesize') . '</strong> (post_max_size: ' . ini_get('post_max_size') . ').';
            } else {
                $msg = 'PDF upload failed (PHP upload error code: ' . $upload_err . ').';
            }
            $this->session->set_flashdata('msg', '<div class="alert alert-danger text-left">' . $msg . '</div>');
            redirect('admin/chapter');
        }

        $ext = strtolower(pathinfo($_FILES['syllabus_pdf']['name'], PATHINFO_EXTENSION));
        if ($ext !== 'pdf') {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger text-left">Only PDF files are allowed for AI chapter extraction.</div>');
            redirect('admin/chapter');
        }

        $upload_dir = FCPATH . 'uploads/syllabus/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $safe_name = 'chapter_pdf_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $_FILES['syllabus_pdf']['name']);
        $target_path = $upload_dir . $safe_name;

        if (!move_uploaded_file($_FILES['syllabus_pdf']['tmp_name'], $target_path)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger text-left">Failed to save uploaded PDF file to <code>uploads/syllabus/</code>. Check folder permissions.</div>');
            redirect('admin/chapter');
        }

        $subject_row = $this->db->select('name, code')->from('subjects')->where('id', $subject_id)->get()->row();
        $subject_name = $subject_row ? $subject_row->name : '';
        $subject_code = $subject_row ? $subject_row->code : '';

        $ai_result = $this->_process_syllabus_ai($target_path, $subject_name, $subject_code);
        $added_count = 0;

        if (!empty($ai_result['chapters']) && is_array($ai_result['chapters'])) {
            foreach ($ai_result['chapters'] as $idx => $ch) {
                $ch_name = '';
                $ch_no = '';
                $ch_desc = '';

                if (is_array($ch)) {
                    $ch_name = isset($ch['chapter_name']) ? $ch['chapter_name'] : (isset($ch['title']) ? $ch['title'] : (isset($ch['name']) ? $ch['name'] : ''));
                    $ch_no = isset($ch['chapter_no']) ? $ch['chapter_no'] : (isset($ch['number']) ? $ch['number'] : ($idx + 1));

                    if (!empty($ch['topics']) && is_array($ch['topics'])) {
                        $ch_desc = implode(', ', array_filter(array_map(function ($t) {
                            return is_array($t) ? (isset($t['name']) ? $t['name'] : (isset($t['title']) ? $t['title'] : '')) : trim((string) $t);
                        }, $ch['topics'])));
                    } elseif (!empty($ch['description'])) {
                        $ch_desc = is_array($ch['description']) ? implode(', ', $ch['description']) : trim((string) $ch['description']);
                    } elseif (!empty($ch['topics']) && is_string($ch['topics'])) {
                        $ch_desc = trim($ch['topics']);
                    }
                } elseif (is_string($ch)) {
                    $ch_name = trim($ch);
                    $ch_no = $idx + 1;
                }

                if (trim($ch_name) === '') {
                    continue;
                }

                $this->chapter_model->add(array(
                    'class_id' => $class_id,
                    'section_id' => !empty($section_id) ? $section_id : null,
                    'subject_id' => $subject_id,
                    'chapter_no' => (string) $ch_no,
                    'chapter_name' => trim($ch_name),
                    'description' => $ch_desc,
                    'is_active' => 'yes',
                ));
                $added_count++;
            }
        }

        if ($added_count > 0) {
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">AI extracted and added <strong>' . $added_count . '</strong> chapter(s) successfully from the uploaded PDF!</div>');
        } else {
            $err_detail = !empty($ai_result['error']) ? ' (' . $ai_result['error'] . ')' : '';
            $this->session->set_flashdata('msg', '<div class="alert alert-warning text-left">PDF uploaded, but no chapters could be extracted by the AI service' . $err_detail . '. Please ensure the AI service at http://13.235.134.150:8002 is online.</div>');
        }

        redirect('admin/chapter');
    }

    private function _process_syllabus_ai($file_path, $subject_name, $subject_code)
    {
        $ai_url = 'http://13.235.134.150:8002/api/extract-syllabus';
        $result = array(
            'syllabus_content' => '',
            'chapters' => array(),
            'error' => ''
        );

        if (!file_exists($file_path) || !function_exists('curl_init')) {
            $result['error'] = 'cURL unavailable or file missing';
            return $result;
        }

        $ch = curl_init();
        $cfile = function_exists('curl_file_create')
            ? curl_file_create($file_path, 'application/pdf', basename($file_path))
            : '@' . realpath($file_path);

        curl_setopt($ch, CURLOPT_URL, $ai_url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, array(
            'file' => $cfile,
            'subject_name' => $subject_name,
            'subject_code' => $subject_code
        ));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 120);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_error = curl_error($ch);
        curl_close($ch);

        if (!empty($response)) {
            $decoded = json_decode($response, true);
            if (is_array($decoded)) {
                $chapters = array();
                if (isset($decoded['chapters']) && is_array($decoded['chapters'])) {
                    $chapters = $decoded['chapters'];
                } elseif (isset($decoded['data']['chapters']) && is_array($decoded['data']['chapters'])) {
                    $chapters = $decoded['data']['chapters'];
                } elseif (isset($decoded['units']) && is_array($decoded['units'])) {
                    $chapters = $decoded['units'];
                } elseif (isset($decoded['extracted_chapters']) && is_array($decoded['extracted_chapters'])) {
                    $chapters = $decoded['extracted_chapters'];
                }

                if (!empty($chapters)) {
                    $result['syllabus_content'] = isset($decoded['syllabus_content']) ? $decoded['syllabus_content'] : '';
                    $result['chapters'] = $chapters;
                    return $result;
                }
            }
        }

        $snippet = !empty($response) ? htmlspecialchars(substr($response, 0, 250)) : '';
        $result['error'] = 'HTTP ' . $http_code . ($curl_error ? ' | ' . $curl_error : '') . ($snippet ? ' | Response: ' . $snippet : '');
        return $result;
    }
}
