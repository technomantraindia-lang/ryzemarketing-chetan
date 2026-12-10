// Fast branded page transition for pages that render directly instead of using the category loader.
if (!document.body.classList.contains('category-detail-page')) {
  const pageLoader = document.createElement('div');
  const pageLoaderLogo = document.currentScript
    ? new URL('assets/logo.png', document.currentScript.src).href
    : 'assets/logo.png';
  pageLoader.className = 'category-loading-screen site-page-loader';
  pageLoader.setAttribute('aria-hidden', 'true');
  pageLoader.innerHTML = `
    <div class="category-loader-mark">
      <span class="category-loader-ring"></span>
      <img src="${pageLoaderLogo}" alt="" />
    </div>
    <p>Bringing your ideas to life<span class="category-loader-dots"><i></i><i></i><i></i></span></p>`;
  document.body.prepend(pageLoader);
  window.setTimeout(() => pageLoader.classList.add('is-hidden'), 420);
  window.setTimeout(() => pageLoader.remove(), 700);
}

// Keep the WhatsApp contact action available across every page.
if (document.body && !document.querySelector('.contact-whatsapp-float')) {
  const whatsappFloat = document.createElement('a');
  whatsappFloat.className = 'contact-whatsapp-float';
  whatsappFloat.href = 'https://wa.me/919930735797?text=Hello%20Ryze%20Marketing%2C%20I%20would%20like%20to%20discuss%20a%20business%20requirement.';
  whatsappFloat.target = '_blank';
  whatsappFloat.rel = 'noopener noreferrer';
  whatsappFloat.setAttribute('aria-label', 'Chat with Ryze Marketing on WhatsApp');
  whatsappFloat.innerHTML = `<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 3.5A11.84 11.84 0 0 0 12.08 0C5.53 0 .2 5.32.2 11.88c0 2.09.55 4.13 1.59 5.92L.1 24l6.34-1.66a11.86 11.86 0 0 0 5.64 1.44h.01c6.55 0 11.88-5.33 11.88-11.88 0-3.18-1.24-6.17-3.47-8.4ZM12.09 21.8h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.76.98 1-3.67-.23-.38a9.9 9.9 0 0 1-1.52-5.26C2.18 6.42 6.62 2 12.09 2c2.65 0 5.14 1.03 7.01 2.9a9.84 9.84 0 0 1 2.9 7.01c0 5.47-4.45 9.89-9.91 9.89Zm5.43-7.41c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.47-.89-.79-1.49-1.76-1.66-2.06-.17-.3-.02-.46.13-.61.14-.14.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.5s1.07 2.9 1.22 3.1c.15.2 2.1 3.21 5.09 4.5.71.31 1.27.5 1.7.64.72.23 1.37.2 1.89.12.58-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.13-.27-.2-.57-.35Z" /></svg>`;
  document.body.appendChild(whatsappFloat);
}

const toggle = document.querySelector('.menu-toggle');
const nav = document.querySelector('.main-nav');
if (toggle && nav) {
  toggle.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    toggle.setAttribute('aria-expanded', String(open));
  });
  nav.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => {
    nav.classList.remove('open');
    toggle.setAttribute('aria-expanded', 'false');
  }));
}

