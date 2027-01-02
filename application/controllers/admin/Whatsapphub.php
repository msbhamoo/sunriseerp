<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Whatsapphub extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('whatsapphub_model');
        $this->load->model('scholarshipexam_model');
        $this->load->model('class_model');
    }

    private function requirePrivilege($category, $permission = 'can_view', $isJson = false)
    {
        if (!$this->rbac->hasPrivilege($category, $permission)) {
            if ($isJson) {
                http_response_code(403);
                header('Content-Type: application/json');
                echo json_encode(array('ok' => false, 'error' => 'Permission denied.'));
                exit;
            }
            access_denied();
            exit;
        }
    }

    public function index()
    {
        if (!$this->rbac->hasPrivilege('whatsapp_hub_overview', 'can_view')) {
            $fallbackMap = array(
                'whatsapp_hub_inbox' => 'admin/whatsapphub/inbox',
                'whatsapp_hub_campaigns' => 'admin/whatsapphub/campaigns',
                'whatsapp_hub_templates' => 'admin/whatsapphub/templates',
                'whatsapp_hub_automations' => 'admin/whatsapphub/automations',
                'whatsapp_hub_settings' => 'admin/whatsapphub/settings',
            );
            foreach ($fallbackMap as $cat => $url) {
                if ($this->rbac->hasPrivilege($cat, 'can_view')) {
                    redirect($url);
                    return;
                }
            }
            access_denied();
            return;
        }

        $this->session->set_userdata('top_menu', 'communicate');
        $this->session->set_userdata('sub_menu', 'whatsapp_hub');

        $data['settings'] = $this->whatsapphub_model->getSettings();
        $data['stats'] = $this->whatsapphub_model->getDashboardStats();
        $data['campaigns'] = $this->whatsapphub_model->getCampaigns();
        $data['daily'] = $this->whatsapphub_model->getDailyAnalytics(7);
        $data['webhook_url'] = site_url('whatsappwebhook');

        $this->load->view('layout/header', $data);
        $this->load->view('admin/whatsapphub/index', $data);
        $this->load->view('layout/footer', $data);
    }

    public function settings()
    {
        $this->requirePrivilege('whatsapp_hub_settings', $_SERVER['REQUEST_METHOD'] === 'POST' ? 'can_edit' : 'can_view');
        $this->session->set_userdata('top_menu', 'communicate');
        $this->session->set_userdata('sub_menu', 'whatsapp_hub');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $save = array(
                'waba_id' => trim((string) $this->input->post('waba_id')),
                'phone_number_id' => trim((string) $this->input->post('phone_number_id')),
                'display_phone' => trim((string) $this->input->post('display_phone')),
                'business_name' => trim((string) $this->input->post('business_name')),
                'access_token' => trim((string) $this->input->post('access_token')),
                'app_secret' => trim((string) $this->input->post('app_secret')),
                'verify_token' => trim((string) $this->input->post('verify_token')),
                'api_version' => trim((string) $this->input->post('api_version')) ?: 'v21.0',
                'currency_symbol' => trim((string) $this->input->post('currency_symbol')) ?: '₹',
                'rate_utility' => floatval($this->input->post('rate_utility')),
                'rate_marketing' => floatval($this->input->post('rate_marketing')),
                'rate_authentication' => floatval($this->input->post('rate_authentication')),
                'rate_service' => floatval($this->input->post('rate_service')),
                'is_active' => $this->input->post('is_active') ? 1 : 0,
            );
            $this->whatsapphub_model->saveSettings($save);
            $this->session->set_flashdata('msg', '<div class="alert alert-success">Meta WhatsApp Cloud API settings saved successfully.</div>');
            redirect('admin/whatsapphub/settings');
            return;
        }

        $data['settings'] = $this->whatsapphub_model->getSettings();
        $data['webhook_url'] = site_url('whatsappwebhook');

        $this->load->view('layout/header', $data);
        $this->load->view('admin/whatsapphub/settings', $data);
        $this->load->view('layout/footer', $data);
    }

    public function test_connection()
    {
        $this->requirePrivilege('whatsapp_hub_settings', 'can_view', true);
        $res = $this->whatsapphub_model->testConnection();
        if ($res['ok'] && !empty($res['data'])) {
            $this->whatsapphub_model->saveSettings(array(
                'display_phone' => $res['data']['display_phone_number'] ?? '',
                'business_name' => $res['data']['verified_name'] ?? '',
            ));
        }
        header('Content-Type: application/json');
        echo json_encode($res);
    }

    public function templates()
    {
        $this->requirePrivilege('whatsapp_hub_templates', 'can_view');
        $this->session->set_userdata('top_menu', 'communicate');
        $this->session->set_userdata('sub_menu', 'whatsapp_hub');

        $data['settings'] = $this->whatsapphub_model->getSettings();
        $data['templates'] = $this->whatsapphub_model->getTemplates(false);

        $this->load->view('layout/header', $data);
        $this->load->view('admin/whatsapphub/templates', $data);
        $this->load->view('layout/footer', $data);
    }

    public function sync_templates()
    {
        $this->requirePrivilege('whatsapp_hub_templates', 'can_edit', true);
        $res = $this->whatsapphub_model->syncTemplatesFromMeta();
        header('Content-Type: application/json');
        echo json_encode($res);
    }

    public function create_template()
    {
        $this->requirePrivilege('whatsapp_hub_templates', 'can_add', true);
        $name = $this->input->post('name');
        $category = $this->input->post('category');
        $language = $this->input->post('language');
        $headerText = $this->input->post('header_text');
        $bodyText = $this->input->post('body_text');
        $footerText = $this->input->post('footer_text');
        $bodyExamples = json_decode((string) $this->input->post('body_examples'), true);

        if (trim((string) $name) === '' || trim((string) $bodyText) === '') {
            echo json_encode(array('ok' => false, 'error' => 'Template name and body text are required.'));
            return;
        }

        $res = $this->whatsapphub_model->createMetaTemplate($name, $category, $language, $headerText, $bodyText, $footerText, is_array($bodyExamples) ? $bodyExamples : array());
        header('Content-Type: application/json');
        echo json_encode($res);
    }

    public function delete_template()
    {
        $this->requirePrivilege('whatsapp_hub_templates', 'can_delete', true);
        $name = trim((string) $this->input->post('name'));
        $res = $this->whatsapphub_model->deleteMetaTemplate($name);
        header('Content-Type: application/json');
        echo json_encode($res);
    }

    public function campaigns()
    {
        $this->requirePrivilege('whatsapp_hub_campaigns', 'can_view');
        $this->session->set_userdata('top_menu', 'communicate');
        $this->session->set_userdata('sub_menu', 'whatsapp_hub');

        $data['settings'] = $this->whatsapphub_model->getSettings();
        $data['templates'] = $this->whatsapphub_model->getTemplates(true);
        $data['exams'] = $this->scholarshipexam_model->getExams();
        $data['classList'] = $this->class_model->get();
        $data['campaigns'] = $this->whatsapphub_model->getCampaigns();

        $this->load->view('layout/header', $data);
        $this->load->view('admin/whatsapphub/campaigns', $data);
        $this->load->view('layout/footer', $data);
    }

    public function get_sections_by_class()
    {
        $this->requirePrivilege('whatsapp_hub_campaigns', 'can_view', true);
        $class_id = intval($this->input->get('class_id') ?: $this->input->post('class_id'));
        $sections = array();
        if ($class_id > 0) {
            $this->db->select('sections.id, sections.section');
            $this->db->from('class_sections');
            $this->db->join('sections', 'sections.id = class_sections.section_id', 'inner');
            $this->db->where('class_sections.class_id', $class_id);
            $this->db->order_by('sections.section', 'ASC');
            $sections = $this->db->get()->result_array();
        }
        header('Content-Type: application/json');
        echo json_encode(array('ok' => true, 'sections' => $sections));
    }

    public function search_students()
    {
        if (!$this->rbac->hasPrivilege('whatsapp_hub_campaigns', 'can_view') && !$this->rbac->hasPrivilege('whatsapp_hub_inbox', 'can_view')) {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode(array('ok' => false, 'error' => 'Permission denied.'));
            return;
        }
        $q = trim((string) ($this->input->get('q') ?: $this->input->post('q')));
        $class_id = intval($this->input->get('class_id') ?: $this->input->post('class_id'));
        $section_id = intval($this->input->get('section_id') ?: $this->input->post('section_id'));
        $current_session = intval($this->setting_model->getCurrentSession());

        $this->db->select('students.id, students.firstname, students.lastname, students.admission_no, students.guardian_phone, students.mobileno, classes.class, sections.section');
        $this->db->from('student_session');
        $this->db->join('students', 'students.id = student_session.student_id', 'inner');
        $this->db->join('classes', 'classes.id = student_session.class_id', 'left');
        $this->db->join('sections', 'sections.id = student_session.section_id', 'left');
        $this->db->where('students.is_active', 'yes');
        if ($current_session > 0) {
            $this->db->where('student_session.session_id', $current_session);
        }
        if ($class_id > 0) {
            $this->db->where('student_session.class_id', $class_id);
        }
        if ($section_id > 0) {
            $this->db->where('student_session.section_id', $section_id);
        }
        if ($q !== '') {
            $this->db->group_start();
            $this->db->like('students.firstname', $q);
            $this->db->or_like('students.lastname', $q);
            $this->db->or_like('students.admission_no', $q);
            $this->db->or_like('students.guardian_phone', $q);
            $this->db->or_like('students.mobileno', $q);
            $this->db->group_end();
        }
        $this->db->group_by('students.id');
        $this->db->order_by('students.firstname', 'ASC');
        $this->db->limit(40);
        $rows = $this->db->get()->result_array();

        $students = array();
        foreach ($rows as $r) {
            $rawPhone = !empty($r['guardian_phone']) ? $r['guardian_phone'] : ($r['mobileno'] ?? '');
            $phone = $this->whatsapphub_model->normalizePhone($rawPhone);
            $students[] = array(
                'id' => intval($r['id']),
                'name' => ucwords(strtolower(trim(($r['firstname'] ?? '') . ' ' . ($r['lastname'] ?? '')))),
                'admission_no' => $r['admission_no'] ?? '',
                'class_name' => trim(($r['class'] ?? '') . (!empty($r['section']) ? ' - ' . $r['section'] : '')),
                'phone' => $phone,
            );
        }

        header('Content-Type: application/json');
        echo json_encode(array('ok' => true, 'students' => $students));
    }

    private function computeStudentFeeSummary($studentSessionId)
    {
        $ssid = intval($studentSessionId);
        $total = 0.0;
        $paid = 0.0;
        $dueDate = '';
        if ($ssid <= 0) {
            return array('total' => 0.0, 'paid' => 0.0, 'balance' => 0.0, 'due_date' => '');
        }

        $masterRows = $this->db->select('sfm.id, fgf.id as fgf_id, fgf.amount, fgf.due_date')
            ->from('student_fees_master sfm')
            ->join('fee_groups_feetype fgf', 'fgf.fee_session_group_id = sfm.fee_session_group_id AND fgf.is_active = "yes"', 'inner')
            ->where('sfm.student_session_id', $ssid)
            ->get()
            ->result_array();

        $masterIds = array();
        foreach ($masterRows as $mr) {
            $total += floatval($mr['amount'] ?? 0);
            $masterIds[intval($mr['id'])] = true;
            if (!empty($mr['due_date']) && $mr['due_date'] !== '0000-00-00') {
                if ($dueDate === '' || $mr['due_date'] < $dueDate) {
                    $dueDate = $mr['due_date'];
                }
            }
        }

        if (!empty($masterIds)) {
            $deps = $this->db->select('amount_detail')
                ->from('student_fees_deposite')
                ->where_in('student_fees_master_id', array_keys($masterIds))
                ->get()
                ->result_array();
            foreach ($deps as $d) {
                $detail = json_decode((string) ($d['amount_detail'] ?? ''), true);
                if (is_array($detail)) {
                    foreach ($detail as $entry) {
                        $paid += floatval($entry['amount'] ?? 0) + floatval($entry['amount_discount'] ?? 0);
                    }
                }
            }
        }

        $balance = max(0.0, $total - $paid);
        return array(
            'total' => $total,
            'paid' => $paid,
            'balance' => $balance,
            'due_date' => $dueDate !== '' ? date('d-M-Y', strtotime($dueDate)) : '',
        );
    }

    public function load_audience()
    {
        $this->requirePrivilege('whatsapp_hub_campaigns', 'can_view', true);
        $type = $this->input->post('audience_type') ?: $this->input->get('audience_type');
        $current_session = intval($this->setting_model->getCurrentSession());
        $waSettings = $this->whatsapphub_model->getSettings();
        $sym = !empty($waSettings['currency_symbol']) ? $waSettings['currency_symbol'] : '₹';
        $schoolName = !empty($waSettings['business_name']) ? $waSettings['business_name'] : 'Sunrise International Public School';
        $todayDate = date('d-M-Y');
        $helpline = '9783200821, 8696512821';
        $feeLink = site_url('user/user/getfees');
        $admissionLink = site_url('onlineadmission');
        $contacts = array();

        if ($type === 'scholarship') {
            $exam_id = intval($this->input->post('exam_id') ?: $this->input->get('exam_id'));
            $class_id = $this->input->post('class_id') ?: $this->input->get('class_id');
            if ($exam_id > 0) {
                $rows = $this->scholarshipexam_model->getBulkCandidateAdmitCardData($exam_id, $class_id);
                foreach ($rows as $r) {
                    $phone = $this->whatsapphub_model->normalizePhone(!empty($r['external_mobile']) ? $r['external_mobile'] : ($r['guardian_phone'] ?? ''));
                    if ($phone === '') {
                        continue;
                    }
                    $name = ucwords(strtolower(trim(($r['firstname'] ?? '') . ' ' . ($r['lastname'] ?? ''))));
                    $rollNo = $r['roll_no'] ?? '';
                    $contacts[] = array(
                        'phone' => $phone,
                        'name' => $name,
                        'roll_no' => $rollNo,
                        'class_name' => $r['raw_class_name'] ?? '',
                        'exam_title' => ucwords(strtolower($r['exam_title'] ?? '')),
                        'exam_date' => !empty($r['exam_date']) ? date('d-M-Y h:i A', strtotime($r['exam_date'])) : 'TBA',
                        'exam_center' => ucwords(strtolower($r['exam_center'] ?? '')),
                        'admit_link' => site_url('scholarshipregister/check_status?roll_no=' . urlencode($rollNo)),
                    );
                }
            }
        } elseif ($type === 'students') {
            $class_id = intval($this->input->post('student_class_id') ?: $this->input->get('student_class_id'));
            $section_id = intval($this->input->post('student_section_id') ?: $this->input->get('student_section_id'));
            $rawIds = $this->input->post('student_ids') ?: $this->input->get('student_ids');
            $studentIds = array();
            if (is_array($rawIds)) {
                $studentIds = array_values(array_filter(array_map('intval', $rawIds)));
            } elseif (is_string($rawIds) && trim($rawIds) !== '') {
                $studentIds = array_values(array_filter(array_map('intval', explode(',', $rawIds))));
            }

            $this->db->select('student_session.id as student_session_id, students.id, students.firstname, students.middlename, students.lastname, students.guardian_name, students.guardian_phone, students.mobileno, students.email, students.admission_no, students.roll_no, students.admission_date, students.dob, students.gender, students.current_address, students.father_name, students.father_phone, students.mother_name, students.mother_phone, classes.class, sections.section');
            $this->db->from('student_session');
            $this->db->join('students', 'students.id = student_session.student_id', 'inner');
            $this->db->join('classes', 'classes.id = student_session.class_id', 'left');
            $this->db->join('sections', 'sections.id = student_session.section_id', 'left');
            $this->db->where('students.is_active', 'yes');
            if ($current_session > 0) {
                $this->db->where('student_session.session_id', $current_session);
            }
            if (!empty($studentIds)) {
                $this->db->where_in('students.id', $studentIds);
            } else {
                if ($class_id > 0) {
                    $this->db->where('student_session.class_id', $class_id);
                }
                if ($section_id > 0) {
                    $this->db->where('student_session.section_id', $section_id);
                }
            }
            $this->db->group_by('students.id');
            $rows = $this->db->get()->result_array();
            foreach ($rows as $r) {
                $phone = $this->whatsapphub_model->normalizePhone(!empty($r['guardian_phone']) ? $r['guardian_phone'] : (!empty($r['father_phone']) ? $r['father_phone'] : ($r['mobileno'] ?? '')));
                if ($phone === '') {
                    continue;
                }
                $fee = $this->computeStudentFeeSummary($r['student_session_id'] ?? 0);
                $fullName = preg_replace('/\s+/', ' ', trim(($r['firstname'] ?? '') . ' ' . ($r['middlename'] ?? '') . ' ' . ($r['lastname'] ?? '')));
                $cls = $r['class'] ?? '';
                $sec = $r['section'] ?? '';
                $contacts[] = array(
                    'phone' => $phone,
                    'name' => ucwords(strtolower($fullName)),
                    'admission_no' => $r['admission_no'] ?? '',
                    'roll_no' => !empty($r['roll_no']) ? $r['roll_no'] : ($r['admission_no'] ?? ''),
                    'class_name' => $cls,
                    'section_name' => $sec,
                    'class_section' => trim($cls . ($sec !== '' ? ' - ' . $sec : '')),
                    'admission_date' => (!empty($r['admission_date']) && $r['admission_date'] !== '0000-00-00') ? date('d-M-Y', strtotime($r['admission_date'])) : '',
                    'dob' => (!empty($r['dob']) && $r['dob'] !== '0000-00-00') ? date('d-M-Y', strtotime($r['dob'])) : '',
                    'gender' => $r['gender'] ?? '',
                    'mobile_no' => $r['mobileno'] ?? '',
                    'email' => $r['email'] ?? '',
                    'address' => $r['current_address'] ?? '',
                    'father_name' => ucwords(strtolower((string) ($r['father_name'] ?? ''))),
                    'father_phone' => $r['father_phone'] ?? '',
                    'mother_name' => ucwords(strtolower((string) ($r['mother_name'] ?? ''))),
                    'mother_phone' => $r['mother_phone'] ?? '',
                    'guardian_name' => ucwords(strtolower((string) ($r['guardian_name'] ?? ''))),
                    'guardian_phone' => $r['guardian_phone'] ?? '',
                    'total_fee' => $sym . number_format($fee['total'], 2),
                    'paid_fee' => $sym . number_format($fee['paid'], 2),
                    'balance_fee' => $sym . number_format($fee['balance'], 2),
                    'due_date' => $fee['due_date'],
                    'fee_link' => $feeLink,
                    'exam_title' => '',
                    'exam_date' => '',
                    'exam_center' => '',
                    'admit_link' => '',
                    'admission_link' => $admissionLink,
                    'school_name' => $schoolName,
                    'helpline' => $helpline,
                    'today_date' => $todayDate,
                );
            }
        } elseif ($type === 'fee_due') {
            $class_id = intval($this->input->post('student_class_id') ?: $this->input->get('student_class_id'));
            $section_id = intval($this->input->post('student_section_id') ?: $this->input->get('student_section_id'));
            $rawIds = $this->input->post('student_ids') ?: $this->input->get('student_ids');
            $studentIds = array();
            if (is_array($rawIds)) {
                $studentIds = array_values(array_filter(array_map('intval', $rawIds)));
            } elseif (is_string($rawIds) && trim($rawIds) !== '') {
                $studentIds = array_values(array_filter(array_map('intval', explode(',', $rawIds))));
            }

            $this->db->select('student_session.id as student_session_id, students.firstname, students.middlename, students.lastname, students.guardian_name, students.guardian_phone, students.mobileno, students.email, students.admission_no, students.roll_no, students.admission_date, students.dob, students.gender, students.current_address, students.father_name, students.father_phone, students.mother_name, students.mother_phone, classes.class, sections.section, COUNT(student_fees_master.id) as fee_groups');
            $this->db->from('student_session');
            $this->db->join('students', 'students.id = student_session.student_id', 'inner');
            $this->db->join('classes', 'classes.id = student_session.class_id', 'left');
            $this->db->join('sections', 'sections.id = student_session.section_id', 'left');
            $this->db->join('student_fees_master', 'student_fees_master.student_session_id = student_session.id', 'inner');
            $this->db->where('students.is_active', 'yes');
            if ($current_session > 0) {
                $this->db->where('student_session.session_id', $current_session);
            }
            if (!empty($studentIds)) {
                $this->db->where_in('students.id', $studentIds);
            } else {
                if ($class_id > 0) {
                    $this->db->where('student_session.class_id', $class_id);
                }
                if ($section_id > 0) {
                    $this->db->where('student_session.section_id', $section_id);
                }
            }
            $this->db->group_by('student_session.id');
            $rows = $this->db->get()->result_array();
            foreach ($rows as $r) {
                $phone = $this->whatsapphub_model->normalizePhone(!empty($r['guardian_phone']) ? $r['guardian_phone'] : (!empty($r['father_phone']) ? $r['father_phone'] : ($r['mobileno'] ?? '')));
                if ($phone === '') {
                    continue;
                }
                $fee = $this->computeStudentFeeSummary($r['student_session_id'] ?? 0);
                $fullName = preg_replace('/\s+/', ' ', trim(($r['firstname'] ?? '') . ' ' . ($r['middlename'] ?? '') . ' ' . ($r['lastname'] ?? '')));
                $cls = $r['class'] ?? '';
                $sec = $r['section'] ?? '';
                $contacts[] = array(
                    'phone' => $phone,
                    'name' => ucwords(strtolower($fullName)),
                    'admission_no' => $r['admission_no'] ?? '',
                    'roll_no' => !empty($r['roll_no']) ? $r['roll_no'] : ($r['admission_no'] ?? ''),
                    'class_name' => $cls,
                    'section_name' => $sec,
                    'class_section' => trim($cls . ($sec !== '' ? ' - ' . $sec : '')),
                    'admission_date' => (!empty($r['admission_date']) && $r['admission_date'] !== '0000-00-00') ? date('d-M-Y', strtotime($r['admission_date'])) : '',
                    'dob' => (!empty($r['dob']) && $r['dob'] !== '0000-00-00') ? date('d-M-Y', strtotime($r['dob'])) : '',
                    'gender' => $r['gender'] ?? '',
                    'mobile_no' => $r['mobileno'] ?? '',
                    'email' => $r['email'] ?? '',
                    'address' => $r['current_address'] ?? '',
                    'father_name' => ucwords(strtolower((string) ($r['father_name'] ?? ''))),
                    'father_phone' => $r['father_phone'] ?? '',
                    'mother_name' => ucwords(strtolower((string) ($r['mother_name'] ?? ''))),
                    'mother_phone' => $r['mother_phone'] ?? '',
                    'guardian_name' => ucwords(strtolower((string) ($r['guardian_name'] ?? ''))),
                    'guardian_phone' => $r['guardian_phone'] ?? '',
                    'total_fee' => $sym . number_format($fee['total'], 2),
                    'paid_fee' => $sym . number_format($fee['paid'], 2),
                    'balance_fee' => $sym . number_format($fee['balance'], 2),
                    'due_date' => $fee['due_date'],
                    'fee_link' => $feeLink,
                    'exam_title' => 'School Fee Reminder',
                    'exam_date' => $fee['due_date'] !== '' ? $fee['due_date'] : $todayDate,
                    'exam_center' => '',
                    'admit_link' => $feeLink,
                    'admission_link' => $admissionLink,
                    'school_name' => $schoolName,
                    'helpline' => $helpline,
                    'today_date' => $todayDate,
                );
            }
        } elseif ($type === 'enquiry') {
            if ($this->db->table_exists('enquiry')) {
                $rows = $this->db->order_by('id', 'DESC')->limit(500)->get('enquiry')->result_array();
                foreach ($rows as $r) {
                    $phone = $this->whatsapphub_model->normalizePhone($r['contact'] ?? '');
                    if ($phone === '') {
                        continue;
                    }
                    $contacts[] = array(
                        'phone' => $phone,
                        'name' => ucwords(strtolower(trim((string) ($r['name'] ?? '')))),
                        'roll_no' => '',
                        'class_name' => '',
                        'exam_title' => 'Admission Enquiry',
                        'exam_date' => '',
                        'exam_center' => '',
                        'admit_link' => site_url('onlineadmission'),
                    );
                }
            }
        } elseif ($type === 'staff') {
            $rows = $this->db->where('is_active', 1)->get('staff')->result_array();
            foreach ($rows as $r) {
                $phone = $this->whatsapphub_model->normalizePhone($r['contact_no'] ?? '');
                if ($phone === '') {
                    continue;
                }
                $contacts[] = array(
                    'phone' => $phone,
                    'name' => ucwords(strtolower(trim(($r['name'] ?? '') . ' ' . ($r['surname'] ?? '')))),
                    'roll_no' => $r['employee_id'] ?? '',
                    'class_name' => '',
                    'exam_title' => 'Staff Notice',
                    'exam_date' => date('d-M-Y'),
                    'exam_center' => '',
                    'admit_link' => '',
                );
            }
        }

        header('Content-Type: application/json');
        echo json_encode(array('ok' => true, 'contacts' => $contacts));
    }

    public function start_campaign()
    {
        $this->requirePrivilege('whatsapp_hub_campaigns', 'can_add', true);
        $title = trim((string) $this->input->post('title'));
        $tplId = intval($this->input->post('template_id'));
        $audienceType = trim((string) $this->input->post('audience_type'));
        $totalCount = intval($this->input->post('total_count'));

        $tpl = $this->whatsapphub_model->getTemplateById($tplId);
        if (!$tpl) {
            echo json_encode(array('ok' => false, 'error' => 'Please select an approved template.'));
            return;
        }
        $staffId = $this->customlib->getStaffID();
        $cid = $this->whatsapphub_model->createCampaign($title ?: ($tpl['name'] . ' - ' . date('d M H:i')), $tpl['name'], $tpl['language'], $audienceType, $totalCount, $staffId, $tpl['category'] ?? 'UTILITY');
        header('Content-Type: application/json');
        echo json_encode(array('ok' => true, 'campaign_id' => $cid, 'template' => $tpl));
    }

    public function upload_media()
    {
        if (!$this->rbac->hasPrivilege('whatsapp_hub_campaigns', 'can_add') && !$this->rbac->hasPrivilege('whatsapp_hub_inbox', 'can_add')) {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode(array('ok' => false, 'error' => 'Permission denied.'));
            return;
        }

        header('Content-Type: application/json');
        if (empty($_FILES['file']['name']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(array('ok' => false, 'error' => 'Please choose a valid file to upload.'));
            return;
        }

        $origName = basename((string) $_FILES['file']['name']);
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        $allowedMap = array(
            'jpg' => 'image', 'jpeg' => 'image', 'png' => 'image', 'webp' => 'image',
            'mp4' => 'video', '3gp' => 'video',
            'pdf' => 'document', 'doc' => 'document', 'docx' => 'document', 'xls' => 'document', 'xlsx' => 'document',
        );
        if (!isset($allowedMap[$ext])) {
            echo json_encode(array('ok' => false, 'error' => 'Unsupported file type. Allowed: JPG, PNG, WEBP, MP4, 3GP, PDF, DOC/DOCX, XLS/XLSX.'));
            return;
        }

        $mediaType = $allowedMap[$ext];
        $maxBytes = ($mediaType === 'image') ? (5 * 1024 * 1024) : (16 * 1024 * 1024);
        if (intval($_FILES['file']['size']) > $maxBytes) {
            echo json_encode(array('ok' => false, 'error' => ($mediaType === 'image' ? 'Image must be 5 MB or smaller.' : 'Video/Document must be 16 MB or smaller.')));
            return;
        }

        $relDir = 'uploads/whatsapphub/';
        $absDir = FCPATH . $relDir;
        if (!is_dir($absDir)) {
            @mkdir($absDir, 0755, true);
        }

        $safeBase = preg_replace('/[^a-zA-Z0-9_-]+/', '_', pathinfo($origName, PATHINFO_FILENAME));
        $safeBase = trim($safeBase, '_') ?: 'media';
        $filename = $safeBase . '_' . date('YmdHis') . '_' . mt_rand(100, 999) . '.' . $ext;
        $target = $absDir . $filename;

        if (!move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
            echo json_encode(array('ok' => false, 'error' => 'Failed to save uploaded file. Check uploads/whatsapphub permissions.'));
            return;
        }

        echo json_encode(array(
            'ok' => true,
            'url' => base_url($relDir . $filename),
            'media_type' => $mediaType,
            'filename' => $origName,
        ));
    }

    public function send_campaign_batch()
    {
        $this->requirePrivilege('whatsapp_hub_campaigns', 'can_add', true);
        $campaignId = intval($this->input->post('campaign_id'));
        $tplId = intval($this->input->post('template_id'));
        $items = json_decode((string) $this->input->post('items'), true);
        $markComplete = ($this->input->post('is_last') == '1');
        $headerMediaUrl = trim((string) $this->input->post('header_media_url'));
        $headerFilename = trim((string) $this->input->post('header_filename'));

        $tpl = $this->whatsapphub_model->getTemplateById($tplId);
        if (!$tpl || !is_array($items)) {
            echo json_encode(array('ok' => false, 'error' => 'Invalid batch payload.'));
            return;
        }

        $sent = 0;
        $failed = 0;
        $cost = 0.0;
        $errors = array();

        foreach ($items as $item) {
            $phone = $item['phone'] ?? '';
            $name = $item['name'] ?? '';
            $params = $item['params'] ?? array();
            $preview = $item['preview'] ?? '';

            $res = $this->whatsapphub_model->sendTemplateMessage(
                $phone,
                $name,
                $tpl['name'],
                $tpl['language'],
                $params,
                $preview,
                $campaignId,
                $tpl['category'] ?? 'UTILITY',
                $tpl['header_type'] ?? '',
                $headerMediaUrl,
                $headerFilename
            );
            if ($res['ok']) {
                $sent++;
                $cost += floatval($res['cost'] ?? 0);
            } else {
                $failed++;
                $errors[] = $phone . ': ' . ($res['error'] ?? 'Failed');
            }
        }

        $this->whatsapphub_model->updateCampaignCounters($campaignId, $sent, $failed, $markComplete, $cost);
        header('Content-Type: application/json');
        echo json_encode(array('ok' => true, 'sent' => $sent, 'failed' => $failed, 'cost' => $cost, 'errors' => $errors));
    }

    public function campaign_logs($campaign_id)
    {
        $this->requirePrivilege('whatsapp_hub_campaigns', 'can_view', true);
        $logs = $this->db->where('campaign_id', intval($campaign_id))->order_by('id', 'ASC')->get('whatsapp_hub_messages')->result_array();
        header('Content-Type: application/json');
        echo json_encode(array('ok' => true, 'logs' => $logs));
    }

    public function export_campaign_logs($campaign_id)
    {
        $this->requirePrivilege('whatsapp_hub_campaigns', 'can_view');
        $cid = intval($campaign_id);
        $logs = $this->db->where('campaign_id', $cid)->order_by('id', 'ASC')->get('whatsapp_hub_messages')->result_array();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="campaign_' . $cid . '_report.csv"');
        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
        fputcsv($out, array('Name', 'Phone', 'Template', 'Status', 'Error', 'Sent At', 'Updated At'));
        foreach ($logs as $l) {
            fputcsv($out, array(
                $l['contact_name'] ?? '',
                $l['contact_phone'] ?? '',
                $l['template_name'] ?? '',
                $l['status'] ?? '',
                $l['error_message'] ?? '',
                $l['created_at'] ?? '',
                $l['updated_at'] ?? '',
            ));
        }
        fclose($out);
        exit;
    }

    public function send_test_template()
    {
        $this->requirePrivilege('whatsapp_hub_campaigns', 'can_add', true);
        $tplId = intval($this->input->post('template_id'));
        $phone = trim((string) $this->input->post('phone'));
        $params = json_decode((string) $this->input->post('params'), true);
        $preview = trim((string) $this->input->post('preview'));
        $headerMediaUrl = trim((string) $this->input->post('header_media_url'));
        $headerFilename = trim((string) $this->input->post('header_filename'));

        $tpl = $this->whatsapphub_model->getTemplateById($tplId);
        if (!$tpl || $phone === '') {
            echo json_encode(array('ok' => false, 'error' => 'Template and test phone number are required.'));
            return;
        }
        $res = $this->whatsapphub_model->sendTemplateMessage(
            $phone,
            'Test Recipient',
            $tpl['name'],
            $tpl['language'],
            is_array($params) ? $params : array(),
            $preview,
            null,
            $tpl['category'] ?? 'UTILITY',
            $tpl['header_type'] ?? '',
            $headerMediaUrl,
            $headerFilename
        );
        header('Content-Type: application/json');
        echo json_encode($res);
    }

    private function getCurrentStaffInfo()
    {
        $staffId = intval($this->customlib->getStaffID());
        $name = '';
        $userdata = $this->session->userdata('admin');
        if (is_array($userdata) && !empty($userdata['username'])) {
            $name = trim((string) $userdata['username']);
        }
        if ($staffId > 0 && $this->db->table_exists('staff')) {
            $s = $this->db->select('name, surname')->where('id', $staffId)->get('staff')->row_array();
            if ($s) {
                $full = trim(($s['name'] ?? '') . ' ' . ($s['surname'] ?? ''));
                if ($full !== '') {
                    $name = $full;
                }
            }
        }
        return array('id' => $staffId, 'name' => $name ?: 'Staff');
    }

    public function inbox()
    {
        $this->requirePrivilege('whatsapp_hub_inbox', 'can_view');
        $this->session->set_userdata('top_menu', 'communicate');
        $this->session->set_userdata('sub_menu', 'whatsapp_hub');

        $data['settings'] = $this->whatsapphub_model->getSettings();
        $data['templates'] = $this->whatsapphub_model->getTemplates(true);
        $data['staff_list'] = $this->whatsapphub_model->getAssignableStaff();
        $data['current_staff_id'] = intval($this->customlib->getStaffID());

        $this->load->view('layout/header', $data);
        $this->load->view('admin/whatsapphub/inbox', $data);
        $this->load->view('layout/footer', $data);
    }

    public function fetch_conversations()
    {
        $this->requirePrivilege('whatsapp_hub_inbox', 'can_view', true);
        $search = trim((string) $this->input->get('search'));
        $scope = trim((string) $this->input->get('scope')) ?: 'all';
        $status = trim((string) $this->input->get('status'));
        $department = trim((string) $this->input->get('department'));
        $staffId = intval($this->customlib->getStaffID());
        $list = $this->whatsapphub_model->getConversations($search, $scope, $staffId, $status, $department);
        header('Content-Type: application/json');
        echo json_encode(array('ok' => true, 'conversations' => $list));
    }

    public function fetch_messages()
    {
        $this->requirePrivilege('whatsapp_hub_inbox', 'can_view', true);
        $phone = trim((string) $this->input->get('phone'));
        $msgs = $this->whatsapphub_model->getConversationMessages($phone);
        $meta = $this->whatsapphub_model->getConversationMeta($phone);
        $notes = $this->whatsapphub_model->getInternalNotes($phone);
        header('Content-Type: application/json');
        echo json_encode(array('ok' => true, 'messages' => $msgs, 'meta' => $meta, 'notes' => $notes));
    }

    public function assign_conversation()
    {
        $this->requirePrivilege('whatsapp_hub_inbox', 'can_add', true);
        $phone = trim((string) $this->input->post('phone'));
        if ($phone === '') {
            header('Content-Type: application/json');
            echo json_encode(array('ok' => false, 'error' => 'Phone is required.'));
            return;
        }
        $assignedTo = $this->input->post('assigned_to');
        $department = $this->input->post('department');
        $status = $this->input->post('status');
        $meta = $this->whatsapphub_model->updateConversationMeta(
            $phone,
            $assignedTo !== null ? $assignedTo : null,
            $department !== null ? $department : null,
            $status !== null ? $status : null
        );
        header('Content-Type: application/json');
        echo json_encode(array('ok' => true, 'meta' => $meta));
    }

    public function add_note()
    {
        $this->requirePrivilege('whatsapp_hub_inbox', 'can_add', true);
        $phone = trim((string) $this->input->post('phone'));
        $noteText = trim((string) $this->input->post('note'));
        if ($phone === '' || $noteText === '') {
            header('Content-Type: application/json');
            echo json_encode(array('ok' => false, 'error' => 'Phone and note text are required.'));
            return;
        }
        $staff = $this->getCurrentStaffInfo();
        $ok = $this->whatsapphub_model->addInternalNote($phone, $staff['id'], $staff['name'], $noteText);
        header('Content-Type: application/json');
        echo json_encode(array('ok' => (bool) $ok));
    }

    public function send_reply()
    {
        $this->requirePrivilege('whatsapp_hub_inbox', 'can_add', true);
        $phone = trim((string) $this->input->post('phone'));
        $name = trim((string) $this->input->post('name'));
        $text = trim((string) $this->input->post('message'));
        if ($phone === '' || $text === '') {
            echo json_encode(array('ok' => false, 'error' => 'Phone and message are required.'));
            return;
        }
        $staff = $this->getCurrentStaffInfo();
        $res = $this->whatsapphub_model->sendTextMessage($phone, $name, $text, $staff['id'], $staff['name']);
        header('Content-Type: application/json');
        echo json_encode($res);
    }

    public function send_media_reply()
    {
        $this->requirePrivilege('whatsapp_hub_inbox', 'can_add', true);
        $phone = trim((string) $this->input->post('phone'));
        $name = trim((string) $this->input->post('name'));
        $mediaType = trim((string) $this->input->post('media_type'));
        $mediaUrl = trim((string) $this->input->post('media_url'));
        $caption = trim((string) $this->input->post('caption'));
        $filename = trim((string) $this->input->post('filename'));

        if ($phone === '' || $mediaUrl === '') {
            header('Content-Type: application/json');
            echo json_encode(array('ok' => false, 'error' => 'Phone and media URL/file are required.'));
            return;
        }
        $staff = $this->getCurrentStaffInfo();
        $res = $this->whatsapphub_model->sendMediaMessage($phone, $name, $mediaType, $mediaUrl, $caption, $filename, $staff['id'], $staff['name']);
        header('Content-Type: application/json');
        echo json_encode($res);
    }

    public function send_template_inbox()
    {
        $this->requirePrivilege('whatsapp_hub_inbox', 'can_add', true);
        $phone = trim((string) $this->input->post('phone'));
        $name = trim((string) $this->input->post('name'));
        $tplId = intval($this->input->post('template_id'));
        $params = json_decode((string) $this->input->post('params'), true);
        $preview = trim((string) $this->input->post('preview'));

        $tpl = $this->whatsapphub_model->getTemplateById($tplId);
        if (!$tpl || $phone === '') {
            echo json_encode(array('ok' => false, 'error' => 'Phone number and approved template are required.'));
            return;
        }
        $staff = $this->getCurrentStaffInfo();
        $res = $this->whatsapphub_model->sendTemplateMessage(
            $phone,
            $name,
            $tpl['name'],
            $tpl['language'],
            is_array($params) ? $params : array(),
            $preview,
            null,
            $tpl['category'] ?? 'UTILITY',
            '',
            '',
            '',
            $staff['id'],
            $staff['name']
        );
        header('Content-Type: application/json');
        echo json_encode($res);
    }

    public function automations()
    {
        $this->requirePrivilege('whatsapp_hub_automations', 'can_view');
        $this->session->set_userdata('top_menu', 'communicate');
        $this->session->set_userdata('sub_menu', 'whatsapp_hub');

        $data['settings'] = $this->whatsapphub_model->getSettings();
        $data['rules'] = $this->whatsapphub_model->getAutomations();

        $this->load->view('layout/header', $data);
        $this->load->view('admin/whatsapphub/automations', $data);
        $this->load->view('layout/footer', $data);
    }

    public function save_automation()
    {
        $id = intval($this->input->post('id'));
        $this->requirePrivilege('whatsapp_hub_automations', $id > 0 ? 'can_edit' : 'can_add');
        $keyword = trim((string) $this->input->post('keyword'));
        $matchType = trim((string) $this->input->post('match_type'));
        $replyText = trim((string) $this->input->post('reply_text'));

        if ($keyword === '' || $replyText === '') {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Keyword and Reply Text are required.</div>');
            redirect('admin/whatsapphub/automations');
            return;
        }
        $this->whatsapphub_model->saveAutomation($keyword, $matchType, $replyText, $id);
        $this->session->set_flashdata('msg', '<div class="alert alert-success">Auto-reply rule saved!</div>');
        redirect('admin/whatsapphub/automations');
    }

    public function toggle_automation($id)
    {
        $this->requirePrivilege('whatsapp_hub_automations', 'can_edit');
        $this->whatsapphub_model->toggleAutomation($id);
        redirect('admin/whatsapphub/automations');
    }

    public function delete_automation($id)
    {
        $this->requirePrivilege('whatsapp_hub_automations', 'can_delete');
        $this->whatsapphub_model->deleteAutomation($id);
        $this->session->set_flashdata('msg', '<div class="alert alert-success">Auto-reply rule deleted.</div>');
        redirect('admin/whatsapphub/automations');
    }
}
