<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat App</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Dark mode styles */
        .dark-mode {
            background-color: #1f2937 !important;
            color: #f9fafb !important;
        }

        .dark-mode .bg-white {
            background-color: #374151 !important;
        }

        .dark-mode .bg-gray-100 {
            background-color: #111827 !important;
        }

        .dark-mode .text-gray-800 {
            color: #f9fafb !important;
        }

        .dark-mode .text-gray-600 {
            color: #d1d5db !important;
        }

        .dark-mode .text-gray-500 {
            color: #9ca3af !important;
        }

        .dark-mode .border-gray-200 {
            border-color: #4b5563 !important;
        }

        .dark-mode .border-gray-300 {
            border-color: #4b5563 !important;
        }

        /* Message backgrounds */
        .dark-mode .bg-gradient-to-br.from-gray-50.to-blue-50 {
            background: linear-gradient(135deg, #374151 0%, #1e40af 100%) !important;
        }

        /* Message bubbles */
        .dark-mode .message-bubble.bg-white {
            background-color: #4b5563 !important;
            border-color: #6b7280 !important;
            color: #f9fafb !important;
        }

        .dark-mode .message-bubble .text-blue-600 {
            color: #93c5fd !important;
        }

        .dark-mode .message-bubble .text-gray-500 {
            color: #9ca3af !important;
        }

        /* Input fields */
        .dark-mode input {
            background-color: #374151 !important;
            border-color: #4b5563 !important;
            color: #f9fafb !important;
        }

        .dark-mode input::placeholder {
            color: #9ca3af !important;
        }

        /* Buttons and hover states */
        .dark-mode .hover\:bg-gray-100:hover {
            background-color: #4b5563 !important;
        }

        .dark-mode .hover\:text-gray-700:hover {
            color: #f9fafb !important;
        }

        /* Search modal */
        .dark-mode #searchModal .bg-white {
            background-color: #374151 !important;
        }

        .dark-mode #searchModal input {
            background-color: #4b5563 !important;
            border-color: #6b7280 !important;
            color: #f9fafb !important;
        }

        /* Quick actions hover */
        .dark-mode .hover\:bg-red-50:hover {
            background-color: #7f1d1d !important;
        }

        .dark-mode .hover\:bg-blue-50:hover {
            background-color: #1e3a8a !important;
        }

        /* Online users */
        .dark-mode .bg-green-100 {
            background-color: #065f46 !important;
        }

        .dark-mode .text-green-800 {
            color: #6ee7b7 !important;
        }

        .dark-mode .bg-blue-100 {
            background-color: #1e40af !important;
        }

        .dark-mode .text-blue-800 {
            color: #93c5fd !important;
        }

        /* Emoji picker */
        .dark-mode #emojiPicker {
            background-color: #374151 !important;
            border-color: #4b5563 !important;
        }

        .dark-mode .emoji-btn:hover {
            background-color: #4b5563 !important;
        }

        /* Typing indicator */
        .dark-mode #typingIndicator {
            background-color: #374151 !important;
            border-color: #4b5563 !important;
        }

        .dark-mode #typingIndicator .text-gray-500 {
            color: #9ca3af !important;
        }

        /* File preview */
        .dark-mode #filePreview {
            background-color: #374151 !important;
            border-color: #4b5563 !important;
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen theme-blue">
    <div class="max-w-6xl mx-auto p-4">
        <!-- Header with Controls -->
        <div class="bg-white rounded-t-lg shadow-sm border-b border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Real-time Chat</h1>
                    <p class="text-gray-600 mt-1">Welcome, {{ auth()->user()->name }}!</p>
                </div>
                <div class="flex items-center space-x-4">

                    <!-- Dark Mode Toggle -->
                    <button id="darkModeToggle"
                        class="p-2 text-gray-500 hover:text-gray-700 rounded-full hover:bg-gray-100">
                        🌙
                    </button>

                    <!-- Search Button -->
                    <button id="searchButton"
                        class="p-2 text-gray-500 hover:text-gray-700 rounded-full hover:bg-gray-100">
                        🔍
                    </button>

                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                        <span class="text-sm text-gray-600" id="connectionStatus">Connected</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Modal -->
        <div id="searchModal"
            class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-start justify-center pt-20">
            <div class="bg-white rounded-lg p-6 w-full max-w-2xl mx-4">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Search Messages</h3>
                    <button id="closeSearch" class="text-gray-500 hover:text-gray-700">✕</button>
                </div>
                <input type="text" id="messageSearch" placeholder="Type to search messages..."
                    class="w-full px-4 py-2 border rounded-lg mb-4">
                <div id="searchResults" class="max-h-96 overflow-y-auto space-y-2"></div>
            </div>
        </div>

        <div class="flex gap-6">
            <!-- Main Chat Area -->
            <div class="flex-1">
                <!-- Messages Container -->
                <div class="bg-white shadow-lg rounded-b-lg mb-6">
                    <div id="messages"
                        class="h-96 overflow-y-auto p-6 space-y-4 bg-gradient-to-br from-gray-50 to-blue-50">
                        @foreach ($messages as $message)
                            <div class="flex {{ $message->user_id == auth()->id() ? 'justify-end' : 'justify-start' }} message-group"
                                data-message-id="{{ $message->id }}">
                                <div
                                    class="max-w-xs lg:max-w-md px-4 py-3 rounded-2xl {{ $message->user_id == auth()->id()
                                        ? 'bg-blue-600 text-white rounded-br-none'
                                        : 'bg-white text-gray-800 border border-gray-200 rounded-bl-none shadow-sm' }} message-bubble">
                                    <div class="flex items-center space-x-2 mb-1">
                                        <span
                                            class="text-xs font-semibold {{ $message->user_id == auth()->id() ? 'text-blue-100' : 'text-blue-600' }}">
                                            {{ $message->user_id == auth()->id() ? 'You' : $message->user->name }}
                                        </span>
                                        <span
                                            class="text-xs {{ $message->user_id == auth()->id() ? 'text-blue-200' : 'text-gray-500' }}">
                                            {{ $message->created_at->format('H:i') }}
                                        </span>
                                    </div>
                                    <p class="text-sm message-content">{{ $message->message }}</p>

                                    <!-- Message Status -->
                                    <div class="flex justify-end items-center mt-1 space-x-1">
                                        @if ($message->user_id == auth()->id())
                                            <span
                                                class="message-status text-xs {{ $message->user_id == auth()->id() ? 'text-blue-200' : 'text-gray-500' }}">
                                                ✓✓
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- File Upload Preview -->
                    <div id="filePreview" class="hidden px-6 py-3 border-t border-gray-200 bg-white">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <img id="filePreviewImage" src="" class="file-preview hidden max-h-20">
                                <div id="filePreviewInfo">
                                    <div id="fileName" class="font-medium text-sm"></div>
                                    <div id="fileSize" class="text-xs text-gray-500"></div>
                                </div>
                            </div>
                            <button id="removeFile" class="text-red-500 hover:text-red-700">✕</button>
                        </div>
                    </div>

                    <!-- Typing Indicator -->
                    <div id="typingIndicator" class="hidden px-6 py-2 border-t border-gray-100 bg-white">
                        <div class="flex items-center space-x-2 text-gray-500">
                            <div class="flex space-x-1">
                                <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></div>
                                <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"
                                    style="animation-delay: 0.1s"></div>
                                <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"
                                    style="animation-delay: 0.2s"></div>
                            </div>
                            <span class="text-sm" id="typingText">Someone is typing...</span>
                        </div>
                    </div>

                    <!-- Message Input -->
                    <form id="sendForm" class="p-6 border-t border-gray-200 bg-white">
                        @csrf
                        <div class="flex space-x-2">
                            <!-- Attachment Button -->
                            <button type="button" id="attachButton"
                                class="p-3 text-gray-500 hover:text-gray-700 rounded-full hover:bg-gray-100">
                                📎
                            </button>

                            <!-- Emoji Button -->
                            <div class="relative">
                                <button type="button" id="emojiButton"
                                    class="p-3 text-gray-500 hover:text-gray-700 rounded-full hover:bg-gray-100">
                                    😊
                                </button>
                                <div id="emojiPicker"
                                    class="hidden absolute bottom-14 left-0 bg-white border rounded-lg shadow-lg p-3 emoji-picker z-50">
                                    <!-- Emojis will be populated by JavaScript -->
                                </div>
                            </div>

                            <div class="flex-1">
                                <input id="msg" name="message"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-full focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-200"
                                    placeholder="Type your message here..." autocomplete="off" maxlength="500">
                                <div class="text-right mt-1">
                                    <span id="charCount" class="text-xs text-gray-500">0/500</span>
                                </div>
                            </div>

                            <!-- Hidden file input -->
                            <input type="file" id="fileInput" class="hidden"
                                accept="image/*,video/*,.pdf,.doc,.docx,.txt">

                            <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-full font-semibold transition-all duration-200 transform hover:scale-105 active:scale-95 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
                                id="sendButton">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            @include('components.menu')
        </div>
    </div>

    <!-- Context Menu -->
    <div id="contextMenu" class="context-menu hidden">
        <button class="copy-message w-full text-left px-4 py-2 hover:bg-gray-100 text-sm">Copy Text</button>
        <button class="reply-message w-full text-left px-4 py-2 hover:bg-gray-100 text-sm">Reply</button>
        <hr>
        <button
            class="delete-message w-full text-left px-4 py-2 hover:bg-gray-100 text-red-600 text-sm">Delete</button>
    </div>



    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const myId = {{ auth()->id() }};
            const myName = "{{ auth()->user()->name }}";
            const sendForm = document.getElementById("sendForm");
            const msgInput = document.getElementById("msg");
            const messagesBox = document.getElementById("messages");
            const charCount = document.getElementById("charCount");
            const sendButton = document.getElementById("sendButton");
            const connectionStatus = document.getElementById("connectionStatus");
            const typingIndicator = document.getElementById("typingIndicator");
            const typingText = document.getElementById("typingText");
            const fileInput = document.getElementById("fileInput");
            const filePreview = document.getElementById("filePreview");
            const attachButton = document.getElementById("attachButton");
            const removeFile = document.getElementById("removeFile");
            const emojiButton = document.getElementById("emojiButton");
            const emojiPicker = document.getElementById("emojiPicker");
            const darkModeToggle = document.getElementById("darkModeToggle");
            const themeButton = document.getElementById("themeButton");
            const searchButton = document.getElementById("searchButton");
            const searchModal = document.getElementById("searchModal");
            const closeSearch = document.getElementById("closeSearch");
            const messageSearch = document.getElementById("messageSearch");
            const searchResults = document.getElementById("searchResults");
            const contextMenu = document.getElementById("contextMenu");
            const clearChat = document.getElementById("clearChat");
            const exportChat = document.getElementById("exportChat");

            let currentFile = null;
            let typingTimer;
            let isTyping = false;
            let selectedMessageId = null;

            // Initialize features
            initializeEmojiPicker();
            initializeDarkMode();
            initializeSearch();
            initializeContextMenu();

            // Auto-scroll to bottom
            function scrollToBottom() {
                messagesBox.scrollTop = messagesBox.scrollHeight;
            }

            // Update character count
            msgInput.addEventListener('input', function() {
                const length = this.value.length;
                charCount.textContent = `${length}/500`;

                if (length > 450) {
                    charCount.classList.add('text-red-500');
                } else {
                    charCount.classList.remove('text-red-500');
                }
            });

            // Initialize scroll
            scrollToBottom();

            // File attachment handling
            attachButton.addEventListener('click', () => fileInput.click());

            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    currentFile = file;
                    showFilePreview(file);
                }
            });

            removeFile.addEventListener('click', function() {
                currentFile = null;
                fileInput.value = '';
                filePreview.classList.add('hidden');
            });

            function showFilePreview(file) {
                const fileName = document.getElementById('fileName');
                const fileSize = document.getElementById('fileSize');
                const filePreviewImage = document.getElementById('filePreviewImage');

                fileName.textContent = file.name;
                fileSize.textContent = formatFileSize(file.size);

                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        filePreviewImage.src = e.target.result;
                        filePreviewImage.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                } else {
                    filePreviewImage.classList.add('hidden');
                }

                filePreview.classList.remove('hidden');
            }

            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }

            // Emoji picker
            function initializeEmojiPicker() {
                const emojis = ['😀', '😃', '😄', '😁', '😆', '😅', '😂', '🤣', '😊', '😇', '🙂', '🙃', '😉', '😌',
                    '😍', '🥰', '😘', '😗', '😙', '😚', '😋', '😛', '😝', '😜', '🤪', '🤨', '🧐', '🤓', '😎',
                    '🤩', '🥳', '😏', '😒', '😞', '😔', '😟', '😕', '🙁', '☹️', '😣', '😖', '😫', '😩', '🥺',
                    '😢', '😭', '😤', '😠', '😡', '🤬', '🤯', '😳', '🥵', '🥶', '😱', '😨', '😰', '😥', '😓',
                    '🤗', '🤔', '🤭', '🤫', '🤥', '😶', '😐', '😑', '😬', '🙄', '😯', '😦', '😧', '😮', '😲',
                    '🥱', '😴', '🤤', '😪', '😵', '🥴', '🤢', '🤮', '🤧', '😷', '🤒', '🤕', '🤑', '🤠', '😈',
                    '👿', '👹', '👺', '🤡', '💩', '👻', '💀', '☠️', '👽', '👾', '🤖', '🎃', '😺', '😸', '😹',
                    '😻', '😼', '😽', '🙀', '😿', '😾'
                ];

                // Clear and populate emoji picker
                emojiPicker.innerHTML = '';

                emojis.forEach(emoji => {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'emoji-btn';
                    button.textContent = emoji;
                    button.setAttribute('data-emoji', emoji);
                    emojiPicker.appendChild(button);
                });

                emojiButton.addEventListener('click', (e) => {
                    e.stopPropagation(); // Prevent immediate closing
                    emojiPicker.classList.toggle('hidden');
                });

                emojiPicker.addEventListener('click', (e) => {
                    if (e.target.classList.contains('emoji-btn')) {
                        const emoji = e.target.getAttribute('data-emoji');
                        msgInput.value += emoji;
                        msgInput.focus();
                        emojiPicker.classList.add('hidden');
                    }
                });

                // Close emoji picker when clicking outside
                document.addEventListener('click', (e) => {
                    console.log("123")
                    if (!emojiButton.contains(e.target) && !emojiPicker.contains(e.target)) {
                        emojiPicker.classList.add('hidden');
                    }
                });
            }

            // Dark mode
            function initializeDarkMode() {
                const isDarkMode = localStorage.getItem('darkMode') === 'true';
                if (isDarkMode) {
                    document.body.classList.add('dark-mode');
                    darkModeToggle.textContent = '☀️';
                }

                darkModeToggle.addEventListener('click', () => {
                    document.body.classList.toggle('dark-mode');
                    const isNowDark = document.body.classList.contains('dark-mode');
                    darkModeToggle.textContent = isNowDark ? '☀️' : '🌙';
                    localStorage.setItem('darkMode', isNowDark);
                });
            }

            // Search functionality
            function initializeSearch() {
                searchButton.addEventListener('click', () => {
                    searchModal.classList.remove('hidden');
                    messageSearch.focus();
                });

                closeSearch.addEventListener('click', () => {
                    searchModal.classList.add('hidden');
                });

                messageSearch.addEventListener('input', debounce(function(e) {
                    const query = e.target.value.trim();
                    if (query.length < 2) {
                        searchResults.innerHTML = '';
                        return;
                    }

                    const messages = document.querySelectorAll('.message-content');
                    const results = Array.from(messages)
                        .filter(msg => msg.textContent.toLowerCase().includes(query.toLowerCase()))
                        .slice(0, 10);

                    displaySearchResults(results, query);
                }, 300));

                // Close modal on escape
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && !searchModal.classList.contains('hidden')) {
                        searchModal.classList.add('hidden');
                    }
                });
            }

            function displaySearchResults(results, query) {
                if (results.length === 0) {
                    searchResults.innerHTML = '<p class="text-gray-500 text-center py-4">No messages found</p>';
                    return;
                }

                searchResults.innerHTML = results.map(msg => {
                    const content = msg.textContent;
                    const highlighted = content.replace(new RegExp(query, 'gi'), match =>
                        `<mark class="bg-yellow-200">${match}</mark>`
                    );
                    return `
                    <div class="p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                        <div class="text-sm">${highlighted}</div>
                    </div>
                `;
                }).join('');
            }

            function debounce(func, wait) {
                let timeout;
                return function executedFunction(...args) {
                    const later = () => {
                        clearTimeout(timeout);
                        func(...args);
                    };
                    clearTimeout(timeout);
                    timeout = setTimeout(later, wait);
                };
            }

            // Context menu for messages
            function initializeContextMenu() {
                messagesBox.addEventListener('contextmenu', (e) => {
                    const messageGroup = e.target.closest('.message-group');
                    if (messageGroup) {
                        e.preventDefault();
                        selectedMessageId = messageGroup.getAttribute('data-message-id');

                        contextMenu.style.left = e.pageX + 'px';
                        contextMenu.style.top = e.pageY + 'px';
                        contextMenu.classList.remove('hidden');
                    }
                });

                // Close context menu
                document.addEventListener('click', () => {
                    contextMenu.classList.add('hidden');
                });

                // Context menu actions
                contextMenu.querySelector('.copy-message').addEventListener('click', () => {
                    const message = document.querySelector(
                        `[data-message-id="${selectedMessageId}"] .message-content`);
                    navigator.clipboard.writeText(message.textContent);
                    contextMenu.classList.add('hidden');
                });

                contextMenu.querySelector('.delete-message').addEventListener('click', () => {
                    if (confirm('Are you sure you want to delete this message?')) {
                        // In real app, send delete request to server
                        const messageElement = document.querySelector(
                            `[data-message-id="${selectedMessageId}"]`);
                        if (messageElement) {
                            messageElement.remove();
                        }
                    }
                    contextMenu.classList.add('hidden');
                });
            }

            // Quick actions
            clearChat.addEventListener('click', () => {
                if (confirm('Are you sure you want to clear all chat history?')) {
                    messagesBox.innerHTML = '';
                    // In real app, send clear request to server
                }
            });

            exportChat.addEventListener('click', () => {
                const messages = Array.from(document.querySelectorAll('.message-content'))
                    .map(msg => msg.textContent)
                    .join('\n');
                const blob = new Blob([messages], {
                    type: 'text/plain'
                });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'chat-export.txt';
                a.click();
                URL.revokeObjectURL(url);
            });

            // Echo connection and messaging (your existing code)
            if (window.Echo) {
                const pusher = window.Echo.connector.pusher;

                pusher.connection.bind('connecting', function() {
                    connectionStatus.textContent = 'Connecting...';
                    connectionStatus.className = 'text-sm text-yellow-600';
                });

                pusher.connection.bind('connected', function() {
                    connectionStatus.textContent = 'Connected';
                    connectionStatus.className = 'text-sm text-green-600';
                });

                pusher.connection.bind('disconnected', function() {
                    connectionStatus.textContent = 'Disconnected';
                    connectionStatus.className = 'text-sm text-red-600';
                });

                pusher.connection.bind('error', function(error) {
                    console.error('Connection error:', error);
                    connectionStatus.textContent = 'Error';
                    connectionStatus.className = 'text-sm text-red-600';
                });

                // Listen for new messages
                window.Echo.channel("chat")
                    .listen(".message.sent", (e) => {
                        console.log('📨 Message received:', e);

                        if (e.message.user === myName) return;

                        const messageElement = `
                        <div class="flex justify-start message-group" data-message-id="${e.message.id || Date.now()}">
                            <div class="max-w-xs lg:max-w-md px-4 py-3 rounded-2xl bg-white text-gray-800 border border-gray-200 rounded-bl-none shadow-sm message-bubble">
                                <div class="flex items-center space-x-2 mb-1">
                                    <span class="text-xs font-semibold text-blue-600">
                                        ${e.message.user}
                                    </span>
                                    <span class="text-xs text-gray-500">
                                        ${e.message.time}
                                    </span>
                                </div>
                                <p class="text-sm message-content">${e.message.text}</p>
                            </div>
                        </div>
                    `;

                        messagesBox.innerHTML += messageElement;
                        scrollToBottom();
                        highlightNewMessage();
                    });

                console.log('👂 Listening on "chat" channel');
            }

            function highlightNewMessage() {
                const messages = messagesBox.querySelectorAll('.message-group');
                const lastMessage = messages[messages.length - 1];
                lastMessage.classList.add('animate-pulse');
                setTimeout(() => lastMessage.classList.remove('animate-pulse'), 2000);
            }

            // Send message (enhanced with file support)
            sendForm.addEventListener("submit", async (e) => {
                e.preventDefault();
                const text = msgInput.value.trim();
                const file = currentFile;

                if (!text && !file) {
                    msgInput.focus();
                    return;
                }

                sendButton.disabled = true;
                sendButton.innerHTML = `
                <svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2a10 10 0 100 20 10 10 0 000-20z"></path>
                </svg>
            `;

                try {
                    const timestamp = new Date().toLocaleTimeString([], {
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                    let messageElement = '';

                    if (file && file.type.startsWith('image/')) {
                        // Show image preview immediately
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            messageElement = `
                            <div class="flex justify-end message-group" data-message-id="temp-${Date.now()}">
                                <div class="max-w-xs lg:max-w-md px-4 py-3 rounded-2xl bg-blue-600 text-white rounded-br-none message-bubble">
                                    <div class="flex items-center space-x-2 mb-2">
                                        <span class="text-xs font-semibold text-blue-100">You</span>
                                        <span class="text-xs text-blue-200">${timestamp}</span>
                                    </div>
                                    <img src="${e.target.result}" class="file-preview max-w-full rounded-lg mb-2">
                                    ${text ? `<p class="text-sm">${text}</p>` : ''}
                                    <div class="flex justify-end mt-1">
                                        <span class="message-status text-xs text-blue-200">🕒</span>
                                    </div>
                                </div>
                            </div>
                        `;
                            messagesBox.innerHTML += messageElement;
                            scrollToBottom();
                        };
                        reader.readAsDataURL(file);
                    } else {
                        // Text message
                        messageElement = `
                        <div class="flex justify-end message-group" data-message-id="temp-${Date.now()}">
                            <div class="max-w-xs lg:max-w-md px-4 py-3 rounded-2xl bg-blue-600 text-white rounded-br-none message-bubble">
                                <div class="flex items-center space-x-2 mb-1">
                                    <span class="text-xs font-semibold text-blue-100">You</span>
                                    <span class="text-xs text-blue-200">${timestamp}</span>
                                </div>
                                <p class="text-sm">${text}</p>
                                <div class="flex justify-end mt-1">
                                    <span class="message-status text-xs text-blue-200">🕒</span>
                                </div>
                            </div>
                        </div>
                    `;
                        messagesBox.innerHTML += messageElement;
                        scrollToBottom();
                    }

                    // Send to server
                    const formData = new FormData();
                    formData.append('message', text);
                    if (file) {
                        formData.append('file', file);
                    }
                    formData.append('_token', '{{ csrf_token() }}');

                    const response = await fetch("/chat/send", {
                        method: "POST",
                        body: formData
                    });

                    const data = await response.json();
                    console.log('Send response:', data);

                    if (!data.success) {
                        throw new Error(data.error || 'Failed to send message');
                    }

                } catch (error) {
                    console.error('Send error:', error);
                    // Show error message to user
                    alert('Failed to send message: ' + error.message);
                } finally {
                    // Reset form
                    msgInput.value = "";
                    charCount.textContent = "0/500";
                    charCount.classList.remove('text-red-500');
                    sendButton.disabled = false;
                    sendButton.innerHTML = `
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                `;
                    msgInput.focus();

                    // Clear file
                    currentFile = null;
                    fileInput.value = '';
                    filePreview.classList.add('hidden');
                }
            });

            // Keyboard shortcuts
            msgInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    sendForm.dispatchEvent(new Event('submit'));
                }
            });

            // Focus input on load
            msgInput.focus();

            // Presence Channel for active users (your existing code)
            if (window.Echo) {
                const presenceChannel = window.Echo.join('chat.active-users');

                presenceChannel.here((users) => {
                    updateOnlineUsers(users);
                    console.log('Users online:', users);
                });

                presenceChannel.joining((user) => {
                    console.log('User joined:', user);
                    addOnlineUser(user);
                });

                presenceChannel.leaving((user) => {
                    console.log('User left:', user);
                    removeOnlineUser(user.id);
                });

                presenceChannel.listenForWhisper('typing', (e) => {
                    handleTypingIndicator(e);
                });
            }

            function updateOnlineUsers(users) {
                const container = document.getElementById('onlineUsers');
                const countElement = document.getElementById('onlineCount');

                const otherUsers = users.filter(user => user.id !== myId);
                const allUsers = [{
                        id: myId,
                        name: myName + ' (You)',
                        isMe: true
                    },
                    ...otherUsers
                ];

                countElement.textContent = users.length;

                container.innerHTML = allUsers.map(user => `
                <span class="inline-flex items-center px-3 py-2 rounded-full text-sm font-medium ${
                user.isMe ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'
            }">
                    <span class="w-2 h-2 ${
                user.isMe ? 'bg-blue-500' : 'bg-green-500'
            } rounded-full mr-2"></span>
                    ${user.name}
                </span>
            `).join('');
            }

            function addOnlineUser(user) {
                const container = document.getElementById('onlineUsers');
                const countElement = document.getElementById('onlineCount');
                const currentCount = parseInt(countElement.textContent);

                countElement.textContent = currentCount + 1;

                if (!document.querySelector(`[data-user-id="${user.id}"]`)) {
                    const userElement = `
                    <span class="inline-flex items-center px-3 py-2 rounded-full text-sm font-medium bg-green-100 text-green-800" data-user-id="${user.id}">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        ${user.name}
                    </span>
                `;
                    container.innerHTML += userElement;
                }
            }

            function removeOnlineUser(userId) {
                const container = document.getElementById('onlineUsers');
                const countElement = document.getElementById('onlineCount');
                const currentCount = parseInt(countElement.textContent);

                countElement.textContent = Math.max(1, currentCount - 1);

                const userElement = container.querySelector(`[data-user-id="${userId}"]`);
                if (userElement) {
                    userElement.remove();
                }
            }

            function handleTypingIndicator(e) {
                if (e.typing && e.userId !== myId) {
                    typingText.textContent = `${e.user} is typing...`;
                    typingIndicator.classList.remove('hidden');
                } else {
                    typingIndicator.classList.add('hidden');
                }
            }

            // Request notification permission on load
            if ('Notification' in window && Notification.permission === 'default') {
                Notification.requestPermission();
            }
        });
    </script>
</body>

</html>
