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
    }, { passive: true });

    slider.addEventListener('touchmove', e => {
        if (isSliding) return;
        touchEndX = e.touches[0].clientX;
        const diff = touchStartX - touchEndX;
        const slideWidth = slides[0].offsetWidth + 30;
        const offset = -(currentSlide + totalSlides) * slideWidth - diff;
        
        if (Math.abs(diff) > 5) {
            slider.style.transform = `translateX(${offset}px)`;
        }
    }, { passive: true });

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

// Responsive Breakpoint Management System
class ResponsiveManager {
    constructor() {
        this.breakpoints = {
            mobile: 480,
            tablet: 768,
            desktop: 1024,
            large: 1200
        };
        
        this.currentBreakpoint = this.getCurrentBreakpoint();
        this.callbacks = {
            mobile: [],
            tablet: [],
            desktop: [],
            large: [],
            resize: []
        };
        
        this.init();
    }
    
    getCurrentBreakpoint() {
        const width = window.innerWidth;
        if (width < this.breakpoints.mobile) return 'mobile';
        if (width < this.breakpoints.tablet) return 'tablet';
        if (width < this.breakpoints.desktop) return 'desktop';
        if (width < this.breakpoints.large) return 'large';
        return 'xlarge';
    }
    
    init() {
        // Set initial breakpoint class
        this.updateBodyClass();
        
        // Handle window resize with debouncing
        let resizeTimeout;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(() => {
                const newBreakpoint = this.getCurrentBreakpoint();
                
                if (newBreakpoint !== this.currentBreakpoint) {
                    const oldBreakpoint = this.currentBreakpoint;
                    this.currentBreakpoint = newBreakpoint;
                    
                    this.updateBodyClass();
                    this.executeBreakpointCallbacks(newBreakpoint, oldBreakpoint);
                }
                
                // Execute resize callbacks
                this.callbacks.resize.forEach(callback => callback(this.currentBreakpoint));
            }, 100);
        });
    }
    
    updateBodyClass() {
        // Remove all breakpoint classes
        document.body.classList.remove('is-mobile', 'is-tablet', 'is-desktop', 'is-large', 'is-xlarge');
        
        // Add current breakpoint class
        document.body.classList.add(`is-${this.currentBreakpoint}`);
        
        // Add helper classes
        if (this.isMobile()) document.body.classList.add('is-mobile-device');
        if (this.isTabletOrBelow()) document.body.classList.add('is-tablet-or-below');
        if (this.isDesktopOrAbove()) document.body.classList.add('is-desktop-or-above');
    }
    
    executeBreakpointCallbacks(newBreakpoint, oldBreakpoint) {
        // Execute callbacks for the new breakpoint
        if (this.callbacks[newBreakpoint]) {
            this.callbacks[newBreakpoint].forEach(callback => callback(oldBreakpoint));
        }
    }
    
    // Utility methods for breakpoint checking
    isMobile() {
        return this.currentBreakpoint === 'mobile';
    }
    
    isTablet() {
        return this.currentBreakpoint === 'tablet';
    }
    
    isDesktop() {
        return this.currentBreakpoint === 'desktop';
    }
    
    isLarge() {
        return this.currentBreakpoint === 'large' || this.currentBreakpoint === 'xlarge';
    }
    
    isTabletOrBelow() {
        return ['mobile', 'tablet'].includes(this.currentBreakpoint);
    }
    
    isDesktopOrAbove() {
        return ['desktop', 'large', 'xlarge'].includes(this.currentBreakpoint);
    }
    
    // Method to register callbacks for specific breakpoints
    onBreakpoint(breakpoint, callback) {
        if (this.callbacks[breakpoint]) {
            this.callbacks[breakpoint].push(callback);
        }
    }
    
    // Method to register resize callbacks
    onResize(callback) {
        this.callbacks.resize.push(callback);
    }
    
    // Method to get current screen info
    getScreenInfo() {
        return {
            width: window.innerWidth,
            height: window.innerHeight,
            breakpoint: this.currentBreakpoint,
            isMobile: this.isMobile(),
            isTablet: this.isTablet(),
            isDesktop: this.isDesktop(),
            isLarge: this.isLarge(),
            isTabletOrBelow: this.isTabletOrBelow(),
            isDesktopOrAbove: this.isDesktopOrAbove()
        };
    }
}

