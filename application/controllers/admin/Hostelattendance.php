<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Hostelattendance extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('Customlib');
        $this->load->model('hostel_model');
        $this->load->model('hostelattendance_model');
        $this->load->model('attendencetype_model');
    }

    public function index()
    {
        if (!$this->rbac->hasPrivilege('hostel_attendance', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Hostel');
        $this->session->set_userdata('sub_menu', 'hostelattendance/index');

        $data['title'] = 'Hostel Attendance';
        $data['hostellist'] = $this->hostel_model->get();
        
        $attendencetypes = $this->attendencetype_model->get();
        $data['attendencetypeslist'] = $attendencetypes;

        $hostel_id = $this->input->post('hostel_id');
        $date = $this->input->post('date');
        $roll_call_type = $this->input->post('roll_call_type');
        if (empty($roll_call_type)) {
            $roll_call_type = 'morning';
        }
        $data['roll_call_type'] = $roll_call_type;

        if (isset($_POST['search'])) {
            $this->form_validation->set_rules('hostel_id', 'Hostel', 'required');
            $this->form_validation->set_rules('date', 'Date', 'required');

            if ($this->form_validation->run() == TRUE) {
                $date_format = $this->customlib->dateFormatToYYYYMMDD($date);
                $data['date'] = $date;
                $data['hostel_id'] = $hostel_id;
                
                $data['students'] = $this->hostelattendance_model->get_hostel_students($hostel_id);
                $data['attendance'] = $this->hostelattendance_model->get_attendance($hostel_id, $date_format, $roll_call_type);
                
                // Cross-module dependencies
                $this->load->model('gatepass_model');
                $this->load->model('transportattendance_model');
                
                $data['gatepasses'] = $this->gatepass_model->check_student_gatepass($date_format);
                $data['transport_presence'] = $this->transportattendance_model->check_transport_presence($date_format, $roll_call_type);
            }
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/hostel/attendance', $data);
        $this->load->view('layout/footer', $data);
    }

    public function save()
    {
        if (!$this->rbac->hasPrivilege('hostel_attendance', 'can_add') && !$this->rbac->hasPrivilege('hostel_attendance', 'can_edit')) {
            access_denied();
        }

        $hostel_id = $this->input->post('hostel_id');
        $date = $this->input->post('date');
        $roll_call_type = $this->input->post('roll_call_type');
        if (empty($roll_call_type)) {
            $roll_call_type = 'morning';
        }
        $date_format = $this->customlib->dateFormatToYYYYMMDD($date);
        $student_sessions = $this->input->post('student_session');

        $attendance_data = [];
        if (!empty($student_sessions)) {
            foreach ($student_sessions as $student_session_id) {
                $attendance_type_id = $this->input->post('attendencetype' . $student_session_id);
                $remark = $this->input->post('remark' . $student_session_id);

                if (!empty($attendance_type_id)) {
                    $attendance_data[] = [
                        'hostel_id' => $hostel_id,
                        'student_session_id' => $student_session_id,
                        'date' => $date_format,
                        'roll_call_type' => $roll_call_type,
                        'attendence_type_id' => $attendance_type_id,
                        'remark' => $remark
                    ];
                }
            }
        }

        if (!empty($attendance_data)) {
            $this->hostelattendance_model->save($attendance_data);
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">Attendance Saved Successfully</div>');
        }

        redirect('admin/hostelattendance');
    }
    public function monthly_report()
    {
        if (!$this->rbac->hasPrivilege('hostel_attendance', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Hostel');
        $this->session->set_userdata('sub_menu', 'hostelattendance/index');

        $data['title'] = 'Hostel Monthly Attendance';
        $data['hostellist'] = $this->hostel_model->get();
        
        $attendencetypes = $this->attendencetype_model->get();
        $data['attendencetypeslist'] = $attendencetypes;

        $hostel_id = $this->input->post('hostel_id');
        $month = $this->input->post('month');
        $year = $this->input->post('year');
        $roll_call_type = $this->input->post('roll_call_type');
        if (empty($roll_call_type)) {
            $roll_call_type = 'morning';
        }

        if (empty($month)) {
            $month = date('m');
        }
        if (empty($year)) {
            $year = date('Y');
        }

        $data['month'] = $month;
        $data['year'] = $year;
        $data['hostel_id'] = $hostel_id;
        $data['roll_call_type'] = $roll_call_type;
        
        if ($month != 'all') {
            $data['days_in_month'] = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        } else {
            $data['days_in_month'] = 0;
        }

        if (isset($_POST['search'])) {
            $this->form_validation->set_rules('hostel_id', 'Hostel', 'required');

            if ($this->form_validation->run() == TRUE) {
                $data['students'] = $this->hostelattendance_model->get_hostel_students($hostel_id);
                $data['attendance'] = $this->hostelattendance_model->get_monthly_attendance($hostel_id, $month, $year, $roll_call_type);
            }
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/hostel/monthly_attendance', $data);
        $this->load->view('layout/footer', $data);
    }

    public function academic_year_report()
    {
        if (!$this->rbac->hasPrivilege('hostel_attendance', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Hostel');
        $this->session->set_userdata('sub_menu', 'hostelattendance/index');

        $this->load->model('session_model');

        $data['title'] = 'Hostel Academic Year Monthwise Report';
        $data['hostellist'] = $this->hostel_model->get();
        $data['sessionlist'] = $this->session_model->get();

        $current_session_id = $this->setting_model->getCurrentSession();
        $session_id = $this->input->post('session_id');
        if (empty($session_id)) {
            $session_id = $current_session_id;
        }

        $hostel_id = $this->input->post('hostel_id');
        if (empty($hostel_id)) {
            $hostel_id = 'all';
        }

        $roll_call_type = $this->input->post('roll_call_type');
        if (empty($roll_call_type)) {
            $roll_call_type = 'any';
        }

        $count_mode = $this->input->post('count_mode');
        if (empty($count_mode)) {
            $count_mode = 'present';
        }

        $session_row = $this->session_model->get($session_id);
        $session_name = !empty($session_row['session']) ? $session_row['session'] : date('Y') . '-' . substr((string) (date('Y') + 1), -2);

        $start_year = (int) date('Y');
        if (preg_match('/(\d{4})/', $session_name, $matches)) {
            $start_year = (int) $matches[1];
        }

        $start_month = (int) $this->setting_model->getStartMonth();
        if ($start_month < 1 || $start_month > 12) {
            $start_month = 4; // Default to April
        }

        $academic_months = array();
        for ($i = 0; $i < 12; $i++) {
            $m_num = (($start_month - 1 + $i) % 12) + 1;
            $y_num = ($m_num >= $start_month) ? $start_year : ($start_year + 1);
            $academic_months[] = array(
                'month' => $m_num,
                'year'  => $y_num,
                'key'   => sprintf('%04d-%02d', $y_num, $m_num),
                'label' => date('M', mktime(0, 0, 0, $m_num, 1, $y_num)),
            );
        }

        $start_date = sprintf('%04d-%02d-01', $academic_months[0]['year'], $academic_months[0]['month']);
        $last_month = $academic_months[11];
        $end_date   = date('Y-m-t', mktime(0, 0, 0, $last_month['month'], 1, $last_month['year']));

        $attendencetypes = $this->attendencetype_model->get();
        $target_type_ids = array();
        foreach ($attendencetypes as $at) {
            $kv = strtoupper(trim($at['key_value']));
            if ($count_mode === 'present' && $kv === 'P') {
                $target_type_ids[] = (int) $at['id'];
            } elseif ($count_mode === 'present_late' && in_array($kv, array('P', 'L'), true)) {
                $target_type_ids[] = (int) $at['id'];
            } elseif ($count_mode === 'all_marked' && !in_array($kv, array('A', 'H'), true)) {
                $target_type_ids[] = (int) $at['id'];
            }
        }
        if (empty($target_type_ids)) {
            $target_type_ids = array(1);
        }

        $data['session_id']      = $session_id;
        $data['session_name']    = $session_name;
        $data['hostel_id']       = $hostel_id;
        $data['roll_call_type']  = $roll_call_type;
        $data['count_mode']      = $count_mode;
        $data['academic_months'] = $academic_months;
        $data['students']        = $this->hostelattendance_model->get_academic_year_students($session_id, $hostel_id);
        $data['monthly_days']    = $this->hostelattendance_model->get_academic_year_days($start_date, $end_date, $hostel_id, $roll_call_type, $target_type_ids);

        $this->load->view('layout/header', $data);
        $this->load->view('admin/hostel/academic_year_report', $data);
        $this->load->view('layout/footer', $data);
    }
}
