<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - J4WIN Massage</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ url('css/styles.css') }}">
    <link rel="stylesheet" href="{{ url('css/nav.css') }}">
    <link rel="stylesheet" href="{{ url('css/services.css') }}">
    <link rel="icon" type="image/png" href="{{ url('images/icon-logo/icon-j4win.png') }}">
    <link rel="stylesheet" href="{{ url('css/appointment.css') }}">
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

    <!-- Services Section -->
    <main class="max-w-7xl mx-auto px-4 py-4">
        <!-- Header with adjusted positioning -->
        <div class="bg-[#f4811e] rounded-lg p-4 mb-6 mt-16">
            <div class="text-center">
                <h1 class="text-white text-2xl font-semibold mb-2">SERVICES</h1>
            </div>
        </div>
        
        <div class="services-grid">
            @forelse($services as $service)
            <article class="service-card">
                @if($service->image_url)
                    <img src="{{ asset('storage/app/public/' . $service->image_url) }}" alt="{{ $service->name }}" class="service-image">
                @else
                    <img src="{{ url('Services/default-service.png') }}" alt="{{ $service->name }}" class="service-image">
                @endif
                <h3 class="service-title">{{ strtoupper($service->name) }}</h3>
                <p class="service-description">
                    {{ $service->description }}
                </p>
                <div class="service-details-info" style="display: flex; justify-content: space-between; align-items: center; margin: 10px 0; padding: 8px; background: #f8f9fa; border-radius: 6px;">
                    <span class="service-duration" style="color: #666; font-size: 0.9rem; font-weight: 500;">{{ $service->formatted_duration }}</span>
                    <span class="service-price" style="color: #f4811e; font-size: 1.1rem; font-weight: 600;">{{ $service->formatted_price }}</span>
                </div>
                <a href="user-homepage">
                    <button class="book-service-btn" data-service="{{ strtolower(str_replace(' ', '-', $service->name)) }}">Book Now</button>
                </a>
            </article>
            @empty
            <!-- Fallback to original static services if no dynamic services exist -->
            <article class="service-card">
                <img src="{{ url('Services/Swedish.png') }}" alt="SWEDISH MASSAGE" class="service-image">
                <h3 class="service-title">SWEDISH MASSAGE</h3>
                <p class="service-description">
                    Relaxing massage therapy using long strokes and kneading to reduce tension,
                    improve circulation and promote overall wellness.
                </p>
                <a href="user-homepage">
                    <button class="book-service-btn" data-service="swedish">Book Now</button>
                </a>
            </article>
            
            <article class="service-card">
                <img src="{{ url('Services/Shiatsu.png') }}" alt="SHIATSU MASSAGE" class="service-image">
                <h3 class="service-title">SHIATSU MASSAGE</h3>
                <p class="service-description">
                    Soothing massage using heated stones to melt away tension and enhance relaxation.
                    Ideal for stress relief and muscle relaxation.
                </p>
                <a href="user-homepage">
                    <button class="book-service-btn" data-service="shiatsu">Book Now</button>
                </a>
            </article>
            
            <article class="service-card">
                <img src="{{ url('Services/Thai.png') }}" alt="THAI MASSAGE" class="service-image">
                <h3 class="service-title">THAI MASSAGE</h3>
                <p class="service-description">
                    Therapeutic massage targeting deeper muscle layers to release chronic tension
                    and muscle knots.
                </p>
                <a href="user-homepage">
                    <button class="book-service-btn" data-service="thai">Book Now</button>
                </a>
            </article>
            @endforelse
            
        </div>

        <!-- Another Services Section -->
        <div class="bg-[#f4811e] rounded-lg p-4 mb-6 mt-16">
            <div class="text-center">
                <h1 class="text-white text-2xl font-semibold mb-2">ADDITIONAL SERVICES!</h1>
            </div>
        </div>
        
        <div class="services-grid">
            <!-- Service Card 1 -->
            <article class="service-card">
                <img src="{{ url('other-service/earwax.jpg') }}" alt="EARWAX CANDLING" class="service-image">
                <h3 class="service-title">EARWAX CANDLING</h3>
            </article>
            
            <!-- Service Card 2 -->
            <article class="service-card">
                <img src="{{ url('other-service/Ventosa.jpg') }}" alt="VENTOSA" class="service-image">
                <h3 class="service-title">VENTOSA</h3>
            </article>
            
            <!-- Service Card 3 -->
            <article class="service-card">
                <img src="{{ url('other-service/Bodyscrub.jpg') }}" alt="BODY SCRUB W/ BODY WASH" class="service-image">
                <h3 class="service-title">BODY SCRUB W/ BODY WASH</h3>
            </article>
            
            <!-- Service Card 4 -->
            <article class="service-card">
                <img src="{{ url('other-service/HotStone.jpg') }}" alt="HOT STONES" class="service-image">
                <h3 class="service-title">HOT STONES</h3>
            </article>
            
            <!-- Service Card 5 -->
            <article class="service-card">
                <img src="{{ url('other-service/dagdagay.jpg') }}" alt="FOOT REFLEXOLOGY" class="service-image">
                <h3 class="service-title">FOOT REFLEXOLOGY</h3>
            </article>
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

   
    <script src="{{ url('js/appointment.js') }}"></script>

    <!-- Include Appointment Modal -->
    @include('partials.appointment-modal')

    <!-- Include Booking Summary Modal -->
    @include('partials.booking-summary')

    <script src="{{ url('js/nav.js') }}"></script>

    <script>
        // Service data from database
        const services = {
            @foreach($services as $service)
            '{{ strtolower(str_replace(' ', '-', $service->name)) }}': {
                id: {{ $service->id }},
                name: '{{ $service->name }}',
                price: '{{ $service->formatted_price }}',
                duration: '{{ $service->formatted_duration }}',
                description: '{{ addslashes($service->description) }}'
            },
            @endforeach
            @if(isset($additionalServices))
            @foreach($additionalServices as $service)
            '{{ strtolower(str_replace(' ', '-', $service->name)) }}': {
                id: {{ $service->id }},
                name: '{{ $service->name }}',
                price: '{{ $service->formatted_price }}',
                duration: '{{ $service->formatted_duration }}',
                description: '{{ addslashes($service->description ?? '') }}'
            },
            @endforeach
            @endif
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

        // Update service cards to include onclick handler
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
        .service-price {
            font-size: 1.2rem;
            font-weight: bold;
            color: #f4811e;
            margin: 10px 0;
            text-align: center;
        }
        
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
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: white;
            max-width: 500px;
            width: 90%;
            padding: 2rem;
            border-radius: 12px;
            position: relative;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            animation: modalFade 0.3s ease-in-out;
        }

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

        .modal.show {
            display: flex;
        }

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

        @media (max-width: 768px) {
            .modal-content {
                width: 95%;
                padding: 1.5rem;
                margin: 1rem;
            }
        }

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

        body.modal-open {
            overflow: hidden;
        }
    </style>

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
</body>
</html>