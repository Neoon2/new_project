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
    <style>
        .therapist-container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 18px;
            margin-top: 4rem;
        }

        .area-header {
            background: #f1ba8a;
            color: rgb(95, 95, 95);
            padding: 15px 20px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 5rem;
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
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .therapist-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .therapist-name {
            font-size: 18px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 10px;
        }

        .rating-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .rating {
            color: #FFB800;
        }

        .status {
            background: #E8F5E9;
            color: #2E7D32;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .specialty-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 15px;
        }

        .tag {
            background: #FFF3E0;
            color: #f4811e;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .info-group {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
            color: #666;
        }

        .book-btn {
            display: block;
            margin: 0 auto;
            width: 50%;
            background: #f4811e;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 200;
            cursor: pointer;
            transition: background 0.2s;
        }

        .book-btn:hover {
            background: #e67300;
        }

        .therapist-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .therapist-card {
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .therapist-card h3 {
            font-size: 20px;
            margin-bottom: 10px;
        }

        .therapist-card .rating-row {
            font-size: 16px;
            margin-bottom: 15px;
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

        .therapist-card .book-btn {
            font-size: 12px;
            padding: 14px;
            font-weight: 600;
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

        .therapist-card .rating-row {
            font-size: 16px;
            color: #333;
        }

        .therapist-card .rating-row .status {
            font-weight: 500;
        }

        .therapist-card .rating-row .rating {
            font-weight: 600;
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
            background: #f1ba8a;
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
                    <li><a href="user-service">Services</a></li>
                    <li><a href="user-branches">Branches</a></li>
                </ul>
                <a href="user-profile" class="login-icon" id="userBtn"><i class="fas fa-user"></i></a>
            </div>
        </div>
    </nav>
    <div class="therapist-container">
        <div class="area-header">
            <h2>PAMPANGA AREA</h2>
            <div class="area-dropdown">
                <button class="area-select-btn" id="areaButton">
                    <span id="selectedArea">SAN FERNANDO</span>
                </button>
                <div class="dropdown-content" id="areaDropdown">
                    <a data-value="san-fernando">SAN FERNANDO</a>
                    <a data-value="angeles">ANGELES</a>
                </div>
            </div>
        </div>

        <div class="therapist-grid" id="therapistGrid"></div>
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
                        <li style="margin-bottom: 8px;"><a href="/faq" style="color: #fff; text-decoration: none;">FAQ</a></li>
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
    <script src="{{ asset('js/chatbot.js') }}"></script>
    <script src="{{ asset('js/appointment.js') }}"></script>
    <script>
        const therapistData = {
            'san-fernando': [{
                    name: 'MS. AYA',
                    rating: 3.7,
                    specialties: ['Swedish Massage', 'Ventosa', 'J4win Signature Massage'],
                    experience: '4 YRS',
                    branch: 'SN FRND, PAMPANGA'
                },
                {
                    name: 'MS. SNOW',
                    rating: 3.7,
                    specialties: ['Shiatsu Massage', 'Aromatherapy', 'Body Scrub'],
                    experience: '3 YRS',
                    branch: 'SN FRND, PAMPANGA'
                },
                {
                    name: 'MS. HEART',
                    rating: 3.7,
                    specialties: ['Swedish Massage', 'Deep Tissue', 'Aromatherapy'],
                    experience: '3 YRS',
                    branch: 'SN FRND, PAMPANGA'
                },
                {
                    name: 'MS. SHAINE',
                    rating: 3.7,
                    specialties: ['Swedish Massage', 'Deep Tissue', 'Aromatherapy', ],
                    experience: '3 YRS',
                    branch: 'SN FRND, PAMPANGA'
                },
                {
                    name: 'MS. KAYCEE',
                    rating: 3.7,
                    specialties: ['Swedish Massage', 'Deep Tissue', 'Aromatherapy', ],
                    experience: '3 YRS',
                    branch: 'SN FRND, PAMPANGA'
                },
                {
                    name: 'MS. BARBIE',
                    rating: 3.7,
                    specialties: ['Swedish Massage', 'Deep Tissue', 'Aromatherapy', ],
                    experience: '3 YRS',
                    branch: 'SN FRND, PAMPANGA'
                },
                {
                    name: 'MS. CYRIL',
                    rating: 3.7,
                    specialties: ['Swedish Massage', 'Deep Tissue', 'Ventosa', ],
                    experience: '3 YRS',
                    branch: 'SN FRND, PAMPANGA'
                }
                // Add more therapists as needed
            ],
            'angeles': [{
                    id: 3,
                    name: 'MS. HEART',
                    rating: 3.7,
                    specialties: ['Swedish Massage', 'Deep Tissue', 'Aromatherapy'],
                    experience: '3 YRS',
                    branch: 'ANGELES, PAMPANGA'
                },
                {
                    id: 4,
                    name: 'MS. SHAINE',
                    rating: 3.7,
                    specialties: ['Swedish Massage', 'Deep Tissue', 'Aromatherapy', 'Body Scrub'],
                    experience: '3 YRS',
                    branch: 'ANGELES, PAMPANGA'
                },
                {
                    id: 5,
                    name: 'MS. KAYCEE',
                    rating: 3.7,
                    specialties: ['Swedish Massage', 'Deep Tissue', 'Aromatherapy', 'Ventosa'],
                    experience: '4 YRS',
                    branch: 'ANGELES, PAMPANGA'
                },
                {
                    id: 6,
                    name: 'MS. BARBIE',
                    rating: 3.7,
                    specialties: ['Swedish Massage', 'Deep Tissue', 'Aromatherapy', 'Body Scrub'],
                    experience: '3 YRS',
                    branch: 'ANGELES, PAMPANGA'
                },
                {
                    id: 7,
                    name: 'MS. CYRIL',
                    rating: 3.7,
                    specialties: ['Swedish Massage', 'Deep Tissue', 'Ventosa', 'Shiatsu Massage'],
                    experience: '4 YRS',
                    branch: 'ANGELES, PAMPANGA'
                }
            ]
        };

        function createTherapistCard(therapist) {
            const specialtiesTags = therapist.specialties
                .map(specialty => `<span class="tag">${specialty}</span>`)
                .join('');

            return `
                <div class="therapist-card" data-id="${therapist.id}">
                    <h3 class="therapist-name">${therapist.name}</h3>
                    <div class="rating-row">
                        <span class="rating">★ ${therapist.rating}</span>
                        <span class="status">Active</span>
                    </div>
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