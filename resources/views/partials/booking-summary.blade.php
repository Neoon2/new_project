<!-- Booking Summary Modal -->
<div id="bookingSummaryModal" class="booking-summary-modal">
    <div class="booking-summary-overlay" onclick="closeBookingSummary()"></div>
    <div class="booking-summary-content">
        <div class="booking-summary-header">
            <h3><i class="fas fa-clipboard-list"></i> Booking Summary</h3>
            <button class="close-summary-btn" onclick="closeBookingSummary()" aria-label="Close">&times;</button>
        </div>
        <div class="booking-summary-body">
            <div class="summary-section">
                <h4><i class="fas fa-concierge-bell"></i> Service Details</h4>
                <div class="summary-item">
                    <span class="label">Service Type:</span>
                    <span class="value" id="summaryServiceType">-</span>
                </div>
                <div class="summary-item">
                    <span class="label">Service:</span>
                    <span class="value" id="summaryService">-</span>
                </div>
                <div class="summary-item">
                    <span class="label">Date & Time:</span>
                    <span class="value" id="summaryDateTime">-</span>
                </div>
                <div class="summary-item">
                    <span class="label">Duration:</span>
                    <span class="value" id="summaryHours">-</span>
                </div>
                <div class="summary-item">
                    <span class="label">Number of Pax:</span>
                    <span class="value" id="summaryPax">-</span>
                </div>
            </div>
            
            <div class="summary-section">
                <h4><i class="fas fa-map-marker-alt"></i> Location Details</h4>
                <div class="summary-item">
                    <span class="label">Address:</span>
                    <span class="value" id="summaryAddress">-</span>
                </div>
                <div class="summary-item">
                    <span class="label">Landmark:</span>
                    <span class="value" id="summaryLandmark">-</span>
                </div>
            </div>
            
            <div class="summary-section">
                <h4><i class="fas fa-user-friends"></i> Contact & Staff</h4>
                <div class="summary-item">
                    <span class="label">Contact Number:</span>
                    <span class="value" id="summaryContact">-</span>
                </div>
                <div class="summary-item">
                    <span class="label">Branch:</span>
                    <span class="value" id="summaryBranch">-</span>
                </div>
                <div class="summary-item">
                    <span class="label">Therapist:</span>
                    <span class="value" id="summaryTherapist">-</span>
                </div>
            </div>
            
            <div class="summary-section">
                <h4><i class="fas fa-money-bill"></i> Price</h4>
                <div class="summary-item">
                    <span class="label">Hours:</span>
                    <span class="value" id="summaryDurationCost">-</span>
                </div>
                <div class="summary-item">
                    <span class="label">Pax:</span>
                    <span class="value" id="summaryPaxCost">-</span>
                </div>
                <div class="summary-item">
                    <span class="label"><strong>Total:</strong></span>
                    <span class="value" id="summaryTotalPrice"><strong>-</strong></span>
                </div>
            </div>
        </div>
        <div class="booking-summary-footer">
            <button class="btn-secondary" onclick="closeBookingSummary()">
                <i class="fas fa-edit"></i> Edit Booking
            </button>
            <button class="btn-primary" onclick="confirmBooking()">
                <i class="fas fa-check"></i> Confirm Booking
            </button>
        </div>
    </div>
</div>

<!-- Success Notice Modal -->
<div id="successNotice" class="success-notice" style="display: none;">
    <div class="success-content">
        <i class="fas fa-check-circle"></i>
        <div>
            <h3>Success!</h3>
            <p>Appointment created successfully.</p>
        </div>
        <button class="close-success" onclick="closeSuccessNotice()">&times;</button>
    </div>
</div>

<style>
/* Booking Summary Modal Styles */
.booking-summary-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 10000;
    display: none;
    align-items: center;
    justify-content: center;
    animation: fadeIn 0.3s ease-out;
}

.booking-summary-modal.show {
    display: flex !important;
}

.booking-summary-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(5px);
}

.booking-summary-content {
    position: relative;
    background: white;
    border-radius: 16px;
    max-width: 500px;
    width: 90%;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    animation: slideUp 0.3s ease-out;
    z-index: 10001;
}

.booking-summary-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem 1.5rem 1rem 1.5rem;
    border-bottom: 1px solid #eee;
    background: linear-gradient(135deg, #178a4c 0%, #1abc9c 100%);
    color: white;
    border-radius: 16px 16px 0 0;
}

