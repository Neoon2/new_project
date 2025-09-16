<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>user-whyus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/icon-logo/icon-j4win.png') }}">
    <!-- Add this CSS file -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
</head>

<body>
    <!-- Replace existing header with this -->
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

        <!-- Hero Section: Why Choose Us -->
        <div style="width: 100%; background: linear-gradient(90deg, #fff6e6 0%, #ffa94d 100%); padding: 38px 0 18px 0; margin: 0;">
            <div style="max-width: 900px; margin: 0 auto; text-align: center;">
                <div style="height: 32px;"></div>
                <h1 style="color: #f4811e; font-size: 2.2rem; font-weight: 700; margin-bottom: 12px; letter-spacing: 0.5px;">
                    Why Choose Us
                </h1>
                <p style="color: #444; font-size: 1.08rem; font-weight: 400; margin: 0 auto; max-width: 600px;">
                    Discover why our clients trust us for their wellness journey. We provide exceptional service with a focus on quality, safety, and your complete satisfaction.
                </p>
            </div>
        </div>
        <!-- Choose J4WIN Section -->
        <div style="max-width: 1200px; margin: 0 auto; display: flex; align-items: center; gap: 38px; padding: 38px 0 0 0;">
            <!-- Left Content -->
            <div style="flex: 1;">
                <h2 style="color: #ff9100; font-size: 2rem; font-weight: 700; margin-bottom: 12px;">Choose J4WIN</h2>
                <p style="color: #444; font-size: 1.08rem; margin-bottom: 22px;">
                    At J4WIN, we believe in providing an exceptional wellness experience that nurtures both body and mind. Our approach combines traditional techniques with modern practices to deliver treatments tailored to your specific needs.
                </p>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="display: flex; align-items: flex-start; margin-bottom: 22px;">
                        <span style="background: #ff9100; color: #fff; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; margin-right: 16px; box-shadow: 0 2px 8px rgba(255,145,0,0.12);">
                            <i class="fas fa-check"></i>
                        </span>
                        <div>
                            <span style="color: #222; font-weight: 600; font-size: 1.08rem;">Expert Therapists</span><br>
                            <span style="color: #666; font-size: 0.98rem;">Our certified professionals bring years of experience and specialized training</span>
                        </div>
                    </li>
                    <li style="display: flex; align-items: flex-start; margin-bottom: 22px;">
                        <span style="background: #ff9100; color: #fff; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; margin-right: 16px; box-shadow: 0 2px 8px rgba(255,145,0,0.12);">
                            <i class="fas fa-check"></i>
                        </span>
                        <div>
                            <span style="color: #222; font-weight: 600; font-size: 1.08rem;">Personalized Care</span><br>
                            <span style="color: #666; font-size: 0.98rem;">Every treatment is customized to address your unique concerns and goals</span>
                        </div>
                    </li>
                    <li style="display: flex; align-items: flex-start;">
                        <span style="background: #ff9100; color: #fff; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; margin-right: 16px; box-shadow: 0 2px 8px rgba(255,145,0,0.12);">
                            <i class="fas fa-check"></i>
                        </span>
                        <div>
                            <span style="color: #222; font-weight: 600; font-size: 1.08rem;">Premium Products</span><br>
                            <span style="color: #666; font-size: 0.98rem;">We use only the highest quality, natural ingredients in all our treatments</span>
                        </div>
                    </li>
                </ul>
            </div>
            <!-- Right Image -->
            <div style="flex: 1; display: flex; justify-content: flex-end;">
                <img src="{{ asset('services/massage.jpg') }}" alt="Massage Service" style="width: 400px; height: 260px; object-fit: cover; border-radius: 18px; box-shadow: 0 4px 24px rgba(0,0,0,0.10); background: #fff;">
            </div>
        </div>
        <!-- Safety & Hygiene Section -->
        <div style="width: 100%; background: #ffe3b3; margin-top: 38px;">
            <div style="max-width: 1200px; margin: 0 auto; display: flex; align-items: center; gap: 38px; padding: 38px 0;">
                <!-- Left Image -->
                <div style="flex: 1; display: flex; justify-content: flex-start;">
                    <img src="{{ asset('images/Room.jpg') }}" alt="Sauna Room" style="width: 400px; height: 260px; object-fit: cover; border-radius: 18px; box-shadow: 0 4px 24px rgba(0,0,0,0.10); background: #fff;">
                </div>
                <!-- Right Content -->
                <div style="flex: 1;">
                    <h2 style="color: #ff9100; font-size: 2rem; font-weight: 700; margin-bottom: 12px;">Safety & Hygiene</h2>
                    <p style="color: #444; font-size: 1.08rem; margin-bottom: 22px;">
                        Your wellbeing is our top priority. We maintain the highest standards of safety and hygiene throughout our facility to ensure a clean, comfortable, and secure environment for all our clients.
                    </p>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <li style="display: flex; align-items: flex-start; margin-bottom: 22px;">
                            <span style="background: #ff9100; color: #fff; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; margin-right: 16px; box-shadow: 0 2px 8px rgba(255,145,0,0.12);">
                                <i class="fas fa-check"></i>
                            </span>
                            <div>
                                <span style="color: #222; font-weight: 600; font-size: 1.08rem;">Sanitized Equipment</span><br>
                                <span style="color: #666; font-size: 0.98rem;">All tools and equipment are thoroughly sanitized between each use</span>
                            </div>
                        </li>
                        <li style="display: flex; align-items: flex-start; margin-bottom: 22px;">
                            <span style="background: #ff9100; color: #fff; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; margin-right: 16px; box-shadow: 0 2px 8px rgba(255,145,0,0.12);">
                                <i class="fas fa-check"></i>
                            </span>
                            <div>
                                <span style="color: #222; font-weight: 600; font-size: 1.08rem;">Clean Environment</span><br>
                                <span style="color: #666; font-size: 0.98rem;">Our facilities are regularly cleaned and maintained to the highest standards</span>
                            </div>
                        </li>
                        <li style="display: flex; align-items: flex-start;">
                            <span style="background: #ff9100; color: #fff; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; margin-right: 16px; box-shadow: 0 2px 8px rgba(255,145,0,0.12);">
                                <i class="fas fa-check"></i>
                            </span>
                            <div>
                                <span style="color: #222; font-weight: 600; font-size: 1.08rem;">Trained Staff</span><br>
                                <span style="color: #666; font-size: 0.98rem;">Our team follows strict protocols to ensure your safety and comfort</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Convenience Section -->
        <div style="max-width: 1200px; margin: 0 auto; display: flex; align-items: center; gap: 38px; padding: 38px 0;">
            <!-- Left Content -->
            <div style="flex: 1;">
                <h2 style="color: #ff9100; font-size: 2rem; font-weight: 700; margin-bottom: 12px;">Convenience</h2>
                <p style="color: #444; font-size: 1.08rem; margin-bottom: 18px;">
                    We understand that your time is valuable. That's why we've designed our services to fit seamlessly into your busy schedule, bringing the spa experience to you.
                </p>
                <div style="background: #fffbe6; border-radius: 10px; padding: 18px 22px; margin-bottom: 22px; box-shadow: 0 2px 8px rgba(255,145,0,0.08); border-left: 4px solid #ff9100;">
                    <span style="color: #222; font-weight: 600; font-size: 1.08rem;">Book a massage session at your preferred time and place, avoiding the hassle of travel.</span>
                    <p style="color: #666; font-size: 0.98rem; margin: 8px 0 0 0;">
                        With our flexible scheduling and mobile services, you can enjoy professional treatments without disrupting your day. Whether at home, office, or hotel, we bring the relaxation to you.
                    </p>
                </div>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="display: flex; align-items: flex-start; margin-bottom: 18px;">
                        <span style="background: #ff9100; color: #fff; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; margin-right: 16px; box-shadow: 0 2px 8px rgba(255,145,0,0.12);">
                            <i class="fas fa-check"></i>
                        </span>
                        <div>
                            <span style="color: #222; font-weight: 600; font-size: 1.08rem;">Flexible Scheduling</span><br>
                            <span style="color: #666; font-size: 0.98rem;">Book appointments that work with your calendar, including evenings and weekends</span>
                        </div>
                    </li>
                    <li style="display: flex; align-items: flex-start;">
                        <span style="background: #ff9100; color: #fff; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; margin-right: 16px; box-shadow: 0 2px 8px rgba(255,145,0,0.12);">
                            <i class="fas fa-check"></i>
                        </span>
                        <div>
                            <span style="color: #222; font-weight: 600; font-size: 1.08rem;">Mobile Services</span><br>
                            <span style="color: #666; font-size: 0.98rem;">We come to you with all necessary equipment for a complete spa experience</span>
                        </div>
                    </li>
                </ul>
            </div>
            <!-- Right Image -->
            <div style="flex: 1; display: flex; justify-content: flex-end;">
                <img src="{{ asset('images/Support.jpg') }}" alt="Convenience" style="width: 400px; height: 260px; object-fit: cover; border-radius: 18px; box-shadow: 0 4px 24px rgba(0,0,0,0.10); background: #fff;">
            </div>
        </div>
        <!-- Personalization Section -->
        <div style="width: 100%; background: #ffe3b3; margin-top: 38px;">
            <div style="max-width: 1200px; margin: 0 auto; display: flex; align-items: center; gap: 38px; padding: 38px 0;">
                <!-- Left Image -->
                <div style="flex: 1; display: flex; justify-content: flex-start;">
                    <img src="{{ asset('images/10.jpg') }}" alt="Personalization" style="width: 400px; height: 260px; object-fit: cover; border-radius: 18px; box-shadow: 0 4px 24px rgba(0,0,0,0.10); background: #fff;">
                </div>
                <!-- Right Content -->
                <div style="flex: 1;">
                    <h2 style="color: #ff9100; font-size: 2rem; font-weight: 700; margin-bottom: 12px;">Personalization</h2>
                    <p style="color: #444; font-size: 1.08rem; margin-bottom: 18px;">
                        No two bodies are the same, and neither are our treatments. We believe in a customized approach that addresses your unique wellness needs.
                    </p>
                    <div style="background: #fff; border-radius: 10px; padding: 18px 22px; margin-bottom: 22px; box-shadow: 0 2px 8px rgba(255,145,0,0.08);">
                        <span style="color: #222; font-weight: 600; font-size: 1.08rem;">Each session is tailored to meet the specific needs and the preferences of the client.</span>
                        <p style="color: #666; font-size: 0.98rem; margin: 8px 0 0 0;">
                            From pressure preferences to focus areas, our therapists adapt each technique to deliver maximum benefit for your body and mind.
                        </p>
                    </div>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <li style="display: flex; align-items: flex-start; margin-bottom: 18px;">
                            <span style="background: #ff9100; color: #fff; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; margin-right: 16px; box-shadow: 0 2px 8px rgba(255,145,0,0.12);">
                                <i class="fas fa-check"></i>
                            </span>
                            <div>
                                <span style="color: #222; font-weight: 600; font-size: 1.08rem;">Customized Techniques</span><br>
                                <span style="color: #666; font-size: 0.98rem;">We blend different modalities to create the perfect treatment for your body</span>
                            </div>
                        </li>
                        <li style="display: flex; align-items: flex-start; margin-bottom: 18px;">
                            <span style="background: #ff9100; color: #fff; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; margin-right: 16px; box-shadow: 0 2px 8px rgba(255,145,0,0.12);">
                                <i class="fas fa-check"></i>
                            </span>
                            <div>
                                <span style="color: #222; font-weight: 600; font-size: 1.08rem;">Detailed Consultation</span><br>
                                <span style="color: #666; font-size: 0.98rem;">We take time to understand your concerns before designing your treatment plan</span>
                            </div>
                        </li>
                        <li style="display: flex; align-items: flex-start;">
                            <span style="background: #ff9100; color: #fff; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; margin-right: 16px; box-shadow: 0 2px 8px rgba(255,145,0,0.12);">
                                <i class="fas fa-check"></i>
                            </span>
                            <div>
                                <span style="color: #222; font-weight: 600; font-size: 1.08rem;">Progress Tracking</span><br>
                                <span style="color: #666; font-size: 0.98rem;">We monitor your wellness journey and adjust treatments as your body responds</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Contact Section -->
    <section class="relax-cta" style="position: relative; min-height: 300px; display: flex; align-items: center; justify-content: center; background: #fff; margin: 0; padding: 0;">
        <div style="position: absolute; inset: 0; z-index: 1;">
            <img src="{{ asset('services/massage.jpg') }}" alt="Ready to Relax" style="width: 100%; height: 100%; object-fit: cover; filter: brightness(0.65);">
        </div>
        <div style="position: relative; z-index: 2; width: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center;">
            <h2 style="color: #fff; font-size: 2.3rem; font-weight: 700; text-align: center; margin-bottom: 12px; letter-spacing: 1px;">Ready to Relax?</h2>
            <p style="color: #fff; font-size: 1.18rem; text-align: center; margin-bottom: 28px; font-weight: 400;">
                Book your personalized massage today and <br>
                experience wellness at home.
            </p>
            <button class="book-appointment-btn" onclick="openAppointmentModal()" style="background: #178a4c; color: #fff; border: none; border-radius: 24px; padding: 12px 38px; font-size: 1.1rem; font-weight: 600; box-shadow: 0 2px 8px rgba(23,138,76,0.12); cursor: pointer; text-decoration: none; display: inline-block; margin-top: 12px;">
                Book An Appointment
            </button>
        </div>
    </section>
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
        
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Navigation functionality
                const dropdowns = document.querySelectorAll('.dropdown');
                dropdowns.forEach(dropdown => {
                    dropdown.addEventListener('click', function() {
                        this.classList.toggle('active');
                    });
                });

                // Mobile menu
                const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
                const navContainer = document.querySelector('.nav-container');
                if (mobileMenuBtn && navContainer) {
                    mobileMenuBtn.addEventListener('click', () => {
                        navContainer.classList.toggle('active');
                        mobileMenuBtn.classList.toggle('active');
                    });
                }

                // Handle Why Us scroll
                const whyUsLink = document.querySelector('a[href="#why-us"]');
                if (whyUsLink) {
                    whyUsLink.addEventListener('click', function(e) {
                        e.preventDefault();
                        document.querySelector('#why-us').scrollIntoView({
                            behavior: 'smooth'
                        });
                    });
                }
            });
        </script>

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
         <!-- Include Appointment Modal -->
    @include('partials.appointment-modal')
    
    <!-- Include Booking Summary Modal -->
    @include('partials.booking-summary')
</body>

</html>