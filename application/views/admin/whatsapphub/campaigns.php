<div class="content-wrapper">
    <section class="content">
        <?php $active_tab = 'campaigns'; include(__DIR__ . '/_nav.php'); ?>

        <div class="row">
            <div class="col-md-7">
                <div class="box box-success" style="border-radius: 10px;">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-bullhorn"></i> New Official Broadcast Campaign</h3>
                    </div>
                    <div class="box-body">
                        <div class="form-group">
                            <label>Campaign Title *</label>
                            <input type="text" id="campTitle" class="form-control" placeholder="e.g. SSAT Admit Card Broadcast">
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>1. Select Audience Source *</label>
                                    <select id="audienceType" class="form-control" onchange="toggleAudienceOptions()">
                                        <option value="scholarship">Scholarship Exam Candidates</option>
                                        <option value="students">Active School Students / Parents</option>
                                        <option value="fee_due">Fee Reminder / Assigned Fee Students</option>
                                        <option value="enquiry">Admission Enquiries</option>
                                        <option value="staff">All Staff / Teachers</option>
                                        <option value="custom">Custom Phone Numbers (Paste List)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6" id="examSelectBox">
                                <div class="form-group">
                                    <label>Scholarship Exam *</label>
                                    <select id="examId" class="form-control">
                                        <?php if (!empty($exams)) {
                                            foreach ($exams as $e) { ?>
                                                <option value="<?php echo $e['id']; ?>"><?php echo htmlspecialchars($e['title']); ?> (<?php echo htmlspecialchars($e['exam_code']); ?>)</option>
                                            <?php }
                                        } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6" id="studentScopeBox" style="display: none;">
                                <div class="form-group">
                                    <label>Target Scope *</label>
                                    <select id="studentScope" class="form-control" onchange="toggleStudentScope()">
                                        <option value="all">All School (All Active Students)</option>
                                        <option value="class">Particular Class</option>
                                        <option value="section">Particular Class &amp; Section</option>
                                        <option value="student">Particular Student(s)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row" id="studentFilterRow" style="display: none;">
                            <div class="col-md-6" id="studentClassBox" style="display: none;">
                                <div class="form-group">
                                    <label>Select Class</label>
                                    <select id="studentClassId" class="form-control" onchange="onStudentClassChange()">
                                        <option value="">All Classes</option>
                                        <?php if (!empty($classList)) {
                                            foreach ($classList as $c) { ?>
                                                <option value="<?php echo $c['id']; ?>">Class <?php echo htmlspecialchars($c['class']); ?></option>
                                            <?php }
                                        } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6" id="studentSectionBox" style="display: none;">
                                <div class="form-group">
                                    <label>Select Section</label>
                                    <select id="studentSectionId" class="form-control" onchange="resetLoadedAudience()">
                                        <option value="">All Sections</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div id="particularStudentBox" style="display: none; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; margin-bottom: 12px;">
                            <div class="form-group" style="margin-bottom: 8px;">
                                <label style="margin-bottom: 4px;">Search &amp; Select Student(s)</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" id="studentSearchInput" class="form-control" placeholder="Type name, admission no. or mobile..." onkeyup="if(event.key==='Enter'){searchStudents();} else {debouncedStudentSearch();}">
                                    <span class="input-group-btn">
                                        <button type="button" class="btn btn-default" onclick="searchStudents()"><i class="fa fa-search"></i> Search</button>
                                    </span>
                                </div>
                            </div>
                            <div id="selectedStudentsWrap" style="margin-bottom: 8px; display: none;">
                                <small class="text-muted" style="display: block; margin-bottom: 4px;"><strong>Selected (<span id="selectedStudentsCount">0</span>):</strong></small>
                                <div id="selectedStudentsChips" style="display: flex; flex-wrap: wrap; gap: 6px;"></div>
                            </div>
                            <div id="studentSearchResults" style="max-height: 180px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 6px; background: #fff; display: none;"></div>
                        </div>

                        <div id="customPhonesBox" style="display: none; margin-bottom: 12px;">
                            <div style="margin-bottom: 8px; display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                                <label class="btn btn-default btn-xs" style="margin: 0; cursor: pointer;">
                                    <i class="fa fa-upload"></i> Upload CSV File
                                    <input type="file" id="csvFileInput" accept=".csv,.txt" style="display: none;" onchange="handleCsvUpload(this)">
                                </label>
                                <small class="text-muted">Or paste below (one per line: <code>9876543210, Rahul</code>)</small>
                            </div>
                            <textarea id="customPhonesText" class="form-control" rows="4" placeholder="9876543210, Rahul&#10;9123456789, Priya"></textarea>
                        </div>

                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 14px;">
                            <button type="button" class="btn btn-info btn-sm" onclick="loadAudience()">
                                <i class="fa fa-users"></i> Load Recipients (<span id="recipientCountBadge">0</span> loaded)
                            </button>
                            <button type="button" class="btn btn-default btn-sm" id="viewLoadedBtn" onclick="openLoadedContactsModal()" style="display: none;">
                                <i class="fa fa-eye"></i> View Loaded Contacts
                            </button>
                        </div>

                        <hr style="margin: 12px 0;">

                        <div class="form-group">
                            <label>2. Select Approved Meta Template *</label>
                            <select id="templateSelect" class="form-control" onchange="renderVariableMapper()">
                                <option value="">-- Choose Approved Template --</option>
                                <?php if (!empty($templates)) {
                                    foreach ($templates as $t) { ?>
                                        <option value="<?php echo $t['id']; ?>"
                                                data-vars="<?php echo intval($t['variables_count']); ?>"
                                                data-category="<?php echo htmlspecialchars($t['category'] ?? 'UTILITY'); ?>"
                                                data-header-type="<?php echo htmlspecialchars($t['header_type'] ?? 'NONE'); ?>"
                                                data-body="<?php echo htmlspecialchars($t['body_text']); ?>">
                                            <?php echo htmlspecialchars($t['name']); ?> (<?php echo htmlspecialchars($t['category'] ?? 'UTILITY'); ?><?php if (!empty($t['header_type']) && in_array(strtoupper($t['header_type']), array('IMAGE', 'VIDEO', 'DOCUMENT'))) { echo ' &bull; ' . htmlspecialchars(strtoupper($t['header_type'])); } ?> &bull; <?php echo htmlspecialchars($t['language']); ?>)
                                        </option>
                                    <?php }
                                } ?>
                            </select>
                            <?php if (empty($templates)) { ?>
                                <small class="text-danger">No approved templates found. Go to <a href="<?php echo site_url('admin/whatsapphub/templates'); ?>">Templates</a> and click <strong>Sync from Meta</strong>.</small>
                            <?php } ?>
                        </div>

                        <div id="headerMediaBox" style="display: none; background: #fff7ed; border: 1px solid #fed7aa; border-radius: 8px; padding: 12px; margin-bottom: 14px;">
                            <strong style="display: block; margin-bottom: 6px; color: #9a3412;">
                                <i class="fa fa-paperclip"></i> Template Header Media (<span id="headerMediaTypeLabel">IMAGE</span>) *
                            </strong>
                            <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap; margin-bottom: 8px;">
                                <label class="btn btn-warning btn-xs" style="margin: 0; cursor: pointer;">
                                    <i class="fa fa-upload"></i> Upload File
                                    <input type="file" id="headerMediaFileInput" style="display: none;" onchange="uploadCampaignMedia(this)">
                                </label>
                                <small id="headerMediaUploadStatus" class="text-muted">Upload JPG/PNG (max 5MB), MP4/3GP (max 16MB), or PDF (max 16MB) — or paste a direct HTTPS URL below.</small>
                            </div>
                            <input type="url" id="headerMediaUrl" class="form-control input-sm" placeholder="https://example.com/banner.jpg" onkeyup="updatePreview()" onchange="updatePreview()">
                            <input type="hidden" id="headerMediaFilename" value="">
                            <div id="headerMediaPreview" style="margin-top: 8px; display: none;"></div>
                        </div>

                        <div id="variableMapperBox" style="display: none; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; margin-bottom: 14px;">
                            <strong style="display: block; margin-bottom: 8px;">3. Map Template Variables:</strong>
                            <div id="variableRows"></div>
                        </div>

                        <div id="templatePreviewBox" style="display: none; background: #efeae2; border-radius: 8px; padding: 14px; margin-bottom: 14px;">
                            <div style="background: #fff; border-radius: 8px; padding: 10px 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.1); white-space: pre-wrap; font-size: 13px;" id="templatePreviewInner"></div>
                        </div>

                        <div class="row" style="margin-bottom: 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px; margin-left: 0; margin-right: 0;">
                            <div class="col-xs-7" style="padding-left: 0;">
                                <input type="text" id="testPhoneInput" class="form-control input-sm" placeholder="Test WhatsApp number (e.g. 9876543210)">
                            </div>
                            <div class="col-xs-5" style="padding-right: 0;">
                                <button type="button" class="btn btn-default btn-sm btn-block" id="testSendBtn" onclick="sendTestMessage()"><i class="fa fa-flask"></i> Send Test Message</button>
                            </div>
                        </div>

                        <div id="sendProgressBox" style="display: none; margin-bottom: 14px;">
                            <div class="progress" style="margin-bottom: 6px;">
                                <div id="sendProgressBar" class="progress-bar progress-bar-success progress-bar-striped active" style="width: 0%;">0%</div>
                            </div>
                            <small id="sendProgressText" class="text-muted"></small>
                        </div>

                        <div id="costEstimateBanner" style="display: none; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 7px; padding: 8px 12px; margin-bottom: 12px; font-size: 12.5px; color: #166534;"></div>

                        <button type="button" class="btn btn-success btn-lg btn-block" id="launchCampaignBtn" onclick="launchCampaign()">
                            <i class="fa fa-paper-plane"></i> Send Official WhatsApp Broadcast
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="box box-default" style="border-radius: 10px;">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-history"></i> Campaign History &amp; Delivery Status</h3>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Sent / Total</th>
                                    <th>Delivered / Read</th>
                                    <th>Cost</th>
                                    <th>Logs</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($campaigns)) {
                                    foreach ($campaigns as $c) { ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($c['title']); ?></strong><br>
                                                <small class="text-muted"><code><?php echo htmlspecialchars($c['template_name']); ?></code></small>
                                            </td>
                                            <td><?php echo intval($c['sent_count']); ?> / <?php echo intval($c['total_count']); ?> <small class="text-danger">(<?php echo intval($c['failed_count']); ?> fail)</small></td>
                                            <td>
                                                <span class="label label-info"><?php echo intval($c['delivered_count']); ?> deliv</span>
                                                <span class="label label-primary"><?php echo intval($c['read_count']); ?> read</span>
                                            </td>
                                            <td><strong><?php echo htmlspecialchars($settings['currency_symbol'] ?? '₹'); ?><?php echo number_format(floatval($c['total_cost'] ?? 0), 2); ?></strong></td>
                                            <td>
                                                <button type="button" class="btn btn-xs btn-default" onclick="viewCampaignLogs(<?php echo $c['id']; ?>)">View</button>
                                                <a href="<?php echo site_url('admin/whatsapphub/export_campaign_logs/' . $c['id']); ?>" class="btn btn-xs btn-success" title="Export CSV Report"><i class="fa fa-download"></i></a>
                                            </td>
                                        </tr>
                                    <?php }
                                } else { ?>
                                    <tr><td colspan="5" class="text-center text-muted" style="padding: 25px;">No campaigns yet.</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Loaded Contacts Preview Modal -->
<div class="modal fade" id="loadedContactsModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header" style="background: #0f172a; color: #fff;">
                <button type="button" class="close" data-dismiss="modal" style="color: #fff;">&times;</button>
                <h4 class="modal-title"><i class="fa fa-users"></i> Loaded Recipients (<span id="modalLoadedCount">0</span>)</h4>
            </div>
            <div class="modal-body">
                <div style="display: flex; gap: 8px; margin-bottom: 10px; align-items: center; flex-wrap: wrap;">
                    <input type="text" id="loadedContactsSearch" class="form-control input-sm" style="max-width: 300px;" placeholder="Search name, phone, class, roll no..." onkeyup="renderLoadedContactsTable()">
                    <small class="text-muted">Click <strong>&times;</strong> on any row to remove that recipient before sending.</small>
                </div>
                <div class="table-responsive" style="max-height: 440px; overflow-y: auto;">
                    <table class="table table-bordered table-striped table-condensed" style="margin-bottom: 0;">
                        <thead>
                            <tr>
                                <th style="width: 45px;">#</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Class / Section</th>
                                <th>Roll / Adm No</th>
                                <th style="width: 60px;">Remove</th>
                            </tr>
                        </thead>
                        <tbody id="loadedContactsTableBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Campaign Logs Modal -->
<div class="modal fade" id="logsModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><i class="fa fa-list"></i> Campaign Delivery Logs</h4>
            </div>
            <div class="modal-body table-responsive" style="max-height: 480px; overflow-y: auto;">
                <table class="table table-bordered table-condensed">
                    <thead><tr><th>Name</th><th>Phone</th><th>Status</th><th>Error</th><th>Time</th></tr></thead>
                    <tbody id="logsTableBody"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
var loadedContacts = [];
var selectedStudents = {};
var studentSearchTimer = null;

var hubRates = {
    sym: <?php echo json_encode($settings['currency_symbol'] ?? '₹'); ?>,
    UTILITY: <?php echo floatval($settings['rate_utility'] ?? 0.1150); ?>,
    MARKETING: <?php echo floatval($settings['rate_marketing'] ?? 0.7800); ?>,
    AUTHENTICATION: <?php echo floatval($settings['rate_authentication'] ?? 0.1150); ?>
};

function handleCsvUpload(input) {
    if (!input.files || !input.files[0]) return;
    var reader = new FileReader();
    reader.onload = function(e) {
        var lines = String(e.target.result || '').split(/\r?\n/);
        var cleaned = [];
        $.each(lines, function(idx, line) {
            line = $.trim(line);
            if (!line) return;
            var cols = line.split(',');
            var digits = (cols[0] || '').replace(/\D+/g, '');
            if (idx === 0 && !digits) return; // skip header row
            if (digits) {
                cleaned.push(digits + (cols[1] ? ', ' + $.trim(cols[1].replace(/^"|"$/g, '')) : ''));
            }
        });
        $('#customPhonesText').val(cleaned.join('\n'));
        loadAudience();
    };
    reader.readAsText(input.files[0]);
}

function resetLoadedAudience() {
    loadedContacts = [];
    $('#recipientCountBadge').text('0');
    $('#viewLoadedBtn').hide();
    updateCostEstimate();
}

function syncLoadedCountUI() {
    $('#recipientCountBadge').text(loadedContacts.length);
    $('#modalLoadedCount').text(loadedContacts.length);
    $('#viewLoadedBtn').toggle(loadedContacts.length > 0);
}

function openLoadedContactsModal() {
    $('#loadedContactsSearch').val('');
    renderLoadedContactsTable();
    $('#loadedContactsModal').modal('show');
}

function renderLoadedContactsTable() {
    var q = $.trim($('#loadedContactsSearch').val() || '').toLowerCase();
    var html = '';
    var shown = 0;
    $.each(loadedContacts, function(idx, c) {
        var hay = ((c.name || '') + ' ' + (c.phone || '') + ' ' + (c.class_name || '') + ' ' + (c.roll_no || '')).toLowerCase();
        if (q && hay.indexOf(q) === -1) return;
        shown++;
        html += '<tr>' +
            '<td>' + shown + '</td>' +
            '<td>' + $('<div>').text(c.name || '-').html() + '</td>' +
            '<td><code>' + $('<div>').text(c.phone || '').html() + '</code></td>' +
            '<td>' + $('<div>').text(c.class_name || '-').html() + '</td>' +
            '<td>' + $('<div>').text(c.roll_no || '-').html() + '</td>' +
            '<td class="text-center"><button type="button" class="btn btn-xs btn-danger" onclick="removeLoadedContact(' + idx + ')" title="Remove">&times;</button></td>' +
        '</tr>';
    });
    $('#loadedContactsTableBody').html(html || '<tr><td colspan="6" class="text-center text-muted" style="padding:20px;">No matching contacts.</td></tr>');
    $('#modalLoadedCount').text(loadedContacts.length);
}

function removeLoadedContact(idx) {
    if (idx < 0 || idx >= loadedContacts.length) return;
    loadedContacts.splice(idx, 1);
    syncLoadedCountUI();
    renderLoadedContactsTable();
    updatePreview();
}

function toggleAudienceOptions() {
    var t = $('#audienceType').val();
    var isStudentBased = (t === 'students' || t === 'fee_due');
    $('#examSelectBox').toggle(t === 'scholarship');
    $('#studentScopeBox').toggle(isStudentBased);
    $('#customPhonesBox').toggle(t === 'custom');
    if (isStudentBased) {
        toggleStudentScope();
    } else {
        $('#studentFilterRow, #studentClassBox, #studentSectionBox, #particularStudentBox').hide();
        resetLoadedAudience();
    }
}

function toggleStudentScope() {
    var scope = $('#studentScope').val() || 'all';
    var showClass = (scope === 'class' || scope === 'section' || scope === 'student');
    var showSection = (scope === 'section' || scope === 'student');
    var showStudent = (scope === 'student');
    $('#studentFilterRow').toggle(showClass || showSection);
    $('#studentClassBox').toggle(showClass);
    $('#studentSectionBox').toggle(showSection);
    $('#particularStudentBox').toggle(showStudent);
    if (showStudent) {
        searchStudents();
    }
    resetLoadedAudience();
}

function onStudentClassChange() {
    var classId = $('#studentClassId').val();
    var $sec = $('#studentSectionId');
    $sec.html('<option value="">All Sections</option>');
    if (classId) {
        $.get('<?php echo site_url("admin/whatsapphub/get_sections_by_class"); ?>', { class_id: classId }, function(res) {
            if (res && res.ok && res.sections) {
                $.each(res.sections, function(_, s) {
                    $sec.append('<option value="' + s.id + '">Section ' + $('<div>').text(s.section).html() + '</option>');
                });
            }
        }, 'json');
    }
    if ($('#studentScope').val() === 'student') {
        searchStudents();
    }
    resetLoadedAudience();
}

function debouncedStudentSearch() {
    clearTimeout(studentSearchTimer);
    studentSearchTimer = setTimeout(searchStudents, 300);
}

function searchStudents() {
    var q = $.trim($('#studentSearchInput').val());
    var classId = $('#studentClassId').val();
    var sectionId = $('#studentSectionId').val();
    var $box = $('#studentSearchResults');
    $box.show().html('<div style="padding:8px 10px; color:#64748b; font-size:12px;">Searching...</div>');
    $.get('<?php echo site_url("admin/whatsapphub/search_students"); ?>', {
        q: q,
        class_id: classId,
        section_id: sectionId
    }, function(res) {
        if (!res || !res.ok || !res.students || res.students.length === 0) {
            $box.html('<div style="padding:8px 10px; color:#64748b; font-size:12px;">No active students found.</div>');
            return;
        }
        var html = '';
        $.each(res.students, function(_, st) {
            var checked = selectedStudents[st.id] ? 'checked' : '';
            var safeName = $('<div>').text(st.name).html();
            var safeMeta = $('<div>').text((st.class_name || '') + (st.admission_no ? ' | Adm: ' + st.admission_no : '') + (st.phone ? ' | ' + st.phone : ' | No Phone')).html();
            html += '<label style="display:flex; align-items:center; gap:8px; padding:7px 10px; margin:0; border-bottom:1px solid #f1f5f9; cursor:pointer; font-weight:normal; font-size:12.5px;">' +
                '<input type="checkbox" class="wa-student-pick" value="' + st.id + '" ' + checked + ' ' +
                'data-name="' + safeName + '" data-phone="' + $('<div>').text(st.phone || '').html() + '" data-meta="' + safeMeta + '" ' +
                'onchange="togglePickStudent(this)">' +
                '<span><strong>' + safeName + '</strong> <small class="text-muted">' + safeMeta + '</small></span>' +
            '</label>';
        });
        $box.html(html);
    }, 'json');
}

function togglePickStudent(cb) {
    var id = $(cb).val();
    if (cb.checked) {
        selectedStudents[id] = {
            id: id,
            name: $(cb).data('name'),
            phone: $(cb).data('phone')
        };
    } else {
        delete selectedStudents[id];
    }
    renderSelectedStudents();
    resetLoadedAudience();
}

function removePickedStudent(id) {
    delete selectedStudents[id];
    $('.wa-student-pick[value="' + id + '"]').prop('checked', false);
    renderSelectedStudents();
    resetLoadedAudience();
}

function renderSelectedStudents() {
    var keys = Object.keys(selectedStudents);
    $('#selectedStudentsCount').text(keys.length);
    if (keys.length === 0) {
        $('#selectedStudentsWrap').hide();
        $('#selectedStudentsChips').html('');
        return;
    }
    var html = '';
    $.each(keys, function(_, id) {
        var st = selectedStudents[id];
        html += '<span class="label label-success" style="display:inline-flex; align-items:center; gap:5px; padding:5px 8px; font-size:11.5px;">' +
            $('<div>').text(st.name).html() +
            ' <a href="javascript:void(0)" onclick="removePickedStudent(\'' + id + '\')" style="color:#fff; text-decoration:none; font-weight:bold;">&times;</a>' +
        '</span>';
    });
    $('#selectedStudentsChips').html(html);
    $('#selectedStudentsWrap').show();
}

function updateCostEstimate() {
    var opt = $('#templateSelect option:selected');
    if (!opt.val() || loadedContacts.length === 0) {
        $('#costEstimateBanner').hide();
        return;
    }
    var cat = (opt.data('category') || 'UTILITY').toUpperCase();
    var rate = hubRates[cat] !== undefined ? hubRates[cat] : hubRates.UTILITY;
    var est = (loadedContacts.length * rate).toFixed(2);
    $('#costEstimateBanner').show().html(
        '<i class="fa fa-calculator"></i> <strong>Estimated Broadcast Cost:</strong> ' +
        loadedContacts.length + ' recipients &times; ' + hubRates.sym + rate.toFixed(3) + ' (' + cat + ') = <strong>' + hubRates.sym + est + '</strong>'
    );
}

function loadAudience() {
    var t = $('#audienceType').val();
    if (t === 'custom') {
        var lines = $('#customPhonesText').val().split(/\r?\n/);
        loadedContacts = [];
        $.each(lines, function(_, line) {
            line = $.trim(line);
            if (!line) return;
            var parts = line.split(',');
            var digits = (parts[0] || '').replace(/\D+/g, '');
            if (digits.length === 10) digits = '91' + digits;
            if (!digits) return;
            loadedContacts.push({
                phone: digits,
                name: $.trim(parts[1] || ''),
                roll_no: '', class_name: '', exam_title: '', exam_date: '', exam_center: '', admit_link: ''
            });
        });
        syncLoadedCountUI();
        updatePreview();
        return;
    }

    var payload = {
        audience_type: t,
        exam_id: $('#examId').val(),
        student_class_id: '',
        student_section_id: '',
        student_ids: ''
    };
    if (t === 'students' || t === 'fee_due') {
        var scope = $('#studentScope').val() || 'all';
        if (scope === 'class') {
            payload.student_class_id = $('#studentClassId').val();
        } else if (scope === 'section') {
            payload.student_class_id = $('#studentClassId').val();
            payload.student_section_id = $('#studentSectionId').val();
        } else if (scope === 'student') {
            var ids = Object.keys(selectedStudents);
            if (ids.length === 0) {
                alert('Please search and select at least one student.');
                return;
            }
            payload.student_ids = ids.join(',');
        }
    }

    $.post('<?php echo site_url("admin/whatsapphub/load_audience"); ?>', payload, function(res) {
        if (res.ok) {
            loadedContacts = res.contacts || [];
            syncLoadedCountUI();
            updatePreview();
        }
    }, 'json');
}

function uploadCampaignMedia(input) {
    if (!input.files || !input.files[0]) return;
    var fd = new FormData();
    fd.append('file', input.files[0]);
    $('#headerMediaUploadStatus').text('Uploading...');
    $.ajax({
        url: '<?php echo site_url("admin/whatsapphub/upload_media"); ?>',
        type: 'POST',
        data: fd,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(res) {
            if (res && res.ok) {
                $('#headerMediaUrl').val(res.url);
                $('#headerMediaFilename').val(res.filename || '');
                $('#headerMediaUploadStatus').html('<span class="text-success"><i class="fa fa-check"></i> Uploaded: ' + $('<div>').text(res.filename || '').html() + '</span>');
                updatePreview();
            } else {
                $('#headerMediaUploadStatus').html('<span class="text-danger">' + $('<div>').text((res && res.error) || 'Upload failed').html() + '</span>');
            }
        },
        error: function() {
            $('#headerMediaUploadStatus').html('<span class="text-danger">Upload request failed.</span>');
        }
    });
}

function renderVariableMapper() {
    var opt = $('#templateSelect option:selected');
    var count = parseInt(opt.data('vars') || 0, 10);
    var body = opt.data('body') || '';
    var hType = String(opt.data('header-type') || 'NONE').toUpperCase();

    if (!opt.val()) {
        $('#variableMapperBox, #templatePreviewBox, #headerMediaBox').hide();
        return;
    }

    var needsMedia = (hType === 'IMAGE' || hType === 'VIDEO' || hType === 'DOCUMENT');
    $('#headerMediaBox').toggle(needsMedia);
    if (needsMedia) {
        $('#headerMediaTypeLabel').text(hType);
        var acceptMap = { IMAGE: 'image/jpeg,image/png,image/webp', VIDEO: 'video/mp4,video/3gpp', DOCUMENT: '.pdf,.doc,.docx,.xls,.xlsx' };
        $('#headerMediaFileInput').attr('accept', acceptMap[hType] || '');
    } else {
        $('#headerMediaUrl').val('');
        $('#headerMediaFilename').val('');
        $('#headerMediaPreview').hide().empty();
    }

    var rowsHtml = '';
    for (var i = 1; i <= count; i++) {
        rowsHtml += '<div class="row" style="margin-bottom: 6px;">' +
            '<div class="col-xs-3"><label style="padding-top:6px;">Variable <code>{{' + i + '}}</code></label></div>' +
            '<div class="col-xs-5"><select class="form-control input-sm var-map-select" data-idx="' + i + '" onchange="toggleCustomVar(this); updatePreview();">' +
                '<optgroup label="Student">' +
                    '<option value="name">Student / Candidate Name</option>' +
                    '<option value="admission_no">Admission No</option>' +
                    '<option value="roll_no">Roll No</option>' +
                    '<option value="class_name">Class</option>' +
                    '<option value="section_name">Section</option>' +
                    '<option value="class_section">Class &amp; Section</option>' +
                    '<option value="admission_date">Admission Date</option>' +
                    '<option value="dob">Date of Birth</option>' +
                    '<option value="gender">Gender</option>' +
                    '<option value="mobile_no">Mobile No</option>' +
                    '<option value="email">Email</option>' +
                    '<option value="address">Address</option>' +
                '</optgroup>' +
                '<optgroup label="Parents / Guardian">' +
                    '<option value="father_name">Father Name</option>' +
                    '<option value="father_phone">Father Phone</option>' +
                    '<option value="mother_name">Mother Name</option>' +
                    '<option value="mother_phone">Mother Phone</option>' +
                    '<option value="guardian_name">Guardian Name</option>' +
                    '<option value="guardian_phone">Guardian Phone</option>' +
                '</optgroup>' +
                '<optgroup label="Fees">' +
                    '<option value="total_fee">Total Fee</option>' +
                    '<option value="paid_fee">Paid Fee</option>' +
                    '<option value="balance_fee">Balance Fee</option>' +
                    '<option value="due_date">Fee Due Date</option>' +
                    '<option value="fee_link">Fee Portal Link</option>' +
                '</optgroup>' +
                '<optgroup label="Exam / School">' +
                    '<option value="exam_title">Exam Title</option>' +
                    '<option value="exam_date">Exam Date &amp; Time</option>' +
                    '<option value="exam_center">Exam Center</option>' +
                    '<option value="admit_link">Direct Admit Card Link</option>' +
                    '<option value="admission_link">Online Admission Link</option>' +
                    '<option value="school_name">School Name</option>' +
                    '<option value="helpline">Helpline Numbers</option>' +
                    '<option value="today_date">Today Date</option>' +
                '</optgroup>' +
                '<option value="__custom__">Static Custom Text</option>' +
            '</select></div>' +
            '<div class="col-xs-4"><input type="text" class="form-control input-sm var-custom-input" data-idx="' + i + '" placeholder="Custom text" style="display:none;" onkeyup="updatePreview()"></div>' +
        '</div>';
    }
    $('#variableRows').html(rowsHtml);
    $('#variableMapperBox').toggle(count > 0);
    updatePreview();
}

function toggleCustomVar(sel) {
    var idx = $(sel).data('idx');
    $('.var-custom-input[data-idx="' + idx + '"]').toggle($(sel).val() === '__custom__');
}

function buildParamsForContact(c) {
    var params = [];
    $('.var-map-select').each(function() {
        var idx = $(this).data('idx');
        var field = $(this).val();
        if (field === '__custom__') {
            params.push($('.var-custom-input[data-idx="' + idx + '"]').val() || '');
        } else {
            params.push((c && c[field]) ? String(c[field]) : '-');
        }
    });
    return params;
}

function formatPreview(body, params) {
    var out = body || '';
    for (var i = 0; i < params.length; i++) {
        out = out.split('{{' + (i + 1) + '}}').join(params[i]);
    }
    return out;
}

function getSampleContact() {
    return loadedContacts.length > 0 ? loadedContacts[0] : {
        name: 'Hardika', roll_no: 'SSAT-1019', exam_title: 'SSAT 2026', exam_date: '20-Dec-2026 11:00 AM',
        exam_center: 'Main Campus', admit_link: 'https://sunriseschool.in/scholarshipregister/check_status?roll_no=SSAT-1019', class_name: 'Class 7th'
    };
}

function updatePreview() {
    var opt = $('#templateSelect option:selected');
    var body = opt.data('body') || '';
    if (!body) {
        $('#templatePreviewBox').hide();
        return;
    }
    var hType = String(opt.data('header-type') || 'NONE').toUpperCase();
    var mediaUrl = $.trim($('#headerMediaUrl').val());
    var mediaHtml = '';
    if (mediaUrl && hType === 'IMAGE') {
        mediaHtml = '<div style="margin-bottom:8px;"><img src="' + $('<div>').text(mediaUrl).html() + '" style="max-width:100%; max-height:180px; border-radius:6px;" alt="Header preview"></div>';
        $('#headerMediaPreview').show().html('<img src="' + $('<div>').text(mediaUrl).html() + '" style="max-height:90px; border-radius:6px; border:1px solid #cbd5e1;" alt="Uploaded image">');
    } else if (mediaUrl && hType === 'VIDEO') {
        mediaHtml = '<div style="margin-bottom:8px; padding:6px 8px; background:#f1f5f9; border-radius:6px; font-size:12px;"><i class="fa fa-video-camera"></i> Video header attached</div>';
        $('#headerMediaPreview').show().html('<small class="text-success"><i class="fa fa-video-camera"></i> Video ready</small>');
    } else if (mediaUrl && hType === 'DOCUMENT') {
        mediaHtml = '<div style="margin-bottom:8px; padding:6px 8px; background:#f1f5f9; border-radius:6px; font-size:12px;"><i class="fa fa-file-pdf-o text-danger"></i> ' + $('<div>').text($('#headerMediaFilename').val() || 'Document attached').html() + '</div>';
        $('#headerMediaPreview').show().html('<small class="text-success"><i class="fa fa-file-pdf-o"></i> Document ready</small>');
    } else {
        $('#headerMediaPreview').hide().empty();
    }
    var text = formatPreview(body, buildParamsForContact(getSampleContact()));
    $('#templatePreviewBox').show();
    $('#templatePreviewInner').html('<strong style="color:#15803d; font-size:11px; display:block; margin-bottom:4px;">WHATSAPP SAMPLE PREVIEW</strong>' + mediaHtml + $('<div>').text(text).html());
    updateCostEstimate();
}

function sendTestMessage() {
    var tplId = $('#templateSelect').val();
    var phone = $.trim($('#testPhoneInput').val());
    if (!tplId || !phone) {
        alert('Select a template and enter a test phone number.');
        return;
    }
    var hType = String($('#templateSelect option:selected').data('header-type') || 'NONE').toUpperCase();
    var headerMediaUrl = $.trim($('#headerMediaUrl').val());
    var headerFilename = $.trim($('#headerMediaFilename').val());
    if ((hType === 'IMAGE' || hType === 'VIDEO' || hType === 'DOCUMENT') && !headerMediaUrl) {
        alert('This template requires a ' + hType + ' header. Please upload a file or paste its HTTPS URL.');
        return;
    }
    var body = $('#templateSelect option:selected').data('body') || '';
    var params = buildParamsForContact(getSampleContact());
    var preview = formatPreview(body, params);
    $('#testSendBtn').prop('disabled', true).text('Sending...');
    $.post('<?php echo site_url("admin/whatsapphub/send_test_template"); ?>', {
        template_id: tplId,
        phone: phone,
        params: JSON.stringify(params),
        preview: preview,
        header_media_url: headerMediaUrl,
        header_filename: headerFilename
    }, function(res) {
        $('#testSendBtn').prop('disabled', false).html('<i class="fa fa-flask"></i> Send Test Message');
        if (res.ok) {
            alert('Test message sent! Check WhatsApp on ' + phone);
        } else {
            alert('Test failed: ' + (res.error || 'Unknown error'));
        }
    }, 'json');
}

function launchCampaign() {
    var tplId = $('#templateSelect').val();
    if (!tplId) {
        alert('Please select an approved Meta template.');
        return;
    }
    if (loadedContacts.length === 0) {
        alert('Please load at least one recipient first.');
        return;
    }
    if (!confirm('Send this official WhatsApp template to ' + loadedContacts.length + ' recipient(s)?')) {
        return;
    }

    var tplBody = $('#templateSelect option:selected').data('body') || '';
    var hType = String($('#templateSelect option:selected').data('header-type') || 'NONE').toUpperCase();
    var headerMediaUrl = $.trim($('#headerMediaUrl').val());
    var headerFilename = $.trim($('#headerMediaFilename').val());
    if ((hType === 'IMAGE' || hType === 'VIDEO' || hType === 'DOCUMENT') && !headerMediaUrl) {
        alert('This template requires a ' + hType + ' header. Please upload a file or paste its HTTPS URL.');
        return;
    }
    $('#launchCampaignBtn').prop('disabled', true);
    $('#sendProgressBox').show();
    $('#sendProgressBar').css('width', '5%').text('Starting...');

    $.post('<?php echo site_url("admin/whatsapphub/start_campaign"); ?>', {
        title: $('#campTitle').val(),
        template_id: tplId,
        audience_type: $('#audienceType').val(),
        total_count: loadedContacts.length
    }, function(startRes) {
        if (!startRes.ok) {
            alert(startRes.error || 'Could not start campaign.');
            $('#launchCampaignBtn').prop('disabled', false);
            return;
        }
        var campaignId = startRes.campaign_id;
        var batchSize = 15;
        var offset = 0;
        var totalSent = 0, totalFail = 0;

        function nextBatch() {
            var slice = loadedContacts.slice(offset, offset + batchSize);
            var isLast = (offset + batchSize >= loadedContacts.length) ? '1' : '0';
            var payloadItems = $.map(slice, function(c) {
                var p = buildParamsForContact(c);
                return { phone: c.phone, name: c.name, params: p, preview: formatPreview(tplBody, p) };
            });

            $.post('<?php echo site_url("admin/whatsapphub/send_campaign_batch"); ?>', {
                campaign_id: campaignId,
                template_id: tplId,
                items: JSON.stringify(payloadItems),
                is_last: isLast,
                header_media_url: headerMediaUrl,
                header_filename: headerFilename
            }, function(bRes) {
                totalSent += (bRes.sent || 0);
                totalFail += (bRes.failed || 0);
                offset += slice.length;
                var pct = Math.min(100, Math.round((offset / loadedContacts.length) * 100));
                $('#sendProgressBar').css('width', pct + '%').text(pct + '%');
                $('#sendProgressText').text('Processed ' + offset + ' / ' + loadedContacts.length + ' (Sent: ' + totalSent + ', Failed: ' + totalFail + ')');

                if (offset < loadedContacts.length) {
                    nextBatch();
                } else {
                    alert('Broadcast complete! Sent: ' + totalSent + ', Failed: ' + totalFail);
                    location.reload();
                }
            }, 'json');
        }
        nextBatch();
    }, 'json');
}

function viewCampaignLogs(cid) {
    $('#logsTableBody').html('<tr><td colspan="5" class="text-center">Loading...</td></tr>');
    $('#logsModal').modal('show');
    $.getJSON('<?php echo site_url("admin/whatsapphub/campaign_logs/"); ?>' + cid, function(res) {
        var html = '';
        $.each(res.logs || [], function(_, l) {
            var badge = l.status === 'read' ? 'label-primary' : (l.status === 'delivered' ? 'label-info' : (l.status === 'failed' ? 'label-danger' : 'label-success'));
            html += '<tr><td>' + (l.contact_name || '-') + '</td><td>' + l.contact_phone + '</td><td><span class="label ' + badge + '">' + l.status + '</span></td><td class="text-danger"><small>' + (l.error_message || '') + '</small></td><td><small>' + l.created_at + '</small></td></tr>';
        });
        $('#logsTableBody').html(html || '<tr><td colspan="5" class="text-center text-muted">No logs.</td></tr>');
    });
}
</script>
