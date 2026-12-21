<div class="content-wrapper">
    <section class="content">
        <?php $active_tab = 'index'; include(__DIR__ . '/_nav.php'); ?>
        <?php echo $this->session->flashdata('msg'); ?>

        <?php $is_connected = !empty($settings['access_token']) && !empty($settings['phone_number_id']); ?>
        <?php if (!$is_connected) { ?>
            <div class="wa-banner wa-banner-warn">
                <div>
                    <i class="fa fa-plug"></i> <strong>Meta Cloud API is not connected yet.</strong> Connect your WABA ID, Phone Number ID &amp; Permanent Token to start sending official WhatsApp messages.
                </div>
                <a href="<?php echo site_url('admin/whatsapphub/settings'); ?>" class="wa-btn-dark"><i class="fa fa-cog"></i> Configure Meta API Credentials</a>
            </div>

            <div class="wa-steps-grid">
                <div class="wa-step">
                    <span class="wa-step-num">1</span>
                    <div>
                        <strong style="font-size: 13px;">Connect Meta Cloud API</strong>
                        <div style="font-size: 12px; color: #64748b; margin-top: 2px;">Enter your WABA ID, Phone ID &amp; Token in <a href="<?php echo site_url('admin/whatsapphub/settings'); ?>">Meta API Setup</a>.</div>
                    </div>
                </div>
                <div class="wa-step">
                    <span class="wa-step-num">2</span>
                    <div>
                        <strong style="font-size: 13px;">Sync or Create Templates</strong>
                        <div style="font-size: 12px; color: #64748b; margin-top: 2px;">Pull approved Utility/Admit Card templates in <a href="<?php echo site_url('admin/whatsapphub/templates'); ?>">Templates</a>.</div>
                    </div>
                </div>
                <div class="wa-step">
                    <span class="wa-step-num">3</span>
                    <div>
                        <strong style="font-size: 13px;">Send Broadcasts &amp; Chat</strong>
                        <div style="font-size: 12px; color: #64748b; margin-top: 2px;">Reach all candidates with zero ban risk in <a href="<?php echo site_url('admin/whatsapphub/campaigns'); ?>">Broadcasts</a>.</div>
                    </div>
                </div>
            </div>
        <?php } else { ?>
            <div class="wa-banner wa-banner-ok">
                <div>
                    <i class="fa fa-check-circle"></i> <strong>Connected:</strong>
                    <?php echo htmlspecialchars($settings['business_name'] ?: 'WhatsApp Business'); ?>
                    <?php if (!empty($settings['display_phone'])) { ?>
                        (<?php echo htmlspecialchars($settings['display_phone']); ?>)
                    <?php } ?>
                    &bull; Phone ID: <code><?php echo htmlspecialchars($settings['phone_number_id']); ?></code>
                </div>
                <a href="<?php echo site_url('admin/whatsapphub/campaigns'); ?>" class="wa-btn-primary"><i class="fa fa-paper-plane"></i> New Broadcast</a>
            </div>
        <?php } ?>

        <div class="wa-stat-grid">
            <div class="wa-stat-card">
                <div class="wa-stat-top">
                    <span class="wa-stat-label">Total Sent</span>
                    <span class="wa-stat-icon" style="background: #dcfce7; color: #16a34a;"><i class="fa fa-paper-plane"></i></span>
                </div>
                <div class="wa-stat-val"><?php echo intval($stats['messages_sent']); ?></div>
            </div>
            <div class="wa-stat-card">
                <div class="wa-stat-top">
                    <span class="wa-stat-label">Delivered</span>
                    <span class="wa-stat-icon" style="background: #e0f2fe; color: #0284c7;"><i class="fa fa-check"></i></span>
                </div>
                <div class="wa-stat-val"><?php echo intval($stats['messages_delivered']); ?></div>
            </div>
            <div class="wa-stat-card">
                <div class="wa-stat-top">
                    <span class="wa-stat-label">Read (Blue Tick)</span>
                    <span class="wa-stat-icon" style="background: #dbeafe; color: #2563eb;"><i class="fa fa-check-circle"></i></span>
                </div>
                <div class="wa-stat-val"><?php echo intval($stats['messages_read']); ?></div>
            </div>
            <div class="wa-stat-card">
                <div class="wa-stat-top">
                    <span class="wa-stat-label">Failed</span>
                    <span class="wa-stat-icon" style="background: #fee2e2; color: #dc2626;"><i class="fa fa-exclamation-triangle"></i></span>
                </div>
                <div class="wa-stat-val"><?php echo intval($stats['messages_failed']); ?></div>
            </div>
            <div class="wa-stat-card">
                <div class="wa-stat-top">
                    <span class="wa-stat-label">Unread Replies</span>
                    <span class="wa-stat-icon" style="background: #fef3c7; color: #d97706;"><i class="fa fa-comments"></i></span>
                </div>
                <div class="wa-stat-val"><?php echo intval($stats['unread_inbox']); ?></div>
            </div>
            <div class="wa-stat-card">
                <div class="wa-stat-top">
                    <span class="wa-stat-label">Estimated Spend</span>
                    <span class="wa-stat-icon" style="background: #f3e8ff; color: #7c3aed;"><i class="fa fa-inr"></i></span>
                </div>
                <div class="wa-stat-val"><?php echo htmlspecialchars($stats['currency_symbol'] ?? '₹'); ?><?php echo number_format(floatval($stats['total_cost'] ?? 0), 2); ?></div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="wa-card">
                    <div class="wa-card-header">
                        <h3 class="wa-card-title"><i class="fa fa-bar-chart text-success"></i> 7-Day Message Activity</h3>
                        <?php
                        $sentTotal = max(1, intval($stats['messages_sent']));
                        $delivPct = round((intval($stats['messages_delivered']) / $sentTotal) * 100);
                        $readPct = round((intval($stats['messages_read']) / $sentTotal) * 100);
                        ?>
                        <div style="font-size: 12px; color: #475569;">
                            Delivery Rate: <strong class="text-info"><?php echo intval($stats['messages_sent']) > 0 ? $delivPct . '%' : '0%'; ?></strong>
                            &nbsp;|&nbsp;
                            Read Rate: <strong class="text-primary"><?php echo intval($stats['messages_sent']) > 0 ? $readPct . '%' : '0%'; ?></strong>
                        </div>
                    </div>
                    <div class="wa-card-body">
                        <?php
                        $maxBar = 1;
                        foreach (($daily ?? array()) as $d) {
                            $m = max($d['sent'], $d['inbound']);
                            if ($m > $maxBar) $maxBar = $m;
                        }
                        ?>
                        <div style="display: grid; grid-template-columns: repeat(7, 1fr); gap: 10px; align-items: end; height: 130px; padding-top: 10px;">
                            <?php foreach (($daily ?? array()) as $d) {
                                $hSent = round(($d['sent'] / $maxBar) * 90);
                                $hIn = round(($d['inbound'] / $maxBar) * 90);
                            ?>
                                <div style="text-align: center;">
                                    <div style="display: flex; justify-content: center; align-items: flex-end; gap: 4px; height: 95px;">
                                        <div title="Sent: <?php echo $d['sent']; ?>" style="width: 14px; height: <?php echo max(4, $hSent); ?>px; background: #16a34a; border-radius: 4px 4px 0 0;"></div>
                                        <div title="Replies: <?php echo $d['inbound']; ?>" style="width: 14px; height: <?php echo max(4, $hIn); ?>px; background: #3b82f6; border-radius: 4px 4px 0 0;"></div>
                                    </div>
                                    <div style="font-size: 11px; color: #64748b; margin-top: 6px;"><?php echo htmlspecialchars($d['label']); ?></div>
                                </div>
                            <?php } ?>
                        </div>
                        <div style="margin-top: 10px; font-size: 11.5px; color: #64748b; display: flex; gap: 16px;">
                            <span><span style="display:inline-block;width:10px;height:10px;background:#16a34a;border-radius:2px;"></span> Outbound Sent</span>
                            <span><span style="display:inline-block;width:10px;height:10px;background:#3b82f6;border-radius:2px;"></span> Inbound Replies</span>
                        </div>
                    </div>
                </div>

                <div class="wa-card">
                    <div class="wa-card-header">
                        <h3 class="wa-card-title"><i class="fa fa-bullhorn text-success"></i> Recent Broadcast Campaigns</h3>
                        <a href="<?php echo site_url('admin/whatsapphub/campaigns'); ?>" class="wa-btn-primary"><i class="fa fa-plus"></i> New Broadcast</a>
                    </div>
                    <div class="wa-card-body" style="padding: 0;">
                        <div class="table-responsive" style="margin: 0; border: none;">
                            <table class="table table-hover" style="margin-bottom: 0;">
                                <thead style="background: #f8fafc;">
                                    <tr>
                                        <th>Campaign</th>
                                        <th>Template</th>
                                        <th>Audience</th>
                                        <th>Sent</th>
                                        <th>Delivered</th>
                                        <th>Read</th>
                                        <th>Cost</th>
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
                                                <td><strong><?php echo htmlspecialchars($stats['currency_symbol'] ?? '₹'); ?><?php echo number_format(floatval($c['total_cost'] ?? 0), 2); ?></strong></td>
                                                <td><small class="text-muted"><?php echo date('d M, H:i', strtotime($c['created_at'])); ?></small></td>
                                            </tr>
                                        <?php }
                                    } else { ?>
                                        <tr>
                                            <td colspan="8" class="text-center text-muted" style="padding: 36px 15px;">
                                                <i class="fa fa-paper-plane-o" style="font-size: 24px; color: #cbd5e1; display: block; margin-bottom: 8px;"></i>
                                                No campaigns sent yet. Click <strong>New Broadcast</strong> to send your first official campaign.
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="wa-card">
                    <div class="wa-card-header">
                        <h3 class="wa-card-title"><i class="fa fa-pie-chart text-purple"></i> Cost Breakdown by Category</h3>
                    </div>
                    <div class="wa-card-body" style="padding: 12px 18px;">
                        <?php $sym = htmlspecialchars($stats['currency_symbol'] ?? '₹'); ?>
                        <div style="display:flex; justify-content:space-between; padding: 6px 0; border-bottom: 1px solid #f1f5f9;">
                            <span>Utility <small class="text-muted">(Fees, Exams, Holidays)</small></span>
                            <strong><?php echo $sym . number_format(floatval($stats['cost_utility'] ?? 0), 2); ?></strong>
                        </div>
                        <div style="display:flex; justify-content:space-between; padding: 6px 0; border-bottom: 1px solid #f1f5f9;">
                            <span>Marketing <small class="text-muted">(Admissions, Events)</small></span>
                            <strong><?php echo $sym . number_format(floatval($stats['cost_marketing'] ?? 0), 2); ?></strong>
                        </div>
                        <div style="display:flex; justify-content:space-between; padding: 6px 0; border-bottom: 1px solid #f1f5f9;">
                            <span>Authentication <small class="text-muted">(OTP / PIN)</small></span>
                            <strong><?php echo $sym . number_format(floatval($stats['cost_authentication'] ?? 0), 2); ?></strong>
                        </div>
                        <div style="display:flex; justify-content:space-between; padding: 6px 0;">
                            <span>Service Replies <small class="text-muted">(24h Inbox Window)</small></span>
                            <strong class="text-success">Free (<?php echo $sym . number_format(floatval($stats['cost_service'] ?? 0), 2); ?>)</strong>
                        </div>
                    </div>
                </div>

                <div class="wa-card">
                    <div class="wa-card-header">
                        <h3 class="wa-card-title"><i class="fa fa-link text-primary"></i> Meta Webhook Endpoint</h3>
                    </div>
                    <div class="wa-card-body">
                        <p class="text-muted" style="font-size: 12.5px; line-height: 1.5;">
                            Paste these into <strong>Meta Developers &rarr; WhatsApp &rarr; Configuration</strong> to receive live delivery ticks &amp; parent replies in your Team Inbox:
                        </p>
                        <div class="form-group">
                            <label style="font-size: 12px; color: #475569;">Callback URL</label>
                            <div class="wa-copy-row">
                                <input type="text" readonly value="<?php echo htmlspecialchars($webhook_url); ?>" onclick="this.select()">
                                <button type="button" class="wa-copy-btn" onclick="waCopyText(<?php echo htmlspecialchars(json_encode($webhook_url)); ?>, this)"><i class="fa fa-copy"></i> Copy</button>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="font-size: 12px; color: #475569;">Verify Token</label>
                            <div class="wa-copy-row">
                                <input type="text" readonly value="<?php echo htmlspecialchars($settings['verify_token'] ?? ''); ?>" onclick="this.select()">
                                <button type="button" class="wa-copy-btn" onclick="waCopyText(<?php echo htmlspecialchars(json_encode($settings['verify_token'] ?? '')); ?>, this)"><i class="fa fa-copy"></i> Copy</button>
                            </div>
                        </div>
                        <a href="<?php echo site_url('admin/whatsapphub/settings'); ?>" class="btn btn-default btn-sm btn-block" style="border-radius: 7px;"><i class="fa fa-cog"></i> Edit API Settings</a>
                    </div>
                </div>
            </div>
        </div>
        </div><!-- /.wa-hub -->
    </section>
</div>
