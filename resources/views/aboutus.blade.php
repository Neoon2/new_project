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
  </style>
  <!-- Add this after your main CSS -->
  <link rel="stylesheet" href="{{ asset('css/login.css') }}">
  <link rel="stylesheet" href="{{ asset('css/appointment.css') }}">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body>
  </head>

  <body>
    @include('partials.session-message')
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
          <a href="#login" class="login-icon" id="loginBtn"><i class="fas fa-user"></i></a>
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
          <a href="services.html" class="view-full-menu-btn">View Full Service Menu <span>&rarr;</span></a>
        </div>
      </div>
    </section>
  </body>

</html>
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
<!-- Appointment Modal with Tabs -->
<div class="modal appointment-modal" id="appointmentModal">
  <div class="modal-content">
    <button class="close-btn close-modal" id="closeAppointmentModal" aria-label="Close">&times;</button>
    <div class="service-type-tabs">
      <button id="openHomeBtn" class="service-tab active" type="button" data-type="home">Home</button>
      <button id="openHotelBtn" class="service-tab" type="button" data-type="hotel">Hotel</button>
    </div>
    <!-- Home Form -->
    <form class="service-form tab-form" id="homeForm" action="{{ route('appointment.store.home') }}" method="POST">
      @csrf
      <div class="form-group">
        <label>Date & Time:</label>
        <div class="datetime-group">
          <input type="date" name="date" required>
          <input type="time" name="time" required>
        </div>
      </div>
      <div class="form-group">
        <label>Contact Number:</label>
        <input type="tel" name="contact_number" required>
      </div>
      <div class="form-group">
        <label>Home Address:</label>
        <input type="text" name="home_address" required>
      </div>
      <div class="form-group">
        <label>Landmark: <span style="color: red; font-weight: lighter">*Required</span></label>
        <input type="text" name="landmark" required>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Pax:</label>
          <input type="number" name="pax" min="1" required>
        </div>
        <div class="form-group">
          <label>Hours: *Max 2H</label>
          <input type="number" name="hours" min="2" required>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>branches</label>
          <select name="branch">
            <option value="">Select Branch</option>
            <option value="Pampanga">Pampanga</option>
            <option value="Baliuag">Baliuag</option>
            <option value="La Union">La Union</option>
          </select>
        </div>
        <div class="form-group">
          <label>Therapist:</label>
          <select name="therapist">
            <option value="">Select Therapist</option>
            <option value="Snow">Snow</option>
            <option value="Hanna">Hanna</option>
            <option value="Sky">Sky</option>
          </select>
        </div>
      </div>
      <button type="submit" class="submit-btn">DONE</button>
    </form>
    <!-- Hotel Form -->
    <form class="service-form tab-form" id="hotelForm" style="display:flex;" action="{{ route('appointment.store.hotel') }}" method="POST">
      @csrf
      <div class="form-group">
        <label>Date & Time:</label>
        <div class="datetime-group">
          <input type="date" name="date" required>
          <input type="time" name="time" required>
        </div>
      </div>
      <div class="form-group">
        <label>Contact Number:</label>
        <input type="tel" name="contact_number" required>
      </div>
      <div class="form-group">
        <label>Name of Hotel & Room Number:</label>
        <input type="text" name="hotel_info" required>
      </div>
      <div class="form-group">
        <label>Landmark:</label>
        <input type="text" name="landmark">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Pax:</label>
          <input type="number" name="pax" min="1" required>
        </div>

        <div class="form-group">
          <label>Hours: *Max 2H</label>
          <input type="number" name="hours" min="2" required>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>branches</label>
          <select name="branch">
            <option value="">Select Branch</option>
            <option value="Pampanga">Pampanga</option>
            <option value="Baliuag">Baliuag</option>
            <option value="La Union">La Union</option>
          </select>
        </div>
        <div class="form-group">
          <label>Therapist:</label>
          <select name="therapist">
            <option value="">Select Therapist</option>
            <option value="Snow">Snow</option>
            <option value="Hanna">Hanna</option>
            <option value="Sky">Sky</option>
          </select>
        </div>
      </div>
      <button type="submit" class="submit-btn">DONE</button>
    </form>
  </div>
</div>
<!-- Chatbot Widget Embed -->
<div class="chatbot-toggle" aria-label="Open chat">
  <i class="fas fa-comments"></i>
</div>
<div class="chatbot-widget" role="dialog" aria-modal="true" aria-labelledby="chatbotTitle">
  <div class="chatbot-header">
    <span id="chatbotTitle">Virtual Assistant</span>
    <button class="close-chatbot" aria-label="Close chat">&times;</button>
  </div>
  <div class="chatbot-messages" tabindex="0"></div>
  <div class="chatbot-suggestions">
    <button class="suggestion-btn">What services do you offer?</button>
    <button class="suggestion-btn">How to book?</button>
    <button class="suggestion-btn">Contact info</button>
  </div>
  <div class="chatbot-input">
    <input type="text" placeholder="Type your message..." aria-label="Type your message" />
    <button class="send-btn" aria-label="Send"><i class="fas fa-paper-plane"></i></button>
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
          <li style="margin-bottom: 8px;"><a href="/aboutus" style="color: #fff; text-decoration: none;">About</a></li>
          <li style="margin-bottom: 8px;"><a href="/contact" style="color: #fff; text-decoration: none;">Contact</a></li>
          <li style="margin-bottom: 8px;"><a href="/service" style="color: #fff; text-decoration: none;">Services</a></li>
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
          <a href="#" style="color: #fff; font-size: 1.3rem;"><i class="fab fa-telegram"></i></a>
          <a href="#" style="color: #fff; font-size: 1.3rem;"><i class="fab fa-viber"></i></a>
          <a href="#" style="color: #fff; font-size: 1.3rem;"><i class="fab fa-whatsapp"></i></a>
          <a href="#" style="color: #fff; font-size: 1.3rem;"><i class="fab fa-instagram"></i></a>
        </div>
      </div>
    </div>
  </div>
  <div style="border-top: 1px solid #fff; margin-top: 38px; padding: 18px 0 0 0; text-align: center; font-size: 1rem;">
    Copyright © 2025. All rights reserved.
  </div>
</footer>
@include('partials.login')

<script src="{{ asset('js/login.js') }}"></script>
<script src="{{ asset('js/appointment.js') }}"></script>
<script src="{{ asset('js/chatbot.js') }}"></script>