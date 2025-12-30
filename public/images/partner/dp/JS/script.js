// Update current date and time
function updateDateTime() {
    const now = new Date();
    
    // Format date: e.g., "Wednesday, April 17, 2025"
    const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const formattedDate = now.toLocaleDateString('en-US', dateOptions);
    
    // Format time: e.g., "10:30 AM"
    const timeOptions = { hour: 'numeric', minute: '2-digit', hour12: true };
    const formattedTime = now.toLocaleTimeString('en-US', timeOptions);
    
    document.getElementById('current-date').textContent = formattedDate;
    document.getElementById('current-time').textContent = formattedTime;
}

// Update time every minute
updateDateTime();
setInterval(updateDateTime, 60000);

// Mobile sidebar functionality
document.addEventListener('DOMContentLoaded', function() {
    // Create mobile navbar
    const mobileNavbar = document.createElement('div');
    mobileNavbar.className = 'mobile-navbar';
    mobileNavbar.innerHTML = `
        <div class="mobile-nav-items">
            <a href="desboard.html" class="mobile-nav-item active">
                <i class="fas fa-home"></i>
                <span>Home</span>
            </a>
            <a href="orders.html" class="mobile-nav-item">
                <i class="fas fa-calendar-alt"></i>
                <span>Orders</span>
            </a>
            <a href="#" class="mobile-nav-item">
                <i class="fas fa-wallet"></i>
                <span>Earnings</span>
            </a>
            <a href="#" class="mobile-nav-item menu-toggle-btn">
                <i class="fas fa-bars"></i>
                <span>Menu</span>
            </a>
        </div>
    `;
    
    document.body.appendChild(mobileNavbar);
    
    // Add menu toggle to header
    const headerLeft = document.querySelector('.header-left');
    const menuToggle = document.createElement('div');
    menuToggle.className = 'menu-toggle';
    menuToggle.innerHTML = '<i class="fas fa-bars"></i>';
    headerLeft.prepend(menuToggle);
    
    // Toggle sidebar functionality
    const sidebar = document.querySelector('.sidebar');
    const toggleSidebar = () => {
        sidebar.classList.toggle('active');
    };
    
    menuToggle.addEventListener('click', toggleSidebar);
    document.querySelector('.menu-toggle-btn').addEventListener('click', toggleSidebar);
    
    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(event) {
        const isClickInsideSidebar = sidebar.contains(event.target);
        const isClickOnMenuToggle = menuToggle.contains(event.target) || 
                                   document.querySelector('.menu-toggle-btn').contains(event.target);
        
        if (!isClickInsideSidebar && !isClickOnMenuToggle && sidebar.classList.contains('active')) {
            sidebar.classList.remove('active');
        }
    });
});

// Service acceptance logic
document.getElementById('accept-btn').addEventListener('click', function() {
    document.getElementById('new-request-section').style.display = 'none';
    document.getElementById('current-appointment-section').style.display = 'block';
});

// Rejection modal logic
document.getElementById('reject-btn').addEventListener('click', function() {
    document.getElementById('rejection-modal').style.display = 'flex';
});

document.getElementById('cancel-reject-btn').addEventListener('click', function() {
    document.getElementById('rejection-modal').style.display = 'none';
});

document.getElementById('confirm-reject-btn').addEventListener('click', function() {
    document.getElementById('rejection-modal').style.display = 'none';
    // Here you would typically send the rejection reason to the server
    // For demo purposes, we'll just hide the request section
    document.getElementById('new-request-section').style.display = 'none';
});

// Other reason textarea toggle
const rejectionReasons = document.querySelectorAll('input[name="rejection-reason"]');
rejectionReasons.forEach(reason => {
    reason.addEventListener('change', function() {
        if (this.value === 'other') {
            document.getElementById('other-reason-container').style.display = 'block';
        } else {
            document.getElementById('other-reason-container').style.display = 'none';
        }
    });
});

// Complete service logic
document.getElementById('complete-service-btn').addEventListener('click', function() {
    document.getElementById('current-appointment-section').style.display = 'none';
    document.getElementById('otp-section').style.display = 'block';
});

// OTP verification logic
const otpInputs = [
    document.getElementById('otp1'),
    document.getElementById('otp2'),
    document.getElementById('otp3'),
    document.getElementById('otp4')
];

// Auto-move to next input after entering a digit
otpInputs.forEach((input, index) => {
    input.addEventListener('input', function() {
        if (this.value && index < otpInputs.length - 1) {
            otpInputs[index + 1].focus();
        }
    });
    
    // Handle backspace
    input.addEventListener('keydown', function(e) {
        if (e.key === 'Backspace' && !this.value && index > 0) {
            otpInputs[index - 1].focus();
        }
    });
});

// Verify OTP button logic
document.getElementById('verify-otp-btn').addEventListener('click', function() {
    const enteredOtp = otpInputs.map(input => input.value).join('');
    
    // For demo, we'll consider "1234" as the correct OTP
    if (enteredOtp === "1234") {
        document.getElementById('otp-section').style.display = 'none';
        document.getElementById('completed-modal').style.display = 'flex';
    } else {
        alert("Invalid OTP! Please try again.");
        // Reset OTP inputs
        otpInputs.forEach(input => input.value = '');
        otpInputs[0].focus();
    }
});

// Back to dashboard button
document.getElementById('done-btn').addEventListener('click', function() {
    document.getElementById('completed-modal').style.display = 'none';
    // Reset the appointment flow for demo purposes
});

// Navigation button (would typically open maps)
document.getElementById('navigate-btn').addEventListener('click', function() {
    // For demo, just show an alert
    alert("Opening navigation to customer's location...");
});     
