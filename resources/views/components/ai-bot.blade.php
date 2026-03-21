<!-- Global AI Assistant Chatbot -->
<div class="ai-bot-wrapper">
    <!-- Chat Button -->
    <button id="aiBotBtn" class="ai-bot-btn shadow-lg" aria-label="Open AI Assistant">
        <i class="bi bi-robot"></i>
        <span class="pulse-ring"></span>
    </button>

    <!-- Chat Window -->
    <div id="aiChatWindow" class="ai-chat-window shadow-lg d-none">
        <div class="ai-chat-header">
            <div class="d-flex align-items-center gap-2">
                <div class="ai-avatar">
                    <i class="bi bi-robot text-white"></i>
                </div>
                <div>
                    <h6 class="mb-0 text-white fw-bold">QuickBite AI</h6>
                    <small class="text-white text-opacity-75">Food & Calories Expert</small>
                </div>
            </div>
            <button id="closeAiChat" class="btn-close-chat text-white"><i class="bi bi-x-lg"></i></button>
        </div>

        <div class="ai-chat-body" id="aiChatBody">
            <div class="ai-message received">
                Hello! 👋 I'm your QuickBite AI Assistant. I can help recommend dishes or estimate calories. Try asking:
                <ul class="mb-0 mt-2 ps-3">
                    <li>"Suggest something spicy"</li>
                    <li>"How many calories in a burger?"</li>
                    <li>"What's popular?"</li>
                </ul>
            </div>
        </div>

        <div class="ai-chat-footer">
            <form id="aiChatForm" class="d-flex gap-2">
                <input type="text" id="aiChatInput" class="form-control rounded-pill border-0 ai-input" placeholder="Ask me anything..." required autocomplete="off">
                <button type="submit" class="btn btn-primary rounded-circle ai-send-btn d-flex align-items-center justify-content-center">
                    <i class="bi bi-send-fill"></i>
                </button>
            </form>
        </div>
    </div>
</div>
