<div class="content-wrapper">
    <section class="content">
        <?php $active_tab = 'index'; include(__DIR__ . '/_nav.php'); ?>
        <?php echo $this->session->flashdata('msg'); ?>

        <?php if (empty($settings['access_token']) || empty($settings['phone_number_id'])) { ?>
            <div class="alert alert-warning" style="border-radius: 8px;">
                <i class="fa fa-plug"></i> <strong>Meta Cloud API not connected yet.</strong>
                <a href="<?php echo site_url('admin/whatsapphub/settings'); ?>" class="btn btn-xs btn-warning" style="margin-left: 10px;">Configure Meta API Credentials</a>
            </div>
        <?php } else { ?>
            <div class="alert alert-success" style="border-radius: 8px; background: #f0fdf4; color: #166534; border-color: #bbf7d0;">
                <i class="fa fa-check-circle"></i> <strong>Connected:</strong>
                <?php echo htmlspecialchars($settings['business_name'] ?: 'WhatsApp Business'); ?>
                <?php if (!empty($settings['display_phone'])) { ?>
                    (<?php echo htmlspecialchars($settings['display_phone']); ?>)
                <?php } ?>
                &bull; Phone ID: <code><?php echo htmlspecialchars($settings['phone_number_id']); ?></code>
            </div>
        <?php } ?>

        <div class="row">
            <div class="col-md-2 col-sm-4 col-xs-6">
                <div class="small-box bg-green" style="border-radius: 8px;">
                    <div class="inner"><h3><?php echo intval($stats['messages_sent']); ?></h3><p>Total Sent</p></div>
                    <div class="icon"><i class="fa fa-paper-plane"></i></div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4 col-xs-6">
                <div class="small-box bg-aqua" style="border-radius: 8px;">
                    <div class="inner"><h3><?php echo intval($stats['messages_delivered']); ?></h3><p>Delivered</p></div>
                    <div class="icon"><i class="fa fa-check"></i></div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4 col-xs-6">
                <div class="small-box bg-blue" style="border-radius: 8px;">
                    <div class="inner"><h3><?php echo intval($stats['messages_read']); ?></h3><p>Read (Blue Tick)</p></div>
                    <div class="icon"><i class="fa fa-check-circle"></i></div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4 col-xs-6">
                <div class="small-box bg-red" style="border-radius: 8px;">
                    <div class="inner"><h3><?php echo intval($stats['messages_failed']); ?></h3><p>Failed</p></div>
                    <div class="icon"><i class="fa fa-exclamation-triangle"></i></div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4 col-xs-6">
                <div class="small-box bg-yellow" style="border-radius: 8px;">
                    <div class="inner"><h3><?php echo intval($stats['unread_inbox']); ?></h3><p>Unread Replies</p></div>
                    <div class="icon"><i class="fa fa-comments"></i></div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4 col-xs-6">
                <div class="small-box bg-purple" style="border-radius: 8px;">
                    <div class="inner"><h3><?php echo intval($stats['templates_approved']); ?> / <?php echo intval($stats['templates_total']); ?></h3><p>Approved Templates</p></div>
                    <div class="icon"><i class="fa fa-file-text"></i></div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="box box-default" style="border-radius: 10px;">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-bullhorn"></i> Recent Broadcast Campaigns</h3>
                        <a href="<?php echo site_url('admin/whatsapphub/campaigns'); ?>" class="btn btn-xs btn-success pull-right"><i class="fa fa-plus"></i> New Broadcast</a>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Campaign</th>
                                    <th>Template</th>
                                    <th>Audience</th>
                                    <th>Sent</th>
                                    <th>Delivered</th>
                                    <th>Read</th>
                                    <th>Failed</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($campaigns)) {
                                    foreach ($campaigns as $c) { ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($c['title']); ?></strong></td>
                                            <td><code><?php echo htmlspecialchars($c['template_name']); ?></code></td>
                                            <td><span class="label label-info"><?php echo htmlspecialchars(ucfirst($c['audience_type'])); ?></span></td>
                                            <td><?php echo intval($c['sent_count']); ?> / <?php echo intval($c['total_count']); ?></td>
                                            <td class="text-info"><strong><?php echo intval($c['delivered_count']); ?></strong></td>
                                            <td class="text-primary"><strong><?php echo intval($c['read_count']); ?></strong></td>
                                            <td class="text-danger"><?php echo intval($c['failed_count']); ?></td>
                                            <td><small><?php echo date('d M Y H:i', strtotime($c['created_at'])); ?></small></td>
                                        </tr>
                                    <?php }
                                } else { ?>
                                    <tr><td colspan="8" class="text-center text-muted" style="padding: 25px;">No campaigns sent yet.</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="box box-default" style="border-radius: 10px;">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-link"></i> Meta Webhook Endpoint</h3>
                    </div>
                    <div class="box-body">
                        <p class="text-muted small">Paste these into <strong>Meta Developers &rarr; WhatsApp &rarr; Configuration</strong> to receive live delivery receipts &amp; parent replies in your Team Inbox:</p>
                        <div class="form-group">
                            <label>Callback URL</label>
                            <input type="text" class="form-control input-sm" readonly value="<?php echo htmlspecialchars($webhook_url); ?>" onclick="this.select()">
                        </div>
                        <div class="form-group">
                            <label>Verify Token</label>
                            <input type="text" class="form-control input-sm" readonly value="<?php echo htmlspecialchars($settings['verify_token'] ?? ''); ?>" onclick="this.select()">
                        </div>
                        <a href="<?php echo site_url('admin/whatsapphub/settings'); ?>" class="btn btn-default btn-sm btn-block"><i class="fa fa-cog"></i> Edit API Settings</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
