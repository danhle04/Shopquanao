<div id="chatbot-trigger" onclick="toggleChatbot()" class="cb-trigger">
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
</div>

<div id="chatbot-window" class="cb-window cb-hidden">
    <div class="cb-header">
        <div class="cb-header-left">
            <div class="cb-avatar">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </div>
            <div class="cb-title">
                <h3>Trợ lý AI - KINETIC ROOTS</h3>
                <p>Luôn sẵn sàng hỗ trợ bạn</p>
            </div>
        </div>
        <button onclick="toggleChatbot()" class="cb-close">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>

    <div id="chatbot-messages" class="cb-messages">
        <div class="cb-msg-row cb-bot">
            <div class="cb-bubble">
                Chào bạn! Mình là trợ lý ảo của KINETIC ROOTS. Mình có thể giúp gì cho bạn hôm nay?
            </div>
        </div>
    </div>

    <div class="cb-footer">
        <form id="chatbot-form" onsubmit="handleChatbotSubmit(event)" class="cb-form">
            <input type="text" id="chatbot-input" autocomplete="off" placeholder="Hỏi về sản phẩm..." class="cb-input">
            <button type="submit" id="chatbot-submit-btn" class="cb-submit">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
            </button>
        </form>
    </div>
</div>

<style>
    .cb-trigger, .cb-window, .cb-window * {
        font-family: Arial, sans-serif !important;
        box-sizing: border-box; letter-spacing: normal !important; line-height: 1.5 !important;
    }
    .cb-trigger {
        position: fixed; bottom: 24px; right: 24px; width: 56px; height: 56px;
        background-color: #e63946; color: #fff; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2); cursor: pointer; z-index: 9999; transition: transform 0.2s;
    }
    .cb-trigger:active { transform: scale(0.95); }
    .cb-trigger svg { width: 28px; height: 28px; }

    .cb-window {
        position: fixed; bottom: 96px; right: 24px; width: 90vw; max-width: 400px;
        height: 500px; max-height: 80vh; background: #fff; border: 1px solid #DCDAD2;
        border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        display: flex; flex-direction: column; z-index: 9999; overflow: hidden;
    }
    .cb-hidden { display: none !important; }

    .cb-header {
        background-color: #181818; color: #fff; padding: 16px;
        display: flex; align-items: center; justify-content: space-between;
    }
    .cb-header-left { display: flex; align-items: center; gap: 12px; }
    .cb-avatar { width: 32px; height: 32px; background-color: #e63946; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
    .cb-avatar svg { width: 20px; height: 20px; color: #fff; }
    .cb-title h3 { font-size: 14px; font-weight: bold; margin: 0; color: #fff !important; }
    .cb-title p { font-size: 10px; color: #9ca3af; margin: 0; }
    .cb-close { background: none; border: none; color: #9ca3af; cursor: pointer; }
    .cb-close:hover { color: #fff; }
    .cb-close svg { width: 24px; height: 24px; }

    .cb-messages {
        flex: 1; background-color: #F7F6F2; padding: 16px; overflow-y: auto;
        display: flex; flex-direction: column; gap: 16px;
    }
    .cb-msg-row { display: flex; width: 100%; }
    .cb-user { justify-content: flex-end; }
    .cb-bot { justify-content: flex-start; }

    .cb-bubble {
        max-width: 80%; padding: 12px 16px; font-size: 14px; border-radius: 16px; word-wrap: break-word;
    }
    .cb-user .cb-bubble { background-color: #181818; color: #fff; border-top-right-radius: 4px; }
    .cb-bot .cb-bubble { background-color: #fff; border: 1px solid #DCDAD2; color: #1a1a1a; border-top-left-radius: 4px; }
    .cb-bot .cb-error { background-color: #fef2f2; border-color: #fecaca; color: #dc2626; font-weight: bold; }
    .cb-loading { display: flex; align-items: center; gap: 8px; font-size: 12px; color: #6b7280; }
    
    @keyframes cb-spin { to { transform: rotate(360deg); } }
    .cb-spinner { animation: cb-spin 1s linear infinite; width: 16px; height: 16px; color: #6b7280; }

    .cb-footer { background-color: #fff; padding: 12px; border-top: 1px solid #DCDAD2; }
    .cb-form { display: flex; align-items: center; gap: 8px; margin: 0; }
    .cb-input {
        flex: 1; background-color: #F0EFE9; border: 1px solid transparent; outline: none;
        border-radius: 12px; padding: 12px 16px; font-size: 14px; color: #1a1a1a;
    }
    .cb-input:focus { border-color: #6b7280; }
    .cb-submit {
        width: 44px; height: 44px; background-color: #181818; color: #fff;
        border: none; border-radius: 12px; display: flex; align-items: center; justify-content: center; cursor: pointer;
    }
    .cb-submit:hover { background-color: #000; }
    .cb-submit:disabled { opacity: 0.5; cursor: not-allowed; }
    .cb-submit svg { width: 20px; height: 20px; }

    /* Markdown */
    .markdown-content ul { list-style-type: none; padding-left: 8px; margin: 4px 0 8px 0; }
    .markdown-content ul li::before { content: "- "; font-weight: bold; }
    .markdown-content p { margin: 0 0 8px 0; }
    .markdown-content p:last-child { margin-bottom: 0; }
    .markdown-content strong { font-weight: bold; }
</style>

<script>
    const chatWindow = document.getElementById('chatbot-window');
    const chatMessages = document.getElementById('chatbot-messages');
    const chatInput = document.getElementById('chatbot-input');
    const chatSubmitBtn = document.getElementById('chatbot-submit-btn');
    const chatbotCsrfToken = '{{ csrf_token() }}';

    function toggleChatbot() {
        chatWindow.classList.toggle('cb-hidden');
        if (!chatWindow.classList.contains('cb-hidden')) {
            chatInput.focus();
        }
    }

    function scrollToBottom() {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function appendMessage(sender, text, isError = false) {
        const msgRow = document.createElement('div');
        msgRow.className = sender === 'user' ? 'cb-msg-row cb-user' : 'cb-msg-row cb-bot';
        
        let extraClass = isError ? ' cb-error' : '';
        let formattedText = text;
        if (sender === 'bot' && !isError) {
            formattedText = formattedText.replace(/^(\s*)\*\s/gm, '$1- ');
            formattedText = marked.parse(formattedText, { breaks: true });
        }

        msgRow.innerHTML = `<div class="cb-bubble${extraClass} markdown-content">${formattedText}</div>`;
        chatMessages.appendChild(msgRow);
        scrollToBottom();
    }

    function appendLoading() {
        const loadingId = 'bot-loading-' + Date.now();
        const msgRow = document.createElement('div');
        msgRow.id = loadingId;
        msgRow.className = 'cb-msg-row cb-bot';
        msgRow.innerHTML = `
            <div class="cb-bubble cb-loading">
                <svg class="cb-spinner" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                <span>Đang trả lời...</span>
            </div>`;
        chatMessages.appendChild(msgRow);
        scrollToBottom();
        return loadingId;
    }

    async function handleChatbotSubmit(e) {
        e.preventDefault();
        const message = chatInput.value.trim();
        if (!message) return;

        chatInput.value = '';
        chatInput.disabled = true;
        chatSubmitBtn.disabled = true;
        appendMessage('user', message);

        const loadingId = appendLoading();

        try {
            const response = await fetch('{{ route("chatbot.send") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': chatbotCsrfToken
                },
                body: JSON.stringify({ message: message })
            });

            const data = await response.json();
            document.getElementById(loadingId).remove();

            if (response.ok && data.reply) {
                appendMessage('bot', data.reply);
            } else {
                let errorText = data.error || data.message || 'Hệ thống đang bận. Vui lòng thử lại sau.';
                if (response.status === 429) {
                    errorText = 'Bạn gửi tin nhắn quá nhanh. Vui lòng đợi 1 phút rồi thử lại nhé!';
                }
                appendMessage('bot', errorText, true);
            }
        } catch (error) {
            document.getElementById(loadingId).remove();
            appendMessage('bot', 'Không thể kết nối đến máy chủ. Vui lòng kiểm tra mạng!', true);
        } finally {
            chatInput.disabled = false;
            chatSubmitBtn.disabled = false;
            chatInput.focus();
        }
    }
</script>