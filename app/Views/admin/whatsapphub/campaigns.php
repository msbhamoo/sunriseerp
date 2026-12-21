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
                            <div class="col-md-6" id="studentClassBox" style="display: none;">
                                <div class="form-group">
                                    <label>Filter Class (Optional)</label>
                                    <select id="studentClassId" class="form-control">
                                        <option value="">All Classes</option>
                                        <?php if (!empty($classList)) {
                                            foreach ($classList as $c) { ?>
                                                <option value="<?php echo $c['id']; ?>">Class <?php echo htmlspecialchars($c['class']); ?></option>
                                            <?php }
                                        } ?>
                                    </select>
                                </div>
                            </div>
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

                        <button type="button" class="btn btn-info btn-sm" onclick="loadAudience()" style="margin-bottom: 14px;">
                            <i class="fa fa-users"></i> Load Recipients (<span id="recipientCountBadge">0</span> loaded)
                        </button>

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
                                                data-body="<?php echo htmlspecialchars($t['body_text']); ?>">
                                            <?php echo htmlspecialchars($t['name']); ?> (<?php echo htmlspecialchars($t['category'] ?? 'UTILITY'); ?> &bull; <?php echo htmlspecialchars($t['language']); ?>)
                                        </option>
                                    <?php }
                                } ?>
                            </select>
                            <?php if (empty($templates)) { ?>
                                <small class="text-danger">No approved templates found. Go to <a href="<?php echo site_url('admin/whatsapphub/templates'); ?>">Templates</a> and click <strong>Sync from Meta</strong>.</small>
                            <?php } ?>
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

function toggleAudienceOptions() {
    var t = $('#audienceType').val();
    $('#examSelectBox').toggle(t === 'scholarship');
    $('#studentClassBox').toggle(t === 'students' || t === 'fee_due');
    $('#customPhonesBox').toggle(t === 'custom');
    loadedContacts = [];
    $('#recipientCountBadge').text('0');
    updateCostEstimate();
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
        $('#recipientCountBadge').text(loadedContacts.length);
        updatePreview();
        return;
    }

    $.post('<?php echo site_url("admin/whatsapphub/load_audience"); ?>', {
        audience_type: t,
        exam_id: $('#examId').val(),
        student_class_id: $('#studentClassId').val()
    }, function(res) {
        if (res.ok) {
            loadedContacts = res.contacts || [];
            $('#recipientCountBadge').text(loadedContacts.length);
            updatePreview();
        }
    }, 'json');
}

function renderVariableMapper() {
    var opt = $('#templateSelect option:selected');
    var count = parseInt(opt.data('vars') || 0, 10);
    var body = opt.data('body') || '';

    if (!opt.val()) {
        $('#variableMapperBox, #templatePreviewBox').hide();
        return;
    }

    var rowsHtml = '';
    for (var i = 1; i <= count; i++) {
        rowsHtml += '<div class="row" style="margin-bottom: 6px;">' +
            '<div class="col-xs-3"><label style="padding-top:6px;">Variable <code>{{' + i + '}}</code></label></div>' +
            '<div class="col-xs-5"><select class="form-control input-sm var-map-select" data-idx="' + i + '" onchange="toggleCustomVar(this); updatePreview();">' +
                '<option value="name">Candidate / Student Name</option>' +
                '<option value="roll_no">Roll / Admission No</option>' +
                '<option value="exam_title">Exam Title</option>' +
                '<option value="exam_date">Exam Date & Time</option>' +
                '<option value="exam_center">Exam Center</option>' +
                '<option value="admit_link">Direct Admit Card Link</option>' +
                '<option value="class_name">Class</option>' +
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
    var body = $('#templateSelect option:selected').data('body') || '';
    if (!body) {
        $('#templatePreviewBox').hide();
        return;
    }
    var text = formatPreview(body, buildParamsForContact(getSampleContact()));
    $('#templatePreviewBox').show();
    $('#templatePreviewInner').html('<strong style="color:#15803d; font-size:11px; display:block; margin-bottom:4px;">WHATSAPP SAMPLE PREVIEW</strong>' + $('<div>').text(text).html());
    updateCostEstimate();
}

function sendTestMessage() {
    var tplId = $('#templateSelect').val();
    var phone = $.trim($('#testPhoneInput').val());
    if (!tplId || !phone) {
        alert('Select a template and enter a test phone number.');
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
        preview: preview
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
                is_last: isLast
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
