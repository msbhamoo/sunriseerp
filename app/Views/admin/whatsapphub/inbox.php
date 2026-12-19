<div class="content-wrapper">
    <section class="content">
        <?php $active_tab = 'inbox'; include(__DIR__ . '/_nav.php'); ?>

        <div class="box box-success" style="border-radius: 10px; overflow: hidden;">
            <div class="row" style="margin: 0; min-height: 540px;">
                <!-- Left: Conversations List -->
                <div class="col-md-4" style="border-right: 1px solid #e2e8f0; padding: 0; background: #f8fafc;">
                    <div style="padding: 12px; border-bottom: 1px solid #e2e8f0; background: #fff;">
                        <input type="text" id="inboxSearch" class="form-control input-sm" placeholder="Search phone or name..." onkeyup="loadConversations()">
                    </div>
                    <div id="conversationList" style="max-height: 490px; overflow-y: auto;">
                        <div class="text-center text-muted" style="padding: 30px;">Loading conversations...</div>
                    </div>
                </div>

                <!-- Right: Active Chat Thread -->
                <div class="col-md-8" style="padding: 0; display: flex; flex-direction: column; height: 540px; background: #efeae2;">
                    <div id="chatHeader" style="padding: 12px 16px; background: #fff; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <strong id="chatContactName">Select a conversation</strong>
                            <small id="chatContactPhone" class="text-muted" style="margin-left: 6px;"></small>
                        </div>
                        <span id="chatWindowBadge" class="label label-default" style="display: none;"></span>
                    </div>

                    <div id="chatMessages" style="flex: 1; overflow-y: auto; padding: 16px;">
                        <div class="text-center text-muted" style="margin-top: 120px;">Choose a contact on the left to view WhatsApp chat history.</div>
                    </div>

                    <div style="padding: 10px 14px; background: #f0f2f5; border-top: 1px solid #e2e8f0;">
                        <form id="replyForm" style="display: flex; gap: 8px;">
                            <input type="text" id="replyInput" class="form-control" placeholder="Type a reply (allowed within 24h of parent's last message)..." disabled>
                            <button type="submit" id="replySendBtn" class="btn btn-success" disabled><i class="fa fa-send"></i> Send</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
var activePhone = '';
var activeName = '';

$(document).ready(function() {
    loadConversations();
    setInterval(function() {
        loadConversations();
        if (activePhone) loadMessages(activePhone, false);
    }, 10000);
});

function loadConversations() {
    $.getJSON('<?php echo site_url("admin/whatsapphub/fetch_conversations"); ?>', { search: $('#inboxSearch').val() }, function(res) {
        var html = '';
        $.each(res.conversations || [], function(_, c) {
            var isActive = (c.contact_phone === activePhone);
            var unread = parseInt(c.unread_count || 0, 10);
            html += '<div onclick="openChat(\'' + c.contact_phone + '\', \'' + (c.contact_name || '').replace(/'/g, '') + '\', ' + (c.window_open ? 'true' : 'false') + ')" ' +
                'style="padding: 12px 14px; border-bottom: 1px solid #e2e8f0; cursor: pointer; background: ' + (isActive ? '#dcfce7' : '#fff') + ';">' +
                '<div style="display:flex; justify-content:space-between;">' +
                    '<strong>' + (c.contact_name || c.contact_phone) + '</strong>' +
                    (unread > 0 ? '<span class="badge bg-green">' + unread + '</span>' : '<small class="text-muted">' + (c.last_at || '').substring(5, 16) + '</small>') +
                '</div>' +
                '<div style="font-size: 12px; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">' + (c.last_body || '') + '</div>' +
            '</div>';
        });
        $('#conversationList').html(html || '<div class="text-center text-muted" style="padding: 30px;">No conversations yet.</div>');
    });
}

function openChat(phone, name, windowOpen) {
    activePhone = phone;
    activeName = name;
    $('#chatContactName').text(name || phone);
    $('#chatContactPhone').text('+' + phone);
    $('#chatWindowBadge').show()
        .removeClass('label-success label-warning')
        .addClass(windowOpen ? 'label-success' : 'label-warning')
        .text(windowOpen ? '24h Reply Window Open' : '24h Window Closed (Use Template)');
    $('#replyInput, #replySendBtn').prop('disabled', false);
    loadConversations();
    loadMessages(phone, true);
}

function loadMessages(phone, scrollBottom) {
    $.getJSON('<?php echo site_url("admin/whatsapphub/fetch_messages"); ?>', { phone: phone }, function(res) {
        var html = '';
        $.each(res.messages || [], function(_, m) {
            var isOut = (m.direction === 'outbound');
            var tick = '';
            if (isOut) {
                if (m.status === 'read') tick = ' <span style="color:#2563eb;">&#10003;&#10003;</span>';
                else if (m.status === 'delivered') tick = ' <span style="color:#64748b;">&#10003;&#10003;</span>';
                else if (m.status === 'failed') tick = ' <span style="color:#dc2626;">! Failed</span>';
                else tick = ' <span style="color:#64748b;">&#10003;</span>';
            }
            html += '<div style="display:flex; justify-content:' + (isOut ? 'flex-end' : 'flex-start') + '; margin-bottom: 10px;">' +
                '<div style="max-width: 72%; padding: 8px 12px; border-radius: 8px; background: ' + (isOut ? '#d9fdd3' : '#fff') + '; box-shadow: 0 1px 2px rgba(0,0,0,0.1); white-space: pre-wrap; font-size: 13px;">' +
                    $('<div>').text(m.body_text || '').html() +
                    '<div style="font-size: 10px; color: #64748b; text-align: right; margin-top: 3px;">' + (m.created_at || '').substring(11, 16) + tick + '</div>' +
                '</div>' +
            '</div>';
        });
        var box = $('#chatMessages');
        box.html(html || '<div class="text-center text-muted">No messages yet.</div>');
        if (scrollBottom) box.scrollTop(box[0].scrollHeight);
    });
}

$('#replyForm').on('submit', function(e) {
    e.preventDefault();
    var msg = $.trim($('#replyInput').val());
    if (!activePhone || !msg) return;
    $('#replySendBtn').prop('disabled', true);
    $.post('<?php echo site_url("admin/whatsapphub/send_reply"); ?>', {
        phone: activePhone,
        name: activeName,
        message: msg
    }, function(res) {
        $('#replySendBtn').prop('disabled', false);
        if (res.ok) {
            $('#replyInput').val('');
            loadMessages(activePhone, true);
        } else {
            alert('Send failed: ' + (res.error || '24h window may be closed; send a template from Broadcasts.'));
        }
    }, 'json');
});
</script>
