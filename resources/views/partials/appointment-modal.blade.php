<!-- Appointment Modal Component -->
<div id="appointmentModal" class="appointment-modal" style="display: none;">
  <div class="appointment-modal-overlay"></div>
  <div class="appointment-modal-content">
    <div class="appointment-modal-header">
      <h3>Book an Appointment</h3>
      <button id="closeAppointmentModal" class="close-btn">
        <i class="fas fa-times"></i>
      </button>
    </div>
    <div class="appointment-modal-body">
      <div class="service-type-tabs">
        <button id="homeTabBtn" class="service-tab active" type="button" data-type="home">Home</button>
        <button id="hotelTabBtn" class="service-tab" type="button" data-type="hotel">Hotel</button>
      </div>
      
      <!-- Home Service Form -->
      <form class="service-form tab-form" id="homeServiceForm" action="{{ route('appointment.store.home') }}" method="POST" style="display: block;">
        @csrf
        <input type="hidden" name="type" value="home">
        
        <div class="form-group">
          <label>Date & Time <span class="note">(8:00 AM - 3:00 AM)</span></label>
          <div class="datetime-group">
            <input type="date" name="date" required onchange="validateModalDateTime(this, 'home')">
            <input type="time" name="time" required onchange="validateModalDateTime(this, 'home')">
          </div>
          <div id="modalHomeDateTimeError" class="datetime-error-notice" style="display: none; color: #e74c3c; font-size: 12px; margin-top: 4px; font-weight: 500;"></div>
        </div>
        
        <div class="form-row">
          <div class="form-group">
            <label>Contact #</label>
            <input type="tel" name="contact_number" placeholder="+63" required>
          </div>
          <div class="form-group">
            <label>Pax <span style="color: #7f8c8d; font-size: 11px;">(1-3 people only)</span></label>
            <input type="number" name="pax" min="1" max="3" required onchange="validateModalPax(this, 'home'); updatePricePreview('home')" oninput="validateModalPax(this, 'home'); updatePricePreview('home')">
            <div id="modalHomePaxError" class="pax-error-notice" style="display: none; color: #e74c3c; font-size: 11px; margin-top: 2px; font-weight: 500;">⚠️ Booking is limited to 1-3 people only</div>
          </div>
        </div>
        
        <div class="form-group">
          <label>Address</label>
          <input type="text" name="home_address" placeholder="St, Brgy, City" required>
        </div>
        
        <div class="form-group">
          <label>Landmark <span class="required">*Required</span></label>
          <input type="text" name="landmark" required>
        </div>
        
        <div class="form-row">
          <div class="form-group">
            <label>Service Offer</label>
            <select name="service" required id="homeServiceSelect">
              <option value="">Select Service</option>
              @foreach(\App\Models\Service::where('is_active', true)->get() as $service)
                <option value="{{ $service->id }}">{{ $service->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label>Hours <span class="note">*Min 2H, Max 3H</span></label>
            <input type="number" name="hours" min="2" max="3" required onchange="validateModalHours(this, 'home'); updatePricePreview('home')" oninput="validateModalHours(this, 'home'); updatePricePreview('home')">
            <div id="modalHomeHoursError" class="hours-error-notice" style="display: none; color: #e74c3c; font-size: 12px; margin-top: 4px; font-weight: 500;">⚠️ Maximum booking is 3 hours only</div>
          </div>
        </div>
        
        
        <div class="form-row">
          <div class="form-group">
            <label>Branch</label>
            <select name="branch" id="modalHomeBranchSelect" onchange="loadModalTherapistsByBranch('modalHome')" required>
              <option value="">Select Branch</option>
            </select>
          </div>
          <div class="form-group">
            <label>Therapist</label>
            <select name="therapist" id="modalHomeTherapistSelect" required>
              <option value="">Select Therapist</option>
            </select>
          </div>
        </div>
        
        <button type="submit" class="submit-btn">Book Appointment</button>
      </form>
      
      <!-- Hotel Service Form -->
      <form class="service-form tab-form" id="hotelServiceForm" action="{{ route('appointment.store.hotel') }}" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="type" value="hotel">
        
        <div class="form-group">
          <label>Date & Time <span class="note">(8:00 AM - 3:00 AM)</span></label>
          <div class="datetime-group">
            <input type="date" name="date" required onchange="validateModalDateTime(this, 'hotel')">
            <input type="time" name="time" required onchange="validateModalDateTime(this, 'hotel')">
          </div>
          <div id="modalHotelDateTimeError" class="datetime-error-notice" style="display: none; color: #e74c3c; font-size: 12px; margin-top: 4px; font-weight: 500;"></div>
        </div>
        
        <div class="form-row">
          <div class="form-group">
            <label>Contact #</label>
            <input type="tel" name="contact_number" placeholder="+63" required>
          </div>
          <div class="form-group">
            <label>Pax <span style="color: #7f8c8d; font-size: 11px;">(1-3 people only)</span></label>
            <input type="number" name="pax" min="1" max="3" required onchange="validateModalPax(this, 'hotel'); updatePricePreview('hotel')" oninput="validateModalPax(this, 'hotel'); updatePricePreview('hotel')">
            <div id="modalHotelPaxError" class="pax-error-notice" style="display: none; color: #e74c3c; font-size: 11px; margin-top: 2px; font-weight: 500;">⚠️ Booking is limited to 1-3 people only</div>
          </div>
        </div>
        
        <div class="form-group">
          <label>Hotel & Room Number</label>
          <input type="text" name="hotel_address" placeholder="Hotel & Room Number" required>
        </div>
        
        <div class="form-group">
          <label>Landmark <span class="required">*Required</span></label>
          <input type="text" name="landmark" required>
        </div>
        
        <div class="form-row">
          <div class="form-group">
            <label>Service Offer</label>
            <select name="service" required id="hotelServiceSelect">
              <option value="">Select Service</option>
              @foreach(\App\Models\Service::where('is_active', true)->get() as $service)
                <option value="{{ $service->id }}">{{ $service->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label>Hours <span class="note">*Min 2H, Max 3H</span></label>
            <input type="number" name="hours" min="2" max="3" required onchange="validateModalHours(this, 'hotel'); updatePricePreview('hotel')" oninput="validateModalHours(this, 'hotel'); updatePricePreview('hotel')">
            <div id="modalHotelHoursError" class="hours-error-notice" style="display: none; color: #e74c3c; font-size: 12px; margin-top: 4px; font-weight: 500;">⚠️ Maximum booking is 3 hours only</div>
          </div>
        </div>
        
        
        <div class="form-row">
          <div class="form-group">
            <label>Branch</label>
            <select name="branch" id="modalHotelBranchSelect" onchange="loadModalTherapistsByBranch('modalHotel')" required>
              <option value="">Select Branch</option>
            </select>
          </div>
          <div class="form-group">
            <label>Therapist</label>
            <select name="therapist" id="modalHotelTherapistSelect" required>
              <option value="">Select Therapist</option>
            </select>
          </div>
        </div>
        
        <button type="submit" class="submit-btn">Book Appointment</button>
      </form>
    </div>
  </div>
</div>

<style>
/* Appointment Modal Styles - Right to Left Sliding Animation */
.appointment-modal {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: 9999;
  display: flex;
  align-items: center;
  justify-content: flex-end;
  visibility: hidden;
  opacity: 0;
  transition: visibility 0s linear 0.4s, opacity 0.4s ease-in-out;
}

.appointment-modal.show {
  visibility: visible;
  opacity: 1;
  transition: visibility 0s linear 0s, opacity 0.4s ease-in-out;
}

.appointment-modal-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.6);
  backdrop-filter: blur(5px);
  cursor: pointer;
}

.appointment-modal-content {
  position: relative;
  background: #d8d6d6;
  padding: 20px;
  border-radius: 20px 0 0 20px;
  box-shadow: -10px 0 40px rgba(0,0,0,0.15);
  width: 420px;
  max-width: 95vw;
  height: 100vh;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
  transform: translateX(100%);
  transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.appointment-modal.show .appointment-modal-content {
  transform: translateX(0);
}

.appointment-modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
  padding-bottom: 15px;
  border-bottom: 2px solid rgba(0,0,0,0.1);
}

.appointment-modal-header h3 {
  margin: 0;
  font-size: 20px;
  font-weight: 700;
  color: #333;
  font-family: 'Poppins', sans-serif;
}

.close-btn {
  background: rgba(255,255,255,0.8);
  border: none;
  font-size: 22px;
  color: #666;
  cursor: pointer;
  padding: 8px;
  border-radius: 50%;
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.3s ease;
}

.close-btn:hover {
  background: rgba(255,255,255,1);
  color: #f4811e;
  transform: rotate(90deg);
}

.appointment-modal-body {
  flex: 1;
  overflow-y: auto;
  padding-right: 5px;
}

.service-type-tabs {
  display: flex;
  justify-content: center;
  margin-bottom: 20px;
  gap: 8px;
  background: rgba(255,255,255,0.3);
  padding: 8px;
  border-radius: 12px;
}

.service-tab {
  font-size: 15px;
  font-weight: 600;
  padding: 10px 20px;
  border-radius: 8px;
  border: none;
  background: rgba(255,255,255,0.5);
  color: #666;
  min-width: 100px;
  cursor: pointer;
  transition: all 0.3s ease;
  font-family: 'Poppins', sans-serif;
}

.service-tab.active {
  background: #f4811e !important;
  color: #fff !important;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(244, 129, 30, 0.3);
}

.service-tab:hover:not(.active) {
  background: rgba(255,255,255,0.8);
  color: #f4811e;
  transform: translateY(-1px);
}

.service-form {
  width: 100%;
  animation: fadeIn 0.3s ease-in-out;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

.form-group {
  margin-bottom: 15px;
}

.form-group label {
  display: block;
  font-size: 14px;
  color: #333;
  margin-bottom: 6px;
  font-weight: 600;
  font-family: 'Poppins', sans-serif;
}

.required {
  color: #e74c3c;
  font-weight: 400;
  font-size: 12px;
}

.note {
  font-size: 11px;
  color: #7f8c8d;
  font-weight: 400;
}

.form-group input,
.form-group select {
  width: 100%;
  padding: 12px;
  font-size: 14px;
  border-radius: 8px;
  border: 2px solid rgba(255,255,255,0.5);
  background: rgba(255,255,255,0.9);
  box-sizing: border-box;
  transition: all 0.3s ease;
  font-family: 'Poppins', sans-serif;
}

.form-group input:focus,
.form-group select:focus {
  outline: none;
  border-color: #f4811e;
  background: #fff;
  box-shadow: 0 0 0 3px rgba(244, 129, 30, 0.1);
  transform: translateY(-1px);
}

.datetime-group {
  display: flex;
  gap: 10px;
}

.datetime-group input {
  flex: 1;
}

.form-row {
  display: flex;
  gap: 12px;
  margin-bottom: 15px;
}

.form-row .form-group {
  flex: 1;
  margin-bottom: 0;
}

.submit-btn {
  width: 100%;
  background: linear-gradient(135deg, #1abc9c 0%, #16a085 100%);
  color: #fff;
  font-size: 16px;
  font-weight: 700;
  padding: 15px;
  border-radius: 12px;
  border: none;
  cursor: pointer;
  transition: all 0.3s ease;
  margin-top: 20px;
  font-family: 'Poppins', sans-serif;
  text-transform: uppercase;
  letter-spacing: 1px;
}

.submit-btn:hover {
  background: linear-gradient(135deg, #16a085 0%, #1abc9c 100%);
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(26, 188, 156, 0.3);
}

.submit-btn:active {
  transform: translateY(0);
}

.submit-btn:disabled {
  background: #95a5a6;
  cursor: not-allowed;
  transform: none;
  box-shadow: none;
}

/* Custom Scrollbar */
.appointment-modal-content::-webkit-scrollbar {
  width: 8px;
}

.appointment-modal-content::-webkit-scrollbar-track {
  background: rgba(0,0,0,0.1);
  border-radius: 4px;
}

.appointment-modal-content::-webkit-scrollbar-thumb {
  background: rgba(244, 129, 30, 0.6);
  border-radius: 4px;
}

.appointment-modal-content::-webkit-scrollbar-thumb:hover {
  background: rgba(244, 129, 30, 0.8);
}

/* Responsive Design */
@media (max-width: 768px) {
  .appointment-modal-content {
    width: 100vw;
    border-radius: 0;
    padding: 15px;
  }
  
  .appointment-modal-header h3 {
    font-size: 18px;
  }
  
  .service-tab {
    font-size: 14px;
    padding: 8px 16px;
    min-width: 85px;
  }
  
  .form-group label {
    font-size: 13px;
  }
  
  .form-group input,
  .form-group select {
    font-size: 14px;
    padding: 10px;
  }
  
  .submit-btn {
    font-size: 15px;
    padding: 12px;
  }
}

@media (max-width: 480px) {
  .form-row {
    flex-direction: column;
    gap: 15px;
  }
  
  .datetime-group {
    flex-direction: column;
  }
  
  .service-type-tabs {
    flex-direction: column;
    gap: 5px;
  }
  
  .service-tab {
    width: 100%;
  }
}

/* Loading State */
.submit-btn.loading {
  opacity: 0.7;
  pointer-events: none;
}

.submit-btn.loading::after {
  content: '';
  position: absolute;
  top: 50%;
  left: 50%;
  width: 16px;
  height: 16px;
  border: 2px solid transparent;
  border-top: 2px solid white;
  border-radius: 50%;
  animation: spin 1s linear infinite;
  transform: translate(-50%, -50%);
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* Price Preview Styles */
.price-preview {
  margin: 10px 0;
  padding: 10px;
  background: #f5f5f5;
  border: 1px solid #ccc;
  border-radius: 5px;
}

.price-breakdown {
  display: flex;
  flex-direction: column;
  gap: 5px;
}

.price-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 3px 0;
  font-size: 0.9rem;
}

.price-item span:first-child {
  color: #333;
}

.price-item span:last-child {
  color: #333;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const modal = document.getElementById('appointmentModal');
  const closeBtn = document.getElementById('closeAppointmentModal');
  const overlay = document.querySelector('.appointment-modal-overlay');
  const homeTab = document.getElementById('homeTabBtn');
  const hotelTab = document.getElementById('hotelTabBtn');
  const homeForm = document.getElementById('homeServiceForm');
  const hotelForm = document.getElementById('hotelServiceForm');
  
  // Set minimum date to today for all date inputs
  function setMinimumDates() {
    const dateInputs = document.querySelectorAll('#appointmentModal input[type="date"]');
    const today = new Date().toISOString().split('T')[0];
    dateInputs.forEach(input => {
      input.min = today;
    });
  }
  
  // Tab switching functionality
  function initializeTabs() {
    if (homeTab && hotelTab && homeForm && hotelForm) {
      homeTab.addEventListener('click', function() {
        homeTab.classList.add('active');
        hotelTab.classList.remove('active');
        homeForm.style.display = 'block';
        hotelForm.style.display = 'none';
      });

      hotelTab.addEventListener('click', function() {
        hotelTab.classList.add('active');
        homeTab.classList.remove('active');
        homeForm.style.display = 'none';
        hotelForm.style.display = 'block';
      });
    }
  }
  
  // Open modal function
  window.openAppointmentModal = function() {
    if (modal) {
      modal.style.display = 'flex';
      document.body.style.overflow = 'hidden';
      setMinimumDates();
      setTimeout(() => {
        modal.classList.add('show');
      }, 10);
    }
  };
  
  // Close modal function
  window.closeAppointmentModal = function() {
    if (modal) {
      modal.classList.remove('show');
      setTimeout(() => {
        modal.style.display = 'none';
        document.body.style.overflow = '';
        // Reset forms
        if (homeForm) homeForm.reset();
        if (hotelForm) hotelForm.reset();
        // Reset to home tab
        if (homeTab && hotelTab && homeForm && hotelForm) {
          homeTab.classList.add('active');
          hotelTab.classList.remove('active');
          homeForm.style.display = 'block';
          hotelForm.style.display = 'none';
        }
      }, 400);
    }
  };
  
  // Event listeners for closing modal
  if (closeBtn) {
    closeBtn.addEventListener('click', closeAppointmentModal);
  }
  
  if (overlay) {
    overlay.addEventListener('click', closeAppointmentModal);
  }
  
  // Close modal on Escape key
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && modal && modal.classList.contains('show')) {
      closeAppointmentModal();
    }
  });
  
  // Universal button detection and binding
  function bindBookingButtons() {
    // Find all buttons that should trigger the modal
    const buttonSelectors = [
      'button[class*="book"]',
      'button[class*="appointment"]',
      '.book-btn',
      '.appointment-btn',
      '.book-service-btn'
    ];
    
    // Also find buttons by text content
    const allButtons = document.querySelectorAll('button, .btn, a[role="button"]');
    
    allButtons.forEach(button => {
      const text = button.textContent.trim().toLowerCase();
      const isBookingButton = text.includes('book now') || 
                             text.includes('book an appointment') || 
                             text.includes('book appointment') ||
                             text === 'book' ||
                             button.matches(buttonSelectors.join(','));
      
      // Exclude hero appointment modal buttons
      const isHeroButton = button.classList.contains('hero-book-btn') || 
                          button.closest('.hero-appointment-modal');
      
      if (isBookingButton && !button.closest('#appointmentModal') && !isHeroButton) {
        // Remove existing event listeners to prevent duplicates
        button.removeEventListener('click', handleBookingClick);
        button.addEventListener('click', handleBookingClick);
      }
    });
  }
  
  // Handle booking button clicks
  function handleBookingClick(e) {
    e.preventDefault();
    e.stopPropagation();
    openAppointmentModal();
  }
  
  // Form submission handling
  function initializeFormHandling() {
    const forms = document.querySelectorAll('#homeServiceForm, #hotelServiceForm');
    forms.forEach(form => {
      form.addEventListener('submit', function(e) {
        e.preventDefault(); // Prevent default form submission
        
        const submitBtn = form.querySelector('.submit-btn');
        if (submitBtn) {
          submitBtn.classList.add('loading');
          submitBtn.disabled = true;
        }
        
        // Determine form type
        const formType = form.id === 'homeServiceForm' ? 'home' : 'hotel';
        
        // Show booking summary instead of direct submission
        setTimeout(() => {
          if (submitBtn) {
            submitBtn.classList.remove('loading');
            submitBtn.disabled = false;
          }
          showAppointmentBookingSummary(formType);
        }, 500); // Small delay for better UX
      });
    });
  }
  
  // Modal Hours Validation Function
  function validateModalHours(input, formType) {
    const hours = parseInt(input.value);
    const errorDiv = document.getElementById('modal' + (formType === 'home' ? 'Home' : 'Hotel') + 'HoursError');
    const submitBtn = input.closest('form').querySelector('.submit-btn');
    
    if (hours > 3) {
      // Show error notice
      errorDiv.style.display = 'block';
      input.style.borderColor = '#e74c3c';
      input.style.backgroundColor = '#fdf2f2';
      
      // Disable submit button
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.5';
        submitBtn.style.cursor = 'not-allowed';
      }
      
      // Reset to maximum allowed value after a brief moment
      setTimeout(() => {
        input.value = 3;
        errorDiv.style.display = 'none';
        input.style.borderColor = '';
        input.style.backgroundColor = '';
        
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.style.opacity = '1';
          submitBtn.style.cursor = 'pointer';
        }
        
        // Update price preview after reset
        updatePricePreview(formType);
      }, 2000); // Show notice for 2 seconds
    } else if (hours >= 2 && hours <= 3) {
      // Valid range - hide error and enable submit
      errorDiv.style.display = 'none';
      input.style.borderColor = '';
      input.style.backgroundColor = '';
      
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.style.opacity = '1';
        submitBtn.style.cursor = 'pointer';
      }
    } else if (hours < 2 && hours > 0) {
      // Below minimum
      input.style.borderColor = '#f39c12';
      input.style.backgroundColor = '#fef9e7';
      
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.5';
        submitBtn.style.cursor = 'not-allowed';
      }
    }
  }
  
  // Make validateModalHours globally available
  window.validateModalHours = validateModalHours;

  // Modal Date & Time Validation Function
  function validateModalDateTime(input, formType) {
    const form = input.closest('form');
    const dateInput = form.querySelector('input[name="date"]');
    const timeInput = form.querySelector('input[name="time"]');
    const errorDiv = document.getElementById('modal' + (formType === 'home' ? 'Home' : 'Hotel') + 'DateTimeError');
    const submitBtn = form.querySelector('.submit-btn');
    
    if (!dateInput.value || !timeInput.value) {
      return; // Don't validate if either field is empty
    }
    
    const selectedDate = new Date(dateInput.value);
    const selectedTime = timeInput.value;
    const now = new Date();
    const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
    
    // Parse selected time
    const [hours, minutes] = selectedTime.split(':').map(Number);
    const selectedDateTime = new Date(selectedDate);
    selectedDateTime.setHours(hours, minutes, 0, 0);
    
    let errorMessage = '';
    let isValid = true;
    
    // Check if date is in the past
    if (selectedDate < today) {
      errorMessage = '⚠️ Cannot book appointments for past dates';
      isValid = false;
    }
    // Check if date is today but time has passed
    else if (selectedDate.getTime() === today.getTime() && selectedDateTime <= now) {
      errorMessage = '⚠️ Cannot book appointments for past times';
      isValid = false;
    }
    // Check if time is within allowed hours (8:00 AM to 3:00 AM)
    else if (!isTimeInAllowedRange(hours)) {
      errorMessage = '⚠️ Booking hours: 8:00 AM - 3:00 AM only';
      isValid = false;
    }
    
    if (!isValid) {
      // Show error
      errorDiv.textContent = errorMessage;
      errorDiv.style.display = 'block';
      dateInput.style.borderColor = '#e74c3c';
      timeInput.style.borderColor = '#e74c3c';
      dateInput.style.backgroundColor = '#fdf2f2';
      timeInput.style.backgroundColor = '#fdf2f2';
      
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.5';
        submitBtn.style.cursor = 'not-allowed';
      }
    } else {
      // Valid - hide error
      errorDiv.style.display = 'none';
      dateInput.style.borderColor = '';
      timeInput.style.borderColor = '';
      dateInput.style.backgroundColor = '';
      timeInput.style.backgroundColor = '';
      
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.style.opacity = '1';
        submitBtn.style.cursor = 'pointer';
      }
    }
  }
  
  // Helper function to check if time is in allowed range (8:00 AM to 3:00 AM)
  function isTimeInAllowedRange(hours) {
    // 8:00 AM (8) to 11:59 PM (23) OR 12:00 AM (0) to 3:00 AM (3)
    return (hours >= 8 && hours <= 23) || (hours >= 0 && hours <= 3);
  }
  
  // Make validateModalDateTime globally available
  window.validateModalDateTime = validateModalDateTime;
  window.isTimeInAllowedRange = isTimeInAllowedRange;

  // Price calculation function
  function updatePricePreview(formType) {
    const form = document.getElementById(formType + 'ServiceForm');
    if (!form) return;
    
    const hoursInput = form.querySelector('input[name="hours"]');
    const paxInput = form.querySelector('input[name="pax"]');
    const pricePreview = document.getElementById(formType + 'PricePreview');
    
    const hours = parseInt(hoursInput.value) || 0;
    const pax = parseInt(paxInput.value) || 0;
    
    if (hours > 0 && pax > 0) {
      // Pricing logic: ₱500 per hour + ₱1000 per pax for 2 hours
      const durationCost = hours * 500;
      
      // Pax cost: ₱1000 per pax for 2 hours (minimum)
      // If booking is for more than 2 hours, calculate proportionally
      const basePaxHours = 2;
      const paxCostPerHour = 1000 / basePaxHours; // ₱500 per pax per hour
      const paxCost = pax * paxCostPerHour * Math.max(hours, basePaxHours);
      
      const totalCost = durationCost + paxCost;
      
      // Format currency
      const formatCurrency = (amount) => `₱${amount.toLocaleString('en-PH')}`;
      
      // Update display
      document.getElementById(formType + 'DurationCost').textContent = 
        `${formatCurrency(durationCost)} (${hours}h × ₱500)`;
      
      document.getElementById(formType + 'PaxCost').textContent = 
        `${formatCurrency(paxCost)} (${pax} pax × ${Math.max(hours, basePaxHours)}h × ₱500)`;
      
      document.getElementById(formType + 'TotalCost').textContent = formatCurrency(totalCost);
      
      // Show price preview
      pricePreview.style.display = 'block';
    } else {
      // Hide price preview if inputs are incomplete
      pricePreview.style.display = 'none';
    }
  }
  
  // Modal Pax Validation Function
  function validateModalPax(input, formType) {
    const pax = parseInt(input.value);
    const errorDiv = document.getElementById('modal' + (formType === 'home' ? 'Home' : 'Hotel') + 'PaxError');
    const submitBtn = input.closest('form').querySelector('button[type="submit"]');
    
    if (pax < 1 || pax > 3) {
      // Show error notice
      errorDiv.style.display = 'block';
      input.style.borderColor = '#e74c3c';
      input.style.backgroundColor = '#fdf2f2';
      
      // Disable submit button
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.5';
        submitBtn.style.cursor = 'not-allowed';
      }
      
      // Reset to valid range after a brief moment
      setTimeout(() => {
        if (pax < 1) {
          input.value = 1;
        } else if (pax > 3) {
          input.value = 3;
        }
        errorDiv.style.display = 'none';
        input.style.borderColor = '';
        input.style.backgroundColor = '';
        
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.style.opacity = '1';
          submitBtn.style.cursor = 'pointer';
        }
      }, 2000); // Show notice for 2 seconds
    } else {
      // Valid range - hide error and enable submit
      errorDiv.style.display = 'none';
      input.style.borderColor = '';
      input.style.backgroundColor = '';
      
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.style.opacity = '1';
        submitBtn.style.cursor = 'pointer';
      }
    }
  }

  // Make functions globally available
  window.updatePricePreview = updatePricePreview;
  window.validateModalPax = validateModalPax;

  // Load all available branches for modal
  async function loadModalBranches() {
    try {
      const response = await fetch('/api/branches');
      const data = await response.json();
      
      if (data.success) {
        const modalHomeBranchSelect = document.getElementById('modalHomeBranchSelect');
        const modalHotelBranchSelect = document.getElementById('modalHotelBranchSelect');
        
        // Clear existing options (keep default)
        if (modalHomeBranchSelect) {
          modalHomeBranchSelect.innerHTML = '<option value="">Select Branch</option>';
          data.branches.forEach(branch => {
            const option = new Option(branch.label, branch.value);
            modalHomeBranchSelect.appendChild(option);
          });
        }
        
        if (modalHotelBranchSelect) {
          modalHotelBranchSelect.innerHTML = '<option value="">Select Branch</option>';
          data.branches.forEach(branch => {
            const option = new Option(branch.label, branch.value);
            modalHotelBranchSelect.appendChild(option);
          });
        }
      }
    } catch (error) {
      console.error('Error loading branches:', error);
    }
  }

  // Load therapists based on selected branch for modal
  async function loadModalTherapistsByBranch(formType) {
    const branchSelect = document.getElementById(formType + 'BranchSelect');
    const therapistSelect = document.getElementById(formType + 'TherapistSelect');
    const selectedBranch = branchSelect.value;
    
    // Clear therapist options
    therapistSelect.innerHTML = '<option value="">Select Therapist</option>';
    
    if (!selectedBranch) {
      return;
    }
    
    try {
      const response = await fetch(`/api/therapists/branch/${selectedBranch}`);
      const data = await response.json();
      
      if (data.success) {
        // Add therapist options (only active therapists)
        data.therapists.forEach(therapist => {
          if (therapist.is_active && therapist.status === 'Available') {
            const option = new Option(therapist.name, therapist.id);
            therapistSelect.appendChild(option);
          }
        });
        
        if (data.therapists.length === 0) {
          const option = new Option('No therapists available', '');
          option.disabled = true;
          therapistSelect.appendChild(option);
        }
      }
    } catch (error) {
      console.error('Error loading therapists:', error);
      const option = new Option('Error loading therapists', '');
      option.disabled = true;
      therapistSelect.appendChild(option);
    }
  }

  // Make functions globally available
  window.loadModalTherapistsByBranch = loadModalTherapistsByBranch;

  // Initialize everything
  initializeTabs();
  bindBookingButtons();
  initializeFormHandling();
  loadModalBranches();
  
  // Re-bind buttons when new content is loaded (for dynamic content)
  const observer = new MutationObserver(function(mutations) {
    mutations.forEach(function(mutation) {
      if (mutation.type === 'childList' && mutation.addedNodes.length > 0) {
        setTimeout(bindBookingButtons, 100);
      }
    });
  });
  
  observer.observe(document.body, {
    childList: true,
    subtree: true
  });
});
</script>