const verticalsDropdown = document.querySelector('.nav-dropdown-wrap');
const verticalsTrigger = document.querySelector('.nav-dropdown-trigger');
if (verticalsDropdown && verticalsTrigger) {
  const closeVerticalsDropdown = () => {
    verticalsDropdown.classList.remove('is-open');
    verticalsTrigger.setAttribute('aria-expanded', 'false');
  };

  verticalsTrigger.addEventListener('click', (event) => {
    if (verticalsTrigger.tagName === 'A' && verticalsTrigger.getAttribute('href')) {
      return;
    }
    event.preventDefault();
    const open = verticalsDropdown.classList.toggle('is-open');
    verticalsTrigger.setAttribute('aria-expanded', String(open));
  });

  verticalsDropdown.querySelectorAll('.nav-dropdown a').forEach((link) => {
    link.addEventListener('click', closeVerticalsDropdown);
  });

  document.addEventListener('click', (event) => {
    if (!verticalsDropdown.contains(event.target)) closeVerticalsDropdown();
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      closeVerticalsDropdown();
      verticalsTrigger.focus();
    }
  });

  // Dynamically append admin-added Solutions to the "Our Solutions" header dropdown
  const dropdownMenu = verticalsDropdown.querySelector('.nav-dropdown');
  if (dropdownMenu) {
    const path = window.location.pathname.replace(/\\/g, '/');
    let detailBase = './pages/solution-detail.html';
    if (path.includes('/pages/deatilspage/')) {
      detailBase = '../solution-detail.html';
    } else if (path.includes('/pages/')) {
      detailBase = './solution-detail.html';
    }

    fetch('http://127.0.0.1:8000/api/solutions')
      .then((res) => res.json())
      .then((res) => {
        const defaultSlugs = ['gimmicks', 'corporate-gifting', 'events-exhibitions', 'branding-marketing'];
        const items = (res.data || []).filter((sol) => !defaultSlugs.includes(sol.slug));
        items.forEach((sol) => {
          const link = document.createElement('a');
          link.href = detailBase + '?slug=' + encodeURIComponent(sol.slug);
          link.setAttribute('role', 'menuitem');
          link.textContent = sol.title;
          link.addEventListener('click', closeVerticalsDropdown);
          dropdownMenu.appendChild(link);
        });
      })
      .catch(() => {});
  }
}

const header = document.querySelector('[data-header]');
window.addEventListener('scroll', () => {
  if (header) header.classList.toggle('scrolled', window.scrollY > 12);
}, { passive: true });

const year = document.querySelector('[data-year]');
if (year) year.textContent = new Date().getFullYear();

// Portfolio cards open a case-study popup on the homepage, with a page fallback elsewhere.
const portfolioDetailModal = document.querySelector('#portfolioDetailModal');
const portfolioDetailImage = document.querySelector('#portfolioDetailImage');
const portfolioDetailCategory = document.querySelector('#portfolioDetailCategory');
const portfolioDetailTitle = document.querySelector('#portfolioDetailTitle');
const portfolioDetailIntro = document.querySelector('#portfolioDetailIntro');
const portfolioDetailFacts = document.querySelector('#portfolioDetailFacts');

const closePortfolioDetail = () => {
  if (!portfolioDetailModal) return;
  portfolioDetailModal.classList.remove('is-open');
  portfolioDetailModal.setAttribute('aria-hidden', 'true');
  document.body.classList.remove('portfolio-modal-open');
};

const openPortfolioDetail = (card) => {
  if (!portfolioDetailModal) {
    window.location.href = card.dataset.portfolioLink;
    return;
  }

  const image = card.querySelector('.portfolio-card-media img, .portfolio-case-image img');
  const category = card.querySelector('.portfolio-card-category, .portfolio-card-tag, .portfolio-case-category');
  const title = card.querySelector('h3, h2');
  const intro = card.querySelector('.portfolio-card-body > p, .portfolio-case-intro');
  const facts = card.querySelector('.portfolio-case-study dl, .portfolio-case-facts');

  if (portfolioDetailImage && image) {
    portfolioDetailImage.src = image.src;
    portfolioDetailImage.alt = image.alt;
  }
  if (portfolioDetailCategory && category) portfolioDetailCategory.textContent = category.textContent;
  if (portfolioDetailTitle && title) portfolioDetailTitle.textContent = title.textContent;
  if (portfolioDetailIntro && intro) portfolioDetailIntro.textContent = intro.textContent;
  if (portfolioDetailFacts && facts) portfolioDetailFacts.innerHTML = facts.innerHTML;

  portfolioDetailModal.classList.add('is-open');
  portfolioDetailModal.setAttribute('aria-hidden', 'false');
  document.body.classList.add('portfolio-modal-open');
};

