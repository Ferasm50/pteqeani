<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>تقني الذكي — مساعدك التعليمي</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    
    {{-- Bootstrap 5 & Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --primary-light: #3b82f6;
            --dark: #0f172a;
            --sidebar-bg: #f8fafc;
            --chat-bg: #ffffff;
            --border: #e2e8f0;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --bubble-ai: #f1f5f9;
            --bubble-me: #2563eb;
            --radius: 16px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Tajawal', sans-serif;
            background: var(--dark);
            color: var(--text-main);
            height: 100vh;
            display: flex;
            overflow: hidden;
        }

        /* ─── Sidebar ─── */
        .sidebar {
            width: 320px;
            background: var(--sidebar-bg);
            border-left: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid var(--border);
        }

        .btn-new-chat {
            width: 100%;
            background: white;
            border: 1px solid var(--border);
            padding: 12px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            color: var(--text-main);
            transition: all 0.2s;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        .btn-new-chat:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: rgba(37, 99, 235, 0.02);
        }

        .history-list {
            flex: 1;
            overflow-y: auto;
            padding: 10px;
        }

        .history-item {
            padding: 12px 15px;
            border-radius: 10px;
            cursor: pointer;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.2s;
            position: relative;
            group: hover;
        }

        .history-item:hover {
            background: rgba(0,0,0,0.03);
        }

        .history-item.active {
            background: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border: 1px solid var(--border);
        }

        .history-info {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
            overflow: hidden;
        }

        .history-title {
            font-size: 13.5px;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .history-delete {
            opacity: 0;
            color: #ef4444;
            transition: opacity 0.2s;
            padding: 5px;
        }

        .history-item:hover .history-delete {
            opacity: 1;
        }

        /* ─── Main Content ─── */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: var(--chat-bg);
            position: relative;
        }

        /* ─── Header ─── */
        .chat-header {
            height: 70px;
            padding: 0 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
            background: white;
        }

        .brand-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-box {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary), #8b5cf6);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background: #10b981;
            border-radius: 50%;
            display: inline-block;
            margin-left: 5px;
        }

        .btn-back-home {
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: color 0.2s;
        }

        .btn-back-home:hover { color: var(--primary); }

        /* ─── Chat Wrapper ─── */
        .chat-wrapper {
            flex: 1;
            overflow-y: auto;
            padding: 30px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            scroll-behavior: smooth;
        }

        .chat-wrapper::-webkit-scrollbar { width: 6px; }
        .chat-wrapper::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

        /* ─── Welcome Card ─── */
        .welcome-container {
            max-width: 600px;
            margin: 40px auto;
            text-align: center;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        .welcome-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.03);
        }

        .ai-icon-large {
            width: 80px;
            height: 80px;
            background: rgba(37, 99, 235, 0.05);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin: 0 auto 20px;
            color: var(--primary);
        }

        .welcome-card h2 { font-weight: 800; color: var(--dark); margin-bottom: 15px; }
        .welcome-card p { color: var(--text-muted); line-height: 1.7; margin-bottom: 25px; }

        .suggestion-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .suggestion-btn {
            background: #f8fafc;
            border: 1px solid var(--border);
            padding: 12px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            text-align: right;
            cursor: pointer;
            transition: all 0.2s;
        }

        .suggestion-btn:hover {
            border-color: var(--primary);
            background: white;
            color: var(--primary);
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.05);
        }

        /* ─── Messages ─── */
        .msg-row {
            display: flex;
            gap: 15px;
            max-width: 850px;
            width: 100%;
            margin: 0 auto;
            animation: msgFade 0.3s ease;
        }

        @keyframes msgFade { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }

        .msg-row.me { flex-direction: row-reverse; }

        .msg-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 18px;
        }

        .msg-avatar.ai { background: var(--dark); color: white; }
        .msg-avatar.me { background: var(--primary); color: white; }

        .bubble {
            padding: 14px 18px;
            border-radius: 18px;
            line-height: 1.6;
            font-size: 15px;
            position: relative;
            max-width: 80%;
        }

        .bubble.ai {
            background: var(--bubble-ai);
            color: var(--text-main);
            border-top-right-radius: 4px;
        }

        .bubble.me {
            background: var(--bubble-me);
            color: white;
            border-top-left-radius: 4px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
        }

        /* ─── Input Area ─── */
        .input-container {
            padding: 20px 30px 30px;
            background: white;
        }

        .input-box {
            max-width: 850px;
            margin: 0 auto;
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 20px;
            display: flex;
            align-items: flex-end;
            padding: 10px 15px;
            transition: all 0.3s;
        }

        .input-box:focus-within {
            border-color: var(--primary);
            background: white;
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.08);
        }

        #messageInput {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            padding: 8px 10px;
            font-family: inherit;
            font-size: 15px;
            max-height: 150px;
            resize: none;
        }

        .btn-send {
            width: 42px;
            height: 42px;
            background: var(--primary);
            border: none;
            border-radius: 12px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-send:hover { background: var(--primary-light); transform: scale(1.05); }
        .btn-send:disabled { background: #cbd5e1; cursor: not-allowed; }

        /* ─── Typing ─── */
        .typing {
            display: flex;
            gap: 5px;
            padding: 10px;
        }

        .typing span {
            width: 8px;
            height: 8px;
            background: #cbd5e1;
            border-radius: 50%;
            animation: bounce 1.4s infinite ease-in-out;
        }

        .typing span:nth-child(2) { animation-delay: 0.2s; }
        .typing span:nth-child(3) { animation-delay: 0.4s; }

        @keyframes bounce { 0%, 80%, 100% { transform: scale(0); } 40% { transform: scale(1.0); } }

        /* Mobile */
        @media (max-width: 991px) {
            .sidebar {
                position: absolute;
                right: -320px;
                height: 100%;
            }
            .sidebar.show { transform: translateX(-320px); }
            .btn-toggle-sidebar { display: block !important; }
        }
        
        .btn-toggle-sidebar { display: none; background: none; border: none; font-size: 24px; color: var(--dark); }

    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <button class="btn-new-chat" id="newChatBtn">
                <i class="bi bi-plus-lg"></i>
                محادثة جديدة
            </button>
        </div>
        <div class="history-list" id="historyList">
            <!-- Loaded via JS -->
            <div class="text-center mt-5 text-muted small">جاري تحميل السجل...</div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Header -->
        <header class="chat-header">
            <div class="brand-area">
                <button class="btn-toggle-sidebar me-2" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <div class="logo-box">
                    <i class="bi bi-robot"></i>
                </div>
                <div>
                    <h1 class="h6 mb-0 fw-bold">تقني الذكي</h1>
                    <span class="small text-muted"><span class="status-dot"></span>متصل الآن</span>
                </div>
            </div>
            <a href="{{ route('home') }}" class="btn-back-home">
                الرئيسية <i class="bi bi-arrow-left"></i>
            </a>
        </header>

        <!-- Chat Area -->
        <div class="chat-wrapper" id="chatWrapper">
            <!-- Welcome View (Default) -->
            <div class="welcome-container" id="welcomeView">
                <div class="welcome-card">
                    <div class="ai-icon-large">🤖</div>
                    <h2>أهلاً بك في تقني الذكي!</h2>
                    <p>أنا مساعدك الشخصي المدعوم بالذكاء الاصطناعي. يمكنني مساعدتك في استكشاف الكورسات، اختيار التخصص المناسب، أو الإجابة على استفساراتك حول المنصة.</p>
                    <div class="suggestion-grid">
                        <div class="suggestion-btn" onclick="sendSuggestion('ما هي أفضل الكورسات لتعلم البرمجة للمبتدئين؟')">🚀 أفضل كورسات المبتدئين</div>
                        <div class="suggestion-btn" onclick="sendSuggestion('كيف أحصل على شهادة بعد إتمام الكورس؟')">🎓 الحصول على شهادة</div>
                        <div class="suggestion-btn" onclick="sendSuggestion('أريد تعلم الأمن السيبراني، بماذا تنصحني؟')">🛡️ مسار الأمن السيبراني</div>
                        <div class="suggestion-btn" onclick="sendSuggestion('ما هي العروض والخصومات المتاحة حالياً؟')">💰 العروض والخصومات</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Input Area -->
        <div class="input-container">
            <div class="input-box">
                <textarea id="messageInput" placeholder="اكتب رسالتك هنا..." rows="1"></textarea>
                <button class="btn-send" id="sendBtn">
                    <i class="bi bi-send-fill"></i>
                </button>
            </div>
            <p class="text-center small text-muted mt-2 mb-0">يمكن للمساعد الذكي الوقوع في أخطاء، يرجى التحقق من المعلومات الهامة.</p>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const chatWrapper = document.getElementById('chatWrapper');
        const historyList = document.getElementById('historyList');
        const messageInput = document.getElementById('messageInput');
        const sendBtn = document.getElementById('sendBtn');
        const welcomeView = document.getElementById('welcomeView');
        const newChatBtn = document.getElementById('newChatBtn');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        let currentThread = '{{ session("ai_thread_id") }}';
        let isTyping = false;

        // ─── Initialize ───
        document.addEventListener('DOMContentLoaded', () => {
            loadHistory();
            if(currentThread) loadConversation(currentThread);
        });

        // ─── Sidebar Functions ───
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }

        async function loadHistory() {
            try {
                const res = await fetch('{{ route("ai.conversations") }}');
                const data = await res.json();
                renderHistory(data.conversations);
            } catch (e) { console.error("Error loading history", e); }
        }

        function renderHistory(conversations) {
            if(!conversations.length) {
                historyList.innerHTML = '<div class="text-center mt-5 text-muted small">لا يوجد محادثات سابقة</div>';
                return;
            }
            historyList.innerHTML = conversations.map(c => `
                <div class="history-item ${c.thread_id === currentThread ? 'active' : ''}" onclick="switchThread('${c.thread_id}')">
                    <div class="history-info">
                        <i class="bi bi-chat-left-text text-muted"></i>
                        <span class="history-title">${c.title}</span>
                    </div>
                    <button class="history-delete btn-sm btn" onclick="event.stopPropagation(); deleteThread('${c.thread_id}')">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            `).join('');
        }

        async function switchThread(id) {
            if(id === currentThread) return;
            currentThread = id;
            welcomeView.style.display = 'none';
            chatWrapper.innerHTML = '<div class="text-center mt-5"><div class="spinner-border spinner-border-sm text-primary"></div></div>';
            loadConversation(id);
            loadHistory(); // update active class
        }

        async function loadConversation(id) {
            try {
                const res = await fetch(`{{ url('/student/ai-assistant/conversation') }}/${id}`);
                const data = await res.json();
                chatWrapper.innerHTML = '';
                if(data.messages.length) {
                    welcomeView.style.display = 'none';
                    data.messages.forEach(m => appendMessage(m.content, m.role));
                } else {
                    welcomeView.style.display = 'block';
                    chatWrapper.appendChild(welcomeView);
                }
                scrollToBottom();
            } catch (e) { console.error("Error loading convo", e); }
        }

        newChatBtn.onclick = async () => {
            const res = await fetch('{{ route("ai.conversation.new") }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': csrfToken } });
            const data = await res.json();
            currentThread = data.thread_id;
            chatWrapper.innerHTML = '';
            welcomeView.style.display = 'block';
            chatWrapper.appendChild(welcomeView);
            loadHistory();
        };

        async function deleteThread(id) {
            if(!confirm('هل أنت متأكد من حذف هذه المحادثة؟')) return;
            await fetch(`{{ url('/student/ai-assistant/conversation') }}/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrfToken } });
            if(id === currentThread) location.reload();
            else loadHistory();
        }

        // ─── Chat Logic ───
        function sendSuggestion(text) {
            messageInput.value = text;
            sendMessage();
        }

        async function sendMessage() {
            const text = messageInput.value.trim();
            if(!text || isTyping) return;

            welcomeView.style.display = 'none';
            appendMessage(text, 'user');
            messageInput.value = '';
            messageInput.style.height = 'auto';
            
            showTyping(true);
            isTyping = true;
            sendBtn.disabled = true;

            try {
                const res = await fetch('{{ route("api.ai.chat") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    body: JSON.stringify({ message: text, thread_id: currentThread })
                });
                const data = await res.json();
                showTyping(false);
                appendMessage(data.reply, 'assistant');
                loadHistory(); // Refresh title
            } catch (e) {
                showTyping(false);
                appendMessage('⚠️ حدث خطأ في الاتصال، يرجى المحاولة لاحقاً.', 'assistant');
            } finally {
                isTyping = false;
                sendBtn.disabled = false;
                scrollToBottom();
            }
        }

        function appendMessage(text, role) {
            const row = document.createElement('div');
            row.className = `msg-row ${role === 'user' ? 'me' : ''}`;
            
            const isAI = role === 'assistant' || role === 'ai';
            
            row.innerHTML = `
                <div class="msg-avatar ${isAI ? 'ai' : 'me'}">
                    <i class="bi ${isAI ? 'bi-robot' : 'bi-person-fill'}"></i>
                </div>
                <div class="bubble ${isAI ? 'ai' : 'me'}">
                    ${formatText(text)}
                </div>
            `;
            chatWrapper.appendChild(row);
            scrollToBottom();
        }

        function formatText(text) {
            if(!text) return '';
            // Basic Markdown
            return text
                .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                .replace(/\*(.*?)\*/g, '<em>$1</em>')
                .replace(/\n/g, '<br>');
        }

        function showTyping(show) {
            const id = 'typing-indicator';
            if(show) {
                const div = document.createElement('div');
                div.id = id;
                div.className = 'msg-row';
                div.innerHTML = `
                    <div class="msg-avatar ai"><i class="bi bi-robot"></i></div>
                    <div class="bubble ai"><div class="typing"><span></span><span></span><span></span></div></div>
                `;
                chatWrapper.appendChild(div);
                scrollToBottom();
            } else {
                const el = document.getElementById(id);
                if(el) el.remove();
            }
        }

        function scrollToBottom() {
            chatWrapper.scrollTop = chatWrapper.scrollHeight;
        }

        // ─── Input Events ───
        messageInput.oninput = () => {
            messageInput.style.height = 'auto';
            messageInput.style.height = Math.min(messageInput.scrollHeight, 150) + 'px';
        };

        messageInput.onkeydown = (e) => {
            if(e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        };

        sendBtn.onclick = sendMessage;

    </script>
</body>
</html>
