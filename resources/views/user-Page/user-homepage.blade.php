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
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="{{ asset('css/appointment.css') }}">
</head>

<body>
    @include('partials.session-message')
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
    <!-- Hero Section -->
    <section id="home" class="hero" style="position: relative;">
        <div class="hero-bg">
            <img src="{{ asset('images/BG1.jpg') }}" alt="Massage Service Background">
        </div>
        <div class="container" style="position: relative;">
            <div class="hero-content" style="margin-left: 0px;">
                <h1>Treat your Body<br>
                    Ease your Soul</h1>
                <p>Whether you’re seeking relief from pain, recovery from tension, or simply time to unwind, our expert therapists tailor each session to your unique needs.</p>
                <a href="service">
                    <button
                        id="exploreServicesBtn"
                        type="button"
                        style="
            background-color: #f4811e; 
            color: #fff; 
            border: none; 
            border-radius: 8px; 
            padding: 10px 28px; 
            font-size: 17px; 
            font-weight: 500; 
            box-shadow: 0 2px 8px rgba(244,129,30,0.18); 
            cursor: pointer; 

            margin-top: 18px;
            letter-spacing: 0.5px;
          ">
                        Explore Our Services
                    </button>
                </a>
            </div>
            <!-- Appointment Modal - Right Side, Full Form -->
            <div class="hero-appointment-modal"
                style="
          position: absolute;
          right: 40px;
          top: 45%;
          transform: translateY(-50%);
          background: #d8d6d6ff;
          padding: 15px;
          border-radius: 18px;
          box-shadow: 0 8px 32px rgba(0,0,0,0.12);
          width: 355px;
          z-index: 10;
          display: flex;
          flex-direction: column;
          align-items: center;
          height: 85%;
        ">
                <div class="service-type-tabs" style="display: flex; justify-content: center; margin-bottom: 12px;">
                    <button id="openHomeBtn" class="service-tab active" type="button" data-type="home"
                        style="font-size: 13px; padding: 6px 14px; border-radius: 7px; border: none; background: #f4811e; color: #fff; min-width: 80px;">Home</button>
                    <button id="openHotelBtn" class="service-tab" type="button" data-type="hotel"
                        style="font-size: 13px; padding: 6px 14px; border-radius: 7px; border: none; background: #f4811e; color: #fff; min-width: 80px;">Hotel</button>
                </div>
                <!-- Home Form -->
                <form class="service-form tab-form" id="homeForm" action="{{ route('appointment.store.home') }}" method="POST" style="display: block;">
                    @csrf
                    <div class="form-group" style="margin-bottom: 8px;">
                        <label style="font-size: 12px;">Date & Time</label>
                        <div style="display: flex; gap: 5px;">
                            <input type="date" name="date" required style="flex:1; padding: 4px; font-size: 13px; border-radius: 5px; border: 1px solid #ccc;">
                            <input type="time" name="time" required style="flex:1; padding: 4px; font-size: 13px; border-radius: 5px; border: 1px solid #ccc;">
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom: 8px;">
                        <label style="font-size: 12px;">Contact #</label>
                        <input type="tel" name="contact_number" placeholder="+63" required style="width: 100%; padding: 4px; font-size: 13px; border-radius: 5px; border: 1px solid #ccc;">
                    </div>
                    <div class="form-group" style="margin-bottom: 8px;">
                        <label style="font-size: 12px;">Address</label>
                        <input type="text" name="hotel_info" placeholder="St, Brgy, City" required style="width: 100%; padding: 4px; font-size: 13px; border-radius: 5px; border: 1px solid #ccc;">
                    </div>
                    <div class="form-group" style="margin-bottom: 8px;">
                        <label style="font-size: 12px;">Landmark <span style="color: red; font-weight: lighter; font-size: 12px;">*Required</span></label>
                        <input type="text" name="landmark" required style="width: 100%; padding: 4px; font-size: 13px; border-radius: 5px; border: 1px solid #ccc;">
                    </div>
                    <div class="form-row" style="display: flex; gap: 6px; margin-bottom: 8px;">
                        <div class="form-group" style="flex:1;">
                            <label style="font-size: 12px;">Pax</label>
                            <input type="number" name="pax" min="1" required style="width: 100%; padding: 4px; font-size: 13px; border-radius: 5px; border: 1px solid #ccc;">
                        </div>
                        <div class="form-group" style="flex:1;">
                            <label style="font-size: 12px;">Hours <span style="font-size: 11px;">*Max 2H</span></label>
                            <input type="number" name="hours" min="2" required style="width: 100%; padding: 4px; font-size: 13px; border-radius: 5px; border: 1px solid #ccc;">
                        </div>
                    </div>
                    <div class="form-row" style="display: flex; gap: 6px; margin-bottom: 8px;">
                        <div class="form-group" style="flex:1;">
                            <label style="font-size: 12px;">Branch</label>
                            <select name="branch" style="width: 100%; padding: 6px; font-size: 13px; border-radius: 5px; border: 1px solid #ccc;">
                                <option value="">Select Branch</option>
                                <option value="Pampanga">Pampanga</option>
                                <option value="Baliuag">Baliuag</option>
                                <option value="La Union">La Union</option>
                            </select>
                        </div>
                        <div class="form-group" style="flex:1;">
                            <label style="font-size: 12px;">Therapist</label>
                            <select name="therapist" style="width: 100%; padding: 6px; font-size: 13px; border-radius: 5px; border: 1px solid #ccc;">
                                <option value="">Select Therapist</option>
                                <option value="Snow">Snow</option>
                                <option value="Hanna">Hanna</option>
                                <option value="Sky">Sky</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="submit-btn"
                        style="display: block; margin: -15px auto 0 auto; background: #1abc9c; color: #fff; font-size: 15px; padding: 6px 0; border-radius: 10px; border: none; width: 100px; text-align: center;">Book</button>
                </form>
                <!-- Hotel Form (hidden by default) -->
                <form class="service-form tab-form" id="hotelForm" action="{{ route('appointment.store.hotel') }}" method="POST" style="display: none;">
                    @csrf
                    <div class="form-group" style="margin-bottom: 8px;">
                        <label style="font-size: 12px;">Date & Time</label>
                        <div style="display: flex; gap: 5px;">
                            <input type="date" name="date" required style="flex:1; padding: 4px; font-size: 13px; border-radius: 5px; border: 1px solid #ccc;">
                            <input type="time" name="time" required style="flex:1; padding: 4px; font-size: 13px; border-radius: 5px; border: 1px solid #ccc;">
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom: 8px;">
                        <label style="font-size: 12px;">Contact #</label>
                        <input type="tel" name="contact_number" placeholder="+63" required style="width: 100%; padding: 4px; font-size: 13px; border-radius: 5px; border: 1px solid #ccc;">
                    </div>
                    <div class="form-group" style="margin-bottom: 8px;">
                        <label style="font-size: 12px;">Hotel & Room Number</label>
                        <input type="text" name="hotel_address" placeholder="Hotel & Room Number" required style="width: 100%; padding: 4px; font-size: 13px; border-radius: 5px; border: 1px solid #ccc;">
                    </div>
                    <div class="form-group" style="margin-bottom: 8px;">
                        <label style="font-size: 12px;">Landmark <span style="color: red; font-weight: lighter; font-size: 12px;">*Required</span></label>
                        <input type="text" name="landmark" required style="width: 100%; padding: 4px; font-size: 13px; border-radius: 5px; border: 1px solid #ccc;">
                    </div>
                    <div class="form-row" style="display: flex; gap: 6px; margin-bottom: 8px;">
                        <div class="form-group" style="flex:1;">
                            <label style="font-size: 12px;">Pax</label>
                            <input type="number" name="pax" min="1" required style="width: 100%; padding: 4px; font-size: 13px; border-radius: 5px; border: 1px solid #ccc;">
                        </div>
                        <div class="form-group" style="flex:1;">
                            <label style="font-size: 12px;">Hours <span style="font-size: 11px;">*Max 2H</span></label>
                            <input type="number" name="hours" min="2" required style="width: 100%; padding: 4px; font-size: 13px; border-radius: 5px; border: 1px solid #ccc;">
                        </div>
                    </div>
                    <div class="form-row" style="display: flex; gap: 6px; margin-bottom: 8px;">
                        <div class="form-group" style="flex:1;">
                            <label style="font-size: 12px;">Branch</label>
                            <select name="branch" style="width: 100%; padding: 6px; font-size: 13px; border-radius: 5px; border: 1px solid #ccc;">
                                <option value="">Select Branch</option>
                                <option value="Pampanga">Pampanga</option>
                                <option value="Baliuag">Baliuag</option>
                                <option value="La Union">La Union</option>
                            </select>
                        </div>
                        <div class="form-group" style="flex:1;">
                            <label style="font-size: 12px;">Therapist</label>
                            <select name="therapist" style="width: 100%; padding: 6px; font-size: 13px; border-radius: 5px; border: 1px solid #ccc;">
                                <option value="">Select Therapist</option>
                                <option value="Snow">Snow</option>
                                <option value="Hanna">Hanna</option>
                                <option value="Sky">Sky</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="submit-btn"
                        style="display: block; margin: -15px auto 0 auto; background: #1abc9c; color: #fff; font-size: 15px; padding: 6px 0; border-radius: 10px; border: none; width: 100px; text-align: center;">Book</button>
                </form>
            </div>
        </div>
    </section>
    <!-- grid section -->
    <section class="features-section" style="background: #2d5c47; padding: 0; margin: 0; border-radius:  0px 0px;">
        <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0;">
            <div class="features-grid" style="display: flex; justify-content: space-between; align-items: stretch; gap: 0; min-height: 140px;">
                <div class="feature-card" style="flex: 1; display: flex; align-items: center; gap: 18px; background: transparent; color: #fff; padding: 32px 0 32px 32px;">
                    <div style="font-size: 38px; background: #fff; color: #2d5c47; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-home"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 20px; font-weight: 700; margin-bottom: 6px;">Home Service</h3>
                        <p style="font-size: 15px; margin: 0;">Professional massage services delivered to your home or office</p>
                    </div>
                </div>
                <div class="feature-card" style="flex: 1; display: flex; align-items: center; gap: 18px; background: transparent; color: #fff; padding: 32px 0;">
                    <div style="font-size: 38px; background: #fff; color: #2d5c47; border-radius: 50%; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 20px; font-weight: 700; margin-bottom: 6px;">Skilled Therapist</h3>
                        <p style="font-size: 15px; margin: 0;">Certified and experienced massage professionals</p>
                    </div>
                </div>
                <div class="feature-card" style="flex: 1; display: flex; align-items: center; gap: 18px; background: transparent; color: #fff; padding: 32px 32px 32px 0;">
                    <div style="font-size: 38px; background: #fff; color: #2d5c47; border-radius: 50%; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-spa"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 20px; font-weight: 700; margin-bottom: 6px;">Customized Treatment</h3>
                        <p style="font-size: 15px; margin: 0;">Personalized massage sessions tailored to your needs</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Features Section: Special Offers, Gift Packages, Book Massage -->
    <section class="extra-features" style="background: linear-gradient(90deg, #fdf6ee 0%, #eafaf6 100%); padding: 38px 0 18px 0; text-align: center;">
        <div class="container" style="max-width: 1100px; margin: 0 auto;">
            <h2 style="color: #178a4c; font-size: 2rem; font-weight: 700; margin-bottom: 10px;">Treat your Body, Ease your Soul</h2>
            <p style="color: #444; font-size: 1.1rem; margin-bottom: 38px;">
                J4WIN Massage Services offers licensed, professional massage therapy in the comfort of your home. Whether you seek relaxation, pain relief, or overall wellness, our experienced therapists deliver personalized treatments tailored to your needs.
            </p>
            <div class="extra-features-grid" style="display: flex; justify-content: center; gap: 48px;">
                <div class="extra-feature-card" style="flex: 1; min-width: 220px;">
                    <img src="{{ asset('services/icon/icon4.jpg') }}" alt="Special Offers" style="height: 48px; margin-bottom: 12px;">
                    <h3 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 6px;">Special Offers & Deals</h3>
                    <p style="font-size: 1rem; color: #444;">We offer discounted massage just for you</p>
                </div>
                <div class="extra-feature-card" style="flex: 1; min-width: 220px;">
                    <img src="{{ asset('services/icon/icon1.jpg') }}" alt="Gift Packages" style="height: 48px; margin-bottom: 12px;">
                    <h3 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 6px;">Great Gift Packages</h3>
                    <p style="font-size: 1rem; color: #444;">You can simply pick your favorite package and get a voucher.</p>
                </div>
                <div class="extra-feature-card" style="flex: 1; min-width: 220px;">
                    <img src="{{ asset('services/icon/icon2.jpg') }}" alt="Book Massage" style="height: 48px; margin-bottom: 12px;">
                    <h3 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 6px;">Book Your Massage</h3>
                    <p style="font-size: 1rem; color: #444;">Let us bring the relaxation to you.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services" style="background: linear-gradient(90deg, #fdf6ee 0%, #eafaf6 100%); padding: 38px  18px 0;">
        <div class="container" style="max-width: 1200px;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 18px;">
                <div style="flex: 1; text-align: left; margin-right: 100px;">
                    <h2 style="color: #178a4c; font-size: 2rem; font-weight: 700; margin-bottom: 6px;">Relax. Rejuvenate. Heal Right at Your Doorstep.</h2>
                    <p style="color: #444; font-size: 1.1rem; margin-bottom: 0;">Please note that during peak periods, between 8 am - 3 am, we strongly <br>
                        recommend advance booking to avoid disappointment</p>
                </div>
                <div style="flex: 0 0 auto; text-align: left; margin-left: 32px;">
                    <a href="service">
                        <button style="background: #f4811e; color: #fff; border: none; border-radius: 24px; padding: 12px 32px; font-size: 1.1rem; font-weight: 600; box-shadow: 0 2px 8px rgba(244,129,30,0.12); cursor: pointer;">
                            Explore All Our Services
                        </button>
                    </a>
                </div>
            </div>
            <div class="services-card-grid" style="display: flex; gap: 28px; flex-wrap: wrap; justify-content: flex-start;">
                <!-- Swedish Massage Card -->
                <div class="service-card" style="background: #fff; border-radius: 18px; box-shadow: 0 4px 18px rgba(44,62,80,0.10); padding: 0 0 18px 0; width: 260px; display: flex; flex-direction: column; align-items: center;">
                    <img src="{{ asset('Services/Swedish.png') }}" alt="Swedish Massage" style="width: 100%; height: 140px; object-fit: cover; border-top-left-radius: 18px; border-top-right-radius: 18px;">
                    <div style="padding: 0 18px;">
                        <h3 style="color: #178a4c; font-size: 1.1rem; font-weight: 700; margin: 12px 0 4px 0;">Swedish Massage</h3>
                        <div style="color: #222; font-size: 1.05rem; font-weight: 600; margin-bottom: 4px;">1000/2 hr</div>
                        <p style="font-size: 0.98rem; color: #444; margin-bottom: 14px;">Swedish massage is one of the most common types of massage therapy. It's often used to relax you, relieve stress and relieve pain. It often involves rubbing, kneading, stroking and tapping your muscles.</p>
                    </div>
                    <div style="display: flex; gap: 10px; margin-top: auto;">
                        <button style="background: #178a4c; color: #fff; border: none; border-radius: 8px; padding: 8px 18px; font-size: 0.98rem; font-weight: 500; cursor: pointer;">Book Now</button>
                        <button style="background: #eafaf6; color: #178a4c; border: none; border-radius: 8px; padding: 8px 18px; font-size: 0.98rem; font-weight: 500; cursor: pointer;">Learn More</button>
                    </div>
                </div>
                <!-- Shiatsu Massage Card -->
                <div class="service-card" style="background: #fff; border-radius: 18px; box-shadow: 0 4px 18px rgba(44,62,80,0.10); padding: 0 0 18px 0; width: 260px; display: flex; flex-direction: column; align-items: center;">
                    <img src="{{ asset('Services/Shiatsu.png') }}" alt="Shiatsu Massage" style="width: 100%; height: 140px; object-fit: cover; border-top-left-radius: 18px; border-top-right-radius: 18px;">
                    <div style="padding: 0 18px;">
                        <h3 style="color: #178a4c; font-size: 1.1rem; font-weight: 700; margin: 12px 0 4px 0;">Shiatsu Massage</h3>
                        <div style="color: #222; font-size: 1.05rem; font-weight: 600; margin-bottom: 4px;">1000/2 hr</div>
                        <p style="font-size: 0.98rem; color: #444; margin-bottom: 14px;">Shiatsu massage is one of the most common types of massage therapy. It's often used to relax you, relieve stress and relieve pain. It often involves rubbing, kneading, stroking and tapping your muscles.</p>
                    </div>
                    <div style="display: flex; gap: 10px; margin-top: auto;">
                        <button style="background: #178a4c; color: #fff; border: none; border-radius: 8px; padding: 8px 18px; font-size: 0.98rem; font-weight: 500; cursor: pointer;">Book Now</button>
                        <button style="background: #eafaf6; color: #178a4c; border: none; border-radius: 8px; padding: 8px 18px; font-size: 0.98rem; font-weight: 500; cursor: pointer;">Learn More</button>
                    </div>
                </div>
                <!-- Thai Massage Card -->
                <div class="service-card" style="background: #fff; border-radius: 18px; box-shadow: 0 4px 18px rgba(44,62,80,0.10); padding: 0 0 18px 0; width: 260px; display: flex; flex-direction: column; align-items: center;">
                    <img src="{{ asset('Services/Thai.png') }}" alt="Thai Massage" style="width: 100%; height: 140px; object-fit: cover; border-top-left-radius: 18px; border-top-right-radius: 18px;">
                    <div style="padding: 0 18px;">
                        <h3 style="color: #178a4c; font-size: 1.1rem; font-weight: 700; margin: 12px 0 4px 0;">Thai Massage</h3>
                        <div style="color: #222; font-size: 1.05rem; font-weight: 600; margin-bottom: 4px;">1000/2 hr</div>
                        <p style="font-size: 0.98rem; color: #444; margin-bottom: 14px;">A full-body technique that combines acupressure, stretching, and assisted yoga postures, aiming to improve flexibility, relieve tension, and enhance energy flow throughout the body.</p>
                    </div>
                    <div style="display: flex; gap: 10px; margin-top: auto;">
                        <button style="background: #178a4c; color: #fff; border: none; border-radius: 8px; padding: 8px 18px; font-size: 0.98rem; font-weight: 500; cursor: pointer;">Book Now</button>
                        <button style="background: #eafaf6; color: #178a4c; border: none; border-radius: 8px; padding: 8px 18px; font-size: 0.98rem; font-weight: 500; cursor: pointer;">Learn More</button>
                    </div>
                </div>
                <!-- Combination Massage Card -->
                <div class="service-card" style="background: #fff; border-radius: 18px; box-shadow: 0 4px 18px rgba(44,62,80,0.10); padding: 0 0 18px 0; width: 260px; display: flex; flex-direction: column; align-items: center;">
                    <img src="{{ asset('Services/Combination.png') }}" alt="Combination Massage" style="width: 100%; height: 140px; object-fit: cover; border-top-left-radius: 18px; border-top-right-radius: 18px;">
                    <div style="padding: 0 18px;">
                        <h3 style="color: #178a4c; font-size: 1.1rem; font-weight: 700; margin: 12px 0 4px 0;">Combination Massage</h3>
                        <div style="color: #222; font-size: 1.05rem; font-weight: 600; margin-bottom: 4px;">499/hr</div>
                        <p style="font-size: 0.98rem; color: #444; margin-bottom: 14px;">Targets the deeper layers of muscle and connective tissue. Perfect for chronic muscle tension and athletes looking to improve performance.</p>
                    </div>
                    <div style="display: flex; gap: 10px; margin-top: auto;">
                        <button style="background: #178a4c; color: #fff; border: none; border-radius: 8px; padding: 8px 18px; font-size: 0.98rem; font-weight: 500; cursor: pointer;">Book Now</button>
                        <button style="background: #eafaf6; color: #178a4c; border: none; border-radius: 8px; padding: 8px 18px; font-size: 0.98rem; font-weight: 500; cursor: pointer;">Learn More</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Best Selling Product -->
    <section class="best-selling" style="background: linear-gradient(90deg, #fdf6ee 0%, #eafaf6 100%); padding: 38px 0;">
        <div class="container" style="max-width: 1100px; margin: 0 auto;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <!-- Left: Text Content -->
                <div style="flex: 1; padding-right: 38px;">
                    <div style="font-size: 1rem; color: #222; font-weight: 600; margin-bottom: 8px;">BEST SELLING SERVICE</div>
                    <h2 style="color: #178a4c; font-size: 2rem; font-weight: 700; margin-bottom: 8px;">Combination Massage</h2>
                    <p style="color: #444; font-size: 1.08rem; margin-bottom: 28px; max-width: 420px;">
                        A massage that blends different techniques, like Swedish and deep tissue, to address both relaxation and targeted muscle work, offering a customized and holistic approach to well-being.
                    </p>
                    <button style="background: #f4811e; color: #fff; border: none; border-radius: 24px; padding: 12px 32px; font-size: 1.1rem; font-weight: 600; box-shadow: 0 2px 8px rgba(244,129,30,0.12); cursor: pointer;">
                        Book An Appointment
                    </button>
                </div>
                <!-- Right: Image -->
                <div style="flex: 1; display: flex; justify-content: flex-end;">
                    <img src="{{ asset('Services/Combination.png') }}" alt="Combination Massage" style="width: 370px; height: 220px; object-fit: cover; border-radius: 18px;">
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials" style="background: #eafaf6; padding: 48px 0;">
        <div class="container" style="max-width: 1100px; margin: 0 auto;">
            <h2 style="color: #178a4c; font-size: 2rem; font-weight: 700; text-align: center; margin-bottom: 8px;">
                Real Stories. Real Relief. Real Results.
            </h2>
            <p style="color: #444; font-size: 1.08rem; text-align: center; margin-bottom: 38px;">
                Hear from our happy clients about their relaxing and healing experiences with J4WIN Massage Services.
            </p>
            <div class="testimonial-slider" style="display: flex; align-items: center; justify-content: center; gap: 28px;">
                <!-- Testimonial Card 1 -->
                <div class="testimonial-card" style="background: #fff; border-radius: 16px; box-shadow: 0 4px 18px rgba(44,62,80,0.10); padding: 28px 22px 22px 22px; width: 320px; position: relative;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                        <div style="background: #178a4c; color: #fff; font-size: 1rem; font-weight: 700; border-radius: 6px; padding: 4px 12px;">
                            ★★★★★
                        </div>
                        <i class="fas fa-quote-right" style="color: #222; font-size: 1.2rem;"></i>
                    </div>
                    <p style="color: #222; font-size: 1rem; margin-bottom: 18px;">Malambot ang kamay.</p>
                    <p style="color: #444; font-size: 0.90rem; margin-bottom: 18px;">Magaling naman mag massage. Kaya lang medjo minadali na. Overall ok naman siya. Mabait, madali kausap at malambot ang kamay.</p>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <img src="{{ asset('images/testimonials/user1.jpg') }}" alt="Client" style="width: 38px; height: 38px; border-radius: 50%; object-fit: cover;">
                        <div>
                            <div style="color: #222; font-weight: 600; font-size: 1rem;">Ronald Richards</div>
                        </div>
                    </div>
                </div>
                <!-- Testimonial Card 2 -->
                <div class="testimonial-card" style="background: #fff; border-radius: 16px; box-shadow: 0 4px 18px rgba(44,62,80,0.10); padding: 28px 22px 22px 22px; width: 320px; position: relative;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                        <div style="background: #178a4c; color: #fff; font-size: 1rem; font-weight: 700; border-radius: 6px; padding: 4px 12px;">
                            ★★★★★
                        </div>
                        <i class="fas fa-quote-right" style="color: #222; font-size: 1.2rem;"></i>
                    </div>
                    <p style="color: #222; font-size: 1.rem; margin-bottom: 18px;">Magaling yung nag-massage.</p>
                    <p style="color: #444; font-size: 0.90rem; margin-bottom: 18px;">Fyi po. Recommended po Howard excellent service po siya lahat ng stress point nawala po. 100 score niya super bait pa.</p>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <img src="{{ asset('images/testimonials/user2.jpg') }}" alt="Client" style="width: 38px; height: 38px; border-radius: 50%; object-fit: cover;">
                        <div>
                            <div style="color: #222; font-weight: 600; font-size: 1rem;">Ronald Richards</div>
                        </div>
                    </div>
                </div>
                <!-- Testimonial Card 3 -->
                <div class="testimonial-card" style="background: #fff; border-radius: 16px; box-shadow: 0 4px 18px rgba(44,62,80,0.10); padding: 28px 22px 22px 22px; width: 320px; position: relative;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                        <div style="background: #178a4c; color: #fff; font-size: 1rem; font-weight: 700; border-radius: 6px; padding: 4px 12px;">
                            ★★★★★
                        </div>
                        <i class="fas fa-quote-right" style="color: #222; font-size: 1.2rem;"></i>
                    </div>
                    <p style="color: #222; font-size: 1rem; margin-bottom: 18px;">Magaling yung nag-massage.</p>
                    <p style="color: #444; font-size: 0.90rem; margin-bottom: 18px;">Fyi po. Recommended po Howard excellent service po siya lahat ng stress point nawala po. 100 score niya super bait pa.</p>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <img src="{{ asset('images/testimonials/user3.jpg') }}" alt="Client" style="width: 38px; height: 38px; border-radius: 50%; object-fit: cover;">
                        <div>
                            <div style="color: #222; font-weight: 600; font-size: 1rem;">Ronald Richards</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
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
    <script src="{{ asset('js/chatbot.js') }}"></script>
    <script src="{{ asset('js/appointment.js') }}"></script>
    <script>
        // Services Slider
        const initializeSlider = () => {
            const slider = document.querySelector('.services-slider');
            const slides = slider.querySelectorAll('.service-item');
            const prevBtn = document.querySelector('.nav-btn.prev');
            const nextBtn = document.querySelector('.nav-btn.next');
            let currentSlide = 0;
            const totalSlides = slides.length;
            let isSliding = false;

            // Clone all slides for seamless infinite loop
            const allSlides = Array.from(slides);

            // Clone slides at the end
            allSlides.forEach(slide => {
                const clone = slide.cloneNode(true);
                slider.appendChild(clone);
            });

            // Clone slides at the beginning in reverse order
            allSlides.slice().reverse().forEach(slide => {
                const clone = slide.cloneNode(true);
                slider.insertBefore(clone, slider.firstChild);
            });

            // Set initial position to show first real slide
            slider.style.transform = `translateX(-${totalSlides * (slides[0].offsetWidth + 30)}px)`;

            function updateSlider(instant = false) {
                if (isSliding && !instant) return;
                isSliding = true;

                const slideWidth = slides[0].offsetWidth + 30;
                let offset = -(currentSlide + totalSlides) * slideWidth;

                if (instant) {
                    slider.style.transition = 'none';
                    slider.style.transform = `translateX(${offset}px)`;
                    requestAnimationFrame(() => {
                        slider.style.transition = 'transform 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
                    });
                } else {
                    slider.style.transition = 'transform 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
                    slider.style.transform = `translateX(${offset}px)`;
                }

                setTimeout(() => {
                    isSliding = false;
                }, 500);
            }

            function handleSlideTransitionEnd() {
                if (currentSlide >= totalSlides) {
                    currentSlide = 0;
                    slider.style.transition = 'none';
                    updateSlider(true);
                } else if (currentSlide < 0) {
                    currentSlide = totalSlides - 1;
                    slider.style.transition = 'none';
                    updateSlider(true);
                }
            }

            slider.addEventListener('transitionend', handleSlideTransitionEnd);

            function nextSlide() {
                if (!isSliding) {
                    currentSlide++;
                    updateSlider();
                }
            }

            function prevSlide() {
                if (!isSliding) {
                    currentSlide--;
                    updateSlider();
                }
            }

            // Navigation
            prevBtn.addEventListener('click', () => {
                prevSlide();
                stopAutoSlide();
                startAutoSlide();
            });

            nextBtn.addEventListener('click', () => {
                nextSlide();
                stopAutoSlide();
                startAutoSlide();
            });

            // Auto slide
            let slideInterval;

            function startAutoSlide() {
                slideInterval = setInterval(nextSlide, 5000);
            }

            function stopAutoSlide() {
                clearInterval(slideInterval);
            }

            // Pause on hover
            slider.addEventListener('mouseenter', stopAutoSlide);
            slider.addEventListener('mouseleave', startAutoSlide);

            // Touch support with improved handling
            let touchStartX = 0;
            let touchEndX = 0;
            let touchStartTime = 0;

            slider.addEventListener('touchstart', e => {
                touchStartX = e.touches[0].clientX;
                touchStartTime = Date.now();
                stopAutoSlide();
            }, {
                passive: true
            });

            slider.addEventListener('touchmove', e => {
                if (isSliding) return;
                touchEndX = e.touches[0].clientX;
                const diff = touchStartX - touchEndX;
                const slideWidth = slides[0].offsetWidth + 30;
                const offset = -(currentSlide + totalSlides) * slideWidth - diff;

                if (Math.abs(diff) > 5) {
                    slider.style.transform = `translateX(${offset}px)`;
                }
            }, {
                passive: true
            });

            slider.addEventListener('touchend', () => {
                const touchDuration = Date.now() - touchStartTime;
                const diff = touchStartX - touchEndX;
                const quickSwipe = touchDuration < 300;

                if (Math.abs(diff) > 50 || (quickSwipe && Math.abs(diff) > 30)) {
                    if (diff > 0) {
                        nextSlide();
                    } else {
                        prevSlide();
                    }
                } else {
                    updateSlider();
                }
                startAutoSlide();
            });

            // Handle resize
            let resizeTimeout;
            window.addEventListener('resize', () => {
                clearTimeout(resizeTimeout);
                resizeTimeout = setTimeout(() => {
                    updateSlider(true);
                }, 100);
            });

            // Initial setup
            updateSlider(true);
            startAutoSlide();

            // Return cleanup function
            return () => {
                stopAutoSlide();
                slider.removeEventListener('transitionend', handleSlideTransitionEnd);
            };
        };

        // Mobile menu functionality
        document.addEventListener('DOMContentLoaded', () => {
            const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
            const navContainer = document.querySelector('.nav-container');
            const dropdowns = document.querySelectorAll('.dropdown');

            // Toggle mobile menu
            mobileMenuBtn.addEventListener('click', () => {
                navContainer.classList.toggle('active');
                mobileMenuBtn.classList.toggle('active');
            });

            // Handle dropdowns on mobile
            dropdowns.forEach(dropdown => {
                const dropdownToggle = dropdown.querySelector('.dropdown-toggle');
                dropdownToggle.addEventListener('click', (e) => {
                    if (window.innerWidth <= 768) {
                        e.preventDefault();
                        dropdown.classList.toggle('active');
                    }
                });
            });

            // Close mobile menu when clicking outside
            document.addEventListener('click', (e) => {
                if (!e.target.closest('.navbar')) {
                    navContainer.classList.remove('active');
                    mobileMenuBtn.classList.remove('active');
                    dropdowns.forEach(dropdown => dropdown.classList.remove('active'));
                }
            });

            // Initialize slider
            let sliderCleanup = initializeSlider();

            // Appointment Modal Functionality
            const appointBtn = document.getElementById('appointBtn');
            const appointmentModal = document.getElementById('appointmentModal');
            const closeModal = document.querySelector('.close-modal');
            const typeButtons = document.querySelectorAll('.type-btn');
            const appointmentForm = document.getElementById('appointmentForm');

            appointBtn.addEventListener('click', () => {
                appointmentModal.classList.add('active');
            });

            closeModal.addEventListener('click', () => {
                appointmentModal.classList.remove('active');
            });

            typeButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    typeButtons.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    const type = btn.dataset.type;
                    appointmentForm.dataset.type = type;
                });
            });

            appointmentForm.addEventListener('submit', (e) => {
                e.preventDefault();
                // Here you would typically handle the form submission
                // For now, we'll just show a success message
                alert('Appointment request submitted successfully! We will contact you shortly.');
                appointmentModal.classList.remove('active');
                appointmentForm.reset();
            });

            // Close modal when clicking outside
            appointmentModal.addEventListener('click', (e) => {
                if (e.target === appointmentModal) {
                    appointmentModal.classList.remove('active');
                }
            });
        });

        // Example: open Home modal
        document.getElementById('appointBtn').onclick = () => {
            document.getElementById('homeAppointmentModal').classList.add('active');
        };
        // Example: open Hotel modal (add a button or link for this)
        document.getElementById('openHotelBtn').onclick = () => {
            document.getElementById('hotelAppointmentModal').classList.add('active');
        };
        // Close modal function
        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
        }
    </script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>

</html>