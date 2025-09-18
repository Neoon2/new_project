<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>J4win Massage</title>
  <link rel="stylesheet" href="{{ asset('css/aboutus.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="icon" type="image/png" href="{{ asset('images/icon-logo/icon-j4win.png') }}">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Playwrite+AU+SA:wght@100..400&display=swap');
    
    /* Enhanced Responsive Styles */
    @media (max-width: 768px) {
      .hero-content h1 {
        font-size: 2rem !important;
        line-height: 1.2 !important;
      }
      
      .hero-content p {
        font-size: 1.1rem !important;
        margin-bottom: 20px !important;
      }
      
      .hero-buttons {
        flex-direction: column !important;
        gap: 10px !important;
        width: 100% !important;
      }
      
      .hero-buttons button {
        width: 100% !important;
        padding: 14px 20px !important;
        font-size: 1rem !important;
      }
      
      .services-cards-grid {
        grid-template-columns: 1fr !important;
        gap: 15px !important;
        padding: 0 10px !important;
      }
      
      .service-card {
        padding: 20px 15px !important;
      }
      
      .appointment-btn {
        width: 100% !important;
        padding: 12px !important;
        font-size: 14px !important;
      }
      
      /* Footer responsive fixes */
      footer .container {
        flex-direction: column !important;
        text-align: center !important;
        gap: 30px !important;
      }
      
      footer .container > div {
        min-width: 100% !important;
      }
      
      /* Contact section responsive */
      .relax-cta h2 {
        font-size: 1.8rem !important;
      }
      
      .relax-cta p {
        font-size: 1rem !important;
        padding: 0 20px !important;
      }
      
      .relax-cta button {
        padding: 12px 24px !important;
        font-size: 1rem !important;
      }
    }
    
    @media (max-width: 480px) {
      .hero-section {
        padding: 20px 15px 0 15px !important;
        min-height: 400px !important;
      }
      
      .hero-content h1 {
        font-size: 1.6rem !important;
        margin-top: 1rem !important;
      }
      
      .hero-content p {
        font-size: 1rem !important;
      }
      
      .about-feature-container {
        padding: 20px 15px !important;
      }
      
      .services-feature-container {
        padding: 20px 15px !important;
      }
      
      .navbar .logo img {
        width: 180px !important;
      }
      
      .login-signup-btn {
        padding: 6px 12px !important;
        font-size: 12px !important;
      }
    }
    
    @media (min-width: 769px) and (max-width: 1024px) {
      .services-cards-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 20px !important;
      }
      
      .hero-content h1 {
        font-size: 2.3rem !important;
      }
      
      .hero-content p {
        font-size: 1.3rem !important;
      }
    }
    
    @media (min-width: 1025px) {
      .services-cards-grid {
        grid-template-columns: repeat(3, 1fr) !important;
      }
    }
  </style>
  <!-- Add this after your main CSS -->
  <link rel="stylesheet" href="{{ asset('css/login.css') }}">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
</head>

