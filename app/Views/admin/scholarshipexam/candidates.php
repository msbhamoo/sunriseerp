<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-users"></i> Candidate Registration & Roll Number Assignment</h1>
    </section>

    <section class="content">
        <?php echo $this->session->flashdata('msg'); ?>

        <div class="box box-primary" style="border-radius: 10px;">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-filter"></i> Select Exam & Registered Roster</h3>
            </div>
            <div class="box-body">
                <form action="<?php echo site_url('admin/scholarshipexam/candidates'); ?>" method="GET" class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Select Scholarship Exam *</label>
                            <select name="exam_id" class="form-control" onchange="this.form.submit()">
                                <?php if (!empty($exams)) {
                                    foreach ($exams as $e) { ?>
                                        <option value="<?php echo $e['id']; ?>" <?php echo ($selected_exam_id == $e['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($e['title']); ?> (<?php echo htmlspecialchars($e['exam_code']); ?>)
                                        </option>
                                    <?php }
                                } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Candidate Type</label>
                            <select name="candidate_type" class="form-control" onchange="this.form.submit()">
                                <option value="">All Candidates</option>
                                <option value="internal" <?php echo (isset($selected_candidate_type) && $selected_candidate_type == 'internal') ? 'selected' : ''; ?>>Internal Only</option>
                                <option value="external" <?php echo (isset($selected_candidate_type) && $selected_candidate_type == 'external') ? 'selected' : ''; ?>>External Only</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Filter Class</label>
                            <select name="class_id" class="form-control" onchange="this.form.submit()">
                                <option value="">All Classes</option>
                                <?php if (!empty($classList)) {
                                    foreach ($classList as $c) { ?>
                                        <option value="<?php echo $c['id']; ?>" <?php echo ($selected_class_id == $c['id']) ? 'selected' : ''; ?>>
                                            Class <?php echo htmlspecialchars($c['class']); ?>
                                        </option>
                                    <?php }
                                } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Search Candidate</label>
                            <input type="text" name="search" id="candidateSearchInput" class="form-control" value="<?php echo htmlspecialchars(isset($selected_search) ? $selected_search : ''); ?>" placeholder="Name, Roll No, Mobile, School...">
                        </div>
                    </div>
                    <div class="col-md-2" style="margin-top: 24px;">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Search</button>
                        <?php if (!empty($selected_search) || !empty($selected_class_id) || !empty($selected_candidate_type)) { ?>
                            <a href="<?php echo site_url('admin/scholarshipexam/candidates' . ($selected_exam_id ? '?exam_id=' . urlencode($selected_exam_id) : '')); ?>" class="btn btn-default" title="Clear Filters"><i class="fa fa-times"></i></a>
                        <?php } ?>
                    </div>
                </form>
            </div>
        </div>

        <?php if ($selected_exam_id && $selected_class_id && !empty($eligible_students)) { ?>
            <div class="box box-warning" style="border-radius: 10px;">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-user-plus"></i> Eligible Students for Candidate Registration</h3>
                </div>
                <form action="<?php echo site_url('admin/scholarshipexam/register_candidates'); ?>" method="POST">
                    <input type="hidden" name="exam_id" value="<?php echo $selected_exam_id; ?>">
                    <input type="hidden" name="schedule_id" value="<?php echo isset($schedules[0]['id']) ? $schedules[0]['id'] : ''; ?>">

                    <div class="box-body table-responsive">
                        <div class="row" style="margin-bottom: 12px;">
                            <div class="col-md-4">
                                <label>Roll Number Prefix Series</label>
                                <input type="text" name="roll_prefix" class="form-control input-sm" value="OLY26-" placeholder="e.g. OLY26-">
                            </div>
                            <div class="col-md-4">
                                <label>Filter Eligible Students</label>
                                <input type="text" id="eligibleStudentSearch" class="form-control input-sm" placeholder="Search by name, admission no, section..." onkeyup="filterEligibleStudents()">
                            </div>
                            <div class="col-md-4 text-right" style="margin-top: 22px;">
                                <button type="button" class="btn btn-xs btn-default" onclick="selectAllStudents(true)">Select All</button>
                                <button type="button" class="btn btn-xs btn-default" onclick="selectAllStudents(false)">Deselect All</button>
                            </div>
                        </div>

                        <table class="table table-striped table-bordered" id="eligibleStudentsTable">
                            <thead>
                                <tr>
                                    <th width="40">Select</th>
                                    <th>Admission No</th>
                                    <th>Student Name</th>
                                    <th>Class & Section</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($eligible_students as $st) { ?>
                                    <tr>
                                        <td>
                                            <?php if ($st['is_registered'] == 0) { ?>
                                                <input type="checkbox" name="student_session_ids[]" value="<?php echo $st['student_session_id']; ?>" class="std-check">
                                            <?php } else { ?>
                                                <i class="fa fa-check-circle text-success"></i>
                                            <?php } ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($st['admission_no']); ?></td>
                                        <td><strong><?php echo htmlspecialchars($st['firstname'] . ' ' . $st['lastname']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($st['class'] . ' - ' . $st['section']); ?></td>
                                        <td>
                                            <?php if ($st['is_registered'] == 1) { ?>
                                                <span class="label label-success">Registered (Roll: <?php echo htmlspecialchars($st['candidate_details']['roll_no']); ?>)</span>
                                            <?php } else { ?>
                                                <span class="label label-default">Not Enrolled</span>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="box-footer text-right">
                        <button type="submit" class="btn btn-success" style="border-radius: 6px;"><i class="fa fa-user-plus"></i> Register Selected Candidates & Auto-Generate Roll Series</button>
                    </div>
                </form>
            </div>
        <?php } ?>

        <style>
            #scholarshipCandidatesBox .box-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 8px;
                padding: 14px 18px;
            }
            #scholarshipCandidatesBox .box-header .box-title {
                margin: 0;
                font-size: 16px;
                font-weight: 600;
            }
            .candidate-toolbar {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
                padding: 10px 14px;
                margin-bottom: 14px;
                background: #f8fafc;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
            }
            .candidate-toolbar-group {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 6px;
            }
            .candidate-toolbar .btn {
                border-radius: 5px;
                font-weight: 500;
            }
            #registeredCandidatesTable th,
            #registeredCandidatesTable td {
                vertical-align: middle !important;
                font-size: 13px;
            }
            #registeredCandidatesTable .nowrap-cell {
                white-space: nowrap;
            }
            #registeredCandidatesTable .pin-wrap {
                display: inline-flex;
                align-items: center;
                gap: 4px;
                white-space: nowrap;
            }
            #registeredCandidatesTable .action-btns {
                display: inline-flex;
                align-items: center;
                gap: 4px;
                white-space: nowrap;
            }
            #registeredCandidatesTable .action-btns .btn {
                border-radius: 4px;
                padding: 3px 7px;
            }
        </style>

        <div id="scholarshipCandidatesBox" class="box box-info" style="border-radius: 10px;">
            <div class="box-header with-border">
                <h3 class="box-title">
                    <i class="fa fa-id-card-o"></i> Registered Candidates Roster
                    <span class="badge bg-aqua" style="margin-left: 8px;"><?php echo !empty($registered_candidates) ? count($registered_candidates) : 0; ?></span>
                </h3>
                <span class="text-muted" style="font-size: 12px;">Select checkboxes for bulk actions, or use row actions directly</span>
            </div>
            <div class="box-body">
                <div class="candidate-toolbar">
                    <div class="candidate-toolbar-group">
                        <button type="button" class="btn btn-success btn-sm" onclick="markSelectedAttendance('present')" title="Mark selected candidates as Present for the exam">
                            <i class="fa fa-check"></i> Mark Present <span class="selected-count-badge"></span>
                        </button>
                        <button type="button" class="btn btn-default btn-sm" onclick="markSelectedAttendance('absent')" title="Mark selected candidates as Absent">
                            <i class="fa fa-times text-danger"></i> Mark Absent
                        </button>
                        <button type="button" class="btn btn-info btn-sm" onclick="openBulkAdmitCards(false)" title="Print or preview admit cards for selected or filtered candidates">
                            <i class="fa fa-print"></i> Bulk Admit Cards
                        </button>
                        <button type="button" class="btn btn-primary btn-sm" onclick="openBulkAdmitCards(true)" title="Download bulk admit cards as PDF">
                            <i class="fa fa-download"></i> Admit Cards PDF
                        </button>
                    </div>
                    <div class="candidate-toolbar-group">
                        <button type="button" class="btn btn-warning btn-sm" onclick="$('#importOfflineModal').modal('show');" title="Import offline registrations from Excel (.xlsx) or CSV">
                            <i class="fa fa-upload"></i> Import Offline Excel / CSV
                        </button>
                        <button type="button" class="btn btn-success btn-sm" onclick="exportWhatsappCsv()" style="background-color: #16a34a; border-color: #15803d;" title="Export CSV with Phone, Father Name, Admit Card Link & WhatsApp Message">
                            <i class="fa fa-whatsapp"></i> WhatsApp CSV
                        </button>
                        <button type="button" class="btn btn-success btn-sm" onclick="exportCandidatesRoster('excel')" title="Export table to Excel">
                            <i class="fa fa-file-excel-o"></i> Excel
                        </button>
                        <button type="button" class="btn btn-danger btn-sm" onclick="exportCandidatesRoster('pdf')" title="Export table to PDF">
                            <i class="fa fa-file-pdf-o"></i> PDF
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                <table id="registeredCandidatesTable" class="table table-striped table-bordered table-hover example" data-export-title="Registered Scholarship Candidates">
                    <thead>
                        <tr style="background: #f8fafc;">
                            <th width="30" class="noExport text-center"><input type="checkbox" id="selectAllAdmitCards" title="Select All"></th>
                            <th>Roll Number</th>
                            <th>Password PIN</th>
                            <th>Student Name & Type</th>
                            <th>Father Name</th>
                            <th>Class / School</th>
                            <th>Mobile / Contact</th>
                            <th>Registration Date</th>
                            <th>Payment</th>
                            <th>Attendance</th>
                            <th class="text-right noExport">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($registered_candidates)) {
                            foreach ($registered_candidates as $cand) { ?>
                                <tr>
                                    <td class="text-center"><input type="checkbox" class="admit-check" value="<?php echo $cand['id']; ?>"></td>
                                    <td class="nowrap-cell"><strong class="text-primary"><?php echo htmlspecialchars($cand['roll_no']); ?></strong></td>
                                    <td class="nowrap-cell">
                                        <span class="pin-wrap">
                                            <span class="label label-warning" style="font-size: 12px; font-weight: bold; letter-spacing: 1px;">
                                                <?php echo !empty($cand['password_pin']) ? htmlspecialchars($cand['password_pin']) : 'N/A'; ?>
                                            </span>
                                            <button type="button" class="btn btn-xs btn-default" title="Reset PIN" onclick="openResetPinModal(<?php echo $cand['id']; ?>, '<?php echo htmlspecialchars($cand['roll_no']); ?>', '<?php echo htmlspecialchars($cand['firstname']); ?>')" style="border-radius: 3px; padding: 2px 5px;">
                                                <i class="fa fa-key text-warning"></i>
                                            </button>
                                        </span>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($cand['firstname'] . ' ' . $cand['lastname']); ?></strong>
                                        <?php if (isset($cand['is_external']) && $cand['is_external'] == 1) { ?>
                                            <span class="label label-warning" style="font-size: 10px; margin-left: 4px;">EXT</span>
                                        <?php } else { ?>
                                            <span class="label label-info" style="font-size: 10px; margin-left: 4px;">INT</span>
                                        <?php } ?>
                                    </td>
                                    <td><?php echo htmlspecialchars(!empty($cand['father_name']) ? $cand['father_name'] : '-'); ?></td>
                                    <td><?php echo htmlspecialchars($cand['class']); ?></td>
                                    <td class="nowrap-cell"><small><i class="fa fa-phone text-muted"></i> <?php echo htmlspecialchars(!empty($cand['guardian_phone']) ? $cand['guardian_phone'] : (!empty($cand['external_mobile']) ? $cand['external_mobile'] : '-')); ?></small></td>
                                    <td class="nowrap-cell"><small><?php echo date('d M Y', strtotime($cand['registration_date'])); ?></small></td>
                                    <td class="nowrap-cell">
                                        <?php echo ($cand['payment_status'] == 'paid') ? '<span class="label label-success">Paid</span>' : '<span class="label label-default">Free</span>'; ?>
                                    </td>
                                    <?php
                                    $att = !empty($cand['attendance_status']) ? $cand['attendance_status'] : 'pending';
                                    $att_label_class = ($att === 'present') ? 'label-success' : (($att === 'absent') ? 'label-danger' : 'label-default');
                                    ?>
                                    <td id="att-cell-<?php echo $cand['id']; ?>" class="nowrap-cell">
                                        <span class="label <?php echo $att_label_class; ?>"><?php echo ucfirst($att); ?></span>
                                    </td>
                                    <td class="text-right nowrap-cell">
                                        <div class="action-btns">
                                        <?php if ($att !== 'present') { ?>
                                            <button type="button" class="btn btn-xs btn-success btn-mark-att" data-id="<?php echo $cand['id']; ?>" onclick="markCandidateAttendance([<?php echo $cand['id']; ?>], 'present')" title="Mark Present for Exam">
                                                <i class="fa fa-check"></i> Present
                                            </button>
                                        <?php } else { ?>
                                            <button type="button" class="btn btn-xs btn-default btn-mark-att" data-id="<?php echo $cand['id']; ?>" onclick="markCandidateAttendance([<?php echo $cand['id']; ?>], 'absent')" title="Mark Absent">
                                                <i class="fa fa-times text-danger"></i> Absent
                                            </button>
                                        <?php } ?>
                                        <?php
                                        $wa_raw_phone = !empty($cand['guardian_phone']) ? $cand['guardian_phone'] : (!empty($cand['external_mobile']) ? $cand['external_mobile'] : '');
                                        $wa_digits = preg_replace('/\D+/', '', (string) $wa_raw_phone);
                                        if (strlen($wa_digits) === 10) {
                                            $wa_digits = '91' . $wa_digits;
                                        }
                                        $wa_name = ucwords(strtolower(trim(($cand['firstname'] ?? '') . ' ' . ($cand['lastname'] ?? ''))));
                                        $wa_link = site_url('scholarshipregister/check_status?roll_no=' . urlencode($cand['roll_no']));
                                        $wa_dt = !empty($cand['exam_date']) ? date('d-M-Y (l) \a\t h:i A', strtotime($cand['exam_date'])) : '';
                                        $wa_text = "Dear Parent/Student,\nYour Admit Card is ready.\nName: {$wa_name}\nRoll No: {$cand['roll_no']}\n" . ($wa_dt ? "Exam Date & Time: {$wa_dt}\n" : '') . "Download Admit Card: {$wa_link}";
                                        if ($wa_digits !== '') { ?>
                                            <a href="https://wa.me/<?php echo htmlspecialchars($wa_digits); ?>?text=<?php echo rawurlencode($wa_text); ?>" target="_blank" class="btn btn-xs btn-success" style="background-color: #16a34a; border-color: #15803d;" title="Send Admit Card Link on WhatsApp">
                                                <i class="fa fa-whatsapp"></i>
                                            </a>
                                        <?php } ?>
                                        <button type="button" class="btn btn-xs btn-primary" title="View & Edit Candidate Profile" onclick="openProfileModal(<?php echo $cand['id']; ?>)">
                                            <i class="fa fa-user"></i>
                                        </button>
                                        <a href="<?php echo site_url('admin/scholarshipexam/admitcard/' . $cand['id']); ?>" target="_blank" class="btn btn-xs btn-info" title="Print Admit Card">
                                            <i class="fa fa-print"></i>
                                        </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php }
                        } ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal 1: Reset 4-Digit Password PIN -->