document.querySelectorAll('[data-portfolio-link], [data-portfolio-popup]').forEach((card) => {
  const openPortfolio = () => openPortfolioDetail(card);

  if (card.matches('[data-portfolio-popup]')) {
    const trigger = card.querySelector('[data-portfolio-learn-more]');
    if (trigger) trigger.addEventListener('click', (event) => {
      event.preventDefault();
      openPortfolio();
    });
    return;
  }

  card.addEventListener('click', (event) => {
    if (event.target.closest('a, button, input, select, textarea')) return;
    openPortfolio();
  });

  card.addEventListener('keydown', (event) => {
    if (event.key !== 'Enter' && event.key !== ' ') return;
    event.preventDefault();
    openPortfolio();
  });
});

if (portfolioDetailModal) {
  portfolioDetailModal.addEventListener('click', (event) => {
    if (event.target === portfolioDetailModal || event.target.closest('[data-close-portfolio-modal]')) {
      closePortfolioDetail();
    }
  });
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closePortfolioDetail();
  });
}

// Homepage portfolio "Learn More" links go to the dedicated portfolio page.
document.querySelectorAll('[data-portfolio-link] .portfolio-case-study summary').forEach((summary) => {
  const card = summary.closest('[data-portfolio-link]');
  if (!card) return;
  summary.addEventListener('click', (event) => {
    event.preventDefault();
    event.stopPropagation();
    window.location.href = card.dataset.portfolioLink;
  });
});

// Filter the portfolio gallery without leaving the page.
const portfolioFilters = document.querySelectorAll('[data-portfolio-filter]');
const portfolioGalleryCards = document.querySelectorAll('.portfolio-grid-card[data-portfolio-category]');
portfolioFilters.forEach((filter) => {
  filter.addEventListener('click', () => {
    const selected = filter.dataset.portfolioFilter;
    portfolioFilters.forEach((item) => item.classList.toggle('is-active', item === filter));
    portfolioGalleryCards.forEach((card) => {
      const shouldShow = selected === 'all' || card.dataset.portfolioCategory === selected;
      card.classList.toggle('is-filtered-out', !shouldShow);
    });
  });
});

// Keep the business verticals directly below the About section in the page flow.
const aboutSection = document.querySelector('.about-reference:not(.about-reference-later)');
const verticalsSection = document.querySelector('.verticals-showcase');
if (aboutSection && verticalsSection) {
  aboutSection.insertAdjacentElement('afterend', verticalsSection);
}

// Keep the Brands Associated With section directly above Testimonials.
const brandsPlacementSection = document.querySelector('.brands-section');
const testimonialsPlacementSection = document.querySelector('.testimonials-section');
if (brandsPlacementSection && testimonialsPlacementSection) {
  testimonialsPlacementSection.insertAdjacentElement('beforebegin', brandsPlacementSection);
}

// Keep Our Work directly below Industries We Serve in the homepage flow.
const portfolioPlacementSection = document.querySelector('.portfolio-section');
const industriesPlacementSection = document.querySelector('.industries-section');
if (portfolioPlacementSection && industriesPlacementSection) {
  industriesPlacementSection.insertAdjacentElement('afterend', portfolioPlacementSection);
}

// Homepage hero banner: rotate the full background artwork with a left-to-right 3D slide.
const heroBackground = document.querySelector('[data-hero-background]');
if (heroBackground) {
  const heroSlides = Array.from(heroBackground.querySelectorAll('.hero-background-slide'));
  let heroIndex = 0;
  let heroTimer;

  const showHeroSlide = (nextIndex) => {
    const previousIndex = heroIndex;
    heroIndex = (nextIndex + heroSlides.length) % heroSlides.length;
    heroSlides.forEach((slide, index) => {
      slide.classList.remove('is-active', 'is-exit');
      if (index === heroIndex) slide.classList.add('is-active');
      if (index === previousIndex && index !== heroIndex) slide.classList.add('is-exit');
    });
  };

  heroTimer = window.setInterval(() => showHeroSlide(heroIndex + 1), 4200);
}

// Four Business Verticals Carousel Slider
const sliderTrack = document.querySelector('.verticals-track');
const prevBtn = document.querySelector('.verticals-arrow.prev');
const nextBtn = document.querySelector('.verticals-arrow.next');
const dots = document.querySelectorAll('.verticals-dots .dot');

