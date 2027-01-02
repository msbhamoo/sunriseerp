<div class="content-wrapper">
    <section class="content">
        <?php $active_tab = 'inbox'; include(__DIR__ . '/_nav.php'); ?>

        <div class="box box-success" style="border-radius: 10px; overflow: hidden;">
            <div class="row" style="margin: 0; min-height: 560px;">
                <!-- Left: Conversations List -->
                <div class="col-md-4" style="border-right: 1px solid #e2e8f0; padding: 0; background: #f8fafc;">
                    <div style="padding: 10px 12px; border-bottom: 1px solid #e2e8f0; background: #fff;">
                        <div style="display: flex; gap: 6px; margin-bottom: 8px;">
                            <input type="text" id="inboxSearch" class="form-control input-sm" placeholder="Search phone or name..." onkeyup="loadConversations()">
                            <button type="button" class="btn btn-success btn-sm" onclick="openNewChatModal()" title="Start New WhatsApp Chat"><i class="fa fa-plus"></i> New</button>
                        </div>
                        <div class="btn-group btn-group-xs" style="margin-bottom: 7px; display: flex;">
                            <button type="button" class="btn btn-success" id="filterAllBtn" onclick="setInboxFilter('all')" style="flex:1;">All</button>
                            <button type="button" class="btn btn-default" id="filterMineBtn" onclick="setInboxFilter('mine')" style="flex:1;">Mine</button>
                            <button type="button" class="btn btn-default" id="filterUnassignedBtn" onclick="setInboxFilter('unassigned')" style="flex:1;">Unassigned</button>
                            <button type="button" class="btn btn-default" id="filterUnreadBtn" onclick="setInboxFilter('unread')" style="flex:1;">Unread</button>
                        </div>
                        <div style="display: flex; gap: 6px;">
                            <select id="filterStatusSel" class="form-control input-sm" style="height: 26px; padding: 2px 6px; font-size: 11.5px;" onchange="loadConversations()">
                                <option value="">All Status</option>
                                <option value="open">Open</option>
                                <option value="pending">Pending</option>
                                <option value="closed">Closed</option>
                            </select>
                            <select id="filterDeptSel" class="form-control input-sm" style="height: 26px; padding: 2px 6px; font-size: 11.5px;" onchange="loadConversations()">
                                <option value="">All Depts</option>
                                <option value="General">General</option>
                                <option value="Admissions">Admissions</option>
                                <option value="Fees">Fees</option>
                                <option value="Academics">Academics</option>
                                <option value="Transport">Transport</option>
                                <option value="Hostel">Hostel</option>
                            </select>
                        </div>
                    </div>
                    <div id="conversationList" style="max-height: 495px; overflow-y: auto;">
                        <div class="text-center text-muted" style="padding: 30px;">Loading conversations...</div>
                    </div>
                </div>

                <!-- Right: Active Chat Thread -->
                <div class="col-md-8" style="padding: 0; display: flex; flex-direction: column; height: 590px; background: #efeae2;">
                    <div id="chatHeader" style="padding: 10px 14px; background: #fff; border-bottom: 1px solid #e2e8f0;">
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 6px;">
                            <div>
                                <strong id="chatContactName">Select a conversation</strong>
                                <small id="chatContactPhone" class="text-muted" style="margin-left: 6px;"></small>
                            </div>
                            <div style="display: flex; align-items: center; gap: 6px;">
                                <span id="chatWindowBadge" class="label label-default" style="display: none;"></span>
                                <button type="button" id="openTplReplyBtn" class="btn btn-xs btn-success" style="display: none;" onclick="openInboxTemplateModal()"><i class="fa fa-file-text-o"></i> Send Template</button>
                            </div>
                        </div>
                        <div id="chatAssignBar" style="display: none; margin-top: 8px; padding-top: 8px; border-top: 1px dashed #e2e8f0; gap: 6px; flex-wrap: wrap; align-items: center;">
                            <small style="color: #64748b; font-weight: 600;"><i class="fa fa-user-o"></i> Assign:</small>
                            <select id="assignStaffSel" class="form-control input-sm" style="width: auto; min-width: 145px; height: 26px; padding: 2px 6px; font-size: 11.5px;" onchange="saveChatMeta()">
                                <option value="0">Unassigned</option>
                                <?php if (!empty($staff_list)) {
                                    foreach ($staff_list as $st) { ?>
                                        <option value="<?php echo intval($st['id']); ?>"><?php echo htmlspecialchars($st['name']); ?></option>
                                    <?php }
                                } ?>
                            </select>
                            <select id="assignDeptSel" class="form-control input-sm" style="width: auto; height: 26px; padding: 2px 6px; font-size: 11.5px;" onchange="saveChatMeta()">
                                <option value="General">General</option>
                                <option value="Admissions">Admissions</option>
                                <option value="Fees">Fees</option>
                                <option value="Academics">Academics</option>
                                <option value="Transport">Transport</option>
                                <option value="Hostel">Hostel</option>
                            </select>
                            <select id="assignStatusSel" class="form-control input-sm" style="width: auto; height: 26px; padding: 2px 6px; font-size: 11.5px;" onchange="saveChatMeta()">
                                <option value="open">Open</option>
                                <option value="pending">Pending</option>
                                <option value="closed">Closed</option>
                            </select>
                            <small id="assignSavedHint" class="text-success" style="display: none; font-size: 11px;"><i class="fa fa-check"></i> Saved</small>
                        </div>
                    </div>

                    <div id="chatMessages" style="flex: 1; overflow-y: auto; padding: 16px;">
                        <div class="text-center text-muted" style="margin-top: 130px;">Choose a contact on the left or click <strong>+ New</strong> to start a chat.</div>
                    </div>

                    <div id="replyComposerWrap" style="padding: 8px 14px 10px 14px; background: #f0f2f5; border-top: 1px solid #e2e8f0;">
                        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 5px; margin-bottom: 6px;">
                            <div style="display: flex; flex-wrap: wrap; gap: 5px;">
                                <button type="button" class="btn btn-xs btn-default" onclick="insertQuickReply('Download your Admit Card here: https://sunriseschool.in/scholarshipregister/check_status')">Admit Card Link</button>
                                <button type="button" class="btn btn-xs btn-default" onclick="insertQuickReply('School office timing is 8:00 AM to 2:00 PM. Helpline: 9783200821, 8696512821')">Office Timing</button>
                                <button type="button" class="btn btn-xs btn-default" onclick="insertQuickReply('Please carry a printed Admit Card and valid School/Photo ID 30 minutes before exam time.')">Exam Instructions</button>
                                <button type="button" class="btn btn-xs btn-default" onclick="insertQuickReply('Thank you for contacting Sunrise International Public School!')">Thank You</button>
                            </div>
                            <div class="btn-group btn-group-xs">
                                <button type="button" class="btn btn-success" id="modeReplyBtn" onclick="setComposerMode('reply')">WhatsApp Reply</button>
                                <button type="button" class="btn btn-default" id="modeNoteBtn" onclick="setComposerMode('note')"><i class="fa fa-sticky-note-o"></i> Internal Note</button>
                            </div>
                        </div>
                        <form id="replyForm" style="display: flex; gap: 8px;">
                            <button type="button" id="attachMediaBtn" class="btn btn-default" onclick="openMediaModal()" title="Send Image / Video / PDF" disabled><i class="fa fa-paperclip"></i></button>
                            <input type="text" id="replyInput" class="form-control" placeholder="Type a reply (within 24h window) or click Send Template..." disabled>
                            <button type="submit" id="replySendBtn" class="btn btn-success" disabled><i class="fa fa-send"></i> Send</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Send Media Attachment Modal -->
