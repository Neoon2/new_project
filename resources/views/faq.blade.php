<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Frequently Asked Questions - J4win Massage</title>
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <link rel="stylesheet" href="{{ asset('css/login.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="icon" type="image/png" href="{{ asset('images/icon-logo/icon-j4win.png') }}">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Playwrite+AU+SA:wght@100..400&display=swap');
    
    /* FAQ Specific Styles */
    .faq-hero {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      padding: 80px 0 60px 0;
      text-align: center;
      color: white;
    }
    
    .faq-hero h1 {
      font-size: 2.5rem;
      font-weight: 700;
      margin-bottom: 12px;
      letter-spacing: 1px;
    }
    
    .faq-hero p {
      font-size: 1.1rem;
      opacity: 0.9;
      margin-bottom: 0;
    }
    
    .faq-section {
      background: linear-gradient(90deg, #fdf6ee 0%, #eafaf6 100%);
      padding: 60px 0;
    }
    
    .faq-container {
      max-width: 800px;
      margin: 0 auto;
      padding: 0 20px;
    }
    
    .back-button {
      display: inline-flex;
      align-items: center;
      padding: 12px 24px;
      background: #178a4c;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      transition: all 0.3s ease;
      margin-bottom: 40px;
      font-weight: 500;
    }
    
    .back-button:hover {
      background: #146b3a;
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(23, 138, 76, 0.3);
    }
    
    .back-button i {
      margin-right: 8px;
    }
    
    .faq-card {
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 4px 18px rgba(44,62,80,0.10);
      overflow: hidden;
      margin-bottom: 20px;
    }
    
    .faq-item {
      border-bottom: 1px solid #e5e7eb;
    }
    
    .faq-item:last-child {
      border-bottom: none;
    }
    
    .faq-question {
      padding: 24px;
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
      transition: all 0.3s ease;
      background: #fff;
    }
    
    .faq-question:hover {
      background: #f8fafc;
    }
    
    .faq-question h3 {
      margin: 0;
      font-size: 1.1rem;
      font-weight: 600;
      color: #178a4c;
      flex: 1;
      padding-right: 20px;
    }
    
    .faq-icon {
      font-size: 1.2rem;
      color: #178a4c;
      transition: transform 0.3s ease;
    }
    
    .faq-answer {
      padding: 0 24px 24px 24px;
      color: #444;
      line-height: 1.6;
      display: none;
      background: #f8fafc;
    }
    
    .faq-answer.active {
      display: block;
    }
    
    .faq-icon.rotated {
      transform: rotate(180deg);
    }
    
    .no-faqs {
      text-align: center;
      padding: 60px 40px;
      color: #6b7280;
    }
    
    .no-faqs i {
      font-size: 4rem;
      margin-bottom: 24px;
      opacity: 0.5;
      color: #178a4c;
    }
    
    .no-faqs h3 {
      color: #178a4c;
      font-size: 1.5rem;
      font-weight: 600;
      margin-bottom: 12px;
    }
    
    .no-faqs p {
      font-size: 1.1rem;
      margin-bottom: 0;
    }
    
    /* Modal Close Button Styles */
    .close-btn {
      position: absolute;
      top: 15px;
      right: 15px;
      background: #999;
      color: white;
      border: none;
      border-radius: 50%;
      width: 30px;
      height: 30px;
      font-size: 18px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background-color 0.3s ease;
    }
    
    .close-btn:hover {
      background: #666;
    }
  </style>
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
        <div style="margin-left: 20px;">
          <button href="#login" class="login-signup-btn" id="loginBtn" style="background: #178a4c; color: #fff; border: none; border-radius: 8px; padding: 8px 16px; font-size: 14px; font-weight: 500; cursor: pointer; transition: all 0.3s ease;">
            Log in / Sign up
          </button>
        </div>
      </div>
    </div>
  </nav>

  <!-- FAQ Hero Section -->
  <section class="faq-hero">
    <div class="container">
      <h1>Frequently Asked Questions</h1>
      <p>Find answers to common questions about our massage services</p>
    </div>
  </section>

  <!-- FAQ Content Section -->
  <section class="faq-section">
    <div class="faq-container">
      <a href="{{ route('homepage') }}" class="back-button">
        <i class="fas fa-arrow-left"></i>
        Back to Home
      </a>
      
      @if($faqs->count() > 0)
        <div class="faq-card">
          @foreach($faqs as $faq)
            <div class="faq-item">
              <div class="faq-question" onclick="toggleFaq(this)">
                <h3>{{ $faq->question }}</h3>
                <i class="fas fa-chevron-down faq-icon"></i>
              </div>
              <div class="faq-answer">
                {!! nl2br(e($faq->answer)) !!}
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div class="faq-card">
          <div class="no-faqs">
            <i class="fas fa-question-circle"></i>
            <h3>No FAQs Available</h3>
            <p>There are currently no frequently asked questions available. Please check back later or contact us for assistance.</p>
          </div>
        </div>
      @endif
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

  <script>
    function toggleFaq(element) {
      const answer = element.nextElementSibling;
      const icon = element.querySelector('.faq-icon');
      
      // Close all other FAQs
      document.querySelectorAll('.faq-answer').forEach(item => {
        if (item !== answer) {
          item.classList.remove('active');
        }
      });
      
      document.querySelectorAll('.faq-icon').forEach(item => {
        if (item !== icon) {
          item.classList.remove('rotated');
        }
      });
      
      // Toggle current FAQ
      answer.classList.toggle('active');
      icon.classList.toggle('rotated');
    }
  </script>

  <script src="{{ url('js/script.js') }}"></script>
  <script src="{{ url('js/chatbot.js') }}"></script>

  <!-- Include Authentication Notice Modal -->
  @include('partials.auth-notice')

</body>
</html>
