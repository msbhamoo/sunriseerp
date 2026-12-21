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

    public function index()
    {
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
        $res = $this->whatsapphub_model->syncTemplatesFromMeta();
        header('Content-Type: application/json');
        echo json_encode($res);
    }

    public function create_template()
    {
        $name = $this->input->post('name');
        $category = $this->input->post('category');
        $language = $this->input->post('language');
        $headerText = $this->input->post('header_text');
        $bodyText = $this->input->post('body_text');
        $footerText = $this->input->post('footer_text');

        if (trim((string) $name) === '' || trim((string) $bodyText) === '') {
            echo json_encode(array('ok' => false, 'error' => 'Template name and body text are required.'));
            return;
        }

        $res = $this->whatsapphub_model->createMetaTemplate($name, $category, $language, $headerText, $bodyText, $footerText);
        header('Content-Type: application/json');
        echo json_encode($res);
    }

    public function delete_template()
    {
        $name = trim((string) $this->input->post('name'));
        $res = $this->whatsapphub_model->deleteMetaTemplate($name);
        header('Content-Type: application/json');
        echo json_encode($res);
    }

    public function campaigns()
    {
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

    public function load_audience()
    {
        $type = $this->input->post('audience_type') ?: $this->input->get('audience_type');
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
            $this->db->select('students.firstname, students.lastname, students.guardian_phone, students.mobileno, students.admission_no, classes.class');
            $this->db->from('student_session');
            $this->db->join('students', 'students.id = student_session.student_id', 'inner');
            $this->db->join('classes', 'classes.id = student_session.class_id', 'left');
            $this->db->where('students.is_active', 'yes');
            if ($class_id > 0) {
                $this->db->where('student_session.class_id', $class_id);
            }
            $rows = $this->db->get()->result_array();
            foreach ($rows as $r) {
                $phone = $this->whatsapphub_model->normalizePhone(!empty($r['guardian_phone']) ? $r['guardian_phone'] : ($r['mobileno'] ?? ''));
                if ($phone === '') {
                    continue;
                }
                $contacts[] = array(
                    'phone' => $phone,
                    'name' => ucwords(strtolower(trim(($r['firstname'] ?? '') . ' ' . ($r['lastname'] ?? '')))),
                    'roll_no' => $r['admission_no'] ?? '',
                    'class_name' => $r['class'] ?? '',
                    'exam_title' => '',
                    'exam_date' => '',
                    'exam_center' => '',
                    'admit_link' => '',
                );
            }
        } elseif ($type === 'fee_due') {
            $class_id = intval($this->input->post('student_class_id') ?: $this->input->get('student_class_id'));
            $this->db->select('students.firstname, students.lastname, students.guardian_phone, students.mobileno, students.admission_no, classes.class, COUNT(student_fees_master.id) as fee_groups');
            $this->db->from('student_session');
            $this->db->join('students', 'students.id = student_session.student_id', 'inner');
            $this->db->join('classes', 'classes.id = student_session.class_id', 'left');
            $this->db->join('student_fees_master', 'student_fees_master.student_session_id = student_session.id', 'inner');
            $this->db->where('students.is_active', 'yes');
            if ($class_id > 0) {
                $this->db->where('student_session.class_id', $class_id);
            }
            $this->db->group_by('student_session.id');
            $rows = $this->db->get()->result_array();
            foreach ($rows as $r) {
                $phone = $this->whatsapphub_model->normalizePhone(!empty($r['guardian_phone']) ? $r['guardian_phone'] : ($r['mobileno'] ?? ''));
                if ($phone === '') {
                    continue;
                }
                $contacts[] = array(
                    'phone' => $phone,
                    'name' => ucwords(strtolower(trim(($r['firstname'] ?? '') . ' ' . ($r['lastname'] ?? '')))),
                    'roll_no' => $r['admission_no'] ?? '',
                    'class_name' => $r['class'] ?? '',
                    'exam_title' => 'School Fee Reminder',
                    'exam_date' => date('d-M-Y'),
                    'exam_center' => '',
                    'admit_link' => site_url('user/user/getfees'),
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

    public function send_campaign_batch()
    {
        $campaignId = intval($this->input->post('campaign_id'));
        $tplId = intval($this->input->post('template_id'));
        $items = json_decode((string) $this->input->post('items'), true);
        $markComplete = ($this->input->post('is_last') == '1');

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
                $tpl['category'] ?? 'UTILITY'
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
        $logs = $this->db->where('campaign_id', intval($campaign_id))->order_by('id', 'ASC')->get('whatsapp_hub_messages')->result_array();
        header('Content-Type: application/json');
        echo json_encode(array('ok' => true, 'logs' => $logs));
    }

    public function export_campaign_logs($campaign_id)
    {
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
        $tplId = intval($this->input->post('template_id'));
        $phone = trim((string) $this->input->post('phone'));
        $params = json_decode((string) $this->input->post('params'), true);
        $preview = trim((string) $this->input->post('preview'));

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
            $preview
        );
        header('Content-Type: application/json');
        echo json_encode($res);
    }

    public function inbox()
    {
        $this->session->set_userdata('top_menu', 'communicate');
        $this->session->set_userdata('sub_menu', 'whatsapp_hub');

        $data['settings'] = $this->whatsapphub_model->getSettings();
        $data['templates'] = $this->whatsapphub_model->getTemplates(true);

        $this->load->view('layout/header', $data);
        $this->load->view('admin/whatsapphub/inbox', $data);
        $this->load->view('layout/footer', $data);
    }

    public function fetch_conversations()
    {
        $search = trim((string) $this->input->get('search'));
        $list = $this->whatsapphub_model->getConversations($search);
        header('Content-Type: application/json');
        echo json_encode(array('ok' => true, 'conversations' => $list));
    }

    public function fetch_messages()
    {
        $phone = trim((string) $this->input->get('phone'));
        $msgs = $this->whatsapphub_model->getConversationMessages($phone);
        header('Content-Type: application/json');
        echo json_encode(array('ok' => true, 'messages' => $msgs));
    }

    public function send_reply()
    {
        $phone = trim((string) $this->input->post('phone'));
        $name = trim((string) $this->input->post('name'));
        $text = trim((string) $this->input->post('message'));
        if ($phone === '' || $text === '') {
            echo json_encode(array('ok' => false, 'error' => 'Phone and message are required.'));
            return;
        }
        $res = $this->whatsapphub_model->sendTextMessage($phone, $name, $text);
        header('Content-Type: application/json');
        echo json_encode($res);
    }

    public function send_template_inbox()
    {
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
        $res = $this->whatsapphub_model->sendTemplateMessage(
            $phone,
            $name,
            $tpl['name'],
            $tpl['language'],
            is_array($params) ? $params : array(),
            $preview
        );
        header('Content-Type: application/json');
        echo json_encode($res);
    }

    public function automations()
    {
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
        $this->whatsapphub_model->toggleAutomation($id);
        redirect('admin/whatsapphub/automations');
    }

    public function delete_automation($id)
    {
        $this->whatsapphub_model->deleteAutomation($id);
        $this->session->set_flashdata('msg', '<div class="alert alert-success">Auto-reply rule deleted.</div>');
        redirect('admin/whatsapphub/automations');
    }
}