<div class="modal fade" id="inboxMediaModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document" style="width: 460px; max-width: 95%;">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header" style="background: #0f172a; color: #fff;">
                <button type="button" class="close" data-dismiss="modal" style="color: #fff;">&times;</button>
                <h4 class="modal-title"><i class="fa fa-paperclip"></i> Send Image, Video or PDF</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Media Type *</label>
                    <select id="inboxMediaType" class="form-control input-sm">
                        <option value="image">Image (JPG, PNG, WEBP — max 5MB)</option>
                        <option value="video">Video (MP4, 3GP — max 16MB)</option>
                        <option value="document">Document / PDF (max 16MB)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="btn btn-default btn-sm" style="cursor: pointer;">
                        <i class="fa fa-upload"></i> Upload File
                        <input type="file" id="inboxMediaFileInput" accept="image/jpeg,image/png,image/webp,video/mp4,video/3gpp,.pdf,.doc,.docx,.xls,.xlsx" style="display: none;" onchange="uploadInboxMedia(this)">
                    </label>
                    <small id="inboxMediaUploadStatus" class="text-muted" style="margin-left: 6px;">Or paste a direct HTTPS link below</small>
                </div>
                <div class="form-group">
                    <label>Media URL *</label>
                    <input type="url" id="inboxMediaUrl" class="form-control input-sm" placeholder="https://...">
                    <input type="hidden" id="inboxMediaFilename" value="">
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label>Caption / Message (Optional)</label>
                    <textarea id="inboxMediaCaption" class="form-control input-sm" rows="2" placeholder="Add a short message or link..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="sendInboxMediaBtn" onclick="submitInboxMedia()"><i class="fa fa-send"></i> Send Attachment</button>
            </div>
        </div>
    </div>
