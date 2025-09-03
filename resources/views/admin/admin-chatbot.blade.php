@extends('admin.layouts.app')

@php
$activeRoute = 'admin.backup';
@endphp

@section('content')
<style>
    /* Scoped styles for the Chatbot interface */
    .chatbot {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 12px;
        box-shadow: 0 1px 0 rgba(0, 0, 0, 0.02), 0 8px 20px rgba(12, 53, 36, 0.05);
    }

    .chatbot .heading {
        font-size: 18px;
        font-weight: 700;
        margin: 4px 8px 12px;
        color: #ff8a00;
    }

    .chat-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        min-height: 480px;
        max-height: 70vh;
        gap: 0;
    }

    .chat-col {
        padding: 12px 16px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .chat-col.left {
        max-height: 70vh;
    }

    .chat-col.right {
        border-left: 1px solid var(--border);
        display: flex;
        flex-direction: column;
        max-height: 70vh;
    }

    .panel-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 6px 2px 10px;
        border-bottom: 1px dashed var(--border);
        color: #6b7a85;
        font-weight: 700;
    }

    .add-faq {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: none;
        background: #fff4e6;
        color: #ff8a00;
        display: grid;
        place-items: center;
        cursor: pointer;
        box-shadow: inset 0 0 0 2px #fff, 0 2px 6px rgba(0, 0, 0, .08);
    }

    .faq-list {
        margin: 12px 0 0;
        padding: 0;
        list-style: none;
        display: grid;
        gap: 10px;
        overflow-y: auto;
        flex: 1;
        max-height: calc(70vh - 120px);
        padding-right: 8px;
    }

    .faq-list::-webkit-scrollbar {
        width: 6px;
    }

    .faq-list::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }

    .faq-list::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 3px;
    }

    .faq-list::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }

    .faq-card {
        background: #ffffff;
        border: 2px solid rgba(25, 195, 125, 0.4);
        border-radius: 10px;
        padding: 10px 12px;
        position: relative;
        cursor: pointer;
    }

    .faq-card:hover {
        background: #f6fbf7
    }

    .faq-title {
        font-weight: 700;
        font-size: 14px;
        margin-bottom: 6px;
    }

    .faq-answer {
        font-size: 12px;
        color: var(--muted);
    }

    .faq-actions {
        position: absolute;
        right: 10px;
        top: 10px;
        display: flex;
        gap: 10px;
        color: #637b88;
    }

    .quick-chat-header {
        padding: 6px 2px 10px;
        border-bottom: 1px dashed var(--border);
        text-align: center;
        color: #6b7a85;
        font-weight: 700;
    }

    .chat-placeholder {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #93a1ab;
        flex-direction: column;
        gap: 12px;
    }

    .chat-content {
        display: none;
        padding: 14px 6px
    }

    .chat-q {
        font-weight: 700;
        margin-bottom: 8px
    }

    .chat-a {
        color: var(--muted)
    }

    @media (max-width: 900px) {
        .chat-grid {
            grid-template-columns: 1fr;
            max-height: none;
            min-height: auto;
        }

        .chat-col.right {
            border-left: 0;
            border-top: 1px solid var(--border);
            max-height: 50vh;
        }

        .chat-col.left {
            max-height: 60vh;
        }

        .faq-list {
            max-height: calc(60vh - 120px);
        }
    }

    @media (max-width: 768px) {
        .chatbot {
            padding: 8px;
            margin: 0 -4px;
        }

        .chat-col {
            padding: 8px 12px;
        }

        .faq-card {
            padding: 8px 10px;
            font-size: 13px;
        }

        .faq-title {
            font-size: 13px;
        }

        .faq-answer {
            font-size: 11px;
        }

        .chat-grid {
            min-height: 300px;
        }

        .faq-list {
            max-height: calc(50vh - 100px);
            gap: 8px;
        }
    }

    @media (max-width: 480px) {
        .chatbot {
            padding: 6px;
            margin: 0 -6px;
        }

        .chat-col {
            padding: 6px 8px;
        }

        .faq-card {
            padding: 6px 8px;
            font-size: 12px;
        }

        .faq-title {
            font-size: 12px;
            margin-bottom: 4px;
        }

        .faq-answer {
            font-size: 10px;
        }

        .add-faq {
            width: 24px;
            height: 24px;
            font-size: 12px;
        }

        .faq-actions {
            right: 6px;
            top: 6px;
            font-size: 11px;
        }

        .chat-grid {
            min-height: 250px;
        }

        .faq-list {
            max-height: calc(40vh - 80px);
            gap: 6px;
        }
    }

    /* Modal styles */
    .modal {
        position: fixed;
        inset: 0;
        display: none;
        z-index: 50;
        background: rgba(0, 0, 0, .28);
        padding: 20px;
        overflow-y: auto;
    }

    .modal-dialog {
        max-width: 560px;
        margin: 40px auto;
        background: #fff;
        border-radius: 12px;
        border: 1px solid var(--border);
        box-shadow: 0 12px 30px rgba(0, 0, 0, .12);
        overflow: hidden;
        width: 100%;
    }

    .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        border-bottom: 1px solid var(--border);
    }

    .modal-title {
        font-weight: 700;
        font-size: 16px;
    }

    .modal-body {
        padding: 14px 16px;
        display: grid;
        gap: 12px;
    }

    .form-row {
        display: grid;
        gap: 6px;
    }

    .form-row label {
        font-size: 12px;
        color: var(--muted);
        font-weight: 600;
    }

    .form-row input,
    .form-row textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid var(--border);
        border-radius: 10px;
        font-family: inherit;
        font-size: 14px;
        box-sizing: border-box;
    }

    .form-row textarea {
        resize: vertical;
        min-height: 80px;
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 12px 16px;
        border-top: 1px solid var(--border);
        background: #fbfdfc;
    }

    .btn {
        padding: 10px 14px;
        border-radius: 10px;
        border: 1px solid var(--border);
        cursor: pointer;
        background: #fff;
        font-size: 14px;
        font-weight: 500;
    }

    .btn.primary {
        background: #19c37d;
        color: #fff;
        border-color: #19c37d;
    }

    .btn:hover {
        filter: brightness(0.98);
    }

    .close-x {
        background: transparent;
        border: 0;
        font-size: 18px;
        cursor: pointer;
        color: #637b88;
        padding: 4px;
    }

    /* Modal responsive styles */
    @media (max-width: 768px) {
        .modal {
            padding: 10px;
        }

        .modal-dialog {
            margin: 20px auto;
            max-width: 100%;
        }

        .modal-header {
            padding: 10px 12px;
        }

        .modal-title {
            font-size: 14px;
        }

        .modal-body {
            padding: 12px;
            gap: 10px;
        }

        .modal-footer {
            padding: 10px 12px;
            gap: 8px;
        }

        .btn {
            padding: 8px 12px;
            font-size: 13px;
        }

        .form-row input,
        .form-row textarea {
            padding: 8px 10px;
            font-size: 13px;
        }

        .form-row label {
            font-size: 11px;
        }
    }

    @media (max-width: 480px) {
        .modal {
            padding: 5px;
        }

        .modal-dialog {
            margin: 10px auto;
        }

        .modal-header {
            padding: 8px 10px;
        }

        .modal-title {
            font-size: 13px;
        }

        .modal-body {
            padding: 10px;
            gap: 8px;
        }

        .modal-footer {
            padding: 8px 10px;
            gap: 6px;
            flex-direction: column;
        }

        .btn {
            padding: 10px;
            font-size: 12px;
            width: 100%;
        }

        .form-row input,
        .form-row textarea {
            padding: 8px;
            font-size: 12px;
        }

        .form-row textarea {
            min-height: 60px;
        }

        .close-x {
            font-size: 16px;
        }
    }
