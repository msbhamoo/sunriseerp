<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-cogs"></i> Scholarship & Olympiad Exams Setup</h1>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary" style="border-radius: 10px;">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-list"></i> Managed Scholarship & Olympiad Exams</h3>
                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-primary btn-sm" onclick="openAddExamModal()" style="border-radius: 6px;"><i class="fa fa-plus"></i> Create New Exam</button>
                        </div>
                    </div>

                    <!-- Quick Notice Box -->
                    <div style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 12px 20px;">
                        <span class="text-muted"><i class="fa fa-info-circle text-primary"></i> <strong>Sunrise Scholarship Cum Admission Test:</strong> Configure official exam dates, eligibility (Classes 5th - 11th), OMR / CBT modes, fee concessions, and print official notifications/brochures for candidates & parents.</span>
                    </div>

                    <div class="box-body table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr style="background: #f8fafc;">
                                    <th>Code</th>
                                    <th>Exam Title</th>
                                    <th>Mode</th>
                                    <th>Fee</th>
                                    <th>Class Schedules</th>
                                    <th>Quick Control Toggles</th>
                                    <th>Public Direct Form</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($exams)) {
                                    foreach ($exams as $e) { ?>
                                        <tr>
                                            <td><span class="label label-primary"><?php echo htmlspecialchars($e['exam_code']); ?></span></td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($e['title']); ?></strong>
                                                <br><small class="text-muted"><?php echo htmlspecialchars($e['exam_category']); ?></small>
                                            </td>
                                            <td>
                                                <?php echo ($e['exam_mode'] == 'online') ? '<span class="label label-info">Online CBT</span>' : '<span class="label label-warning">Offline OMR</span>'; ?>
                                            </td>
                                            <td>
                                                <?php echo ($e['is_paid'] == 1) ? '<strong class="text-danger">Paid ($' . number_format($e['registration_fee'], 2) . ')</strong>' : '<span class="text-success">Free</span>'; ?>
                                            </td>
                                            <td>
                                                <?php if (!empty($e['schedules'])) {
                                                    foreach ($e['schedules'] as $s) { ?>
                                                        <span class="label label-default" style="display:inline-block; margin-bottom: 4px; padding: 6px 10px; font-size: 12px; text-align: left; background: #e2e8f0; color: #1e293b; border: 1px solid #cbd5e1;">
                                                            <strong><?php echo htmlspecialchars($s['phase_name']); ?></strong>: Class (<?php echo htmlspecialchars($s['class_names_str']); ?>) | Exam: <?php echo $s['exam_date'] ? date('d M Y h:i A', strtotime($s['exam_date'])) : 'TBA'; ?>
                                                        </span><br>
                                                    <?php }
                                                } else { ?>
                                                    <span class="text-muted">No schedule attached</span>
                                                <?php } ?>
                                            </td>
                                            <td>
                                                <!-- Exam Status Toggle -->
                                                <?php if ($e['status'] == 1) { ?>
                                                    <a href="<?php echo site_url('admin/scholarshipexam/toggle_exam_status/' . $e['id']); ?>" class="btn btn-xs btn-success" title="Click to Deactivate"><i class="fa fa-toggle-on"></i> Active</a>
                                                <?php } else { ?>
                                                    <a href="<?php echo site_url('admin/scholarshipexam/toggle_exam_status/' . $e['id']); ?>" class="btn btn-xs btn-default" title="Click to Activate"><i class="fa fa-toggle-off"></i> Inactive</a>
                                                <?php } ?>

                                                <!-- Registration Open / Stop Toggle -->
                                                <?php if (isset($e['registration_status']) && $e['registration_status'] == 0) { ?>
                                                    <a href="<?php echo site_url('admin/scholarshipexam/toggle_registration_status/' . $e['id']); ?>" class="btn btn-xs btn-warning" title="Click to Re-open Registrations"><i class="fa fa-ban"></i> Reg Stopped <?php echo !empty($e['registration_stopped_at']) ? '(' . date('d M h:i A', strtotime($e['registration_stopped_at'])) . ')' : ''; ?></a>
                                                <?php } else { ?>
                                                    <a href="<?php echo site_url('admin/scholarshipexam/toggle_registration_status/' . $e['id']); ?>" class="btn btn-xs btn-primary" title="Click to Stop Registrations"><i class="fa fa-check-circle"></i> Reg Open</a>
                                                <?php } ?>

                                                <!-- Admit Card Release Toggle -->
                                                <?php if (isset($e['admit_card_status']) && $e['admit_card_status'] == 1) { ?>
                                                    <a href="<?php echo site_url('admin/scholarshipexam/toggle_admit_card_status/' . $e['id']); ?>" class="btn btn-xs btn-info" title="Click to Un-release Admit Cards"><i class="fa fa-id-card"></i> Admit Cards Released <?php echo !empty($e['admit_card_released_at']) ? '(' . date('d M h:i A', strtotime($e['admit_card_released_at'])) . ')' : ''; ?></a>
                                                <?php } else { ?>
                                                    <a href="<?php echo site_url('admin/scholarshipexam/toggle_admit_card_status/' . $e['id']); ?>" class="btn btn-xs btn-default" title="Click to Release Admit Cards"><i class="fa fa-id-card-o"></i> Release Admit Cards</a>
                                                <?php } ?>

                                                <!-- Result Release Toggle -->
                                                <?php if (isset($e['result_status_published']) && $e['result_status_published'] == 1) { ?>
                                                    <a href="<?php echo site_url('admin/scholarshipexam/toggle_result_status/' . $e['id']); ?>" class="btn btn-xs bg-purple" title="Click to Un-release Results"><i class="fa fa-award"></i> Results Released <?php echo !empty($e['result_released_at']) ? '(' . date('d M h:i A', strtotime($e['result_released_at'])) . ')' : ''; ?></a>
                                                <?php } else { ?>
                                                    <a href="<?php echo site_url('admin/scholarshipexam/toggle_result_status/' . $e['id']); ?>" class="btn btn-xs btn-default" title="Click to Release Results"><i class="fa fa-trophy"></i> Release Results</a>
                                                <?php } ?>
                                            </td>
                                            <td>
                                                <?php $direct_url = site_url('scholarshipregister/apply/' . urlencode($e['exam_code'])); ?>
                                                <a href="<?php echo $direct_url; ?>" target="_blank" class="btn btn-xs btn-info" title="Open Direct Registration Form"><i class="fa fa-external-link"></i> Direct Public Form</a>
                                                <a href="<?php echo site_url('admin/scholarshipexam/brochure/' . $e['id']); ?>" target="_blank" class="btn btn-xs bg-navy" title="View Official Notification & Brochure" style="margin-top: 4px; display:inline-block;"><i class="fa fa-file-text-o"></i> View Brochure</a>
                                            </td>
                                            <td class="text-right">
                                                <a href="<?php echo site_url('admin/scholarshipexam/brochure/' . $e['id']); ?>" target="_blank" class="btn btn-xs btn-default" title="Print Information Brochure"><i class="fa fa-print"></i> Brochure</a>
                                                <button type="button" class="btn btn-xs btn-info" onclick="cloneExam(<?php echo $e['id']; ?>)" title="Clone Exam &amp; Create New"><i class="fa fa-copy"></i> Clone</button>
                                                <button type="button" class="btn btn-xs btn-primary" onclick="editExam(<?php echo $e['id']; ?>)"><i class="fa fa-pencil"></i> Edit</button>
                                                <a href="<?php echo site_url('admin/scholarshipexam/delete_exam/' . $e['id']); ?>" class="btn btn-xs btn-danger" onclick="return confirm('Are you sure you want to delete this exam? All candidate registrations will be removed.');"><i class="fa fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php }
                                } else { ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">No exams configured yet. Click "Create New Exam" above.</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Create / Edit Exam -->
<div class="modal fade" id="examModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <form id="examForm" action="<?php echo site_url('admin/scholarshipexam/save_exam'); ?>" method="POST">
            <div class="modal-content" style="border-radius: 12px;">
                <div class="modal-header" style="background: #3b82f6; color: #fff; border-top-left-radius: 12px; border-top-right-radius: 12px;">
                    <button type="button" class="close" data-dismiss="modal" style="color: #fff;">&times;</button>
                    <h4 class="modal-title" id="modalTitle"><i class="fa fa-trophy"></i> Manage Scholarship / Olympiad Exam</h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="exam_id">
                    <input type="hidden" name="clone_from_id" id="clone_from_id">
                    <div id="cloneOptionsBox" class="alert alert-info" style="display: none; border-radius: 8px; margin-bottom: 15px;">
                        <h4 style="margin-top: 0;"><i class="fa fa-copy"></i> Cloning Exam</h4>
                        <p class="small" style="margin-bottom: 8px;">Update the exam details or dates below. A brand-new exam will be created while preserving the original exam and all its registered candidates.</p>
                        <div class="checkbox" style="margin: 4px 0;">
                            <label>
                                <input type="checkbox" name="keep_same_url" id="keep_same_url" value="1" checked>
                                <strong>Keep existing public URL</strong> (make this new exam active &amp; point <code>/ssat</code> and the direct link to it)
                            </label>
                        </div>
                        <div class="checkbox" style="margin: 4px 0;">
                            <label>
                                <input type="checkbox" name="clone_questions" id="clone_questions" value="1" checked>
                                Also copy attached questions from the original exam
                            </label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Exam Title *</label>
                                <input type="text" name="title" id="title" class="form-control" placeholder="e.g. National Math Olympiad 2026" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Exam Code *</label>
                                <input type="text" name="exam_code" id="exam_code" class="form-control" placeholder="e.g. NMO-2026" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Category</label>
                                <input type="text" name="exam_category" id="exam_category" class="form-control" placeholder="e.g. Science / Math / Merit">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Exam Mode *</label>
                                <select name="exam_mode" id="exam_mode" class="form-control">
                                    <option value="offline">Offline (OMR / Answer Sheet)</option>
                                    <option value="online">Online (Computer-Based Test)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Roll Number Series Prefix *</label>
                                <input type="text" name="roll_no_prefix" id="roll_no_prefix" class="form-control" value="OLY26-" placeholder="e.g. OLY26- or SCH-" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Fee Option</label>
                                <select name="is_paid" id="is_paid" class="form-control" onchange="toggleFeeInput(this.value)">
                                    <option value="0">Free</option>
                                    <option value="1">Paid</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2" id="fee_box" style="display: none;">
                            <div class="form-group">
                                <label>Fee Amount ($)</label>
                                <input type="number" step="0.01" name="registration_fee" id="registration_fee" class="form-control" placeholder="0.00">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Exam Center / Venue</label>
                                <input type="text" name="exam_center" id="exam_center" class="form-control" value="Main School Campus Auditorium">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Exam Instructions</label>
                                <input type="text" name="instructions" id="instructions" class="form-control" placeholder="e.g. Bring Admit Card and Blue Pen. No calculators allowed.">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Eligibility & Awards / Full Description</label>
                                <textarea name="description" id="description" class="form-control" rows="3" placeholder="Eligibility, syllabus breakdown, awards, WhatsApp contact, etc."></textarea>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <h4><i class="fa fa-calendar"></i> Phased Class Schedules & Multi-Phase Dates</h4>
                    <p class="text-muted small">Specify phase dates, registration start/close, admit card release, exam date, result, and award ceremony date per Class.</p>
                    <style>
                        #examModal .select2-container--default .select2-selection--multiple {
                            min-height: 34px;
                            border: 1px solid #d2d6de;
                            border-radius: 4px;
                        }
                        #examModal .select2-container--default .select2-selection--multiple .select2-selection__choice {
                            background-color: #3b82f6 !important;
                            border: 1px solid #2563eb !important;
                            color: #ffffff !important;
                            padding: 2px 8px !important;
                            margin-top: 4px !important;
                            font-size: 12px !important;
                            font-weight: 600 !important;
                            border-radius: 4px !important;
                        }
                        #examModal .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
                            color: #ffffff !important;
                            margin-right: 5px !important;
                        }
                        #examModal .select2-container--default .select2-selection--multiple .select2-search__field {
                            color: #1e293b !important;
                        }
                    </style>

                    <div id="scheduleContainer">
                        <div class="schedule-row panel panel-default" style="padding: 12px; margin-bottom: 10px; position: relative;">
                            <div class="text-right" style="margin-bottom: 6px;">
                                <button type="button" class="btn btn-xs btn-danger btn-remove-schedule" onclick="removeScheduleRow(this)" title="Remove this phase">
                                    <i class="fa fa-times"></i> Remove Phase
                                </button>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <label>Phase Name</label>
                                    <input type="text" name="phase_name[]" class="form-control input-sm phase-name" value="Phase 1">
                                </div>
                                <div class="col-md-3">
                                    <label>Target Classes (Multi-Select) *</label>
                                    <select name="class_ids[0][]" class="form-control select2 class-select" multiple="multiple" style="width: 100%;" required>
                                        <?php foreach ($classList as $c) { ?>
                                            <option value="<?php echo $c['id']; ?>"><?php echo $c['class']; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label>Registration Start</label>
                                    <input type="date" name="registration_start_date[]" class="form-control input-sm reg-start">
                                </div>
                                <div class="col-md-3">
                                    <label>Registration Close</label>
                                    <input type="date" name="registration_close_date[]" class="form-control input-sm reg-close">
                                </div>
                            </div>

                            <div class="row" style="margin-top: 8px;">
                                <div class="col-md-3">
                                    <label>Admit Card Release Date</label>
                                    <input type="date" name="admit_card_release_date[]" class="form-control input-sm admit-release">
                                </div>
                                <div class="col-md-3">
                                    <label>Exam Date & Time</label>
                                    <input type="datetime-local" name="exam_date[]" class="form-control input-sm exam-date">
                                </div>
                                <div class="col-md-2">
                                    <label>Duration (Mins)</label>
                                    <input type="number" name="duration_minutes[]" class="form-control input-sm duration-mins" value="60">
                                </div>
                                <div class="col-md-2">
                                    <label>Total Marks</label>
                                    <input type="number" step="0.01" name="total_marks[]" class="form-control input-sm total-marks" value="100">
                                </div>
                                <div class="col-md-2">
                                    <label>Pass Marks</label>
                                    <input type="number" step="0.01" name="passing_marks[]" class="form-control input-sm pass-marks" value="40">
                                </div>
                            </div>

                            <div class="row" style="margin-top: 8px;">
                                <div class="col-md-3">
                                    <label>Result Date</label>
                                    <input type="date" name="result_date[]" class="form-control input-sm result-date">
                                </div>
                                <div class="col-md-3">
                                    <label>Award Ceremony Date</label>
                                    <input type="date" name="award_ceremony_date[]" class="form-control input-sm award-date">
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-default btn-sm" onclick="addScheduleRow()"><i class="fa fa-plus-circle"></i> Add Another Class Phase Schedule</button>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveBtn"><i class="fa fa-check"></i> Save Exam</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
var scheduleRowCounter = 1;
var cleanScheduleRowHtml = '';

$(document).ready(function() {
    cleanScheduleRowHtml = $('#scheduleContainer .schedule-row:first')[0].outerHTML;
    $('.select2').select2({
        placeholder: "Select Classes",
        width: '100%',
        dropdownParent: $('#examModal')
    });
});

function formatDateInput(val) {
    if (!val) return '';
    var str = String(val).trim();
    if (str.indexOf('0000-00-00') === 0) return '';
    var m = str.match(/^(\d{4}-\d{2}-\d{2})/);
    return m ? m[1] : '';
}

function resetScheduleRows(schedules) {
    $('#scheduleContainer').empty();
    scheduleRowCounter = 0;

    var list = (schedules && schedules.length > 0) ? schedules : [null];
    $.each(list, function(idx, s) {
        var row = $(cleanScheduleRowHtml);
        var selectElem = row.find('select.class-select');
        selectElem.attr('name', 'class_ids[' + scheduleRowCounter + '][]');

        if (s) {
            row.find('.phase-name').val(s.phase_name || ('Phase ' + (idx + 1)));
            row.find('.reg-start').val(formatDateInput(s.registration_start_date));
            row.find('.reg-close').val(formatDateInput(s.registration_close_date));
            row.find('.admit-release').val(formatDateInput(s.admit_card_release_date));
            var examDt = (s.exam_date && String(s.exam_date).indexOf('0000-00-00') !== 0)
                ? String(s.exam_date).trim().replace(' ', 'T').substring(0, 16)
                : '';
            row.find('.exam-date').val(examDt);
            row.find('.duration-mins').val(s.duration_minutes || 60);
            row.find('.total-marks').val(s.total_marks || 100);
            row.find('.pass-marks').val(s.passing_marks || 40);
            row.find('.result-date').val(formatDateInput(s.result_date));
            row.find('.award-date').val(formatDateInput(s.award_ceremony_date));

            var classIds = [];
            if (s.all_class_ids && s.all_class_ids.length > 0) {
                classIds = $.map(s.all_class_ids, function(v) { return String(v); });
            } else if (s.class_ids) {
                classIds = $.map(String(s.class_ids).split(','), function(v) { return $.trim(v); }).filter(Boolean);
            } else if (s.class_id && String(s.class_id) !== '0') {
                classIds = [String(s.class_id)];
            }
            selectElem.val(classIds);
        } else {
            row.find('.phase-name').val('Phase 1');
            row.find('.reg-start, .reg-close, .admit-release, .exam-date, .result-date, .award-date').val('');
            row.find('.duration-mins').val(60);
            row.find('.total-marks').val(100);
            row.find('.pass-marks').val(40);
            selectElem.val(null);
        }

        $('#scheduleContainer').append(row);
        selectElem.select2({
            placeholder: "Select Classes",
            width: '100%',
            dropdownParent: $('#examModal')
        }).trigger('change');
        scheduleRowCounter++;
    });
    reindexScheduleRows();
}

function openAddExamModal() {
    $('#examForm')[0].reset();
    $('#exam_id').val('');
    $('#clone_from_id').val('');
    $('#cloneOptionsBox').hide();
    toggleFeeInput('0');
    $('#modalTitle').html('<i class="fa fa-trophy"></i> Create Scholarship / Olympiad Exam');
    resetScheduleRows(null);
    $('#examModal').modal('show');
}

function populateExamModal(data, isClone) {
    $('#exam_id').val(isClone ? '' : data.id);
    $('#clone_from_id').val(isClone ? data.id : '');
    if (isClone) {
        $('#keep_same_url').prop('checked', true);
        $('#clone_questions').prop('checked', true);
        $('#cloneOptionsBox').show();
    } else {
        $('#cloneOptionsBox').hide();
    }
    $('#title').val(data.title);
    $('#exam_code').val(data.exam_code);
    $('#exam_category').val(data.exam_category);
    $('#exam_mode').val(data.exam_mode);
    $('#roll_no_prefix').val(data.roll_no_prefix);
    $('#is_paid').val(data.is_paid);
    toggleFeeInput(data.is_paid);
    $('#registration_fee').val(data.registration_fee);
    $('#exam_center').val(data.exam_center);
    $('#instructions').val(data.instructions);
    $('#description').val(data.description);
    resetScheduleRows(data.schedules || []);

    if (isClone) {
        $('#modalTitle').html('<i class="fa fa-copy"></i> Clone &amp; Create New Scholarship Exam');
    } else {
        $('#modalTitle').html('<i class="fa fa-pencil"></i> Edit Scholarship / Olympiad Exam');
    }
    $('#examModal').modal('show');
}

function editExam(id) {
    $.ajax({
        url: '<?php echo site_url("admin/scholarshipexam/get_exam_details/"); ?>' + id,
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            if (data) {
                populateExamModal(data, false);
            }
        }
    });
}