.booking-summary-header h3 {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.booking-summary-header h3 i {
    font-size: 1.3rem;
}

.close-summary-btn {
    background: rgba(255, 255, 255, 0.2);
    border: none;
    font-size: 1.5rem;
    color: white;
    cursor: pointer;
    padding: 0;
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.2s;
}

.close-summary-btn:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: scale(1.1);
}

.booking-summary-body {
    padding: 1.5rem;
}

.summary-section {
    margin-bottom: 1.5rem;
}

.summary-section:last-child {
    margin-bottom: 0;
}

.summary-section h4 {
    margin: 0 0 1rem 0;
    color: #333;
    font-size: 1.1rem;
    font-weight: 600;
    border-bottom: 2px solid #f4811e;
    padding-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.summary-section h4 i {
    color: #f4811e;
    font-size: 1rem;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 0.75rem;
    padding: 0.5rem 0;
    border-bottom: 1px solid #f8f9fa;
}

.summary-item:last-child {
    margin-bottom: 0;
    border-bottom: none;
}

.summary-item .label {
    font-weight: 500;
    color: #555;
    flex: 0 0 45%;
    font-size: 0.95rem;
}

.summary-item .value {
    color: #333;
    font-weight: 600;
    flex: 1;
    text-align: right;
    font-size: 0.95rem;
}


.booking-summary-footer {
    padding: 1rem 1.5rem 1.5rem 1.5rem;
    border-top: 1px solid #eee;
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
    background: #f8f9fa;
    border-radius: 0 0 16px 16px;
}

.btn-secondary {
    background: #6c757d;
    color: white;
    border: 1px solid #6c757d;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    font-size: 0.95rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-secondary:hover {
    background: #5a6268;
    border-color: #545b62;
    transform: translateY(-1px);
}

.btn-primary {
    background: #178a4c;
    color: white;
    border: 1px solid #178a4c;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    font-size: 0.95rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-primary:hover {
    background: #146b3a;
    border-color: #146b3a;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(23, 138, 76, 0.3);
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideUp {
    from { 
        transform: translateY(30px); 
        opacity: 0; 
    }
    to { 
        transform: translateY(0); 
        opacity: 1; 
    }
}

/* Responsive Design */
@media (max-width: 768px) {
    .booking-summary-content {
        width: 95%;
        margin: 1rem;
        max-height: 85vh;
    }

    .booking-summary-header {
        padding: 1rem 1rem 0.75rem 1rem;
    }

    .booking-summary-header h3 {
        font-size: 1.3rem;
    }

    .booking-summary-body {
        padding: 1rem;
    }

    .booking-summary-footer {
        padding: 0.75rem 1rem 1rem 1rem;
        flex-direction: column;
    }

    .btn-secondary,
    .btn-primary {
        width: 100%;
        text-align: center;
        justify-content: center;
    }

    .summary-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.25rem;
    }

    .summary-item .label {
        flex: none;
        font-size: 0.9rem;
    }

    .summary-item .value {
        flex: none;
        text-align: left;
        font-size: 0.9rem;
        font-weight: 700;
        color: #178a4c;
    }
}

@media (max-width: 480px) {
    .booking-summary-content {
        width: 98%;
        margin: 0.5rem;
    }

    .summary-section h4 {
        font-size: 1rem;
    }

    .summary-item .label,
    .summary-item .value {
        font-size: 0.85rem;
    }

    .booking-summary-header h3 {
        font-size: 1.2rem;
    }
}

/* Loading state */
.booking-summary-content.loading {
    opacity: 0.7;
    pointer-events: none;
}

.booking-summary-content.loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 30px;
    height: 30px;
    border: 3px solid #f3f3f3;
    border-top: 3px solid #178a4c;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    transform: translate(-50%, -50%);
}

@keyframes spin {
    0% { transform: translate(-50%, -50%) rotate(0deg); }
    100% { transform: translate(-50%, -50%) rotate(360deg); }
}

/* Success Notice Styles */
.success-notice {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 10000;
}

.success-content {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    display: flex;
    align-items: center;
    gap: 15px;
    max-width: 400px;
    position: relative;
    animation: slideIn 0.3s ease-out;
}

