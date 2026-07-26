/* ==========================================================================
   University of Aberdeen India Campus - Main JavaScript (Vanilla JS)
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
  initHeroSlider();
  initSearchOverlay();
  initVideoModal();
  initSmoothScroll();
  initLeadModal();
});

/* --------------------------------------------------------------------------
   1. Hero Slider Functionality
   -------------------------------------------------------------------------- */
function initHeroSlider() {
  const slides = document.querySelectorAll('.hero-slide-item');
  const dots = document.querySelectorAll('.slider-dot');
  const prevBtn = document.querySelector('.carousel-btn-prev');
  const nextBtn = document.querySelector('.carousel-btn-next');

  if (!slides.length) return;

  let currentSlide = 0;
  const slideCount = slides.length;
  let autoSlideTimer = null;

  function showSlide(index) {
    // Handle bounds
    if (index >= slideCount) currentSlide = 0;
    else if (index < 0) currentSlide = slideCount - 1;
    else currentSlide = index;

    // Update slides display
    slides.forEach((slide, i) => {
      if (i === currentSlide) {
        slide.style.display = 'flex';
        slide.classList.add('active');
      } else {
        slide.style.display = 'none';
        slide.classList.remove('active');
      }
    });

    // Update dots display
    dots.forEach((dot, i) => {
      if (i === currentSlide) {
        dot.classList.add('active');
      } else {
        dot.classList.remove('active');
      }
    });
  }

  function nextSlide() {
    showSlide(currentSlide + 1);
  }

  function prevSlide() {
    showSlide(currentSlide - 1);
  }

  function startAutoSlide() {
    stopAutoSlide();
    autoSlideTimer = setInterval(nextSlide, 5000);
  }

  function stopAutoSlide() {
    if (autoSlideTimer) clearInterval(autoSlideTimer);
  }

  // Event Listeners
  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      nextSlide();
      startAutoSlide();
    });
  }

  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      prevSlide();
      startAutoSlide();
    });
  }

  dots.forEach((dot, idx) => {
    dot.addEventListener('click', () => {
      showSlide(idx);
      startAutoSlide();
    });
  });

  // Pause on hover
  const sliderSection = document.querySelector('.hero-slider-section');
  if (sliderSection) {
    sliderSection.addEventListener('mouseenter', stopAutoSlide);
    sliderSection.addEventListener('mouseleave', startAutoSlide);
  }

  // Initialize first slide
  showSlide(0);
  startAutoSlide();
}

/* --------------------------------------------------------------------------
   2. Search Overlay Functionality
   -------------------------------------------------------------------------- */
function initSearchOverlay() {
  const searchTrigger = document.getElementById('searchTrigger');
  const searchOverlay = document.getElementById('searchOverlay');
  const searchClose = document.getElementById('searchClose');
  const searchInput = document.getElementById('searchInput');

  if (!searchTrigger || !searchOverlay) return;

  searchTrigger.addEventListener('click', () => {
    searchOverlay.classList.add('active');
    if (searchInput) searchInput.focus();
  });

  if (searchClose) {
    searchClose.addEventListener('click', () => {
      searchOverlay.classList.remove('active');
    });
  }

  searchOverlay.addEventListener('click', (e) => {
    if (e.target === searchOverlay) {
      searchOverlay.classList.remove('active');
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && searchOverlay.classList.contains('active')) {
      searchOverlay.classList.remove('active');
    }
  });
}

/* --------------------------------------------------------------------------
   3. Discover Mumbai Video Modal
   -------------------------------------------------------------------------- */
function initVideoModal() {
  const videoContainer = document.getElementById('discoverVideoBtn');
  if (!videoContainer) return;

  videoContainer.addEventListener('click', () => {
    // Create temporary video modal
    const modalHtml = `
      <div class="video-modal-backdrop" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 3000; display: flex; align-items: center; justify-content: center;">
        <div style="position: relative; width: 90%; max-width: 900px; aspect-ratio: 16/9; background: #000; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.5);">
          <span id="closeVideoModal" style="position: absolute; top: 15px; right: 20px; color: #fff; font-size: 32px; cursor: pointer; z-index: 10; font-weight: bold;">&times;</span>
          <iframe width="100%" height="100%" src="https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?autoplay=1" title="University of Aberdeen Mumbai Campus" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
      </div>
    `;

    document.body.insertAdjacentHTML('beforeend', modalHtml);

    const backdrop = document.querySelector('.video-modal-backdrop');
    const closeBtn = document.getElementById('closeVideoModal');

    function removeModal() {
      if (backdrop) backdrop.remove();
    }

    closeBtn.addEventListener('click', removeModal);
    backdrop.addEventListener('click', (e) => {
      if (e.target === backdrop) removeModal();
    });
  });
}

