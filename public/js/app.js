// ======================= HEADER JS START =======================
document.addEventListener("DOMContentLoaded", function () {
  const submenuToggles = document.querySelectorAll(".dropdown-submenu > .dropdown-toggle");
  submenuToggles.forEach(function (el) {
    el.addEventListener("click", function (e) {
      if (window.innerWidth < 992) {
        e.preventDefault();
        e.stopPropagation();
        const parentUl = el.closest('ul');
        if (parentUl) {
          Array.from(parentUl.querySelectorAll('.dropdown-submenu')).forEach(function (sib) {
            if (sib !== el.parentElement) {
              sib.classList.remove('show');
              const sibMenu = sib.querySelector('.dropdown-menu');
              if (sibMenu) sibMenu.classList.remove('show');
            }
          });
        }
        const parentLi = el.parentElement;
        parentLi.classList.toggle('show');
        const nested = parentLi.querySelector('.dropdown-menu');
        if (nested) nested.classList.toggle('show');
      }
    });
  });

  const navbarCollapse = document.getElementById('navbarNav');
  if (navbarCollapse) {
    navbarCollapse.addEventListener('hide.bs.collapse', function () {
      document.querySelectorAll('.dropdown-submenu.show').forEach(function (el) {
        el.classList.remove('show');
        const m = el.querySelector('.dropdown-menu'); if (m) m.classList.remove('show');
      });
    });
  }

  window.addEventListener('resize', function () {
    if (window.innerWidth >= 992) {
      document.querySelectorAll('.dropdown-submenu.show').forEach(function (el) {
        el.classList.remove('show');
        const m = el.querySelector('.dropdown-menu'); if (m) m.classList.remove('show');
      });
      document.querySelectorAll('.dropdown-menu').forEach(function (m) {
        m.classList.remove('show');
      });
    }
  });
});
// ======================= HEADER JS END =======================


// ======================= YEAR BUTTONS =======================
document.addEventListener('DOMContentLoaded', function() {
  const yearButtonsContainer = document.getElementById('yearButtons');
  const yearContentContainer = document.getElementById('yearContent');

  if (yearButtonsContainer && yearContentContainer) {
    yearButtonsContainer.addEventListener('click', function (event) {
      const clickedButton = event.target.closest('button');
      if (!clickedButton) return;

      const targetYear = clickedButton.dataset.year;

      const activeButton = yearButtonsContainer.querySelector('.active');
      if (activeButton) activeButton.classList.remove('active');
      clickedButton.classList.add('active');

      const activeContent = yearContentContainer.querySelector('.active');
      if (activeContent) activeContent.classList.remove('active');

      const targetContent = yearContentContainer.querySelector(`.year-content[data-year="${targetYear}"]`);
      if (targetContent) targetContent.classList.add('active');
    });
  }
});

// ======================= REVEAL ON SCROLL =======================
document.addEventListener('DOMContentLoaded', function() {
  const reveals = document.querySelectorAll(".reveal-left, .reveal-right, .reveal-up");
  const revealOnScroll = () => {
    reveals.forEach(el => {
      const rect = el.getBoundingClientRect();
      if (rect.top < window.innerHeight - 100) {
        el.classList.add("reveal-visible");
      }
    });
  };
  window.addEventListener("scroll", revealOnScroll);
  revealOnScroll();
});

// ======================= COUNT-UP ANIMATION =======================
document.addEventListener('DOMContentLoaded', function() {
  const counters = document.querySelectorAll(".count");
  let started = false;
  function animateCount() {
    if (started) return;
    const statsSection = document.querySelector(".about-stats-adv");
    if (!statsSection) return;
    const sectionTop = statsSection.getBoundingClientRect().top;
    if (sectionTop < window.innerHeight) {
      counters.forEach(counter => {
        const target = +counter.getAttribute("data-target");
        let count = 0;
        const speed = target / 60;
        const update = () => {
          if (count < target) {
            count += speed;
            counter.textContent = Math.floor(count);
            requestAnimationFrame(update);
          } else {
            counter.textContent = target;
          }
        };
        update();
      });
      started = true;
    }
  }
  window.addEventListener("scroll", animateCount);
});

// ======================= NAV TABS =======================
document.addEventListener('DOMContentLoaded', function() {
  const navTabs = document.querySelectorAll('.nav-tab');
  const contentItems = document.querySelectorAll('.content-item');

  navTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      const contentId = tab.getAttribute('data-content');

      navTabs.forEach(item => item.classList.remove('active'));
      contentItems.forEach(item => item.classList.remove('active'));

      tab.classList.add('active');
      const targetContent = document.getElementById(contentId);
      if (targetContent) targetContent.classList.add('active');
    });
  });
});