</div>

<!-- Send Template / New Chat Modal -->
<div class="modal fade" id="inboxTemplateModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header" style="background: #16a34a; color: #fff;">
                <button type="button" class="close" data-dismiss="modal" style="color: #fff;">&times;</button>
                <h4 class="modal-title"><i class="fa fa-whatsapp"></i> Send Official Template Message</h4>
            </div>
            <div class="modal-body">
                <div id="inboxStudentPickerBox" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px; margin-bottom: 12px;">
                    <label style="margin-bottom: 4px; font-size: 12.5px;"><i class="fa fa-search text-success"></i> Search &amp; Select Student(s) (Optional)</label>
                    <div class="input-group input-group-sm" style="margin-bottom: 6px;">
                        <input type="text" id="inboxStudentSearch" class="form-control" placeholder="Type student name, admission no. or mobile..." onkeyup="if(event.key==='Enter'){event.preventDefault(); searchInboxStudents();} else {debouncedInboxStudentSearch();}">
                        <span class="input-group-btn">
                            <button type="button" class="btn btn-default" onclick="searchInboxStudents()"><i class="fa fa-search"></i> Search</button>
                        </span>
                    </div>
                    <div id="inboxSelectedWrap" style="display: none; margin-bottom: 6px;">
                        <small class="text-muted" style="display: block; margin-bottom: 4px;"><strong>Selected (<span id="inboxSelectedCount">0</span>):</strong></small>
                        <div id="inboxSelectedChips" style="display: flex; flex-wrap: wrap; gap: 5px;"></div>
                    </div>
                    <div id="inboxStudentResults" style="display: none; max-height: 150px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 6px; background: #fff;"></div>
                </div>

                <div class="row" id="newChatContactFields">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Phone Number <small class="text-muted">(or pick student above)</small></label>
                            <input type="text" id="tplTargetPhone" class="form-control" placeholder="e.g. 9876543210">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Contact Name</label>
                            <input type="text" id="tplTargetName" class="form-control" placeholder="Optional">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Approved Template *</label>
                    <select id="inboxTplSelect" class="form-control" onchange="renderInboxTplVars()">
                        <option value="">-- Choose Approved Template --</option>
                        <?php if (!empty($templates)) {
                            foreach ($templates as $t) { ?>
                                <option value="<?php echo $t['id']; ?>" data-vars="<?php echo intval($t['variables_count']); ?>" data-body="<?php echo htmlspecialchars($t['body_text']); ?>">
                                    <?php echo htmlspecialchars($t['name']); ?> (<?php echo htmlspecialchars($t['language']); ?>)
                                </option>
                            <?php }
                        } ?>
                    </select>
                </div>

                <div id="inboxTplVarsBox"></div>
                <div id="inboxTplPreview" style="display: none; background: #efeae2; padding: 10px; border-radius: 8px; margin-top: 10px;">
                    <div id="inboxTplPreviewInner" style="background: #fff; padding: 8px 10px; border-radius: 6px; white-space: pre-wrap; font-size: 13px;"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="sendInboxTplBtn" onclick="submitInboxTemplate()"><i class="fa fa-paper-plane"></i> Send Template</button>
            </div>
        </div>
    </div>