<body>
    @include('partials.session-message')
    <!-- Navigation -->
    <nav class="navbar" style="background: rgba(128, 128, 128, 0.75);">
      <div class="container">
        <div class="logo">
          <a href="/"><img src="{{ asset('images/icon-logo/j4winn.png') }}" alt="J4WIN MASSAGE" class="logo-img" style="width: 250px; height: auto;"></a>
        </div>
        <button class="mobile-menu-btn" aria-label="Toggle menu"><i class="fas fa-bars"></i></button>
        <div class="nav-container">
          <ul class="nav-links" style="text-shadow: 0px 0px 2px rgba(255, 255, 255, 0.8);">
            <li><a href="/" style="text-shadow: 0px 0px 2px rgba(255, 255, 255, 0.8); font-weight: bold;">Home</a></li>
            <li class="dropdown">
              <a href="#" class="dropdown-toggle" style="text-shadow: 0px 0px 2px rgba(255, 255, 255, 0.8); font-weight: bold;">About Us<i class="fas fa-chevron-down"></i></a>
              <ul class="dropdown-menu" style="background: rgba(128, 128, 128, 0.75);">
                <li><a href="aboutus" style="text-shadow: 0px 0px 2px rgba(255, 255, 255, 0.8); font-weight: bold;">About Us</a></li>
                <li><a href="whyus" style="text-shadow: 0px 0px 2px rgba(255, 255, 255, 0.8); font-weight: bold;">Why Us</a></li>
              </ul>
            </li>
            <li><a href="service" style="text-shadow: 0px 0px 2px rgba(255, 255, 255, 0.8); font-weight: bold;">Services</a></li>
            <li><a href="branches" style="text-shadow: 0px 0px 2px rgba(255, 255, 255, 0.8); font-weight: bold;">Branches</a></li>
          </ul>
          <div style="margin-left: 20px;">
            <button href="#login" class="login-signup-btn" id="loginBtn" style="background: #178a4c; color: #fff; border: none; border-radius: 8px; padding: 8px 16px; font-size: 14px; font-weight: 500; cursor: pointer; transition: all 0.3s ease;">
              Log in / Sign up
            </button>
          </div>
        </div>
      </div>
    </nav>

    <!-- Hero/About Section -->
    <section class="hero-section">
      <div class="circle circle1"></div>
      <div class="circle circle2"></div>
      <div class="circle circle3"></div>
      <div class="circle circle4"></div>
      <div class="hero-content">
        <h1>
          Welcome to <span class="brand">J4WIN</span> <span class="brand2">Massage Services</span>
        </h1>
        <p>
          Where expert massage therapy meets personalized care for your ultimate relaxation and wellness journey.<br>
        <div class="hero-buttons">
          <div style="flex: 0 0 auto; text-align: left; margin-left: 5px;">
            <a href="/">
              <button style="background: #f4811e; color: #fff; border: none; border-radius: 24px; padding: 12px 32px; font-size: 1.1rem; font-weight: 450; box-shadow: 0 2px 8px rgba(244,129,30,0.12); cursor: pointer;">
                Book An Appointment
              </button>
            </a>
          </div>
          <div style="flex: 0 0 auto; text-align: left; margin-left: 5px;">
            <a href="service">
              <button style="background: #f4811e; color: #fff; border: none; border-radius: 24px; padding: 12px 32px; font-size: 1.1rem; font-weight: 450; box-shadow: 0 2px 8px rgba(244,129,30,0.12); cursor: pointer;">
                Explore All Our Services
              </button>
            </a>
          </div>
        </div>
      </div>
      <div class="hero-image">
        <img src="{{ asset('images/icon-logo/icon-remove.png') }}" alt="J4WIN Massage Services Logo" onerror="this.src='{{ asset('images/icon-logo/IconLogo.png') }}'">
      </div>
      <!-- Wavy SVG Bottom -->
      <svg class="wavy-bottom" viewBox="0 0 1440 90" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
        <path d="M0,40 Q202.5,144 405,72 Q607.5,0 810,104 L810,144 L0,144 Z" fill="url(#featureWavyGradient)" stroke="#b7e6d7" stroke-width="1" />
        <circle cx="750" cy="40" r="36" fill="#a6f3e2" fill-opacity="1.5" />
      </svg>
    </section>
    <!-- About Section -->
    <section class="about-feature-section">
      <div class="about-feature-container">
        <div class="about-feature-text">
          <h2>About Our Service</h2>
          <p>
            <span style="font-family: 'Times New Roman', serif; font-size: 1.2rem; letter-spacing: 2px;"><b>J4WIN MASSAGES</b></span> Service provides professional and personalized massage therapy sessions delivered directly to your home. We cater to clients seeking relaxation, pain relief, and overall wellness in the comfort of their own space. Our team consists of licensed and experienced therapists dedicated to offering high-quality massage treatments tailored to individual needs.
          </p>
        </div>
        <div class="about-feature-image">
          <img src="images/HotStone.jpg" alt="Massage Service" />
        </div>
      </div>
    </section>

    <section class="services-feature-section">
      <div class="services-feature-container">
        <h2>Our Services</h2>
        <p class="services-feature-desc">
          We offer a comprehensive range of massage therapies tailored to meet your individual needs.<br>
          Each session begins with a consultation to ensure we address your specific concerns.
        </p>
        <div class="services-cards-grid">
          <div class="service-card">
            <div class="service-icon">🧘‍♂️</div>
            <div class="service-title">Swedish Massage</div>
            <div class="service-desc">A gentle, relaxing massage that uses long strokes, kneading, and circular movements to help you relax and energize.</div>
            <div class="service-meta">
              <button id="appointBtn" class="appointment-btn">Book Now</button>
            </div>
          </div>
          <div class="service-card">
            <div class="service-icon">💆‍♂️</div>
            <div class="service-title">Deep Tissue Massage</div>
            <div class="service-desc">Targets the deeper layers of muscle and connective tissue to address chronic tension and muscle pain.</div>
            <div class="service-meta">
              <button id="appointBtn" class="appointment-btn">Book Now</button>
            </div>
          </div>
          <div class="service-card">
            <div class="service-icon">🪨</div>
            <div class="service-title">Hot Stone Therapy</div>
            <div class="service-desc">Smooth, heated stones are placed on specific points of the body to warm and relax tight muscles.</div>
            <div class="service-meta">
              <button id="appointBtn" class="appointment-btn">Book Now</button>
            </div>
          </div>
          <div class="service-card">
            <div class="service-icon">🏃‍♂️</div>
            <div class="service-title">Sports Massage</div>
            <div class="service-desc">Designed to enhance athletic performance and recovery by focusing on areas of the body that are overused during physical activity.</div>
            <div class="service-meta">
              <button id="appointBtn" class="appointment-btn">Book Now</button>
            </div>
          </div>
          <div class="service-card">
            <div class="service-icon">🤰</div>
            <div class="service-title">Prenatal Massage</div>
            <div class="service-desc">Specially designed for expectant mothers to reduce stress, decrease swelling, and relieve muscle and joint pain.</div>
            <div class="service-meta">
              <button id="appointBtn" class="appointment-btn">Book Now</button>
            </div>
          </div>
          <div class="service-card">
            <div class="service-icon">🌿</div>
            <div class="service-title">Aromatherapy Massage</div>
            <div class="service-desc">Combines the gentle touches of Swedish massage with the addition of essential oils to enhance relaxation.</div>
            <div class="service-meta">
              <button id="appointBtn" class="appointment-btn">Book Now</button>
            </div>
          </div>
        </div>
        <div class="services-feature-footer">
          <a href="service" class="view-full-menu-btn">View Full Service Menu <span>&rarr;</span></a>
        </div>
      </div>
    </section>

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
  </body>