.success-content i {
    color: #22c55e;
    font-size: 2rem;
}

.success-content h3 {
    margin: 0 0 5px 0;
    color: #22c55e;
    font-size: 1.2rem;
    font-family: 'Poppins', sans-serif;
}

.success-content p {
    margin: 0;
    color: #666;
    font-family: 'Poppins', sans-serif;
}

.close-success {
    position: absolute;
    top: 10px;
    right: 15px;
    background: none;
    border: none;
    font-size: 1.5rem;
    color: #999;
    cursor: pointer;
    padding: 0;
    width: 25px;
    height: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.close-success:hover {
    color: #666;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

<script>
// Booking Summary Modal Functions
let currentFormType = '';
let currentFormData = {};

function showBookingSummary(formType) {
    console.log('showBookingSummary called with:', formType);
    currentFormType = formType;
    
    // Get form data based on type
    const form = document.getElementById(formType + 'ServiceForm');
    console.log('Form found:', form);
    if (!form) {
        console.error('Form not found:', formType + 'ServiceForm');
        alert('Form not found. Please try again.');
        return;
    }

    // Validate form first
    if (!validateBookingForm(form)) {
        return;
    }

    // Collect form data
    const formData = new FormData(form);
    currentFormData = {};
    
    for (let [key, value] of formData.entries()) {
        currentFormData[key] = value;
    }

    console.log('Form data collected:', currentFormData);

    // Populate summary modal
    populateSummaryModal(formType, currentFormData);
    
    // Show modal
    const modal = document.getElementById('bookingSummaryModal');
    console.log('Modal element:', modal);
    if (modal) {
        modal.classList.add('show');
        document.body.style.overflow = 'hidden'; // Prevent background scrolling
        console.log('Modal should be visible now');
    } else {
        console.error('Modal not found!');
        alert('Modal not found. Please refresh the page and try again.');
    }
}

function validateBookingForm(form) {
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    let firstInvalidField = null;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.style.borderColor = '#dc3545';
            field.style.boxShadow = '0 0 0 0.2rem rgba(220, 53, 69, 0.25)';
            isValid = false;
            if (!firstInvalidField) {
                firstInvalidField = field;
            }
        } else {
            field.style.borderColor = '#ccc';
            field.style.boxShadow = 'none';
        }
    });

    if (!isValid) {
        showValidationAlert('Please fill in all required fields before proceeding.');
        if (firstInvalidField) {
            firstInvalidField.focus();
        }
    }

    return isValid;
}

function populateSummaryModal(formType, data) {
    // Service Type
    document.getElementById('summaryServiceType').textContent = 
        formType === 'home' ? 'Home Service' : 'Hotel Service';

    // Service
    const serviceSelect = document.querySelector(`#${formType}ServiceForm select[name="service"]`);
    const serviceName = serviceSelect && serviceSelect.selectedIndex > 0 ? 
        serviceSelect.options[serviceSelect.selectedIndex].text : 'Not selected';
    document.getElementById('summaryService').textContent = serviceName;

    // Date & Time
    const dateTime = `${data.date || 'Not set'} at ${data.time || 'Not set'}`;
    document.getElementById('summaryDateTime').textContent = dateTime;

    // Hours
    document.getElementById('summaryHours').textContent = 
        data.hours ? `${data.hours} hour(s)` : 'Not set';

    // Pax
    document.getElementById('summaryPax').textContent = data.pax || 'Not set';

    // Address
    const address = formType === 'home' ? 
        (data.home_address || 'Not provided') : 
        (data.hotel_address || 'Not provided');
    document.getElementById('summaryAddress').textContent = address;

    // Landmark
    document.getElementById('summaryLandmark').textContent = data.landmark || 'Not provided';

    // Contact
    document.getElementById('summaryContact').textContent = data.contact_number || 'Not provided';

    // Branch
    const branchSelect = document.querySelector(`#${formType}ServiceForm select[name="branch"]`);
    const branchName = branchSelect && branchSelect.selectedIndex > 0 ? 
        branchSelect.options[branchSelect.selectedIndex].text : 'Not selected';
    document.getElementById('summaryBranch').textContent = branchName;

    // Therapist
    const therapistSelect = document.querySelector(`#${formType}ServiceForm select[name="therapist"]`);
    const therapistName = therapistSelect && therapistSelect.selectedIndex > 0 ? 
        therapistSelect.options[therapistSelect.selectedIndex].text : 'Not selected';
    document.getElementById('summaryTherapist').textContent = therapistName;

    // Calculate and display pricing
    calculateAndDisplayPricing(data.hours, data.pax);
}

