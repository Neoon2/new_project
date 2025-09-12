<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>J4win Massage</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/icon-logo/icon-j4win.png') }}">
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <!-- Add this after your main CSS -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar" style="background: rgba(26, 25, 25, 0.1); backdrop-filter: blur(6px);">
        <div class="container">
            <div class="logo">
                <a href="/"><img src="{{ asset('images/icon-logo/j4winn.png') }}" alt="J4WIN MASSAGE" class="logo-img" style="width: 250px; height: auto;"></a>
            </div>
            <button class="mobile-menu-btn" aria-label="Toggle menu"><i class="fas fa-bars"></i></button>
            <div class="nav-container">
                <ul class="nav-links">
                    <li><a href="/">Home</a></li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle">About Us<i class="fas fa-chevron-down"></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="aboutus">About Us</a></li>
                            <li><a href="whyus">Why Us</a></li>
                        </ul>
                    </li>
                    <li><a href="service">Services</a></li>
                    <li><a href="branches">Branches</a></li>
                </ul>
                <div style="margin-left: 20px;">
                    <button href="#login" class="login-signup-btn" id="loginBtn" style="background: #178a4c; color: #fff; border: none; border-radius: 8px; padding: 8px 16px; font-size: 14px; font-weight: 500; cursor: pointer; transition: all 0.3s ease;">
                        Log in / Sign up
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Branches Section -->
    <main class="max-w-7xl mx-auto px-4 py-4">
        <!-- Header with adjusted positioning -->
        <div class="bg-[#e67300] rounded-lg p-4 mb-6 mt-16">
            <div class="text-center">
                <h1 class="text-white text-2xl font-semibold mb-2">Our Branches</h1>
                <p class="text-white text-lg">Find a Massage Near You!</p>
            </div>
        </div>

        <!-- Branches Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Branch Card 1 -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-lg font-semibold">SAN RAFAEL & BALIUAG</h2>
                        <p class="text-gray-600 text-sm mt-1">We Only Cater The Following Areas.</p>
                        <p class="text-gray-600 text-sm mt-1">(San Rafael, Baliuag, Bustos, San Ildefonso)</p>
                    </div>
                </div>
                <div class="space-y-2">
                    <p class="flex items-center text-gray-600">
                        <i class="fas fa-phone-alt mr-2"></i>
                        +63 969 277 2091
                    </p>
                    <p>
                        +63 995 017 8976
                    </p>
                </div>
                <a href="sanrafael-baliuag" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
                    See Details
                </a>
            </div>
            <!-- Branch Card 2 -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-lg font-semibold">PAMPANGA</h2>
                        <p class="text-gray-600 text-sm mt-1">We Only Cater The Following Areas.</p>
                        <p class="text-gray-600 text-sm mt-1">(Angeles City, San Fernando City)</p>
                    </div>
                </div>
                <div class="space-y-2">
                    <p class="flex items-center text-gray-600">
                        <i class="fas fa-phone-alt mr-2"></i>
                        +63 999 956 9430
                    </p>
                    <p>
                        +63 915 831 5181
                    </p>
                </div>
                <a href="pampanga" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
                    See Details
                </a>
            </div>
            <!-- Branch Card 3 -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-lg font-semibold">BAGUIO CITY</h2>
                        <p class="text-gray-600 text-sm mt-1">We Only Cater The Following Areas.</p>
                    </div>
                </div>
                <div class="space-y-2">
                    <p class="flex items-center text-gray-600">
                        <i class="fas fa-phone-alt mr-2"></i>
                        +63 991 176 6530
                    </p>
                </div>
                <a href="baguio" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
                    See Details
                </a>
            </div>
            <!-- Branch Card 4 -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-lg font-semibold">TAGAYTAY</h2>
                        <p class="text-gray-600 text-sm mt-1">We Only Cater The Following Areas.</p>
                        <p class="text-gray-600 text-sm mt-1">(Silang, Mendez, Indang)</p>
                    </div>
                </div>
                <div class="space-y-2">
                    <p class="flex items-center text-gray-600">
                        <i class="fas fa-phone-alt mr-2"></i>
                        +63 999 956 9430
                    </p>
                    <p>
                        +63 915 831 5181
                    </p>
                </div>
                <a href="tagaytay" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
                    See Details
                </a>
            </div>
            <!-- Branch Card 5 -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-lg font-semibold">BATAAN</h2>
                        <p class="text-gray-600 text-sm mt-1">We Only Cater The Following Areas.</p>
                        <p class="text-gray-600 text-sm mt-1">(Balanga, )</p>
                    </div>
                </div>
                <div class="space-y-2">
                    <p class="flex items-center text-gray-600">
                        <i class="fas fa-phone-alt mr-2"></i>
                        +63 960 566 0238
                    </p>
                    <p>
                        +63 945 581 0732
                    </p>
                </div>
                <a href="bataan" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
                    See Details
                </a>
            </div>
            <!-- Branch Card 6 -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-lg font-semibold">TARLAC CITY</h2>
                        <p class="text-gray-600 text-sm mt-1">We Only Cater The Following Areas.</p>
                        <p class="text-gray-600 text-sm mt-1">(Tarlac City, Concepcion, La Paz)</p>
                    </div>
                </div>
                <div class="space-y-2">
                    <p class="flex items-center text-gray-600">
                        <i class="fas fa-phone-alt mr-2"></i>
                        +63 977 058 0316
                    </p>
                    <p>
                        +63 947 441 4733
                    </p>
                </div>
                <a href="tarlac" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
                    See Details
                </a>
            </div>
            <!-- Branch Card 7 -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-lg font-semibold">LA UNION</h2>
                        <p class="text-gray-600 text-sm mt-1">We Only Cater The Following Areas.</p>
                    </div>
                </div>
                <div class="space-y-2">
                    <p class="flex items-center text-gray-600">
                        <i class="fas fa-phone-alt mr-2"></i>
                        +63 945 581 0732
                    </p>
                    <p>
                        +63 919 806 1194
                    </p>
                </div>
                <a href="launion" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
                    See Details
                </a>
            </div>
            <!-- Branch Card 8 -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-lg font-semibold">VIGAN CITY</h2>
                        <p class="text-gray-600 text-sm mt-1">We Only Cater The Following Areas.</p>
                    </div>
                </div>
                <div class="space-y-2">
                    <p class="flex items-center text-gray-600">
                        <i class="fas fa-phone-alt mr-2"></i>
                        +1 (555) 808-9090
                    </p>
                    <p class="flex items-center text-gray-600">
                        <i class="far fa-clock mr-2"></i>
                        10:00 AM - 8:00 PM
                    </p>
                </div>
                <a href="vigan" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
                    See Details
                </a>
            </div>
            <!-- Branch Card 9 -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-lg font-semibold">DAGUPAN CITY</h2>
                        <p class="text-gray-600 text-sm mt-1">We Only Cater The Following Areas.</p>
                    </div>
                </div>
                <div class="space-y-2">
                    <p class="flex items-center text-gray-600">
                        <i class="fas fa-phone-alt mr-2"></i>
                        +1 (555) 909-0101
                    </p>
                    <p class="flex items-center text-gray-600">
                        <i class="far fa-clock mr-2"></i>
                        10:00 AM - 8:00 PM
                    </p>
                </div>
                <a href="dagupan" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
                    See Details
                </a>
            </div>
            <!-- Branch Card 10 -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-lg font-semibold">MAKATI & MANDALUYONG</h2>
                        <p class="text-gray-600 text-sm mt-1">We Only Cater The Following Areas.</p>
                    </div>
                </div>
                <div class="space-y-2">
                    <p class="flex items-center text-gray-600">
                        <i class="fas fa-phone-alt mr-2"></i>
                        +1 (555) 010-1111
                    </p>
                    <p class="flex items-center text-gray-600">
                        <i class="far fa-clock mr-2"></i>
                        10:00 AM - 8:00 PM
                    </p>
                </div>
                <a href="makati-mandaluyong" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
                    See Details
                </a>
            </div>
            <!-- Branch Card 11 -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-lg font-semibold">BATANGAS CITY</h2>
                        <p class="text-gray-600 text-sm mt-1">We Only Cater The Following Areas.</p>
                    </div>
                </div>
                <div class="space-y-2">
                    <p class="flex items-center text-gray-600">
                        <i class="fas fa-phone-alt mr-2"></i>
                        +1 (555) 010-1111
                    </p>
                    <p class="flex items-center text-gray-600">
                        <i class="far fa-clock mr-2"></i>
                        10:00 AM - 8:00 PM
                    </p>
                </div>
                <a href="batangas" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
                    See Details
                </a>
            </div>
            <!-- Branch Card 12 -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-lg font-semibold">LAOAG CITY</h2>
                        <p class="text-gray-600 text-sm mt-1">We Only Cater The Following Areas.</p>
                    </div>
                </div>
                <div class="space-y-2">
                    <p class="flex items-center text-gray-600">
                        <i class="fas fa-phone-alt mr-2"></i>
                        +1 (555) 010-1111
                    </p>
                    <p class="flex items-center text-gray-600">
                        <i class="far fa-clock mr-2"></i>
                        10:00 AM - 8:00 PM
                    </p>
                </div>
                <a href="laoag" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
                    See Details
                </a>
            </div>
            <!-- Branch Card 13 -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-lg font-semibold">OLONGAPO & SUBIC</h2>
                        <p class="text-gray-600 text-sm mt-1">We Only Cater The Following Areas.</p>
                    </div>
                </div>
                <div class="space-y-2">
                    <p class="flex items-center text-gray-600">
                        <i class="fas fa-phone-alt mr-2"></i>
                        +1 (555) 010-1111
                    </p>
                    <p class="flex items-center text-gray-600">
                        <i class="far fa-clock mr-2"></i>
                        10:00 AM - 8:00 PM
                    </p>
                </div>
                <a href="olongapo" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
                    See Details
                </a>
            </div>
            <!-- Branch Card 14 -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-lg font-semibold">MALOLOS</h2>
                        <p class="text-gray-600 text-sm mt-1">We Only Cater The Following Areas.</p>
                    </div>
                </div>
                <div class="space-y-2">
                    <p class="flex items-center text-gray-600">
                        <i class="fas fa-phone-alt mr-2"></i>
                        +1 (555) 010-1111
                    </p>
                    <p class="flex items-center text-gray-600">
                        <i class="far fa-clock mr-2"></i>
                        10:00 AM - 8:00 PM
                    </p>
                </div>
                <a href="malolos" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
                    See Details
                </a>
            </div>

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
        </div>
        </div>
        </div>
    </main>

    <!-- Footer -->
    <footer style="background: #f4811e; color: #fff; padding: 48px 0 0 0; margin-top: 0;">
        <div class="container" style="max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between;">
            <!-- Logo Section -->
            <div style="flex: 1; min-width: 220px; display: flex; flex-direction: column; align-items: center;">
                <img src="{{ asset('images/icon-logo/icon-remove.png') }}" alt="J4win Massage Logo" style="width: 220px; height: 220px; border-radius: 50%; background: #fff; object-fit: contain; margin-bottom: 0;">
            </div>
            <!-- Links Section -->
            <div style="flex: 2; min-width: 220px; display: flex; justify-content: space-around;">
                <div>
                    <h4 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 18px;">Quick Link</h4>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <li style="margin-bottom: 8px;"><a href="/" style="color: #fff; text-decoration: none;">Home</a></li>
                        <li style="margin-bottom: 8px;"><a href="/aboutus" style="color: #fff; text-decoration: none;">About</a></li>
                        <li style="margin-bottom: 8px;"><a href="/contact" style="color: #fff; text-decoration: none;">Contact</a></li>
                        <li style="margin-bottom: 8px;"><a href="/service" style="color: #fff; text-decoration: none;">Services</a></li>
                        <li style="margin-bottom: 8px;"><a href="/faq" style="color: #fff; text-decoration: none;">FAQ</a></li>
                        <li style="margin-bottom: 8px;"><a href="/branches" style="color: #fff; text-decoration: none;">Branches</a></li>
                    </ul>
                </div>
                <div>
                    <h4 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 18px;">Help</h4>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <li style="margin-bottom: 8px;"><a href="/privacy-policy" style="color: #fff; text-decoration: none;">Privacy Policy</a></li>
                        <li style="margin-bottom: 8px;"><a href="/terms" style="color: #fff; text-decoration: none;">Terms and Conditions</a></li>
                        <li style="margin-bottom: 8px;"><a href="/faq" style="color: #fff; text-decoration: none;">FAQ</a></li>
                    </ul>
                </div>
                <div>
                    <h4 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 18px;">Contact</h4>
                    <div style="font-size: 0.98rem; margin-bottom: 8px;">
                        <strong>SMART</strong><br>
                        0999 956 9430 / 0919 806 1194<br>
                        <strong>GLOBE</strong><br>
                        0915 831 5819 / 0995 017 8978<br>
                    </div>
                    <div style="font-size: 0.98rem; margin-bottom: 8px;">
                        j4winmsg0307@gmail.com
                    </div>
                    <div style="display: flex; gap: 16px; margin-top: 8px;">
                        <a href="#" style="color: #fff; font-size: 1.3rem;"><i class="fab fa-facebook"></i></a>
                        <a href="#" style="color: #fff; font-size: 1.3rem;"><i class="fab fa-x-twitter"></i></a>
                        <a href="#" style="color: #fff; font-size: 1.3rem;"><i class="fab fa-whatsapp"></i></a>
                        <a href="#" style="color: #fff; font-size: 1.3rem;"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div style="border-top: 1px solid #fff; margin-top: 38px; padding: 18px 0 0 0; text-align: center; font-size: 1rem;">
            Copyright 2025. All rights reserved.
        </div>
    </footer>
    @include('partials.login')

    <!-- Chatbot Widget Embed -->
    <div class="chatbot-toggle" aria-label="Open chat">
        <i class="fas fa-comments"></i>
    </div>
    <div class="chatbot-widget" role="dialog" aria-modal="true" aria-labelledby="chatbotTitle">
        <div class="chatbot-header">
            <span id="chatbotTitle">JAWIN</span>
            <button class="close-chatbot" aria-label="Close chat">&times;</button>
        </div>
        <div class="chatbot-messages" tabindex="0"></div>
        <div class="chatbot-actions">
            <button class="browse-faqs-btn" aria-label="Browse all FAQs">
                <i class="fas fa-list"></i> Browse FAQs
            </button>
        </div>
        <div class="chatbot-input">
            <input type="text" placeholder="Type your message..." aria-label="Type your message" />
            <button class="send-btn" aria-label="Send"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>
    
    <!-- FAQ List Modal -->
    <div class="faq-modal" id="faqModal">
        <div class="faq-modal-content">
            <div class="faq-modal-header">
                <h3>Frequently Asked Questions</h3>
                <button class="close-faq-modal" aria-label="Close FAQ list">&times;</button>
            </div>
            <div class="faq-modal-body">
                <div class="faq-list" id="faqList">
                    <!-- FAQs will be dynamically loaded here -->
                </div>
            </div>
        </div>
    </div>
    
    @include('partials.auth-notice')
    
    <script src="{{ url('js/chatbot.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/login.js') }}"></script>