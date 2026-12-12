<?php
class Staffattendancemodel extends MY_Model {

    protected $current_session;
    protected $current_date;
    public function __construct() {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
        $this->current_date = $this->setting_model->getDateYmd();

        // Ensure school timezone is always applied for accurate date/time calculations
        if (isset($this->customlib) && method_exists($this->customlib, 'getTimeZone')) {
            $tz = $this->customlib->getTimeZone();
            if (!empty($tz)) {
                date_default_timezone_set($tz);
            } else {
                date_default_timezone_set('Asia/Kolkata');
            }
        } else {
            date_default_timezone_set('Asia/Kolkata');
        }
        $this->load->model('staffAttendaceSetting_model');
    }

    /** Shift in force for the staff member's role on $date (snapshot value for staff_attendance.shift_id). */
    public function shiftIdForStaff($staff_id, $date)
    {
        $role = $this->db->select('role_id')->where('staff_id', $staff_id)->get('staff_roles')->row();
        if (empty($role)) {
            return null;
        }
        return $this->staffAttendaceSetting_model->resolveShiftId($role->role_id, $date);
    }

    public function addorUpdate($attendances)
    {
        $this->db->trans_start();
        $this->db->trans_strict(false);
        $has_source_col = $this->db->field_exists('attendance_source', 'staff_attendance');

        if(!empty($attendances)){
            foreach ($attendances as $attendance_key => $attendance_value) {

                $this->db->where('staff_id',  $attendance_value['staff_id']);
                $this->db->where('date', $attendance_value['date']);
                $query = $this->db->get('staff_attendance');
                
                if ($query->num_rows() > 0) {
                    $existing = $query->row();
                    $leaveLikeIds = array_filter(array(
                        $this->staffAttendaceSetting_model->getAttendanceTypeIdByKey('a'),
                        $this->staffAttendaceSetting_model->getAttendanceTypeIdByKey('h'),
                        $this->staffAttendaceSetting_model->getAttendanceTypeIdByKey('on_duty'),
                    ));
                    $isLeaveLike = in_array((int)$attendance_value['staff_attendance_type_id'], $leaveLikeIds, true);

                    // Preserve existing in_time/out_time from biometric or QR if manual form posted empty
                    if (isset($attendance_value['in_time']) && $attendance_value['in_time'] === null && !empty($existing->in_time) && $existing->in_time !== '00:00:00' && !$isLeaveLike) {
                        $attendance_value['in_time'] = $existing->in_time;
                    }
                    if (isset($attendance_value['out_time']) && $attendance_value['out_time'] === null && !empty($existing->out_time) && $existing->out_time !== '00:00:00' && !$isLeaveLike) {
                        $attendance_value['out_time'] = $existing->out_time;
                    }
                    if (empty($existing->shift_id)) {
                        $attendance_value['shift_id'] = $this->shiftIdForStaff($attendance_value['staff_id'], $attendance_value['date']);
                    }
                    // A status changed by hand is locked against later biometric syncs. Rows the form
                    // re-posts unchanged keep their source, so syncs can still update them.
                    if ($has_source_col && !isset($attendance_value['attendance_source']) && (string) $existing->staff_attendance_type_id !== (string) $attendance_value['staff_attendance_type_id']) {
                        $attendance_value['attendance_source'] = 'manual';
                    }

                    // Record exists, update it
                    $this->db->where('id', $existing->id);
                    $this->db->update('staff_attendance', $attendance_value);
                } else {
                    // Record does not exist, insert a new one.
                    // Populate NOT NULL columns that have no usable default so the insert
                    // succeeds under strict SQL mode. Without this, back-dated / first-time
                    // attendance (e.g. previous months with no existing row) silently failed
                    // and rolled back, while current-month saves worked only because their
                    // rows already existed (UPDATE path).
                    if (!isset($attendance_value['is_active'])) {
                        $attendance_value['is_active'] = 1;
                    }
                    if (empty($attendance_value['created_at'])) {
                        $attendance_value['created_at'] = date('Y-m-d H:i:s');
                    }
                    if (!isset($attendance_value['remark']) || $attendance_value['remark'] === null) {
                        $attendance_value['remark'] = '';
                    }
                    $attendance_value['shift_id'] = $this->shiftIdForStaff($attendance_value['staff_id'], $attendance_value['date']);
                    if ($has_source_col && !isset($attendance_value['attendance_source'])) {
                        $attendance_value['attendance_source'] = 'manual';
                    }
                    $this->db->insert('staff_attendance', $attendance_value);
                }

                }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }    
    }

    /**
     * Merge a sync remark ("Late: 00:15 | Early Out: 00:30 | ...") into the existing remark without
     * repeating it on every sync. Machine parts ("Late:", "Early Out:") are replaced in place; other
     * parts are appended only if not already present. Hand-written text is kept.
     */
    public function mergeSyncRemark($existing, $incoming)
    {
        $parts = IsNullOrEmptyString($existing) ? array() : array_map('trim', explode(' | ', $existing));
        foreach (array_map('trim', explode(' | ', (string) $incoming)) as $new) {
            if ($new === '' || in_array($new, $parts, true)) {
                continue;
            }
            $replaced = false;
            foreach (array('Late:', 'Early Out:') as $prefix) {
                if (strpos($new, $prefix) === 0) {
                    foreach ($parts as $i => $p) {
                        if (strpos($p, $prefix) === 0) {
                            $parts[$i] = $new;
                            $replaced = true;
                            break;
                        }
                    }
                }
            }
            if (!$replaced) {
                $parts[] = $new;
            }
        }
        return implode(' | ', array_filter($parts, 'strlen'));
    }