if (sliderTrack) {
  const getScrollStep = () => {
    const firstCard = sliderTrack.querySelector('.vertical-card');
    return firstCard ? firstCard.offsetWidth + 22 : 300;
  };

  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      const maxScroll = sliderTrack.scrollWidth - sliderTrack.clientWidth;
      if (sliderTrack.scrollLeft >= maxScroll - 10) {
        sliderTrack.scrollTo({ left: 0, behavior: 'smooth' });
      } else {
        sliderTrack.scrollBy({ left: getScrollStep(), behavior: 'smooth' });
      }
    });
  }

  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      if (sliderTrack.scrollLeft <= 10) {
        sliderTrack.scrollTo({ left: sliderTrack.scrollWidth, behavior: 'smooth' });
      } else {
        sliderTrack.scrollBy({ left: -getScrollStep(), behavior: 'smooth' });
      }
    });
  }

  // Sync pagination indicator dots with scroll position
  const updateActiveDot = () => {
    if (!dots.length) return;
    const maxScroll = sliderTrack.scrollWidth - sliderTrack.clientWidth;
    if (maxScroll <= 0) {
      dots.forEach((dot, i) => dot.classList.toggle('active', i === 0));
      return;
    }
    const ratio = Math.max(0, Math.min(1, sliderTrack.scrollLeft / maxScroll));
    const activeIndex = Math.round(ratio * (dots.length - 1));
    dots.forEach((dot, i) => {
      dot.classList.toggle('active', i === activeIndex);
    });
  };

  sliderTrack.addEventListener('scroll', updateActiveDot, { passive: true });

  dots.forEach((dot, index) => {
    dot.addEventListener('click', () => {
      const maxScroll = sliderTrack.scrollWidth - sliderTrack.clientWidth;
      const targetScroll = (index / (dots.length - 1)) * maxScroll;
      sliderTrack.scrollTo({ left: targetScroll, behavior: 'smooth' });
    });
  });
}

// Testimonials: infinite multi-card loop with a seamless right-to-left handoff.
const testimonialsSection = document.querySelector('.testimonials-section');
const testimonialsTrack = document.querySelector('.testimonials-track');

if (testimonialsSection && testimonialsTrack && !testimonialsSection.classList.contains('commitment-section')) {
  const originalTestimonialCards = Array.from(testimonialsTrack.children);
  const originalCardCount = originalTestimonialCards.length;
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  let testimonialTimer = null;
  let carouselStarted = false;
  let currentTestimonialIndex = 0;
  let isMoving = false;

  originalTestimonialCards.forEach((card) => {
    const clone = card.cloneNode(true);
    clone.setAttribute('aria-hidden', 'true');
    clone.dataset.testimonialClone = 'true';
    clone.querySelectorAll('a, button, input, select, textarea').forEach((control) => {
      control.setAttribute('tabindex', '-1');
    });
    testimonialsTrack.appendChild(clone);
  });

  const getTestimonialStep = () => {
    const firstCard = testimonialsTrack.querySelector('.testimonial-card');
    if (!firstCard) return 0;
    const trackStyles = window.getComputedStyle(testimonialsTrack);
    const gap = parseFloat(trackStyles.columnGap || trackStyles.gap) || 0;
    return firstCard.getBoundingClientRect().width + gap;
  };

  const moveToNextTestimonial = () => {
    if (isMoving) return;
    const step = getTestimonialStep();
    if (!step) return;
    isMoving = true;
    currentTestimonialIndex += 1;
    testimonialsTrack.style.transform = `translate3d(-${currentTestimonialIndex * step}px, 0, 0)`;
  };

  const startTestimonialsCarousel = () => {
    if (carouselStarted || prefersReducedMotion) return;
    carouselStarted = true;
    testimonialTimer = window.setInterval(moveToNextTestimonial, 4500);
  };

  testimonialsTrack.addEventListener('transitionend', (event) => {
    if (event.propertyName !== 'transform' || !isMoving) return;
    if (currentTestimonialIndex >= originalCardCount) {
      testimonialsTrack.style.transition = 'none';
      currentTestimonialIndex = 0;
      testimonialsTrack.style.transform = `translate3d(0, 0, 0)`;
      requestAnimationFrame(() => {
        testimonialsTrack.style.transition = '';
        isMoving = false;
      });
      return;
    }
    isMoving = false;
  });

  testimonialsSection.classList.add('has-reveal');
  const resetTestimonialPosition = () => {
    testimonialsTrack.style.transition = 'none';
    currentTestimonialIndex = 0;
    testimonialsTrack.style.transform = 'translate3d(0, 0, 0)';
    requestAnimationFrame(() => {
      testimonialsTrack.style.transition = '';
      isMoving = false;
    });
  };
  requestAnimationFrame(resetTestimonialPosition);
  window.addEventListener('load', resetTestimonialPosition, { once: true });
  window.addEventListener('resize', resetTestimonialPosition, { passive: true });

  if ('IntersectionObserver' in window) {
    const testimonialsObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          testimonialsSection.classList.add('is-visible');
          startTestimonialsCarousel();
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.18 });
    testimonialsObserver.observe(testimonialsSection);
  } else {
    testimonialsSection.classList.add('is-visible');
    startTestimonialsCarousel();
  }

  window.addEventListener('pagehide', () => {
    if (testimonialTimer) window.clearInterval(testimonialTimer);
  }, { once: true });
}