</style>
<section class="chatbot">
    <div class="heading">Chatbot</div>
    <div class="chat-grid">
        <div class="chat-col left">
            <div class="panel-title">
                <span>FAQs</span>
                <button class="add-faq" title="Add FAQ"><i class="fa-solid fa-plus"></i></button>
            </div>
            <ul class="faq-list">
                <li class="faq-card">
                    <div class="faq-actions">
                        <i class="fa-solid fa-pen-to-square"></i>
                        <i class="fa-solid fa-trash"></i>
                    </div>
                    <div class="faq-title">Where is your exact location?</div>
                    <div class="faq-answer">Hi, We only offer home, hotel, motel, and resort service. No physical spa or store.</div>
                </li>
                <li class="faq-card">
                    <div class="faq-actions">
                        <i class="fa-solid fa-pen-to-square"></i>
                        <i class="fa-solid fa-trash"></i>
                    </div>
                    <div class="faq-title">Who is the available therapist?</div>
                    <div class="faq-answer">Hi, thanks for contacting us and trusting our services. We're happy to book your massage immediately. You may contact us here: 09995969430 or 091583155181.</div>
                </li>
                <li class="faq-card">
                    <div class="faq-actions">
                        <i class="fa-solid fa-pen-to-square"></i>
                        <i class="fa-solid fa-trash"></i>
                    </div>
                    <div class="faq-title">How much is your massage cost?</div>
                    <div class="faq-answer">Our massage rate is 1000 pesos for 2 hours including transportation fee. Promo: FREE Ventosa, Body Scrub, Ear Candling, Foot Reflexology for every 2 hours massage availed.</div>
                </li>
                <li class="faq-card">
                    <div class="faq-actions">
                        <i class="fa-solid fa-pen-to-square"></i>
                        <i class="fa-solid fa-trash"></i>
                    </div>
                    <div class="faq-title">Where is your exact location?</div>
                    <div class="faq-answer">We are located at 123 st. Lakandula Pampanga.</div>
                </li>
            </ul>
        </div>
        <div class="chat-col right">
            <div class="quick-chat-header">Quick Chat</div>
            <div class="chat-placeholder">
                <i class="fa-regular fa-comment fa-2xl"></i>
                <div>Select a question from the list to see the answer</div>
            </div>
            <div class="chat-content">
                <div class="chat-q"></div>
                <div class="chat-a"></div>
            </div>
        </div>
    </div>
