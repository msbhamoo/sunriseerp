<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Scholarshipexam extends Admin_Controller
{
    public $sch_setting_detail = array();

    public function __construct()
    {
        parent::__construct();
        $this->config->load('app-config');
        $this->load->library('form_validation');
        $this->load->model('scholarshipexam_model');
        $this->load->model('class_model');
        $this->load->model('section_model');
        $this->load->model('classsection_model');
        $this->load->model('subject_model');
        $this->load->model('setting_model');

        $this->sch_setting_detail = $this->setting_model->getSetting();

        if (!$this->rbac->hasPrivilege('scholarship_exam', 'can_view')) {
            access_denied();
        }
    }

    public function index()
    {
        $this->session->set_userdata('top_menu', 'scholarship_exam');
        $this->session->set_userdata('sub_menu', 'scholarshipexam_index');

        $data['stats'] = $this->scholarshipexam_model->getDashboardStats();
        $data['exams'] = $this->scholarshipexam_model->getExams();
        $data['sch_setting'] = $this->schSetting();

        $this->load->view('layout/header', $data);
        $this->load->view('admin/scholarshipexam/index', $data);
        $this->load->view('layout/footer', $data);
    }

    public function exams()
    {
        $this->session->set_userdata('top_menu', 'scholarship_exam');
        $this->session->set_userdata('sub_menu', 'scholarshipexam_exams');

        $data['exams'] = $this->scholarshipexam_model->getExams();
        $data['classList'] = $this->class_model->get();
        $data['sch_setting'] = $this->schSetting();

        $this->load->view('layout/header', $data);
        $this->load->view('admin/scholarshipexam/exams', $data);
        $this->load->view('layout/footer', $data);
    }

    public function save_exam()
    {
        if (!$this->rbac->hasPrivilege('scholarship_exam', 'can_add') && !$this->rbac->hasPrivilege('scholarship_exam', 'can_edit')) {
            access_denied();
        }

        $this->form_validation->set_rules('title', $this->lang->line('title') ?: 'Exam Title', 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_code', 'Exam Code', 'trim|required|xss_clean');
        $this->form_validation->set_rules('roll_no_prefix', 'Roll No Prefix', 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            $msg = array(
                'title' => form_error('title'),
                'exam_code' => form_error('exam_code'),
                'roll_no_prefix' => form_error('roll_no_prefix')
            );
            $array = array('status' => 'fail', 'error' => $msg, 'message' => '');
        } else {
            $id = $this->input->post('id');
            $clone_from_id = intval($this->input->post('clone_from_id'));
            $keep_same_url = $this->input->post('keep_same_url') ? true : false;
            $clone_questions = $this->input->post('clone_questions') ? true : false;

            $data = array(
                'title' => $this->input->post('title'),
                'exam_code' => $this->input->post('exam_code'),
                'exam_category' => $this->input->post('exam_category') ?: 'Scholarship/Olympiad',
                'exam_mode' => $this->input->post('exam_mode') ?: 'offline',
                'roll_no_prefix' => $this->input->post('roll_no_prefix') ?: 'OLY-',
                'is_paid' => $this->input->post('is_paid') ? 1 : 0,
                'registration_fee' => $this->input->post('registration_fee') ? floatval($this->input->post('registration_fee')) : 0.00,
                'description' => $this->input->post('description'),
                'exam_center' => $this->input->post('exam_center') ?: 'Main School Campus',
                'instructions' => $this->input->post('instructions'),
                'status' => 1
            );

            // The form has no status field: keep an existing exam's active flag instead of resetting it to inactive
            if ($id) {
                $data['id'] = intval($id);
                unset($data['status']);
            } elseif ($clone_from_id > 0) {
                if ($keep_same_url) {
                    // Make the newly cloned exam the sole active exam and free up the exam_code if reused
                    $this->scholarshipexam_model->deactivateAllExams();
                    $this->scholarshipexam_model->releaseExamCodeForClone($data['exam_code']);
                } else {
                    $dup = $this->db->get_where('scholarship_exams', array('exam_code' => $data['exam_code']))->row_array();
                    if ($dup) {
                        echo json_encode(array(
                            'status' => 'fail',
                            'error' => array('exam_code' => 'Exam Code "' . $data['exam_code'] . '" already exists.'),
                            'message' => 'Exam Code "' . $data['exam_code'] . '" already exists. Please enter a new Exam Code or check "Keep existing public URL".'
                        ));
                        return;
                    }
                }
            }

            $phase_names = $this->input->post('phase_name');
            $class_selection = $this->input->post('class_ids');
            $schedules = array();

            $parseDate = function ($val, $format = 'Y-m-d') {
                if (empty($val)) {
                    return null;
                }
                $ts = strtotime($val);
                return $ts !== false ? date($format, $ts) : null;
            };

            if (!empty($phase_names)) {
                foreach ($phase_names as $idx => $phase_name) {
                    $selected_classes = isset($class_selection[$idx]) ? $class_selection[$idx] : array();
                    if (is_array($selected_classes)) {
                        $filtered_classes = array_values(array_filter($selected_classes, function ($v) {
                            return $v !== '' && $v !== null;
                        }));
                        $class_ids_str = implode(',', $filtered_classes);
                        $primary_class_id = !empty($filtered_classes) ? intval($filtered_classes[0]) : 0;
                    } else {
                        $class_ids_str = (string) $selected_classes;
                        $primary_class_id = intval($selected_classes);
                    }

                    if (!empty($class_ids_str) || !empty($phase_name)) {
                        $schedules[] = array(
                            'phase_name' => $phase_name ?: 'Phase 1',
                            'class_id' => $primary_class_id,
                            'class_ids' => $class_ids_str,
                            'section_id' => null,
                            'registration_start_date' => isset($_POST['registration_start_date'][$idx]) ? $parseDate($_POST['registration_start_date'][$idx]) : null,
                            'registration_close_date' => isset($_POST['registration_close_date'][$idx]) ? $parseDate($_POST['registration_close_date'][$idx]) : null,
                            'admit_card_release_date' => isset($_POST['admit_card_release_date'][$idx]) ? $parseDate($_POST['admit_card_release_date'][$idx]) : null,
                            'exam_date' => isset($_POST['exam_date'][$idx]) ? $parseDate($_POST['exam_date'][$idx], 'Y-m-d H:i:s') : null,
                            'duration_minutes' => (isset($_POST['duration_minutes'][$idx]) && $_POST['duration_minutes'][$idx] !== '') ? intval($_POST['duration_minutes'][$idx]) : 60,
                            'total_marks' => (isset($_POST['total_marks'][$idx]) && $_POST['total_marks'][$idx] !== '') ? floatval($_POST['total_marks'][$idx]) : 100.00,
                            'passing_marks' => (isset($_POST['passing_marks'][$idx]) && $_POST['passing_marks'][$idx] !== '') ? floatval($_POST['passing_marks'][$idx]) : 40.00,
                            'result_date' => isset($_POST['result_date'][$idx]) ? $parseDate($_POST['result_date'][$idx]) : null,
                            'award_ceremony_date' => isset($_POST['award_ceremony_date'][$idx]) ? $parseDate($_POST['award_ceremony_date'][$idx]) : null
                        );
                    }
                }
            }

            $res = $this->scholarshipexam_model->addExam($data, $schedules);
            if ($res) {
                if (!$id && $clone_from_id > 0) {
                    if ($clone_questions) {
                        $this->scholarshipexam_model->cloneExamQuestions($clone_from_id, $res);
                    }
                    if ($keep_same_url) {
                        $this->scholarshipexam_model->saveSetting('public_link_target', 'scholarshipregister/apply/' . $data['exam_code']);
                    }
                }
                $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message') ?: 'Exam saved successfully.');
            } else {
                $db_err = !empty($this->scholarshipexam_model->last_db_error) ? $this->scholarshipexam_model->last_db_error : 'Database error';
                $array = array('status' => 'fail', 'error' => array('db' => $db_err), 'message' => 'Failed to save exam: ' . $db_err);
            }
        }
        echo json_encode($array);
    }

    public function delete_exam($id)
    {
        if (!$this->rbac->hasPrivilege('scholarship_exam', 'can_delete')) {
            access_denied();
        }
        $this->scholarshipexam_model->deleteExam($id);
        redirect('admin/scholarshipexam/exams');
    }

    public function get_exam_details($id)
    {
        $exam = $this->scholarshipexam_model->getExams($id);
        echo json_encode($exam);
    }

    public function toggle_exam_status($id)
    {
        if (!$this->rbac->hasPrivilege('scholarship_exam', 'can_edit')) {
            access_denied();
        }
        $this->scholarshipexam_model->toggleExamStatus($id);
        redirect('admin/scholarshipexam/exams');
    }

    public function toggle_registration_status($id)
    {
        if (!$this->rbac->hasPrivilege('scholarship_exam', 'can_edit')) {
            access_denied();
        }
        $this->scholarshipexam_model->toggleRegistrationStatus($id);
        redirect('admin/scholarshipexam/exams');
    }

    public function toggle_admit_card_status($id)
    {
        if (!$this->rbac->hasPrivilege('scholarship_exam', 'can_edit')) {
            access_denied();
        }
        $this->scholarshipexam_model->toggleAdmitCardStatus($id);
        redirect('admin/scholarshipexam/exams');
    }

    public function toggle_result_status($id)
    {
        if (!$this->rbac->hasPrivilege('scholarship_exam', 'can_edit')) {
            access_denied();
        }
        $this->scholarshipexam_model->toggleResultStatus($id);
        redirect('admin/scholarshipexam/exams');
    }

    /* ================= Question Bank & Paper Creation ================= */

    public function questions()
    {
        $this->session->set_userdata('top_menu', 'scholarship_exam');
        $this->session->set_userdata('sub_menu', 'scholarshipexam_questions');

        $data['exams'] = $this->scholarshipexam_model->getExams();
        $exam_id = $this->input->get('exam_id') ?: ($data['exams'] ? $data['exams'][0]['id'] : null);
        $subject_id = $this->input->get('subject_id');
        $class_ids = $this->input->get('class_id');

        $data['selected_exam_id'] = $exam_id;
        $data['selected_subject_id'] = $subject_id;
        $data['selected_class_ids'] = $class_ids;
        $data['subjects'] = $this->subject_model->get();
        $data['classList'] = $this->class_model->get();

        if ($exam_id) {
            $data['selected_exam'] = $this->scholarshipexam_model->getExams($exam_id);
            $data['exam_questions'] = $this->scholarshipexam_model->getQuestionsForExam($exam_id);
            $data['available_questions'] = $this->scholarshipexam_model->getAvailableQuestions($subject_id, $class_ids, $this->input->get('keyword'));
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/scholarshipexam/questions', $data);
        $this->load->view('layout/footer', $data);
    }

    public function add_question()
    {
        if (!$this->rbac->hasPrivilege('scholarship_exam', 'can_add')) {
            access_denied();
        }

        $exam_id = $this->input->post('exam_id');
        $question_id = $this->input->post('question_id');
        $marks = $this->input->post('marks') ? floatval($this->input->post('marks')) : 1.00;
        $neg_marks = $this->input->post('neg_marks') ? floatval($this->input->post('neg_marks')) : 0.00;

        if ($exam_id && $question_id) {
            $this->scholarshipexam_model->addQuestionToExam($exam_id, $question_id, $marks, $neg_marks);
            $this->session->set_flashdata('msg', '<div class="alert alert-success">Question added to paper successfully.</div>');
        }
        redirect('admin/scholarshipexam/questions?exam_id=' . $exam_id);
    }

    public function remove_question()
    {
        if (!$this->rbac->hasPrivilege('scholarship_exam', 'can_delete')) {
            access_denied();
        }

        $exam_id = $this->input->get('exam_id');
        $question_id = $this->input->get('question_id');

        if ($exam_id && $question_id) {
            $this->scholarshipexam_model->removeQuestionFromExam($exam_id, $question_id);
            $this->session->set_flashdata('msg', '<div class="alert alert-success">Question removed from paper.</div>');
        }
        redirect('admin/scholarshipexam/questions?exam_id=' . $exam_id);
    }

    public function print_paper($exam_id)
    {
        $data['exam'] = $this->scholarshipexam_model->getExams($exam_id);
        $data['questions'] = $this->scholarshipexam_model->getQuestionsForExam($exam_id);
        $data['sch_setting'] = $this->schSetting();
        $this->load->view('admin/scholarshipexam/paper_print', $data);
    }

    public function brochure($exam_id)
    {
        $data['exam'] = $this->scholarshipexam_model->getExams($exam_id);
        $data['sch_setting'] = $this->schSetting();
        $this->load->view('admin/scholarshipexam/brochure', $data);
    }

    public function candidates()
    {
        $this->session->set_userdata('top_menu', 'scholarship_exam');
        $this->session->set_userdata('sub_menu', 'scholarshipexam_candidates');

        $data['exams'] = $this->scholarshipexam_model->getExams();
        $data['classList'] = $this->class_model->get();

        $exam_id = $this->input->get('exam_id') ?: ($data['exams'] ? $data['exams'][0]['id'] : null);
        $class_id = $this->input->get('class_id');
        $section_id = $this->input->get('section_id');

        $data['selected_exam_id'] = $exam_id;
        $data['selected_class_id'] = $class_id;
        $data['selected_section_id'] = $section_id;

        $candidate_type = $this->input->get('candidate_type');
        $search = trim((string) $this->input->get('search'));
        $data['selected_candidate_type'] = $candidate_type;
        $data['selected_search'] = $search;

        if ($exam_id) {
            $data['schedules'] = $this->scholarshipexam_model->getSchedulesByExam($exam_id);
            $data['registered_candidates'] = $this->scholarshipexam_model->getCandidatesList($exam_id, $class_id, $section_id, $candidate_type, $search);
            if ($class_id) {
                $data['eligible_students'] = $this->scholarshipexam_model->getEligibleStudentsForExam($exam_id, $class_id, $section_id);
            }
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/scholarshipexam/candidates', $data);
        $this->load->view('layout/footer', $data);
    }

    public function register_candidates()
    {
        if (!$this->rbac->hasPrivilege('scholarship_exam', 'can_add')) {
            access_denied();
        }

        $exam_id = $this->input->post('exam_id');
        $schedule_id = $this->input->post('schedule_id');
        $student_session_ids = $this->input->post('student_session_ids');
        $prefix = $this->input->post('roll_prefix') ?: 'OLY-';

        if ($exam_id && !empty($student_session_ids)) {
            $res = $this->scholarshipexam_model->registerCandidatesBatch($exam_id, $schedule_id, $student_session_ids, $prefix);
            if ($res) {
                $this->session->set_flashdata('msg', '<div class="alert alert-success">Candidates registered successfully with auto-generated Roll Numbers.</div>');
            } else {
                $this->session->set_flashdata('msg', '<div class="alert alert-danger">Failed to register candidates.</div>');
            }
        }
        redirect('admin/scholarshipexam/candidates?exam_id=' . $exam_id);
    }

    public function download_import_sample()
    {
        if (!$this->rbac->hasPrivilege('scholarship_exam', 'can_add')) {
            access_denied();
        }
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="offline_scholarship_import_sample.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, array('S N', 'ROLL NO.', 'STUDENT NAME', 'FATHERS NAME', 'CONTECT NO', 'CLASS', 'VILLAGE', 'SCHOOL NAME'));
        fputcsv($out, array('1', '1800', 'ASHOK', 'OMARAM', '8078631361', 'IX', 'JHANWAR', 'NEW BALAJI SCHOOL'));
        fputcsv($out, array('2', '1801', 'SUNITA BISHNOI', 'SUKHA RAM', '9929123990', 'XI SCI. PCB', 'BARLA', 'GOVT SCHOOL JHANWAR'));
        fclose($out);
        exit;
    }

    public function import_candidates()
    {
        if (!$this->rbac->hasPrivilege('scholarship_exam', 'can_add')) {
            access_denied();
        }

        $exam_id = (int) $this->input->post('exam_id');
        if (!$exam_id) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Please select a target scholarship exam.</div>');
            redirect('admin/scholarshipexam/candidates');
            return;
        }

        if (empty($_FILES['import_file']['name']) || empty($_FILES['import_file']['tmp_name'])) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Please select an Excel (.xlsx) or CSV file to import.</div>');
            redirect('admin/scholarshipexam/candidates?exam_id=' . $exam_id);
            return;
        }

        $ext = strtolower(pathinfo($_FILES['import_file']['name'], PATHINFO_EXTENSION));
        $tmp_path = $_FILES['import_file']['tmp_name'];

        $raw_rows = array();
        if ($ext === 'csv') {
            $raw_rows = $this->parseCsvRows($tmp_path);
        } elseif ($ext === 'xlsx') {
            $raw_rows = $this->parseXlsxRows($tmp_path);
        } else {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Unsupported file format. Please upload a .xlsx or .csv file.</div>');
            redirect('admin/scholarshipexam/candidates?exam_id=' . $exam_id);
            return;
        }

        if (count($raw_rows) < 2) {
            $this->session->set_flashdata('msg', '<div class="alert alert-warning">The uploaded file has no data rows.</div>');
            redirect('admin/scholarshipexam/candidates?exam_id=' . $exam_id);
            return;
        }

        $mapped_rows = $this->mapImportColumns($raw_rows);
        if (empty($mapped_rows)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Could not find required column "STUDENT NAME" in the header row. Please check the sample format.</div>');
            redirect('admin/scholarshipexam/candidates?exam_id=' . $exam_id);
            return;
        }

        $options = array(
            'default_district' => trim((string) $this->input->post('default_district')),
            'prefix_on_conflict' => $this->input->post('prefix_on_conflict') ? true : false,
        );

        $result = $this->scholarshipexam_model->importOfflineCandidates($exam_id, $mapped_rows, $options);
        $msg = '<strong>Offline Import Complete:</strong> ' . (int) $result['imported'] . ' candidate(s) imported';
        if (!empty($result['skipped'])) {
            $msg .= ', ' . (int) $result['skipped'] . ' skipped (duplicate/empty)';
        }
        $msg .= '.';
        if (!empty($result['errors'])) {
            $sample_errs = array_slice($result['errors'], 0, 5);
            $msg .= '<br><small>' . implode('<br>', array_map('htmlspecialchars', $sample_errs)) . '</small>';
        }
        $alert_cls = ($result['imported'] > 0) ? 'alert-success' : 'alert-warning';
        $this->session->set_flashdata('msg', '<div class="alert ' . $alert_cls . '">' . $msg . '</div>');
        redirect('admin/scholarshipexam/candidates?exam_id=' . $exam_id);
    }

    private function parseCsvRows($file_path)
    {
        $rows = array();
        if (($handle = fopen($file_path, 'r')) !== false) {
            $first = true;
            while (($data = fgetcsv($handle, 0, ',')) !== false) {
                if ($first && isset($data[0])) {
                    $data[0] = preg_replace('/^\xEF\xBB\xBF/', '', $data[0]);
                    $first = false;
                }
                $rows[] = $data;
            }
            fclose($handle);
        }
        return $rows;
    }

    private function parseXlsxRows($file_path)
    {
        if (!class_exists('ZipArchive')) {
            return array();
        }
        $zip = new ZipArchive();
        if ($zip->open($file_path) !== true) {
            return array();
        }

        $shared = array();
        $ss_xml = $zip->getFromName('xl/sharedStrings.xml');
        if ($ss_xml !== false) {
            $sx = @simplexml_load_string($ss_xml);
            if ($sx && isset($sx->si)) {
                foreach ($sx->si as $si) {
                    if (isset($si->t)) {
                        $shared[] = (string) $si->t;
                    } elseif (isset($si->r)) {
                        $txt = '';
                        foreach ($si->r as $r) {
                            $txt .= (string) $r->t;
                        }
                        $shared[] = $txt;
                    } else {
                        $shared[] = '';
                    }
                }
            }
        }

        $sheet_xml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        if ($sheet_xml === false) {
            return array();
        }

        $xml = @simplexml_load_string($sheet_xml);
        if (!$xml || !isset($xml->sheetData->row)) {
            return array();
        }

        $colToIdx = function ($letters) {
            $letters = strtoupper($letters);
            $idx = 0;
            for ($i = 0; $i < strlen($letters); $i++) {
                $idx = $idx * 26 + (ord($letters[$i]) - ord('A') + 1);
            }
            return $idx - 1;
        };

        $rows = array();
        foreach ($xml->sheetData->row as $row) {
            $row_arr = array();
            $max_col = -1;
            foreach ($row->c as $c) {
                $ref = (string) $c['r'];
                $col_letters = preg_replace('/\d+/', '', $ref);
                $col_idx = $col_letters !== '' ? $colToIdx($col_letters) : ($max_col + 1);
                if ($col_idx > $max_col) {
                    $max_col = $col_idx;
                }
                $type = (string) $c['t'];
                $val = '';
                if ($type === 's') {
                    $s_idx = (int) $c->v;
                    $val = isset($shared[$s_idx]) ? $shared[$s_idx] : '';
                } elseif ($type === 'inlineStr') {
                    $val = (string) $c->is->t;
                } else {
                    $val = (string) $c->v;
                }
                $row_arr[$col_idx] = $val;
            }
            if ($max_col >= 0) {
                $dense = array();
                for ($i = 0; $i <= $max_col; $i++) {
                    $dense[] = isset($row_arr[$i]) ? $row_arr[$i] : '';
                }
                $rows[] = $dense;
            }
        }
        return $rows;
    }

    private function mapImportColumns(array $raw_rows)
    {
        $header_row = array_shift($raw_rows);
        $col_map = array();
        $aliases = array(
            'rollno' => 'roll_no', 'rollnumber' => 'roll_no',
            'studentname' => 'candidate_name', 'candidatename' => 'candidate_name', 'name' => 'candidate_name',
            'fathersname' => 'father_name', 'fathername' => 'father_name',
            'contectno' => 'mobile', 'contactno' => 'mobile', 'mobileno' => 'mobile', 'mobile' => 'mobile', 'phone' => 'mobile', 'phonenumber' => 'mobile',
            'class' => 'class', 'grade' => 'class',
            'village' => 'village', 'villagetown' => 'village', 'town' => 'village',
            'schoolname' => 'school_name', 'school' => 'school_name',
            'schooltype' => 'school_type',
            'district' => 'city', 'city' => 'city',
            'tehsil' => 'tehsil',
        );

        foreach ($header_row as $idx => $h) {
            $norm = preg_replace('/[^a-z0-9]/', '', strtolower(trim((string) $h)));
            if (isset($aliases[$norm])) {
                $col_map[$aliases[$norm]] = $idx;
            }
        }

        if (!isset($col_map['candidate_name'])) {
            return array();
        }

        $mapped = array();
        foreach ($raw_rows as $r_idx => $row) {
            $entry = array('_row' => $r_idx + 2);
            foreach ($col_map as $field => $c_idx) {
                $entry[$field] = isset($row[$c_idx]) ? trim((string) $row[$c_idx]) : '';
            }
            if ($entry['candidate_name'] !== '') {
                $mapped[] = $entry;
            }
        }
        return $mapped;
    }

    public function admitcard($candidate_id = null)
    {
        if (empty($candidate_id)) {
            redirect('admin/scholarshipexam/candidates');
            return;
        }
        $data['candidate'] = $this->scholarshipexam_model->getCandidateAdmitCardData($candidate_id);
        $data['sch_setting'] = $this->schSetting();
        $data['general_purpose_header'] = $this->setting_model->get_general_purpose_header();
        $this->load->view('admin/scholarshipexam/admitcard', $data);
    }

    public function bulk_admitcards()
    {
        $exam_id = $this->input->get('exam_id') ?: $this->input->post('exam_id');
        $class_id = $this->input->get('class_id') ?: $this->input->post('class_id');
        $candidate_type = $this->input->get('candidate_type') ?: $this->input->post('candidate_type');
        $search = $this->input->get('search') ?: $this->input->post('search');
        $download = $this->input->get('download') ?: $this->input->post('download');

        $raw_ids = $this->input->get('candidate_ids') ?: $this->input->post('candidate_ids');
        $candidate_ids = array();
        if (!empty($raw_ids)) {
            $parts = is_array($raw_ids) ? $raw_ids : explode(',', (string) $raw_ids);
            $candidate_ids = array_values(array_filter(array_map('intval', $parts)));
        }

        if (empty($exam_id) && empty($candidate_ids)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-warning">Please select an exam or at least one candidate.</div>');
            redirect('admin/scholarshipexam/candidates');
            return;
        }

        $candidates = $this->scholarshipexam_model->getBulkCandidateAdmitCardData($exam_id, $class_id, $candidate_type, $search, $candidate_ids);
        if (empty($candidates)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-warning">No candidates found for bulk admit card download.</div>');
            redirect('admin/scholarshipexam/candidates' . ($exam_id ? '?exam_id=' . urlencode($exam_id) : ''));
            return;
        }

        $data['candidates'] = $candidates;
        $data['sch_setting'] = $this->schSetting();
        $data['general_purpose_header'] = $this->setting_model->get_general_purpose_header();
        $data['is_pdf'] = ($download == '1');
        $data['download_url'] = site_url('admin/scholarshipexam/bulk_admitcards') . '?' . http_build_query(array_filter(array(
            'exam_id' => $exam_id,
            'class_id' => $class_id,
            'candidate_type' => $candidate_type,
            'search' => $search,
            'candidate_ids' => !empty($candidate_ids) ? implode(',', $candidate_ids) : '',
            'download' => '1',
        )));

        if ($download == '1') {
            $this->load->library('m_pdf');
            $html = $this->load->view('admin/scholarshipexam/bulk_admitcard', $data, true);
            $mpdf = $this->m_pdf->load([
                'tempDir' => APPPATH . 'tmp',
                'mode' => 'utf-8',
                'default_font' => 'freeserif',
                'margin_left' => 8,
                'margin_right' => 8,
                'margin_top' => 8,
                'margin_bottom' => 8,
                'format' => 'A4',
            ]);
            $mpdf->SetDisplayMode('fullpage');
            $mpdf->WriteHTML($html);
            $mpdf->Output('Scholarship_Admit_Cards.pdf', 'D');
            return;
        }

        $this->load->view('admin/scholarshipexam/bulk_admitcard', $data);
    }

    public function export_whatsapp_csv()
    {
        $exam_id = $this->input->get('exam_id') ?: $this->input->post('exam_id');
        $class_id = $this->input->get('class_id') ?: $this->input->post('class_id');
        $candidate_type = $this->input->get('candidate_type') ?: $this->input->post('candidate_type');
        $search = $this->input->get('search') ?: $this->input->post('search');

        $raw_ids = $this->input->get('candidate_ids') ?: $this->input->post('candidate_ids');
        $candidate_ids = array();
        if (!empty($raw_ids)) {
            $parts = is_array($raw_ids) ? $raw_ids : explode(',', (string) $raw_ids);
            $candidate_ids = array_values(array_filter(array_map('intval', $parts)));
        }

        if (empty($exam_id) && empty($candidate_ids)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-warning">Please select an exam or at least one candidate.</div>');
            redirect('admin/scholarshipexam/candidates');
            return;
        }

        $candidates = $this->scholarshipexam_model->getBulkCandidateAdmitCardData($exam_id, $class_id, $candidate_type, $search, $candidate_ids);
        if (empty($candidates)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-warning">No candidates found to export.</div>');
            redirect('admin/scholarshipexam/candidates' . ($exam_id ? '?exam_id=' . urlencode($exam_id) : ''));
            return;
        }

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="scholarship_whatsapp_admit_cards.csv"');

        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
        fputcsv($out, array('Phone', 'Name', 'Father Name', 'Roll No', 'Class', 'Exam Date & Time', 'Exam Center', 'Admit Card Link', 'Message'));

        foreach ($candidates as $c) {
            $raw_phone = !empty($c['external_mobile']) ? $c['external_mobile'] : (!empty($c['guardian_phone']) ? $c['guardian_phone'] : '');
            $digits = preg_replace('/\D+/', '', (string) $raw_phone);
            if (strlen($digits) === 10) {
                $digits = '91' . $digits;
            }
            $name = ucwords(strtolower(trim(($c['firstname'] ?? '') . ' ' . ($c['lastname'] ?? ''))));
            $father_name = trim((string) ($c['father_name'] ?? ''));
            if (strcasecmp($father_name, 'Guardian') === 0) {
                $father_name = '';
            } else {
                $father_name = ucwords(strtolower($father_name));
            }
            $roll_no = $c['roll_no'] ?? '';
            $exam_title = ucwords(strtolower($c['exam_title'] ?? 'Scholarship Exam'));
            $exam_center = ucwords(strtolower($c['exam_center'] ?? ''));
            $exam_dt = !empty($c['exam_date']) ? date('d-M-Y (l) \a\t h:i A', strtotime($c['exam_date'])) : 'Schedule TBA';
            $cls = trim((string) ($c['raw_class_name'] ?? ''));
            if (strcasecmp($cls, 'N/A') === 0) {
                $cls = '';
            }
            $admit_link = site_url('scholarshipregister/check_status?roll_no=' . urlencode($roll_no));

            $msg = "Dear Parent/Student,\n"
                . "Admit Card for *{$exam_title}* is ready.\n"
                . "Name: {$name}\n"
                . "Roll No: {$roll_no}\n"
                . "Exam Date & Time: {$exam_dt}\n"
                . ($exam_center !== '' ? "Center: {$exam_center}\n" : '')
                . "Download Admit Card: {$admit_link}";

            fputcsv($out, array($digits, $name, $father_name, $roll_no, $cls, $exam_dt, $exam_center, $admit_link, $msg));
        }

        fclose($out);
        exit;
    }

    public function get_candidate_details($candidate_id)
    {
        $candidate = $this->scholarshipexam_model->getCandidateAdmitCardData($candidate_id);
        echo json_encode($candidate);
    }

    public function mark_attendance()
    {
        header('Content-Type: application/json');
        if (!$this->rbac->hasPrivilege('scholarship_exam', 'can_edit')) {
            echo json_encode(array('status' => 'fail', 'message' => 'Access denied.'));
            return;
        }

        $raw_ids = $this->input->post('candidate_ids');
        if (empty($raw_ids)) {
            $single_id = $this->input->post('candidate_id');
            $raw_ids = $single_id ? array($single_id) : array();
        }
        $parts = is_array($raw_ids) ? $raw_ids : explode(',', (string) $raw_ids);
        $candidate_ids = array_values(array_unique(array_filter(array_map('intval', $parts))));

        $attendance_status = trim((string) $this->input->post('attendance_status'));
        if ($attendance_status === '') {
            $attendance_status = 'present';
        }

        if (empty($candidate_ids) || !in_array($attendance_status, array('present', 'absent', 'pending'), true)) {
            echo json_encode(array('status' => 'fail', 'message' => 'Invalid candidate selection or attendance status.'));
            return;
        }

        $ok = $this->scholarshipexam_model->updateCandidatesAttendance($candidate_ids, $attendance_status);
        if ($ok) {
            echo json_encode(array(
                'status' => 'success',
                'attendance_status' => $attendance_status,
                'updated_ids' => $candidate_ids,
                'message' => count($candidate_ids) . ' candidate(s) marked as ' . ucfirst($attendance_status) . '.'
            ));
        } else {
            echo json_encode(array('status' => 'fail', 'message' => 'Failed to update attendance.'));
        }
    }

    public function reset_candidate_pin()
    {
        if (!$this->rbac->hasPrivilege('scholarship_exam', 'can_edit')) {
            access_denied();
        }

        $candidate_id = $this->input->post('candidate_id');
        $new_pin = trim((string) $this->input->post('new_pin'));

        if ($candidate_id && preg_match('/^\d{4}$/', $new_pin)) {
            $this->scholarshipexam_model->updateCandidateProfile($candidate_id, array('password_pin' => $new_pin));
            $this->session->set_flashdata('msg', '<div class="alert alert-success">Password PIN for candidate successfully reset to: <strong>' . htmlspecialchars($new_pin) . '</strong></div>');
        } else {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Invalid PIN. Please enter exactly 4 digits.</div>');
        }

        $redirect_exam_id = $this->input->post('exam_id');
        redirect('admin/scholarshipexam/candidates' . ($redirect_exam_id ? '?exam_id=' . $redirect_exam_id : ''));
    }

    public function update_candidate_profile()
    {
        if (!$this->rbac->hasPrivilege('scholarship_exam', 'can_edit')) {
            access_denied();
        }

        $candidate_id = $this->input->post('candidate_id');
        $candidate = $this->scholarshipexam_model->getCandidateAdmitCardData($candidate_id);

        if (!$candidate) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Candidate not found.</div>');
            redirect('admin/scholarshipexam/candidates');
            return;
        }

        $pin = trim((string) $this->input->post('password_pin'));
        $data = array(
            'external_candidate_name' => trim((string) $this->input->post('candidate_name')),
            'external_father_name'    => trim((string) $this->input->post('father_name')),
            'external_mother_name'    => trim((string) $this->input->post('mother_name')),
            'external_mobile'         => trim((string) $this->input->post('mobile')),
            'external_email'          => trim((string) $this->input->post('email')),
            'external_school_name'    => trim((string) $this->input->post('school_name')),
            'external_class_id'       => (int) $this->input->post('class_id') ?: null,
            'external_gender'         => trim((string) $this->input->post('gender')),
            'external_category'       => trim((string) $this->input->post('category')),
            'external_city'           => trim((string) $this->input->post('city')),
            'external_village'        => trim((string) $this->input->post('village')),
            'external_address'        => trim((string) $this->input->post('address')),
            'payment_status'          => $this->input->post('payment_status') ?: 'free',
        );

        if (preg_match('/^\d{4}$/', $pin)) {
            $data['password_pin'] = $pin;
        }

        $dob = trim((string) $this->input->post('dob'));
        if ($dob && strtotime($dob)) {
            $data['external_dob'] = date('Y-m-d', strtotime($dob));
        }

        $this->scholarshipexam_model->updateCandidateProfile($candidate_id, $data);
        $this->session->set_flashdata('msg', '<div class="alert alert-success">Candidate profile updated successfully.</div>');

        $redirect_exam_id = $this->input->post('exam_id');
        redirect('admin/scholarshipexam/candidates' . ($redirect_exam_id ? '?exam_id=' . $redirect_exam_id : ''));
    }

    public function marks()
    {
        $this->session->set_userdata('top_menu', 'scholarship_exam');
        $this->session->set_userdata('sub_menu', 'scholarshipexam_marks');

        $data['exams'] = $this->scholarshipexam_model->getExams();
        $data['classList'] = $this->class_model->get();

        $exam_id = $this->input->get('exam_id') ?: ($data['exams'] ? $data['exams'][0]['id'] : null);
        $class_id = $this->input->get('class_id');

        $data['selected_exam_id'] = $exam_id;
        $data['selected_class_id'] = $class_id;

        if ($exam_id) {
            $data['candidates'] = $this->scholarshipexam_model->getCandidatesList($exam_id, $class_id);
            $data['selected_exam'] = $this->scholarshipexam_model->getExams($exam_id);
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/scholarshipexam/marks', $data);
        $this->load->view('layout/footer', $data);
    }

    public function save_marks()
    {
        if (!$this->rbac->hasPrivilege('scholarship_exam', 'can_edit')) {
            access_denied();
        }

        $exam_id = $this->input->post('exam_id');
        $marks_data = $this->input->post('marks');

        if ($exam_id && !empty($marks_data)) {
            $res = $this->scholarshipexam_model->saveMarksBatch($exam_id, $marks_data);
            if ($res) {
                $this->session->set_flashdata('msg', '<div class="alert alert-success">Marks saved and Ranks updated successfully!</div>');
            } else {
                $this->session->set_flashdata('msg', '<div class="alert alert-danger">Failed to update marks.</div>');
            }
        }
        redirect('admin/scholarshipexam/marks?exam_id=' . $exam_id);
    }

    public function certificates()
    {
        $this->session->set_userdata('top_menu', 'scholarship_exam');
        $this->session->set_userdata('sub_menu', 'scholarshipexam_certificates');

        $data['exams'] = $this->scholarshipexam_model->getExams();
        $exam_id = $this->input->get('exam_id') ?: ($data['exams'] ? $data['exams'][0]['id'] : null);

        $data['selected_exam_id'] = $exam_id;
        if ($exam_id) {
            $data['candidates'] = $this->scholarshipexam_model->getCandidatesList($exam_id);
            $data['selected_exam'] = $this->scholarshipexam_model->getExams($exam_id);
        }

        $data['sch_setting'] = $this->schSetting();

        $this->load->view('layout/header', $data);
        $this->load->view('admin/scholarshipexam/certificates', $data);
        $this->load->view('layout/footer', $data);
    }

    public function report()
    {
        $this->session->set_userdata('top_menu', 'scholarship_exam');
        $this->session->set_userdata('sub_menu', 'scholarshipexam_report');

        $data['exams'] = $this->scholarshipexam_model->getExams();
        $exam_id = $this->input->get('exam_id') ?: ($data['exams'] ? $data['exams'][0]['id'] : null);
        $class_id = $this->input->get('class_id');

        $data['classList'] = $this->class_model->get();
        $data['selected_exam_id'] = $exam_id;
        $data['selected_class_id'] = $class_id;

        if ($exam_id) {
            $data['candidates'] = $this->scholarshipexam_model->getCandidatesList($exam_id, $class_id);
            $data['selected_exam'] = $this->scholarshipexam_model->getExams($exam_id);
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/scholarshipexam/report', $data);
        $this->load->view('layout/footer', $data);
    }

    /** QR scan analytics: scans, unique visitors, devices and scan -> registration conversion. */
    public function qr_analytics()
    {
        $this->session->set_userdata('top_menu', 'scholarship_exam');
        $this->session->set_userdata('sub_menu', 'scholarshipexam_setting');

        $from = (string) $this->input->get('from');
        $to = (string) $this->input->get('to');
        $data['to'] = preg_match('/^\d{4}-\d{2}-\d{2}$/', $to) ? $to : date('Y-m-d');
        $data['from'] = preg_match('/^\d{4}-\d{2}-\d{2}$/', $from) ? $from : date('Y-m-d', strtotime('-29 days'));
        if ($data['from'] > $data['to']) {
            list($data['from'], $data['to']) = array($data['to'], $data['from']);
        }
        $data['stats'] = $this->scholarshipexam_model->getQrScanStats($data['from'], $data['to']);

        $this->load->view('layout/header', $data);
        $this->load->view('admin/scholarshipexam/qr_analytics', $data);
        $this->load->view('layout/footer', $data);
    }

    public function print_certificate($candidate_id)
    {
        $data['candidate'] = $this->scholarshipexam_model->getCandidateAdmitCardData($candidate_id);
        $data['sch_setting'] = $this->schSetting();
        $this->load->view('admin/scholarshipexam/print_certificate', $data);
    }

    public function setting()
    {
        if (!$this->rbac->hasPrivilege('scholarship_exam', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'scholarship_exam');
        $this->session->set_userdata('sub_menu', 'scholarshipexam_setting');

        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            if (!$this->rbac->hasPrivilege('scholarship_exam', 'can_edit')) {
                access_denied();
            }
            if ($this->input->post('save_public_link')) {
                $target = trim((string) $this->input->post('public_link_target'));
                if ($target !== '' && !preg_match('#^(https?://|/)#i', $target)) {
                    $target = '/' . $target;
                }
                $this->scholarshipexam_model->saveSetting('public_link_target', $target);
                $this->session->set_flashdata('msg', '<div class="alert alert-success">Public link updated. The printed QR code is unchanged and now opens the new link.</div>');
                redirect('admin/scholarshipexam/setting');
            }
            $fields = $this->input->post('fields');
            $this->scholarshipexam_model->saveFieldSettings($fields);
            $this->session->set_flashdata('msg', '<div class="alert alert-success">Registration Form Field Settings updated successfully!</div>');
            redirect('admin/scholarshipexam/setting');
        }

        $data['field_settings'] = $this->scholarshipexam_model->getFieldSettings();
        $data['public_link_target'] = $this->scholarshipexam_model->getPublicLinkTarget();
        $data['permanent_url'] = site_url('ssat');
        $exams = $this->scholarshipexam_model->getExams();
        $data['default_target'] = site_url('scholarshipregister/apply/' . ($exams ? urlencode($exams[0]['exam_code']) : ''));
        $this->load->view('layout/header', $data);
        $this->load->view('admin/scholarshipexam/setting', $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * Downloads the permanent QR (encodes only /ssat, so it stays valid when the target link changes).
     */
    public function qr_download($format = 'png')
    {
        if (!$this->rbac->hasPrivilege('scholarship_exam', 'can_view')) {
            access_denied();
        }

        require_once APPPATH . 'third_party/omnipay/vendor/autoload.php';

        $svg = ($format === 'svg');
        $options = new \chillerlan\QRCode\QROptions([
            'eccLevel' => \chillerlan\QRCode\Common\EccLevel::H,
            'outputType' => $svg ? \chillerlan\QRCode\Output\QROutputInterface::MARKUP_SVG : \chillerlan\QRCode\Output\QROutputInterface::GDIMAGE_PNG,
            'outputBase64' => false,
            'scale' => $svg ? 10 : 20,
            'quietzoneSize' => 4,
        ]);
        $out = (new \chillerlan\QRCode\QRCode($options))->render(site_url('ssat'));

        header('Content-Type: ' . ($svg ? 'image/svg+xml' : 'image/png'));
        header('Content-Disposition: attachment; filename="ssat-registration-qr.' . ($svg ? 'svg' : 'png') . '"');
        echo $out;
        exit;
    }

    /* ================= Sample Papers & Study Materials ================= */

    public function materials()
    {
        $this->session->set_userdata('top_menu', 'scholarship_exam');
        $this->session->set_userdata('sub_menu', 'scholarshipexam_materials');

        $exam_id = $this->input->get('exam_id');
        $class_id = $this->input->get('class_id');
        $material_type = $this->input->get('material_type');

        $data['exams'] = $this->scholarshipexam_model->getExams();
        $data['classList'] = $this->class_model->get();
        $data['selected_exam_id'] = $exam_id ?: (!empty($data['exams']) ? $data['exams'][0]['id'] : null);
        $data['selected_class_id'] = $class_id;
        $data['selected_material_type'] = $material_type;

        $data['materials'] = $this->scholarshipexam_model->getMaterials($data['selected_exam_id'], $class_id, $material_type);

        $this->load->view('layout/header', $data);
        $this->load->view('admin/scholarshipexam/materials', $data);
        $this->load->view('layout/footer', $data);
    }

    public function upload_material()
    {
        if (!$this->rbac->hasPrivilege('scholarship_exam', 'can_add') && !$this->rbac->hasPrivilege('scholarship_exam', 'can_edit')) {
            access_denied();
        }

        // Handle GET requests gracefully by redirecting to materials page
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            redirect('admin/scholarshipexam/materials');
            return;
        }

        $exam_id = $this->input->post('scholarship_exam_id');
        $class_id = $this->input->post('class_id');
        $title = trim((string)$this->input->post('title'));
        $material_type = $this->input->post('material_type') ?: 'sample_paper';
        $description = trim((string)$this->input->post('description'));

        if (empty($exam_id) || empty($class_id) || empty($title)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Please fill in all required fields (Exam, Class, and Title).</div>');
            redirect('admin/scholarshipexam/materials' . (!empty($exam_id) ? '?exam_id=' . $exam_id : ''));
            return;
        }

        if (empty($_FILES['material_file']['name']) || !isset($_FILES['material_file']['error']) || $_FILES['material_file']['error'] !== UPLOAD_ERR_OK) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Please select a valid document or PDF file to upload.</div>');
            redirect('admin/scholarshipexam/materials?exam_id=' . $exam_id . '&class_id=' . $class_id);
            return;
        }

        $orig_name = basename($_FILES['material_file']['name']);
        $ext = strtolower(pathinfo($orig_name, PATHINFO_EXTENSION));
        $allowed_exts = array('pdf', 'doc', 'docx', 'zip', 'jpg', 'jpeg', 'png');

        if (!in_array($ext, $allowed_exts)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Invalid file extension (.' . htmlspecialchars($ext) . '). Allowed formats: PDF, DOC, DOCX, ZIP, JPG, PNG.</div>');
            redirect('admin/scholarshipexam/materials?exam_id=' . $exam_id . '&class_id=' . $class_id);
            return;
        }

        // Max 25MB check
        if ($_FILES['material_file']['size'] > 25 * 1024 * 1024) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">File size exceeds maximum limit of 25MB.</div>');
            redirect('admin/scholarshipexam/materials?exam_id=' . $exam_id . '&class_id=' . $class_id);
            return;
        }

        $upload_dir = FCPATH . 'uploads/scholarship_materials/';
        if (!is_dir($upload_dir)) {
            @mkdir($upload_dir, 0777, true);
        }

        $safe_filename = 'material_' . date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        $dest_path = $upload_dir . $safe_filename;

        if (!move_uploaded_file($_FILES['material_file']['tmp_name'], $dest_path)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Failed to save uploaded file to server directory. Please check file permissions.</div>');
            redirect('admin/scholarshipexam/materials?exam_id=' . $exam_id . '&class_id=' . $class_id);
            return;
        }

        $file_size_formatted = round(filesize($dest_path) / 1048576, 2) . ' MB';
        $staff_id = (isset($this->customlib) && method_exists($this->customlib, 'getStaffID')) ? $this->customlib->getStaffID() : null;

        $save_data = array(
            'scholarship_exam_id' => $exam_id,
            'class_id'            => $class_id,
            'material_type'       => $material_type,
            'title'               => $title,
            'description'         => $description,
            'file_name'           => $orig_name,
            'file_path'           => 'uploads/scholarship_materials/' . $safe_filename,
            'file_size'           => $file_size_formatted,
            'uploaded_by'         => $staff_id,
            'status'              => 1
        );

        $this->scholarshipexam_model->checkAndSetupTables();
        $this->scholarshipexam_model->addMaterial($save_data);

        $this->session->set_flashdata('msg', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> Study Material/Sample Paper uploaded successfully!</div>');
        redirect('admin/scholarshipexam/materials?exam_id=' . $exam_id . '&class_id=' . $class_id);
    }

    public function delete_material($id)
    {
        if (!$this->rbac->hasPrivilege('scholarship_exam', 'can_delete')) {
            access_denied();
        }

        $this->scholarshipexam_model->checkAndSetupTables();
        $material = $this->scholarshipexam_model->getMaterialById($id);
        if ($material) {
            $this->scholarshipexam_model->deleteMaterial($id);
            $this->session->set_flashdata('msg', '<div class="alert alert-success">Material deleted successfully.</div>');
            redirect('admin/scholarshipexam/materials?exam_id=' . $material['scholarship_exam_id']);
        } else {
            redirect('admin/scholarshipexam/materials');
        }
    }

    /** School settings as [0 => row]; the base controller's sch_setting_detail is null under the CI4 shim. */
    private function schSetting()
    {
        $detail = $this->sch_setting_detail;
        if (is_array($detail) && isset($detail[0]) && is_array($detail[0])) {
            return $detail;
        }
        return $this->scholarshipexam_model->getSchoolSetting();
    }
}
