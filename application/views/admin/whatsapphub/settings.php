<div class="content-wrapper">
    <section class="content">
        <?php $active_tab = 'settings'; include(__DIR__ . '/_nav.php'); ?>
        <?php echo $this->session->flashdata('msg'); ?>

        <div class="row">
            <div class="col-md-7">
                <div class="box box-success" style="border-radius: 10px;">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-key"></i> Meta WhatsApp Cloud API Credentials</h3>
                        <button type="button" class="btn btn-xs btn-info pull-right" onclick="testMetaConnection()"><i class="fa fa-plug"></i> Test Connection</button>
                    </div>
                    <form action="<?php echo site_url('admin/whatsapphub/settings'); ?>" method="POST">
                        <div class="box-body">
                            <div id="testResultBox" style="display: none; margin-bottom: 15px;"></div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>WhatsApp Business Account ID (WABA ID) *</label>
                                        <input type="text" name="waba_id" class="form-control" value="<?php echo htmlspecialchars($settings['waba_id'] ?? ''); ?>" placeholder="e.g. 102938475610293" required>
                                        <small class="text-muted">Required for syncing &amp; creating templates.</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Phone Number ID *</label>
                                        <input type="text" name="phone_number_id" class="form-control" value="<?php echo htmlspecialchars($settings['phone_number_id'] ?? ''); ?>" placeholder="e.g. 112233445566778" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Permanent System User Access Token *</label>
                                <textarea name="access_token" class="form-control" rows="3" placeholder="EAAG..." required><?php echo htmlspecialchars($settings['access_token'] ?? ''); ?></textarea>
                                <small class="text-muted">Generate a Permanent Token from Meta Business Settings &rarr; System Users (with <code>whatsapp_business_messaging</code> &amp; <code>whatsapp_business_management</code> permissions).</small>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Display Phone Number</label>
                                        <input type="text" name="display_phone" class="form-control" value="<?php echo htmlspecialchars($settings['display_phone'] ?? ''); ?>" placeholder="+91 9783200821">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Verified Business Name</label>
                                        <input type="text" name="business_name" class="form-control" value="<?php echo htmlspecialchars($settings['business_name'] ?? ''); ?>" placeholder="Sunrise International Public School">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Graph API Version</label>
                                        <input type="text" name="api_version" class="form-control" value="<?php echo htmlspecialchars($settings['api_version'] ?? 'v21.0'); ?>" placeholder="v21.0">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Webhook Verify Token *</label>
                                        <input type="text" name="verify_token" class="form-control" value="<?php echo htmlspecialchars($settings['verify_token'] ?? ''); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Meta App Secret (Optional)</label>
                                        <input type="password" name="app_secret" class="form-control" value="<?php echo htmlspecialchars($settings['app_secret'] ?? ''); ?>" placeholder="Used to verify webhook signatures">
                                    </div>
                                </div>
                            </div>

                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" name="is_active" value="1" <?php echo !empty($settings['is_active']) ? 'checked' : ''; ?>>
                                    <strong>Enable Official Meta WhatsApp Hub</strong>
                                </label>
                            </div>
                        </div>
                        <div class="box-footer">
                            <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Save Meta API Settings</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-5">
                <div class="box box-info" style="border-radius: 10px;">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-book"></i> Quick Setup Guide (Meta Cloud API)</h3>
                    </div>
                    <div class="box-body" style="font-size: 13px; line-height: 1.6;">
                        <ol style="padding-left: 18px;">
                            <li>Go to <strong>developers.facebook.com</strong> &rarr; Create App &rarr; Select <strong>Business</strong> &rarr; Add <strong>WhatsApp</strong> product.</li>
                            <li>Under <strong>WhatsApp &rarr; API Setup</strong>, add your school's phone number and copy the <strong>Phone Number ID</strong> and <strong>WhatsApp Business Account ID (WABA ID)</strong>.</li>
                            <li>In <strong>Meta Business Settings &rarr; System Users</strong>, create an Admin System User, assign the app &amp; WhatsApp account, and generate a <strong>Permanent Access Token</strong>.</li>
                            <li>Under <strong>WhatsApp &rarr; Configuration &rarr; Webhook</strong>, click <strong>Edit</strong> and enter:
                                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 8px; margin: 6px 0;">
                                    <strong>Callback URL:</strong><br>
                                    <code><?php echo htmlspecialchars($webhook_url); ?></code><br>
                                    <strong>Verify Token:</strong><br>
                                    <code><?php echo htmlspecialchars($settings['verify_token'] ?? ''); ?></code>
                                </div>
                            </li>
                            <li>Click <strong>Manage</strong> on Webhook Fields and subscribe to <strong><code>messages</code></strong> (delivers incoming replies + sent/delivered/read ticks).</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
function testMetaConnection() {
    var box = $('#testResultBox');
    box.show().html('<div class="alert alert-info">Testing connection to Meta Graph API...</div>');
    $.getJSON('<?php echo site_url("admin/whatsapphub/test_connection"); ?>', function(res) {
        if (res.ok && res.data) {
            box.html('<div class="alert alert-success"><strong>Connected!</strong> Number: ' + (res.data.display_phone_number || '') + ' | Name: ' + (res.data.verified_name || '') + ' | Quality: ' + (res.data.quality_rating || 'N/A') + '</div>');
        } else {
            box.html('<div class="alert alert-danger"><strong>Connection Failed:</strong> ' + (res.error || 'Unknown error') + '</div>');
        }
    }).fail(function() {
        box.html('<div class="alert alert-danger">Request failed. Please try again.</div>');
    });
}
</script>
