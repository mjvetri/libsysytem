<?php
/**
 * chatbot.php
 * Chatbot full-page interface
 */

require_once 'config.php';
require_once 'chatbot_functions.php';

// Start session
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Chatbot - Get Help</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .chatbot-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .chatbot-header {
            background: white;
            border-radius: 12px 12px 0 0;
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #e0e0e0;
        }

        .chatbot-header h1 {
            color: #333;
            margin: 0 0 10px 0;
            font-size: 24px;
        }

        .chatbot-header p {
            color: #666;
            margin: 0;
            font-size: 14px;
        }

        .chatbot-content {
            display: flex;
            height: 600px;
            background: white;
        }

        .chat-history {
            flex: 1;
            border-right: 1px solid #e0e0e0;
            display: flex;
            flex-direction: column;
        }

        .messages {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            background: #f9f9f9;
        }

        .message {
            margin-bottom: 15px;
            display: flex;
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

        .message.user {
            justify-content: flex-end;
        }

        .message.bot {
            justify-content: flex-start;
        }

        .message-bubble {
            max-width: 70%;
            padding: 12px 16px;
            border-radius: 12px;
            line-height: 1.4;
            word-wrap: break-word;
        }

        .message.user .message-bubble {
            background: #667eea;
            color: white;
            border-bottom-right-radius: 4px;
        }

        .message.bot .message-bubble {
            background: #e0e0e0;
            color: #333;
            border-bottom-left-radius: 4px;
        }

        .input-area {
            padding: 20px;
            border-top: 1px solid #e0e0e0;
            display: flex;
            gap: 10px;
        }

        .input-area input {
            flex: 1;
            padding: 12px 16px;
            border: 1px solid #ddd;
            border-radius: 24px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s;
        }

        .input-area input:focus {
            border-color: #667eea;
        }

        .input-area button {
            padding: 12px 24px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 24px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s;
        }

        .input-area button:hover {
            background: #5568d3;
        }

        .suggestions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 16px;
        }

        .suggestion-btn {
            padding: 8px 12px;
            background: #f0f0f0;
            border: 1px solid #ddd;
            border-radius: 16px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s;
        }

        .suggestion-btn:hover {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: #999;
            text-align: center;
        }

        .empty-state-icon {
            font-size: 48px;
            margin-bottom: 10px;
        }

        .typing-indicator {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .typing-dot {
            width: 8px;
            height: 8px;
            background: #999;
            border-radius: 50%;
            animation: typing 1.4s infinite;
        }

        .typing-dot:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-dot:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes typing {
            0%, 60%, 100% {
                opacity: 0.3;
                transform: translateY(0);
            }
            30% {
                opacity: 1;
                transform: translateY(-10px);
            }
        }

        .back-button {
            position: absolute;
            top: 20px;
            left: 20px;
            text-decoration: none;
            color: white;
            font-size: 24px;
            padding: 5px 10px;
        }

        .back-button:hover {
            opacity: 0.8;
        }

        @media (max-width: 768px) {
            .chatbot-content {
                height: auto;
                flex-direction: column;
            }

            .chat-history {
                border-right: none;
                border-bottom: 1px solid #e0e0e0;
            }

            .message-bubble {
                max-width: 85%;
            }

            .suggestions {
                margin-bottom: 12px;
            }

            .suggestion-btn {
                font-size: 11px;
                padding: 6px 10px;
            }
        }
    </style>
</head>
<body>
    <div class="chatbot-container">
        <a href="index.php" class="back-button">←</a>

        <div class="chatbot-header">
            <h1>📞 Library Assistant</h1>
            <p>Ask me anything about our library services</p>
        </div>

        <div class="chatbot-content">
            <div class="chat-history">
                <div class="messages" id="messages">
                    <div class="empty-state">
                        <div class="empty-state-icon">👋</div>
                        <p>Hello! I'm your library assistant.<br>How can I help you today?</p>
                    </div>
                </div>

                <div class="input-area">
                    <input type="text" id="userInput" placeholder="Ask me about library hours, books, borrowing, fines..." autocomplete="off">
                    <button onclick="sendMessage()">Send</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const messagesContainer = document.getElementById('messages');
        const userInput = document.getElementById('userInput');
        const conversationHistory = [];

        // Load initial suggestions
        document.addEventListener('DOMContentLoaded', function() {
            loadSuggestions('greeting');
        });

        // Send message on Enter key
        userInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && userInput.value.trim()) {
                sendMessage();
            }
        });

        function sendMessage() {
            const message = userInput.value.trim();
            if (!message) return;

            // Add user message to chat
            addMessage('user', message);
            userInput.value = '';

            // Show typing indicator
            addTypingIndicator();

            // Send to API
            fetch('api/chatbot.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ message: message })
            })
            .then(response => response.json())
            .then(data => {
                // Remove typing indicator
                removeTypingIndicator();

                if (data.success) {
                    addMessage('bot', data.message);

                    // Add suggestions
                    if (data.suggestions && data.suggestions.length > 0) {
                        addSuggestions(data.suggestions);
                    }
                } else {
                    addMessage('bot', 'Sorry, I encountered an error. Please try again.');
                }

                scrollToBottom();
            })
            .catch(error => {
                removeTypingIndicator();
                console.error('Error:', error);
                addMessage('bot', 'Sorry, I encountered an error. Please try again.');
                scrollToBottom();
            });
        }

        function addMessage(sender, message) {
            // Clear empty state on first message
            const emptyState = messagesContainer.querySelector('.empty-state');
            if (emptyState) {
                emptyState.remove();
            }

            const messageDiv = document.createElement('div');
            messageDiv.className = 'message ' + sender;

            const bubble = document.createElement('div');
            bubble.className = 'message-bubble';
            bubble.innerHTML = message.replace(/\n/g, '<br>');

            messageDiv.appendChild(bubble);
            messagesContainer.appendChild(messageDiv);

            conversationHistory.push({ sender, message });
        }

        function addSuggestions(suggestions) {
            const suggestionsDiv = document.createElement('div');
            suggestionsDiv.className = 'suggestions';

            suggestions.forEach(suggestion => {
                const btn = document.createElement('button');
                btn.className = 'suggestion-btn';
                btn.textContent = suggestion;
                btn.onclick = function() {
                    userInput.value = suggestion;
                    sendMessage();
                };
                suggestionsDiv.appendChild(btn);
            });

            messagesContainer.appendChild(suggestionsDiv);
        }

        function addTypingIndicator() {
            const typeDiv = document.createElement('div');
            typeDiv.className = 'message bot';
            typeDiv.id = 'typing-indicator';

            const bubble = document.createElement('div');
            bubble.className = 'message-bubble typing-indicator';

            for (let i = 0; i < 3; i++) {
                const dot = document.createElement('div');
                dot.className = 'typing-dot';
                bubble.appendChild(dot);
            }

            typeDiv.appendChild(bubble);
            messagesContainer.appendChild(typeDiv);
            scrollToBottom();
        }

        function removeTypingIndicator() {
            const indicator = document.getElementById('typing-indicator');
            if (indicator) {
                indicator.remove();
            }
        }

        function loadSuggestions(intent) {
            fetch('api/chatbot.php?action=suggestions&intent=' + intent)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        addSuggestions(data.suggestions);
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        function scrollToBottom() {
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }
    </script>
</body>
</html>