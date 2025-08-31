<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>J4win Massage</title>
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="icon" type="image/png" href="{{ asset('images/icon-logo/icon-j4win.png') }}">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Playwrite+AU+SA:wght@100..400&display=swap');
  </style>
  <!-- Add this after your main CSS -->
  <link rel="stylesheet" href="{{ asset('css/appointment.css') }}">
</head>

<body>
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: #dad7b8;

    }

    /* Hero Section */
    .hero-section {
      position: relative;
      min-height: 480px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 60px 40px 0 40px;
      background: linear-gradient(120deg, #fffbe6 0%, #e6fff7 100%);
      overflow: hidden;
    }

    .hero-content {
      max-width: 500px;
      z-index: 2;
    }

    .hero-content h1 {
      font-size: 2.7rem;
      font-weight: 550;
      margin-top: 2.5rem;
      color: #222;
    }

    .hero-content h1 .brand {
      color: #f4811e;
    }

    .hero-content h1 .brand2 {
      color: #1cc49b;
    }

    .hero-content p {
      color: #444;
      font-size: 1.5rem;
      margin-bottom: 32px;
      line-height: 1.6;
    }

    .hero-buttons {
      display: flex;
      gap: 16px;
    }

    .hero-buttons .btn {
      padding: 12px 28px;
      border: none;
      border-radius: 50px;
      font-size: 1rem;
      font-weight: 250;
      cursor: pointer;
      transition: background 0.2s, color 0.2s;
    }

    .hero-buttons .btn-primary {
      background: #f4811e;
      color: #fff;
    }

    .hero-buttons .btn-primary:hover {
      background: #d96c00;
    }

    .hero-buttons .btn-outline {
      background: #fff;
      color: #1cc49b;
      border: 2px solid #1cc49b;
    }

    .hero-buttons .btn-outline:hover {
      background: #1cc49b;
      color: #fff;
    }

    .hero-image {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: flex-end;
      z-index: 2;
    }

    .hero-image img {
      max-width: 500px;
      width: 100%;
      height: auto;
      filter: drop-shadow(0 8px 32px rgba(244, 129, 30, 0.10));
    }

    /* Decorative Circles */
    .circle {
      position: absolute;
      border-radius: 50%;
      opacity: 0.18;
      z-index: 1;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
    }

    .circle1 {
      width: 90px;
      height: 90px;
      background: #1cc49b;
      left: 60px;
      top: 80px;
    }

    .circle2 {
      width: 60px;
      height: 60px;
      background: #f4811e;
      right: 120px;
      top: 60px;
    }

    .circle3 {
      width: 110px;
      height: 110px;
      background: #1cc49b;
      right: 60px;
      bottom: 60px;
    }

    .circle4 {
      width: 60px;
      height: 60px;
      background: #f4811e;
      left: 120px;
      bottom: 40px;
    }

    /* Wavy Bottom */
    .wavy-bottom {
      position: absolute;
      left: 0;
      right: 0;
      bottom: 0;
      width: 100%;
      height: 50px;
      z-index: 2;
      fill: #b4e7aa88;
      list-style: none;
    }

    /* Responsive */
    @media (max-width: 900px) {
      .hero-section {
        flex-direction: column;
        align-items: flex-start;
        padding: 40px 20px 0 20px;
      }

      .hero-content {
        max-width: 100%;
      }

      .hero-image {
        justify-content: center;
        margin-top: 40px;
        width: 100%;
      }
    }

    @media (max-width: 600px) {
      .hero-section {
        padding: 30px 10px 0 10px;
      }

      .hero-content h1 {
        font-size: 1.5rem;
      }

      .hero-image img {
        max-width: 220px;
      }

      .wavy-bottom {
        height: 50px;
      }
    }

    .view-services-btn {
      padding: 5px 25px;
      border: none;
      border-radius: 50px;
      font-size: 1.1rem;
      font-weight: 600;
      cursor: pointer;
      color: #fff;
      background: linear-gradient(90deg, #5eb89c 0%, #e6b98a 100%);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.07);
      transition: background 0.2s, transform 0.2s;
      margin-right: 7rem;
      letter-spacing: 1px;
      height: 52px;
      margin-top: auto;
    }

    .appointment-btn:hover,
    .view-services-btn:hover {
      background: linear-gradient(90deg, #4ca886 0%, #e6a96a 100%);
      transform: translateY(-2px) scale(1.03);
    }

    .about-feature-section {
      width: 100%;
      background: #f9f6f1;
      padding: 60px 0 60px 0;
      display: flex;
      justify-content: center;
    }

    .about-feature-container {
      display: flex;
      align-items: center;
      justify-content: center;
      max-width: 950px;
      width: 100%;
      background: #fdf7ef;
      border-radius: 18px;
      box-shadow: 0 4px 24px rgba(0, 0, 0, 0.07);
      padding: 40px 32px;
      gap: 40px;
    }

    .about-feature-text {
      flex: 1.2;
      font-size: 1.1rem;
      color: #333;
      line-height: 1.7;
      letter-spacing: 0.01em;
      font-family: 'Poppins', serif;
    }

    .about-feature-text h2 {
      font-size: 1.7rem;
      color: #f4811e;
      margin-bottom: 18px;
      font-family: 'Poppins', sans-serif;
      font-weight: 600;
    }

    .about-feature-image {
      flex: 1;
      display: flex;
      justify-content: flex-end;
    }

    .about-feature-image img {
      width: 320px;
      max-width: 100%;
      border-radius: 12px;
      box-shadow: 0 2px 16px rgba(0, 0, 0, 0.10);
      object-fit: cover;
    }

    @media (max-width: 900px) {
      .about-feature-container {
        flex-direction: column;
        padding: 30px 10px;
        gap: 24px;
      }

      .about-feature-image {
        justify-content: center;
      }

      .about-feature-image img {
        width: 90vw;
        max-width: 350px;
      }
    }

    .services-feature-section {
      background: #fdf6ee;
      padding: 60px 0 40px 0;
      width: 100%;
      display: flex;
      justify-content: center;
    }

    .services-feature-container {
      max-width: 1100px;
      margin: 0 auto;
      width: 100%;
      padding: 0 24px;
    }

    .services-feature-container h2 {
      font-size: 2rem;
      font-weight: 700;
      color: #222;
      margin-bottom: 10px;
    }

    .services-feature-desc {
      color: #444;
      font-size: 1.08rem;
      margin-bottom: 32px;
      line-height: 1.6;
    }

    .services-cards-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 24px;
      margin-bottom: 32px;
    }

    .service-card {
      background: linear-gradient(120deg, #f8fffa 0%, #e6fff7 100%);
      border-radius: 12px;
      box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
      padding: 24px 20px 18px 20px;
      display: flex;
      flex-direction: column;
      min-height: 220px;
      border: 1px solid #e0f2ef;
      transition: box-shadow 0.2s;
    }

    .service-card:hover {
      box-shadow: 0 6px 24px rgba(30, 200, 155, 0.10);
    }

    .service-icon {
      font-size: 2rem;
      margin-bottom: 10px;
    }

    .service-title {
      font-size: 1.15rem;
      font-weight: 600;
      color: #222;
      margin-bottom: 6px;
    }

    .service-desc {
      color: #444;
      font-size: 1rem;
      margin-bottom: 18px;
      flex: 1;
    }

    .service-meta {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .service-duration {
      color: #f4811e;
      font-weight: 600;
      font-size: 1rem;
    }

    .service-book-link {
      color: #1cc49b;
      font-weight: 600;
      text-decoration: none;
      transition: color 0.2s;
    }

    .service-book-link:hover {
      color: #f4811e;
      text-decoration: underline;
    }

    .services-feature-footer {
      display: flex;
      justify-content: center;
      margin-top: 10px;
    }

    .view-full-menu-btn {
      background: #f4811e;
      color: #fff;
      padding: 14px 32px;
      border-radius: 8px;
      font-size: 1.08rem;
      font-weight: 600;
      text-decoration: none;
      display: inline-block;
      transition: background 0.2s;
      box-shadow: 0 2px 8px rgba(244, 129, 30, 0.07);
      letter-spacing: 0.5px;
    }

    .view-full-menu-btn:hover {
      background: #d96c00;
      color: #fff;
    }

    @media (max-width: 900px) {
      .services-cards-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
  </head>

  <body>
    <!-- Navigation -->
    <nav class="navbar" style="background: rgba(26, 25, 25, 0.1); backdrop-filter: blur(6px);">
      <div class="container">
        <div class="logo">
          <a href="user-homepage"><img src="{{ asset('images/icon-logo/j4winn.png') }}" alt="J4WIN MASSAGE" class="logo-img" style="width: 250px; height: auto;"></a>
        </div>
        <button class="mobile-menu-btn" aria-label="Toggle menu"><i class="fas fa-bars"></i></button>
        <div class="nav-container">
          <ul class="nav-links">
            <li><a href="user-homepage">Home</a></li>
            <li class="dropdown">
              <a href="#" class="dropdown-toggle">About Us<i class="fas fa-chevron-down"></i></a>
              <ul class="dropdown-menu">
                <li><a href="user-aboutus">About Us</a></li>
                <li><a href="user-whyus">Why Us</a></li>
              </ul>
            </li>
            <li><a href="user-services">Services</a></li>
            <li><a href="user-branches">Branches</a></li>
          </ul>
          <a href="user-profile" class="login-icon" id="userBtn"><i class="fas fa-user"></i></a>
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

    <section class="about-feature-section">
      <div class="about-feature-container">
        <div class="about-feature-text">
          <h2>About Our Service</h2>
          <p>
            <span style="font-family: 'Times New Roman', serif; font-size: 1.2rem; letter-spacing: 2px;"><b>J4WIN MASSAGES</b></span> Service provides professional and personalized massage therapy sessions delivered directly to your home. We cater to clients seeking relaxation, pain relief, and overall wellness in the comfort of their own space. Our team consists of licensed and experienced therapists dedicated to offering high-quality massage treatments tailored to individual needs.
          </p>
        </div>
        <div class="about-feature-image">
          <img src="{{ asset('images/HotStone.jpg') }}" alt="Massage Service" />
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
          <a href="../user-Page/services.html" class="view-full-menu-btn">View Full Service Menu <span>&rarr;</span></a>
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
<!-- Appointment Modal with Tabs -->
<div class="modal appointment-modal" id="appointmentModal">
  <div class="modal-content">
    <button class="close-btn close-modal" id="closeAppointmentModal" aria-label="Close">&times;</button>
    <div class="service-type-tabs">
      <button id="openHomeBtn" class="service-tab active" type="button" data-type="home">Home</button>
      <button id="openHotelBtn" class="service-tab" type="button" data-type="hotel">Hotel</button>
    </div>
    <!-- Home Form -->
    <form class="service-form tab-form" id="homeForm">
      <div class="form-group">
        <label>Date & Time:</label>
        <div class="datetime-group">
          <input type="date" required>
          <input type="time" required>
        </div>
      </div>
      <div class="form-group">
        <label>Contact Number:</label>
        <input type="tel" required>
      </div>
      <div class="form-group">
        <label>Home Address:</label>
        <input type="text" required>
      </div>
      <div class="form-group">
        <label>Landmark:</label>
        <input type="text">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Pax:</label>
          <input type="number" min="1" required>
        </div>
        <div class="form-group">
          <label>Hours:</label>
          <input type="number" min="2" required>
          <p class="note">*Minimum 2 hours</p>
        </div>
      </div>
      <div class="form-group">
        <label>Therapist:</label>
        <select required>
          <option value="">Select Therapist</option>
        </select>
      </div>
      <button type="submit" class="submit-btn">DONE</button>
    </form>
    <!-- Hotel Form -->
    <form class="service-form tab-form" id="hotelForm" style="display:flex;">
      <div class="form-group">
        <label>Date & Time:</label>
        <div class="datetime-group">
          <input type="date" required>
          <input type="time" required>
        </div>
      </div>
      <div class="form-group">
        <label>Contact Number:</label>
        <input type="tel" required>
      </div>
      <div class="form-group">
        <label>Name of Hotel & Room Number:</label>
        <input type="text" required>
      </div>
      <div class="form-group">
        <label>Landmark:</label>
        <input type="text">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Pax:</label>
          <input type="number" min="1" required>
        </div>

        <div class="form-group">
          <label>Hours:</label>
          <input type="number" min="2" required>
          <p class="note">*Minimum 2 hours</p>
        </div>
      </div>
      <div class="form-group">
        <label>Therapist:</label>
        <select required>
          <option value="">Select Therapist</option>
        </select>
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
          <a href="#" style="color: #fff; font-size: 1.3rem;"><i class="fab fa-telegram"></i></a>
          <a href="#" style="color: #fff; font-size: 1.3rem;"><i class="fab fa-facebook"></i></a>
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
<script src="../chatbot.js"></script>
<script src="../appointment.js"></script>