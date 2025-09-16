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
      margin-top: 2rem;
      min-height: 60vh;
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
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
      grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      gap: 24px;
      padding: 20px 0;
      min-height: 200px;
    }

        .therapist-card {
      background: white;
      border-radius: 16px;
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
    
    .therapist-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #f4811e, #e67300);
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
      border: 1px solid #FFE0B2;
      transition: all 0.2s ease;
    }
    
    .tag:hover {
      background: linear-gradient(135deg, #f4811e 0%, #e67300 100%);
      color: white;
      transform: translateY(-1px);
    }

    .info-group {
      display: flex;
      justify-content: space-between;
      margin-bottom: 12px;
      font-size: 14px;
      color: #555;
      padding: 8px 0;
      border-bottom: 1px solid #f0f0f0;
    }
    
    .info-group:last-of-type {
      border-bottom: none;
      margin-bottom: 16px;
    }
    
    .info-group span:first-child {
      font-weight: 600;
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
      box-shadow: 0 12px 35px rgba(244, 129, 30, 0.2);
      border-color: #f4811e;
    }

    .therapist-card h3 {
      font-size: 20px;
      margin-bottom: 0px;
    }


    .therapist-card .specialty-tags {
      margin-bottom: 15px;
    }

    .therapist-card .tag {
      font-size: 14px;
      padding: 6px 12px;
    }

    .therapist-card .info-group {
      font-size: 14px;
      margin-bottom: 10px;
    }

    .therapist-card     .book-btn {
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

    .therapist-card .book-btn:hover {
      background: #e67300;
      transform: scale(1.05);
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
    
    .no-therapists, .error-message {
      text-align: center;
      padding: 40px 20px;
      color: #666;
      font-size: 18px;
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      margin: 20px 0;
    }
    
    .no-therapists {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      border: 2px dashed #dee2e6;
    }
    
    .error-message {
      background: linear-gradient(135deg, #fff5f5 0%, #fed7d7 100%);
      color: #e53e3e;
      border: 2px dashed #feb2b2;
    }
    
    .loading-spinner {
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px;
      font-size: 16px;
      color: #666;
    }
    
    .spinner {
      width: 40px;
      height: 40px;
      border: 4px solid #f3f3f3;
      border-top: 4px solid #f4811e;
      border-radius: 50%;
      animation: spin 1s linear infinite;
      margin-right: 10px;
    }
    
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
  </style>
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
  <div class="therapist-container">
    <div class="area-header">
      <h2>SAN RAFAEL - BALIUAG AREA</h2>
    </div>
    <div class="mx-7 mt-4 mb-2">
      <a href="javascript:history.back()" class="px-4 py-2 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-sm flex items-center space-x-2 shadow-md transition-all duration-200 w-fit">
        <i class="fas fa-arrow-left"></i>
        <span>Go Back</span>
      </a>
    </div>
    <div class="therapist-grid" id="therapistGrid"></div>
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

    <!-- Include Appointment Modal -->
    @include('partials.appointment-modal')
    
    <!-- Include Booking Summary Modal -->
    @include('partials.booking-summary')
  
  <script>
    let therapistData = {
      'sanrafael': []
    };

    // Load therapists dynamically from API
    async function loadTherapists() {
      console.log('Loading therapists for SAN RAFAEL - BALIUAG AREA...');
      const grid = document.getElementById('therapistGrid');
      
      // Show loading spinner
      if (grid) {
        grid.innerHTML = '<div class="loading-spinner"><div class="spinner"></div>Loading therapists...</div>';
      }
      
      try {
        const response = await fetch('/api/therapists/branch/sanrafael');
        const data = await response.json();
        
        console.log('API Response:', data);
        
        if (data.success && data.therapists && data.therapists.length > 0) {
          // Store therapists for all areas since this is Bataan branch
          therapistData['sanrafael'] = data.therapists;
          console.log('Therapist data loaded:', data.therapists.length, 'therapists');
          // Re-render therapists after loading data
          updateTherapistList('sanrafael');
        } else {
          console.log('No therapists found');
          if (grid) {
            grid.innerHTML = `
              <div class="no-therapists">
                <i class="fas fa-user-md" style="font-size: 48px; margin-bottom: 16px; color: #dee2e6;"></i>
                <h3 style="margin-bottom: 8px; color: #6c757d;">No Therapists Available</h3>
                <p style="margin: 0; color: #adb5bd;">Currently no therapists are assigned to the SAN RAFAEL - BALIUAG AREA.</p>
              </div>
            `;
          }
        }
      } catch (error) {
        console.error('Error loading therapists:', error);
        if (grid) {
          grid.innerHTML = `
            <div class="error-message">
              <i class="fas fa-exclamation-triangle" style="font-size: 48px; margin-bottom: 16px;"></i>
              <h3 style="margin-bottom: 8px;">Connection Error</h3>
              <p style="margin: 0;">Unable to load therapists. Please check your connection and try again.</p>
              <button onclick="loadTherapists()" style="margin-top: 16px; padding: 8px 16px; background: #e53e3e; color: white; border: none; border-radius: 6px; cursor: pointer;">Retry</button>
            </div>
          `;
        }
      }
    }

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
      // Open the appointment modal
      const appointmentModal = document.getElementById('appointmentModal');
      if (appointmentModal) {
        appointmentModal.style.display = 'flex';
        document.body.style.overflow = 'hidden'; // Prevent background scrolling
      }
    }

    function updateTherapistList(area) {
      const grid = document.getElementById('therapistGrid');
      const therapists = therapistData[area] || [];
      
      if (therapists.length === 0) {
        grid.innerHTML = `
          <div class="no-therapists">
            <i class="fas fa-user-md" style="font-size: 48px; margin-bottom: 16px; color: #dee2e6;"></i>
            <h3 style="margin-bottom: 8px; color: #6c757d;">No Therapists Available</h3>
            <p style="margin: 0; color: #adb5bd;">Currently no therapists are assigned to this area.</p>
          </div>
        `;
      } else {
        grid.innerHTML = therapists.map(createTherapistCard).join('');
        // Add stagger animation to cards
        const cards = grid.querySelectorAll('.therapist-card');
        cards.forEach((card, index) => {
          card.style.opacity = '0';
          card.style.transform = 'translateY(20px)';
          setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
          }, index * 100);
        });
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      // Load therapists immediately when page loads with multiple fallbacks
      setTimeout(loadTherapists, 100);
      
      // Additional fallback - check if therapists loaded after 2 seconds
      setTimeout(() => {
        const grid = document.getElementById('therapistGrid');
        if (grid && (grid.innerHTML.trim() === '' || grid.innerHTML.includes('Loading therapists'))) {
          console.log('Therapists not loaded, retrying...');
          loadTherapists();
        }
      }, 2000);
      
      // Final fallback - force load after 5 seconds if still empty
      setTimeout(() => {
        const grid = document.getElementById('therapistGrid');
        if (grid && (grid.innerHTML.trim() === '' || grid.innerHTML.includes('Loading therapists'))) {
          console.log('Final fallback - forcing therapist load...');
          loadTherapists();
        }
      }, 5000);
      
      const areaButton = document.getElementById('areaButton');
      const areaDropdown = document.getElementById('areaDropdown');
      const selectedArea = document.getElementById('selectedArea');

      // Toggle dropdown
      if (areaButton) {
        areaButton.addEventListener('click', () => {
          areaDropdown.classList.toggle('show');
        });
      }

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
      updateTherapistList('san-fernando');
    });

    // Dropdown functionality
    const areaSelectBtn = document.getElementById('areaSelectBtn');
    const areaDropdown = document.getElementById('areaDropdown');

    areaSelectBtn.addEventListener('click', () => {
      areaDropdown.classList.toggle('show');
    });

    areaDropdown.addEventListener('click', (e) => {
      if (e.target.tagName === 'A') {
        const area = e.target.getAttribute('data-area');
        updateTherapistList(area);
        areaSelectBtn.innerHTML = `${e.target.innerHTML} <i class="fas fa-chevron-down"></i>`;
        areaDropdown.classList.remove('show');
      }
    });

    window.addEventListener('click', (e) => {
      if (!e.target.closest('.area-dropdown')) {
        areaDropdown.classList.remove('show');
      }
    });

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