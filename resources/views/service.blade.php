<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>J4win Massage</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/services.css') }}">
  <link rel="icon" type="image/png" href="{{ asset('images/icon-logo/icon-j4win.png') }}">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap');
  </style>
  <!-- Add this after your main CSS -->
  <link rel="stylesheet" href="{{ asset('css/login.css') }}">
  <link rel="stylesheet" href="{{ asset('css/appointment.css') }}">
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

  <!-- Services Section -->
  <main class="max-w-7xl mx-auto px-4 py-4">
    <!-- Header with adjusted positioning -->
    <div class="bg-[#e67300] rounded-lg p-4 mb-6 mt-16">
      <div class="text-center">
        <h1 class="text-white text-2xl font-semibold mb-2">SERVICES OFFER!</h1>
      </div>
    </div>
    <div class="services-grid">
      <!-- Service Card 1 -->
      <article class="service-card">
        <img src="{{ asset('services/Swedish.png') }}" alt="SWEDISH MASSAGE" class="service-image">
        <h3 class="service-title">SWEDISH MASSAGE</h3>
        <p class="service-description">
          Relaxing massage therapy using long strokes and kneading to reduce tension,
          improve circulation and promote overall wellness.
        </p>
        <button class="book-service-btn" data-service="swedish">Book Now</button>
      </article>
      <!-- Service Card 2 -->
      <article class="service-card">
        <img src="{{ asset('services/Shiatsu.png') }}" alt="SHIATSU MASSAGE" class="service-image">
        <h3 class="service-title">SHIATSU MASSAGE</h3>
        <p class="service-description">
          Soothing massage using heated stones to melt away tension and enhance relaxation.
          Ideal for stress relief and muscle relaxation.
        </p>
        <button class="book-service-btn">Book Now</button>
      </article>
      <!-- Service Card 3 -->
      <article class="service-card">
        <img src="{{ asset('services/Thai.png') }}" alt="THAI MASSAGE" class="service-image">
        <h3 class="service-title">THAI MASSAGE</h3>
        <p class="service-description">
          Therapeutic massage targeting deeper muscle layers to release chronic tension
          and muscle knots.
        </p>
        <button class="book-service-btn">Book Now</button>
      </article>
      <!-- Service Card 4 -->
      <article class="service-card">
        <img src="{{ asset('services/Combination.png') }}" alt="THAI COMBINATION MASSAGE" class="service-image">
        <h3 class="service-title">THAI COMBINATION MASSAGE</h3>
        <p class="service-description">
          Relaxing massage combined with essential oils to enhance relaxation and
          emotional well-being.
        </p>
        <button class="book-service-btn">Book Now</button>
      </article>
      <!-- Service Card 5 -->
      <article class="service-card">
        <img src="{{ asset('services/Signature.png') }}" alt="J4WIN SIGNATURE MASSAGE" class="service-image">
        <h3 class="service-title">J4WIN SIGNATURE MASSAGE</h3>
        <p class="service-description">
          Foot massage therapy focusing on pressure points to promote relaxation and
          balance throughout the body.
        </p>
        <button class="book-service-btn">Book Now</button>
      </article>
      <!-- Service Card 6 -->
      <article class="service-card">
        <img src="{{ asset ('services/couple-massage.jpg') }}" alt="COUPLE MASSAGE" class="service-image">
        <h3 class="service-title">COUPLE MASSAGE</h3>
        <p class="service-description">
          Enjoy a relaxing massage experience together with your partner in a serene
          environment.
        </p>
        <button class="book-service-btn">Book Now</button>
      </article>
      <!-- Service Card 7 -->
      <article class="service-card">
        <img src="{{ asset ('services/Pre-Natal.png') }}" alt="PRE-NATAL MASSAGE" class="service-image">
        <h3 class="service-title">PRE-NATAL MASSAGE</h3>
        <p class="service-description">
          Specialized massage for athletes to enhance performance, prevent injuries, and
          aid recovery.
        </p>
        <button onclick="openAppointmentModal()" class="book-service-btn">Book Now</button>
      </article>
    </div>
    </section>

    <!-- Another Services Section -->
    <div class="bg-[#e67300] rounded-lg p-4 mb-6 mt-16">
      <div class="text-center">
        <h1 class="text-white text-2xl font-semibold mb-2">ANOTHER SERVICES!</h1>
      </div>
    </div>
    <div class="services-grid">
      <!-- Service Card 1 -->
      <article class="service-card">
        <img src="{{ asset ('other-service/earwax.jpg') }}" alt="EARWAX CANDLING" class="service-image">
        <h3 class="service-title">EARWAX CANDLING</h3>
      </article>
      <!-- Service Card 2 -->
      <article class="service-card">
        <img src="{{ asset ('other-service/Ventosa.jpg') }}" alt="VENTOSA" class="service-image">
        <h3 class="service-title">VENTOSA</h3>
      </article>
      <!-- Service Card 3 -->
      <article class="service-card">
        <img src="{{ asset ('other-service/Bodyscrub.jpg') }}" alt="BODY SCRUB W/ BODY WASH" class="service-image">
        <h3 class="service-title">BODY SCRUB W/ BODY WASH</h3>
      </article>
      <!-- Service Card 4 -->
      <article class="service-card">
        <img src="{{ asset ('other-service/HotStone.jpg') }}" alt="HOT STONES" class="service-image">
        <h3 class="service-title">HOT STONES</h3>
      </article>
      <!-- Service Card 5 -->
      <article class="service-card">
        <img src="{{ asset ('other-service/dagdagay.jpg') }}" alt="FOOT REFLEXOLOGY" class="service-image">
        <h3 class="service-title">FOOT REFLEXOLOGY</h3>
      </article>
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
                <input type="number" min="1" required>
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

      <!-- Appointment Booking Modal -->
      <div id="appointmentModal" class="modal">
        <div class="modal-content appointment-modal">
          <span class="close-modal" onclick="closeModal('appointmentModal')">&times;</span>
          <h2>Book Appointment</h2>
          <form id="appointmentForm">
            <div class="service-info">
              <img src="images/icon-logo/IconLogo.png" alt="JAMIN Logo" class="modal-logo">
              <h3 id="selectedServiceName"></h3>
              <p id="selectedServicePrice" class="service-price"></p>
            </div>

            <div class="form-group">
              <label for="branch">Select Branch</label>
              <select id="branch" required>
                <option value="">Choose a branch</option>
                <option value="san-fernando">San Fernando, Pampanga</option>
                <option value="angeles">Angeles City, Pampanga</option>
              </select>
            </div>

            <div class="form-group">
              <label for="therapist">Select Therapist</label>
              <select id="therapist" required disabled>
                <option value="">Select branch first</option>
              </select>
            </div>

            <div class="form-group">
              <label for="appointmentDate">Select Date</label>
              <input type="date" id="appointmentDate" required min="">
            </div>

            <div class="form-group">
              <label for="appointmentTime">Select Time</label>
              <select id="appointmentTime" required>
                <option value="">Choose a time</option>
                <option value="10:00">10:00 AM</option>
                <option value="11:00">11:00 AM</option>
                <option value="13:00">1:00 PM</option>
                <option value="14:00">2:00 PM</option>
                <option value="15:00">3:00 PM</option>
                <option value="16:00">4:00 PM</option>
                <option value="17:00">5:00 PM</option>
                <option value="18:00">6:00 PM</option>
              </select>
            </div>

            <div class="form-group">
              <label for="notes">Special Notes (Optional)</label>
              <textarea id="notes" rows="3" placeholder="Any special requests or notes"></textarea>
            </div>

            <button type="submit" class="modal-btn">Confirm Booking</button>
          </form>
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
      Copyright &copy; 2025. All rights reserved.
    </div>
  </footer>
  </body>
