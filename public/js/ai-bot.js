/**
 * AI Bot Chat Logic
 */
document.addEventListener('DOMContentLoaded', function () {
    const aiBotBtn = document.getElementById('aiBotBtn');
    const aiChatWindow = document.getElementById('aiChatWindow');
    const closeAiChat = document.getElementById('closeAiChat');
    const aiChatForm = document.getElementById('aiChatForm');
    const aiChatInput = document.getElementById('aiChatInput');
    const aiChatBody = document.getElementById('aiChatBody');

    // Toggle Chat Window
    aiBotBtn?.addEventListener('click', () => {
        aiChatWindow.classList.toggle('d-none');
        if (!aiChatWindow.classList.contains('d-none')) {
            aiChatWindow.classList.add('animate-up');
            setTimeout(() => aiChatInput.focus(), 300);
            scrollToBottom();
        }
    });

    closeAiChat?.addEventListener('click', () => {
        aiChatWindow.classList.remove('animate-up');
        aiChatWindow.classList.add('d-none');
    });

    // Handle Form Submit
    aiChatForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const message = aiChatInput.value.trim();
        if (!message) return;

        // 1. Append User Message
        appendMessage(message, 'sent');
        aiChatInput.value = '';
        aiChatInput.disabled = true;

        // 2. Show Typing Indicator
        const typingId = showTypingIndicator();

        // 3. Fetch AI Response
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const response = await fetch('/api/ai/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ message: message })
            });

            const data = await response.json();
            
            // Remove typing indicator
            removeTypingIndicator(typingId);

            // 4. Append AI Message
            if (response.ok) {
                appendMessage(data.response, 'received', data.type);
            } else {
                appendMessage("Oops, I encountered a temporary error connecting to my brain. Try again!", 'received');
            }
        } catch (error) {
            console.error("AI Chat Error:", error);
            removeTypingIndicator(typingId);
            appendMessage("Sorry, I could not connect to the server right now. Check your internet connection.", 'received');
        } finally {
            aiChatInput.disabled = false;
            aiChatInput.focus();
        }
    });

    function appendMessage(text, sender, type = 'text') {
        const msgDiv = document.createElement('div');
        msgDiv.className = `ai-message ${sender} animate-msg`;
        
        if (type === 'html') {
            msgDiv.innerHTML = text;
        } else {
            // Basic markdown support for bolding
            let formattedText = text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
            msgDiv.innerHTML = formattedText;
        }

        aiChatBody.appendChild(msgDiv);
        scrollToBottom();
    }

    function showTypingIndicator() {
        const id = 'typing-' + Date.now();
        const typingDiv = document.createElement('div');
        typingDiv.id = id;
        typingDiv.className = 'ai-message received typing-indicator';
        typingDiv.innerHTML = '<span></span><span></span><span></span>';
        aiChatBody.appendChild(typingDiv);
        scrollToBottom();
        return id;
    }

    function removeTypingIndicator(id) {
        const el = document.getElementById(id);
        if (el) el.remove();
    }

    function scrollToBottom() {
        if (aiChatBody) {
            aiChatBody.scrollTop = aiChatBody.scrollHeight;
        }
    }
});
