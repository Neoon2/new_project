document.addEventListener('DOMContentLoaded', function () {
    const chatbotToggle = document.querySelector('.chatbot-toggle');
    const chatbotWidget = document.querySelector('.chatbot-widget');
    const closeChatbot = document.querySelector('.close-chatbot');
    const sendBtn = document.querySelector('.send-btn');
    const chatInput = document.querySelector('.chatbot-input input');
    const chatMessages = document.querySelector('.chatbot-messages');
    const browseFaqsBtn = document.querySelector('.browse-faqs-btn');
    const faqModal = document.querySelector('.faq-modal');
    const closeFaqModal = document.querySelector('.close-faq-modal');
    const faqList = document.querySelector('.faq-list');
    
    // FAQ Data Management
    let faqs = [];
    
    // Load FAQs from database
    loadFAQs();
    
    // Reload FAQs every 30 seconds to get updates
    setInterval(loadFAQs, 30000);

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
    async function loadFAQs() {
        try {
            const response = await fetch('/api/faqs', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            });
            
            if (response.ok) {
                faqs = await response.json();
                console.log('FAQs loaded successfully:', faqs.length, 'items');
                console.log('FAQ data:', faqs);
            } else {
                console.error('Failed to load FAQs:', response.status, response.statusText);
            }
        } catch (error) {
            console.error('Error loading FAQs:', error);
        }
    }


    function openFaqModal() {
        if (faqModal) {
            faqModal.style.display = 'flex';
            populateFaqList();
        }
    }

    function closeFaqModalWindow() {
        if (faqModal) {
            faqModal.style.display = 'none';
        }
    }

    function populateFaqList() {
        if (!faqList || !faqs || faqs.length === 0) {
            if (faqList) {
                faqList.innerHTML = '<div class="no-faqs" style="text-align: center; padding: 20px; color: #666;">No FAQs available at the moment.</div>';
            }
            return;
        }

        faqList.innerHTML = '';
        
        faqs.forEach((faq, index) => {
            const faqItem = document.createElement('div');
            faqItem.className = 'faq-item';
            faqItem.style.cssText = `
                border: 1px solid #e2e8f0;
                border-radius: 8px;
                margin-bottom: 12px;
                padding: 16px;
                background: #fff;
                transition: box-shadow 0.2s ease;
            `;
            faqItem.innerHTML = `
                <div class="faq-question-container">
                    <div class="faq-question-text" style="margin-bottom: 12px;">
                        <i class="fas fa-question-circle" style="color: #67a980; margin-right: 8px;"></i>
                        <span style="font-weight: 600; color: #2d3748;">${escapeHtml(faq.question)}</span>
                    </div>
                    <button class="ask-this-btn" data-question="${escapeHtml(faq.question)}" style="
                        background: #67a980;
                        color: white;
                        border: none;
                        padding: 8px 16px;
                        border-radius: 6px;
                        cursor: pointer;
                        font-size: 14px;
                        transition: background 0.2s ease;
                    ">
                        <i class="fas fa-comment"></i> Ask this question
                    </button>
                </div>
            `;
            
            // Add hover effect
            faqItem.addEventListener('mouseenter', function() {
                this.style.boxShadow = '0 4px 12px rgba(0,0,0,0.1)';
            });
            faqItem.addEventListener('mouseleave', function() {
                this.style.boxShadow = 'none';
            });
            
            faqList.appendChild(faqItem);
        });

        // Add event listeners for "Ask this question" buttons
        const askBtns = faqList.querySelectorAll('.ask-this-btn');

        askBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const question = this.getAttribute('data-question');
                closeFaqModalWindow();
                sendMessage(question);
            });
            
            // Add hover effect to buttons
            btn.addEventListener('mouseenter', function() {
                this.style.background = '#5a9370';
            });
            btn.addEventListener('mouseleave', function() {
                this.style.background = '#67a980';
            });
        });
    }
    
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function findFAQMatch(message) {
        const msg = message.toLowerCase().trim();
        
        if (!faqs || faqs.length === 0) {
            console.log('No FAQs available for matching');
            return null;
        }
        
        console.log('Searching FAQs for message:', msg);
        
        let bestMatch = null;
        let bestScore = 0;
        
        // Look for exact or partial matches in FAQ questions
        for (const faq of faqs) {
            if (!faq.question || !faq.answer) continue;
            
            const question = faq.question.toLowerCase();
            const answer = faq.answer;
            let score = 0;
            
            // Check for exact question match (highest priority)
            if (question === msg || msg === question) {
                console.log('Exact match found:', faq.question);
                return answer;
            }
            
            // Check for direct substring matches
            if (question.includes(msg) || msg.includes(question)) {
                score += 15;
            }
            
            // Enhanced keyword matching
            const questionWords = question.split(/\s+/).filter(word => word.length > 2);
            const messageWords = msg.split(/\s+/).filter(word => word.length > 2);
            
            // Common words to skip
            const commonWords = ['the', 'and', 'are', 'what', 'how', 'where', 'when', 'who', 'why', 'can', 'will', 'would', 'could', 'should', 'you', 'your', 'our', 'we', 'do', 'does', 'is', 'have', 'has'];
            const filteredQuestionWords = questionWords.filter(word => !commonWords.includes(word));
            const filteredMessageWords = messageWords.filter(word => !commonWords.includes(word));
            
            let keywordMatches = 0;
            let exactWordMatches = 0;
            
            // Check for keyword matches
            for (const qWord of filteredQuestionWords) {
                for (const mWord of filteredMessageWords) {
                    if (qWord === mWord) {
                        exactWordMatches++;
                        score += 5;
                    } else if (mWord.includes(qWord) || qWord.includes(mWord)) {
                        keywordMatches++;
                        score += 2;
                    }
                }
            }
            
            // Special keyword boosting for important terms
            const importantKeywords = ['massage', 'service', 'price', 'cost', 'book', 'appointment', 'location', 'time', 'hour', 'contact', 'phone', 'home', 'hotel'];
            for (const keyword of importantKeywords) {
                if (msg.includes(keyword) && question.includes(keyword)) {
                    score += 8;
                }
            }
            
            // Require meaningful matches
            if (score > bestScore && (exactWordMatches >= 1 || keywordMatches >= 2 || score >= 15)) {
                bestMatch = faq;
                bestScore = score;
            }
        }
        
        if (bestMatch) {
            console.log('Best match found:', bestMatch.question, 'score:', bestScore);
            return bestMatch.answer;
        }
        
        console.log('No FAQ match found for:', msg);
        return null;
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
            
            // First, try to find a match in FAQs
            const faqResponse = findFAQMatch(message);
            if (faqResponse) {
                response = faqResponse;
            }
            // If no FAQ match, use predefined responses
            else if (msg.includes('hello') || msg.includes('hi') || msg.includes('hey')) {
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
    if (browseFaqsBtn) browseFaqsBtn.addEventListener('click', openFaqModal);
    if (closeFaqModal) closeFaqModal.addEventListener('click', closeFaqModalWindow);
    
    // Close modal when clicking outside
    if (faqModal) {
        faqModal.addEventListener('click', function(e) {
            if (e.target === faqModal) {
                closeFaqModalWindow();
            }
        });
    }
    
});