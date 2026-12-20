<div class="content-wrapper">
    <section class="content">
        <?php $active_tab = 'settings'; include(__DIR__ . '/_nav.php'); ?>
        <?php echo $this->session->flashdata('msg'); ?>

        <div class="row">
            <div class="col-md-7">
                <div class="wa-card">
                    <div class="wa-card-header">
                        <h3 class="wa-card-title"><i class="fa fa-key text-success"></i> Meta WhatsApp Cloud API Credentials</h3>
                        <button type="button" class="wa-btn-dark" onclick="testMetaConnection()"><i class="fa fa-plug"></i> Test Connection</button>
                    </div>
                    <form action="<?php echo site_url('admin/whatsapphub/settings'); ?>" method="POST">
                        <div class="wa-card-body">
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
                                <small class="text-muted">Generate a Permanent Token from Meta Business Settings &rarr; System Users (<code>whatsapp_business_messaging</code> &amp; <code>whatsapp_business_management</code>).</small>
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
                                        <input type="text" name="business_name" class="form-control" value="<?php echo htmlspecialchars($settings['business_name'] ?? ''); ?>" placeholder="Sunrise School">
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

                            <hr style="margin: 16px 0;">
                            <h5 style="font-weight: 700; margin-bottom: 10px;"><i class="fa fa-inr text-success"></i> Meta Per-Message Pricing (For Cost Tracking)</h5>
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Currency</label>
                                        <input type="text" name="currency_symbol" class="form-control input-sm" value="<?php echo htmlspecialchars($settings['currency_symbol'] ?? '₹'); ?>">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Utility</label>
                                        <input type="number" step="0.0001" name="rate_utility" class="form-control input-sm" value="<?php echo htmlspecialchars($settings['rate_utility'] ?? '0.1150'); ?>">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Marketing</label>
                                        <input type="number" step="0.0001" name="rate_marketing" class="form-control input-sm" value="<?php echo htmlspecialchars($settings['rate_marketing'] ?? '0.7800'); ?>">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Auth</label>
                                        <input type="number" step="0.0001" name="rate_authentication" class="form-control input-sm" value="<?php echo htmlspecialchars($settings['rate_authentication'] ?? '0.1150'); ?>">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Service (24h)</label>
                                        <input type="number" step="0.0001" name="rate_service" class="form-control input-sm" value="<?php echo htmlspecialchars($settings['rate_service'] ?? '0.0000'); ?>">
                                    </div>
                                </div>
                            </div>

                            <div style="margin-top: 14px; padding-top: 14px; border-top: 1px solid #f1f5f9;">
                                <button type="submit" class="wa-btn-primary" style="padding: 9px 18px; font-size: 13.5px;"><i class="fa fa-save"></i> Save Meta API Settings</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-5">
                <div class="wa-card">
                    <div class="wa-card-header">
                        <h3 class="wa-card-title"><i class="fa fa-book text-info"></i> Quick Setup Guide (Meta Cloud API)</h3>
                    </div>
                    <div class="wa-card-body" style="font-size: 13px; line-height: 1.65;">
                        <ol style="padding-left: 18px; margin-bottom: 12px;">
                            <li>Go to <strong>developers.facebook.com</strong> &rarr; Create App &rarr; Select <strong>Business</strong> &rarr; Add <strong>WhatsApp</strong> product.</li>
                            <li>Under <strong>WhatsApp &rarr; API Setup</strong>, add your school's phone number and copy the <strong>Phone Number ID</strong> and <strong>WABA ID</strong>.</li>
                            <li>In <strong>Meta Business Settings &rarr; System Users</strong>, create an Admin System User and generate a <strong>Permanent Access Token</strong>.</li>
                            <li>Under <strong>WhatsApp &rarr; Configuration &rarr; Webhook</strong>, paste:</li>
                        </ol>
                        <div class="form-group">
                            <label style="font-size: 12px;">Callback URL</label>
                            <div class="wa-copy-row">
                                <input type="text" readonly value="<?php echo htmlspecialchars($webhook_url); ?>" onclick="this.select()">
                                <button type="button" class="wa-copy-btn" onclick="waCopyText(<?php echo htmlspecialchars(json_encode($webhook_url)); ?>, this)"><i class="fa fa-copy"></i> Copy</button>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="font-size: 12px;">Verify Token</label>
                            <div class="wa-copy-row">
                                <input type="text" readonly value="<?php echo htmlspecialchars($settings['verify_token'] ?? ''); ?>" onclick="this.select()">
                                <button type="button" class="wa-copy-btn" onclick="waCopyText(<?php echo htmlspecialchars(json_encode($settings['verify_token'] ?? '')); ?>, this)"><i class="fa fa-copy"></i> Copy</button>
                            </div>
                        </div>
                        <p class="text-muted" style="font-size: 12px; margin-bottom: 0;">5. Subscribe to the <strong><code>messages</code></strong> webhook field to receive delivery receipts &amp; parent replies.</p>
                    </div>
                </div>
            </div>
        </div>
        </div><!-- /.wa-hub -->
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