function calculateAndDisplayPricing(hours, pax) {
    // Pricing logic: ₱500 per hour + ₱1000 per pax for 2 hours
    const hoursNum = parseInt(hours) || 0;
    const paxNum = parseInt(pax) || 0;
    
    // Duration cost: ₱500 per hour
    const durationCost = hoursNum * 500;
    
    // Pax cost: ₱1000 per pax for 2 hours (minimum)
    // If booking is for more than 2 hours, calculate proportionally
    const basePaxHours = 2;
    const paxCostPerHour = 1000 / basePaxHours; // ₱500 per pax per hour
    const paxCost = paxNum * paxCostPerHour * Math.max(hoursNum, basePaxHours);
    
    // Total cost
    const totalCost = durationCost + paxCost;
    
    // Format currency
    const formatCurrency = (amount) => `₱${amount.toLocaleString('en-PH')}`;
    
    // Update display
    document.getElementById('summaryDurationCost').textContent = 
        hoursNum > 0 ? `${formatCurrency(durationCost)} (${hoursNum}h × ₱500)` : 'Not calculated';
    
    document.getElementById('summaryPaxCost').textContent = 
        paxNum > 0 && hoursNum > 0 ? 
        `${formatCurrency(paxCost)} (${paxNum} pax × ${Math.max(hoursNum, basePaxHours)}h × ₱500)` : 
        'Not calculated';
    
    document.getElementById('summaryTotalPrice').textContent = 
        hoursNum > 0 && paxNum > 0 ? formatCurrency(totalCost) : 'Not calculated';
}

function closeBookingSummary() {
    const modal = document.getElementById('bookingSummaryModal');
    if (modal) {
        modal.classList.remove('show');
        document.body.style.overflow = ''; // Restore scrolling
    }
}

function confirmBooking() {
    // Add loading state
    const modalContent = document.querySelector('.booking-summary-content');
    modalContent.classList.add('loading');
    
    // Submit the actual form - try both appointment modal and hero modal forms
    let form = document.getElementById(currentFormType + 'ServiceForm');
    if (!form) {
        form = document.getElementById(currentFormType + 'Form');
    }
    
    if (form) {
        // Create a temporary form to submit with the collected data
        const tempForm = document.createElement('form');
        tempForm.method = 'POST';
        tempForm.action = form.action;
        tempForm.style.display = 'none';
        
        // Add CSRF token
        const csrfToken = form.querySelector('input[name="_token"]');
        if (csrfToken) {
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = csrfToken.value;
            tempForm.appendChild(csrfInput);
        }
        
        // Add all form data as hidden inputs
        for (let [key, value] of Object.entries(currentFormData)) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = value;
            tempForm.appendChild(input);
        }
        
        // Append to body and submit
        document.body.appendChild(tempForm);
        
        // Actually submit the form to the server
        tempForm.submit();
        
    } else {
        // If no form found, show error
        modalContent.classList.remove('loading');
        alert('Error: Could not find the booking form. Please try again.');
    }
}

