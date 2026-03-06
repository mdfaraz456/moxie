jQuery(document).ready(function () {
    jQuery('.winHeight').css('height', $(window).height());

    const chatBox = document.getElementById("chatStream");
    if (chatBox) {
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    // Toggle Drawer logic
    $('#toggleInfoBtn, #closeDrawer').click(function () {
        $('#toggleInfoBtn').toggleClass('active');
        $('#dealDetailsPanel').toggleClass('open');
    });

    // Chat Send Logic
    $('.send-btn').click(sendMessage);
    $('.chat-input').keypress(function (e) { if (e.which == 13) sendMessage(); });

    function sendMessage() {
        let text = $('.chat-input').val();
        if (text.trim() != '') {
            appendMessage(text, 'text');
            $('.chat-input').val('');
        }
    }

    // Helper to append message
    window.appendMessage = function (content, type) {
        let time = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        let bubbleContent = content;

        if (type === 'file') {
            bubbleContent = `<div class="file-bubble"><i class="las la-file-alt file-icon"></i> <span>${content}</span></div>`;
        }

        let html = `
            <div class="message-card msg-sent">
                <div class="bubble">${bubbleContent}</div>
                <div class="msg-footer"><span>${time}</span> <i class="las la-check text-muted"></i></div>
            </div>`;
        $('#chatStream').append(html);
        if (chatBox) {
            chatBox.scrollTop = chatBox.scrollHeight;
        }
    }
});

// File Upload Simulation
function handleFileUpload(input) {
    if (input.files && input.files[0]) {
        let fileName = input.files[0].name;
        window.appendMessage(fileName, 'file');
        // toastr.success('File Sent Successfully');
    }
}

// Access Toggle Logic
function toggleAccess(el, docName) {
    if (el.checked) {
        // toastr.success('Access Granted');
        let html = `
            <div class="text-center my-3 fade-in">
                <small class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1 rounded-pill">
                    <i class="las la-unlock me-1"></i> You granted access to "${docName}"
                </small>
            </div>`;
        $('#chatStream').append(html);
        const chatBox = document.getElementById("chatStream");
        if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;
    } else {
        // toastr.warning('Access Revoked');
    }
}

// Chat Filtering Logic
function filterChats(type) {
    $('.chat-filters .nav-link').removeClass('active');
    $(event.target).addClass('active');

    if (type === 'all') {
        $('.chat-item').show();
    } else {
        $('.chat-item').hide();
        $('.' + type).show();
    }
}