<div class="modal fade" id="resetPinModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header" style="background: #f8fafc; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><i class="fa fa-key text-warning"></i> Reset Password PIN</h4>
            </div>
            <form action="<?php echo site_url('admin/scholarshipexam/reset_candidate_pin'); ?>" method="POST">
                <input type="hidden" name="candidate_id" id="pin_candidate_id">
                <input type="hidden" name="exam_id" value="<?php echo htmlspecialchars($selected_exam_id); ?>">
                <div class="modal-body">
                    <p style="font-size: 13px;">Candidate: <strong id="pin_candidate_name"></strong> (<span id="pin_candidate_roll"></span>)</p>
                    <div class="form-group">
                        <label>New 4-Digit PIN <span class="text-danger">*</span></label>
                        <input type="text" name="new_pin" id="new_pin_input" class="form-control text-center" maxlength="4" pattern="\d{4}" placeholder="e.g. 1234" style="font-size: 20px; font-weight: bold; letter-spacing: 6px;" required>
                        <p class="help-block"><small>Enter exactly 4 digits. Candidate will use this to sign in to their portal.</small></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning"><i class="fa fa-check"></i> Save New PIN</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal 2: View & Update Candidate Profile -->
<div class="modal fade" id="profileModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header" style="background: #0f1d38; color: #fff; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                <button type="button" class="close" data-dismiss="modal" style="color: #fff; opacity: 0.9;">&times;</button>
                <h4 class="modal-title"><i class="fa fa-user-circle"></i> Candidate Profile Details & Update</h4>
            </div>
            <form action="<?php echo site_url('admin/scholarshipexam/update_candidate_profile'); ?>" method="POST">
                <input type="hidden" name="candidate_id" id="prof_candidate_id">
                <input type="hidden" name="exam_id" value="<?php echo htmlspecialchars($selected_exam_id); ?>">
                <div class="modal-body">
                    <!-- Top Summary Card -->
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 18px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
                        <div>
                            <span class="text-muted" style="font-size: 12px;">Roll Number:</span>
                            <strong id="prof_roll_no" style="font-size: 16px; color: #1e40af; margin-left: 5px;"></strong>
                        </div>
                        <div>
                            <span class="text-muted" style="font-size: 12px;">Admit Card:</span>
                            <code id="prof_admit_card_no"></code>
                        </div>
                        <div>
                            <span class="text-muted" style="font-size: 12px;">Exam:</span>
                            <span id="prof_exam_title" style="font-weight: 600;"></span>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Candidate Name <span class="text-danger">*</span></label>
                                <input type="text" name="candidate_name" id="prof_candidate_name" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Registered Class <span class="text-danger">*</span></label>
                                <select name="class_id" id="prof_class_id" class="form-control" required>
                                    <option value="">-- Select Class --</option>
                                    <?php foreach ($classList as $cls) { ?>
                                        <option value="<?php echo $cls['id']; ?>">Class <?php echo htmlspecialchars($cls['class']); ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Father's Name</label>
                                <input type="text" name="father_name" id="prof_father_name" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Mother's Name</label>
                                <input type="text" name="mother_name" id="prof_mother_name" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Mobile Number <span class="text-danger">*</span></label>
                                <input type="text" name="mobile" id="prof_mobile" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" name="email" id="prof_email" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Candidate 4-Digit PIN</label>
                                <input type="text" name="password_pin" id="prof_pin" class="form-control text-center" maxlength="4" pattern="\d{4}" style="font-weight: bold; letter-spacing: 3px;">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>School Name</label>
                                <input type="text" name="school_name" id="prof_school_name" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Date of Birth</label>
                                <input type="date" name="dob" id="prof_dob" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Gender</label>
                                <select name="gender" id="prof_gender" class="form-control">
                                    <option value="">Select</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Category</label>
                                <select name="category" id="prof_category" class="form-control">
                                    <option value="General">General</option>
                                    <option value="OBC">OBC</option>
                                    <option value="SC">SC</option>
                                    <option value="ST">ST</option>
                                    <option value="SBC">SBC</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>City / District</label>
                                <input type="text" name="city" id="prof_city" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Village / Town</label>
                                <input type="text" name="village" id="prof_village" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Residential Address</label>
                        <textarea name="address" id="prof_address" class="form-control" rows="2"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Payment Status</label>
                                <select name="payment_status" id="prof_payment_status" class="form-control">
                                    <option value="free">Free</option>
                                    <option value="paid">Paid</option>
                                    <option value="unpaid">Unpaid</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Update Profile Details</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function selectAllStudents(flag) {
    $('.std-check:visible').prop('checked', flag);
}

function filterEligibleStudents() {
    var query = ($('#eligibleStudentSearch').val() || '').toLowerCase().trim();
    $('#eligibleStudentsTable tbody tr').each(function() {
        var text = $(this).text().toLowerCase();
        $(this).toggle(query === '' || text.indexOf(query) !== -1);
    });
}

function exportCandidatesRoster(type) {
    if ($.fn.DataTable && $.fn.DataTable.isDataTable('#registeredCandidatesTable')) {
        var dt = $('#registeredCandidatesTable').DataTable();
        var selector = (type === 'pdf') ? '.buttons-pdf' : '.buttons-excel';
        dt.button(selector).trigger();
    } else {
        window.print();
    }
}

function openResetPinModal(candidateId, rollNo, name) {
    $('#pin_candidate_id').val(candidateId);
    $('#pin_candidate_roll').text(rollNo);
    $('#pin_candidate_name').text(name);
    $('#new_pin_input').val('');
    $('#resetPinModal').modal('show');
}

function openProfileModal(candidateId) {
    $.ajax({
        url: '<?php echo site_url("admin/scholarshipexam/get_candidate_details/"); ?>' + candidateId,
        type: 'GET',
        dataType: 'json',
        success: function(c) {
            if (c) {
                $('#prof_candidate_id').val(c.id);
                $('#prof_roll_no').text(c.roll_no || '');
                $('#prof_admit_card_no').text(c.admit_card_no || '');
                $('#prof_exam_title').text(c.exam_title || '');

                $('#prof_candidate_name').val(c.external_candidate_name || c.firstname || '');
                $('#prof_father_name').val(c.external_father_name || c.father_name || '');
                $('#prof_mother_name').val(c.external_mother_name || c.mother_name || '');
                $('#prof_mobile').val(c.external_mobile || c.guardian_phone || '');
                $('#prof_email').val(c.external_email || '');
                $('#prof_pin').val(c.password_pin || '');
                $('#prof_school_name').val(c.external_school_name || '');
                $('#prof_dob').val(c.external_dob || c.dob || '');
                $('#prof_gender').val(c.external_gender || c.gender || '');
                $('#prof_category').val(c.external_category || 'General');
                $('#prof_city').val(c.external_city || '');
                $('#prof_village').val(c.external_village || '');
                $('#prof_address').val(c.external_address || '');
                $('#prof_payment_status').val(c.payment_status || 'free');

                if (c.external_class_id) {
                    $('#prof_class_id').val(c.external_class_id);
                }

                $('#profileModal').modal('show');
            }
        },
        error: function() {
            alert('Could not fetch candidate details. Please try again.');
        }
    });
}

$(document).on('change', '#selectAllAdmitCards', function() {
    $('.admit-check').prop('checked', this.checked);
    updateSelectedCountBadge();
});

$(document).on('change', '.admit-check', function() {
    updateSelectedCountBadge();
});

function updateSelectedCountBadge() {
    var cnt = $('.admit-check:checked').length;
    $('.selected-count-badge').text(cnt > 0 ? '(' + cnt + ')' : '');
}

function buildBulkCandidateParams() {
    var selectedIds = [];
    $('.admit-check:checked').each(function() {
        selectedIds.push($(this).val());
    });

    var params = [];
    if (selectedIds.length > 0) {
        params.push('candidate_ids=' + encodeURIComponent(selectedIds.join(',')));
    } else {
        var examId = <?php echo json_encode((string) ($selected_exam_id ?? '')); ?>;
        var classId = <?php echo json_encode((string) ($selected_class_id ?? '')); ?>;
        var candidateType = <?php echo json_encode((string) ($selected_candidate_type ?? '')); ?>;
        var search = <?php echo json_encode((string) ($selected_search ?? '')); ?>;
        if (!examId) {
            alert('Please select an exam or check at least one candidate.');
            return null;
        }
        params.push('exam_id=' + encodeURIComponent(examId));
        if (classId) params.push('class_id=' + encodeURIComponent(classId));
        if (candidateType) params.push('candidate_type=' + encodeURIComponent(candidateType));
        if (search) params.push('search=' + encodeURIComponent(search));
    }
    return params;
}

function openBulkAdmitCards(downloadPdf) {
    var params = buildBulkCandidateParams();
    if (!params) return;
    if (downloadPdf) {
        params.push('download=1');
    }
    var url = '<?php echo site_url("admin/scholarshipexam/bulk_admitcards"); ?>?' + params.join('&');
    window.open(url, '_blank');
}

function exportWhatsappCsv() {
    var params = buildBulkCandidateParams();
    if (!params) return;
    window.location.href = '<?php echo site_url("admin/scholarshipexam/export_whatsapp_csv"); ?>?' + params.join('&');
}

function markSelectedAttendance(status) {
    var selectedIds = [];
    $('.admit-check:checked').each(function() {
        selectedIds.push($(this).val());
    });
    if (selectedIds.length === 0) {
        alert('Please select at least one candidate.');
        return;
    }
    markCandidateAttendance(selectedIds, status || 'present');
}

function markCandidateAttendance(candidateIds, status) {
    $.ajax({
        url: '<?php echo site_url("admin/scholarshipexam/mark_attendance"); ?>',
        type: 'POST',
        data: {
            candidate_ids: candidateIds,
            attendance_status: status
        },
        dataType: 'json',
        success: function(res) {
            if (res && res.status === 'success') {
                var dt = ($.fn.DataTable && $.fn.DataTable.isDataTable('#registeredCandidatesTable'))
                    ? $('#registeredCandidatesTable').DataTable()
                    : null;

                var labelClass = (status === 'present') ? 'label-success' : ((status === 'absent') ? 'label-danger' : 'label-default');
                var labelText = status.charAt(0).toUpperCase() + status.slice(1);

                $.each(res.updated_ids || candidateIds, function(_, id) {
                    var $cell = $('#att-cell-' + id);
                    $cell.html('<span class="label ' + labelClass + '">' + labelText + '</span>');
                    if (dt && $cell.length) {
                        dt.cell($cell[0]).invalidate('dom');
                    }

                    var $btn = $('.btn-mark-att[data-id="' + id + '"]');
                    if ($btn.length) {
                        if (status === 'present') {
                            $btn.removeClass('btn-success').addClass('btn-default')
                                .attr('title', 'Mark Absent')
                                .attr('onclick', 'markCandidateAttendance([' + id + '], \'absent\')')
                                .html('<i class="fa fa-times text-danger"></i> Absent');
                        } else {
                            $btn.removeClass('btn-default').addClass('btn-success')
                                .attr('title', 'Mark Present for Exam')
                                .attr('onclick', 'markCandidateAttendance([' + id + '], \'present\')')
                                .html('<i class="fa fa-check"></i> Present');
                        }
                    }
                });

                if (typeof successMsg === 'function') {
                    successMsg(res.message);
                }
            } else {
                alert((res && res.message) ? res.message : 'Failed to update attendance.');
            }
        },
        error: function() {
            alert('Failed to update attendance. Please try again.');
        }
    });
}
</script>

<!-- Import Offline Registrations Modal -->
<div class="modal fade" id="importOfflineModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="<?php echo site_url('admin/scholarshipexam/import_candidates'); ?>" method="POST" enctype="multipart/form-data">
            <div class="modal-content" style="border-radius: 10px;">
                <div class="modal-header" style="background: #f59e0b; color: #fff; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                    <button type="button" class="close" data-dismiss="modal" style="color: #fff;">&times;</button>
                    <h4 class="modal-title"><i class="fa fa-upload"></i> Import Offline Registrations (Excel / CSV)</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Target Scholarship Exam *</label>
                        <select name="exam_id" class="form-control" required>
                            <?php if (!empty($exams)) {
                                foreach ($exams as $e) { ?>
                                    <option value="<?php echo $e['id']; ?>" <?php echo ($selected_exam_id == $e['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($e['title']); ?> (<?php echo htmlspecialchars($e['exam_code']); ?>)
                                    </option>
                                <?php }
                            } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Default District (Optional — used if file has no District column)</label>
                        <select name="default_district" class="form-control">
                            <option value="">-- Leave Blank --</option>
                            <option value="Jodhpur">Jodhpur</option>
                            <option value="Barmer">Barmer</option>
                            <option value="Sikar">Sikar</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Select Excel (.xlsx) or CSV File *</label>
                        <input type="file" name="import_file" class="form-control" accept=".xlsx,.csv" required>
                        <p class="help-block" style="margin-top: 6px;">
                            Supported columns: <code>ROLL NO.</code>, <code>STUDENT NAME</code>, <code>FATHERS NAME</code>, <code>CONTECT NO</code>, <code>CLASS</code> (e.g. IX, VII, XI SCI. PCB), <code>VILLAGE</code>, <code>SCHOOL NAME</code>.
                        </p>
                    </div>
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" name="prefix_on_conflict" value="1" checked>
                            If a Roll No. already exists in another exam, prefix it with this exam's Roll Series automatically
                        </label>
                    </div>
                    <div style="margin-top: 10px;">
                        <a href="<?php echo site_url('admin/scholarshipexam/download_import_sample'); ?>" class="btn btn-xs btn-default">
                            <i class="fa fa-download"></i> Download Sample CSV
                        </a>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning"><i class="fa fa-upload"></i> Import Candidates</button>
                </div>
            </div>
        </form>
    </div>
</div>