// Industries: reveal cards from different directions as the section enters view.
const industriesSection = document.querySelector('.industries-section');
if (industriesSection) {
  industriesSection.classList.add('has-reveal');
  const showIndustries = () => industriesSection.classList.add('is-visible');

  if ('IntersectionObserver' in window) {
    const industriesObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          showIndustries();
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });
    industriesObserver.observe(industriesSection);
  } else {
    showIndustries();
  }
}

// Trusted brands: reveal the heading and logos in a staggered sequence.
const brandsSection = document.querySelector('.brands-section');
if (brandsSection) {
  brandsSection.classList.add('has-reveal');
  const showBrands = () => brandsSection.classList.add('is-visible');

  if ('IntersectionObserver' in window) {
    const brandsObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          showBrands();
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.18 });
    brandsObserver.observe(brandsSection);
  } else {
    showBrands();
  }
}

// Home page entrance animations: reveal each visible section once as it enters the viewport.
const homeEntranceSections = [
  { selector: '.hero', targets: ['.hero-inner'], name: 'hero' },
  { selector: '.about-reference:not([aria-hidden="true"])', targets: ['.about-reference-inner'], name: 'about' },
  { selector: '.why-choose-section', targets: ['.why-choose-layout'], name: 'why' },
  { selector: '.verticals-showcase', targets: ['.verticals-container'], name: 'verticals' },
  { selector: '.industries-section', targets: ['.industries-header', '.industries-arch-stage'], name: 'industries' },
  { selector: '.testimonials-section', targets: ['.testimonials-inner'], name: 'testimonials' },
  { selector: '.brands-section', targets: ['.brands-inner'], name: 'brands' },
  { selector: '.process-section:not([aria-hidden="true"])', targets: ['.process-container'], name: 'process' },
  { selector: '.cta-reference', targets: ['.cta-reference-inner'], name: 'cta' }
];

const createEntranceObserver = (section, threshold) => {
  if (!('IntersectionObserver' in window)) return null;

  const observer = new IntersectionObserver((entries, currentObserver) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('is-visible');
      currentObserver.unobserve(entry.target);
    });
  }, { threshold, rootMargin: '0px' });

  observer.observe(section);
  return observer;
};

homeEntranceSections.forEach(({ selector, targets, name }) => {
  document.querySelectorAll(selector).forEach((section) => {
    section.classList.add('home-entrance', `home-entrance-${name}`);
    targets.forEach((targetSelector) => {
      section.querySelectorAll(targetSelector).forEach((target) => {
        target.classList.add('home-entrance-target');
      });
    });

    const sectionObserver = createEntranceObserver(section, name === 'about' ? 0.45 : 0.25);
    if (!sectionObserver) {
      section.classList.add('is-visible');
    }
  });
});

