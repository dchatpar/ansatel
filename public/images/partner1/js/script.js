document.addEventListener('DOMContentLoaded', function() {
     // Load default page (dashboard)
     loadPage('dashboard');
     
     // Bottom navigation functionality
     const navItems = document.querySelectorAll('.nav-item');
     
     navItems.forEach(item => {
         item.addEventListener('click', function() {
             // Remove active class from all nav items
             navItems.forEach(i => i.classList.remove('active'));
             
             // Add active class to clicked nav item
             this.classList.add('active');
             
             // Load corresponding page
             loadPage(this.dataset.page);
         });
     });
     
     // Top right menu toggle
     const menuToggle = document.querySelectorAll('.menu-toggle')[1];
     menuToggle.addEventListener('click', function() {
         alert('Menu options would appear here');
     });
 });
 
 function loadPage(pageName) {
     const contentDiv = document.getElementById('content');
     
     // Clear current content
     contentDiv.innerHTML = '';
     
     // Load the HTML file for the requested page
     fetch(`${pageName}.html`)
         .then(response => response.text())
         .then(html => {
             contentDiv.innerHTML = html;
             // Add active class to the loaded page
             const page = contentDiv.querySelector('.page');
             if (page) {
                 page.classList.add('active');
             }
         })
         .catch(error => {
             console.error('Error loading page:', error);
             contentDiv.innerHTML = '<p>Error loading page. Please try again.</p>';
         });
 }