</section>
<!-- Add FAQ Modal -->
<div class="modal" id="faqModal" aria-hidden="true" role="dialog" aria-modal="true">
    <div class="modal-dialog" role="document">
        <form id="faqForm">
            <div class="modal-header">
                <div class="modal-title">Add FAQ</div>
                <button type="button" class="close-x" data-close aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <label for="faqQuestion">Question</label>
                    <input id="faqQuestion" name="question" type="text" placeholder="Enter question..." required />
                </div>
                <div class="form-row">
                    <label for="faqAnswer">Answer</label>
                    <textarea id="faqAnswer" name="answer" rows="5" placeholder="Enter answer..." required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" data-close>Cancel</button>
                <button type="submit" class="btn primary">Save</button>
            </div>
        </form>
    </div>
</div>
<script>
    // Enhanced Chatbot FAQ Management with localStorage persistence
    (function() {
        const placeholder = document.querySelector('.chat-placeholder');
        const content = document.querySelector('.chat-content');
        const q = document.querySelector('.chat-q');
        const a = document.querySelector('.chat-a');
        const list = document.querySelector('.faq-list');
        const modal = document.getElementById('faqModal');
        const openBtn = document.querySelector('.add-faq');
        const closeBtns = modal?.querySelectorAll('[data-close]');
        const form = modal?.querySelector('#faqForm');
        const questionInput = modal?.querySelector('#faqQuestion');
        const answerInput = modal?.querySelector('#faqAnswer');

        // FAQ Data Management
        let faqs = loadFAQs();
        let editTarget = null;

        // Initialize FAQs on page load
        initializeFAQs();

        function loadFAQs() {
            const stored = localStorage.getItem('chatbot_faqs');
            return stored ? JSON.parse(stored) : getDefaultFAQs();
        }

        function saveFAQs() {
            localStorage.setItem('chatbot_faqs', JSON.stringify(faqs));
        }

        function getDefaultFAQs() {
            return [{
                    id: 1,
                    question: "Where is your exact location?",
                    answer: "Hi, We only offer home, hotel, motel, and resort service. No physical spa or store."
                },
                {
                    id: 2,
                    question: "Who is the available therapist?",
                    answer: "Hi, thanks for contacting us and trusting our services. We're happy to book your massage immediately. You may contact us here: 09995969430 or 091583155181."
                },
                {
                    id: 3,
                    question: "How much is your massage cost?",
                    answer: "Our massage rate is 1000 pesos for 2 hours including transportation fee. Promo: FREE Ventosa, Body Scrub, Ear Candling, Foot Reflexology for every 2 hours massage availed."
                },
                {
                    id: 4,
                    question: "Where is your exact location?",
                    answer: "We are located at 123 st. Lakandula Pampanga."
                }
            ];
        }

        function initializeFAQs() {
            if (faqs.length === 0) {
                faqs = getDefaultFAQs();
                saveFAQs();
            }
            renderFAQs();
        }

        function renderFAQs() {
            if (!list) return;
            list.innerHTML = faqs.map(faq => `
                            <li class="faq-card" data-id="${faq.id}">
                                <div class="faq-actions">
                                    <i class="fa-solid fa-pen-to-square" title="Edit FAQ"></i>
                                    <i class="fa-solid fa-trash" title="Delete FAQ"></i>
                                </div>
                                <div class="faq-title">${escapeHtml(faq.question)}</div>
                                <div class="faq-answer">${escapeHtml(faq.answer)}</div>
                            </li>
                        `).join('');
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Enhanced FAQ interaction handlers
        if (list) {
            list.addEventListener('click', (e) => {
                const target = e.target;
                if (!(target instanceof Element)) return;

                // Handle delete action with confirmation
                if (target.closest('.fa-trash')) {
                    e.preventDefault();
                    const cardToDelete = target.closest('.faq-card');
                    if (!cardToDelete) return;

                    const faqId = parseInt(cardToDelete.dataset.id);
                    const faq = faqs.find(f => f.id === faqId);

                    if (faq && confirm(`Are you sure you want to delete this FAQ?\n\nQuestion: ${faq.question}`)) {
                        // Remove from data array
                        faqs = faqs.filter(f => f.id !== faqId);
                        saveFAQs();
                        renderFAQs();

                        // Clear Quick Chat if showing deleted FAQ
                        if (content && placeholder && q && a &&
                            content.style.display === 'block' &&
                            q.textContent?.trim() === faq.question) {
                            clearQuickChat();
                        }
                    }
                    return;
                }

                // Handle edit action
                if (target.closest('.fa-pen-to-square')) {
                    e.preventDefault();
                    const cardToEdit = target.closest('.faq-card');
                    if (cardToEdit) {
                        const faqId = parseInt(cardToEdit.dataset.id);
                        const faq = faqs.find(f => f.id === faqId);
                        if (faq) {
                            openModal('edit', faq);
                        }
                    }
                    return;
                }

                // Handle FAQ selection for Quick Chat
                if (target.closest('.faq-actions')) return;
                const card = target.closest('.faq-card');
                if (!card) return;

                const faqId = parseInt(card.dataset.id);
                const faq = faqs.find(f => f.id === faqId);
                if (faq) {
                    showInQuickChat(faq.question, faq.answer);
                }
            });
        }

        function showInQuickChat(question, answer) {
            if (!placeholder || !content || !q || !a) return;
            q.textContent = question;
            a.textContent = answer;
            placeholder.style.display = 'none';
            content.style.display = 'block';
        }

        function clearQuickChat() {
            if (!placeholder || !content || !q || !a) return;
            q.textContent = '';
            a.textContent = '';
            content.style.display = 'none';
            placeholder.style.display = 'flex';
        }

        // Modal management functions
        function openModal(mode = 'add', faq = null) {
            if (!modal || !form) return;

            if (mode === 'edit' && faq) {
                editTarget = faq.id;
                modal.querySelector('.modal-title').textContent = 'Edit FAQ';
                questionInput.value = faq.question;
                answerInput.value = faq.answer;
            } else {
                editTarget = null;
                modal.querySelector('.modal-title').textContent = 'Add FAQ';
                form.reset();
            }

            modal.style.display = 'block';
            modal.setAttribute('aria-hidden', 'false');
            setTimeout(() => questionInput?.focus(), 100);
        }

        function closeModal() {
            if (!modal) return;
            modal.style.display = 'none';
            modal.setAttribute('aria-hidden', 'true');
            form?.reset();
            editTarget = null;
        }

        // Event listeners
        openBtn?.addEventListener('click', () => openModal('add'));
        closeBtns?.forEach(btn => btn.addEventListener('click', closeModal));

        // Close modal when clicking outside
        modal?.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        // Close modal with Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal?.style.display === 'block') {
                closeModal();
            }
        });

        // Handle form submission
        form?.addEventListener('submit', (e) => {
            e.preventDefault();

            const question = questionInput?.value?.trim();
            const answer = answerInput?.value?.trim();

            if (!question || !answer) {
                alert('Please fill in both question and answer fields.');
                return;
            }

            if (editTarget) {
                // Update existing FAQ
                const faqIndex = faqs.findIndex(f => f.id === editTarget);
                if (faqIndex !== -1) {
                    faqs[faqIndex].question = question;
                    faqs[faqIndex].answer = answer;
                }
            } else {
                // Add new FAQ
                const newId = Math.max(...faqs.map(f => f.id), 0) + 1;
                faqs.unshift({
                    id: newId,
                    question: question,
                    answer: answer
                });
            }

            saveFAQs();
            renderFAQs();
            closeModal();

            // Show the new/updated FAQ in Quick Chat
            showInQuickChat(question, answer);
        });
    })();
</script>
@endsection