// Validation Alert Function
function showValidationAlert(message) {
    // Create backdrop overlay
    let backdrop = document.createElement('div');
    backdrop.style.position = 'fixed';
    backdrop.style.top = '0';
    backdrop.style.left = '0';
    backdrop.style.width = '100%';
    backdrop.style.height = '100%';
    backdrop.style.backgroundColor = 'rgba(0, 0, 0, 0.4)';
    backdrop.style.zIndex = '10001';
    backdrop.style.opacity = '0';
    backdrop.style.transition = 'opacity 0.2s ease-in-out';
    backdrop.style.backdropFilter = 'blur(2px)';

    // Create alert box
    let alertBox = document.createElement('div');
    alertBox.style.position = 'fixed';
    alertBox.style.top = '50%';
    alertBox.style.left = '50%';
    alertBox.style.transform = 'translate(-50%, -50%) scale(0.8)';
    alertBox.style.width = '400px';
    alertBox.style.maxWidth = '90vw';
    alertBox.style.padding = '20px';
    alertBox.style.zIndex = '10002';
    alertBox.style.border = '3px solid #f44336';
    alertBox.style.backgroundColor = 'white';
    alertBox.style.boxShadow = '0 8px 32px rgba(0,0,0,0.3)';
    alertBox.style.borderRadius = '12px';
    alertBox.style.display = 'flex';
    alertBox.style.alignItems = 'center';
    alertBox.style.transition = 'all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1)';
    alertBox.style.gap = '15px';
    alertBox.style.opacity = '0';

    // Create icon container
    let iconDiv = document.createElement('div');
    iconDiv.style.display = 'flex';
    iconDiv.style.alignItems = 'center';
    iconDiv.style.justifyContent = 'center';
    iconDiv.style.width = '50px';
    iconDiv.style.height = '50px';
    iconDiv.style.borderRadius = '50%';
    iconDiv.style.backgroundColor = 'rgba(244, 67, 54, 0.15)';
    iconDiv.style.flexShrink = '0';

    // Icon
    let icon = document.createElement('span');
    icon.textContent = '⚠';
    icon.style.color = '#f44336';
    icon.style.fontSize = '24px';
    icon.style.fontWeight = 'bold';

    iconDiv.appendChild(icon);

    // Create text container
    let textDiv = document.createElement('div');
    textDiv.style.display = 'flex';
    textDiv.style.flexDirection = 'column';
    textDiv.style.flex = '1';

    // Title
    let title = document.createElement('span');
    title.textContent = 'Validation Error!';
    title.style.color = '#333';
    title.style.fontWeight = 'bold';
    title.style.fontSize = '18px';
    title.style.marginBottom = '5px';

    // Message
    let messageText = document.createElement('span');
    messageText.textContent = message;
    messageText.style.color = '#666';
    messageText.style.fontSize = '15px';
    messageText.style.lineHeight = '1.4';

    textDiv.appendChild(title);
    textDiv.appendChild(messageText);

    // Create close button
    let closeBtn = document.createElement('button');
    closeBtn.innerHTML = '×';
    closeBtn.style.position = 'absolute';
    closeBtn.style.top = '10px';
    closeBtn.style.right = '15px';
    closeBtn.style.background = 'none';
    closeBtn.style.border = 'none';
    closeBtn.style.fontSize = '24px';
    closeBtn.style.color = '#999';
    closeBtn.style.cursor = 'pointer';
    closeBtn.style.padding = '0';
    closeBtn.style.width = '30px';
    closeBtn.style.height = '30px';
    closeBtn.style.display = 'flex';
    closeBtn.style.alignItems = 'center';
    closeBtn.style.justifyContent = 'center';
    closeBtn.style.borderRadius = '50%';
    closeBtn.style.transition = 'all 0.2s ease';

    closeBtn.onmouseover = function() {
        this.style.backgroundColor = '#f0f0f0';
        this.style.color = '#333';
    };
    closeBtn.onmouseout = function() {
        this.style.backgroundColor = 'transparent';
        this.style.color = '#999';
    };

    // Assemble alert box
    alertBox.appendChild(iconDiv);
    alertBox.appendChild(textDiv);
    alertBox.appendChild(closeBtn);

    document.body.appendChild(backdrop);
    document.body.appendChild(alertBox);

    // Function to close notification
    function closeValidationAlert() {
        backdrop.style.opacity = '0';
        alertBox.style.opacity = '0';
        alertBox.style.transform = 'translate(-50%, -50%) scale(0.8)';
        setTimeout(() => {
            if (backdrop.parentNode) backdrop.remove();
            if (alertBox.parentNode) alertBox.remove();
        }, 200);
    }

    // Close button click handler
    closeBtn.onclick = closeValidationAlert;

    // Backdrop click handler
    backdrop.onclick = closeValidationAlert;

    // Prevent closing when clicking on the alert box itself
    alertBox.onclick = function(e) {
        e.stopPropagation();
    };

    // Show animation
    setTimeout(() => {
        backdrop.style.opacity = '1';
        alertBox.style.opacity = '1';
        alertBox.style.transform = 'translate(-50%, -50%) scale(1)';
    }, 50);

    // Auto remove after 4 seconds
    setTimeout(() => {
        closeValidationAlert();
    }, 4000);
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Close modal when clicking outside
    document.addEventListener('click', function(e) {
        const modal = document.getElementById('bookingSummaryModal');
        if (modal && e.target.classList.contains('booking-summary-overlay')) {
            closeBookingSummary();
        }
    });

    // Close modal when pressing Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeBookingSummary();
        }
    });
});

