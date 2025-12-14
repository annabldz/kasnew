<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Chatbot</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f5f5f5; }
        .chat-container { max-width: 800px; margin: 20px auto; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .chat-header { background: #007bff; color: white; padding: 15px; border-radius: 8px 8px 0 0; text-align: center; }
        .chat-messages { height: 400px; overflow-y: auto; padding: 15px; border-bottom: 1px solid #ddd; }
        .message { margin-bottom: 15px; }
        .message.user { text-align: right; }
        .message.bot { text-align: left; }
        .message .bubble { display: inline-block; padding: 10px 15px; border-radius: 20px; max-width: 70%; }
        .message.user .bubble { background: #007bff; color: white; }
        .message.bot .bubble { background: #e9ecef; color: black; }
        .chat-input { display: flex; padding: 15px; }
        .chat-input input { flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 20px; margin-right: 10px; }
        .chat-input button { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 20px; cursor: pointer; }
        .chat-input button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="chat-container">
        <div class="chat-header">
            <h2>AI Chatbot</h2>
        </div>
        <div class="chat-messages" id="chat-messages">
            <div class="message bot">
                <div class="bubble">Hello! How can I help you today?</div>
            </div>
        </div>
        <div class="chat-input">
            <input type="text" id="message-input" placeholder="Type your message...">
            <button id="send-button">Send</button>
        </div>
    </div>

    <script>
        document.getElementById('send-button').addEventListener('click', sendMessage);
        document.getElementById('message-input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });

        function sendMessage() {
            const input = document.getElementById('message-input');
            const message = input.value.trim();
            if (!message) return;

            addMessage('user', message);
            input.value = '';

            fetch('/chatbot/send', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: 'message=' + encodeURIComponent(message)
            })
            .then(response => response.json())
            .then(data => {
                if (data.response) {
                    addMessage('bot', data.response);
                } else {
                    addMessage('bot', 'Sorry, there was an error.');
                }
            })
            .catch(error => {
                addMessage('bot', 'Error: ' + error.message);
            });
        }

        function addMessage(sender, text) {
            const messages = document.getElementById('chat-messages');
            const messageDiv = document.createElement('div');
            messageDiv.className = 'message ' + sender;
            messageDiv.innerHTML = '<div class="bubble">' + text + '</div>';
            messages.appendChild(messageDiv);
            messages.scrollTop = messages.scrollHeight;
        }
    </script>
</body>
</html>
