document.addEventListener('DOMContentLoaded', function() {
    // Function to create mobile navbar
    const createMobileNavbar = () => {
        const mobileNavbar = document.createElement('div');
        mobileNavbar.className = 'mobile-navbar';
        mobileNavbar.innerHTML = `
            <div class="mobile-nav-items">
                <a href="desboard.html" class="mobile-nav-item">
                    <i class="fas fa-home"></i>
                    <span>Home</span>
                </a>
                <a href="orders.html" class="mobile-nav-item active">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Orders</span>
                </a>
                <a href="earnings.html" class="mobile-nav-item">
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
    };

    // Function to toggle sidebar
    const toggleSidebar = () => {
        const sidebar = document.querySelector('.sidebar');
        sidebar.classList.toggle('active');
    };

    // Function to close sidebar when clicking outside
    const closeSidebarOnClickOutside = (event) => {
        const sidebar = document.querySelector('.sidebar');
        const menuToggle = document.querySelector('.menu-toggle');
        const isClickInsideSidebar = sidebar.contains(event.target);
        const isClickOnMenuToggle = menuToggle.contains(event.target) || document.querySelector('.menu-toggle-btn').contains(event.target);

        if (!isClickInsideSidebar && !isClickOnMenuToggle && sidebar.classList.contains('active')) {
            sidebar.classList.remove('active');
        }
    };

    // Create mobile navbar
    createMobileNavbar();

    // Add menu toggle to header
    const headerLeft = document.querySelector('.header-left');
    const menuToggle = document.createElement('div');
    menuToggle.className = 'menu-toggle';
    menuToggle.innerHTML = '<i class="fas fa-bars"></i>';
    headerLeft.prepend(menuToggle);

    // Toggle sidebar functionality
    menuToggle.addEventListener('click', toggleSidebar);
    document.querySelector('.menu-toggle-btn').addEventListener('click', toggleSidebar);

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', closeSidebarOnClickOutside);
});
