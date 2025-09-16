<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Therapist List</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="{{ asset('images/icon-logo/icon-j4win.png') }}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
  <!-- Add this after your main CSS -->
  <link rel="stylesheet" href="{{ asset('css/appointment.css') }}">
  <link rel="stylesheet" href="{{ asset('css/login.css') }}">
  <style>
    .therapist-container {
      max-width: 1300px;
      margin: 0 auto;
      padding: 60px;
      margin-top: 4rem;
    }

    .area-header {
      background: #f4811e;
      color: rgba(255, 255, 255, 1);
      padding: 15px 20px;
      border-radius: 8px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1rem;
      font-weight: 600;
    }

    .area-select {
      padding: 8px 12px;
      border-radius: 4px;
      border: none;
      min-width: 150px;
      font-size: 14px;
    }

    .therapist-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 20px;
    }

                .therapist-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #f4811e, #e67300);
    }

    .therapist-card {
      background: white;
      border-radius: 20px;
      padding: 24px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
      border: 2px solid transparent;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      min-height: 320px;
    }

        .therapist-name {
      font-size: 22px;
      font-weight: 700;
      text-align: center;
      margin-bottom: 16px;
      color: #2c3e50;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }


    .specialty-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-bottom: 15px;
    }

        .tag {
      background: linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%);
      color: #f4811e;
      padding: 6px 14px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 500;
      border: 1px solid rgba(244, 129, 30, 0.2);
    }

        .info-group {
      display: flex;
      justify-content: space-between;
      margin-bottom: 12px;
      font-size: 14px;
      color: #2c3e50;
    }
    
    .info-group span:first-child {
      font-weight: 500;
      color: #2c3e50;
    }
    
    .info-group span:last-child {
      font-weight: 500;
      color: #f4811e;
    }

            .book-btn {
      display: block;
      margin-top: auto;
      margin-left: auto;
      margin-right: auto;
      width: 80%;
      background: linear-gradient(135deg, #f4811e 0%, #e67300 100%);
      color: white;
      border: none;
      padding: 14px 20px;
      border-radius: 25px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      font-size: 13px;
      box-shadow: 0 4px 15px rgba(244, 129, 30, 0.3);
    }

        .book-btn:hover {
      background: linear-gradient(135deg, #e67300 0%, #d66300 100%);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(244, 129, 30, 0.4);
    }

        .therapist-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
      border-color: rgba(244, 129, 30, 0.2);
    }

    .therapist-card h3 {
      font-size: 20px;
      margin-bottom: 0px;
    }


    .therapist-card .specialty-tags {
      margin-bottom: 15px;
    }

    .therapist-card     .tag {
      background: linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%);
      color: #f4811e;
      padding: 6px 14px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 500;
      border: 1px solid rgba(244, 129, 30, 0.2);
    }

    .therapist-card     .info-group {
      display: flex;
      justify-content: space-between;
      margin-bottom: 12px;
      font-size: 14px;
      color: #2c3e50;
    }
    
    .info-group span:first-child {
      font-weight: 500;
      color: #2c3e50;
    }
    
    .info-group span:last-child {
      font-weight: 500;
      color: #f4811e;
    }

    .therapist-card         .book-btn {
      display: block;
      margin-top: auto;
      margin-left: auto;
      margin-right: auto;
      width: 80%;
      background: linear-gradient(135deg, #f4811e 0%, #e67300 100%);
      color: white;
      border: none;
      padding: 14px 20px;
      border-radius: 25px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      font-size: 13px;
      box-shadow: 0 4px 15px rgba(244, 129, 30, 0.3);
    }

    .therapist-card     .book-btn:hover {
      background: linear-gradient(135deg, #e67300 0%, #d66300 100%);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(244, 129, 30, 0.4);
    }

    .therapist-card .book-btn:active {
      transform: scale(0.95);
    }

    .therapist-card .book-btn:focus {
      outline: none;
      box-shadow: 0 0 0 2px rgba(244, 129, 30, 0.5);
    }


    .therapist-card .specialty-tags {
      font-size: 14px;
      color: #555;
    }

    .area-dropdown {
      position: relative;
      display: inline-block;
    }

    .area-select-btn {
      background: #e67300;
      border: none;
      padding: 8px 16px;
      border-radius: 4px;
      font-size: 14px;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .area-select-btn::after {
      content: '';
      border: solid #333;
      border-width: 0 2px 2px 0;
      display: inline-block;
      padding: 3px;
      transform: rotate(45deg);
    }

    .dropdown-content {
      display: none;
      position: absolute;
      background-color: white;
      min-width: 160px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      border-radius: 4px;
      z-index: 1;
      top: 100%;
      right: 0;
      margin-top: 4px;
    }

    .dropdown-content a {
      color: #333;
      padding: 12px 16px;
      text-decoration: none;
      display: block;
      cursor: pointer;
    }

    .dropdown-content a:hover {
      background-color: #f1ba8a;
    }

    .show {
      display: block;
    }

    .info-message {
      background-color: #fff3e0;
      padding: 10px;
      border-radius: 4px;
      margin-bottom: 1rem;
      font-size: 14px;
    }
  </style>
</head>

<body>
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
  <div class="therapist-container">
    <div class="area-header">
      <h2>SAN RAFAEL & BALIUAG</h2>
    </div>
    <div class="mx-7 mt-4 mb-2">
      <a href="javascript:history.back()" class="px-4 py-2 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-sm flex items-center space-x-2 shadow-md transition-all duration-200 w-fit">
        <i class="fas fa-arrow-left"></i>
        <span>Go Back</span>
      </a>
    </div>
    <div class="therapist-grid" id="therapistGrid"></div>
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
    <div style="border-top: 1px solid #fff; margin-top: 38px; padding: 10px; text-align: center; font-size: 1rem;">
      Copyright &copy; 2025. All rights reserved.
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
</body>

</html>

  <script src="{{ url('js/chatbot.js') }}"></script>
  <!-- Include Authentication Notice Modal -->
  @include('partials.auth-notice')
  @include('partials.login')
  @include('partials.session-message')
  <script src="{{ asset('js/login.js') }}"></script>
  <script>
    const therapistData = {
      'sanrafael-baliuag': [{
          name: 'MS. BIANCA',
          specialties: ['Swedish Massage', 'Hot Stone Therapy', 'J4win Signature Massage'],
          experience: '5 YRS',
          branch: 'SAN RAFAEL, BULACAN'
        },
        {
          name: 'MS. LOVELY',
          specialties: ['Shiatsu Massage', 'Aromatherapy', 'Body Scrub', 'J4win Signature Massage'],
          experience: '4 YRS',
          branch: 'SAN RAFAEL, BULACAN'
        },
        {
          name: 'MS. SHIELA',
          specialties: ['Deep Tissue', 'Thai Massage', 'Combination Massage', 'Body Scrub'],
          experience: '3 YRS',
          branch: 'SAN RAFAEL, BULACAN'
        },
        {
          name: 'MS. SOFIA',
          specialties: ['Swedish Massage', 'Ventosa', 'Reflexology', 'J4win Signature Massage'],
          experience: '6 YRS',
          branch: 'SAN RAFAEL, BULACAN'
        },
        {
          name: 'MS. MARY',
          specialties: ['Swedish Massage', 'Deep Tissue', 'Combination Massage', 'Thai Massage'],
          experience: '4 YRS',
          branch: 'SAN RAFAEL, BULACAN'
        },
        {
          name: 'MS. ANDREA',
          specialties: ['Shiatsu Massage', 'Hot Stone Therapy', 'Body Scrub', 'J4win Signature Massage'],
          experience: '5 YRS',
          branch: 'SAN RAFAEL, BULACAN'
        },
        {
          name: 'MR. JOHN',
          specialties: ['Deep Tissue', 'Sports Massage', 'Thai Massage'],
          experience: '7 YRS',
          branch: 'SAN RAFAEL, BULACAN'
        },

        {
          name: 'MR. MARK',
          specialties: ['Swedish Massage', 'Reflexology', 'Hot Stone Therapy'],
          experience: '6 YRS',
          branch: 'SAN RAFAEL, BULACAN'
        },
        {
          name: 'MR. LEO',
          specialties: ['Shiatsu Massage', 'Combination Massage', 'Body Scrub'],
          experience: '5 YRS',
          branch: 'SAN RAFAEL, BULACAN'
        },
        {
          name: 'MR. JAMES',
          specialties: ['Aromatherapy', 'Ventosa', 'J4win Signature Massage'],
          experience: '8 YRS',
          branch: 'SAN RAFAEL, BULACAN'
        }
      ]
    };

    document.addEventListener('DOMContentLoaded', () => {
      updateTherapistList('sanrafael-baliuag');
    });

    function createTherapistCard(therapist) {
      const specialtiesTags = therapist.specialties
        .map(specialty => `<span class="tag">${specialty}</span>`)
        .join('');

      return `
          <div class="therapist-card" data-id="${therapist.id}">
            <h3 class="therapist-name">${therapist.name}</h3>
            <div class="specialty-tags">
              ${specialtiesTags}
            </div>
            <div class="info-group">
              <span>Experience</span>
              <span>${therapist.experience}</span>
            </div>
            <div class="info-group">
              <span>Branches</span>
              <span>${therapist.branch}</span>
            </div>
            <button class="book-btn" onclick="handleBooking(${therapist.id})">
              BOOK NOW
            </button>
          </div>
        `;
    }

    function handleBooking(therapistName) {
      // Add your booking logic here
      console.log(`Booking appointment with ${therapistName}`);
    }

    function updateTherapistList(area) {
      const grid = document.getElementById('therapistGrid');
      const therapists = therapistData[area] || [];
      grid.innerHTML = therapists.map(createTherapistCard).join('');
    }

    document.addEventListener('DOMContentLoaded', () => {
      const areaButton = document.getElementById('areaButton');
      const areaDropdown = document.getElementById('areaDropdown');
      const selectedArea = document.getElementById('selectedArea');

      // Toggle dropdown
      areaButton.addEventListener('click', () => {
        areaDropdown.classList.toggle('show');
      });

      // Handle dropdown item selection
      areaDropdown.addEventListener('click', (e) => {
        if (e.target.tagName === 'A') {
          const value = e.target.getAttribute('data-value');
          const text = e.target.textContent;

          selectedArea.textContent = text;
          areaDropdown.classList.remove('show');
          updateTherapistList(value);
        }
      });

      // Close dropdown when clicking outside
      window.addEventListener('click', (e) => {
        if (!e.target.matches('.area-select-btn') && !e.target.matches('.area-select-btn *')) {
          areaDropdown.classList.remove('show');
        }
      });

      // Initialize with default area
      updateTherapistList('sanrafael-baliuag');
    });

    function createTherapistCard(therapist) {
      const specialtiesTags = therapist.specialties
        .map(specialty => `<span class="tag">${specialty}</span>`)
        .join('');

      return `
                <div class="therapist-card" data-id="${therapist.id}">
                    <h3 class="therapist-name">${therapist.name}</h3>
                    <div class="specialty-tags">
                        ${specialtiesTags}
                    </div>
                    <div class="info-group">
                        <span>Experience</span>
                        <span>${therapist.experience}</span>
                    </div>
                    <div class="info-group">
                        <span>Branches</span>
                        <span>${therapist.branch}</span>
                    </div>
                    <button class="book-btn" onclick="handleBooking(${therapist.id})">
                        BOOK NOW
                    </button>
                </div>
            `;
    }

    function handleBooking(therapistName) {
      // Add your booking logic here
      console.log(`Booking appointment with ${therapistName}`);
    }

    function updateTherapistList(area) {
      const grid = document.getElementById('therapistGrid');
      const therapists = therapistData[area] || [];
      grid.innerHTML = therapists.map(createTherapistCard).join('');
    }

    document.addEventListener('DOMContentLoaded', function() {
      // Get selected therapist data
      const therapistData = JSON.parse(sessionStorage.getItem('selectedTherapist'));

      if (therapistData) {
        // Pre-fill therapist information in the appointment form
        document.getElementById('therapist-name').textContent = therapistData.name;
        // Add more form pre-fill logic as needed
      }
    });
  </script>
</body>

</html>