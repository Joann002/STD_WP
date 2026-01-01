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

  // ============================================
  // Scroll Animations
  // ============================================
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };

  const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
      }
    });
  }, observerOptions);

  // Observer les sections pour les animations
  const fadeElements = document.querySelectorAll('.fade-in-section');
  fadeElements.forEach(el => observer.observe(el));

  // Animation des cartes au scroll
  const cards = document.querySelectorAll('.challenge-card, .service-card');
  cards.forEach((card, index) => {
    card.classList.add('fade-in-section');
    card.style.transitionDelay = `${index * 0.1}s`;
  });

  // ============================================
  // Smooth Scroll pour les liens d'ancrage
  // ============================================
  const anchorLinks = document.querySelectorAll('a[href^="#"]');
  anchorLinks.forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      const targetId = this.getAttribute('href');
      const targetElement = document.querySelector(targetId);
      
      if (targetElement) {
        const headerHeight = document.getElementById('header').offsetHeight;
        const targetPosition = targetElement.offsetTop - headerHeight;
        
        window.scrollTo({
          top: targetPosition,
          behavior: 'smooth'
        });
      }
    });
  });

  // ============================================
  // Scroll to Top Button
  // ============================================
  const scrollTopBtn = document.getElementById('scrollTop');
  if (scrollTopBtn) {
    window.addEventListener('scroll', function() {
      if (window.pageYOffset > 300) {
        scrollTopBtn.classList.add('show');
      } else {
        scrollTopBtn.classList.remove('show');
      }
    });

    scrollTopBtn.addEventListener('click', function() {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });
  }

  // ============================================
  // Counter Animation pour les statistiques
  // ============================================
  function animateCounter(element, target, duration = 2000) {
    let start = 0;
    const increment = target / (duration / 16);
    
    function updateCounter() {
      start += increment;
      if (start < target) {
        element.textContent = Math.floor(start) + '+';
        requestAnimationFrame(updateCounter);
      } else {
        element.textContent = target + '+';
      }
    }
    
    updateCounter();
  }

  // Observer pour les compteurs
  const counters = document.querySelectorAll('.stat-number');
  const counterObserver = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const target = parseInt(entry.target.textContent);
        animateCounter(entry.target, target);
        counterObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.5 });

  counters.forEach(counter => {
    counterObserver.observe(counter);
  });

  // ============================================
  // Animations inspirées du thème V1
  // ============================================
  
  // Animation des cartes au scroll avec délai
  function initCardAnimations() {
    const cards = document.querySelectorAll('.challenge-card, .service-card, .feature-card, .benefit-card, .value-card');
    
    cards.forEach((card, index) => {
      card.style.opacity = '0';
      card.style.transform = 'translateY(30px)';
      card.style.transition = 'all 0.6s ease';
      card.style.transitionDelay = `${index * 0.1}s`;
    });
  }
  
  // Observer pour déclencher les animations
  const cardObserver = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const cards = entry.target.querySelectorAll('.challenge-card, .service-card, .feature-card, .benefit-card, .value-card');
        cards.forEach((card, index) => {
          setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
          }, index * 100);
        });
        cardObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.2 });
  
  // Observer les sections avec des cartes
  const cardSections = document.querySelectorAll('.challenges-section, .services-section, .benefits-section, .values-section');
  cardSections.forEach(section => {
    cardObserver.observe(section);
  });
  
  // Animation des titres de section
  function initTitleAnimations() {
    const titles = document.querySelectorAll('.section-header h2, .hero h1');
    
    titles.forEach(title => {
      title.style.opacity = '0';
      title.style.transform = 'translateY(20px)';
      title.style.transition = 'all 0.8s ease';
    });
  }
  
  const titleObserver = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
        titleObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.5 });
  
  // Observer les titres
  const titles = document.querySelectorAll('.section-header h2');
  titles.forEach(title => {
    titleObserver.observe(title);
  });
  
  // Animation de typing pour le hero
  function typeWriter(element, text, speed = 50) {
    let i = 0;
    element.innerHTML = '';
    
    function type() {
      if (i < text.length) {
        element.innerHTML += text.charAt(i);
        i++;
        setTimeout(type, speed);
      }
    }
    
    type();
  }
  
  // Appliquer l'effet typing au titre hero
  const heroTitle = document.querySelector('.hero h1');
  if (heroTitle) {
    const originalText = heroTitle.textContent;
    setTimeout(() => {
      typeWriter(heroTitle, originalText, 30);
    }, 1000);
  }
  
  // Animation des statistiques avec compteur
  function animateStats() {
    const statNumbers = document.querySelectorAll('.stat-number');
    
    statNumbers.forEach(stat => {
      const finalNumber = parseInt(stat.textContent);
      let currentNumber = 0;
      const increment = finalNumber / 50;
      const timer = setInterval(() => {
        currentNumber += increment;
        if (currentNumber >= finalNumber) {
          stat.textContent = finalNumber + (stat.textContent.includes('+') ? '+' : '');
          clearInterval(timer);
        } else {
          stat.textContent = Math.floor(currentNumber) + (stat.textContent.includes('+') ? '+' : '');
        }
      }, 40);
    });
  }
  
  // Observer pour les statistiques
  const statsObserver = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateStats();
        statsObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.5 });
  
  const statsSection = document.querySelector('.cta-stats, .stats-grid');
  if (statsSection) {
    statsObserver.observe(statsSection);
  }
  
  // Effet parallax léger pour le hero
  function initParallax() {
    const hero = document.querySelector('.hero');
    if (!hero) return;
    
    window.addEventListener('scroll', () => {
      const scrolled = window.pageYOffset;
      const rate = scrolled * -0.5;
      
      if (scrolled < hero.offsetHeight) {
        hero.style.transform = `translateY(${rate}px)`;
      }
    });
  }
  
  // Animation des boutons au hover
  function initButtonAnimations() {
    const buttons = document.querySelectorAll('.btn');
    
    buttons.forEach(button => {
      button.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-3px) scale(1.02)';
      });
      
      button.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) scale(1)';
      });
    });
  }
  
  // Animation des icônes
  function initIconAnimations() {
    const icons = document.querySelectorAll('.challenge-icon, .service-icon, .benefit-icon, .value-icon');
    
    icons.forEach(icon => {
      icon.addEventListener('mouseenter', function() {
        this.style.transform = 'scale(1.1) rotate(5deg)';
      });
      
      icon.addEventListener('mouseleave', function() {
        this.style.transform = 'scale(1) rotate(0deg)';
      });
    });
  }
  
  // Effet de vague sur les cartes
  function createRippleEffect(e) {
    const card = e.currentTarget;
    const ripple = document.createElement('span');
    const rect = card.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    const x = e.clientX - rect.left - size / 2;
    const y = e.clientY - rect.top - size / 2;
    
    ripple.style.width = ripple.style.height = size + 'px';
    ripple.style.left = x + 'px';
    ripple.style.top = y + 'px';
    ripple.classList.add('ripple');
    
    card.appendChild(ripple);
    
    setTimeout(() => {
      ripple.remove();
    }, 600);
  }
  
  // Ajouter l'effet ripple aux cartes
  const rippleCards = document.querySelectorAll('.challenge-card, .service-card, .main-service-card');
  rippleCards.forEach(card => {
    card.addEventListener('click', createRippleEffect);
    card.style.position = 'relative';
    card.style.overflow = 'hidden';
  });
  
  // Initialiser toutes les animations
  function initAllAnimations() {
    initCardAnimations();
    initTitleAnimations();
    initParallax();
    initButtonAnimations();
    initIconAnimations();
  }
  
  // Démarrer les animations quand le DOM est prêt
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAllAnimations);
  } else {
    initAllAnimations();
  }
  
  // Animation de chargement de page
  window.addEventListener('load', function() {
    document.body.classList.add('loaded');
    
    // Animation d'entrée pour le hero
    const heroContent = document.querySelector('.hero-content');
    if (heroContent) {
      heroContent.style.opacity = '0';
      heroContent.style.transform = 'translateY(50px)';
      
      setTimeout(() => {
        heroContent.style.transition = 'all 1s ease';
        heroContent.style.opacity = '1';
        heroContent.style.transform = 'translateY(0)';
      }, 300);
    }
  });

});