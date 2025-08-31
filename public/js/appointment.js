document.addEventListener('DOMContentLoaded', function() {
    // DOM Elements
    const appointBtn = document.getElementById('appointBtn');
    const appointmentModal = document.getElementById('appointmentModal');
    const closeModalBtn = document.getElementById('closeAppointmentModal');
    const homeTab = document.getElementById('openHomeBtn');
    const hotelTab = document.getElementById('openHotelBtn');
    const homeForm = document.getElementById('homeForm');
    const hotelForm = document.getElementById('hotelForm');

    // Initialize date inputs
    const dateInputs = document.querySelectorAll('input[type="date"]');
    const today = new Date().toISOString().split('T')[0];
    dateInputs.forEach(input => {
        input.min = today;
    });

    // Open modal
    if (appointBtn && appointmentModal) {
        appointBtn.addEventListener('click', () => {
            appointmentModal.classList.add('active');
            // Default to Home tab
            homeTab.classList.add('active');
            hotelTab.classList.remove('active');
            homeForm.style.display = 'block';
            hotelForm.style.display = 'none';
        });
    }

    // Close modal
    if (closeModalBtn && appointmentModal) {
        closeModalBtn.addEventListener('click', () => {
            appointmentModal.classList.remove('active');
        });
    }

    // Close modal when clicking outside
    if (appointmentModal) {
        appointmentModal.addEventListener('click', (e) => {
            if (e.target === appointmentModal) {
                appointmentModal.classList.remove('active');
            }
        });
    }

    // Tab switching
    if (homeTab && hotelTab) {
        homeTab.addEventListener('click', () => {
            homeTab.classList.add('active');
            hotelTab.classList.remove('active');
            homeForm.style.display = 'block';
            hotelForm.style.display = 'none';
        });

        hotelTab.addEventListener('click', () => {
            hotelTab.classList.add('active');
            homeTab.classList.remove('active');
            homeForm.style.display = 'none';
            hotelForm.style.display = 'block';
        });
    }

    // Form submissions
    [homeForm, hotelForm].forEach(form => {
        if (form) {
            form.addEventListener('submit', (e) => {
            });
        }
    });

    function handleBooking(therapistId) {
        const therapist = findTherapistById(therapistId);
        if (therapist) {
            // Store therapist details in sessionStorage for appointment form
            sessionStorage.setItem('selectedTherapist', JSON.stringify({
                id: therapist.id,
                name: therapist.name,
                branch: therapist.branch,
                specialties: therapist.specialties
            }));

            // Check if user is logged in (you should implement this check based on your authentication system)
            const isLoggedIn = checkUserLogin(); // Implement this function based on your auth system

            if (isLoggedIn) {
                // Redirect to appointment page
                window.location.href = '../appointment.html';
            } else {
                // Show login modal if user is not logged in
                openModal('loginModal');
                // Add message to inform user they need to login first
                const loginForm = document.getElementById('loginForm');
                const message = document.createElement('div');
                message.className = 'info-message';
                message.textContent = 'Please login to book an appointment';
                message.style.textAlign = 'center';
                message.style.marginBottom = '1rem';
                message.style.color = '#f4811e';
                loginForm.insertBefore(message, loginForm.firstChild);
            }
        }
    }

    // Function to check if user is logged in
    function checkUserLogin() {
        // Implement your login check logic here
        // For example, check if there's a valid token in localStorage
        return localStorage.getItem('userToken') !== null;
    }

    // Update login form submission
    document.getElementById('loginForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const email = document.getElementById('loginEmail').value;
        const password = document.getElementById('loginPassword').value;

        try {
            // Implement your login logic here
            // For example:
            const response = await loginUser(email, password);
            if (response.success) {
                closeModal('loginModal');
                // If there's a stored therapist, redirect to appointment page
                if (sessionStorage.getItem('selectedTherapist')) {
                    window.location.href = '../appointment.html';
                }
            } else {
                showError('loginEmailError', 'Invalid credentials');
            }
        } catch (error) {
            showError('loginEmailError', 'Login failed. Please try again.');
        }
    });

    // Helper function to show errors
    function showError(elementId, message) {
        const errorElement = document.getElementById(elementId);
        errorElement.textContent = message;
        errorElement.style.display = 'block';
    }
});