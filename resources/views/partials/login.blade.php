<!-- Login Modal -->
<div class="modal login-modal" id="loginModal">
    <div class="modal-content" role="dialog" aria-labelledby="loginTitle" aria-modal="true">
        <button class="close-btn close-modal" id="closeLoginModal" aria-label="Close">&times;</button>
        <h2 id="loginTitle">LOGIN</h2>

        {{-- Flash messages --}}
        @if (session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error" role="alert">{{ session('error') }}</div>
        @endif

        {{-- Login Form --}}
        <form action="{{ route('login') }}" method="POST" class="login-form" id="credentialsForm">
            @csrf
            <div class="form-group">
                <label class="sr-only" for="login_email">Email Address</label>
                <input id="login_email" name="email" type="email" placeholder="Email Address" value="{{ old('email') }}" required autocomplete="username">
            </div>
            <div class="form-group password-group">
                <label class="sr-only" for="login_password">Password</label>
                <input id="login_password" name="password" type="password" placeholder="Password" required autocomplete="current-password">
                <button type="button" class="toggle-password" aria-label="Toggle password visibility">
                    <i class="far fa-eye"></i>
                </button>
            </div>
            <div class="form-options">
                <label class="remember-me">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span class="checkmark"></span>
                    Remember me
                </label>
                <a href="#" class="forgot-password" id="forgotPassword">Forgot Password?</a>
            </div>
            <button type="submit" class="submit-btn">Log In</button>
            <p class="register-link">
                Don't have an account? <a href="#" id="showRegister">REGISTER</a>
            </p>
        </form>

        {{-- Forgot Password Form --}}
        <form action="{{ route('password.email') }}" method="POST" class="forgot-password-form" id="forgotPasswordForm" style="display: none;">
            @csrf
            <div class="form-group">
                <label class="sr-only" for="forgot_email">Email Address</label>
                <input id="forgot_email" name="email" type="email" placeholder="Enter your email address" required autocomplete="username">
            </div>
            <button type="submit" class="submit-btn">
                <i class="fas fa-paper-plane"></i>
                Send Reset Link
            </button>
            <p class="back-to-login-link">
                <a href="#" id="backToLogin">
                    <i class="fas fa-arrow-left"></i>
                    Back to Login
                </a>
            </p>
        </form>
    </div>
</div>

<!-- Register Modal -->
<div class="modal register-modal" id="registerModal">
    <div class="modal-content" role="dialog" aria-labelledby="registerTitle" aria-modal="true">
        <button class="close-btn close-modal" id="closeRegisterModal" aria-label="Close">&times;</button>
        <h2 id="registerTitle">{{ session('otp_pending') ? 'VERIFY CODE' : 'REGISTER' }}</h2>

        {{-- Flash messages --}}
        @if (session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error" role="alert">{{ session('error') }}</div>
        @endif

        {{-- Step 1: Registration Form --}}
        <form method="POST" action="{{ route('register') }}" class="register-form" id="registrationForm" style="display: {{ session('otp_pending') ? 'none' : 'block' }};">
            @csrf
            <div class="form-group">
                <input id="first_name" type="text" placeholder="First Name" name="first_name" required>
            </div>
            <div class="form-group">
                <input id="last_name" type="text" placeholder="Last Name" name="last_name" required>
            </div>
            <div class="form-group">
                <input id="email" type="email" placeholder="Email Address" name="email" required>
            </div>
            <div class="form-group password-group">
                <input id="password" type="password" placeholder="Create Password" name="password" required>
                <button type="button" class="toggle-password">
                    <i class="far fa-eye"></i>
                </button>
            </div>
            <div class="form-group password-group">
                <input id="password_confirmation" type="password" placeholder="Confirm Password" name="password_confirmation" required>
                <button type="button" class="toggle-password">
                    <i class="far fa-eye"></i>
                </button>
            </div>
            <button type="submit" class="submit-btn">Register</button>
            <p class="login-link">
                Already have an account? <a href="#" id="showLogin">Log In</a>
            </p>
        </form>

        {{-- Step 2: OTP Verification Form --}}
        <form action="{{ route('register.otp.verify') }}" method="POST" class="otp-form" id="otpRegistrationForm" style="display: {{ session('otp_pending') ? 'block' : 'none' }};">
            @csrf
            <div class="form-group">
                <label for="otp" class="sr-only">Enter 6-digit verification code</label>
                <input id="otp" name="otp" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" placeholder="Enter 6-digit verification code" required>
            </div>
            <div class="form-options" style="justify-content: center;">
                <button type="submit" class="submit-btn">Verify & Complete Registration</button>
            </div>
        </form>

        <form action="{{ route('register.otp.resend') }}" method="POST" id="resendRegistrationOtpForm" style="display: {{ session('otp_pending') ? 'block' : 'none' }}; text-align:center; margin-top:12px;">
            @csrf
            <button type="submit" class="link-btn" style="background:none; border:none; color:#1f7aec; cursor:pointer;">Resend verification code</button>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // DOM Elements
        const loginBtn = document.getElementById('loginBtn');
        const loginModal = document.getElementById('loginModal');
        const loginForm = document.querySelector('.login-form');
        const otpForm = document.getElementById('otpForm');
        const loginTitle = document.getElementById('loginTitle');

        const registerModal = document.getElementById('registerModal');
        const showRegister = document.getElementById('showRegister');
        const showLogin = document.getElementById('showLogin');
        const closeLoginModal = document.getElementById('closeLoginModal');
        const closeRegisterModal = document.getElementById('closeRegisterModal');

        // Open login modal
        if (loginBtn) {
            loginBtn.addEventListener('click', () => {
                loginModal.classList.add('active');
            });
        }

        // Auto-open registration modal if OTP step is pending
        @if (session('otp_pending') && session('otp_registration_user'))
            registerModal.classList.add('active');
            // Focus OTP input
            setTimeout(() => { document.getElementById('otp')?.focus(); }, 50);
        @endif

        // Modal switches
        if (showRegister) {
            showRegister.addEventListener('click', (e) => {
                e.preventDefault();
                loginModal.classList.remove('active');
                registerModal.classList.add('active');
            });
        }

        if (showLogin) {
            showLogin.addEventListener('click', (e) => {
                e.preventDefault();
                registerModal.classList.remove('active');
                loginModal.classList.add('active');
            });
        }

        // Close modals
        if (closeLoginModal) {
            closeLoginModal.addEventListener('click', () => {
                loginModal.classList.remove('active');
            });
        }

        if (closeRegisterModal) {
            closeRegisterModal.addEventListener('click', () => {
                registerModal.classList.remove('active');
            });
        }

        // Toggle password visibility
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', () => {
                const input = button.previousElementSibling;
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
                button.querySelector('i').classList.toggle('fa-eye');
                button.querySelector('i').classList.toggle('fa-eye-slash');
            });
        });

        // Close modals when clicking outside
        window.addEventListener('click', (e) => {
            if (e.target === loginModal) {
                loginModal.classList.remove('active');
            }
            if (e.target === registerModal) {
                registerModal.classList.remove('active');
            }
        });

        // Handle Remember Me
        const rememberMe = loginForm ? loginForm.querySelector('input[name="remember"]') : null;

        // Check if there's a saved email
        if (rememberMe && loginForm) {
            const savedEmail = localStorage.getItem('rememberedEmail');
            if (savedEmail) {
                const emailInput = loginForm.querySelector('input[type="email"]');
                if (emailInput) emailInput.value = savedEmail;
                rememberMe.checked = true;
            }
        }

        // Handle login submission
        if (rememberMe && loginForm) {
            rememberMe.addEventListener('change', () => {
                const email = loginForm.querySelector('input[name="email"]').value;
                if (rememberMe.checked) {
                    localStorage.setItem('rememberedEmail', email);
                } else {
                    localStorage.removeItem('rememberedEmail');
                }
            });
        }

        // Handle Forgot Password
        const forgotPassword = document.getElementById('forgotPassword');
        const backToLogin = document.getElementById('backToLogin');
        const forgotPasswordForm = document.getElementById('forgotPasswordForm');
        
        if (forgotPassword) {
            forgotPassword.addEventListener('click', function(e) {
                e.preventDefault();
                const email = loginForm.querySelector('input[name="email"]').value;
                
                // Switch to forgot password form
                loginForm.style.display = 'none';
                forgotPasswordForm.style.display = 'block';
                loginTitle.textContent = 'FORGOT PASSWORD';
                
                // Pre-fill email if available
                if (email) {
                    document.getElementById('forgot_email').value = email;
                }
            });
        }
        
        if (backToLogin) {
            backToLogin.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Switch back to login form
                forgotPasswordForm.style.display = 'none';
                loginForm.style.display = 'block';
                loginTitle.textContent = 'LOGIN';
            });
        }
    });
</script>