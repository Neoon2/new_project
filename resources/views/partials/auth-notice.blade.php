<!-- Authentication Notice Modal -->
<div id="authNoticeModal" class="auth-notice-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.6); z-index: 9999; align-items: center; justify-content: center;">
    <div class="auth-notice-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; backdrop-filter: blur(4px);"></div>
    <div class="auth-notice-content" style="position: relative; background: white; border-radius: 20px; padding: 2.5rem; max-width: 450px; width: 90%; text-align: center; box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3); animation: modalSlideIn 0.3s ease-out;">
        <!-- Close Button -->
        <button id="closeAuthNotice" class="close-auth-notice" style="position: absolute; top: 1rem; right: 1rem; background: #e5e7eb; color: #6b7280; border: none; padding: 8px; border-radius: 50%; width: 32px; height: 32px; font-size: 18px; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center;">&times;</button>
        
        <!-- Icon -->
        <div class="auth-notice-icon" style="background: #f97316; color: white; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto; font-size: 1.5rem; font-weight: bold;">
            <i class="fas fa-exclamation"></i>
        </div>
        
        <!-- Header -->
        <h3 style="color: #1f2937; font-size: 1.5rem; font-weight: 600; margin: 0 0 1rem 0;">Account Required</h3>
        
        <!-- Message -->
        <div class="auth-notice-message" style="margin-bottom: 2rem;">
            <p style="color: #6b7280; font-size: 1rem; margin-bottom: 0.5rem; line-height: 1.5; font-weight: 500;">Don't have an account?</p>
            <p style="color: #6b7280; font-size: 0.95rem; line-height: 1.4;">Please register your account or log in to your account and create your booking now.</p>
        </div>
        
        <!-- Action Buttons -->
        <div class="auth-notice-actions" style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
            <button id="authNoticeLoginBtn" class="auth-notice-btn login-btn" style="background: #10b981; color: white; border: none; padding: 12px 24px; border-radius: 8px; font-size: 1rem; font-weight: 600; cursor: pointer; min-width: 120px; transition: all 0.3s;">
                Log In
            </button>
            <button id="authNoticeRegisterBtn" class="auth-notice-btn register-btn" style="background: #f97316; color: white; border: none; padding: 12px 24px; border-radius: 8px; font-size: 1rem; font-weight: 600; cursor: pointer; min-width: 120px; transition: all 0.3s;">
                Register
            </button>
        </div>
        
        <!-- Additional Info -->
        <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e5e7eb;">
            <p style="color: #9ca3af; font-size: 0.85rem; margin: 0;">
                <i class="fas fa-shield-alt" style="margin-right: 6px;"></i>
                Your information is secure and protected
            </p>
        </div>
    </div>
</div>

<style>
/* Modal Animation */
@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: translateY(-30px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* Button Hover Effects */
.auth-notice-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
}

