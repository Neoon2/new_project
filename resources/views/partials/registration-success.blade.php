<!-- Registration Success Notification -->
<div class="registration-success-notification" id="registrationSuccessNotification" style="display: none;">
    <div class="success-notification-content">
        <div class="success-icon">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M16.6667 5L7.5 14.1667L3.33333 10" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div class="success-text">
            <h3>Success!</h3>
            <p>Registration successful!</p>
        </div>
        <button class="close-notification" onclick="closeSuccessNotification()" aria-label="Close notification">
            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1 1L13 13M1 13L13 1" stroke="#9CA3AF" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
        </button>
    </div>
</div>

<style>
/* Registration Success Notification Styles */
.registration-success-notification {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 10000;
    animation: slideInCenter 0.4s ease-out;
}

.success-notification-content {
    background: white;
    border: 1px solid #D1FAE5;
    border-radius: 8px;
    padding: 16px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    display: flex;
    align-items: flex-start;
    gap: 12px;
    min-width: 320px;
    max-width: 400px;
}

.success-icon {
    background: #D1FAE5;
    border-radius: 50%;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.success-text {
    flex: 1;
}

.success-text h3 {
    color: #111827;
    font-size: 16px;
    font-weight: 600;
    margin: 0 0 4px 0;
    line-height: 1.2;
}

.success-text p {
    color: #6B7280;
    font-size: 14px;
    margin: 0;
    line-height: 1.4;
}

.close-notification {
    background: none;
    border: none;
    cursor: pointer;
    padding: 4px;
    border-radius: 4px;
    transition: background-color 0.2s ease;
    flex-shrink: 0;
}

.close-notification:hover {
    background: #F3F4F6;
}

/* Animations */
@keyframes slideInCenter {
    from {
        opacity: 0;
        transform: translate(-50%, -50%) scale(0.9);
    }
    to {
        opacity: 1;
        transform: translate(-50%, -50%) scale(1);
    }
}

@keyframes slideOutCenter {
    from {
        opacity: 1;
        transform: translate(-50%, -50%) scale(1);
    }
    to {
        opacity: 0;
        transform: translate(-50%, -50%) scale(0.9);
    }
}

/* Responsive Design */
@media (max-width: 768px) {
    .registration-success-notification {
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: calc(100% - 20px);
        max-width: 400px;
    }
    
    .success-notification-content {
        min-width: auto;
        max-width: none;
        width: 100%;
        padding: 14px;
    }
    
    .success-text h3 {
        font-size: 15px;
    }
    
    .success-text p {
        font-size: 13px;
    }
}

@media (max-width: 480px) {
    .registration-success-notification {
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: calc(100% - 20px);
        max-width: 350px;
    }
    
    .success-notification-content {
        padding: 12px;
        gap: 10px;
    }
    
    .success-icon {
        width: 28px;
        height: 28px;
    }
    
    .success-icon svg {
        width: 16px;
        height: 16px;
    }
}

/* High contrast mode support */
@media (prefers-contrast: high) {
    .success-notification-content {
        border-width: 2px;
        border-color: #10B981;
    }
    
    .success-icon {
        background: #10B981;
    }
    
    .success-icon svg path {
        stroke: white;
    }
}

/* Reduced motion support */
@media (prefers-reduced-motion: reduce) {
    .registration-success-notification {
        animation: none;
    }
    
    @keyframes slideInRight {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    @keyframes slideOutRight {
        from { opacity: 1; }
        to { opacity: 0; }
    }
}
</style>

<script>
function showRegistrationSuccess() {
    const notification = document.getElementById('registrationSuccessNotification');
    if (notification) {
        notification.style.display = 'block';
        
        // Auto-hide after 5 seconds
        setTimeout(() => {
            closeSuccessNotification();
        }, 5000);
    }
}

function closeSuccessNotification() {
    const notification = document.getElementById('registrationSuccessNotification');
    if (notification) {
        // Add slide out animation
        notification.style.animation = 'slideOutCenter 0.3s ease-out forwards';
        
        // Hide after animation completes
        setTimeout(() => {
            notification.style.display = 'none';
            notification.style.animation = 'slideInCenter 0.4s ease-out';
        }, 300);
    }
}

// Close notification on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeSuccessNotification();
    }
});

// Show notification if registration was successful
@if(session('registration_success'))
    document.addEventListener('DOMContentLoaded', function() {
        showRegistrationSuccess();
    });
@endif
</script>