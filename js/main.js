/* ===========================
   EMBER & OAK — Main JS
   =========================== */

document.addEventListener('DOMContentLoaded', () => {

  /* === NAVBAR === */
  const navbar      = document.getElementById('navbar');
  const hamburger   = document.getElementById('hamburger');
  const mobileNav   = document.getElementById('mobileNav');
  const mobileNavClose = document.getElementById('mobileNavClose');

  // Scroll handler
  function handleNavScroll() {
    if (window.scrollY > 60) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
  }
  window.addEventListener('scroll', handleNavScroll);
  handleNavScroll();

  // Active nav link
  const currentPage = window.location.pathname.split('/').pop() || 'index.html';
  document.querySelectorAll('.nav-link').forEach(link => {
    if (link.getAttribute('href') === currentPage) {
      link.classList.add('active');
    }
  });

  // Open / close helpers
  function openMenu() {
    mobileNav.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeMenu() {
    mobileNav.classList.remove('open');
    document.body.style.overflow = '';
  }

  if (hamburger)     hamburger.addEventListener('click', openMenu);
  if (mobileNavClose) mobileNavClose.addEventListener('click', closeMenu);

  // Mobile nav links — close menu THEN smooth scroll to section
  document.querySelectorAll('.mobile-nav-inner a').forEach(link => {
    link.addEventListener('click', (e) => {
      const href = link.getAttribute('href');
      const hashIndex = href.indexOf('#');

      if (hashIndex !== -1) {
        e.preventDefault();
        const targetId = href.substring(hashIndex).split('?')[0];
        const target   = document.querySelector(targetId);

        closeMenu(); // close overlay first

        if (target) {
          setTimeout(() => { // wait for overlay fade-out (matches CSS 0.35s)
            const navbarHeight = navbar ? navbar.offsetHeight : 0;
            window.scrollTo({
              top: target.getBoundingClientRect().top + window.scrollY - navbarHeight,
              behavior: 'smooth'
            });
          }, 350);
        }
      } else {
        closeMenu();
      }
    });
  });

  /* === SCROLL REVEAL === */
  const revealEls = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');

  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -60px 0px' });

  revealEls.forEach(el => revealObserver.observe(el));

  /* === TESTIMONIALS SLIDER === */
  const slides = document.querySelectorAll('.testimonial-slide');
  const dots   = document.querySelectorAll('.slider-dot');
  let currentSlide = 0;
  let sliderInterval;

  function goToSlide(n) {
    slides[currentSlide].classList.remove('active');
    dots[currentSlide].classList.remove('active');
    currentSlide = (n + slides.length) % slides.length;
    slides[currentSlide].classList.add('active');
    dots[currentSlide].classList.add('active');
  }

  function startSlider() {
    sliderInterval = setInterval(() => goToSlide(currentSlide + 1), 5000);
  }

  if (slides.length > 0) {
    dots.forEach((dot, i) => {
      dot.addEventListener('click', () => {
        clearInterval(sliderInterval);
        goToSlide(i);
        startSlider();
      });
    });
    startSlider();
  }

  /* === MENU FILTER CORE FUNCTION === */
  const filterBtns = document.querySelectorAll('.filter-btn');
  const menuItems  = document.querySelectorAll('.menu-item');

  function triggerMenuFilter(filterValue) {
    if (filterBtns.length === 0 || menuItems.length === 0) return;

    let matchFound = false;
    filterBtns.forEach(btn => {
      if (btn.dataset.filter === filterValue) {
        filterBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        matchFound = true;
      }
    });

    const activeFilter = matchFound ? filterValue : 'all';

    menuItems.forEach((item, i) => {
      const match = activeFilter === 'all' || item.dataset.category === activeFilter;
      if (match) {
        item.style.display = 'block';
        item.style.animation = `fadeUp 0.4s ease ${i * 0.05}s both`;
      } else {
        item.style.display = 'none';
      }
    });
  }

  if (filterBtns.length > 0) {
    filterBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        triggerMenuFilter(btn.dataset.filter);
      });
    });
  }

  /* === GALLERY LIGHTBOX === */
  const galleryItems   = document.querySelectorAll('[data-lightbox]');
  const lightbox       = document.getElementById('lightbox');
  const lightboxImg    = document.getElementById('lightboxImg');
  const lightboxClose  = document.getElementById('lightboxClose');
  const lightboxPrev   = document.getElementById('lightboxPrev');
  const lightboxNext   = document.getElementById('lightboxNext');
  const lightboxCounter = document.getElementById('lightboxCounter');

  let currentLightboxIndex = 0;
  const lightboxImages = [];

  galleryItems.forEach((item, i) => {
    lightboxImages.push(item.dataset.lightbox);
    item.addEventListener('click', () => openLightbox(i));
  });

  function openLightbox(index) {
    currentLightboxIndex = index;
    lightboxImg.src = lightboxImages[index];
    if (lightboxCounter) lightboxCounter.textContent = `${index + 1} / ${lightboxImages.length}`;
    lightbox.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeLightbox() {
    lightbox.classList.remove('open');
    document.body.style.overflow = '';
  }

  function navigateLightbox(dir) {
    currentLightboxIndex = (currentLightboxIndex + dir + lightboxImages.length) % lightboxImages.length;
    lightboxImg.src = lightboxImages[currentLightboxIndex];
    if (lightboxCounter) lightboxCounter.textContent = `${currentLightboxIndex + 1} / ${lightboxImages.length}`;
  }

  if (lightbox) {
    lightboxClose.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', e => { if (e.target === lightbox) closeLightbox(); });
    if (lightboxPrev) lightboxPrev.addEventListener('click', () => navigateLightbox(-1));
    if (lightboxNext) lightboxNext.addEventListener('click', () => navigateLightbox(1));

    document.addEventListener('keydown', e => {
      if (!lightbox.classList.contains('open')) return;
      if (e.key === 'Escape')      closeLightbox();
      if (e.key === 'ArrowLeft')   navigateLightbox(-1);
      if (e.key === 'ArrowRight')  navigateLightbox(1);
    });
  }

  /* === FORMS === */
  /* === RESERVATION AJAX FORM === */

const reservationForm = document.getElementById('reservationForm');

if (reservationForm) {

  reservationForm.addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(reservationForm);

    // Optional: disable button
    const submitBtn = reservationForm.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = 'Submitting...';

    fetch(reservation_ajax.ajax_url, {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {

      submitBtn.disabled = false;
      submitBtn.innerHTML = '📅 Confirm Reservation';
if (data.success) {
  // Hide form, show success
  reservationForm.style.display = 'none';
  document.getElementById('formSuccess').style.display = 'block';

  // Reset form silently in background
  setTimeout(() => {
    reservationForm.reset();
  }, 300);

  // After 5 seconds, hide success and show form again
  setTimeout(() => {
    document.getElementById('formSuccess').style.display = 'none';
    reservationForm.style.display = 'block';
  }, 2000);
}
    })
    .catch(err => {
      submitBtn.disabled = false;
      submitBtn.innerHTML = '📅 Confirm Reservation';
      console.log(err);
      alert('Server error. Try again.');
    });

  });

}

  /* === COUNTER ANIMATION === */
  const counters = document.querySelectorAll('[data-counter]');
  const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const el     = entry.target;
        const target = parseInt(el.dataset.counter);
        const suffix = el.dataset.suffix || '';
        let start = 0;
        const duration = 1800;
        const step = (timestamp) => {
          if (!start) start = timestamp;
          const progress = Math.min((timestamp - start) / duration, 1);
          const eased = 1 - Math.pow(1 - progress, 3);
          el.textContent = Math.floor(eased * target) + suffix;
          if (progress < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
        counterObserver.unobserve(el);
      }
    });
  }, { threshold: 0.5 });

  counters.forEach(el => counterObserver.observe(el));

  /* === SMOOTH SCROLL & INTER-PAGE CROSS FILTERING === */
  document.querySelectorAll('a[href*="#"]').forEach(anchor => {
    anchor.addEventListener('click', e => {
      const href     = anchor.getAttribute('href');
      const targetId = href.includes('#') ? href.substring(href.indexOf('#')).split('?')[0] : null;

      if (targetId && targetId.length > 1) {
        const target = document.querySelector(targetId);

        if (target) {
          e.preventDefault();

          const navbarHeight   = navbar ? navbar.offsetHeight : 0;
          const targetPosition = target.getBoundingClientRect().top + window.scrollY - navbarHeight;

          window.scrollTo({ top: targetPosition, behavior: 'smooth' });

          if (href.includes('?filter=')) {
            const urlParams    = new URLSearchParams(href.substring(href.indexOf('?')));
            const targetFilter = urlParams.get('filter');
            if (targetFilter) triggerMenuFilter(targetFilter);
          }
        }
      }
    });
  });

  // Handle URL deep linking on initial page load
  const queryParams = new URLSearchParams(window.location.search);
  const deepFilter  = queryParams.get('filter');
  if (deepFilter) {
    setTimeout(() => {
      triggerMenuFilter(deepFilter);
      const targetMenuSection = document.querySelector('#home-menu');
      if (targetMenuSection) {
        const navbarHeight = navbar ? navbar.offsetHeight : 0;
        window.scrollTo({
          top: targetMenuSection.getBoundingClientRect().top + window.scrollY - navbarHeight,
          behavior: 'smooth'
        });
      }
    }, 300);
  }

});