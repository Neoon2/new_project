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
            addBotMessage("Hello! I'm JAWIN, your massage booking assistant. How can I help you today?");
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
        
        // Show typing indicator
        showTypingIndicator();
        
        setTimeout(() => {
            hideTypingIndicator();
            let response = '';
            const msg = message.toLowerCase();
            
            if (msg.includes('hello') || msg.includes('hi') || msg.includes('hey')) {
                response = '👋 Hello! Welcome to J4WIN Massage! I\'m here to help you with bookings, services, and any questions you have. How can I assist you today?';
            } else if (msg.includes('service') || msg.includes('offer') || msg.includes('massage')) {
                response = '💆‍♀️ **Our Premium Services:**\n\n🌟 **Main Services:**\n• Swedish Massage - Relaxing full-body massage\n• Shiatsu Massage - Japanese pressure point therapy\n• Thai Massage - Traditional stretching & pressure\n• Hot Stone Massage - Heated stone therapy\n• J4WIN Signature - Our premium combination\n• Couple Massage - Romantic experience for two\n• Pre-natal Massage - Safe for expecting mothers\n\n🎁 **FREE Add-ons (Choose 1):**\n• Ventosa (Cupping)\n• Body Scrub\n• Hot Stone therapy\n• Foot Reflexology\n• Earwax Candling\n\n💰 Starting at ₱1,000 (2-hour minimum)\n🚗 Transportation included!';
            } else if (msg.includes('book') || msg.includes('appointment') || msg.includes('schedule')) {
                response = '📅 **Ready to Book?**\n\n✨ **Easy Booking Options:**\n\n1️⃣ **Online:** Click the "Book Now" button on our homepage\n2️⃣ **Call/Text:** +63 999 956 9430\n3️⃣ **Email:** j4winmsg0307@gmail.com\n\n🏠 **Service Types:**\n• Home Service - We come to you!\n• Hotel Service - Perfect for travelers\n\n⏰ **Available:** 8:00 AM - 3:00 AM daily\n🔥 **Peak Hours:** 4:00 PM - 11:00 PM (book early!)\n\nWould you like me to help you start a booking?';
            } else if (msg.includes('price') || msg.includes('cost') || msg.includes('rate')) {
                response = '💰 **Transparent Pricing:**\n\n🎯 **Base Rate:** ₱1,000\n⏱️ **Minimum:** 2 hours\n🚗 **Transportation:** Included FREE\n🎁 **Bonus:** 1 FREE add-on service\n\n💳 **Payment Options:**\n• Cash on arrival\n• GCash/PayMaya\n• Bank transfer\n\n📍 **Coverage Areas:**\n• Metro Manila & nearby provinces\n• Special rates for far locations\n\nNeed a quote for your specific location?';
            } else if (msg.includes('time') || msg.includes('hour') || msg.includes('schedule') || msg.includes('available')) {
                response = '🕐 **Operating Hours:**\n\n📅 **Daily:** 8:00 AM - 3:00 AM\n🔥 **Peak Hours:** 4:00 PM - 11:00 PM\n⭐ **Best Times:** Morning & late evening\n\n⚡ **Quick Tips:**\n• Book 2-4 hours in advance\n• Peak hours fill up fast\n• Early morning slots often available\n• Late night bookings welcome\n\n📞 **24/7 Booking:** +63 999 956 9430\n\nWhat time works best for you?';
            } else if (msg.includes('contact') || msg.includes('phone') || msg.includes('call')) {
                response = '📞 **Get In Touch:**\n\n🔥 **Primary:** +63 999 956 9430\n📧 **Email:** j4winmsg0307@gmail.com\n\n💬 **Best Ways to Reach Us:**\n• Call/Text for fastest response\n• WhatsApp available\n• Viber messaging\n• Facebook Messenger\n\n⏰ **Response Time:**\n• Calls: Immediate\n• Text/Chat: Within 15 minutes\n• Email: Within 1 hour\n\nPrefer to call or text?';
            } else if (msg.includes('location') || msg.includes('area') || msg.includes('where')) {
                response = '📍 **Service Areas:**\n\n🏙️ **Metro Manila:**\n• Makati • BGC • Ortigas\n• Quezon City • Manila\n• Pasig • Mandaluyong\n\n🌆 **Nearby Provinces:**\n• Pampanga • Bataan • Batangas\n• Baguio • La Union • Tarlac\n• Dagupan • Laoag • Vigan\n\n🚗 **We Come to You:**\n• Hotels & Resorts\n• Condos & Homes\n• Offices (after hours)\n\nWhere would you like your massage?';
            } else if (msg.includes('thank') || msg.includes('thanks')) {
                response = '🙏 You\'re very welcome! I\'m always here to help make your massage experience perfect. \n\nIs there anything else you\'d like to know about our services? 😊';
            } else if (msg.includes('bye') || msg.includes('goodbye')) {
                response = '👋 Thank you for chatting with JAWIN! Remember, we\'re just a call away at +63 999 956 9430 for your next relaxing massage experience. Take care! 🌟';
            } else {
                response = '🤖 **Hi there!** Thanks for reaching out to J4WIN Massage! \n\n💬 I can help you with:\n• Service information\n• Booking appointments\n• Pricing details\n• Available time slots\n• Contact information\n\n📞 **For immediate assistance:** +63 999 956 9430\n\nWhat would you like to know? 😊';
            }
            addBotMessage(response);
        }, 1200);
    }
    
    function showTypingIndicator() {
        const typingDiv = document.createElement('div');
        typingDiv.className = 'message bot typing-indicator';
        typingDiv.innerHTML = `
            <div class="typing-dots">
                <span></span>
                <span></span>
                <span></span>
            </div>
        `;
        chatMessages.appendChild(typingDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    
    function hideTypingIndicator() {
        const typingIndicator = chatMessages.querySelector('.typing-indicator');
        if (typingIndicator) {
            typingIndicator.remove();
        }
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