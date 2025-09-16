<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>J4WIN MASSAGE - Our Branches</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/icon-logo/icon-j4win.png') }}">
    <!-- Add this after your main CSS -->
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar" style="background: rgba(128, 128, 128, 0.75);">
        <div class="container">
            <div class="logo">
                <a href="user-homepage"><img src="{{ asset('images/icon-logo/J4winn.png') }}" alt="J4WIN MASSAGE" class="logo-img" style="width: 250px; height: auto;"></a>
            </div>
            <button class="mobile-menu-btn" aria-label="Toggle menu"><i class="fas fa-bars"></i></button>
            <div class="nav-container">
                <ul class="nav-links" style="text-shadow: 0px 0px 2px rgba(255, 255, 255, 0.8);">
                    <li><a href="user-homepage" style="text-shadow: 0px 0px 2px rgba(255, 255, 255, 0.8); font-weight: bold;">Home</a></li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" style="text-shadow: 0px 0px 2px rgba(255, 255, 255, 0.8); font-weight: bold;">About Us<i class="fas fa-chevron-down"></i></a>
                        <ul class="dropdown-menu" style="background: rgba(128, 128, 128, 0.75);">
                            <li><a href="user-aboutus" style="text-shadow: 0px 0px 2px rgba(255, 255, 255, 0.8); font-weight: bold;">About Us</a></li>
                            <li><a href="user-whyus" style="text-shadow: 0px 0px 2px rgba(255, 255, 255, 0.8); font-weight: bold;">Why Us</a></li>
                        </ul>
                    </li>
                    <li><a href="user-services" style="text-shadow: 0px 0px 2px rgba(255, 255, 255, 0.8); font-weight: bold;">Services</a></li>
                    <li><a href="user-branches" style="text-shadow: 0px 0px 2px rgba(255, 255, 255, 0.8); font-weight: bold;">Branches</a></li>
                </ul>
                <a href="user-profile" class="login-icon" id="userBtn"><i class="fas fa-user"></i></a>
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
                <a href="user-sanrafael" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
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
                <a href="user-pampanga" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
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
                        +63
                    </p>
                </div>
                <a href="user-baguio" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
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
                <a href="user-tagaytay" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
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
                <a href="user-bataan" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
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
                <a href="user-tarlac" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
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
                <a href="user-launion" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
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
                <a href="user-vigan" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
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
                <a href="user-dagupan" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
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
                <a href="user-makati" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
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
                <a href="user-batangas" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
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
                <a href="user-laoag" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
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
                <a href="user-olongapo" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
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
                <a href="user-malolos" class="text-[#67a980] hover:underline text-sm mt-4 inline-block">
                    See Details
                </a>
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
                        <li style="margin-bottom: 8px;"><a href="user-homepage" style="color: #fff; text-decoration: none;">Home</a></li>
                        <li style="margin-bottom: 8px;"><a href="user-aboutus" style="color: #fff; text-decoration: none;">About Us</a></li>
                        <li style="margin-bottom: 8px;"><a href="user-whyus" style="color: #fff; text-decoration: none;">Why Us</a></li>
                        <li style="margin-bottom: 8px;"><a href="user-service" style="color: #fff; text-decoration: none;">Services</a></li>
                        <li style="margin-bottom: 8px;"><a href="user-branches" style="color: #fff; text-decoration: none;">Branches</a></li>
                    </ul>
                </div>
                <div>
                    <h4 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 18px;">Help</h4>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <li style="margin-bottom: 8px;"><a href="/user.privacy-policy" style="color: #fff; text-decoration: none;">Privacy Policy</a></li>
                        <li style="margin-bottom: 8px;"><a href="/user.terms-conditions" style="color: #fff; text-decoration: none;">Terms and Conditions</a></li>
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
                        <a href="#" style="color: #fff; font-size: 1.3rem;"><i class="fab fa-telegram"></i></a>
                        <a href="#" style="color: #fff; font-size: 1.3rem;"><i class="fab fa-facebook"></i></a>
                        <a href="#" style="color: #fff; font-size: 1.3rem;"><i class="fab fa-viber"></i></a>
                        <a href="#" style="color: #fff; font-size: 1.3rem;"><i class="fab fa-whatsapp"></i></a>
                        <a href="#" style="color: #fff; font-size: 1.3rem;"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div style="border-top: 1px solid #fff; margin-top: 38px; padding: 10px 0; text-align: center; font-size: 1rem; display: flex; justify-content: center; align-items: center;">
            <span style="font-weight: 500;">Copyright 2025. All rights reserved.</span>
        </div>
    </footer>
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
    
    <script src="{{ url('js/chatbot.js') }}"></script>
    
    @include('partials.appointment-modal')