// ======================= STAFFING / ACCORDIONS / GLIDER (Corrected to Prevent Forced Reflow) =======================
document.addEventListener('DOMContentLoaded', function () {
  const tabs = document.querySelectorAll('.tab-button');
  const contentPanes = document.querySelectorAll('.tab-content');
  const glider = document.querySelector('.liquid-glider');

  function updateGliderPosition(activeTab) {
    if (!glider || !activeTab) return;

    const activeTabParent = activeTab.parentElement;

    // --- BATCHING READS AND WRITES ---

    // 1. READ all geometric properties first.
    const measurements = {
      width: activeTabParent.offsetWidth,
      height: activeTabParent.offsetHeight,
      top: activeTabParent.offsetTop,
      left: activeTabParent.offsetLeft
    };

    // 2. Schedule the WRITE to the next animation frame.
    // This prevents the forced reflow.
    requestAnimationFrame(() => {
      glider.style.width = `${measurements.width + 10}px`;
      glider.style.height = `${measurements.height + 10}px`;
      glider.style.top = `${measurements.top - 5}px`;
      glider.style.left = `${measurements.left - 5}px`;
      glider.style.opacity = '1';
    });
  }

  tabs.forEach(tab => {
    tab.addEventListener('click', function() {
      // Perform all class changes (writes) first
      tabs.forEach(item => item.classList.remove('active'));
      contentPanes.forEach(item => item.classList.remove('active'));

      this.classList.add('active');
      const targetContent = document.getElementById(this.dataset.tab);
      if (targetContent) targetContent.classList.add('active');

      // Now update the glider
      updateGliderPosition(this);
    });
  });

  // Initial setup for the glider
  const initiallyActiveTab = document.querySelector('.tab-button.active');
  if (initiallyActiveTab) {
      // Use a small timeout to ensure initial layout is calculated
      setTimeout(() => updateGliderPosition(initiallyActiveTab), 50);
  }


  // Debounce the resize event to avoid excessive calculations
  let resizeTimer;
  window.addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
      const activeTab = document.querySelector('.tab-button.active');
      updateGliderPosition(activeTab);
    }, 100); // Only run the function 100ms after the user stops resizing
  });

  // Accordions (this code was fine)
  const accordionItems = document.querySelectorAll('.accordion-item');
  accordionItems.forEach(item => {
    const header = item.querySelector('.accordion-header');
    if (header) {
      header.addEventListener('click', () => {
        const isActive = item.classList.contains('active');
        accordionItems.forEach(otherItem => otherItem.classList.remove('active'));
        if (!isActive) item.classList.add('active');
      });
    }
  });
});


// ======================= CLOUD ANALYTICS / INTERSECTIONS =======================
document.addEventListener("DOMContentLoaded", function () {
  const animatedSections = document.querySelectorAll('.animated-card-section');
  const sectionObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) entry.target.classList.add('is-visible');
      else entry.target.classList.remove('is-visible');
    });
  }, { threshold: 0.1 });

  animatedSections.forEach(section => sectionObserver.observe(section));

  const basicRevealObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.reveal-basic').forEach(element => basicRevealObserver.observe(element));

  // Why Us accordion
  const whyAccordionItems = document.querySelectorAll('.why-us__accordion-item');
  const featureImages = document.querySelectorAll('.why-us__feature-image');
  whyAccordionItems.forEach(item => {
    const header = item.querySelector('.why-us__accordion-header');
    if (!header) return;
    header.addEventListener('click', () => {
      const targetId = item.dataset.feature;
      const isActive = item.classList.contains('active');
      whyAccordionItems.forEach(other => other.classList.remove('active'));
      if (!isActive) {
        item.classList.add('active');
        featureImages.forEach(img => img.classList.remove('active'));
        const targetImg = document.getElementById(targetId + '-img');
        if (targetImg) targetImg.classList.add('active');
      }
    });
  });
});

// business solution script
document.addEventListener("DOMContentLoaded", function () {
    // Observer for the ON-SCROLL FLIP animation
    const animatedSections = document.querySelectorAll('.bs-animated-card-section');
    const sectionObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
            } else {
                entry.target.classList.remove('is-visible');
            }
        });
    }, { threshold: 0.1 });

    animatedSections.forEach(section => {
        sectionObserver.observe(section);
    });


    // Observer for the simple FADE-IN-UP animation (for headers, etc.)
    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    // This now only targets elements that SHOULDN'T flip
    document.querySelectorAll('.bs-reveal').forEach(element => {
        revealObserver.observe(element);
    });
});