</div>

<script>
var activePhone = '';
var activeName = '';
var inboxFilter = 'all';
var composerMode = 'reply';

function setInboxFilter(mode) {
    inboxFilter = mode;
    $('#filterAllBtn').toggleClass('btn-success', mode === 'all').toggleClass('btn-default', mode !== 'all');
    $('#filterMineBtn').toggleClass('btn-success', mode === 'mine').toggleClass('btn-default', mode !== 'mine');
    $('#filterUnassignedBtn').toggleClass('btn-success', mode === 'unassigned').toggleClass('btn-default', mode !== 'unassigned');
    $('#filterUnreadBtn').toggleClass('btn-success', mode === 'unread').toggleClass('btn-default', mode !== 'unread');
    loadConversations();
}

function setComposerMode(mode) {
    composerMode = mode;
    var isNote = (mode === 'note');
    $('#modeReplyBtn').toggleClass('btn-success', !isNote).toggleClass('btn-default', isNote);
    $('#modeNoteBtn').toggleClass('btn-warning', isNote).toggleClass('btn-default', !isNote);
    $('#replyComposerWrap').css('background', isNote ? '#fef3c7' : '#f0f2f5');
    $('#replyInput').attr('placeholder', isNote ? 'Write a private staff-only note (NOT sent to WhatsApp)...' : 'Type a reply (within 24h window) or click Send Template...');
    $('#replySendBtn').toggleClass('btn-warning', isNote).toggleClass('btn-success', !isNote)
        .html(isNote ? '<i class="fa fa-sticky-note-o"></i> Save Note' : '<i class="fa fa-send"></i> Send');
    $('#attachMediaBtn').toggle(!isNote);
}

function saveChatMeta() {
    if (!activePhone) return;
    $.post('<?php echo site_url("admin/whatsapphub/assign_conversation"); ?>', {
        phone: activePhone,
        assigned_to: $('#assignStaffSel').val(),
        department: $('#assignDeptSel').val(),
        status: $('#assignStatusSel').val()
    }, function(res) {
        if (res && res.ok) {
            $('#assignSavedHint').fadeIn(150).delay(1200).fadeOut(300);
            loadConversations();
        }
    }, 'json');
}

function insertQuickReply(text) {
    if ($('#replyInput').prop('disabled')) return;
    $('#replyInput').val(text).focus();
}

$(document).ready(function() {
    loadConversations();
    setInterval(function() {
        loadConversations();
        if (activePhone) loadMessages(activePhone, false);
    }, 10000);
});

