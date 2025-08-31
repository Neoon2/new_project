<!-- Login Modal -->
<div class="modal login-modal" id="loginModal">
    <div class="modal-content">
        <button class="close-btn close-modal" id="closeLoginModal" aria-label="Close">&times;</button>
        <h2>LOGIN</h2>
        <form action="{{ route('login') }}" method="POST" class="login-form">
            @csrf
            <div class="form-group">
                <input id="email" name="email" type="email" placeholder="Email Address" required>
            </div>
            <div class="form-group password-group">
                <input id="password" name="password" type="password" placeholder="Password" required>
                <button type="button" class="toggle-password">
                    <i class="far fa-eye"></i>
                </button>
            </div>
            <div class="form-options">
                <label class="remember-me">
                    <input type="checkbox" name="remember">
                    <span class="checkmark"></span>
                    Remember me
                </label>
                <a href="{{ route('password.request') }}" class="forgot-password" id="forgotPassword">Forgot Password?</a>
            </div>
            <button type="submit" class="submit-btn">Login</button>
            <p class="register-link">
                Don't have an account? <a href="#" id="showRegister">REGISTER</a>
            </p>
        </form>
    </div>
</div>
<!-- Register Modal -->
<div class="modal register-modal" id="registerModal">
    <div class="modal-content">
        <button class="close-btn close-modal" id="closeRegisterModal" aria-label="Close">&times;</button>
        <h2>REGISTER</h2>
        <form method="POST" action="{{ route('register') }}" class="register-form">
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
                Already have an account? <a href="{{ route('login') }}" id="showLogin">Log In</a>
            </p>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // DOM Elements
        const loginBtn = document.getElementById('loginBtn');
        const loginModal = document.getElementById('loginModal');
        const loginForm = document.querySelector('.login-form');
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
        const rememberMe = loginForm.querySelector('input[name="remember"]');

        // Check if there's a saved email
        const savedEmail = localStorage.getItem('rememberedEmail');
        if (savedEmail) {
            loginForm.querySelector('input[type="email"]').value = savedEmail;
            rememberMe.checked = true;
        }

        // Handle login submission
        rememberMe.addEventListener('change', () => {
            const email = loginForm.querySelector('input[name="email"]').value;
            if (rememberMe.checked) {
                localStorage.setItem('rememberedEmail', email);
            } else {
                localStorage.removeItem('rememberedEmail');
            }

        });

        // Handle Forgot Password
        const forgotPassword = document.getElementById('forgotPassword');
        forgotPassword.addEventListener('click', function(e) {
            e.preventDefault();
            const email = loginForm.querySelector('input[type="email"]').value;

            // You can either show a modal or replace the login form content
            alert('Password reset link will be sent to your email address');
            // Here you would typically make an API call to trigger password reset
        });
    });
</script>