</html>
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

<script src="{{ url('js/chatbot.js') }}"></script>
<script src="{{ asset('js/script.js') }}"></script>
<script src="{{ asset('js/login.js') }}"></script>
<script src="{{ asset('js/appointment.js') }}"></script>
<script src="{{ asset('js/nav.js') }}"></script>
<script>
  // Service data
  const services = {
    'swedish': {
      name: 'Swedish Massage',
      price: '₱1,000',
      duration: '1 hour'
    },
    'deep-tissue': {
      name: 'Deep Tissue Massage',
      price: '₱1,200',
      duration: '1 hour'
    },
    // Add more services as needed
  };

  // Therapist data
  const therapists = {
    'san-fernando': [{
        id: 1,
        name: 'MS. AYA'
      },
      {
        id: 2,
        name: 'MS. SNOW'
      }
    ],
    'angeles': [{
        id: 3,
        name: 'MS. HEART'
      },
      {
        id: 4,
        name: 'MS. SHAINE'
      },
      {
        id: 5,
        name: 'MS. KAYCEE'
      }
    ]
  };

  // Update your service cards to include onclick handler
  document.querySelectorAll('.book-service-btn').forEach(button => {
    button.onclick = function() {
      const serviceId = this.getAttribute('data-service');
      openBookingModal(serviceId);
    };
  });

  function openBookingModal(serviceId) {
    const service = services[serviceId];
    if (!service) return;

    // Check if user is logged in
    if (!checkUserLogin()) {
      alert('Please login to book an appointment');
      return;
    }

    // Update modal with service details
    document.getElementById('selectedServiceName').textContent = service.name;
    document.getElementById('selectedServicePrice').textContent = service.price;

    // Set minimum date to today
    const dateInput = document.getElementById('appointmentDate');
    const today = new Date().toISOString().split('T')[0];
    dateInput.min = today;

    // Show modal
    document.getElementById('appointmentModal').style.display = 'block';
  }

  // Handle branch selection
  document.getElementById('branch').addEventListener('change', function(e) {
    const therapistSelect = document.getElementById('therapist');
    const selectedBranch = e.target.value;

    if (selectedBranch) {
      therapistSelect.disabled = false;
      therapistSelect.innerHTML = '<option value="">Select a therapist</option>' +
        therapists[selectedBranch]
        .map(t => `<option value="${t.id}">${t.name}</option>`)
        .join('');
    } else {
      therapistSelect.disabled = true;
      therapistSelect.innerHTML = '<option value="">Select branch first</option>';
    }
  });

  // Handle form submission
  document.getElementById('appointmentForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = {
      branch: document.getElementById('branch').value,
      therapist: document.getElementById('therapist').value,
      date: document.getElementById('appointmentDate').value,
      time: document.getElementById('appointmentTime').value,
      notes: document.getElementById('notes').value
    };

    // Here you would typically send the data to your server
    console.log('Booking details:', formData);
    alert('Booking successful! We will confirm your appointment shortly.');
    closeModal('appointmentModal');
  });

  // Helper functions
  function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
  }

  function checkUserLogin() {
    // Implement your login check logic here
    return true; // For testing purposes
  }

  // Close modal when clicking outside
  window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
      event.target.style.display = 'none';
    }
  }
