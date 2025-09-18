@extends('admin.layouts.app')

@php
$activeRoute = 'admin.chatbot';
@endphp

@section('content')
<style>
    /* FAQ Deletion Popup Notice Styles */
    .faq-popup-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10000;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .faq-popup-overlay.show {
        opacity: 1;
        visibility: visible;
    }

    .faq-popup-content {
        background: white;
        border-radius: 12px;
        padding: 24px;
        max-width: 480px;
        width: 90%;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        transform: scale(0.95);
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .faq-popup-overlay.show .faq-popup-content {
        transform: scale(1);
    }

    .faq-popup-header {
        display: flex;
        align-items: center;
        margin-bottom: 16px;
        padding-bottom: 16px;
        border-bottom: 1px solid #e5e7eb;
    }

    .faq-popup-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #fee2e2;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 16px;
        flex-shrink: 0;
    }

    .faq-popup-title {
        font-size: 18px;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
    }

    .faq-popup-message {
        color: #6b7280;
        line-height: 1.5;
        margin-bottom: 20px;
    }

    .faq-question-preview {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 12px;
        margin: 12px 0;
        font-style: italic;
        color: #374151;
    }

    .faq-popup-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    .faq-popup-btn {
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 500;
        font-size: 14px;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .faq-popup-btn-cancel {
        background: #f3f4f6;
        color: #374151;
    }

    .faq-popup-btn-cancel:hover {
        background: #e5e7eb;
    }

    .faq-popup-btn-delete {
        background: #dc2626;
        color: white;
    }

    .faq-popup-btn-delete:hover {
        background: #b91c1c;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.4);
    }

    /* CSS Variables */
    :root {
        --surface: #ffffff;
        --border: #e5e7eb;
        --muted: #6b7280;
    }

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
        z-index: 9999;
        background: rgba(0, 0, 0, .28);
        padding: 20px;
        overflow-y: auto;
        pointer-events: auto;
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
        pointer-events: auto;
        z-index: 10000;
        position: relative;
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
        pointer-events: auto;
        z-index: 1;
        position: relative;
        background: #fff;
        cursor: text;
    }
    
    .form-row input:focus,
    .form-row textarea:focus {
        outline: none;
        border-color: #19c37d;
        box-shadow: 0 0 0 2px rgba(25, 195, 125, 0.2);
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
                <!-- FAQs will be dynamically loaded from database -->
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
        <form id="faqForm" onsubmit="return false;">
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

<!-- FAQ Deletion Popup Notice -->
<div id="faqDeletePopup" class="faq-popup-overlay">
    <div class="faq-popup-content">
        <div class="faq-popup-header">
            <div class="faq-popup-icon">
                <i class="fas fa-exclamation-triangle" style="color: #dc2626; font-size: 20px;"></i>
            </div>
            <div>
                <h3 class="faq-popup-title">Delete FAQ</h3>
            </div>
        </div>
        
        <div class="faq-popup-message">
            Are you sure you want to delete this FAQ? This action cannot be undone and will permanently remove the FAQ from the system.
        </div>
        
        <div class="faq-question-preview" id="faqQuestionPreview">
            <!-- FAQ question will be inserted here -->
        </div>
        
        <div class="faq-popup-actions">
            <button type="button" class="faq-popup-btn faq-popup-btn-cancel" onclick="hideFAQDeletePopup()">
                Cancel
            </button>
            <button type="button" class="faq-popup-btn faq-popup-btn-delete" id="confirmDeleteBtn">
                Delete FAQ
            </button>
        </div>
    </div>
</div>

<script>
    // Enhanced Chatbot FAQ Management with Database persistence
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
        let faqs = [];
        let editTarget = null;
        let deleteTarget = null;

        // FAQ Deletion Popup Functions
        function showFAQDeletePopup(faqId, faqQuestion) {
            deleteTarget = faqId;
            const popup = document.getElementById('faqDeletePopup');
            const questionPreview = document.getElementById('faqQuestionPreview');
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            
            // Set the question preview
            questionPreview.textContent = `"${faqQuestion}"`;
            
            // Set up confirm button click handler
            confirmBtn.onclick = () => confirmFAQDeletion();
            
            // Show popup with animation
            popup.classList.add('show');
        }

        function hideFAQDeletePopup() {
            const popup = document.getElementById('faqDeletePopup');
            popup.classList.remove('show');
            deleteTarget = null;
        }

        async function confirmFAQDeletion() {
            if (!deleteTarget) return;
            
            try {
                await deleteFAQ(deleteTarget);
                
                // Remove from local array
                faqs = faqs.filter(f => f.id !== deleteTarget);
                renderFAQs();

                // Clear Quick Chat if showing deleted FAQ
                const faq = faqs.find(f => f.id === deleteTarget);
                if (faq && content && placeholder && q && a &&
                    content.style.display === 'block' &&
                    q.textContent?.trim() === faq.question) {
                    clearQuickChat();
                }
                
                // Show success message
                showNotification('FAQ deleted successfully!', 'success');
                
                // Hide popup
                hideFAQDeletePopup();
                
            } catch (error) {
                showNotification('Failed to delete FAQ. Please try again.', 'error');
            }
        }

        // Initialize FAQs on page load
        initializeFAQs();

        async function loadFAQs() {
            try {
                const response = await fetch('/admin/faqs', {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    }
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                console.log('FAQs loaded successfully:', data);
                return data;
            } catch (error) {
                console.error('Error loading FAQs:', error);
                showNotification('Failed to load FAQs. Please refresh the page.', 'error');
                return [];
            }
        }

        async function saveFAQ(faqData, isEdit = false, faqId = null) {
            try {
                const url = isEdit ? `/admin/faqs/${faqId}` : '/admin/faqs';
                const method = isEdit ? 'PUT' : 'POST';
                
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify(faqData)
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const result = await response.json();
                return result;
            } catch (error) {
                console.error('Error saving FAQ:', error);
                throw error;
            }
        }

        async function deleteFAQ(faqId) {
            try {
                const response = await fetch(`/admin/faqs/${faqId}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const result = await response.json();
                return result;
            } catch (error) {
                console.error('Error deleting FAQ:', error);
                throw error;
            }
        }

        async function initializeFAQs() {
            console.log('Initializing FAQs...');
            try {
                // Show loading state
                if (list) {
                    list.innerHTML = '<li style="color: #666; text-align: center; padding: 20px;"><i class="fa-solid fa-spinner fa-spin"></i> Loading FAQs...</li>';
                }
                
                faqs = await loadFAQs();
                console.log('FAQs initialized:', faqs);
                renderFAQs();
            } catch (error) {
                console.error('Failed to initialize FAQs:', error);
                // Show error message to user
                if (list) {
                    list.innerHTML = '<li style="color: red; text-align: center; padding: 20px;"><i class="fa-solid fa-exclamation-triangle"></i> Failed to load FAQs. <button onclick="initializeFAQs()" style="color: blue; text-decoration: underline; border: none; background: none; cursor: pointer;">Click to retry</button></li>';
                }
                showNotification('Failed to initialize chatbot. Please check your connection.', 'error');
            }
        }

        function renderFAQs() {
            if (!list) return;
            
            if (faqs.length === 0) {
                list.innerHTML = '<li style="color: #666; text-align: center; padding: 20px;">No FAQs available. Click the + button to add one.</li>';
                return;
            }
            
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
            list.addEventListener('click', async (e) => {
                const target = e.target;
                if (!(target instanceof Element)) return;

                // Handle delete action with popup confirmation
                if (target.closest('.fa-trash')) {
                    e.preventDefault();
                    const cardToDelete = target.closest('.faq-card');
                    if (!cardToDelete) return;

                    const faqId = parseInt(cardToDelete.dataset.id);
                    const faq = faqs.find(f => f.id === faqId);

                    if (faq) {
                        showFAQDeletePopup(faqId, faq.question);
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

        function showNotification(message, type = 'info') {
            // Create notification element
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 12px 20px;
                border-radius: 8px;
                color: white;
                font-weight: 500;
                z-index: 10000;
                max-width: 300px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                transition: all 0.3s ease;
            `;
            
            // Set background color based on type
            switch(type) {
                case 'success':
                    notification.style.backgroundColor = '#10b981';
                    break;
                case 'error':
                    notification.style.backgroundColor = '#ef4444';
                    break;
                default:
                    notification.style.backgroundColor = '#3b82f6';
            }
            
            notification.textContent = message;
            document.body.appendChild(notification);
            
            // Auto remove after 3 seconds
            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }

        // Event listeners
        openBtn?.addEventListener('click', () => openModal('add'));
        closeBtns?.forEach(btn => btn.addEventListener('click', closeModal));

        // Close modal when clicking outside
        modal?.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        // Prevent modal content clicks from bubbling up
        modal?.querySelector('.modal-dialog')?.addEventListener('click', (e) => {
            e.stopPropagation();
        });

        // Ensure input fields are properly interactive
        questionInput?.addEventListener('click', (e) => {
            e.stopPropagation();
            questionInput.focus();
        });

        answerInput?.addEventListener('click', (e) => {
            e.stopPropagation();
            answerInput.focus();
        });

        // Add focus handlers to ensure inputs work properly
        questionInput?.addEventListener('focus', () => {
            console.log('Question input focused');
        });

        answerInput?.addEventListener('focus', () => {
            console.log('Answer input focused');
        });

        // Close modal with Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal?.style.display === 'block') {
                closeModal();
            }
            // Close FAQ delete popup with Escape key
            if (e.key === 'Escape') {
                hideFAQDeletePopup();
            }
        });

        // Close FAQ delete popup when clicking outside
        document.getElementById('faqDeletePopup')?.addEventListener('click', (e) => {
            if (e.target.id === 'faqDeletePopup') {
                hideFAQDeletePopup();
            }
        });

        // Test function to manually test form submission
        window.testFormSubmit = function() {
            console.log('Testing form submission...');
            const testEvent = new Event('submit', { bubbles: true, cancelable: true });
            form?.dispatchEvent(testEvent);
        };

        // Test function to check input field functionality
        window.testInputs = function() {
            console.log('Testing input fields...');
            console.log('Question input:', questionInput);
            console.log('Answer input:', answerInput);
            console.log('Modal display:', modal?.style.display);
            
            if (questionInput) {
                questionInput.focus();
                questionInput.value = 'Test Question';
            }
            if (answerInput) {
                answerInput.focus();
                answerInput.value = 'Test Answer';
            }
        };

        // Make functions globally accessible
        window.showFAQDeletePopup = showFAQDeletePopup;
        window.hideFAQDeletePopup = hideFAQDeletePopup;
        window.initializeFAQs = initializeFAQs;

        // Handle form submission
        form?.addEventListener('submit', async (e) => {
            e.preventDefault();
            e.stopPropagation();
            console.log('Form submitted - preventDefault called');

            const question = questionInput?.value?.trim();
            const answer = answerInput?.value?.trim();

            console.log('Form data:', { question, answer, editTarget });
            
            if (!question || !answer) {
                console.error('Validation failed - missing question or answer');
                showNotification('Please fill in both question and answer fields.', 'error');
                return false;
            }

            const faqData = {
                question: question,
                answer: answer,
                is_active: true,
                sort_order: 0
            };

            try {
                console.log('Saving FAQ:', faqData);
                
                if (editTarget) {
                    // Update existing FAQ
                    const result = await saveFAQ(faqData, true, editTarget);
                    console.log('Update result:', result);
                    
                    // Update local array
                    const faqIndex = faqs.findIndex(f => f.id === editTarget);
                    if (faqIndex !== -1) {
                        faqs[faqIndex] = { ...faqs[faqIndex], ...faqData, id: editTarget };
                    }
                    
                    showNotification('FAQ updated successfully!', 'success');
                } else {
                    // Add new FAQ
                    const result = await saveFAQ(faqData, false);
                    console.log('Create result:', result);
                    
                    // Add to local array
                    if (result && result.data) {
                        faqs.unshift(result.data);
                    }
                    
                    showNotification('FAQ created successfully!', 'success');
                }

                renderFAQs();
                closeModal();

                // Show the new/updated FAQ in Quick Chat
                showInQuickChat(question, answer);
                
            } catch (error) {
                console.error('Error saving FAQ:', error);
                showNotification('Failed to save FAQ. Please try again.', 'error');
            }
        });
    })();
</script>
@endsection