// ==========================================================================
// Enquiry Popup Modal Controller
// ==========================================================================
const enquiryModal = document.getElementById('enquiryModal');
const closeEnquiryBtn = document.getElementById('closeEnquiryModal');
const enquiryForm = document.getElementById('enquiryPopupForm');
const popupFeedback = document.getElementById('popupFeedback');
const popupSelect = document.getElementById('popupRequirement');
const popupService = document.getElementById('popupService');
const popupSubmitBtn = document.getElementById('popupSubmitBtn');

const enquiryServiceOptions = {
  'personalised-inputs': [
    'Doctor Inputs',
    'Desk Accessories',
    'Calendars & Planners',
    'Patient Engagement Kits',
    'Promotional Merchandise',
    'Custom Campaign Kits'
  ],
  'corporate-gifting': [
    'Executive Gift Sets',
    'Employee Welcome Kits',
    'Client Appreciation Gifts',
    'Festive Gift Boxes',
    'Premium Drinkware',
    'Custom Gift Hampers'
  ],
  'events-exhibitions': [
    'Event Starter Kits',
    'Exhibition Displays',
    'Conference Gifting',
    'Launch Experiences',
    'Booth Essentials',
    'Event Merchandise'
  ],
  'branding-marketing': [
    'Brand Identity Kits',
    'Campaign Collateral',
    'Digital Brand Assets',
    'Packaging & Print',
    'Promotional Branding',
    'Custom Brand Experiences'
  ]
};
window.ryzeEnquiryServiceOptions = enquiryServiceOptions;

function populateServiceOptions(category = '') {
  if (!popupService) return;

  popupService.innerHTML = '<option value="" selected>What would you like us to create? *</option>';
  const options = enquiryServiceOptions[category] || [];

  options.forEach((label) => {
    const option = document.createElement('option');
    option.value = label.toLowerCase().replace(/&/g, 'and').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
    option.textContent = label;
    popupService.appendChild(option);
  });

  popupService.disabled = options.length === 0;
  popupService.classList.remove('selected-active');
}

function openEnquiryModal(category = '') {
  if (!enquiryModal) return;

  const selectedCategory = category || document.body.dataset.enquiryCategory || '';
  if (popupSelect) {
    popupSelect.value = selectedCategory;
    popupSelect.classList.toggle('selected-active', Boolean(selectedCategory));
  }
  populateServiceOptions(selectedCategory);

  enquiryModal.classList.add('is-open');
  enquiryModal.setAttribute('aria-hidden', 'false');
  document.body.style.overflow = 'hidden';

  const firstInput = document.getElementById('popupName');
  if (firstInput) {
    setTimeout(() => firstInput.focus(), 150);
  }
}

function closeEnquiryModal() {
  if (!enquiryModal) return;
  enquiryModal.classList.remove('is-open');
  enquiryModal.setAttribute('aria-hidden', 'true');
  document.body.style.overflow = '';
}

// Open modal triggers
document.querySelectorAll('[data-open-enquiry], .nav-cta, .enquire-now-trigger').forEach((btn) => {
  btn.addEventListener('click', (e) => {
    if (enquiryModal) {
      e.preventDefault();
      openEnquiryModal(btn.dataset.enquiryCategory || '');
    }
  });
});

// Close triggers
if (closeEnquiryBtn) {
  closeEnquiryBtn.addEventListener('click', closeEnquiryModal);
}

if (enquiryModal) {
  // Click outside to close
  enquiryModal.addEventListener('click', (e) => {
    if (e.target === enquiryModal) {
      closeEnquiryModal();
    }
  });

  // ESC key to close
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && enquiryModal.classList.contains('is-open')) {
      closeEnquiryModal();
    }
  });
}

// Custom select styling
if (popupSelect) {
  popupSelect.addEventListener('change', function () {
    if (this.value) {
      this.classList.add('selected-active');
    } else {
      this.classList.remove('selected-active');
    }
    populateServiceOptions(this.value);
  });
}

