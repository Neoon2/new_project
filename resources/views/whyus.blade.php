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
  <style>
    :root {
      --primary-color: #67a980;
      --secondary-color: #e5a853;
    }

    body {
      font-family: 'Poppins', sans-serif;
    }
  </style>
  <!-- Add this CSS file -->
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
  <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body>
  <!-- Replace existing header with this -->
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

  @include('partials.login')

  <!-- Verification Code Container -->
  @if (session('otp_pending'))
  <div id="verificationModal" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; display: flex; align-items: center; justify-content: center;">
    <div style="background: #fff; border-radius: 12px; padding: 30px; width: 400px; max-width: 90%; box-shadow: 0 10px 30px rgba(0,0,0,0.3); position: relative;">
      <button onclick="document.getElementById('verificationModal').style.display='none'" style="position: absolute; top: 15px; right: 20px; background: none; border: none; font-size: 24px; color: #999; cursor: pointer;">&times;</button>
      
      <div style="text-align: center; margin-bottom: 25px;">
        <h2 style="color: #333; font-size: 24px; font-weight: 600; margin: 0;">VERIFY CODE</h2>
      </div>
      
      <form action="{{ route('login.otp.verify') }}" method="POST">
        @csrf
        <div style="margin-bottom: 20px;">
          <input type="text" name="otp" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" placeholder="289834" required 
                 style="width: 100%; padding: 15px; font-size: 18px; text-align: center; border: 2px solid #ddd; border-radius: 8px; letter-spacing: 3px; font-weight: 500;">
        </div>
        
        <button type="submit" style="width: 100%; background: #f4811e; color: #fff; border: none; border-radius: 8px; padding: 15px; font-size: 16px; font-weight: 600; cursor: pointer; margin-bottom: 15px;">
          Verify
        </button>
      </form>
      
      <div style="text-align: center;">
        <form action="{{ route('login.otp.resend') }}" method="POST" style="display: inline;">
          @csrf
          <button type="submit" style="background: none; border: none; color: #1f7aec; font-size: 14px; cursor: pointer; text-decoration: underline;">
            Resend code
          </button>
        </form>
      </div>
    </div>
  </div>
  @endif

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

  <script src="{{ asset('js/login.js') }}"></script>
  <script src="{{ url('js/chatbot.js') }}"></script>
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

@include('partials.auth-notice')

</body>

</html>