    public function saveBiometricAttendanceBatch($attendances)
    {
        $this->db->trans_start();
        $this->db->trans_strict(false);
        $savedCount = 0;

        if (!empty($attendances)) {
            foreach ($attendances as $row) {
                $this->db->where('staff_id', $row['staff_id']);
                $this->db->where('date', $row['date']);
                $query = $this->db->get('staff_attendance');

                if ($query->num_rows() > 0) {
                    $existing = $query->row();
                    // A status set by hand, by approved leave or by a duty pass is never overwritten by a sync
                    // (punch times are still recorded).
                    $isManual = isset($existing->attendance_source) && in_array($existing->attendance_source, array('manual', 'leave', 'duty_pass'), true);
                    $update = array(
                        'updated_at'            => date('Y-m-d H:i:s'),
                    );
                    // Only flag the row as biometric when the device actually returned a punch.
                    if (!empty($row['in_time']) || !empty($row['out_time'])) {
                        $update['biometric_attendence'] = 1;
                    }
                    if (!$isManual) {
                        $update['attendance_source'] = 'biometric';
                    }

                    // Only widen the day: take an earlier in-punch / later out-punch, or fill an empty one.
                    $hasIn  = !empty($existing->in_time) && $existing->in_time !== '00:00:00';
                    $hasOut = !empty($existing->out_time) && $existing->out_time !== '00:00:00';
                    if (!empty($row['in_time']) && (!$hasIn || $row['in_time'] < $existing->in_time)) {
                        $update['in_time'] = $row['in_time'];
                    }
                    if (!empty($row['out_time']) && (!$hasOut || $row['out_time'] > $existing->out_time)) {
                        $update['out_time'] = $row['out_time'];
                    }
                    if (!$isManual && !empty($row['staff_attendance_type_id'])) {
                        $update['staff_attendance_type_id'] = $row['staff_attendance_type_id'];
                    }
                    if (!empty($row['biometric_device_data'])) {
                        $update['biometric_device_data'] = $row['biometric_device_data'];
                    }
                    if (empty($existing->shift_id) && !empty($row['shift_id'])) {
                        $update['shift_id'] = $row['shift_id'];
                    }
                    if (!empty($row['remark'])) {
                        $merged = $this->mergeSyncRemark($existing->remark, $row['remark']);
                        if ($merged !== (string) $existing->remark) {
                            $update['remark'] = $merged;
                        }
                    }

                    $this->db->where('id', $existing->id);
                    $this->db->update('staff_attendance', $update);
                    $savedCount++;
                } else {
                    if (!isset($row['is_active'])) {
                        $row['is_active'] = 1;
                    }
                    if (empty($row['created_at'])) {
                        $row['created_at'] = date('Y-m-d H:i:s');
                    }
                    if (!isset($row['remark']) || $row['remark'] === null) {
                        $row['remark'] = '';
                    }
                    $this->db->insert('staff_attendance', $row);
                    $savedCount++;
                }
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return 0;
        } else {
            $this->db->trans_commit();
            return $savedCount;
        }
    }

    public function get($id = null) {
        $this->db->select()->join("staff", "staff.id = staff_attendance.staff_id")->from('staff_attendance');
        $this->db->where("staff.is_active", 1);
        if ($id != null) {
            $this->db->where('staff_attendance.id', $id);
        } else {
            $this->db->order_by('staff_attendance.id');
        }
        $query = $this->db->get();
        if ($id != null) {
            return $query->row_array();
        } else {
            return $query->result_array();
        }
    }

    public function getUserType() {
        $query = $this->db->query("select distinct user_type from staff where is_active = 1");
        return $query->result_array();
    }

    public function searchAttendenceUserTypeWithMode($user_type, $date,$mode) {
        $condition = '';

        if ($mode == 1) {
            $condition = " and staff_attendance.biometric_attendence= 0 and staff_attendance.qrcode_attendance=0";
        } elseif ($mode == 2) {
            $condition = " and staff_attendance.biometric_attendence= 0 and staff_attendance.qrcode_attendance=1";
        } elseif ($mode == 3) {
            $condition = " and staff_attendance.biometric_attendence= 1 and staff_attendance.qrcode_attendance=0";
        }

        if ($this->session->has_userdata('admin')) {
            $getStaffRole     = $this->customlib->getStaffRole();
            $staffrole   =   json_decode($getStaffRole);       
            $superadmin_visible = $this->customlib->superadmin_visible(); 
            if ($superadmin_visible == 'disabled' && $staffrole->id != 7) {                 
                $condition = " and roles.id != 7";
            } 
        }
        
        if ($user_type == "select") { 
            $query = $this->db->query("select staff_attendance.id,staff_attendance.created_at as attendence_dt, staff_attendance.staff_attendance_type_id,staff_attendance.biometric_attendence,staff_attendance.qrcode_attendance,staff_attendance.user_agent,staff_attendance.biometric_device_data,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.biometric_emp_id,EXISTS(SELECT 1 FROM staff_attendance sa_bio WHERE sa_bio.staff_id = staff.id AND sa_bio.biometric_attendence = 1) as has_biometric_device,staff.contact_no,staff.email,roles.name as user_type,IFNULL(staff_attendance.date, 'xxx') as date,staff.id as staff_id, staff_attendance_type.type as `att_type`,staff_attendance_type.key_value as `key`,staff_attendance_type.long_lang_name,staff_attendance_type.long_name_style  from staff left join staff_roles on staff_roles.staff_id = staff.id left join roles on staff_roles.role_id = roles.id left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = " . $this->db->escape($date) . " left join staff_attendance_type on staff_attendance_type.id = staff_attendance.staff_attendance_type_id where staff.is_active = 1 $condition order by staff_attendance.created_at asc");
        } else {
            $query = $this->db->query("select staff_attendance.staff_attendance_type_id,staff_attendance.created_at as attendence_dt,staff_attendance.biometric_attendence,staff_attendance.qrcode_attendance,staff_attendance.user_agent,staff_attendance.biometric_device_data,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.contact_no,staff.email,roles.name as user_type,IFNULL(staff_attendance.date, 'xxx') as date, IFNULL(staff_attendance.id, 0) as id, staff.id as staff_id ,staff_attendance_type.type as `att_type`,staff_attendance_type.key_value as `key`,staff_attendance_type.long_lang_name,staff_attendance_type.long_name_style from staff left join staff_roles on (staff.id = staff_roles.staff_id) left join roles on (roles.id = staff_roles.role_id) left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = " . $this->db->escape($date) . " left join staff_attendance_type on staff_attendance_type.id = staff_attendance.staff_attendance_type_id where roles.name = " . $this->db->escape($user_type) . " and staff.is_active = 1 $condition order by staff_attendance.created_at asc");
            
        }
        return $query->result_array();
    }

    public function searchAttendenceUserType($user_type, $date) {
        $condition = '';
        // Deploy-safe: dynamically select compliance columns if present
        $compliance_cols = '';
        foreach (['uniform_status', 'id_card_status', 'lesson_plan_status', 'phone_handover_status'] as $ccol) {
            if ($this->db->field_exists($ccol, 'staff_attendance')) {
                $compliance_cols .= ", staff_attendance.$ccol";
            } else {
                $compliance_cols .= ", NULL as $ccol";
            }
        }

        if ($this->session->has_userdata('admin')) {
            $getStaffRole     = $this->customlib->getStaffRole();
            $staffrole   =   json_decode($getStaffRole);       
            $superadmin_visible = $this->customlib->superadmin_visible(); 
            if ($superadmin_visible == 'disabled' && $staffrole->id != 7) {                 
                $condition = " and roles.id != 7";
            } 
        }
        
        if ($user_type == "select") { 

            $query = $this->db->query("select staff_attendance.out_time,staff_attendance.in_time,staff_attendance.id,staff_attendance.created_at as attendence_dt, staff_attendance.staff_attendance_type_id,staff_attendance.biometric_attendence,staff_attendance.qrcode_attendance,staff_attendance.user_agent,staff_attendance.biometric_device_data,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.biometric_emp_id,EXISTS(SELECT 1 FROM staff_attendance sa_bio WHERE sa_bio.staff_id = staff.id AND sa_bio.biometric_attendence = 1) as has_biometric_device,staff.contact_no,staff.email,roles.name as user_type,roles.id as role_id,IFNULL(staff_attendance.date, 'xxx') as date,staff.id as staff_id, staff_attendance_type.type as `att_type`,staff_attendance_type.key_value as `key`,staff_attendance_type.long_lang_name,staff_attendance_type.long_name_style $compliance_cols  from staff left join staff_roles on staff_roles.staff_id = staff.id left join roles on staff_roles.role_id = roles.id left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = " . $this->db->escape($date) . " left join staff_attendance_type on staff_attendance_type.id = staff_attendance.staff_attendance_type_id where staff.is_active = 1 $condition");
        } else {
            $query = $this->db->query("select  staff_attendance.out_time,staff_attendance.in_time,staff_attendance.staff_attendance_type_id,staff_attendance.created_at as attendence_dt,staff_attendance.biometric_attendence,staff_attendance.qrcode_attendance,staff_attendance.user_agent,staff_attendance.biometric_device_data,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.contact_no,staff.email,roles.name as user_type,roles.id as role_id,IFNULL(staff_attendance.date, 'xxx') as date, IFNULL(staff_attendance.id, 0) as id, staff.id as staff_id ,staff_attendance_type.type as `att_type`,staff_attendance_type.key_value as `key`,staff_attendance_type.long_lang_name,staff_attendance_type.long_name_style $compliance_cols from staff left join staff_roles on (staff.id = staff_roles.staff_id) left join roles on (roles.id = staff_roles.role_id) left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = " . $this->db->escape($date) . " left join staff_attendance_type on staff_attendance_type.id = staff_attendance.staff_attendance_type_id where roles.name = " . $this->db->escape($user_type) . " and staff.is_active = 1 $condition");            
        }
        $results = $query->result_array();

        // Check active approved Duty Passes for this date
        $dp_query = $this->db->query("
            SELECT sdp.id as duty_pass_id, sdp.duty_pass_no, sdp.title as duty_title, sdp.category as duty_category, sdp.venue, sdp.from_date, sdp.to_date, sdpm.staff_id 
            FROM staff_duty_pass sdp 
            JOIN staff_duty_pass_members sdpm ON sdpm.duty_pass_id = sdp.id 
            WHERE sdp.status = 'Approved' 
            AND sdp.from_date <= " . $this->db->escape($date) . " 
            AND sdp.to_date >= " . $this->db->escape($date)
        );
        $active_duty_passes = array();
        if ($dp_query) {
            foreach ($dp_query->result_array() as $dp) {
                $active_duty_passes[$dp['staff_id']] = $dp;
            }
        }

        foreach ($results as $k => $row) {
            $st_id = $row['staff_id'];
            $results[$k]['duty_pass'] = isset($active_duty_passes[$st_id]) ? $active_duty_passes[$st_id] : null;
        }

        return $results;
    }

    public function add($data) {
        $this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        if (isset($data['id'])) {
            $this->db->where('id', $data['id']);
            $this->db->update('staff_attendance', $data);
            $message = UPDATE_RECORD_CONSTANT . " On staff attendance id " . $data['id'];
            $action = "Update";
            $record_id = $data['id'];
            $this->log($message, $record_id, $action);
        } else {
            $this->db->insert('staff_attendance', $data);
            $id = $this->db->insert_id();
            $message = INSERT_RECORD_CONSTANT . " On staff attendance id " . $id;
            $action = "Insert";
            $record_id = $id;
            $this->log($message, $record_id, $action);
        }
        //======================Code End==============================
        $this->db->trans_complete(); # Completing transaction
        /* Optional */
        if ($this->db->trans_status() === false) {
            # Something went wrong.
            $this->db->trans_rollback();
            return false;
        } else {
            //return $return_value;
        }
    }

    public function getStaffAttendanceType() {
        $query = $this->db->select('*')->where("is_active", 'yes')->get("staff_attendance_type");
        return $query->result_array();
    }

    public function searchAttendanceReport($user_type, $date) {

        if ($this->session->has_userdata('admin')) {
            $getStaffRole     = $this->customlib->getStaffRole();
            $staffrole   =   json_decode($getStaffRole);       
             
            $superadmin_visible = $this->customlib->superadmin_visible(); 
            $condition = '';
            if ($superadmin_visible == 'disabled' && $staffrole->id != 7) {
                $condition = "and staff_roles.role_id != 7";       
            } 
        }
        
        if ($user_type == "select") {
            $query = $this->db->query("select staff_attendance.staff_attendance_type_id,staff_attendance_type.type as `att_type`,staff_attendance_type.key_value as `key`,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.contact_no,staff.email,roles.name as user_type,IFNULL(staff_attendance.date, 'xxx') as date, IFNULL(staff_attendance.id, 0) as attendence_id, staff.id as id from staff left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = " . $this->db->escape($date) . " left join staff_attendance_type on staff_attendance_type.id = staff_attendance.staff_attendance_type_id left join staff_roles on staff_roles.staff_id = staff.id left join roles on staff_roles.role_id = roles.id where staff.is_active = 1 $condition");
        } else {
            $query = $this->db->query("select staff_attendance.staff_attendance_type_id,staff_attendance_type.type as `att_type`,staff_attendance_type.key_value as `key`,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.contact_no,staff.email,roles.name as user_type,IFNULL(staff_attendance.date, 'xxx') as date, IFNULL(staff_attendance.id, 0) as attendence_id, staff.id as id from staff  left join staff_roles on (staff.id = staff_roles.staff_id) left join roles on (roles.id = staff_roles.role_id) left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = " . $this->db->escape($date) . " left join staff_attendance_type on staff_attendance_type.id = staff_attendance.staff_attendance_type_id  where roles.name = '" . $user_type . "' and staff.is_active = 1 $condition");
        }

        $results = $query->result_array();

        // Check active approved Duty Passes for this date
        $dp_query = $this->db->query("
            SELECT sdp.id as duty_pass_id, sdp.duty_pass_no, sdp.title as duty_title, sdp.category as duty_category, sdp.venue, sdp.from_date, sdp.to_date, sdpm.staff_id 
            FROM staff_duty_pass sdp 
            JOIN staff_duty_pass_members sdpm ON sdpm.duty_pass_id = sdp.id 
            WHERE sdp.status = 'Approved' 
            AND sdp.from_date <= " . $this->db->escape($date) . " 
            AND sdp.to_date >= " . $this->db->escape($date)
        );
        $active_duty_passes = array();
        if ($dp_query) {
            foreach ($dp_query->result_array() as $dp) {
                $active_duty_passes[$dp['staff_id']] = $dp;
            }
        }

        $absent_id  = $this->staffAttendaceSetting_model->getAttendanceTypeIdByKey('a');
        $on_duty_id = $this->staffAttendaceSetting_model->getAttendanceTypeIdByKey('on_duty');
        foreach ($results as $k => $row) {
            $st_id = $row['id'];
            if (isset($active_duty_passes[$st_id])) {
                $dp = $active_duty_passes[$st_id];
                $results[$k]['duty_pass'] = $dp;
                // If staff has no attendance or is marked absent / on duty
                if (empty($row['staff_attendance_type_id']) || $row['staff_attendance_type_id'] == $absent_id || $row['staff_attendance_type_id'] == $on_duty_id) {
                    $results[$k]['staff_attendance_type_id'] = $on_duty_id;
                    $results[$k]['att_type'] = 'On Duty';
                    $results[$k]['key'] = '<b class="text text-success" style="color:#0d9488;">OD</b>';
                    $remark_prefix = 'Duty Pass: ' . $dp['duty_pass_no'] . ' - ' . $dp['duty_title'];
                    $results[$k]['remark'] = !empty($row['remark']) ? ($remark_prefix . ' | ' . $row['remark']) : $remark_prefix;
                }
            } else {
                $results[$k]['duty_pass'] = null;
            }
        }

        return $results;
    }

    public function attendanceYearCount() {
        $query = $this->db->select("distinct year(date) as year")->get("staff_attendance");
        return $query->result_array();
    }

    public function searchStaffattendance($date, $staff_id, $active_staff = true) {

        $sql = "select staff_attendance.staff_attendance_type_id,staff_attendance_type.type as `att_type`,staff_attendance_type.key_value as `key`,staff_attendance.remark,staff.name,staff.surname,staff.contact_no,staff.email,roles.name as user_type,IFNULL(staff_attendance.date, 'xxx') as date, IFNULL(staff_attendance.id, 0) as attendence_id, staff.id as id from staff left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = " . $this->db->escape($date) . " left join staff_roles on staff_roles.staff_id = staff.id left join roles on staff_roles.role_id = roles.id left join staff_attendance_type on staff_attendance_type.id = staff_attendance.staff_attendance_type_id where staff.id = " . $this->db->escape($staff_id);
        if ($active_staff || !isset($active_staff)) {
            $sql .= " and staff.is_active = 1";
        }
        $query = $this->db->query($sql);
        return $query->row_array();
    }

    public function onlineattendence($data, $role_id)
    {
        $status = false;
        $this->db->where('staff_id', $data['staff_id']);
        $this->db->where('date', $data['date']);
        $q = $this->db->get('staff_attendance');
        $time = date('H:i:s');
        if ($q->num_rows() == 0) {
            $attendance_range = $this->staffAttendaceSetting_model->getAttendanceTypeByRole($role_id, $time);
            if ($attendance_range) {
                $data['staff_attendance_type_id'] = $attendance_range->staff_attendence_type_id;
                $data['in_time'] = $time;
                $data['shift_id'] = $attendance_range->shift_id;

                $this->db->insert('staff_attendance', $data);
                $status = 1; //for successfully saving

            } else {
                $status = 2; //for range not exist to save
            }
        } else {

            $return_result = $q->row();
            if (!IsNullOrEmptyString($return_result->in_time)  && !IsNullOrEmptyString($return_result->out_time)) {

                $status = 0;
            } else {
                $updateArr = ['out_time' => $time];
                $return_attendance_type =  $this->staff_schedule_hours($return_result->staff_id, $return_result->in_time, $return_result->shift_id);
                if ($return_attendance_type) {
                    $updateArr['staff_attendance_type_id'] = $return_attendance_type;
                }


                $this->db->where('id', $return_result->id);
                $this->db->update('staff_attendance', $updateArr);
                $status = 1;
            }
        }
        return $status;
    }

    public function staff_schedule_hours($staff_id, $in_time, $shift_id = null)
    {
        $date = date('Y-m-d');
        $role = $this->db->select('role_id')->where('staff_id', $staff_id)->get('staff_roles')->row();
        $bands = $role ? $this->staffAttendaceSetting_model->getRoleShiftBands($role->role_id, $date, $shift_id) : array();

        $current_time = date('H:i:s');
        if (!empty($bands)) {

            $return_attedance_type = false;
            $time_entry_seconds = strtotime("1970-01-01 $in_time UTC");
            $time_current_seconds = strtotime("1970-01-01 $current_time UTC");
            $total_spend_time = $time_current_seconds - $time_entry_seconds;

            $find_array = array();

            foreach ($bands as $result_key => $result_value) {

                $entry_time_from_seconds = strtotime("1970-01-01 $result_value->entry_time_from UTC");
                $entry_time_to_seconds = strtotime("1970-01-01 $result_value->entry_time_to UTC");

                if ($entry_time_from_seconds  <= $time_entry_seconds && $entry_time_to_seconds >= $time_entry_seconds) {

                    $find_array[] = array(
                        'staff_attendence_type_id' => $result_value->staff_attendence_type_id,
                        'time_schedule_seconds' => strtotime("1970-01-01 $result_value->total_institute_hour UTC")
                    );
                }
            }
            if (count($find_array) > 1) {

                if ($total_spend_time < $find_array[0]['time_schedule_seconds'] && $total_spend_time > $find_array[1]['time_schedule_seconds']) {
                    $return_attedance_type = $find_array[1]['staff_attendence_type_id'];
                }
            }

            return $return_attedance_type;
        } else {
            return false;
        }
    }

    /**
     * Compute the schedule-based earliest allowed out-time for a staff on a
     * given day: the entry time of the band the in_time fell into, plus that
     * band's total_institute_hour. Returns "H:i:s" or null if undeterminable.
     */
    public function scheduleEarliestOut($role_id, $in_time, $shift_id = null)
    {
        if (IsNullOrEmptyString($in_time)) {
            return null;
        }
        $rows = $this->staffAttendaceSetting_model->getRoleShiftBands($role_id, date('Y-m-d'), $shift_id);
        if (empty($rows)) {
            return null;
        }
        $in_sec = strtotime("1970-01-01 $in_time UTC");
        foreach ($rows as $row) {
            $from = strtotime("1970-01-01 {$row->entry_time_from} UTC");
            $to   = strtotime("1970-01-01 {$row->entry_time_to} UTC");
            if ($in_sec >= $from && $in_sec <= $to) {
                $hours = $row->total_institute_hour;
                if (IsNullOrEmptyString($hours)) {
                    return null;
                }
                $dur = strtotime("1970-01-01 $hours UTC") - strtotime("1970-01-01 00:00:00 UTC");
                return date('H:i:s', strtotime($in_time) + $dur);
            }
        }
        return null;
    }

    /**
     * Get attendance status type display name by type ID (e.g. Present, Late, Half Day).
     */
    public function getAttendanceTypeName($type_id)
    {
        if (empty($type_id)) {
            return 'Present';
        }
        $type_row = $this->db->where('id', $type_id)->get('staff_attendance_type')->row();
        if ($type_row) {
            if (!empty($type_row->type)) {
                return $type_row->type;
            }
            if (!empty($type_row->lang_name)) {
                return $type_row->lang_name;
            }
        }
        return 'Present';
    }

    /**
     * QR-driven attendance marking with cooldown + early-exit guards.
     *
     * $opts keys: cooldown_minutes, earliest_out_source ('schedule'|'manual'),
     *             manual_earliest_out_time, confirm_early (bool), reason,
     *             source (string, e.g. 'qr').
     */
    public function qrMark($staff_id, $role_id, $opts = array())
    {
        $date   = date('Y-m-d');
        $now    = date('H:i:s');
        $source = isset($opts['source']) ? $opts['source'] : 'qr';
        $has_source_col = $this->db->field_exists('attendance_source', 'staff_attendance');

        $this->db->where('staff_id', $staff_id)->where('date', $date);
        $row = $this->db->get('staff_attendance')->row();

        // ---- IN scan: no row yet, or row exists without an in_time ----
        if (empty($row) || IsNullOrEmptyString($row->in_time)) {
            $range = $this->staffAttendaceSetting_model->getAttendanceTypeByRole($role_id, $now, $date, !empty($row) ? $row->shift_id : null);
            if (!$range) {
                return array('status' => 'no_schedule', 'message' => 'No attendance schedule is configured for your role at this time. Please contact admin.');
            }
            $data = array(
                'staff_id'                 => $staff_id,
                'date'                     => $date,
                'in_time'                  => $now,
                'staff_attendance_type_id' => $range->staff_attendence_type_id,
                'shift_id'                 => $range->shift_id,
                'remark'                   => '',
                'is_active'                => 1,
            );
            if ($has_source_col) {
                $data['attendance_source'] = $source;
            }
            if ($this->db->field_exists('qrcode_attendance', 'staff_attendance')) {
                $data['qrcode_attendance'] = 1;
            }
            if (empty($row)) {
                $data['created_at'] = date('Y-m-d H:i:s');
                $this->db->insert('staff_attendance', $data);
            } else {
                unset($data['created_at']);
                $data['updated_at'] = date('Y-m-d H:i:s');
                $this->db->where('id', $row->id)->update('staff_attendance', $data);
            }

            $type_name = $this->getAttendanceTypeName($range->staff_attendence_type_id);
            return array(
                'status'          => 'marked_in',
                'message'         => 'Check-in recorded successfully!',
                'in_time'         => date('h:i A', strtotime($now)),
                'out_time'        => 'Not Checked Out Yet',
                'attendance_type' => $type_name,
                'date'            => date('d M Y', strtotime($date)),
                'time'            => date('h:i A', strtotime($now))
            );
        }

        // ---- Row already complete ----
        if (!IsNullOrEmptyString($row->out_time) && $row->out_time !== '00:00:00') {
            $type_name = $this->getAttendanceTypeName($row->staff_attendance_type_id);
            $in_formatted = (!empty($row->in_time) && $row->in_time !== '00:00:00') ? date('h:i A', strtotime($row->in_time)) : '--';
            $out_formatted = (!empty($row->out_time) && $row->out_time !== '00:00:00') ? date('h:i A', strtotime($row->out_time)) : '--';
            return array(
                'status'          => 'already_complete',
                'message'         => 'Your attendance for today is already complete.',
                'in_time'         => $in_formatted,
                'out_time'        => $out_formatted,
                'attendance_type' => $type_name,
                'date'            => date('d M Y', strtotime($date))
            );
        }

        // ---- OUT scan candidate: in_time set, out_time empty ----
        // Cooldown: ignore accidental rapid re-scans after the in-scan.
        $cooldown = isset($opts['cooldown_minutes']) ? (int) $opts['cooldown_minutes'] : 5;
        if ($cooldown > 0 && !empty($row->in_time) && $row->in_time !== '00:00:00') {
            $secs_since_in = strtotime("1970-01-01 $now UTC") - strtotime("1970-01-01 {$row->in_time} UTC");
            if ($secs_since_in >= 0 && $secs_since_in < ($cooldown * 60)) {
                $type_name = $this->getAttendanceTypeName($row->staff_attendance_type_id);
                return array(
                    'status'          => 'cooldown',
                    'message'         => 'You already marked check-in at ' . date('h:i A', strtotime($row->in_time)) . '. Scan again after your shift to mark out.',
                    'in_time'         => date('h:i A', strtotime($row->in_time)),
                    'out_time'        => 'Not Checked Out Yet',
                    'attendance_type' => $type_name,
                    'date'            => date('d M Y', strtotime($date))
                );
            }
        }

        // Early-exit guard: only accept out-scan past the earliest exit time,
        // unless the staff explicitly confirms leaving early.
        $confirm_early = !empty($opts['confirm_early']);
        $earliest_out  = null;
        if (isset($opts['earliest_out_source']) && $opts['earliest_out_source'] === 'manual') {
            if (!IsNullOrEmptyString($opts['manual_earliest_out_time'])) {
                $earliest_out = date('H:i:s', strtotime($opts['manual_earliest_out_time']));
            }
        } else {
            $earliest_out = $this->scheduleEarliestOut($role_id, $row->in_time, $row->shift_id);
        }

        if (!$confirm_early && $earliest_out !== null && $now < $earliest_out) {
            return array(
                'status'       => 'confirm_early',
                'message'      => 'It is earlier than your exit time (' . date('h:i A', strtotime($earliest_out)) . '). Are you leaving early?',
                'earliest_out' => date('h:i A', strtotime($earliest_out)),
            );
        }

        // Record the out-scan.
        $update = array('out_time' => $now, 'updated_at' => date('Y-m-d H:i:s'));
        $locked = isset($row->attendance_source) && in_array($row->attendance_source, array('manual', 'leave', 'duty_pass'), true);
        $type   = $locked ? false : $this->staff_schedule_hours($row->staff_id, $row->in_time, $row->shift_id);
        if ($type) {
            $update['staff_attendance_type_id'] = $type;
        }
        // Leaving before the shift's "Early End Half" time turns Present / Late into Half Day,
        // unless the status was set by hand.
        if (!(isset($row->attendance_source) && in_array($row->attendance_source, array('manual', 'leave', 'duty_pass'), true))) {
            $current_type = isset($update['staff_attendance_type_id']) ? $update['staff_attendance_type_id'] : $row->staff_attendance_type_id;
            $new_type     = $this->staffAttendaceSetting_model->applyEarlyHalfRule($current_type, $now, $role_id, $date, $row->shift_id);
            if ((string) $new_type !== (string) $current_type) {
                $update['staff_attendance_type_id'] = $new_type;
            }
        }
        $early_note = '';
        if ($earliest_out !== null && $now < $earliest_out) {
            $reason     = isset($opts['reason']) ? trim($opts['reason']) : '';
            $early_note = 'early exit (QR)' . ($reason !== '' ? ': ' . $reason : '');
        }
        if ($early_note !== '') {
            $existing = IsNullOrEmptyString($row->remark) ? '' : $row->remark . ' | ';
            $update['remark'] = $existing . $early_note;
        }
        $this->db->where('id', $row->id)->update('staff_attendance', $update);

        $final_type_id = isset($update['staff_attendance_type_id']) ? $update['staff_attendance_type_id'] : $row->staff_attendance_type_id;
        $type_name     = $this->getAttendanceTypeName($final_type_id);
        $in_formatted  = (!empty($row->in_time) && $row->in_time !== '00:00:00') ? date('h:i A', strtotime($row->in_time)) : date('h:i A', strtotime($now));

        return array(
            'status'          => 'marked_out',
            'message'         => 'Check-out recorded successfully! Have a good day.',
            'in_time'         => $in_formatted,
            'out_time'        => date('h:i A', strtotime($now)),
            'attendance_type' => $type_name,
            'date'            => date('d M Y', strtotime($date)),
            'time'            => date('h:i A', strtotime($now))
        );
    }

    /**
     * Direct QR Check-Out for staff who missed/forgot morning QR check-in.
     */
    public function qrDirectOut($staff_id, $role_id, $opts = array())
    {
        $date   = date('Y-m-d');
        $now    = date('H:i:s');
        $source = isset($opts['source']) ? $opts['source'] : 'qr';
        $has_source_col = $this->db->field_exists('attendance_source', 'staff_attendance');

        $this->db->where('staff_id', $staff_id)->where('date', $date);
        $row = $this->db->get('staff_attendance')->row();

        // If already completed out_time, return already_complete
        if (!empty($row) && !IsNullOrEmptyString($row->out_time) && $row->out_time !== '00:00:00') {
            $type_name = $this->getAttendanceTypeName($row->staff_attendance_type_id);
            $in_formatted = (!empty($row->in_time) && $row->in_time !== '00:00:00') ? date('h:i A', strtotime($row->in_time)) : '--';
            $out_formatted = date('h:i A', strtotime($row->out_time));
            return array(
                'status'          => 'already_complete',
                'message'         => 'Your attendance for today is already complete.',
                'in_time'         => $in_formatted,
                'out_time'        => $out_formatted,
                'attendance_type' => $type_name,
                'date'            => date('d M Y', strtotime($date))
            );
        }

        // Get matching attendance type for role or fallback to Present
        $default_type_id = $this->staffAttendaceSetting_model->getAttendanceTypeIdByKey('p');
        $range = $this->staffAttendaceSetting_model->getAttendanceTypeByRole($role_id, $now, $date, !empty($row) ? $row->shift_id : null);
        if ($range && !empty($range->staff_attendence_type_id)) {
            $default_type_id = $range->staff_attendence_type_id;
        }
        $shift_id = !empty($row->shift_id) ? $row->shift_id : $this->staffAttendaceSetting_model->resolveShiftId($role_id, $date);

        $reason = isset($opts['reason']) ? trim($opts['reason']) : '';
        $remark = 'Direct Check-Out (QR)' . ($reason !== '' ? ': ' . $reason : '');

        if (empty($row)) {
            $data = array(
                'staff_id'                 => $staff_id,
                'date'                     => $date,
                'in_time'                  => null,
                'out_time'                 => $now,
                'staff_attendance_type_id' => $default_type_id,
                'shift_id'                 => $shift_id,
                'remark'                   => $remark,
                'is_active'                => 1,
                'created_at'               => date('Y-m-d H:i:s'),
                'updated_at'               => date('Y-m-d H:i:s'),
            );
            if ($has_source_col) {
                $data['attendance_source'] = $source;
            }
            if ($this->db->field_exists('qrcode_attendance', 'staff_attendance')) {
                $data['qrcode_attendance'] = 1;
            }
            $this->db->insert('staff_attendance', $data);
            $type_id = $default_type_id;
            $in_formatted = '--';
        } else {
            $update = array(
                'out_time'   => $now,
                'updated_at' => date('Y-m-d H:i:s')
            );
            if (empty($row->shift_id)) {
                $update['shift_id'] = $shift_id;
            }
            if (empty($row->staff_attendance_type_id)) {
                $update['staff_attendance_type_id'] = $default_type_id;
                $type_id = $default_type_id;
            } else {
                $type_id = $row->staff_attendance_type_id;
            }
            if ($this->db->field_exists('qrcode_attendance', 'staff_attendance')) {
                $update['qrcode_attendance'] = 1;
            }
            $existing_remark = IsNullOrEmptyString($row->remark) ? '' : $row->remark . ' | ';
            $update['remark'] = $existing_remark . $remark;

            $this->db->where('id', $row->id)->update('staff_attendance', $update);
            $in_formatted = (!empty($row->in_time) && $row->in_time !== '00:00:00') ? date('h:i A', strtotime($row->in_time)) : '--';
        }

        $type_name = $this->getAttendanceTypeName($type_id);
        return array(
            'status'          => 'marked_out',
            'message'         => 'Check-out recorded successfully! Have a good day.',
            'in_time'         => $in_formatted,
            'out_time'        => date('h:i A', strtotime($now)),
            'attendance_type' => $type_name,
            'date'            => date('d M Y', strtotime($date)),
            'time'            => date('h:i A', strtotime($now))
        );
    }

    /**
     * Current QR state for a staff today, used by the scan page to decide which
     * action buttons to show.
     * Returns one of: not_in, on_break, complete, in  (+ context fields).
     */
    public function getQrState($staff_id)
    {
        $date = date('Y-m-d');
        $this->db->where('staff_id', $staff_id)->where('date', $date);
        $att = $this->db->get('staff_attendance')->row();

        if (empty($att)) {
            return array('state' => 'not_in');
        }

        $type_name = $this->getAttendanceTypeName($att->staff_attendance_type_id);
        $in_formatted = (!empty($att->in_time) && $att->in_time !== '00:00:00') ? date('h:i A', strtotime($att->in_time)) : '--';

        if (!IsNullOrEmptyString($att->out_time) && $att->out_time !== '00:00:00') {
            return array(
                'state'           => 'complete',
                'in'              => $in_formatted,
                'out'             => date('h:i A', strtotime($att->out_time)),
                'attendance_type' => $type_name,
                'date'            => date('d M Y', strtotime($date))
            );
        }

        if (empty($att->in_time) || $att->in_time === '00:00:00') {
            return array('state' => 'not_in');
        }

        // Open break? (out_time set, in_time null)
        if ($this->db->table_exists('staff_attendance_break')) {
            $this->db->where('staff_id', $staff_id)->where('date', $date)
                     ->where('in_time IS NULL')->order_by('id', 'desc')->limit(1);
            $open = $this->db->get('staff_attendance_break')->row();
            if (!empty($open)) {
                return array(
                    'state'           => 'on_break',
                    'since'           => date('h:i A', strtotime($open->out_time)),
                    'in'              => $in_formatted,
                    'out'             => 'Stepped Out at ' . date('h:i A', strtotime($open->out_time)),
                    'attendance_type' => $type_name,
                    'date'            => date('d M Y', strtotime($date))
                );
            }
        }

        return array(
            'state'           => 'in',
            'in'              => $in_formatted,
            'out'             => 'Not Checked Out Yet',
            'attendance_type' => $type_name,
            'date'            => date('d M Y', strtotime($date))
        );
    }

    /**
     * Log the start of a mid-day outing. Requires the staff to be checked in
     * and not already on an open break.
     */
    public function qrBreakOut($staff_id, $reason = '')
    {
        $date = date('Y-m-d');
        $now  = date('H:i:s');

        $st = $this->getQrState($staff_id);
        if ($st['state'] === 'not_in') {
            return array('status' => 'error', 'message' => 'Please check in first before stepping out.');
        }
        if ($st['state'] === 'on_break') {
            return array('status' => 'error', 'message' => 'You are already marked as stepped out. Scan again to step back in.');
        }
        if ($st['state'] === 'complete') {
            return array('status' => 'error', 'message' => 'Your attendance for today is already complete.');
        }

        $this->db->insert('staff_attendance_break', array(
            'staff_id'   => $staff_id,
            'date'       => $date,
            'out_time'   => $now,
            'reason'     => ($reason === null) ? '' : trim($reason),
            'is_active'  => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ));

        return array(
            'status'          => 'break_out',
            'message'         => 'Stepped out. Scan again when you return.',
            'in_time'         => isset($st['in']) ? $st['in'] : 'N/A',
            'out_time'        => 'Stepped Out at ' . date('h:i A', strtotime($now)),
            'attendance_type' => isset($st['attendance_type']) ? $st['attendance_type'] : 'Present',
            'date'            => date('d M Y', strtotime($date)),
            'time'            => date('h:i A', strtotime($now))
        );
    }

    /**
     * Close the open outing for the staff, recording return time and duration.
     */
    public function qrBreakIn($staff_id)
    {
        $date = date('Y-m-d');
        $now  = date('H:i:s');

        $this->db->where('staff_id', $staff_id)->where('date', $date)
                 ->where('in_time IS NULL')->order_by('id', 'desc')->limit(1);
        $open = $this->db->get('staff_attendance_break')->row();
        if (empty($open)) {
            return array('status' => 'error', 'message' => 'No open outing found to step back in.');
        }

        $mins = (int) round((strtotime("1970-01-01 $now UTC") - strtotime("1970-01-01 {$open->out_time} UTC")) / 60);
        if ($mins < 0) { $mins = 0; }

        $this->db->where('id', $open->id)->update('staff_attendance_break', array(
            'in_time'          => $now,
            'duration_minutes' => $mins,
            'updated_at'       => date('Y-m-d H:i:s'),
        ));

        $h = intdiv($mins, 60); $mm = $mins % 60;
        $dur = ($h > 0 ? $h . 'h ' : '') . $mm . 'm';

        $st = $this->getQrState($staff_id);

        return array(
            'status'          => 'break_in',
            'message'         => 'Welcome back. You were out for ' . $dur . '.',
            'in_time'         => isset($st['in']) ? $st['in'] : 'N/A',
            'out_time'        => 'Not Checked Out Yet',
            'attendance_type' => isset($st['attendance_type']) ? $st['attendance_type'] : 'Present',
            'date'            => date('d M Y', strtotime($date)),
            'time'            => date('h:i A', strtotime($now))
        );
    }

    // =================================================================
    //  MONTHLY ATTENDANCE SHEET
    // =================================================================

    /**
     * Per-staff daily attendance for a role across a month.
     * Returns ['staff' => [ {staff_id,name,employee_id} ], 'map' => [staff_id => ['Y-m-d' => long_lang_name]]].
     */
    public function getMonthlySheet($role_name, $year, $month)
    {
        $start = sprintf('%04d-%02d-01', $year, $month);
        $end   = date('Y-m-t', strtotime($start));

        // Optional role filter — empty/select means "all staff".
        $role_cond = '';
        if (!empty($role_name) && $role_name !== 'select') {
            $role_cond = " AND roles.name = " . $this->db->escape($role_name);
        }

        $sql = "SELECT staff.id AS staff_id, staff.name, staff.surname, staff.employee_id,
                       roles.id AS role_id, roles.name AS role_name, sa.date, sa.in_time, sa.out_time, sa.shift_id,
                       COALESCE(NULLIF(sat.long_lang_name, ''), LOWER(TRIM(sat.key_value))) AS long_lang_name
                FROM staff
                LEFT JOIN staff_roles ON staff_roles.staff_id = staff.id
                LEFT JOIN roles ON roles.id = staff_roles.role_id
                LEFT JOIN staff_attendance sa ON sa.staff_id = staff.id AND sa.date BETWEEN " . $this->db->escape($start) . " AND " . $this->db->escape($end) . "
                LEFT JOIN staff_attendance_type sat ON sat.id = sa.staff_attendance_type_id
                WHERE staff.is_active = 1" . $role_cond . "
                ORDER BY staff.name, staff.surname";
        $rows = $this->db->query($sql)->result();

        // Fetch approved Duty Passes overlapping this month
        $dp_query = $this->db->query("
            SELECT sdp.id as duty_pass_id, sdp.duty_pass_no, sdp.title as duty_title, sdp.category as duty_category, sdp.venue, sdp.from_date, sdp.to_date, sdpm.staff_id 
            FROM staff_duty_pass sdp 
            JOIN staff_duty_pass_members sdpm ON sdpm.duty_pass_id = sdp.id 
            WHERE sdp.status = 'Approved' 
            AND sdp.from_date <= " . $this->db->escape($end) . " 
            AND sdp.to_date >= " . $this->db->escape($start)
        );
        $duty_passes_by_staff_date = array();
        if ($dp_query) {
            foreach ($dp_query->result_array() as $dp) {
                $st_date = max($start, $dp['from_date']);
                $en_date = min($end, $dp['to_date']);
                $curr = strtotime($st_date);
                $last = strtotime($en_date);
                while ($curr <= $last) {
                    $d_str = date('Y-m-d', $curr);
                    $duty_passes_by_staff_date[$dp['staff_id']][$d_str] = $dp;
                    $curr = strtotime('+1 day', $curr);
                }
            }
        }

        $staff = array();
        $seen  = array();
        $map   = array();
        $map_times = array();
        $map_duty_passes = array();
        $map_shift = array();
        foreach ($rows as $r) {
            if (!isset($seen[$r->staff_id])) {
                $seen[$r->staff_id] = true;
                $staff[] = array(
                    'staff_id'    => $r->staff_id,
                    'name'        => trim($r->name . ' ' . $r->surname),
                    'employee_id' => $r->employee_id,
                    'role_id'     => $r->role_id,
                    'role_name'   => $r->role_name,
                );
                $map[$r->staff_id] = array();
                $map_times[$r->staff_id] = array();
                $map_duty_passes[$r->staff_id] = array();
            }
            if (!empty($r->date)) {
                if (!empty($r->shift_id)) {
                    $map_shift[$r->staff_id][$r->date] = (int) $r->shift_id;
                }
                if (!empty($r->long_lang_name)) {
                    $map[$r->staff_id][$r->date] = $r->long_lang_name;
                }
                if (!empty($r->in_time) && !empty($r->out_time) && $r->in_time !== '00:00:00' && $r->out_time !== '00:00:00') {
                    $map_times[$r->staff_id][$r->date] = array(
                        'in'  => $r->in_time,
                        'out' => $r->out_time
                    );
                }
            }
        }

        // Apply Duty Passes to map if not present or if marked absent/unrecorded
        foreach ($staff as $s) {
            $sid = $s['staff_id'];
            if (isset($duty_passes_by_staff_date[$sid])) {
                foreach ($duty_passes_by_staff_date[$sid] as $dp_date => $dp_info) {
                    $map_duty_passes[$sid][$dp_date] = $dp_info;
                    $existing_status = isset($map[$sid][$dp_date]) ? $map[$sid][$dp_date] : null;
                    if (empty($existing_status) || $existing_status === 'absent' || $existing_status === 'on_duty') {
                        $map[$sid][$dp_date] = 'on_duty';
                    }
                }
            }
        }

        return array('staff' => $staff, 'map' => $map, 'map_times' => $map_times, 'map_duty_passes' => $map_duty_passes, 'map_shift' => $map_shift);
    }


    /**
     * Distinct calendar-holiday dates (Y-m-d) within a month, taken from the
     * annual_calendar (non-working days flagged for attendance).
     */
    public function getMonthHolidayDates($year, $month)
    {
        $start = sprintf('%04d-%02d-01', $year, $month);
        $end   = date('Y-m-t', strtotime($start));
        $dates = array();

        if (!$this->db->table_exists('annual_calendar')) {
            return $dates;
        }
        $sql = "SELECT from_date, to_date FROM annual_calendar
                WHERE is_active = 1 AND is_working_day = 0
                AND (module_impact IS NULL OR module_impact LIKE '%attendance%')
                AND DATE(from_date) <= " . $this->db->escape($end) . "
                AND DATE(to_date) >= " . $this->db->escape($start) . "";
        $rows = $this->db->query($sql)->result();
        $ms = strtotime($start);
        $me = strtotime($end);
        foreach ($rows as $r) {
            $d = max($ms, strtotime(date('Y-m-d', strtotime($r->from_date))));
            $to = min($me, strtotime(date('Y-m-d', strtotime($r->to_date))));
            for ($t = $d; $t <= $to; $t += 86400) {
                $dates[date('Y-m-d', $t)] = true;
            }
        }
        return array_keys($dates);
    }

    /**
     * Off days (Y-m-d => true) between two dates: Sundays plus calendar holidays, minus dates the
     * annual calendar declares as working days (e.g. a working Sunday).
     */
    public function getOffDays($start, $end)
    {
        $off = array();
        for ($t = strtotime($start); $t <= strtotime($end); $t += 86400) {
            if ((int) date('w', $t) === 0) {
                $off[date('Y-m-d', $t)] = true;
            }
        }
        if (!$this->db->table_exists('annual_calendar')) {
            return $off;
        }
        $rows = $this->db->query("SELECT from_date, to_date, is_working_day FROM annual_calendar
                WHERE is_active = 1
                AND (module_impact IS NULL OR module_impact LIKE '%attendance%')
                AND DATE(from_date) <= " . $this->db->escape($end) . "
                AND DATE(to_date) >= " . $this->db->escape($start) . "
                ORDER BY is_working_day ASC")->result();
        // Holidays first, then working-day entries, so a declared working day always wins.
        foreach ($rows as $r) {
            $d  = max(strtotime($start), strtotime(date('Y-m-d', strtotime($r->from_date))));
            $to = min(strtotime($end), strtotime(date('Y-m-d', strtotime($r->to_date))));
            for ($t = $d; $t <= $to; $t += 86400) {
                if ((int) $r->is_working_day === 1) {
                    unset($off[date('Y-m-d', $t)]);
                } else {
                    $off[date('Y-m-d', $t)] = true;
                }
            }
        }
        return $off;
    }

    /**
     * Recent attendance history (last 7 recorded days, this month, or previous month) for a given staff member.
     */
    public function getStaffRecentAttendance($staff_id, $period = 7)
    {
        $today = date('Y-m-d');
        if ($period === 'this_month') {
            $start = date('Y-m-01');
            $end   = date('Y-m-t');
        } elseif ($period === 'prev_month') {
            $start = date('Y-m-01', strtotime('first day of last month'));
            $end   = date('Y-m-t', strtotime('last day of last month'));
        } elseif (is_numeric($period)) {
            $numDays = (int)$period;
            $start = date('Y-m-d', strtotime('-' . ($numDays - 1) . ' days'));
            $end   = $today;
        } else {
            $start = date('Y-m-d', strtotime('-6 days'));
            $end   = $today;
        }

        // Fetch existing attendance rows for this date window
        $this->db->select('staff_attendance.*, staff_attendance_type.type as att_type, staff_attendance_type.long_lang_name');
        $this->db->from('staff_attendance');
        $this->db->join('staff_attendance_type', 'staff_attendance_type.id = staff_attendance.staff_attendance_type_id', 'left');
        $this->db->where('staff_attendance.staff_id', $staff_id);
        $this->db->where('staff_attendance.date >=', $start);
        $this->db->where('staff_attendance.date <=', $end);
        $this->db->order_by('staff_attendance.date', 'DESC');
        $rows = $this->db->get()->result_array();

        $rowsByDate = array();
        foreach ($rows as $r) {
            $rowsByDate[$r['date']] = $r;
        }

        // Check if employee is tracked via biometric (device mapping or past punch)
        $bioCheck = $this->db->query("SELECT (staff.biometric_emp_id IS NOT NULL AND staff.biometric_emp_id != '') OR EXISTS(SELECT 1 FROM staff_attendance WHERE staff_attendance.staff_id = staff.id AND staff_attendance.biometric_attendence = 1) as is_bio FROM staff WHERE staff.id = " . (int)$staff_id)->row_array();
        $isBioStaff = !empty($bioCheck['is_bio']);

        // Fetch off days (Sundays / Holidays from annual calendar)
        $offDays = $this->getOffDays($start, $end);

        // Build continuous date list from end date down to start date
        $calendarEnd = ($period === 'this_month' && $end > $today) ? $today : $end;
        $result = array();

        for ($t = strtotime($calendarEnd); $t >= strtotime($start); $t -= 86400) {
            $curDate = date('Y-m-d', $t);
            if (isset($rowsByDate[$curDate])) {
                $row = $rowsByDate[$curDate];
                $in_formatted = (!empty($row['in_time']) && $row['in_time'] !== '00:00:00') ? date('h:i A', strtotime($row['in_time'])) : '--';
                $out_formatted = (!empty($row['out_time']) && $row['out_time'] !== '00:00:00') ? date('h:i A', strtotime($row['out_time'])) : '--';
                
                $duration = '--';
                if ($in_formatted !== '--' && $out_formatted !== '--') {
                    $secs = strtotime("1970-01-01 " . $row['out_time'] . " UTC") - strtotime("1970-01-01 " . $row['in_time'] . " UTC");
                    if ($secs > 0) {
                        $h = intdiv($secs, 3600);
                        $m = intdiv($secs % 3600, 60);
                        $duration = ($h > 0 ? $h . 'h ' : '') . $m . 'm';
                    }
                }

                $source = 'Manual';
                if (!empty($row['qrcode_attendance'])) {
                    $source = 'QR Code';
                } elseif (!empty($row['biometric_attendence'])) {
                    $source = 'Biometric';
                }

                $status = !empty($row['att_type']) ? $row['att_type'] : 'Present';
                $status_lang = !empty($row['long_lang_name']) ? $row['long_lang_name'] : 'present';

                $result[] = array(
                    'date_ymd'     => $row['date'],
                    'in_raw'       => $in_formatted !== '--' ? substr($row['in_time'], 0, 5) : '',
                    'out_raw'      => $out_formatted !== '--' ? substr($row['out_time'], 0, 5) : '',
                    'date'         => date('d M Y', strtotime($row['date'])),
                    'day'          => date('D', strtotime($row['date'])),
                    'in_time'      => $in_formatted,
                    'out_time'     => $out_formatted,
                    'duration'     => $duration,
                    'status'       => $status,
                    'status_lang'  => $status_lang,
                    'source'       => $source,
                    'remark'       => isset($row['remark']) ? $row['remark'] : ''
                );
            } else {
                // Not recorded yet: Check if Holiday / Sunday, or Absent (for biometric staff) / Unmarked (for manual staff)
                $isOff = isset($offDays[$curDate]);
                if ($isOff) {
                    $status = 'Holiday';
                    $status_lang = 'holiday';
                } elseif ($isBioStaff) {
                    $status = 'Absent';
                    $status_lang = 'absent';
                } else {
                    $status = 'Unmarked';
                    $status_lang = 'unmarked';
                }

                $result[] = array(
                    'date_ymd'     => $curDate,
                    'in_raw'       => '',
                    'out_raw'      => '',
                    'date'         => date('d M Y', $t),
                    'day'          => date('D', $t),
                    'in_time'      => '--',
                    'out_time'     => '--',
                    'duration'     => '--',
                    'status'       => $status,
                    'status_lang'  => $status_lang,
                    'source'       => '--',
                    'remark'       => ''
                );
            }
        }

        return $result;
    }

}
