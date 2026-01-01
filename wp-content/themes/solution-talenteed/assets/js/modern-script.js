/**
 * Solution Talenteed - Modern JavaScript
 * Vanilla JS - No dependencies
 */

document.addEventListener('DOMContentLoaded', function() {
  
  // ============================================
  // Loader
  // ============================================
  const loader = document.getElementById('loader');
  if (loader) {
    window.addEventListener('load', function() {
      setTimeout(() => {
        loader.classList.add('hidden');
      }, 500);
    });
  }

  // ============================================
  // Header Scroll Effect
  // ============================================
  const header = document.getElementById('header');
  let lastScroll = 0;
  
  window.addEventListener('scroll', function() {
    const currentScroll = window.pageYOffset;
    
    if (currentScroll > 50) {
      header.classList.add('header-scrolled');
    } else {
      header.classList.remove('header-scrolled');
    }
    
    lastScroll = currentScroll;
  });

  // ============================================
  // Mobile Menu
  // ============================================
  const menuToggle = document.getElementById('menuToggle');
  const navMenu = document.getElementById('navMenu');
  const menuOverlay = document.getElementById('menuOverlay');
  
  function toggleMenu() {
    menuToggle.classList.toggle('active');
    navMenu.classList.toggle('active');
    menuOverlay.classList.toggle('active');
    document.body.style.overflow = navMenu.classList.contains('active') ? 'hidden' : '';
  }
  
  if (menuToggle) {
    menuToggle.addEventListener('click', toggleMenu);
  }
  
  if (menuOverlay) {
    menuOverlay.addEventListener('click', toggleMenu);
  }
  
  // Close menu on link click
  const navLinks = document.querySelectorAll('.nav-menu a');
  navLinks.forEach(link => {
    link.addEventListener('click', function() {
      if (navMenu.classList.contains('active')) {
        toggleMenu();
      }
    });
  });

  // Mobile dropdown toggle
  const navItems = document.querySelectorAll('.nav-item > a');
  navItems.forEach(item => {
    item.addEventListener('click', function(e) {
      if (window.innerWidth <= 768) {
        e.preventDefault();
        this.parentElement.classList.toggle('open');
      }
    });
  });

  // ============================================
  // Hero Slider
  // ============================================
  const heroImages = [
    'images/img/banner/banner-1.jpg',
    'images/img/banner/banner-2.jpg',
    'images/img/banner/banner-3.jpg'
  ];
  
  const heroImage = document.getElementById('heroImage');
  const heroImageNext = document.getElementById('heroImageNext');
  const heroDots = document.querySelectorAll('.hero-dots span');
  let currentSlide = 0;
  let heroInterval;
  let isTransitioning = false;
  
  function changeHeroSlide(index) {
    if (isTransitioning || index === currentSlide) return;
    isTransitioning = true;
    
    const currentImg = heroImage.classList.contains('active') ? heroImage : heroImageNext;
    const nextImg = currentImg === heroImage ? heroImageNext : heroImage;
    
    // Set next image source
    nextImg.src = heroImages[index];
    
    // Start crossfade animation - use same opacity as CSS for consistency
    currentImg.style.opacity = '0';
    nextImg.style.opacity = '0.5';
    
    // Ensure smooth transition
    nextImg.style.transition = 'opacity 1.5s ease-in-out';
    
    // Switch active class after transition
    setTimeout(() => {
      currentImg.classList.remove('active');
      currentImg.style.opacity = '';
      nextImg.classList.add('active');
      nextImg.style.opacity = '';
      currentSlide = index;
      isTransitioning = false;
    }, 1500);
    
    // Update dots
    heroDots.forEach((dot, i) => {
      dot.classList.toggle('active', i === index);
    });
  }
  
  function nextHeroSlide() {
    const next = (currentSlide + 1) % heroImages.length;
    changeHeroSlide(next);
  }
  
  // Auto-play hero slider
  function startHeroSlider() {
    heroInterval = setInterval(nextHeroSlide, 6000);
  }
  
  function stopHeroSlider() {
    clearInterval(heroInterval);
  }
  
  // Hero dots click
  heroDots.forEach(dot => {
    dot.addEventListener('click', function() {
      stopHeroSlider();
      changeHeroSlide(parseInt(this.dataset.slide));
      startHeroSlider();
    });
  });
  
  if (heroImage && heroImageNext) {
    // Ensure initial image has correct opacity
    if (heroImage.classList.contains('active')) {
      heroImage.style.opacity = '0.5';
    }
    
    // Preload images for smoother transitions
    heroImages.forEach(src => {
      const img = new Image();
      img.src = src;
    });
    startHeroSlider();
  }

  // ============================================
  // Testimonial Slider
  // ============================================
  const testimonialCards = document.querySelectorAll('.testimonial-card');
  const testimonialDots = document.querySelectorAll('.testimonial-dot');
  let currentTestimonial = 0;
  let testimonialInterval;
  
  function changeTestimonial(index) {
    currentTestimonial = index;
    
    testimonialCards.forEach((card, i) => {
      if (i === index) {
        card.style.display = 'block';
        card.style.opacity = '0';
        setTimeout(() => {
          card.style.opacity = '1';
        }, 50);
      } else {
        card.style.display = 'none';
      }
    });
    
    testimonialDots.forEach((dot, i) => {
      dot.classList.toggle('active', i === index);
    });
  }
  
  function nextTestimonial() {
    const next = (currentTestimonial + 1) % testimonialCards.length;
    changeTestimonial(next);
  }
  
  function startTestimonialSlider() {
    testimonialInterval = setInterval(nextTestimonial, 6000);
  }
  
  function stopTestimonialSlider() {
    clearInterval(testimonialInterval);
  }
  
  testimonialDots.forEach(dot => {
    dot.addEventListener('click', function() {
      stopTestimonialSlider();
      changeTestimonial(parseInt(this.dataset.slide));
      startTestimonialSlider();
    });
  });
  
  if (testimonialCards.length > 0) {
    startTestimonialSlider();
  }

  // ============================================
  // Scroll to Top
  // ============================================
  const scrollTopBtn = document.getElementById('scrollTop');
  
  window.addEventListener('scroll', function() {
    if (window.pageYOffset > 300) {
      scrollTopBtn.classList.add('visible');
    } else {
      scrollTopBtn.classList.remove('visible');
    }
  });
  
  if (scrollTopBtn) {
    scrollTopBtn.addEventListener('click', function() {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });
  }

  // ============================================
  // Scroll Animations (Intersection Observer)
  // ============================================
  const animateElements = document.querySelectorAll('.service-card, .about-image, .about-content');
  
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };
  
  const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
        observer.unobserve(entry.target);
      }
    });
  }, observerOptions);
  
  animateElements.forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(el);
  });

  // ============================================
  // Smooth Scroll for Anchor Links
  // ============================================
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      const href = this.getAttribute('href');
      if (href !== '#') {
        e.preventDefault();
        const target = document.querySelector(href);
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      }
    });
  });

  // ============================================
  // Accordion (Business Cases)
  // ============================================
  const accordionHeaders = document.querySelectorAll('.accordion-header');
  accordionHeaders.forEach(header => {
    header.addEventListener('click', function() {
      const accordionItem = this.parentElement;
      const isActive = accordionItem.classList.contains('active');
      
      // Close all accordions in the same group
      const accordionGroup = accordionItem.closest('.accordion-modern');
      if (accordionGroup) {
        accordionGroup.querySelectorAll('.accordion-item').forEach(item => {
          item.classList.remove('active');
        });
      }
      
      // Toggle current accordion
      if (!isActive) {
        accordionItem.classList.add('active');
      }
    });
  });

});