// ======================= CAREER / INPUT =======================
// --- START: NEW SCRIPT FOR JOB SELECTION ---
document.addEventListener('DOMContentLoaded', function () {
    const applyButtons = document.querySelectorAll('.job-apply-btn');
    const positionSelect = document.getElementById('position');

    applyButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            const positionValue = this.getAttribute('data-position');
            if (positionSelect && positionValue) {
                positionSelect.value = positionValue;
            }
        });
    });
});
// --- END: NEW SCRIPT FOR JOB SELECTION ---


var inputBox = document.getElementById("inputBox");

var invalidChars = [
    "-",
    "+",
    "e",
];

if (inputBox) {
    inputBox.addEventListener("input", function () {
        this.value = this.value.replace(/[e\+\-]/gi, "");
    });

    inputBox.addEventListener("keydown", function (e) {
        if (invalidChars.includes(e.key)) {
            e.preventDefault();
        }
    });
}

// This part requires jQuery. If you are not using it, this can be removed.
if (typeof $ !== 'undefined') {
    $('form').on('focus', 'input[type=number]', function (e) {
        $(this).on('wheel.disableScroll', function (e) {
            e.preventDefault()
        })
    })
    $('form').on('blur', 'input[type=number]', function (e) {
        $(this).off('wheel.disableScroll')
    })
}

// ======================= IMAGE SLIDER =======================
document.addEventListener("DOMContentLoaded", () => {
  const slides = document.querySelectorAll('.image-slider img');
  if (!slides || slides.length === 0) return;
  let currentSlide = 0;
  const totalSlides = slides.length;

  function showSlide(index) {
    slides.forEach((slide, i) => {
      slide.classList.remove('active');
      if (i === index) slide.classList.add('active');
    });
  }

  function nextSlide() {
    currentSlide = (currentSlide + 1) % totalSlides;
    showSlide(currentSlide);
  }

  setInterval(nextSlide, 4000);
});

// contact recent tab active js start
    
document.addEventListener("DOMContentLoaded", function () {
    const sections = document.querySelectorAll('.fade-in-section');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    sections.forEach(section => {
        observer.observe(section);
    });
});

// contact recent tab active js end

// contact redirect script start

document.addEventListener("DOMContentLoaded", function() {
    const successMsg = document.querySelector('.success-message');
    const errorMsg = document.querySelector('.error-message');

    // If there's a message, scroll smoothly to the form section
    if (successMsg || errorMsg) {
        const formSection = document.getElementById('contact-form-section');
        if (formSection) {
            formSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }
});

// Wait for the entire document to load
  document.addEventListener("DOMContentLoaded", function() {
    
    // Get the button element by its ID
    const scrollToTopBtn = document.getElementById("scrollToTopBtn");

    // Define after how many pixels of scrolling the button should appear
    const scrollThreshold = 300; // 300px from the top

    // --- 1. Logic to Show/Hide the button on scroll ---
    window.addEventListener("scroll", function() {
      // Check if the user has scrolled past the threshold
      if (window.scrollY > scrollThreshold) {
        // If yes, add the 'visible' class to show the button
        scrollToTopBtn.classList.add("visible");
      } else {
        // If not, remove the 'visible' class to hide it
        scrollToTopBtn.classList.remove("visible");
      }
    });

    // --- 2. Logic to smoothly scroll to the top on click ---
    scrollToTopBtn.addEventListener("click", function(event) {
      // Prevent the default link behavior (#)
      event.preventDefault();

      // Use the modern, smooth scrolling method
      window.scrollTo({
        top: 0,
        behavior: "smooth"
      });
    });

  });
  
  document.addEventListener("DOMContentLoaded", function(){
    // Check if the screen is mobile-sized (matches our CSS breakpoint)
    if (window.innerWidth < 992) {
        
        // Find all the dropdown toggles within submenus
        document.querySelectorAll('.dropdown-submenu .dropdown-toggle').forEach(function(element){
            
            element.addEventListener('click', function (e) {
                // Stop the link from doing anything (like navigating to '#')
                e.preventDefault();
                e.stopPropagation();

                // Find the submenu that is the 'next sibling' of the clicked toggle
                let submenu = this.nextElementSibling;

                // Toggle the 'show' class to make it visible/hidden
                submenu.classList.toggle('show');
                this.classList.toggle('show'); // Also toggle on the link itself for arrow styling
            });
        });
    }
});