function cloneExam(id) {
    $.ajax({
        url: '<?php echo site_url("admin/scholarshipexam/get_exam_details/"); ?>' + id,
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            if (data) {
                populateExamModal(data, true);
            }
        }
    });
}

function toggleFeeInput(val) {
    if (val == '1') {
        $('#fee_box').show();
    } else {
        $('#fee_box').hide();
    }
}

function addScheduleRow() {
    var newRow = $(cleanScheduleRowHtml);
    newRow.find('input').val('');
    newRow.find('.phase-name').val('Phase ' + (scheduleRowCounter + 1));
    newRow.find('.duration-mins').val(60);
    newRow.find('.total-marks').val(100);
    newRow.find('.pass-marks').val(40);
    var selectElem = newRow.find('select.class-select');
    selectElem.attr('name', 'class_ids[' + scheduleRowCounter + '][]');
    selectElem.val(null);
    $('#scheduleContainer').append(newRow);
    selectElem.select2({
        placeholder: "Select Classes",
        width: '100%',
        dropdownParent: $('#examModal')
    });
    scheduleRowCounter++;
    reindexScheduleRows();
}

function removeScheduleRow(btn) {
    var rows = $('#scheduleContainer .schedule-row');
    if (rows.length <= 1) {
        alert('At least one schedule phase is required.');
        return;
    }
    $(btn).closest('.schedule-row').remove();
    reindexScheduleRows();
}

function reindexScheduleRows() {
    var rows = $('#scheduleContainer .schedule-row');
    rows.each(function(idx) {
        $(this).find('select.class-select').attr('name', 'class_ids[' + idx + '][]');
    });
    scheduleRowCounter = rows.length;
    rows.find('.btn-remove-schedule').toggle(rows.length > 1);
}

$('#examForm').on('submit', function(e) {
    e.preventDefault();
    $.ajax({
        url: $(this).attr('action'),
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(res) {
            if (res.status == 'success') {
                alert(res.message);
                location.reload();
            } else {
                var errMsg = res.message || '';
                if (!errMsg && res.error) {
                    var parts = [];
                    $.each(res.error, function(k, v) {
                        if (v) parts.push($('<div>').html(v).text().trim());
                    });
                    errMsg = parts.join('\n');
                }
                alert(errMsg || 'Validation error. Please check form fields.');
            }
        },
        error: function(xhr) {
            alert('Request failed (' + xhr.status + '). Please try again.');
        }
    });
});
</script>