/* --------------------------------------------------------------------------
   4. Smooth Scrolling for Navigation Links
   -------------------------------------------------------------------------- */
function initSmoothScroll() {
  const links = document.querySelectorAll('a[href^="#"]');
  
  links.forEach(link => {
    link.addEventListener('click', function(e) {
      const targetId = this.getAttribute('href');
      if (targetId === '#' || !targetId.startsWith('#')) return;

      const targetEl = document.querySelector(targetId);
      if (targetEl) {
        e.preventDefault();
        
        // Collapse mobile menu if open
        const navbarCollapse = document.querySelector('.navbar-collapse');
        if (navbarCollapse && navbarCollapse.classList.contains('show')) {
          const bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);
          if (bsCollapse) bsCollapse.hide();
        }

        const headerHeight = document.querySelector('.top-header').offsetHeight || 70;
        const targetPosition = targetEl.getBoundingClientRect().top + window.pageYOffset - headerHeight;

        window.scrollTo({
          top: targetPosition,
          behavior: 'smooth'
        });
      }
    });
  });
}

/* --------------------------------------------------------------------------
   5. Lead Modal Popup (Register Interest Form)
   -------------------------------------------------------------------------- */
function initLeadModal() {
  const modal = document.getElementById('leadModal');
  const closeBtn = document.getElementById('leadModalClose');
  const form = document.getElementById('leadForm');
  const thankYou = document.getElementById('thankYouMessage');

  if (!modal) return;

  // Intercept click on any button or link that acts as "Apply Now", "Enquire Now" or "Register your interest"
  document.addEventListener('click', (e) => {
    const target = e.target.closest('a, button');
    if (!target) return;

    const href = target.getAttribute('href') || '';
    const text = target.textContent.trim().toLowerCase();
    
    // We match any yellow button/cta link or text with apply/enquire/register
    const isApplyLink = href.includes('#admission') || href === '#' || href === 'javascript:void(0);' || href.includes('#apply');
    const hasApplyText = text.includes('apply') || text.includes('enquire') || text.includes('register') || text.includes('submit');

    if ((target.classList.contains('btn-yellow') || target.classList.contains('cta-btn') || target.classList.contains('cta-btn-wrapper') || hasApplyText) && isApplyLink) {
      e.preventDefault();
      openModal();
    }
  });

  function openModal() {
    modal.classList.add('active');
    if (form) {
      form.reset();
      form.style.display = 'block';
    }
    if (thankYou) {
      thankYou.style.display = 'none';
    }
  }

  function closeModal() {
    modal.classList.remove('active');
  }

  if (closeBtn) {
    closeBtn.addEventListener('click', closeModal);
  }

  // Close when clicking outside modal content
  modal.addEventListener('click', (e) => {
    if (e.target.classList.contains('lead-modal-backdrop')) {
      closeModal();
    }
  });

  // Close on Escape key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal.classList.contains('active')) {
      closeModal();
    }
  });

  // Form Submit Handler
  if (form) {
    form.addEventListener('submit', (e) => {
      e.preventDefault();

      const submitBtn = document.getElementById('leadSubmitBtn');
      const originalBtnText = submitBtn ? submitBtn.textContent : 'Submit';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Submitting...';
      }

      // Collect data
      const formData = new FormData(form);

      // Fetch AJAX request
      fetch(ajax_object.ajaxurl, {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = originalBtnText;
        }

        if (data.success) {
          // Success: Hide Form, Show Thank you
          form.style.display = 'none';
          if (thankYou) {
            thankYou.style.display = 'block';
          }
        } else {
          alert('Something went wrong. Please try again. Error: ' + (data.data.message || 'Unknown error'));
        }
      })
      .catch(error => {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = originalBtnText;
        }
        console.error('Error submitting form:', error);
        alert('An error occurred. Please check your network connection and try again.');
      });
    });
  }
}
