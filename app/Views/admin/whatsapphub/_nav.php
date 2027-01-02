<?php $active_tab = $active_tab ?? 'index'; ?>
<style>
.wa-hub { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; color: #0f172a; }
.wa-topbar {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-top: 3px solid #16a34a;
    border-radius: 12px;
    padding: 14px 20px;
    margin-bottom: 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 14px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
}
.wa-brand { display: flex; align-items: center; gap: 12px; }
.wa-brand-icon {
    width: 42px; height: 42px; border-radius: 10px;
    background: linear-gradient(135deg, #22c55e, #15803d);
    color: #fff; display: inline-flex; align-items: center; justify-content: center;
    font-size: 22px; flex-shrink: 0;
}
.wa-brand-title { margin: 0; font-size: 17px; font-weight: 700; color: #0f172a; line-height: 1.2; }
.wa-brand-badge {
    display: inline-block; background: #dcfce7; color: #15803d;
    font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 999px;
    text-transform: uppercase; letter-spacing: 0.4px; margin-left: 6px; vertical-align: middle;
}
.wa-brand-sub { font-size: 12px; color: #64748b; margin-top: 2px; }
.wa-tabs { display: flex; flex-wrap: wrap; gap: 6px; }
.wa-tab {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 600;
    color: #475569; background: #f8fafc; border: 1px solid #e2e8f0;
    text-decoration: none !important; transition: all 0.15s ease;
}
.wa-tab:hover { background: #f1f5f9; color: #0f172a; }
.wa-tab.active { background: #16a34a; color: #ffffff !important; border-color: #16a34a; box-shadow: 0 2px 6px rgba(22, 163, 74, 0.25); }

.wa-banner {
    border-radius: 10px; padding: 12px 18px; margin-bottom: 18px;
    display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;
    font-size: 13px;
}
.wa-banner-warn { background: #fffbeb; border: 1px solid #fde68a; color: #92400e; }
.wa-banner-ok { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; }
.wa-btn-primary {
    display: inline-flex; align-items: center; gap: 6px;
    background: #16a34a; color: #fff !important; border: none; border-radius: 7px;
    padding: 7px 14px; font-size: 12.5px; font-weight: 600; cursor: pointer; text-decoration: none !important;
}
.wa-btn-primary:hover { background: #15803d; }
.wa-btn-dark {
    display: inline-flex; align-items: center; gap: 6px;
    background: #0f172a; color: #fff !important; border: none; border-radius: 7px;
    padding: 7px 14px; font-size: 12.5px; font-weight: 600; cursor: pointer; text-decoration: none !important;
}
.wa-btn-dark:hover { background: #1e293b; }

.wa-stat-grid {
    display: grid;
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 20px;
}
@media (max-width: 1199px) { .wa-stat-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
@media (max-width: 640px) { .wa-stat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
.wa-stat-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 16px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
}
.wa-stat-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
.wa-stat-label { font-size: 12px; font-weight: 600; color: #64748b; }
.wa-stat-icon {
    width: 32px; height: 32px; border-radius: 8px;
    display: inline-flex; align-items: center; justify-content: center; font-size: 14px;
}
.wa-stat-val { font-size: 26px; font-weight: 700; color: #0f172a; line-height: 1.1; }

.wa-card {
    background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04); margin-bottom: 18px; overflow: hidden;
}
.wa-card-header {
    padding: 14px 18px; border-bottom: 1px solid #f1f5f9;
    display: flex; justify-content: space-between; align-items: center; gap: 10px;
}
.wa-card-title { margin: 0; font-size: 15px; font-weight: 700; color: #0f172a; }
.wa-card-body { padding: 16px 18px; }

.wa-copy-row { display: flex; gap: 6px; align-items: center; }
.wa-copy-row input {
    flex: 1; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 7px;
    padding: 7px 10px; font-size: 12px; font-family: monospace; color: #0f172a; min-width: 0;
}
.wa-copy-btn {
    background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 7px;
    padding: 7px 11px; font-size: 12px; font-weight: 600; color: #334155; cursor: pointer; white-space: nowrap;
}
.wa-copy-btn:hover { background: #e2e8f0; }

.wa-steps-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin-bottom: 18px; }
@media (max-width: 767px) { .wa-steps-grid { grid-template-columns: 1fr; } }
.wa-step {
    background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px 16px;
    display: flex; gap: 12px; align-items: flex-start;
}
.wa-step-num {
    width: 26px; height: 26px; border-radius: 999px; background: #dcfce7; color: #15803d;
    font-weight: 700; font-size: 13px; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
}
</style>

<div class="wa-hub">
<div class="wa-topbar">
    <div class="wa-brand">
        <span class="wa-brand-icon"><i class="fa fa-whatsapp"></i></span>
        <div>
            <h4 class="wa-brand-title">WhatsApp Business Hub <span class="wa-brand-badge">Meta Official Cloud API</span></h4>
            <div class="wa-brand-sub">Templates, Official Broadcast Campaigns &amp; Two-Way Team Inbox</div>
        </div>
    </div>
    <div class="wa-tabs">
        <?php if ($this->rbac->hasPrivilege('whatsapp_hub_overview', 'can_view')) { ?>
            <a href="<?php echo site_url('admin/whatsapphub'); ?>" class="wa-tab <?php echo $active_tab === 'index' ? 'active' : ''; ?>"><i class="fa fa-th-large"></i> Overview</a>
        <?php } ?>
        <?php if ($this->rbac->hasPrivilege('whatsapp_hub_inbox', 'can_view')) { ?>
            <a href="<?php echo site_url('admin/whatsapphub/inbox'); ?>" class="wa-tab <?php echo $active_tab === 'inbox' ? 'active' : ''; ?>"><i class="fa fa-comments"></i> Team Inbox</a>
        <?php } ?>
        <?php if ($this->rbac->hasPrivilege('whatsapp_hub_campaigns', 'can_view')) { ?>
            <a href="<?php echo site_url('admin/whatsapphub/campaigns'); ?>" class="wa-tab <?php echo $active_tab === 'campaigns' ? 'active' : ''; ?>"><i class="fa fa-bullhorn"></i> Broadcasts</a>
        <?php } ?>
        <?php if ($this->rbac->hasPrivilege('whatsapp_hub_templates', 'can_view')) { ?>
            <a href="<?php echo site_url('admin/whatsapphub/templates'); ?>" class="wa-tab <?php echo $active_tab === 'templates' ? 'active' : ''; ?>"><i class="fa fa-file-text-o"></i> Templates</a>
        <?php } ?>
        <?php if ($this->rbac->hasPrivilege('whatsapp_hub_automations', 'can_view')) { ?>
            <a href="<?php echo site_url('admin/whatsapphub/automations'); ?>" class="wa-tab <?php echo $active_tab === 'automations' ? 'active' : ''; ?>"><i class="fa fa-bolt"></i> Auto-Bot</a>
        <?php } ?>
        <?php if ($this->rbac->hasPrivilege('whatsapp_hub_settings', 'can_view')) { ?>
            <a href="<?php echo site_url('admin/whatsapphub/settings'); ?>" class="wa-tab <?php echo $active_tab === 'settings' ? 'active' : ''; ?>"><i class="fa fa-cog"></i> Meta API Setup</a>
        <?php } ?>
    </div>
</div>
<script>
function waCopyText(val, btn) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(val);
    } else {
        var tmp = document.createElement('input');
        tmp.value = val;
        document.body.appendChild(tmp);
        tmp.select();
        document.execCommand('copy');
        document.body.removeChild(tmp);
    }
    var orig = btn.innerHTML;
    btn.innerHTML = '<i class="fa fa-check text-success"></i> Copied';
    setTimeout(function() { btn.innerHTML = orig; }, 1500);
}
</script>