// Initialize responsive manager
const responsiveManager = new ResponsiveManager();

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

    // Enhanced Mobile menu functionality with responsive handling
    if (mobileMenuBtn && navContainer) {
        mobileMenuBtn.addEventListener('click', () => {
            navContainer.classList.toggle('active');
            mobileMenuBtn.classList.toggle('active');
            
            // Prevent body scroll when mobile menu is open
            if (responsiveManager.isTabletOrBelow()) {
                document.body.classList.toggle('menu-open', navContainer.classList.contains('active'));
            }
        });
    }

    // Enhanced dropdown handling with responsive behavior
    dropdowns.forEach(dropdown => {
        const dropdownToggle = dropdown.querySelector('.dropdown-toggle');
        if (dropdownToggle) {
            dropdownToggle.addEventListener('click', (e) => {
                if (responsiveManager.isTabletOrBelow()) {
                    e.preventDefault();
                    dropdown.classList.toggle('active');
                }
            });
        }
    });

    // Close mobile menu when clicking outside with responsive check
    document.addEventListener('click', (e) => {
        if (responsiveManager.isTabletOrBelow() && !e.target.closest('.navbar')) {
            if (navContainer) navContainer.classList.remove('active');
            if (mobileMenuBtn) mobileMenuBtn.classList.remove('active');
            dropdowns.forEach(dropdown => dropdown.classList.remove('active'));
            document.body.classList.remove('menu-open');
        }
    });

    // Responsive breakpoint callbacks for navigation behavior
    responsiveManager.onBreakpoint('desktop', () => {
        // When switching to desktop, ensure mobile menu is closed
        if (navContainer) navContainer.classList.remove('active');
        if (mobileMenuBtn) mobileMenuBtn.classList.remove('active');
        dropdowns.forEach(dropdown => dropdown.classList.remove('active'));
        document.body.classList.remove('menu-open');
    });

    responsiveManager.onBreakpoint('large', () => {
        // When switching to large screens, ensure mobile menu is closed
        if (navContainer) navContainer.classList.remove('active');
        if (mobileMenuBtn) mobileMenuBtn.classList.remove('active');
        dropdowns.forEach(dropdown => dropdown.classList.remove('active'));
        document.body.classList.remove('menu-open');
    });

    // Handle orientation changes on mobile devices
    window.addEventListener('orientationchange', () => {
        setTimeout(() => {
            if (responsiveManager.isMobile() && navContainer && navContainer.classList.contains('active')) {
                // Recalculate menu positioning after orientation change
                navContainer.style.height = `${window.innerHeight - 80}px`;
            }
        }, 100);
    });

    // Responsive grid and layout adjustments
    responsiveManager.onResize((breakpoint) => {
        // Adjust service grids based on breakpoint
        const serviceGrids = document.querySelectorAll('.services-grid, .service-grid');
        serviceGrids.forEach(grid => {
            grid.classList.remove('cols-1', 'cols-2', 'cols-3', 'cols-4');
            
            switch(breakpoint) {
                case 'mobile':
                    grid.classList.add('cols-1');
                    break;
                case 'tablet':
                    grid.classList.add('cols-2');
                    break;
                case 'desktop':
                    grid.classList.add('cols-3');
                    break;
                case 'large':
                case 'xlarge':
                    grid.classList.add('cols-4');
                    break;
            }
        });

        // Adjust modal sizes based on breakpoint
        const modals = document.querySelectorAll('.modal, .appointment-modal');
        modals.forEach(modal => {
            modal.classList.remove('modal-mobile', 'modal-tablet', 'modal-desktop', 'modal-large');
            modal.classList.add(`modal-${breakpoint}`);
        });

        // Adjust font sizes for better readability
        const heroTitles = document.querySelectorAll('.hero h1, .hero-title');
        heroTitles.forEach(title => {
            title.classList.remove('text-mobile', 'text-tablet', 'text-desktop', 'text-large');
            title.classList.add(`text-${breakpoint}`);
        });
    });

    // Initialize responsive features
    responsiveManager.onResize(responsiveManager.currentBreakpoint);

    // Expose responsive manager globally for other scripts
    window.responsiveManager = responsiveManager;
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

// Script tag for font awesome
// <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>