</html>

<script src="{{ url('js/chatbot.js') }}"></script>
<!-- Testimonials Section -->
<section id="testimonials" class="testimonials">
  <div class="container">
    <h2>What Our Clients Say</h2>
    <div class="testimonials-grid">
      <div class="testimonial-card">
        <p>"The best massage experience I've had at home. Professional and relaxing!"</p>
        <div class="client-info">
          <h4>Maria Santos</h4>
          <p>La Union</p>
        </div>
      </div>
      <div class="testimonial-card">
        <p>"Regular sessions have helped with my back pain. Highly recommended!"</p>
        <div class="client-info">
          <h4>John Reyes</h4>
          <p>Pampanga</p>
        </div>
      </div>
      <div class="testimonial-card">
        <p>"The massage was incredible! I felt rejuvenated and relaxed."</p>
        <div class="client-info">
          <h4>Anna Lee</h4>
          <p>Subic</p>
        </div>
      </div>
    </div>
  </div>
</section>
@include('partials.login')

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
    <a href="/" style="text-decoration: none; display: inline-block; margin-top: 12px;">
      <button style="background: #178a4c; color: #fff; border: none; border-radius: 24px; padding: 12px 38px; font-size: 1.1rem; font-weight: 600; box-shadow: 0 2px 8px rgba(23,138,76,0.12); cursor: pointer;">
        Book An Appointment
      </button>
    </a>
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
            <li style="margin-bottom: 8px;"><a href="/" style="color: #fff; text-decoration: none;">Home</a></li>
            <li style="margin-bottom: 8px;"><a href="/aboutus" style="color: #fff; text-decoration: none;">About Us</a></li>
            <li style="margin-bottom: 8px;"><a href="/whyus" style="color: #fff; text-decoration: none;">Why Us</a></li>
            <li style="margin-bottom: 8px;"><a href="/service" style="color: #fff; text-decoration: none;">Services</a></li>
            <li style="margin-bottom: 8px;"><a href="/branches" style="color: #fff; text-decoration: none;">Branches</a></li>
          </ul>
        </div>
        <div>
          <h4 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 18px;">Help</h4>
          <ul style="list-style: none; padding: 0; margin: 0;">
            <li style="margin-bottom: 8px;"><a href="/privacy-policy" style="color: #fff; text-decoration: none;">Privacy Policy</a></li>
            <li style="margin-bottom: 8px;"><a href="/terms-conditions" style="color: #fff; text-decoration: none;">Terms and Conditions</a></li>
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
            <a href="#" style="color: #fff; font-size: 1.3rem;"><i class="fab fa-telegram"></i></a>
            <a href="#" style="color: #fff; font-size: 1.3rem;"><i class="fab fa-viber"></i></a>
            <a href="#" style="color: #fff; font-size: 1.3rem;"><i class="fab fa-whatsapp"></i></a>
            <a href="#" style="color: #fff; font-size: 1.3rem;"><i class="fab fa-instagram"></i></a>
          </div>
        </div>
      </div>
    </div>
    <div style="border-top: 1px solid #fff; margin-top: 38px; padding: 18px 0 0 0; text-align: center; font-size: 1rem;">
      Copyright &copy; 2025. All rights reserved.
    </div>
  </footer>

@include('partials.auth-notice')
<script src="{{ asset('js/script.js') }}"></script>
<script src="{{ asset('js/login.js') }}"></script>