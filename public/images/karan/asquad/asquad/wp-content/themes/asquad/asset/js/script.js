document.addEventListener("DOMContentLoaded", () => {
  tailwind.config = {
    darkMode: "class",
    theme: {
      extend: {
        colors: {
          primary: "#090830",
          secondary: "#c872de",
          accent: "#03052c",
          light: "#FFFFFF",
        },
        fontFamily: {
          sans: ["Poppins", "sans-serif"],
          heading: ["Montserrat", "sans-serif"],
          logo: ['"Dancing Script"', "cursive"],
        },
        keyframes: {
          danceSpin: {
            "0%, 100%": { transform: "rotate(0deg)" },
            "25%": { transform: "rotate(5deg)" },
            "50%": { transform: "rotate(-5deg)" },
            "75%": { transform: "rotate(5deg)" },
          },
          wave: {
            "0%, 100%": { transform: "rotate(0deg)" },
            "25%": { transform: "rotate(5deg)" },
            "50%": { transform: "rotate(-5deg)" },
          },
        },
      },
    },
  };

  // Initialize AOS
  AOS.init({
    duration: 800,
    easing: "ease-in-out",
    once: false,
    offset: 100,
  });

  // Dark mode toggle
  const toggle = document.getElementById("toggle");
  const toggleMobile = document.getElementById("toggle-mobile");

  // Check for saved user preference or use color scheme preference
  if (
    localStorage.getItem("color-theme") === "dark" ||
    (!localStorage.getItem("color-theme") &&
      window.matchMedia("(prefers-color-scheme: dark)").matches)
  ) {
    document.documentElement.classList.add("dark");
    toggle.checked = true;
    toggleMobile.checked = true;
  } else {
    document.documentElement.classList.remove("dark");
    toggle.checked = false;
    toggleMobile.checked = false;
  }

  // Toggle dark mode
  function toggleDarkMode() {
    if (document.documentElement.classList.contains("dark")) {
      document.documentElement.classList.remove("dark");
      localStorage.setItem("color-theme", "light");
    } else {
      document.documentElement.classList.add("dark");
      localStorage.setItem("color-theme", "dark");
    }
  }

  toggle.addEventListener("change", toggleDarkMode);
  toggleMobile.addEventListener("change", toggleDarkMode);

  // Mobile menu toggle
  const mobileMenuButton = document.getElementById("mobile-menu-button");
  const mobileMenu = document.getElementById("mobile-menu");

  mobileMenuButton.addEventListener("click", () => {
    mobileMenuButton.classList.toggle("active");
    mobileMenu.classList.toggle("open");
  });

  // Close mobile menu when clicking on a link
  document.querySelectorAll("#mobile-menu a").forEach((link) => {
    link.addEventListener("click", () => {
      mobileMenuButton.classList.remove("active");
      mobileMenu.classList.remove("open");
    });
  });

  // Initialize Swipers
  const classesSwiper = new Swiper(".classes-swiper", {
    slidesPerView: 1,
    spaceBetween: 20,
    pagination: {
      el: ".classes-swiper .swiper-pagination",
      clickable: true,
    },
    breakpoints: {
      640: {
        slidesPerView: 2,
      },
      1024: {
        slidesPerView: 3,
      },
    },
  });

  const instructorsSwiperMobile = new Swiper(".instructors-swiper-mobile", {
    slidesPerView: 1,
    spaceBetween: 20,
    effect: "cards",
    pagination: {
      el: ".instructors-swiper-mobile .swiper-pagination",
      type: "fraction", // Displays a progress bar
      clickable: true,
    },
    loop: true, // Infinite loop
    autoplay: {
      delay: 5000, // Delay between slides in milliseconds
      disableOnInteraction: false, // Keep autoplay running even when user interacts with the swiper
    },
  });

  const testimonialsSwiper = new Swiper(".testimonials-swiper", {
    slidesPerView: 1,
    spaceBetween: 20,
    pagination: {
      el: ".testimonials-swiper .swiper-pagination",
      clickable: true,
    },
    breakpoints: {
      1024: {
        slidesPerView: 2,
      },
    },
  });

  // Intro Timeline
  const introTimeline = anime.timeline({
    easing: "easeOutExpo",
    duration: 2000,
  });

  // Add fade-in animation for the intro screen
  introTimeline.add({
    targets: "#intro-screen",
    opacity: [0, 1],
  });

  // Wave animations
  // const waveConfigs = [
  //   { selector: "#wave-1", duration: 8000, delay: 0 },
  //   { selector: "#wave-2", duration: 10000, delay: 1000 },
  //   { selector: "#wave-3", duration: 12000, delay: 2000 },
  // ];

  // waveConfigs.forEach(({ selector, duration, delay }) => {
  //   anime({
  //     targets: selector,
  //     translateX: ["-100%", "100%"],
  //     duration,
  //     delay,
  //     easing: "linear",
  //     loop: true,
  //   });
  // });

  // Main intro animation timeline
  const timeline = anime.timeline();

  // 1. Welcome Animation (Bounce-in)
  timeline.add({
    targets: "#welcome-text .letter",
    translateY: [-100, 0],
    opacity: [0, 1],
    easing: "easeOutBounce",
    duration: 800,
    delay: anime.stagger(30),
  });

  // 2. Studio Name Animation (Pop + Flip)
  timeline.add({
    targets: "#studio-name .letter",
    opacity: [0, 1],
    rotateY: [-180, 0],
    duration: 1000,
    delay: anime.stagger(40),
    easing: "easeOutBack",
    loop: true,
  });

  // 3. Subtitle Animation (Wave)
  timeline.add({
    targets: "#subtitle .letter",
    opacity: [0, 1],
    translateY: [-10, 10],
    duration: 820,
    direction: "alternate",
    loop: true,
    delay: anime.stagger(20),
    easing: "easeInOutSine",
  });

  // Transition from intro to main content
  setTimeout(() => {
    anime({
      targets: "#intro-screen",
      opacity: 0,
      duration: 800,
      easing: "easeInOutQuad",
      complete: function () {
        const intro = document.getElementById("intro-screen");
        const main = document.getElementById("main-content");
        intro.style.display = "none";
        main.style.visibility = "visible";

        anime({
          targets: "#main-content",
          opacity: 1,
          duration: 700,
          easing: "easeInOutQuad",
        });
      },
    });
  }, 4000); // Adjust buffer time if needed

  // Skip intro on click
  document
    .getElementById("intro-screen")
    .addEventListener("click", function () {
      anime({
        targets: "#intro-screen",
        opacity: 0,
        duration: 500,
        easing: "easeInOutQuad",
        complete: function () {
          document.getElementById("intro-screen").style.display = "none";
          document.getElementById("main-content").style.visibility = "visible";
          anime({
            targets: "#main-content",
            opacity: 1,
            duration: 800,
          });
        },
      });
    });

  // Select all counter elements
  const counters = document.querySelectorAll(".counter");

  // Function to animate counter
  const animateCounter = (counter, target) => {
    let currentValue = 0;
    const increment = target / 100; // Increment by a percentage to create a smooth animation
    const interval = setInterval(() => {
      currentValue += increment;
      if (currentValue >= target) {
        currentValue = target; // Ensure we reach the target exactly
        clearInterval(interval);
      }
      counter.innerText = Math.floor(currentValue);
    }, 25); // Update every 10ms
  };

  // Observer to trigger the counter animation when the section is in view
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          const counter = entry.target;
          const target = parseInt(counter.getAttribute("data-target"));
          counter.innerText = 0; // Reset counter before animation
          animateCounter(counter, target);
        }
      });
    },
    {
      threshold: 0.5, // Trigger when 50% of the element is visible
    }
  );

  // Observe each counter
  counters.forEach((counter) => observer.observe(counter));

  // Get all navigation links
  const navLinks = document.querySelectorAll(".desktop-nav a, .mobile-menu a");

  // Get the current page URL
  const currentUrl = window.location.href;

  // Loop through each link to check if its href matches the current URL
  navLinks.forEach((link) => {
    // If the link's href matches the current URL, add the 'active' class
    if (currentUrl.includes(link.href)) {
      link.classList.add("nav-link-active");
    }
  });

  // Animated number counters
  anime({
    targets: "#yearsCounter",
    round: 1,
    easing: "easeOutExpo",
    duration: 2000,
  });

  anime({
    targets: "#studentsCounter",
    round: 1,
    easing: "easeOutExpo",
    duration: 2500,
    delay: 300,
  });

  // Initialize lazy loading
  const lazyLoadInstance = new LazyLoad({
    elements_selector: ".lazy",
    callback_loaded: (el) => {
      anime({
        targets: el,
        opacity: [0, 1],
        duration: 1000,
        easing: "easeOutExpo",
      });
    },
  });

  // Initialize Swipers
  const sliderSwiper = new Swiper(".sliderSwiper", {
    loop: true,
    effect: "cube",
    autoplay: {
      delay: 5000,
      disableOnInteraction: false,
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    speed: 1500,
  });



  // portolio filter
  const filterBtns = document.querySelectorAll(".filter-btn");
  const portfolioItems = document.querySelectorAll(".portfolio-item");

  filterBtns.forEach((btn) => {
    btn.addEventListener("click", function () {
      alert("hello");
      // Update active button
      filterBtns.forEach((b) =>
        b.classList.remove(
          "active",
          "bg-primary-500",
          "dark:bg-secondary-600",
          "text-white"
        )
      );
      filterBtns.forEach((b) =>
        b.classList.add(
          "bg-gray-200",
          "dark:bg-gray-700",
          "text-gray-800",
          "dark:text-gray-200"
        )
      );

      this.classList.add(
        "active",
        "bg-primary-500",
        "dark:bg-secondary-600",
        "text-white"
      );
      this.classList.remove(
        "bg-gray-200",
        "dark:bg-gray-700",
        "text-gray-800",
        "dark:text-gray-200"
      );

      // Filter items
      const filter = this.getAttribute("data-filter");

      portfolioItems.forEach((item) => {
        if (filter === "all" || item.getAttribute("data-category") === filter) {
          item.style.display = "block";
          anime({
            targets: item,
            opacity: [0, 1],
            duration: 600,
            easing: "easeInOutQuad",
          });
        } else {
          item.style.display = "none";
        }
      });
    });
  });
});