.login-btn:hover {
    background: linear-gradient(135deg, #059669, #047857) !important;
}

.register-btn:hover {
    background: linear-gradient(135deg, #ea580c, #dc2626) !important;
}

.close-auth-notice:hover {
    background: #e5e7eb !important;
    color: #374151 !important;
}

/* Responsive Design */
@media (max-width: 768px) {
    .auth-notice-content {
        padding: 2rem 1.5rem !important;
        margin: 1rem !important;
    }
    
    .auth-notice-actions {
        flex-direction: column !important;
    }
    
    .auth-notice-btn {
        width: 100% !important;
        min-width: auto !important;
    }
}
</style>

<script>
// Authentication Notice Modal Functionality
(function() {
    'use strict';
    
    // Wait for DOM to be ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAuthNotice);
    } else {
        initAuthNotice();
    }
    
    function initAuthNotice() {
        console.log('Auth Notice Modal initialized');
        
        // Check if user is authenticated
        const isAuthenticated = @auth true @else false @endauth;
        
        // Get modal elements
        const authModal = document.getElementById('authNoticeModal');
        const closeBtn = document.getElementById('closeAuthNotice');
        const overlay = document.querySelector('.auth-notice-overlay');
        const loginBtn = document.getElementById('authNoticeLoginBtn');
        const registerBtn = document.getElementById('authNoticeRegisterBtn');
        
        // Global functions for showing/hiding modal
        window.showAuthNotice = function() {
            if (authModal) {
                authModal.style.display = 'flex';
                document.body.style.overflow = 'hidden'; // Prevent background scroll
                console.log('Auth notice modal displayed');
            }
        };
        
        window.hideAuthNotice = function() {
            if (authModal) {
                authModal.style.display = 'none';
                document.body.style.overflow = 'auto'; // Restore scroll
                console.log('Auth notice modal hidden');
            }
        };
        
        // Global function to check authentication and proceed with booking
        window.checkAuthAndProceed = function(callback) {
            console.log('checkAuthAndProceed called, authenticated:', isAuthenticated);
            if (!isAuthenticated) {
                showAuthNotice();
                return false;
            }
            if (callback && typeof callback === 'function') {
                callback();
            }
            return true;
        };

        // Global function for hero appointment modal Book buttons
        window.checkAuthForBooking = function(event, formId) {
            console.log('checkAuthForBooking called for form:', formId, 'authenticated:', isAuthenticated);
            
            // ALWAYS prevent default form behavior first
            event.preventDefault();
            event.stopPropagation();
            
            if (!isAuthenticated) {
                console.log('User not authenticated, showing auth notice modal');
                showAuthNotice();
                return false;
            }
            
            console.log('User authenticated, proceeding with form validation and submission');
            
            // If authenticated, validate form first before submitting
            const form = document.getElementById(formId);
            if (form) {
                // Check if form is valid using HTML5 validation
                if (form.checkValidity()) {
                    console.log('Form is valid, submitting:', formId);
                    form.submit();
                } else {
                    console.log('Form validation failed, showing validation errors');
                    // Let browser show validation errors
                    form.reportValidity();
                }
            } else {
                console.error('Form not found:', formId);
            }
            return true;
        };
        
        // Close modal event listeners
        if (closeBtn) {
            closeBtn.addEventListener('click', hideAuthNotice);
        }
        
        if (overlay) {
            overlay.addEventListener('click', hideAuthNotice);
        }
        
        // Login button handler
        if (loginBtn) {
            loginBtn.addEventListener('click', function() {
                hideAuthNotice();
                // Try to trigger existing login modal
                const existingLoginBtn = document.getElementById('loginBtn');
                if (existingLoginBtn) {
                    existingLoginBtn.click();
                } else {
                    // Fallback - redirect to login page if no modal exists
                    window.location.href = '/login';
                }
            });
        }
        
        // Register button handler
        if (registerBtn) {
            registerBtn.addEventListener('click', function() {
                hideAuthNotice();
                // Try to trigger existing register modal
                const registerModal = document.getElementById('registerModal');
                if (registerModal) {
                    registerModal.classList.add('active');
                } else {
                    // Fallback - redirect to register page if no modal exists
                    window.location.href = '/register';
                }
            });
        }
        
        // ESC key to close modal
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && authModal && authModal.style.display === 'flex') {
                hideAuthNotice();
            }
        });
        
        // Auto-attach to booking buttons
        function attachToBookingButtons() {
            const bookingSelectors = [
                '.book-btn',
                '.book-now-btn', 
                '.book-service-btn',
                '.appointment-btn',
                'button[data-form]',
                'a[href*="book"]',
                'button:contains("Book")',
                'a:contains("Book")'
            ];
            
            let attachedCount = 0;
            
            // Handle buttons with specific selectors
            bookingSelectors.slice(0, -2).forEach(selector => {
                const buttons = document.querySelectorAll(selector);
                buttons.forEach(btn => {
                    if (!btn.hasAttribute('data-auth-attached')) {
                        btn.setAttribute('data-auth-attached', 'true');
                        btn.addEventListener('click', function(e) {
                            if (!isAuthenticated) {
                                e.preventDefault();
                                e.stopPropagation();
                                showAuthNotice();
                                return false;
                            }
                        });
                        attachedCount++;
                    }
                });
            });
            
            // Handle buttons/links containing "Book" text
            const allButtons = document.querySelectorAll('button, a');
            allButtons.forEach(btn => {
                if (btn.textContent.toLowerCase().includes('book') && !btn.hasAttribute('data-auth-attached')) {
                    btn.setAttribute('data-auth-attached', 'true');
                    btn.addEventListener('click', function(e) {
                        if (!isAuthenticated) {
                            e.preventDefault();
                            e.stopPropagation();
                            showAuthNotice();
                            return false;
                        }
                    });
                    attachedCount++;
                }
            });
            
            console.log(`Auth notice attached to ${attachedCount} booking buttons`);
            
            // Specific debugging for hero appointment modal buttons
            const heroButtons = document.querySelectorAll('button[onclick*="checkAuthForBooking"]');
            console.log(`Found ${heroButtons.length} hero appointment modal buttons with checkAuthForBooking onclick handlers`);
            heroButtons.forEach((btn, index) => {
                console.log(`Hero button ${index + 1}:`, {
                    text: btn.textContent.trim(),
                    onclick: btn.getAttribute('onclick'),
                    dataForm: btn.getAttribute('data-form'),
                    classes: btn.className
                });
            });
        }
        
        // Attach immediately and after a delay for dynamic content
        attachToBookingButtons();
        setTimeout(attachToBookingButtons, 1000);
        
        console.log('User authenticated:', isAuthenticated);
        
        // Test function to manually trigger auth notice modal
        window.testAuthNoticeModal = function() {
            console.log('=== TESTING AUTH NOTICE MODAL ===');
            console.log('Current authentication status:', isAuthenticated);
            console.log('Modal element exists:', !!authModal);
            
            if (authModal) {
                console.log('Manually triggering auth notice modal...');
                showAuthNotice();
            } else {
                console.error('Auth notice modal element not found!');
            }
        };
        
        // Test function specifically for hero booking buttons
        window.testHeroBookingButtons = function() {
            console.log('=== TESTING HERO BOOKING BUTTONS ===');
            const heroButtons = document.querySelectorAll('button[onclick*="checkAuthForBooking"]');
            console.log(`Found ${heroButtons.length} hero booking buttons`);
            
            heroButtons.forEach((btn, index) => {
                console.log(`Testing hero button ${index + 1}:`);
                console.log('- Text:', btn.textContent.trim());
                console.log('- Form ID:', btn.getAttribute('data-form'));
                console.log('- Onclick:', btn.getAttribute('onclick'));
                
                // Simulate click for testing
                console.log('- Simulating click...');
                btn.click();
            });
        };
    }
})();
</script>