</script>
<style>
  /* Modal Styles */
  .modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 1001;
    /* Add these for perfect centering */
    display: none;
    justify-content: center;
    align-items: center;
  }

  .modal-content {
    background: white;
    max-width: 500px;
    width: 90%;
    /* Remove margin and adjust padding */
    padding: 2rem;
    border-radius: 12px;
    position: relative;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    /* Add animation */
    animation: modalFade 0.3s ease-in-out;
  }

  /* Animation keyframes */
  @keyframes modalFade {
    from {
      opacity: 0;
      transform: translateY(-20px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  /* Update modal show/hide functionality */
  .modal.show {
    display: flex;
  }

  /* Adjust content for better spacing */
  .service-info {
    text-align: center;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #eee;
  }

  .modal-logo {
    width: 80px;
    margin-bottom: 1rem;
  }

  /* Mobile responsiveness */
  @media (max-width: 768px) {
    .modal-content {
      width: 95%;
      padding: 1.5rem;
      margin: 1rem;
    }
  }

  /* Additional styles for better visual hierarchy */
  .modal-content h2 {
    margin-bottom: 1.5rem;
    color: #333;
    font-size: 1.5rem;
    text-align: center;
  }

  .close-modal {
    position: absolute;
    right: 1.5rem;
    top: 1rem;
    font-size: 24px;
    color: #666;
    cursor: pointer;
    transition: color 0.2s;
  }

  .close-modal:hover {
    color: #f4811e;
  }

  /* Prevent body scroll when modal is open */
  body.modal-open {
    overflow: hidden;
  }
</style>

<!-- Include Appointment Modal -->
@include('partials.appointment-modal')

<!-- Include Booking Summary Modal -->
@include('partials.booking-summary')

@include('partials.auth-notice')