window.addEventListener('load', function() {
  // Runs after all assets (images, styles, etc.) are loaded
  AOS.refresh(); // Helpful if AOS calculations depend on image sizes
});

/**
 * AOS DOM Change Observer
 * Automatically refreshes AOS when dynamic content is added/updated
 */

// Initialize AOS with your preferred settings
function initAOS() {
  if (typeof AOS !== 'undefined') {
    AOS.init({
      duration: 800,
      easing: 'ease-in-out',
      once: false,
      offset: 100,
      // Add your other AOS config options here
    });
  }
}

// Create a MutationObserver to watch for DOM changes
function setupAOSObserver() {
  // Debounce function to prevent excessive refreshes
  function debounce(func, wait) {
    let timeout;
    return function() {
      const context = this, args = arguments;
      clearTimeout(timeout);
      timeout = setTimeout(() => func.apply(context, args), wait);
    };
  }

  // Function to refresh AOS with debouncing
  const refreshAOS = debounce(() => {
    if (typeof AOS !== 'undefined') {
      AOS.refresh();
      console.log('AOS refreshed due to DOM changes');
    }
  }, 1200); // 300ms debounce time

  // Configuration for the observer:
  const observerConfig = {
    childList: true,    // Observe direct children
    subtree: true,      // Observe all descendants
    attributes: true,   // Observe attribute changes
    characterData: true,// Observe text content changes
    attributeFilter: ['class', 'style'] // Only watch these attributes
  };

  // Create the observer instance
  const observer = new MutationObserver((mutations) => {
    let shouldRefresh = false;
    
    // Check if mutations are relevant for AOS
    mutations.forEach((mutation) => {
      // Check for added nodes that might need animation
      if (mutation.addedNodes.length > 0) {
        shouldRefresh = true;
      }
      
      // Check for attribute changes that might affect positioning
      if (mutation.type === 'attributes') {
        shouldRefresh = true;
      }
    });

    if (shouldRefresh) {
      refreshAOS();
    }
  });

  // Start observing the entire document body
  observer.observe(document.body, observerConfig);

  // Return the observer in case you need to disconnect it later
  return observer;
}

// Initialize everything when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
  // First initialization
  initAOS();
  
  // Set up the observer
  const aosObserver = setupAOSObserver();
  
  // Optional: Clean up observer when leaving page
  window.addEventListener('beforeunload', () => {
    aosObserver.disconnect();
  });
});

// Special handling for WordPress ACF
if (typeof acf !== 'undefined') {
  // Refresh AOS when ACF loads new content
  acf.addAction('load', function() {
    if (typeof AOS !== 'undefined') AOS.refresh();
  });
  
  // Refresh AOS when ACF appends new content
  acf.addAction('append', function() {
    if (typeof AOS !== 'undefined') AOS.refresh();
  });
  
  // For flexible content layouts
  acf.addAction('append_layout', function() {
    if (typeof AOS !== 'undefined') AOS.refresh();
  });
}

// Fallback for AJAX loaded content (like in-page forms)
document.addEventListener('ajaxComplete', function() {
  if (typeof AOS !== 'undefined') AOS.refresh();
});