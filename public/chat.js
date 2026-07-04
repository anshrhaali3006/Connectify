document.addEventListener('DOMContentLoaded', function () {
    const socket = io();
    const messageForm = document.getElementById('message-form');
    const msgInput = document.getElementById('msg-input');
    const messagesDiv = document.getElementById('messages');
    const roomNameDisplay = document.getElementById('room-name-display');
    const currentUsernameDisplay = document.getElementById('current-username');
    const userList = document.getElementById('user-list');
    const onlineCountElement = document.getElementById('online-count');
    const typingIndicator = document.getElementById('typing-indicator');
    const typingText = document.getElementById('typing-text');
    const fileUploadBtn = document.getElementById('file-upload-btn');
    const fileInput = document.getElementById('file-input');
    const sidebar = document.querySelector('.sidebar');
    const toggle = document.querySelector('.sidebar-toggle');

    let typingTimeout;
    let messageHistory = [];
    let replyToMessage = null;

    // 🔹 Get username and room from URL
    const urlParams = new URLSearchParams(window.location.search);
    let username = urlParams.get('username');
    let room = urlParams.get('room');

    // 🔹 Sanitize values (remove newlines or extra spaces)
    username = username.replace(/[\n\r]/g, '').trim();
    room = room.replace(/[\n\r]/g, '').trim();

    // 🔹 Update chat UI
    document.title = `${room} - ${username}`;
    roomNameDisplay.textContent = room;
    currentUsernameDisplay.textContent = username;

    // ----------------- rest of your chat.js remains unchanged -----------------


    if (toggle) {
        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('expanded');
            if (sidebar.classList.contains('expanded')) {
                document.addEventListener('click', closeSidebar);
            } else {
                document.removeEventListener('click', closeSidebar);
            }
        });
    }

    function closeSidebar(e) {
        if (!sidebar.contains(e.target) && e.target !== toggle) {
            sidebar.classList.remove('expanded');
            document.removeEventListener('click', closeSidebar);
        }
    }

    document.getElementById('exitChatBtn').addEventListener('click', function () {
        window.location.href = 'index.html';
    });

    msgInput.addEventListener('input', () => {
        if (msgInput.value.trim() !== '') {
            socket.emit('typing', { username, room });
            clearTimeout(typingTimeout);
            typingTimeout = setTimeout(() => {
                socket.emit('stopTyping', { username, room });
            }, 2000);
        } else {
            socket.emit('stopTyping', { username, room });
        }
    });

    msgInput.addEventListener('blur', () => {
        socket.emit('stopTyping', { username, room });
    });

    socket.on('typing', (data) => {
        typingText.innerHTML = `<span>${data.username}</span> <div class="typing-dots"><span></span><span></span><span></span></div>`;
        typingIndicator.classList.add('active');
    });

    socket.on('stopTyping', () => {
        typingIndicator.classList.remove('active');
    });

    fileUploadBtn.addEventListener('click', () => {
        fileInput.click();
    });

    fileInput.addEventListener('change', async () => {
        if (!fileInput.files[0]) return;

        const file = fileInput.files[0];
        const filename = file.name;
        const isImage = /\.(jpeg|jpg|gif|png)$/i.test(filename);
        const formData = new FormData();
        formData.append('file', file);
        formData.append('userId', socket.id);
        formData.append('username', username);

        try {
            const response = await fetch('/upload', { method: 'POST', body: formData });

            if (!response.ok) {
                const errorText = await response.text();
                throw new Error(`Upload failed (${response.status}): ${errorText || 'Unknown error'}`);
            }

            const { url: fileUrl, filename: originalFilename } = await response.json();

            socket.emit('sendFile', {
                url: fileUrl,
                filename: originalFilename,
                room,
                isImage,
                replyTo: replyToMessage?.id
            });

            clearReply();
            smoothScrollToBottom();
        } catch (err) {
            console.error('Upload failed:', err);
            const messageElement = createMessageElement({
                id: null,
                user: 'System',
                text: `Upload failed: ${err.message || 'Server error'}`,
                time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
                isSystem: true,
                timestamp: Date.now()
            });
            messagesDiv.appendChild(messageElement);
            smoothScrollToBottom();
        } finally {
            fileInput.value = '';
        }
    });

    messageForm.addEventListener('submit', e => {
        e.preventDefault();
        const message = msgInput.value.trim();

        if (message) {
            socket.emit('sendMessage', {
                message,
                room,
                replyTo: replyToMessage?.id
            });

            socket.emit('stopTyping', { username, room });
            msgInput.value = '';
            msgInput.focus();
            clearReply();
        }
    });

    function setupReplyHandlers() {
        document.querySelectorAll('.message').forEach(messageEl => {
            messageEl.addEventListener('contextmenu', (e) => {
                e.preventDefault();
                const messageId = messageEl.dataset.messageId;
                const message = messageHistory.find(m => m.id == messageId);

                if (message && message.user !== 'System') {
                    replyToMessage = message;
                    showReplyPreview(message);
                }
            });
        });
    }

    function showReplyPreview(message) {
        const existingPreview = document.querySelector('.reply-preview');
        if (existingPreview) existingPreview.remove();

        const preview = document.createElement('div');
        preview.className = 'reply-preview';

        let previewText = stripTags(message.text || message.message);
        if (previewText.length > 30) {
            previewText = previewText.substring(0, 30) + '...';
        }

        preview.innerHTML = `
            <div class="reply-preview-content">
                <div class="reply-sender">Replying to ${message.user}</div>
                <div class="reply-content">${previewText}</div>
            </div>
            <div class="cancel-reply"><i class="fas fa-times"></i></div>
        `;

        messageForm.parentNode.insertBefore(preview, messageForm);

        preview.querySelector('.cancel-reply').addEventListener('click', clearReply);
    }

    function clearReply() {
        replyToMessage = null;
        const preview = document.querySelector('.reply-preview');
        if (preview) preview.remove();
    }

    function openUserProfile(username, userId) {
        // Remove any existing profile modal
        const existingModal = document.querySelector('.profile-modal');
        if (existingModal) existingModal.remove();

        // Create profile modal
        const modal = document.createElement('div');
        modal.className = 'profile-modal';
        modal.innerHTML = `
            <div class="profile-modal-content">
                <span class="close-profile">&times;</span>
                <h2>User Profile</h2>
                <p><strong>Username:</strong> ${username}</p>
                <p><strong>User ID:</strong> ${userId}</p>
                <p><strong>Room:</strong> ${room}</p>
                <p><strong>Status:</strong> Online</p>
            </div>
        `;

        document.body.appendChild(modal);

        // Close modal when clicking the close button
        modal.querySelector('.close-profile').addEventListener('click', () => {
            modal.remove();
        });

        // Close modal when clicking outside
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.remove();
            }
        });
    }

    socket.on('connect', () => {
        socket.emit('join', { username, room });
    });

    socket.on('messageHistory', (messages) => {
        messagesDiv.innerHTML = '';
        messageHistory = [];

        messages.forEach(data => {
            const messageData = {
                id: data.timestamp,
                user: data.user,
                text: data.text || (data.file_url ?
                    data.is_image ?
                        `<img src="${data.file_url}" class="chat-image" alt="Uploaded image">` :
                        `<a href="${data.file_url}" target="_blank" class="file-link"><i class="fas fa-file me-1"></i>${data.file_name}</a>`
                    : ''),
                time: data.time,
                timestamp: data.timestamp,
                replyTo: data.replyTo,
                isSystem: data.isSystem || false
            };

            messageHistory.push(messageData);
            const messageElement = createMessageElement(messageData);
            messagesDiv.appendChild(messageElement);
        });

        smoothScrollToBottom();
        setupReplyHandlers();
    });

    socket.on('message', data => {
        const messageData = {
            id: data.timestamp,
            user: data.user,
            text: data.text,
            time: data.time,
            timestamp: data.timestamp || Date.now(),
            replyTo: data.replyTo,
            isSystem: data.isSystem || false
        };

        messageHistory.push(messageData);
        const messageElement = createMessageElement(messageData);
        messagesDiv.appendChild(messageElement);
        smoothScrollToBottom();
        setupReplyHandlers();
    });

    socket.on('fileMessage', data => {
        const messageData = {
            id: data.timestamp,
            user: data.user,
            text: data.isImage ?
                `<img src="${data.url}" class="chat-image" alt="Uploaded image">` :
                `<a href="${data.url}" target="_blank" class="file-link"><i class="fas fa-file me-1"></i>${data.filename}</a>`,
            time: data.time,
            timestamp: data.timestamp || Date.now(),
            replyTo: data.replyTo
        };

        messageHistory.push(messageData);
        const messageElement = createMessageElement(messageData);
        messagesDiv.appendChild(messageElement);
        smoothScrollToBottom();
        setupReplyHandlers();
    });

    socket.on('roomUsers', ({ room, users }) => {
        userList.innerHTML = '';
        users.forEach(user => {
            if (user.id === socket.id) return;

            const userElement = document.createElement('div');
            userElement.className = 'user-item';
            userElement.dataset.username = user.username;
            userElement.dataset.userId = user.id;
            userElement.innerHTML = `
                <div class="user-status online"></div>
                <span>${user.username}</span>
            `;

            userElement.addEventListener('click', () => {
                openUserProfile(user.username, user.id);
            });
            userList.appendChild(userElement);
        });

        onlineCountElement.textContent = users.length;
    });

    function createMessageElement(data) {
        const content = data.text || '';
        const messageElement = document.createElement('div');
        messageElement.classList.add('message');
        const time = data.time || new Date(data.timestamp).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

        if (data.isSystem) {
            messageElement.classList.add('system-message');
            messageElement.innerHTML = `
                <div class="small">${content}</div>
                <div class="text-center small mt-1">${time}</div>
            `;
            messageElement.dataset.messageId = data.id || data.timestamp;
            return messageElement;
        }

        const isCurrentUser = data.user === username;
        messageElement.classList.add(isCurrentUser ? 'user-message' : 'other-message');
        messageElement.dataset.messageId = data.id || data.timestamp;

        let replyContent = '';
        if (data.replyTo) {
            const repliedMessage = messageHistory.find(m => m.id == data.replyTo);
            if (repliedMessage) {
                let previewText = stripTags(repliedMessage.text || '');
                if (previewText.length > 30) {
                    previewText = previewText.substring(0, 30) + '...';
                }

                replyContent = `
                    <div class="reply-message">
                        <div class="reply-sender">${repliedMessage.user}</div>
                        <div class="reply-content">${previewText}</div>
                    </div>
                `;
            }
        }

        messageElement.innerHTML = `
            <div class="message-container">
                ${replyContent}
                <div class="message-text">${content}</div>
                <div class="message-meta">
                    <span class="message-time">${time}</span>
                    <span class="message-sender">${data.user}</span>
                </div>
            </div>
        `;

        return messageElement;
    }

    function smoothScrollToBottom() {
        messagesDiv.scrollTo({
            top: messagesDiv.scrollHeight,
            behavior: 'smooth'
        });
    }

    function formatDate(timestamp) {
        const date = new Date(timestamp);
        const today = new Date();
        const yesterday = new Date(today);
        yesterday.setDate(yesterday.getDate() - 1);

        if (date.toDateString() === today.toDateString()) {
            return 'Today';
        } else if (date.toDateString() === yesterday.toDateString()) {
            return 'Yesterday';
        } else {
            return date.toLocaleDateString([], { month: 'short', day: 'numeric' });
        }
    }

    window.addEventListener('load', () => {
        msgInput.focus();
        setupReplyHandlers();
    });
});
