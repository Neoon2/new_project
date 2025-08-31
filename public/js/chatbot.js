document.addEventListener('DOMContentLoaded', function () {
    const chatbotToggle = document.querySelector('.chatbot-toggle');
    const chatbotWidget = document.querySelector('.chatbot-widget');
    const closeChatbot = document.querySelector('.close-chatbot');
    const sendBtn = document.querySelector('.send-btn');
    const chatInput = document.querySelector('.chatbot-input input');
    const chatMessages = document.querySelector('.chatbot-messages');
    const suggestionBtns = document.querySelectorAll('.suggestion-btn');

    function openChatbot() {
        chatbotWidget.classList.add('active');
        chatbotToggle.style.display = 'none';
        setTimeout(() => chatInput.focus(), 300);
        if (chatMessages && chatMessages.children.length === 0) {
            addBotMessage("Hello! I'm your virtual assistant. How can I help you today?");
        }
    }
    function closeChatbotWidget() {
        chatbotWidget.classList.remove('active');
        chatbotToggle.style.display = 'flex';
    }
    function addBotMessage(text) {
        const botMessage = document.createElement('div');
        botMessage.className = 'message bot';
        botMessage.innerHTML = `<p>${text}</p>`;
        chatMessages.appendChild(botMessage);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    function addUserMessage(text) {
        const userMessage = document.createElement('div');
        userMessage.className = 'message user';
        userMessage.innerHTML = `<p>${text}</p>`;
        chatMessages.appendChild(userMessage);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    function sendMessage(message) {
        if (!message) return;
        addUserMessage(message);
        chatInput.value = '';
        setTimeout(() => {
            let response = '';
            const msg = message.toLowerCase();
            if (msg.includes('service') || msg.includes('offer')) {
                response = 'We offer Swedish, Shiatsu, Thai, and Combination massages. Prices range from ₱499 to ₱799.';
            } else if (msg.includes('book') || msg.includes('appointment')) {
                response = 'You can book an appointment by clicking the "Appoint Now" button or calling us directly.';
            } else if (msg.includes('price') || msg.includes('cost')) {
                response = 'Our prices start at ₱499 for Swedish massage, ₱599 for Thai, ₱699 for Shiatsu, and ₱799 for Combination.';
            } else if (msg.includes('time') || msg.includes('hour')) {
                response = 'We are open daily from 8:00 AM to 10:00 PM. Book in advance during peak hours (4 PM - 10 PM).';
            } else if (msg.includes('contact')) {
                response = 'You can call us at +63 912 345 6789 or email info@j4winmassage.com.';
            } else {
                response = 'Thank you for your message. Our team will get back to you soon!';
            }
            addBotMessage(response);
        }, 800);
    }

    if (chatbotToggle) chatbotToggle.addEventListener('click', openChatbot);
    if (closeChatbot) closeChatbot.addEventListener('click', closeChatbotWidget);
    if (sendBtn) sendBtn.addEventListener('click', () => sendMessage(chatInput.value.trim()));
    if (chatInput) chatInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendMessage(chatInput.value.trim());
    });
    suggestionBtns.forEach(btn => {
        btn.addEventListener('click', () => sendMessage(btn.textContent));
    });
});