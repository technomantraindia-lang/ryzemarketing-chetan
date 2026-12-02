(function () {
  const loadingStartedAt = performance.now();
  const minimumLoadingTime = 360;

  const categories = {
    corporate: {
      name: 'Corporate Gifting',
      bannerBefore: 'Corporate',
      bannerAfter: 'Gifting',
      description: 'We offer customised corporate gifting solutions that help businesses appreciate people, strengthen relationships and create lasting brand impressions.',
      heroImage: '../../assets/Corporate%20Gifting/corporate-gifting.png',
      heroTitle: 'Curated gifting for every [[relationship]].',
      heroLead: 'We offer customised corporate gifting solutions that help businesses appreciate people, strengthen relationships and create lasting brand impressions.',
      featureTitle: 'Why Corporate Gifting Matters?',
      solutionsKicker: 'OUR OFFERINGS',
      solutionsTitle: 'Curated Gifting for Every [[Relationship]]',
      solutionsLead: 'We offer customised corporate gifting solutions that help businesses appreciate people, strengthen relationships and create lasting brand impressions.',
      catalogueUrl: '',
      brandLogos: [
        ['borosil', 'Borosil'],
        ['cello', 'Cello'],
        ['laopala', 'La Opala'],
        ['luxat', 'Luxat'],
        ['milton', 'Milton'],
        ['yera', 'Yera Glassware'],
        ['welspun', 'Welspun'],
        ['mafatlal', 'Mafatlal'],
        ['dibha', 'Dibha'],
        ['easycare', 'Easycare'],
        ['vip', 'VIP Happy Journey'],
        ['treo', 'Cello Treo']
      ],
      cards: [
        ['Branded Gifts', 'Customised merchandise and utility products featuring your brand identity.', 'icon-gift', 'Corporate%20Gifting/Premium%20Drinkware.png'],
        ['Festival Hampers', 'Thoughtfully curated hampers for festive celebrations and corporate occasions.', 'icon-calendar', 'Corporate%20Gifting/Festive%20Gift%20Boxes.png'],
        ['Employee Welcome Kits', 'Personalised onboarding kits that make employees feel valued from day one.', 'icon-users', 'Corporate%20Gifting/Employee%20Welcome%20Kits.png'],
        ['Medical Educational Inputs', 'Customised educational and promotional materials designed for healthcare professionals.', 'icon-stethoscope', 'Personalised%20Inputs/Medical%20%26%20Educational%20Inputs.png'],
        ['Customised Concept Inputs', 'Creative, tailor-made gifting concepts developed around your brand, campaign or occasion.', 'icon-diamond', 'Corporate%20Gifting/Custom%20Gift%20Hampers.png']
      ]
    },
    events: {
      name: 'Events & Exhibitions',
      bannerBefore: 'Events &',
      bannerAfter: 'Exhibitions',
      description: 'We conceptualise and execute impactful events and exhibition experiences — from creative stall designs and fabrication to engaging conferences, launches and corporate gatherings.',
      heroImage: '../../assets/Events%20%26%20Exhibitions/events-exhibitions.png',
      heroTitle: 'Experiences designed for every [[exhibition]].',
      heroLead: 'We conceptualise and execute impactful events and exhibition experiences — from creative stall designs and fabrication to engaging conferences, launches and corporate gatherings.',
      featureTitle: 'Why Events & Exhibitions Matter?',
      solutionsKicker: 'OUR OFFERINGS',
      solutionsTitle: 'Experiences Designed for Every [[Exhibition]]',
      solutionsLead: 'We conceptualise and execute impactful events and exhibition experiences — from creative stall designs and fabrication to engaging conferences, launches and corporate gatherings.',
      cards: [
        ['Stall Designing', 'Creative, customised stall concepts that bring your brand identity to life.', 'icon-layers', 'Events%20%26%20Exhibitions/events-exhibition-displays.png', 'Events%20%26%20Exhibitions/events-exhibition-displays1.png'],
        ['Stall Fabrication', 'End-to-end fabrication and on-site execution of exhibition stalls.', 'icon-gear', 'Events%20%26%20Exhibitions/events-booth-essentials.png'],
        ['Live Conference Gifting', 'Personalised gifting experiences that engage delegates and create memorable moments.', 'icon-gift', 'Events%20%26%20Exhibitions/events-conference-gifting.png'],
        ['Product Launch Events', 'Well-planned launch experiences to showcase products and build brand excitement.', 'icon-bulb', 'Events%20%26%20Exhibitions/events-launch-experiences.png'],
        ['Annual Meetings', 'Seamless event planning and execution for corporate annual meets and business gatherings.', 'icon-calendar', 'Events%20%26%20Exhibitions/events-event-starter-kits.png'],
        ['Continuing Medical Education (CME)', 'Organising professional medical education programmes and engaging experiences for healthcare professionals.', 'icon-stethoscope', 'Events%20%26%20Exhibitions/events-event-merchandise.png']
      ],
      gallery: [
        {
          title: 'Stall Designing',
          images: [
            '../../assets/event%20gallery/1.png',
            '../../assets/event%20gallery/1.1.png',
            '../../assets/event%20gallery/1.2.png',
            '../../assets/event%20gallery/1.3.png'
          ]
        },
        {
          title: 'Stall Fabrication',
          images: [
            '../../assets/event%20gallery/2.png',
            '../../assets/event%20gallery/2.1.png',
            '../../assets/event%20gallery/2.2.png',
            '../../assets/event%20gallery/2.3.png'
          ]
        },
        {
          title: 'Live Conference Gifting',
          images: [
            '../../assets/event%20gallery/3.png',
            '../../assets/event%20gallery/3.1.png',
            '../../assets/event%20gallery/3.2.png',
            '../../assets/event%20gallery/3.3.png'
          ]
        },
        {
          title: 'Product Launch Events',
          images: [
            '../../assets/event%20gallery/4.png',
            '../../assets/event%20gallery/4.1.png',
            '../../assets/event%20gallery/4.2.png',
            '../../assets/event%20gallery/4.3.png'
          ]
        },
        {
          title: 'Continuing Medical Education (CME)',
          images: [
            '../../assets/event%20gallery/5.png',
            '../../assets/event%20gallery/5.1.png',
            '../../assets/event%20gallery/5.2.png'
          ]
        }
      ]
    },
    branding: {
      name: 'Branding & Marketing',
      bannerBefore: 'Branding &',
      bannerAfter: 'Marketing',
      description: 'Turning brand thinking into useful, consistent and memorable marketing experiences across every touchpoint.',
      heroImage: '../../assets/Branding%20%26%20Marketing/branding-marketing.png',
      heroTitle: 'Strategic branding that makes every [[brand interaction]] count.',
      heroLead: 'Build stronger recognition with customised marketing materials designed around your message, audience and visual identity.',
      featureTitle: 'Why Brand Consistency Matters?',
      solutionsTitle: 'Brand Experiences for Every [[Touchpoint]]',
      solutionsLead: 'Bring your brand to life through consistent products, campaigns and physical experiences that people remember.',
      cards: [
        ['Brand Identity Kits', 'Thoughtful brand essentials that keep your visual identity consistent and visible.', 'icon-target', 'Branding%20%26%20Marketing/Brand%20Identity%20Kits.png'],
        ['Campaign Collateral', 'Custom campaign materials that turn a strong idea into a clear brand story.', 'icon-megaphone', 'Branding%20%26%20Marketing/Campaign%20Collateral.png'],
        ['Digital Brand Assets', 'Useful visual assets that help your message travel further and faster.', 'icon-bulb', 'Branding%20%26%20Marketing/Digital%20Brand%20Assets.png'],
        ['Packaging & Print', 'Branded packaging and print details designed to make every handover count.', 'icon-layers', 'Branding%20%26%20Marketing/Packaging%20%26%20Print.png'],
        ['Promotional Branding', 'High-utility merchandise that keeps your brand present in everyday life.', 'icon-gift', 'Branding%20%26%20Marketing/Promotional%20Branding.png'],
        ['Custom Brand Experiences', 'End-to-end ideas that connect products, people and brand purpose.', 'icon-diamond', 'Branding%20%26%20Marketing/Custom%20Brand%20Experiences.png']
      ]
    }
  };

  const pageKey = document.body.dataset.category || 'corporate';
  const config = categories[pageKey] || categories.corporate;
  const templateUrl = new URL('./Personalised%20Inputs.html', window.location.href);

  const highlight = (value) => value.replace(/\[\[(.*?)\]\]/g, '<span class="highlight-yellow">$1</span>');

  const setText = (selector, value) => {
    const element = document.querySelector(selector);
    if (element) element.textContent = value;
  };

  const updateVerticalLinks = () => {
    const links = {
      Gimmicks: './Personalised%20Inputs.html',
      'Corporate Gifting': './Corporate%20Gifting.html',
      'Events & Exhibitions': './Events%20%26%20Exhibitions.html',
      'Branding & Marketing': './Branding%20%26%20Marketing.html'
    };

    document.querySelectorAll('.nav-dropdown a, .footer-column a').forEach((link) => {
      const label = link.textContent.replace(/^\s+|\s+$/g, '').replace(/\s+/g, ' ');
      const target = Object.keys(links).find((name) => label.includes(name));
      if (target) link.setAttribute('href', links[target]);
      if (link.closest('.nav-dropdown')) link.classList.toggle('active', target === config.name);
    });
  };

  const applyCategory = () => {
    document.body.className = 'detail-page personalised-inputs-page category-detail-page';
    document.body.dataset.enquiryCategory = {
      corporate: 'corporate-gifting',
      events: 'events-exhibitions',
      branding: 'branding-marketing'
    }[pageKey] || 'personalised-inputs';

    const enquiryCategory = document.body.dataset.enquiryCategory;
    document.querySelectorAll('[data-open-enquiry], .nav-cta').forEach((trigger) => {
      trigger.dataset.enquiryCategory = enquiryCategory;
    });
    const popupRequirement = document.querySelector('#popupRequirement');
    if (popupRequirement) {
      popupRequirement.value = enquiryCategory;
      popupRequirement.classList.add('selected-active');
    }

    document.title = `${config.name} | Ryze Marketing`;

    const description = document.querySelector('meta[name="description"]');
    if (description) description.setAttribute('content', `${config.name} by Ryze Marketing — ${config.description}`);

    const bannerTitle = document.querySelector('.contact-hero-title');
    if (bannerTitle) bannerTitle.innerHTML = `${config.bannerBefore} <span>${config.bannerAfter}</span>`;
    setText('.contact-hero-subtitle', config.description);
    setText('.crumb-current', config.name);

    const heroImage = document.querySelector('.pi-collage-img');
    if (heroImage) {
      heroImage.src = config.heroImage;
      heroImage.alt = `${config.name} branded product collection`;
    }

    const heroTitle = document.querySelector('.pi-hero-title');
    if (heroTitle) heroTitle.innerHTML = highlight(config.heroTitle);
    setText('.pi-hero-lead', config.heroLead);

    const featureTitle = document.querySelector('.pi-features-title');
    if (featureTitle) featureTitle.innerHTML = highlight(config.featureTitle);

    const solutionTitle = document.querySelector('.pi-solutions-title');
    if (solutionTitle) solutionTitle.innerHTML = highlight(config.solutionsTitle);
    setText('.pi-solutions-kicker-text', config.solutionsKicker || 'WHAT WE CREATE');
    setText('.pi-solutions-lead', config.solutionsLead);

    if (pageKey === 'corporate') {
      const corporateBrandsSection = document.createElement('section');
      corporateBrandsSection.className = 'brands-section corporate-brands-section';
      corporateBrandsSection.id = 'corporate-brands';
      corporateBrandsSection.setAttribute('aria-labelledby', 'corporate-brands-title');
      corporateBrandsSection.innerHTML = `
        <div class="brands-inner">
          <p class="brands-kicker"><span></span>CURATED PRODUCT BRANDS<span></span></p>
          <h2 id="corporate-brands-title">Brands Available for<br /><em>Corporate Gifting</em></h2>
          <div class="brands-panel">
            ${config.brandLogos.map(([fileName, brandName]) => `
              <a class="brand-logo corporate-brand-link" data-catalogue-link href="#corporate-catalogue" aria-label="View ${brandName} catalogue">
                <img src="../../assets/branch/${fileName}.png" alt="${brandName}" loading="lazy" />
              </a>`).join('')}
          </div>
        </div>`;
      document.querySelector('.pi-reel-section')?.before(corporateBrandsSection);

      document.querySelectorAll('[data-catalogue-link]').forEach((link) => {
        if (config.catalogueUrl) {
          link.href = config.catalogueUrl;
          link.target = '_blank';
          link.rel = 'noopener noreferrer';
        } else {
          link.removeAttribute('target');
          link.removeAttribute('rel');
          link.setAttribute('aria-disabled', 'true');
          link.addEventListener('click', (event) => event.preventDefault());
        }
      });
    }

    document.querySelectorAll('.pi-solution-card').forEach((card, index) => {
      const item = config.cards[index];
      card.hidden = !item;
      if (!item) return;
      const [title, descriptionText, icon, image, hoverImage] = item;
      const cardTitle = card.querySelector('.pi-card-title');
      if (cardTitle) cardTitle.textContent = title;
      const cardDescription = card.querySelector('.pi-card-desc');
      if (cardDescription) cardDescription.textContent = descriptionText;
      const iconUse = card.querySelector('.pi-card-badge-icon use');
      if (iconUse) iconUse.setAttribute('href', `#${icon}`);
      const cardImage = card.querySelector('.pi-card-photo');
      if (cardImage) {
        const imageSrc = `../../assets/${image}`;
        const hoverImageSrc = hoverImage ? `../../assets/${hoverImage}` : '';
        cardImage.src = imageSrc;
        cardImage.alt = `${title} — ${config.name}`;

        if (hoverImageSrc && !cardImage.dataset.hoverBound) {
          cardImage.dataset.hoverBound = 'true';
          cardImage.dataset.defaultSrc = imageSrc;
          cardImage.dataset.hoverSrc = hoverImageSrc;

          const preload = new Image();
          preload.src = hoverImageSrc;

          const showHoverImage = () => {
            cardImage.src = hoverImageSrc;
          };
          const showDefaultImage = () => {
            cardImage.src = imageSrc;
          };

          cardImage.addEventListener('pointerenter', showHoverImage);
          cardImage.addEventListener('pointerleave', showDefaultImage);
          cardImage.addEventListener('focus', showHoverImage);
          cardImage.addEventListener('blur', showDefaultImage);
        }
      }
    });

    // Keep the live project gallery on Events & Exhibitions only.
    const reelSection = document.querySelector('.pi-reel-section');
    if (reelSection) {
      if (pageKey !== 'events') {
        reelSection.remove();
      } else {
        const galleryHeader = reelSection.querySelector('.pi-reel-header');
        if (galleryHeader) {
          const galleryKickerText = galleryHeader.querySelector('.pi-solutions-kicker-text');
          if (galleryKickerText) galleryKickerText.textContent = 'OUR WORK';
          const galleryTitle = galleryHeader.querySelector('h2');
          if (galleryTitle) galleryTitle.innerHTML = 'Live Project<br /><span class="highlight-yellow">Gallery</span>';
          const galleryLead = galleryHeader.querySelector('p');
          if (galleryLead) galleryLead.textContent = 'Explore live project photographs from our exhibitions, launches, conferences and corporate gatherings.';
        }

        const gallery = config.gallery || [];
        const galleryModal = document.createElement('div');
        galleryModal.className = 'event-gallery-modal';
        galleryModal.hidden = true;
        galleryModal.innerHTML = `
          <div class="event-gallery-backdrop" data-gallery-close></div>
          <div class="event-gallery-dialog" role="dialog" aria-modal="true" aria-label="Project image viewer">
            <button class="event-gallery-close" type="button" data-gallery-close aria-label="Close project gallery">&times;</button>
            <button class="event-gallery-nav event-gallery-prev" type="button" data-gallery-prev aria-label="Previous image">&#8592;</button>
            <img class="event-gallery-modal-image" alt="" />
            <button class="event-gallery-nav event-gallery-next" type="button" data-gallery-next aria-label="Next image">&#8594;</button>
            <div class="event-gallery-thumbs" aria-label="Project images"></div>
          </div>`;
        document.body.appendChild(galleryModal);

        const modalImage = galleryModal.querySelector('.event-gallery-modal-image');
        const modalThumbs = galleryModal.querySelector('.event-gallery-thumbs');
        const previousButton = galleryModal.querySelector('[data-gallery-prev]');
        const nextButton = galleryModal.querySelector('[data-gallery-next]');
        let activeProject = null;
        let activeImageIndex = 0;

        const renderGalleryImage = () => {
          if (!activeProject) return;
          const imageCount = activeProject.images.length;
          activeImageIndex = (activeImageIndex + imageCount) % imageCount;
          const imagePath = activeProject.images[activeImageIndex];
          modalImage.src = imagePath;
          modalImage.alt = `${activeProject.title} project image ${activeImageIndex + 1}`;
          previousButton.hidden = imageCount < 2;
          nextButton.hidden = imageCount < 2;
          modalThumbs.replaceChildren();
          activeProject.images.forEach((thumbnailPath, index) => {
            const thumbnailButton = document.createElement('button');
            thumbnailButton.className = 'event-gallery-thumb';
            thumbnailButton.type = 'button';
            thumbnailButton.setAttribute('aria-label', `View ${activeProject.title} image ${index + 1}`);
            thumbnailButton.classList.toggle('is-active', index === activeImageIndex);
            const thumbnail = document.createElement('img');
            thumbnail.src = thumbnailPath;
            thumbnail.alt = '';
            thumbnail.loading = 'lazy';
            thumbnailButton.appendChild(thumbnail);
            thumbnailButton.addEventListener('click', () => {
              activeImageIndex = index;
              renderGalleryImage();
            });
            modalThumbs.appendChild(thumbnailButton);
          });
        };

        const closeGallery = () => {
          galleryModal.hidden = true;
          document.body.classList.remove('event-gallery-open');
        };

        const openGallery = (project, startIndex = 0) => {
          activeProject = project;
          activeImageIndex = startIndex;
          galleryModal.hidden = false;
          document.body.classList.add('event-gallery-open');
          renderGalleryImage();
          galleryModal.querySelector('.event-gallery-close').focus();
        };

        galleryModal.querySelectorAll('[data-gallery-close]').forEach((closeTrigger) => {
          closeTrigger.addEventListener('click', closeGallery);
        });
        previousButton.addEventListener('click', () => {
          activeImageIndex -= 1;
          renderGalleryImage();
        });
        nextButton.addEventListener('click', () => {
          activeImageIndex += 1;
          renderGalleryImage();
        });
        document.addEventListener('keydown', (event) => {
          if (galleryModal.hidden) return;
          if (event.key === 'Escape') closeGallery();
          if (event.key === 'ArrowLeft') {
            activeImageIndex -= 1;
            renderGalleryImage();
          }
          if (event.key === 'ArrowRight') {
            activeImageIndex += 1;
            renderGalleryImage();
          }
        });

        reelSection.querySelectorAll('.pi-reel-card').forEach((card, index) => {
          const item = gallery[index];
          card.hidden = !item;
          if (!item) return;

          card.classList.add('event-gallery-card');
          card.setAttribute('aria-label', `${item.title}. Open project images.`);
          card.setAttribute('role', 'button');
          card.tabIndex = 0;
          const reelVideo = card.querySelector('.pi-reel-video');
          if (reelVideo) reelVideo.remove();
          const reelEmpty = card.querySelector('.pi-reel-empty');
          if (reelEmpty) reelEmpty.remove();

          let cardImage = card.querySelector('.pi-gallery-image');
          if (!cardImage) {
            cardImage = document.createElement('img');
            cardImage.className = 'pi-gallery-image';
            card.insertBefore(cardImage, card.firstChild);
          }
          cardImage.src = item.images[0];
          cardImage.alt = `${item.title} project gallery`;
          cardImage.loading = 'lazy';
          let cardImageIndex = 0;
          if (item.images.length > 1) {
            window.setInterval(() => {
              cardImageIndex = (cardImageIndex + 1) % item.images.length;
              cardImage.src = item.images[cardImageIndex];
            }, 3000);
          }

          const caption = card.querySelector('.pi-reel-caption');
          if (caption) caption.remove();
          card.addEventListener('click', () => openGallery(item, cardImageIndex));
          card.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
              event.preventDefault();
              openGallery(item, cardImageIndex);
            }
          });
        });
      }
    }
    document.querySelectorAll('.gimmicks-only-section').forEach((section) => section.remove());

    const processKicker = document.querySelector('.detail-process-heading .detail-kicker');
    if (processKicker) processKicker.innerHTML = '<span></span>OUR APPROACH';

    const processTitle = document.querySelector('.detail-process-heading h2');
    if (processTitle) processTitle.innerHTML = 'From Brief to <em>Brand Impact</em>';

    const processLead = document.querySelector('.detail-process-heading p');
    if (processLead) processLead.textContent = 'A clear, collaborative process that keeps your audience and objectives at the centre.';

    const processSteps = [
      ['icon-calendar', 'Understand', 'We learn about your goals, audience and communication needs.'],
      ['icon-bulb', 'Conceptualise', 'We develop ideas, formats and product options that fit your brand.'],
      ['icon-gear', 'Create', 'We design, source and customise every detail for the best fit.'],
      ['icon-truck', 'Deliver', 'We coordinate execution and ensure a smooth, reliable delivery.']
    ];

    document.querySelectorAll('.detail-process-step').forEach((step, index) => {
      const item = processSteps[index];
      if (!item) return;
      const icon = step.querySelector('.detail-process-icon use');
      if (icon) icon.setAttribute('href', `#${item[0]}`);
      const title = step.querySelector('h3');
      if (title) title.textContent = item[1];
      const description = step.querySelector('p');
      if (description) description.textContent = item[2];
    });

    const ctaTitle = document.querySelector('.cta-reference-copy h2');
    if (ctaTitle) ctaTitle.innerHTML = `Let’s Bring Your ${config.name}<br /><em>Ideas to Life</em>`;
    const ctaLead = document.querySelector('.cta-reference-lead');
    if (ctaLead) ctaLead.innerHTML = `Partner with Ryze Marketing for customised ${config.name.toLowerCase()} solutions, <br class="cta-desktop-only" />brand experiences and memorable campaigns.`;

    document.querySelectorAll('.cta-reference-action a').forEach((link) => {
      link.href = `../contact.html?category=${enquiryCategory}#contact-form-section`;
    });

    document.querySelectorAll('.pi-reel-card').forEach((reelCard) => {
      const reelVideo = reelCard.querySelector('.pi-reel-video');
      const reelEmpty = reelCard.querySelector('.pi-reel-empty');
      if (!reelVideo || !reelEmpty) return;

      const showReelFallback = () => {
        reelVideo.hidden = true;
        reelEmpty.hidden = false;
      };
      reelVideo.addEventListener('error', showReelFallback, { once: true });
      if (reelVideo.readyState === 0) reelVideo.load();
    });

    updateVerticalLinks();
  };

  fetch(templateUrl)
    .then((response) => {
      if (!response.ok) throw new Error(`Template request failed: ${response.status}`);
      return response.text();
    })
    .then(async (markup) => {
      const remainingTime = minimumLoadingTime - (performance.now() - loadingStartedAt);
      if (remainingTime > 0) {
        await new Promise((resolve) => setTimeout(resolve, remainingTime));
      }

      const template = new DOMParser().parseFromString(markup, 'text/html');
      template.body.querySelectorAll('script').forEach((script) => script.remove());
      document.body.replaceChildren(...Array.from(template.body.childNodes).map((node) => document.importNode(node, true)));
      applyCategory();

      const appScript = document.createElement('script');
      appScript.src = '../../script.js';
      document.body.appendChild(appScript);
    })
    .catch((error) => {
      document.body.innerHTML = '<main style="padding:48px 20px;font-family:Arial,sans-serif;text-align:center"><h1>Page could not be loaded</h1><p>Please refresh and try again.</p></main>';
      console.error(error);
    });
})();