// Hero Modal Booking Summary Function
function showHeroBookingSummary(formType) {
    console.log('showHeroBookingSummary called with:', formType);
    currentFormType = formType;
    
    // Get hero modal form data
    const form = document.getElementById(formType + 'Form');
    console.log('Hero form found:', form);
    if (!form) {
        console.error('Hero form not found:', formType + 'Form');
        alert('Form not found. Please try again.');
        return;
    }

    // Validate form first
    if (!validateHeroBookingForm(form)) {
        return;
    }

    // Collect form data
    const formData = new FormData(form);
    currentFormData = {};
    
    for (let [key, value] of formData.entries()) {
        currentFormData[key] = value;
    }

    console.log('Hero form data collected:', currentFormData);

    // Populate summary modal with hero form data
    populateHeroSummaryModal(formType, currentFormData);
    
    // Show modal
    const modal = document.getElementById('bookingSummaryModal');
    console.log('Modal element:', modal);
    if (modal) {
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
        console.log('Modal should be visible now');
    } else {
        console.error('Modal not found!');
        alert('Modal not found. Please refresh the page and try again.');
    }
}

function validateHeroBookingForm(form) {
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    let firstInvalidField = null;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.style.borderColor = '#dc3545';
            field.style.boxShadow = '0 0 0 0.2rem rgba(220, 53, 69, 0.25)';
            isValid = false;
            if (!firstInvalidField) {
                firstInvalidField = field;
            }
        } else {
            field.style.borderColor = '#ccc';
            field.style.boxShadow = 'none';
        }
    });

    // Also check important dropdowns
    const importantSelects = form.querySelectorAll('select[name="service"], select[name="branch"], select[name="therapist"]');
    importantSelects.forEach(select => {
        if (!select.value || select.value === '') {
            select.style.borderColor = '#dc3545';
            select.style.boxShadow = '0 0 0 0.2rem rgba(220, 53, 69, 0.25)';
            isValid = false;
            if (!firstInvalidField) {
                firstInvalidField = select;
            }
        } else {
            select.style.borderColor = '#ccc';
            select.style.boxShadow = 'none';
        }
    });

    if (!isValid) {
        showValidationAlert('Please fill in all required fields before proceeding.');
        if (firstInvalidField) {
            firstInvalidField.focus();
        }
    }

    return isValid;
}

function populateHeroSummaryModal(formType, data) {
    // Service Type
    document.getElementById('summaryServiceType').textContent = 
        formType === 'home' ? 'Home Service' : 'Hotel Service';

    // Service
    const serviceSelect = document.querySelector(`#${formType}Form select[name="service"]`);
    const serviceName = serviceSelect && serviceSelect.selectedIndex > 0 ? 
        serviceSelect.options[serviceSelect.selectedIndex].text : 'Not selected';
    document.getElementById('summaryService').textContent = serviceName;

    // Date & Time
    const dateTime = `${data.date || 'Not set'} at ${data.time || 'Not set'}`;
    document.getElementById('summaryDateTime').textContent = dateTime;

    // Hours
    document.getElementById('summaryHours').textContent = 
        data.hours ? `${data.hours} hour(s)` : 'Not set';

    // Pax
    document.getElementById('summaryPax').textContent = data.pax || 'Not set';

    // Address
    const address = formType === 'home' ? 
        (data.home_address || 'Not provided') : 
        (data.hotel_address || 'Not provided');
    document.getElementById('summaryAddress').textContent = address;

    // Landmark
    document.getElementById('summaryLandmark').textContent = data.landmark || 'Not provided';

    // Contact
    document.getElementById('summaryContact').textContent = data.contact_number || 'Not provided';

    // Branch
    const branchSelect = document.querySelector(`#${formType}Form select[name="branch"]`);
    const branchName = branchSelect && branchSelect.selectedIndex > 0 ? 
        branchSelect.options[branchSelect.selectedIndex].text : 'Not selected';
    document.getElementById('summaryBranch').textContent = branchName;

    // Therapist
    const therapistSelect = document.querySelector(`#${formType}Form select[name="therapist"]`);
    const therapistName = therapistSelect && therapistSelect.selectedIndex > 0 ? 
        therapistSelect.options[therapistSelect.selectedIndex].text : 'Not selected';
    document.getElementById('summaryTherapist').textContent = therapistName;

    // Calculate and display pricing
    calculateAndDisplayPricing(data.hours, data.pax);
}