function loadConversations() {
    $.getJSON('<?php echo site_url("admin/whatsapphub/fetch_conversations"); ?>', {
        search: $('#inboxSearch').val(),
        scope: inboxFilter,
        status: $('#filterStatusSel').val(),
        department: $('#filterDeptSel').val()
    }, function(res) {
        var html = '';
        $.each(res.conversations || [], function(_, c) {
            var unread = parseInt(c.unread_count || 0, 10);
            var isActive = (c.contact_phone === activePhone);
            var statusLbl = c.chat_status || 'open';
            var statusClass = statusLbl === 'closed' ? 'label-default' : (statusLbl === 'pending' ? 'label-warning' : 'label-info');
            var metaBadges = '<span class="label ' + statusClass + '" style="font-size:9.5px; padding:1px 5px;">' + statusLbl + '</span> ';
            if (c.department && c.department !== 'General') {
                metaBadges += '<span class="label label-default" style="font-size:9.5px; padding:1px 5px; background:#e2e8f0; color:#334155;">' + $('<div>').text(c.department).html() + '</span> ';
            }
            if (c.assigned_name) {
                metaBadges += '<small style="font-size:10px; color:#15803d;"><i class="fa fa-user-o"></i> ' + $('<div>').text(c.assigned_name).html() + '</small>';
            } else {
                metaBadges += '<small style="font-size:10px; color:#94a3b8;">Unassigned</small>';
            }
            html += '<div onclick="openChat(\'' + c.contact_phone + '\', \'' + (c.contact_name || '').replace(/'/g, '') + '\', ' + (c.window_open ? 'true' : 'false') + ')" ' +
                'style="padding: 10px 12px; border-bottom: 1px solid #e2e8f0; cursor: pointer; background: ' + (isActive ? '#dcfce7' : '#fff') + ';">' +
                '<div style="display:flex; justify-content:space-between;">' +
                    '<strong>' + $('<div>').text(c.contact_name || c.contact_phone).html() + '</strong>' +
                    (unread > 0 ? '<span class="badge bg-green">' + unread + '</span>' : '<small class="text-muted">' + (c.last_at || '').substring(5, 16) + '</small>') +
                '</div>' +
                '<div style="font-size: 12px; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin: 2px 0;">' + $('<div>').text(c.last_body || '').html() + '</div>' +
                '<div style="display:flex; flex-wrap:wrap; align-items:center; gap:4px;">' + metaBadges + '</div>' +
            '</div>';
        });
        $('#conversationList').html(html || '<div class="text-center text-muted" style="padding: 30px;">No conversations match this filter.</div>');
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
    $('#openTplReplyBtn').show();
    $('#chatAssignBar').css('display', 'flex');
    $('#replyInput, #replySendBtn, #attachMediaBtn').prop('disabled', false);
    loadConversations();
    loadMessages(phone, true);
}

function loadMessages(phone, scrollBottom) {
    $.getJSON('<?php echo site_url("admin/whatsapphub/fetch_messages"); ?>', { phone: phone }, function(res) {
        if (res.meta) {
            $('#assignStaffSel').val(String(res.meta.assigned_to || 0));
            $('#assignDeptSel').val(res.meta.department || 'General');
            $('#assignStatusSel').val(res.meta.status || 'open');
        }

        var timeline = [];
        $.each(res.messages || [], function(_, m) {
            timeline.push({ kind: 'msg', ts: m.created_at || '', data: m });
        });
        $.each(res.notes || [], function(_, n) {
            timeline.push({ kind: 'note', ts: n.created_at || '', data: n });
        });
        timeline.sort(function(a, b) {
            return a.ts < b.ts ? -1 : (a.ts > b.ts ? 1 : 0);
        });

        var html = '';
        $.each(timeline, function(_, item) {
            if (item.kind === 'note') {
                var n = item.data;
                html += '<div style="display:flex; justify-content:center; margin-bottom: 10px;">' +
                    '<div style="max-width: 82%; padding: 7px 12px; border-radius: 8px; background: #fef3c7; border: 1px solid #fcd34d; color: #78350f; font-size: 12.5px; white-space: pre-wrap;">' +
                        '<div style="font-size:10px; font-weight:700; text-transform:uppercase; margin-bottom:2px;"><i class="fa fa-lock"></i> Internal Note &bull; ' + $('<div>').text(n.staff_name || 'Staff').html() + ' &bull; ' + (n.created_at || '').substring(5, 16) + '</div>' +
                        $('<div>').text(n.note_text || '').html() +
                    '</div>' +
                '</div>';
                return;
            }
            var m = item.data;
            var isOut = (m.direction === 'outbound');
            var tick = '';
            if (isOut) {
                if (m.status === 'read') tick = ' <span style="color:#2563eb;">&#10003;&#10003;</span>';
                else if (m.status === 'delivered') tick = ' <span style="color:#64748b;">&#10003;&#10003;</span>';
                else if (m.status === 'failed') tick = ' <span style="color:#dc2626;" title="' + $('<div>').text(m.error_message || '').html() + '">! Failed</span>';
                else tick = ' <span style="color:#64748b;">&#10003;</span>';
            }
            var byAgent = (isOut && m.sent_by_name) ? (' &bull; ' + $('<div>').text(m.sent_by_name).html()) : '';
            var mediaHtml = '';
            if (m.media_url) {
                var safeUrl = $('<div>').text(m.media_url).html();
                if (m.message_type === 'image') {
                    mediaHtml = '<div style="margin-bottom:6px;"><a href="' + safeUrl + '" target="_blank"><img src="' + safeUrl + '" style="max-width:260px; max-height:220px; border-radius:6px; display:block;" alt="Image"></a></div>';
                } else if (m.message_type === 'video') {
                    mediaHtml = '<div style="margin-bottom:6px;"><video src="' + safeUrl + '" controls style="max-width:260px; max-height:220px; border-radius:6px; display:block;"></video></div>';
                } else {
                    mediaHtml = '<div style="margin-bottom:6px;"><a href="' + safeUrl + '" target="_blank" class="btn btn-xs btn-default"><i class="fa fa-file-pdf-o text-danger"></i> Open Attachment</a></div>';
                }
            }
            html += '<div style="display:flex; justify-content:' + (isOut ? 'flex-end' : 'flex-start') + '; margin-bottom: 10px;">' +
                '<div style="max-width: 72%; padding: 8px 12px; border-radius: 8px; background: ' + (isOut ? '#d9fdd3' : '#fff') + '; box-shadow: 0 1px 2px rgba(0,0,0,0.1); white-space: pre-wrap; font-size: 13px;">' +
                    mediaHtml +
                    $('<div>').text(m.body_text || '').html() +
                    '<div style="font-size: 10px; color: #64748b; text-align: right; margin-top: 3px;">' + (m.created_at || '').substring(11, 16) + byAgent + tick + '</div>' +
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
    if (composerMode === 'note') {
        $.post('<?php echo site_url("admin/whatsapphub/add_note"); ?>', {
            phone: activePhone,
            note: msg
        }, function(res) {
            $('#replySendBtn').prop('disabled', false);
            if (res && res.ok) {
                $('#replyInput').val('');
                loadMessages(activePhone, true);
            } else {
                alert('Could not save note: ' + ((res && res.error) || 'Unknown error'));
            }
        }, 'json');
        return;
    }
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
            alert('Send failed: ' + (res.error || '24h window may be closed; click Send Template instead.'));
        }
    }, 'json');
});

function openMediaModal() {
    if (!activePhone) return;
    $('#inboxMediaUrl').val('');
    $('#inboxMediaCaption').val('');
    $('#inboxMediaFilename').val('');
    $('#inboxMediaFileInput').val('');
    $('#inboxMediaUploadStatus').text('Or paste a direct HTTPS link below');
    $('#inboxMediaModal').modal('show');
}

function uploadInboxMedia(input) {
    if (!input.files || !input.files[0]) return;
    var fd = new FormData();
    fd.append('file', input.files[0]);
    $('#inboxMediaUploadStatus').text('Uploading...');
    $.ajax({
        url: '<?php echo site_url("admin/whatsapphub/upload_media"); ?>',
        type: 'POST',
        data: fd,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(res) {
            if (res && res.ok) {
                $('#inboxMediaType').val(res.media_type);
                $('#inboxMediaUrl').val(res.url);
                $('#inboxMediaFilename').val(res.filename || '');
                $('#inboxMediaUploadStatus').html('<span class="text-success"><i class="fa fa-check"></i> Uploaded</span>');
            } else {
                $('#inboxMediaUploadStatus').html('<span class="text-danger">' + $('<div>').text((res && res.error) || 'Upload failed').html() + '</span>');
            }
        },
        error: function() {
            $('#inboxMediaUploadStatus').html('<span class="text-danger">Upload failed.</span>');
        }
    });
}

function submitInboxMedia() {
    var mediaUrl = $.trim($('#inboxMediaUrl').val());
    if (!activePhone || !mediaUrl) {
        alert('Please upload a file or paste a media URL.');
        return;
    }
    $('#sendInboxMediaBtn').prop('disabled', true);
    $.post('<?php echo site_url("admin/whatsapphub/send_media_reply"); ?>', {
        phone: activePhone,
        name: activeName,
        media_type: $('#inboxMediaType').val(),
        media_url: mediaUrl,
        caption: $('#inboxMediaCaption').val(),
        filename: $('#inboxMediaFilename').val()
    }, function(res) {
        $('#sendInboxMediaBtn').prop('disabled', false);
        if (res && res.ok) {
            $('#inboxMediaModal').modal('hide');
            loadMessages(activePhone, true);
        } else {
            alert('Failed: ' + ((res && res.error) || '24h reply window may be closed; use a Template instead.'));
        }
    }, 'json');
}

var inboxSelectedStudents = {};
var inboxStudentTimer = null;

function debouncedInboxStudentSearch() {
    clearTimeout(inboxStudentTimer);
    inboxStudentTimer = setTimeout(searchInboxStudents, 300);
}

function searchInboxStudents() {
    var q = $.trim($('#inboxStudentSearch').val());
    var $box = $('#inboxStudentResults');
    $box.show().html('<div style="padding:8px 10px; color:#64748b; font-size:12px;">Searching...</div>');
    $.getJSON('<?php echo site_url("admin/whatsapphub/search_students"); ?>', { q: q }, function(res) {
        if (!res || !res.ok || !res.students || res.students.length === 0) {
            $box.html('<div style="padding:8px 10px; color:#64748b; font-size:12px;">No active students found.</div>');
            return;
        }
        var html = '';
        $.each(res.students, function(_, st) {
            var checked = inboxSelectedStudents[st.id] ? 'checked' : '';
            var safeName = $('<div>').text(st.name || '').html();
            var safePhone = $('<div>').text(st.phone || '').html();
            var safeMeta = $('<div>').text((st.class_name || '') + (st.admission_no ? ' | Adm: ' + st.admission_no : '') + (st.phone ? ' | ' + st.phone : ' | No Phone')).html();
            html += '<label style="display:flex; align-items:center; gap:8px; padding:6px 10px; margin:0; border-bottom:1px solid #f1f5f9; cursor:pointer; font-weight:normal; font-size:12px;">' +
                '<input type="checkbox" class="inbox-student-cb" value="' + st.id + '" ' + checked + ' ' +
                'data-name="' + safeName + '" data-phone="' + safePhone + '" ' +
                'onchange="toggleInboxStudentPick(this)">' +
                '<span><strong>' + safeName + '</strong> <small class="text-muted">' + safeMeta + '</small></span>' +
            '</label>';
        });
        $box.html(html);
    });
}

function toggleInboxStudentPick(cb) {
    var id = $(cb).val();
    var phone = String($(cb).data('phone') || '');
    if (cb.checked) {
        if (!phone) {
            alert('This student has no phone number saved.');
            cb.checked = false;
            return;
        }
        inboxSelectedStudents[id] = { id: id, name: String($(cb).data('name') || ''), phone: phone };
    } else {
        delete inboxSelectedStudents[id];
    }
    renderInboxSelectedStudents();
}

function removeInboxStudent(id) {
    delete inboxSelectedStudents[id];
    $('.inbox-student-cb[value="' + id + '"]').prop('checked', false);
    renderInboxSelectedStudents();
}

function renderInboxSelectedStudents() {
    var keys = Object.keys(inboxSelectedStudents);
    $('#inboxSelectedCount').text(keys.length);
    if (keys.length === 0) {
        $('#inboxSelectedWrap').hide();
        $('#inboxSelectedChips').empty();
        $('#sendInboxTplBtn').html('<i class="fa fa-paper-plane"></i> Send Template');
        return;
    }
    var html = '';
    $.each(keys, function(_, id) {
        var st = inboxSelectedStudents[id];
        html += '<span class="label label-success" style="display:inline-flex; align-items:center; gap:5px; padding:4px 8px; font-size:11px;">' +
            $('<div>').text(st.name).html() +
            ' <a href="javascript:void(0)" onclick="removeInboxStudent(\'' + id + '\')" style="color:#fff; text-decoration:none; font-weight:bold;">&times;</a>' +
        '</span>';
    });
    $('#inboxSelectedChips').html(html);
    $('#inboxSelectedWrap').show();
    $('#sendInboxTplBtn').html('<i class="fa fa-paper-plane"></i> Send to ' + keys.length + ' Student' + (keys.length > 1 ? 's' : ''));
    if (keys.length === 1) {
        var only = inboxSelectedStudents[keys[0]];
        $('#tplTargetPhone').val(only.phone);
        $('#tplTargetName').val(only.name);
    }
}

function openNewChatModal() {
    inboxSelectedStudents = {};
    $('#inboxStudentSearch').val('');
    $('#inboxStudentResults').hide().empty();
    renderInboxSelectedStudents();
    $('#inboxStudentPickerBox').show();
    $('#tplTargetPhone').val('');
    $('#tplTargetName').val('');
    $('#inboxTplSelect').val('');
    $('#inboxTplVarsBox').empty();
    $('#inboxTplPreview').hide();
    $('#inboxTemplateModal').modal('show');
}

function openInboxTemplateModal() {
    inboxSelectedStudents = {};
    renderInboxSelectedStudents();
    $('#inboxStudentPickerBox').hide();
    $('#tplTargetPhone').val(activePhone);
    $('#tplTargetName').val(activeName);
    $('#inboxTplSelect').val('');
    $('#inboxTplVarsBox').empty();
    $('#inboxTplPreview').hide();
    $('#inboxTemplateModal').modal('show');
}

function renderInboxTplVars() {
    var opt = $('#inboxTplSelect option:selected');
    var count = parseInt(opt.data('vars') || 0, 10);
    var html = '';
    for (var i = 1; i <= count; i++) {
        html += '<div class="form-group"><label>Variable {{' + i + '}}</label><input type="text" class="form-control input-sm inbox-tpl-var" data-idx="' + i + '" onkeyup="updateInboxTplPreview()"></div>';
    }
    $('#inboxTplVarsBox').html(html);
    updateInboxTplPreview();
}

function updateInboxTplPreview() {
    var body = $('#inboxTplSelect option:selected').data('body') || '';
    if (!body) { $('#inboxTplPreview').hide(); return; }
    var out = body;
    $('.inbox-tpl-var').each(function(idx) {
        out = out.split('{{' + (idx + 1) + '}}').join($(this).val() || ('{{' + (idx + 1) + '}}'));
    });
    $('#inboxTplPreview').show();
    $('#inboxTplPreviewInner').text(out);
}

function submitInboxTemplate() {
    var tplId = $('#inboxTplSelect').val();
    if (!tplId) {
        alert('Please choose an approved template.');
        return;
    }

    var targets = [];
    var pickedKeys = Object.keys(inboxSelectedStudents);
    if (pickedKeys.length > 0) {
        $.each(pickedKeys, function(_, id) {
            targets.push(inboxSelectedStudents[id]);
        });
    } else {
        var phone = $.trim($('#tplTargetPhone').val());
        var name = $.trim($('#tplTargetName').val());
        if (!phone) {
            alert('Select at least one student or enter a phone number.');
            return;
        }
        targets.push({ phone: phone, name: name });
    }

    var params = [];
    $('.inbox-tpl-var').each(function() { params.push($(this).val() || ''); });
    var preview = $('#inboxTplPreviewInner').text();

    var sent = 0, failed = 0, idx = 0, lastErr = '';
    $('#sendInboxTplBtn').prop('disabled', true).text('Sending...');

    function sendNext() {
        if (idx >= targets.length) {
            $('#sendInboxTplBtn').prop('disabled', false).html('<i class="fa fa-paper-plane"></i> Send Template');
            $('#inboxTemplateModal').modal('hide');
            if (targets.length === 1 && sent === 1) {
                openChat(String(targets[0].phone).replace(/\D+/g, '').replace(/^(\d{10})$/, '91$1'), targets[0].name || '', false);
            } else {
                alert('Done! Sent: ' + sent + ', Failed: ' + failed + (lastErr ? ('\nLast error: ' + lastErr) : ''));
                loadConversations();
            }
            return;
        }
        var tgt = targets[idx++];
        $('#sendInboxTplBtn').text('Sending ' + idx + '/' + targets.length + '...');
        $.post('<?php echo site_url("admin/whatsapphub/send_template_inbox"); ?>', {
            phone: tgt.phone,
            name: tgt.name || '',
            template_id: tplId,
            params: JSON.stringify(params),
            preview: preview
        }, function(res) {
            if (res && res.ok) {
                sent++;
            } else {
                failed++;
                lastErr = (res && res.error) ? res.error : 'Unknown error';
            }
            sendNext();
        }, 'json').fail(function() {
            failed++;
            lastErr = 'Network error';
            sendNext();
        });
    }
    sendNext();
}
</script>
