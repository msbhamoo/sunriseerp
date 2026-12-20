<div class="content-wrapper">
    <section class="content">
        <?php $active_tab = 'templates'; include(__DIR__ . '/_nav.php'); ?>

        <div class="box box-success" style="border-radius: 10px;">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-file-text-o"></i> Meta WhatsApp Message Templates</h3>
                <div class="box-tools pull-right">
                    <button type="button" class="btn btn-info btn-sm" onclick="syncTemplates()" id="syncBtn"><i class="fa fa-refresh"></i> Sync from Meta</button>
                    <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#createTemplateModal"><i class="fa fa-plus"></i> Create &amp; Submit Template</button>
                </div>
            </div>
            <div class="box-body">
                <div class="row" style="margin-bottom: 12px;">
                    <div class="col-md-4">
                        <input type="text" id="tplSearch" class="form-control input-sm" placeholder="Search template name or text..." onkeyup="filterTemplates()">
                    </div>
                    <div class="col-md-3">
                        <select id="tplStatusFilter" class="form-control input-sm" onchange="filterTemplates()">
                            <option value="">All Statuses</option>
                            <option value="APPROVED">APPROVED</option>
                            <option value="PENDING">PENDING</option>
                            <option value="REJECTED">REJECTED</option>
                        </select>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" id="templatesTable">
                        <thead>
                            <tr>
                                <th>Template Name</th>
                                <th>Category</th>
                                <th>Language</th>
                                <th>Status</th>
                                <th>Variables</th>
                                <th>Body Preview</th>
                                <th>Last Synced</th>
                                <th width="75">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($templates)) {
                                foreach ($templates as $t) {
                                    $st = strtoupper($t['status']);
                                    $badge = ($st === 'APPROVED') ? 'label-success' : (($st === 'REJECTED') ? 'label-danger' : 'label-warning');
                            ?>
                                <tr class="tpl-row" data-status="<?php echo htmlspecialchars($st); ?>">
                                    <td><code><?php echo htmlspecialchars($t['name']); ?></code></td>
                                    <td><span class="label label-default"><?php echo htmlspecialchars($t['category']); ?></span></td>
                                    <td><?php echo htmlspecialchars($t['language']); ?></td>
                                    <td><span class="label <?php echo $badge; ?>"><?php echo htmlspecialchars($st); ?></span></td>
                                    <td><?php echo intval($t['variables_count']); ?></td>
                                    <td style="max-width: 400px; white-space: pre-wrap; font-size: 12px;"><?php echo htmlspecialchars($t['body_text']); ?></td>
                                    <td><small><?php echo $t['last_synced_at'] ? date('d M Y H:i', strtotime($t['last_synced_at'])) : '-'; ?></small></td>
                                    <td>
                                        <button type="button" class="btn btn-xs btn-danger" onclick="deleteTemplate('<?php echo htmlspecialchars($t['name'], ENT_QUOTES); ?>')" title="Delete from Meta &amp; ERP">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php }
                            } else { ?>
                                <tr><td colspan="8" class="text-center text-muted" style="padding: 30px;">No templates synced yet. Click <strong>Sync from Meta</strong> or create a new template.</td></tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Create & Submit Template Modal -->
<div class="modal fade" id="createTemplateModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header" style="background: #16a34a; color: #fff;">
                <button type="button" class="close" data-dismiss="modal" style="color: #fff;">&times;</button>
                <h4 class="modal-title"><i class="fa fa-plus-circle"></i> Create &amp; Submit Template to Meta</h4>
            </div>
            <form id="createTemplateForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-7">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label>Template Name *</label>
                                        <input type="text" name="name" class="form-control input-sm" placeholder="e.g. ssat_admit_card" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Category *</label>
                                        <select name="category" class="form-control input-sm">
                                            <option value="UTILITY">UTILITY</option>
                                            <option value="MARKETING">MARKETING</option>
                                            <option value="AUTHENTICATION">AUTHENTICATION</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Language *</label>
                                        <select name="language" class="form-control input-sm">
                                            <option value="en">en</option>
                                            <option value="en_US">en_US</option>
                                            <option value="hi">hi</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Header Text (Optional)</label>
                                <input type="text" name="header_text" id="tplHeaderInput" class="form-control input-sm" placeholder="e.g. Sunrise International Public School" onkeyup="updateTplModalPreview()">
                            </div>

                            <div class="form-group">
                                <label>Message Body * <small class="text-muted">(Use <code>{{1}}</code>, <code>{{2}}</code>...)</small></label>
                                <textarea name="body_text" id="tplBodyInput" class="form-control" rows="5" required placeholder="Dear {{1}}, your Admit Card for {{2}} (Roll No: {{3}}) is ready. Exam Date: {{4}}. Download here: {{5}}" onkeyup="updateTplModalPreview()"></textarea>
                            </div>

                            <div class="form-group">
                                <label>Footer Text (Optional)</label>
                                <input type="text" name="footer_text" id="tplFooterInput" class="form-control input-sm" placeholder="e.g. Helpline: 9783200821, 8696512821" onkeyup="updateTplModalPreview()">
                            </div>
                        </div>

                        <div class="col-md-5">
                            <label>Live WhatsApp Preview</label>
                            <div style="background: #efeae2; border-radius: 10px; padding: 16px; min-height: 290px; border: 1px solid #cbd5e1;">
                                <div style="background: #fff; border-radius: 8px; padding: 10px 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.12); max-width: 100%;">
                                    <div id="pvHeader" style="font-weight: 700; font-size: 13px; color: #111; margin-bottom: 4px; display: none;"></div>
                                    <div id="pvBody" style="font-size: 13px; color: #222; white-space: pre-wrap; line-height: 1.45;">Your message preview will appear here...</div>
                                    <div id="pvFooter" style="font-size: 11px; color: #64748b; margin-top: 6px; display: none;"></div>
                                    <div style="font-size: 10px; color: #94a3b8; text-align: right; margin-top: 4px;">12:00 PM</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="submitTplBtn"><i class="fa fa-paper-plane"></i> Submit to Meta for Approval</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function filterTemplates() {
    var q = ($('#tplSearch').val() || '').toLowerCase();
    var st = $('#tplStatusFilter').val();
    $('#templatesTable tbody .tpl-row').each(function() {
        var rowText = $(this).text().toLowerCase();
        var rowSt = $(this).data('status');
        var show = (!q || rowText.indexOf(q) !== -1) && (!st || rowSt === st);
        $(this).toggle(show);
    });
}

function updateTplModalPreview() {
    var h = $.trim($('#tplHeaderInput').val());
    var b = $('#tplBodyInput').val();
    var f = $.trim($('#tplFooterInput').val());
    $('#pvHeader').text(h).toggle(h !== '');
    $('#pvBody').text(b || 'Your message preview will appear here...');
    $('#pvFooter').text(f).toggle(f !== '');
}

function syncTemplates() {
    $('#syncBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Syncing...');
    $.getJSON('<?php echo site_url("admin/whatsapphub/sync_templates"); ?>', function(res) {
        if (res.ok) {
            alert('Synced ' + res.synced + ' template(s) from Meta!');
            location.reload();
        } else {
            alert('Sync failed: ' + (res.error || 'Unknown error'));
            $('#syncBtn').prop('disabled', false).html('<i class="fa fa-refresh"></i> Sync from Meta');
        }
    }).fail(function() {
        alert('Sync request failed.');
        $('#syncBtn').prop('disabled', false).html('<i class="fa fa-refresh"></i> Sync from Meta');
    });
}

function deleteTemplate(name) {
    if (!confirm('Delete template "' + name + '" from Meta and ERP?')) return;
    $.post('<?php echo site_url("admin/whatsapphub/delete_template"); ?>', { name: name }, function(res) {
        if (res.ok) {
            location.reload();
        } else {
            alert('Delete failed: ' + (res.error || 'Unknown error'));
        }
    }, 'json');
}

$('#createTemplateForm').on('submit', function(e) {
    e.preventDefault();
    $('#submitTplBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Submitting...');
    $.post('<?php echo site_url("admin/whatsapphub/create_template"); ?>', $(this).serialize(), function(res) {
        if (res.ok) {
            alert('Template submitted to Meta! Status: ' + (res.data && res.data.status ? res.data.status : 'PENDING'));
            location.reload();
        } else {
            alert('Failed: ' + (res.error || 'Unknown error'));
            $('#submitTplBtn').prop('disabled', false).html('<i class="fa fa-paper-plane"></i> Submit to Meta for Approval');
        }
    }, 'json').fail(function() {
        alert('Request failed.');
        $('#submitTplBtn').prop('disabled', false).html('<i class="fa fa-paper-plane"></i> Submit to Meta for Approval');
    });
});
</script>