// Form submission & validation
if (enquiryForm && popupFeedback) {
  enquiryForm.addEventListener('submit', function (e) {
    e.preventDefault();

    const name = document.getElementById('popupName');
    const email = document.getElementById('popupEmail');
    const phone = document.getElementById('popupPhone');
    const requirement = document.getElementById('popupRequirement');
    const service = document.getElementById('popupService');

    let isValid = true;
    [name, email, phone, requirement, service].forEach((field) => {
      if (field) {
        const box = field.closest('.popup-input-box');
        if (!field.value.trim()) {
          isValid = false;
          if (box) box.classList.add('has-error');
        } else {
          if (box) box.classList.remove('has-error');
        }
      }
    });

    if (email && email.value.trim() && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
      isValid = false;
      const box = email.closest('.popup-input-box');
      if (box) box.classList.add('has-error');
    }

    if (!isValid) {
      popupFeedback.className = 'popup-feedback error';
      popupFeedback.textContent = 'Please fill in all required fields marked with * correctly.';
      return;
    }

    if (popupSubmitBtn) {
      popupSubmitBtn.disabled = true;
      popupSubmitBtn.style.opacity = '0.7';
      popupSubmitBtn.innerHTML = 'Submitting...';
    }

    const formData = new FormData(enquiryForm);
    formData.set('access_key', '5db07ed9-9425-4536-ab2f-690299591459');
    formData.set('subject', `New Enquiry from ${(document.getElementById('popupName')?.value || 'Visitor').trim()} — Ryze Marketing`);
    formData.set('from_name', 'Ryze Marketing Website');
    if (popupSelect && popupSelect.selectedIndex >= 0) {
      formData.set('requirement', popupSelect.options[popupSelect.selectedIndex].text);
    }
    if (popupService && popupService.selectedIndex >= 0 && popupService.value) {
      formData.set('service', popupService.options[popupService.selectedIndex].text);
    }

    fetch('https://api.web3forms.com/submit', {
      method: 'POST',
      body: formData,
    })
      .then((res) => res.json())
      .then((data) => {
        if (!data.success) {
          throw new Error(data.message || 'Submission failed');
        }
        enquiryForm.reset();
        const pageCategory = document.body.dataset.enquiryCategory || '';
        if (popupSelect) {
          popupSelect.value = pageCategory;
          popupSelect.classList.toggle('selected-active', Boolean(pageCategory));
        }
        populateServiceOptions(pageCategory);

        popupFeedback.className = 'popup-feedback success';
        popupFeedback.textContent = 'Thank you! Your enquiry has been submitted successfully. Our team will get back to you shortly.';

        setTimeout(() => {
          closeEnquiryModal();
          popupFeedback.className = 'popup-feedback';
          popupFeedback.textContent = '';
        }, 2000);
      })
      .catch(() => {
        popupFeedback.className = 'popup-feedback error';
        popupFeedback.textContent = 'Something went wrong while sending your enquiry. Please try again.';
      })
      .finally(() => {
        if (popupSubmitBtn) {
          popupSubmitBtn.disabled = false;
          popupSubmitBtn.style.opacity = '1';
          popupSubmitBtn.innerHTML = '<span>Submit Enquiry</span><svg class="button-icon" aria-hidden="true"><use href="#icon-arrow" /></svg>';
        }
      });
  });

  // Clear errors on input
  enquiryForm.querySelectorAll('input, select, textarea').forEach((input) => {
    input.addEventListener('input', function () {
      const box = this.closest('.popup-input-box');
      if (box) box.classList.remove('has-error');
      if (popupFeedback.classList.contains('error')) {
        popupFeedback.className = 'popup-feedback';
        popupFeedback.textContent = '';
      }
    });
  });
}

// Reel cards enter from different directions when their section reaches the viewport.
const reelSections = document.querySelectorAll('.pi-reel-section');
if (reelSections.length) {
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (reducedMotion || !('IntersectionObserver' in window)) {
    reelSections.forEach((section) => section.classList.add('is-visible'));
  } else {
    const reelObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      });
    }, { threshold: 0.18 });

    reelSections.forEach((section) => {
      section.classList.add('pi-reel-entrance-ready');
      reelObserver.observe(section);
    });
  }
}
