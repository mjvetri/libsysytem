/**
 * chatbot_widget.js
 * Floating chatbot widget for library system
 */

(function() {
    // Create chatbot widget HTML
    const createChatbotWidget = () => {
        const widget = document.createElement('div');
        widget.id = 'chatbot-widget';
        widget.innerHTML = `
            <div class="chatbot-widget-container">
                <!-- Widget Button -->
                <div class="chatbot-toggle" id="chatbotToggle">
                    <span class="chatbot-icon">
                        <i class="fas fa-robot"></i>
                    </span>
                    <span class="chatbot-label">Chat</span>
                    <span class="close-icon" style="display:none;">
                        <i class="fas fa-times"></i>
                    </span>
                </div>

                <!-- Widget Window -->
                <div class="chatbot-window" id="chatbotWindow" style="display:none;">
                    <div class="chatbot-header">
                        <h3>🤖 Library Assistant</h3>
                        <button class="minimize-btn" id="minimizeBtn">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>

                    <div class="chatbot-messages" id="chatbotMessages">
                        <!-- Messages will appear here -->
                    </div>

                    <div class="chatbot-suggestions" id="chatbotSuggestions">
                        <!-- Suggestions appear here -->
                    </div>

                    <div class="chatbot-input">
                        <input 
                            type="text" 
                            id="chatbotInput" 
                            placeholder="Ask anything..." 
                            autocomplete="off"
                        >
                        <button id="chatbotSendBtn">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        return widget;
    };

    // Add CSS styles
    const addStyles = () => {
        const style = document.createElement('style');
        style.textContent = `
            #chatbot-widget {
                position: fixed;
                bottom: 20px;
                right: 20px;
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
                z-index: 9999;
            }

            .chatbot-widget-container {
                position: relative;
                width: 380px;
            }

            .chatbot-toggle {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                width: 60px;
                height: 60px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border-radius: 50%;
                cursor: pointer;
                color: white;
                font-weight: 600;
                box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
                transition: all 0.3s ease;
                position: relative;
                margin-left: auto;
            }

            .chatbot-toggle:hover {
                transform: scale(1.1);
                box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
            }

            .chatbot-toggle.active {
                width: auto;
                padding: 12px 20px;
                border-radius: 25px;
                gap: 10px;
            }

            .chatbot-icon {
                font-size: 24px;
                display: flex;
                align-items: center;
            }

            .chatbot-label {
                display: none;
                font-size: 14px;
            }

            .chatbot-toggle.active .chatbot-label {
                display: inline;
            }

            .chatbot-toggle.active .chatbot-icon {
                display: none;
            }

            .close-icon {
                font-size: 18px;
                display: flex;
                align-items: center;
            }

            .chatbot-toggle.active .close-icon {
                display: flex;
            }

            .chatbot-window {
                position: absolute;
                bottom: 80px;
                right: 0;
                width: 100%;
                background: white;
                border-radius: 12px;
                box-shadow: 0 5px 40px rgba(0, 0, 0, 0.16);
                display: flex;
                flex-direction: column;
                height: 500px;
                animation: slideUp 0.3s ease;
            }

            @keyframes slideUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .chatbot-header {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 16px;
                border-radius: 12px 12px 0 0;
                display: flex;
                justify-content: space-between;
                align-items: center;
                border-bottom: 1px solid rgba(255,255,255,0.1);
            }

            .chatbot-header h3 {
                margin: 0;
                font-size: 16px;
                font-weight: 600;
            }

            .minimize-btn {
                background: transparent;
                border: none;
                color: white;
                cursor: pointer;
                font-size: 18px;
                padding: 4px;
                display: flex;
                align-items: center;
            }

            .minimize-btn:hover {
                opacity: 0.8;
            }

            .chatbot-messages {
                flex: 1;
                overflow-y: auto;
                padding: 16px;
                background: #f8f9fa;
                display: flex;
                flex-direction: column;
                gap: 10px;
            }

            .chat-message {
                display: flex;
                margin-bottom: 12px;
                animation: slideIn 0.3s ease;
            }

            @keyframes slideIn {
                from {
                    opacity: 0;
                    transform: translateY(10px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .chat-message.user {
                justify-content: flex-end;
            }

            .chat-message.bot {
                justify-content: flex-start;
            }

            .message-text {
                max-width: 80%;
                padding: 10px 12px;
                border-radius: 10px;
                font-size: 13px;
                line-height: 1.4;
                word-wrap: break-word;
            }

            .chat-message.user .message-text {
                background: #667eea;
                color: white;
                border-bottom-right-radius: 2px;
            }

            .chat-message.bot .message-text {
                background: white;
                color: #333;
                border: 1px solid #e0e0e0;
                border-bottom-left-radius: 2px;
            }

            .chat-message.bot .message-text strong {
                color: #667eea;
            }

            .chatbot-suggestions {
                padding: 0 16px;
                display: flex;
                flex-wrap: wrap;
                gap: 6px;
                max-height: 80px;
                overflow-y: auto;
            }

            .suggestion-pill {
                padding: 6px 10px;
                background: #f0f0f0;
                border: 1px solid #ddd;
                border-radius: 16px;
                cursor: pointer;
                font-size: 12px;
                transition: all 0.3s;
                white-space: nowrap;
            }

            .suggestion-pill:hover {
                background: #667eea;
                color: white;
                border-color: #667eea;
            }

            .chatbot-input {
                padding: 12px;
                border-top: 1px solid #e0e0e0;
                display: flex;
                gap: 8px;
                background: white;
                border-radius: 0 0 12px 12px;
            }

            .chatbot-input input {
                flex: 1;
                padding: 10px 12px;
                border: 1px solid #e0e0e0;
                border-radius: 20px;
                font-size: 13px;
                outline: none;
                transition: border-color 0.3s;
            }

            .chatbot-input input:focus {
                border-color: #667eea;
            }

            .chatbot-input button {
                padding: 10px 12px;
                background: #667eea;
                color: white;
                border: none;
                border-radius: 50%;
                cursor: pointer;
                width: 36px;
                height: 36px;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.3s;
                font-size: 14px;
            }

            .chatbot-input button:hover {
                background: #5568d3;
                transform: scale(1.05);
            }

            .loading-dots {
                display: flex;
                gap: 4px;
                align-items: center;
            }

            .loading-dots span {
                width: 6px;
                height: 6px;
                background: #999;
                border-radius: 50%;
                animation: bounce 1.4s infinite;
            }

            .loading-dots span:nth-child(2) {
                animation-delay: 0.2s;
            }

            .loading-dots span:nth-child(3) {
                animation-delay: 0.4s;
            }

            @keyframes bounce {
                0%, 80%, 100% {
                    transform: translateY(0);
                }
                40% {
                    transform: translateY(-8px);
                }
            }

            .widget-notification {
                position: absolute;
                top: -8px;
                right: -8px;
                background: #e74c3c;
                color: white;
                border-radius: 50%;
                width: 24px;
                height: 24px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 12px;
                font-weight: bold;
            }

            @media (max-width: 480px) {
                .chatbot-widget-container {
                    width: calc(100vw - 40px);
                    max-width: 100%;
                }

                .chatbot-window {
                    bottom: 70px;
                    height: 60vh;
                }

                .message-text {
                    max-width: 90%;
                }
            }
        `;
        document.head.appendChild(style);
    };

    // Initialize chatbot
    const initChatbot = () => {
        // Add styles
        addStyles();

        // Create widget
        const widget = createChatbotWidget();
        document.body.appendChild(widget);

        // Get elements
        const toggle = document.getElementById('chatbotToggle');
        const window = document.getElementById('chatbotWindow');
        const messages = document.getElementById('chatbotMessages');
        const input = document.getElementById('chatbotInput');
        const sendBtn = document.getElementById('chatbotSendBtn');
        const suggestionsContainer = document.getElementById('chatbotSuggestions');
        const minimizeBtn = document.getElementById('minimizeBtn');

        let isOpen = false;
        let currentSuggestions = [
            'Search for a book',
            'Tell me about membership',
            'Library hours',
            'Payment info'
        ];

        // Toggle widget
        toggle.addEventListener('click', () => {
            isOpen = !isOpen;
            if (isOpen) {
                window.style.display = 'flex';
                toggle.classList.add('active');
                input.focus();
                if (messages.children.length === 0) {
                    addBotMessage('👋 Hello! How can I help you today?', currentSuggestions);
                }
            } else {
                window.style.display = 'none';
                toggle.classList.remove('active');
            }
        });

        // Minimize button
        minimizeBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            isOpen = false;
            window.style.display = 'none';
            toggle.classList.remove('active');
        });

        // Send message
        const sendMessage = () => {
            const message = input.value.trim();
            if (!message) return;

            addUserMessage(message);
            input.value = '';

            // Show loading
            const loadingMsg = document.createElement('div');
            loadingMsg.className = 'chat-message bot';
            loadingMsg.innerHTML = '<div class="message-text loading-dots"><span></span><span></span><span></span></div>';
            loadingMsg.id = 'loading-msg';
            messages.appendChild(loadingMsg);
            messages.scrollTop = messages.scrollHeight;

            // Send to server
            fetch('chatbot_functions.php?action=talk', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'message=' + encodeURIComponent(message)
            })
            .then(r => r.json())
            .then(data => {
                document.getElementById('loading-msg')?.remove();
                if (data.success) {
                    currentSuggestions = data.suggestions || currentSuggestions;
                    addBotMessage(data.message, data.suggestions);
                } else {
                    addBotMessage('Sorry, I encountered an error. Please try again.', currentSuggestions);
                }
            })
            .catch(err => {
                document.getElementById('loading-msg')?.remove();
                addBotMessage('Connection error. Please try again.', currentSuggestions);
            });
        };

        sendBtn.addEventListener('click', sendMessage);
        input.addEventListener('keypress', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });

        // Add user message
        const addUserMessage = (msg) => {
            const msgEl = document.createElement('div');
            msgEl.className = 'chat-message user';
            msgEl.innerHTML = `<div class="message-text">${escapeHtml(msg)}</div>`;
            messages.appendChild(msgEl);
            messages.scrollTop = messages.scrollHeight;
        };

        // Add bot message
        const addBotMessage = (msg, suggestions = []) => {
            const msgEl = document.createElement('div');
            msgEl.className = 'chat-message bot';
            const formatted = msg
                .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                .replace(/\n/g, '<br>');
            msgEl.innerHTML = `<div class="message-text">${formatted}</div>`;
            messages.appendChild(msgEl);

            if (suggestions.length > 0) {
                suggestionsContainer.innerHTML = '';
                suggestions.forEach(s => {
                    const btn = document.createElement('button');
                    btn.className = 'suggestion-pill';
                    btn.textContent = s;
                    btn.onclick = () => {
                        input.value = s;
                        sendMessage();
                    };
                    suggestionsContainer.appendChild(btn);
                });
            }

            messages.scrollTop = messages.scrollHeight;
        };

        // Escape HTML
        const escapeHtml = (text) => {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        };
    };

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initChatbot);
    } else {
        initChatbot();
    }
})();