// Appointment Modal Booking Summary Function
function showAppointmentBookingSummary(formType) {
    console.log('showAppointmentBookingSummary called with:', formType);
    currentFormType = formType;
    
    // Get appointment modal form data
    const form = document.getElementById(formType + 'ServiceForm');
    console.log('Appointment form found:', form);
    if (!form) {
        console.error('Appointment form not found:', formType + 'ServiceForm');
        alert('Form not found. Please try again.');
        return;
    }

    // Validate form first
    if (!validateBookingForm(form)) {
        return;
    }

    // Collect form data
    const formData = new FormData(form);
    currentFormData = {};
    
    for (let [key, value] of formData.entries()) {
        currentFormData[key] = value;
    }

    console.log('Appointment form data collected:', currentFormData);

    // Populate summary modal with appointment form data
    populateAppointmentSummaryModal(formType, currentFormData);
    
    // Show modal
    const modal = document.getElementById('bookingSummaryModal');
    console.log('Modal element:', modal);
    if (modal) {
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
        console.log('Modal should be visible now');
    } else {
        console.error('Modal not found!');
        alert('Modal not found. Please refresh the page and try again.');
    }
}

function populateAppointmentSummaryModal(formType, data) {
    // Service Type
    document.getElementById('summaryServiceType').textContent = 
        formType === 'home' ? 'Home Service' : 'Hotel Service';

    // Service
    const serviceSelect = document.querySelector(`#${formType}ServiceForm select[name="service"]`);
    const serviceName = serviceSelect && serviceSelect.selectedIndex > 0 ? 
        serviceSelect.options[serviceSelect.selectedIndex].text : 'Not selected';
    document.getElementById('summaryService').textContent = serviceName;

    // Date & Time
    const dateTime = `${data.date || 'Not set'} at ${data.time || 'Not set'}`;
    document.getElementById('summaryDateTime').textContent = dateTime;

    // Hours
    document.getElementById('summaryHours').textContent = 
        data.hours ? `${data.hours} hour(s)` : 'Not set';

    // Pax
    document.getElementById('summaryPax').textContent = data.pax || 'Not set';

    // Address
    const address = formType === 'home' ? 
        (data.home_address || 'Not provided') : 
        (data.hotel_address || 'Not provided');
    document.getElementById('summaryAddress').textContent = address;

    // Landmark
    document.getElementById('summaryLandmark').textContent = data.landmark || 'Not provided';

    // Contact
    document.getElementById('summaryContact').textContent = data.contact_number || 'Not provided';

    // Branch
    const branchSelect = document.querySelector(`#${formType}ServiceForm select[name="branch"]`);
    const branchName = branchSelect && branchSelect.selectedIndex > 0 ? 
        branchSelect.options[branchSelect.selectedIndex].text : 'Not selected';
    document.getElementById('summaryBranch').textContent = branchName;

    // Therapist
    const therapistSelect = document.querySelector(`#${formType}ServiceForm select[name="therapist"]`);
    const therapistName = therapistSelect && therapistSelect.selectedIndex > 0 ? 
        therapistSelect.options[therapistSelect.selectedIndex].text : 'Not selected';
    document.getElementById('summaryTherapist').textContent = therapistName;

    // Calculate and display pricing
    calculateAndDisplayPricing(data.hours, data.pax);
}

// Success notice functionality
function showSuccessNotice() {
    const notice = document.getElementById('successNotice');
    if (notice) {
        notice.style.display = 'flex';
        // Auto hide after 5 seconds
        setTimeout(() => {
            closeSuccessNotice();
        }, 5000);
    }
}

function closeSuccessNotice() {
    const notice = document.getElementById('successNotice');
    if (notice) {
        notice.style.display = 'none';
    }
}

// Make functions globally available
window.showSuccessNotice = showSuccessNotice;
window.closeSuccessNotice = closeSuccessNotice;
</script>
