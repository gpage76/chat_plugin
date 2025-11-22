jQuery(document).ready(function($) {
    const widget = $('#somosavatar-chat-widget');
    const toggleBtn = $('#sac-toggle-btn');
    const closeBtn = $('#sac-close-btn');
    const sendBtn = $('#sac-send-btn');
    const input = $('#sac-input');
    const messagesContainer = $('#sac-messages');

    // Toggle Chat
    function toggleChat() {
        widget.toggleClass('closed');
        if (!widget.hasClass('closed')) {
            input.focus();
        }
    }

    toggleBtn.on('click', toggleChat);
    closeBtn.on('click', toggleChat);

    // Send Message
    function sendMessage() {
        const text = input.val().trim();
        if (!text) return;

        // Add User Message
        addMessage(text, 'user');
        input.val('');

        // Show Typing Indicator
        showTyping();

        // Send to n8n
        const webhookUrl = somosavatarChatData.webhookUrl;
        
        if (!webhookUrl) {
            removeTyping();
            addMessage('Error: URL del Webhook no configurada.', 'bot');
            return;
        }

        $.ajax({
            url: webhookUrl,
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ message: text }),
            success: function(response) {
                removeTyping();
                // Handle response structure from n8n (adjust based on actual n8n output)
                // Assuming n8n returns { "output": "Respuesta..." } or just the text
                let botReply = '';
                if (typeof response === 'string') {
                    botReply = response;
                } else if (response.output) {
                    botReply = response.output;
                } else if (response.text) {
                    botReply = response.text;
                } else if (response.message) {
                    botReply = response.message;
                } else {
                    botReply = JSON.stringify(response); // Fallback
                }
                addMessage(botReply, 'bot');
            },
            error: function(err) {
                removeTyping();
                console.error('Error sending message:', err);
                addMessage('Lo siento, hubo un error al conectar con el servidor.', 'bot');
            }
        });
    }

    sendBtn.on('click', sendMessage);
    input.on('keypress', function(e) {
        if (e.which === 13) {
            sendMessage();
        }
    });

    // Helper: Add Message
    function addMessage(text, sender) {
        const div = $('<div class="sac-message ' + sender + '"></div>');
        const bubble = $('<div class="sac-bubble"></div>');
        
        // Simple formatting
        let formattedText = text
            .replace(/\n/g, '<br>')
            .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>'); // Bold

        bubble.html(formattedText);
        div.append(bubble);
        messagesContainer.append(div);
        scrollToBottom();
    }

    // Helper: Typing Indicator
    function showTyping() {
        const typingHtml = `
            <div class="sac-message bot typing-indicator" id="sac-typing">
                <div class="sac-typing">
                    <div class="sac-dot"></div>
                    <div class="sac-dot"></div>
                    <div class="sac-dot"></div>
                </div>
            </div>
        `;
        messagesContainer.append(typingHtml);
        scrollToBottom();
    }

    function removeTyping() {
        $('#sac-typing').remove();
    }

    function scrollToBottom() {
        messagesContainer.scrollTop(messagesContainer[0].scrollHeight);
    }
});
