<?php $active_tab = $active_tab ?? 'index'; ?>
<div class="box box-solid" style="border-radius: 10px; margin-bottom: 18px; border-top: 3px solid #16a34a;">
    <div class="box-body" style="padding: 12px 18px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <span style="background: #dcfce7; color: #15803d; width: 38px; height: 38px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 20px;">
                <i class="fa fa-whatsapp"></i>
            </span>
            <div>
                <h4 style="margin: 0; font-weight: 700; color: #0f172a;">WhatsApp Business Hub <small class="label label-success" style="font-size: 10px; vertical-align: middle;">Meta Official Cloud API</small></h4>
                <small class="text-muted">WATI-style Templates, Broadcast Campaigns &amp; Two-Way Team Inbox</small>
            </div>
        </div>
        <div class="btn-group">
            <a href="<?php echo site_url('admin/whatsapphub'); ?>" class="btn btn-sm <?php echo $active_tab === 'index' ? 'btn-success' : 'btn-default'; ?>"><i class="fa fa-dashboard"></i> Overview</a>
            <a href="<?php echo site_url('admin/whatsapphub/inbox'); ?>" class="btn btn-sm <?php echo $active_tab === 'inbox' ? 'btn-success' : 'btn-default'; ?>"><i class="fa fa-comments"></i> Team Inbox</a>
            <a href="<?php echo site_url('admin/whatsapphub/campaigns'); ?>" class="btn btn-sm <?php echo $active_tab === 'campaigns' ? 'btn-success' : 'btn-default'; ?>"><i class="fa fa-bullhorn"></i> Broadcasts</a>
            <a href="<?php echo site_url('admin/whatsapphub/templates'); ?>" class="btn btn-sm <?php echo $active_tab === 'templates' ? 'btn-success' : 'btn-default'; ?>"><i class="fa fa-file-text-o"></i> Templates</a>
            <a href="<?php echo site_url('admin/whatsapphub/settings'); ?>" class="btn btn-sm <?php echo $active_tab === 'settings' ? 'btn-success' : 'btn-default'; ?>"><i class="fa fa-cog"></i> Meta API Setup</a>
        </div>
    </div>
</div>
