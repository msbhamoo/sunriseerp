<div class="content-wrapper">
    <section class="content">
        <?php $active_tab = 'automations'; include(__DIR__ . '/_nav.php'); ?>
        <?php echo $this->session->flashdata('msg'); ?>

        <div class="row">
            <div class="col-md-5">
                <div class="wa-card">
                    <div class="wa-card-header">
                        <h3 class="wa-card-title"><i class="fa fa-bolt text-warning"></i> <span id="ruleFormTitle">Create Auto-Reply Keyword Rule</span></h3>
                    </div>
                    <form action="<?php echo site_url('admin/whatsapphub/save_automation'); ?>" method="POST">
                        <input type="hidden" name="id" id="ruleIdInput" value="0">
                        <div class="wa-card-body">
                            <div class="form-group">
                                <label>Trigger Keyword *</label>
                                <input type="text" name="keyword" id="ruleKeywordInput" class="form-control" placeholder="e.g. admit card, fees, timing" required>
                                <small class="text-muted">When a parent messages this keyword, WhatsApp Hub replies automatically (free inside 24h window).</small>
                            </div>
                            <div class="form-group">
                                <label>Match Type</label>
                                <select name="match_type" id="ruleMatchInput" class="form-control">
                                    <option value="contains">Contains Keyword (Recommended)</option>
                                    <option value="exact">Exact Match Only</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Auto-Reply Message *</label>
                                <textarea name="reply_text" id="ruleReplyInput" class="form-control" rows="5" placeholder="Enter the automatic reply text..." required></textarea>
                            </div>
                            <div style="display: flex; gap: 8px;">
                                <button type="submit" class="wa-btn-primary"><i class="fa fa-save"></i> Save Rule</button>
                                <button type="button" class="btn btn-default btn-sm" onclick="resetRuleForm()">Reset</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-7">
                <div class="wa-card">
                    <div class="wa-card-header">
                        <h3 class="wa-card-title"><i class="fa fa-cogs text-success"></i> Active &amp; Starter Keyword Rules</h3>
                        <span class="label label-info"><?php echo !empty($rules) ? count($rules) : 0; ?> Rules</span>
                    </div>
                    <div class="wa-card-body" style="padding: 0;">
                        <div class="table-responsive" style="margin: 0; border: none;">
                            <table class="table table-hover" style="margin-bottom: 0;">
                                <thead style="background: #f8fafc;">
                                    <tr>
                                        <th>Keyword</th>
                                        <th>Reply Preview</th>
                                        <th>Hits</th>
                                        <th>Status</th>
                                        <th width="120">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($rules)) {
                                        foreach ($rules as $r) { ?>
                                            <tr>
                                                <td>
                                                    <code><?php echo htmlspecialchars($r['keyword']); ?></code><br>
                                                    <small class="text-muted"><?php echo htmlspecialchars($r['match_type']); ?></small>
                                                </td>
                                                <td style="max-width: 280px; white-space: pre-wrap; font-size: 12px;"><?php echo htmlspecialchars($r['reply_text']); ?></td>
                                                <td><span class="badge bg-aqua"><?php echo intval($r['hit_count']); ?></span></td>
                                                <td>
                                                    <a href="<?php echo site_url('admin/whatsapphub/toggle_automation/' . $r['id']); ?>" class="label <?php echo $r['is_active'] ? 'label-success' : 'label-default'; ?>">
                                                        <?php echo $r['is_active'] ? 'ON' : 'OFF'; ?>
                                                    </a>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-xs btn-default" onclick='editRule(<?php echo json_encode($r); ?>)'><i class="fa fa-pencil"></i></button>
                                                    <a href="<?php echo site_url('admin/whatsapphub/delete_automation/' . $r['id']); ?>" onclick="return confirm('Delete this rule?')" class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></a>
                                                </td>
                                            </tr>
                                        <?php }
                                    } else { ?>
                                        <tr><td colspan="5" class="text-center text-muted" style="padding: 25px;">No rules yet.</td></tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div><!-- /.wa-hub -->
    </section>
</div>

<script>
function editRule(r) {
    $('#ruleFormTitle').text('Edit Auto-Reply Rule');
    $('#ruleIdInput').val(r.id);
    $('#ruleKeywordInput').val(r.keyword);
    $('#ruleMatchInput').val(r.match_type);
    $('#ruleReplyInput').val(r.reply_text);
}
function resetRuleForm() {
    $('#ruleFormTitle').text('Create Auto-Reply Keyword Rule');
    $('#ruleIdInput').val('0');
    $('#ruleKeywordInput, #ruleReplyInput').val('');
    $('#ruleMatchInput').val('contains');
}
</script>
