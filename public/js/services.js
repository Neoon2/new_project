document.addEventListener('DOMContentLoaded', () => {
    const bookButtons = document.querySelectorAll('.book-service-btn');
    
    bookButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            const serviceCard = e.target.closest('.service-card');
            const serviceName = serviceCard.querySelector('.service-title').textContent;
            const servicePrice = serviceCard.querySelector('.service-price').textContent;
            
            // Store selected service details for booking process
            localStorage.setItem('selectedService', JSON.stringify({
                name: serviceName,
                price: servicePrice,
                duration: serviceCard.querySelector('.service-duration').textContent
            }));
            
            // Redirect to booking page or open booking modal
            // window.location.href = 'booking.html';
            // Or trigger your booking modal
            if (typeof openBookingModal === 'function') {
                openBookingModal();
            }
        });
    });
});