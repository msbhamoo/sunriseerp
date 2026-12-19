<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-building-o"></i> <?php echo $this->lang->line('hostel'); ?></h1>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="nav-tabs-custom theme-shadow">
                    <ul class="nav nav-tabs pull-right">
                        <li class="active"><a href="#tab_academic_year" data-toggle="tab">Academic Year Report</a></li>
                        <li><a href="<?php echo site_url('admin/hostelattendance/monthly_report'); ?>">Monthly Report</a></li>
                        <li><a href="<?php echo site_url('admin/hostelattendance/index'); ?>">Daily Attendance</a></li>
                        <li class="pull-left header"><i class="fa fa-calendar-check-o"></i> Select Criteria</li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab_academic_year">
                            <form action="<?php echo site_url('admin/hostelattendance/academic_year_report'); ?>" method="post" accept-charset="utf-8">
                                <div class="box-body">
                                    <?php echo $this->customlib->getCSRF(); ?>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line('session'); ?></label><small class="req"> *</small>
                                                <select id="session_id" name="session_id" class="form-control">
                                                    <?php foreach ($sessionlist as $sess) { ?>
                                                        <option value="<?php echo (int) $sess['id']; ?>" <?php if ((int) $session_id === (int) $sess['id']) echo 'selected'; ?>>
                                                            <?php echo html_escape($sess['session']); ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line('hostel'); ?></label>
                                                <select id="hostel_id" name="hostel_id" class="form-control">
                                                    <option value="all" <?php if ($hostel_id === 'all') echo 'selected'; ?>>All Hostels</option>
                                                    <?php foreach ($hostellist as $hostel) { ?>
                                                        <option value="<?php echo (int) $hostel['id']; ?>" <?php if ((string) $hostel_id === (string) $hostel['id']) echo 'selected'; ?>>
                                                            <?php echo html_escape($hostel['hostel_name']); ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Roll Call Type</label>
                                                <select id="roll_call_type" name="roll_call_type" class="form-control">
                                                    <option value="any" <?php if ($roll_call_type === 'any') echo 'selected'; ?>>Any (Morning or Evening)</option>
                                                    <option value="morning" <?php if ($roll_call_type === 'morning') echo 'selected'; ?>>Morning Only</option>
                                                    <option value="evening" <?php if ($roll_call_type === 'evening') echo 'selected'; ?>>Evening Only</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Count Days By</label>
                                                <select id="count_mode" name="count_mode" class="form-control">
                                                    <option value="present" <?php if ($count_mode === 'present') echo 'selected'; ?>>Present (P)</option>
                                                    <option value="present_late" <?php if ($count_mode === 'present_late') echo 'selected'; ?>>Present + Late (P, L)</option>
                                                    <option value="all_marked" <?php if ($count_mode === 'all_marked') echo 'selected'; ?>>All Marked (Except A &amp; H)</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-footer">
                                    <button type="submit" name="search" value="search" class="btn btn-primary btn-sm pull-right checkbox-toggle">
                                        <i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <?php if (isset($students)) { ?>
                    <div class="box box-info">
                        <div class="box-header with-border">
                            <h3 class="box-title">
                                <i class="fa fa-users"></i> Hostel Student Record Session <?php echo html_escape($session_name); ?>
                            </h3>
                        </div>
                        <div class="box-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover example">
                                    <thead>
                                        <tr>
                                            <th>SR No</th>
                                            <th>Name of Student</th>
                                            <th>Father's Name</th>
                                            <th>Phone No</th>
                                            <th>Class</th>
                                            <?php foreach ($academic_months as $am) { ?>
                                                <th class="text-center" style="background-color: #dff0d8; color: #3c763d;">
                                                    <?php echo html_escape($am['label']); ?>
                                                </th>
                                            <?php } ?>
                                            <th class="text-center" style="background-color: #d9edf7; color: #31708f;">T Day</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $column_totals = array();
                                        foreach ($academic_months as $am) {
                                            $column_totals[$am['key']] = 0;
                                        }
                                        $grand_total = 0;
                                        ?>
                                        <?php if (empty($students)) { ?>
                                            <tr>
                                                <td colspan="<?php echo 6 + count($academic_months); ?>" class="text-danger text-center">
                                                    No hostel students found for the selected criteria.
                                                </td>
                                            </tr>
                                        <?php } else { ?>
                                            <?php foreach ($students as $student) {
                                                $student_session_id = $student['student_session_id'];
                                                $full_name = trim($student['firstname'] . ' ' . $student['middlename'] . ' ' . $student['lastname']);
                                                $full_name = preg_replace('/\s+/', ' ', $full_name);

                                                $phones = array();
                                                if (!empty($student['mobileno'])) {
                                                    $phones[] = trim($student['mobileno']);
                                                }
                                                if (!empty($student['father_phone']) && !in_array(trim($student['father_phone']), $phones, true)) {
                                                    $phones[] = trim($student['father_phone']);
                                                }
                                                if (empty($phones) && !empty($student['guardian_phone'])) {
                                                    $phones[] = trim($student['guardian_phone']);
                                                }
                                                $phone_str = implode(' / ', $phones);

                                                $class_str = trim($student['class']);
                                                if (!empty($student['section'])) {
                                                    $class_str .= '/' . trim($student['section']);
                                                }

                                                $student_total = 0;
                                                ?>
                                                <tr>
                                                    <td><?php echo html_escape($student['admission_no']); ?></td>
                                                    <td><?php echo html_escape($full_name); ?></td>
                                                    <td><?php echo html_escape($student['father_name']); ?></td>
                                                    <td style="white-space: nowrap;"><?php echo html_escape($phone_str); ?></td>
                                                    <td style="white-space: nowrap;"><?php echo html_escape($class_str); ?></td>
                                                    <?php foreach ($academic_months as $am) {
                                                        $ym = $am['key'];
                                                        $days = isset($monthly_days[$student_session_id][$ym]) ? (int) $monthly_days[$student_session_id][$ym] : 0;
                                                        $student_total += $days;
                                                        $column_totals[$ym] += $days;
                                                        ?>
                                                        <td class="text-center"><?php echo $days; ?></td>
                                                    <?php } ?>
                                                    <?php $grand_total += $student_total; ?>
                                                    <td class="text-center" style="font-weight: bold; background: #f9fafb;"><?php echo $student_total; ?></td>
                                                </tr>
                                            <?php } ?>
                                        <?php } ?>
                                    </tbody>
                                    <?php if (!empty($students)) { ?>
                                        <tfoot>
                                            <tr style="font-weight: bold; background: #f5f5f5;">
                                                <td colspan="5" class="text-right">Total</td>
                                                <?php foreach ($academic_months as $am) { ?>
                                                    <td class="text-center"><?php echo $column_totals[$am['key']]; ?></td>
                                                <?php } ?>
                                                <td class="text-center"><?php echo $grand_total; ?></td>
                                            </tr>
                                        </tfoot>
                                    <?php } ?>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>
</div>
