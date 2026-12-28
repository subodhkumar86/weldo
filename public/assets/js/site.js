/* WELDO.IN Interactive Frontend Utilities */
document.addEventListener('DOMContentLoaded', () => {
  // Mobile menu toggle
  const mobileBtn = document.querySelector('[data-mobile-toggle]');
  const mobileDrawer = document.querySelector('[data-mobile-drawer]');
  if (mobileBtn && mobileDrawer) {
    mobileBtn.addEventListener('click', () => {
      const isOpen = mobileDrawer.classList.toggle('open');
      mobileBtn.setAttribute('aria-expanded', String(isOpen));
    });
  }

  // FAQ Accordion
  document.querySelectorAll('.faq-q').forEach((btn) => {
    btn.addEventListener('click', () => {
      const item = btn.closest('.faq-item');
      if (!item) return;
      const isOpen = item.classList.toggle('open');
      btn.setAttribute('aria-expanded', String(isOpen));
    });
  });

  // Interface Showcase Tabs
  document.querySelectorAll('[data-tab-group]').forEach((group) => {
    const buttons = group.querySelectorAll('[data-tab-target]');
    const panels = group.querySelectorAll('[data-tab-panel]');
    buttons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const target = btn.getAttribute('data-tab-target');
        buttons.forEach((b) => b.classList.toggle('active', b === btn));
        panels.forEach((p) => p.classList.toggle('active', p.getAttribute('data-tab-panel') === target));
      });
    });
  });

  // Product Catalogue Live Search & Filter
  const searchInput = document.querySelector('[data-product-search]');
  const catButtons = document.querySelectorAll('[data-cat-filter]');
  const productCards = document.querySelectorAll('[data-product-card]');
  if (productCards.length > 0) {
    let activeCat = 'all';
    const applyFilter = () => {
      const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
      productCards.forEach((card) => {
        const text = (card.getAttribute('data-search-text') || '').toLowerCase();
        const cat = (card.getAttribute('data-category') || '').toLowerCase();
        const matchText = !q || text.includes(q);
        const matchCat = activeCat === 'all' || cat === activeCat;
        card.style.display = (matchText && matchCat) ? '' : 'none';
      });
    };
    if (searchInput) searchInput.addEventListener('input', applyFilter);
    catButtons.forEach((btn) => {
      btn.addEventListener('click', () => {
        activeCat = (btn.getAttribute('data-cat-filter') || 'all').toLowerCase();
        catButtons.forEach((b) => b.classList.toggle('active', b === btn));
        applyFilter();
      });
    });
  }

  // Pre-fill enquiry form from pricing plan buttons
  document.querySelectorAll('[data-prefill-product]').forEach((link) => {
    link.addEventListener('click', () => {
      const pid = link.getAttribute('data-prefill-product');
      const tier = link.getAttribute('data-prefill-tier');
      const ftype = link.getAttribute('data-prefill-type');
      const prodSel = document.querySelector('select[name="product_id"]');
      const tierSel = document.querySelector('select[name="plan_tier"]');
      const typeInput = document.querySelector('input[name="form_type"]');
      if (prodSel && pid) prodSel.value = pid;
      if (tierSel && tier) tierSel.value = tier;
      if (typeInput && ftype) typeInput.value = ftype;
    });
  });

  // Reveal floating CTA only after scrolling past the hero
  const floatingCta = document.querySelector('.floating-cta');
  if (floatingCta) {
    const toggleFloating = () => {
      floatingCta.classList.toggle('visible', window.scrollY > 420);
    };
    window.addEventListener('scroll', toggleFloating, { passive: true });
    toggleFloating();
  }

  // Form submit loading state (prevents duplicate submissions)
  document.querySelectorAll('form[action="/enquiry/submit"]').forEach((form) => {
    form.addEventListener('submit', () => {
      const btn = form.querySelector('button[type="submit"]');
      if (btn && !btn.disabled) {
        btn.disabled = true;
        btn.textContent = 'Submitting...';
      }
    });
  });

  // Hero Interactive App Sidebar Switcher
  const heroApp = document.querySelector('[data-hero-app]');
  if (heroApp) {
    const heroBtns = heroApp.querySelectorAll('[data-hero-tab]');
    const heroPanels = heroApp.querySelectorAll('[data-hero-panel]');
    heroBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const key = btn.getAttribute('data-hero-tab');
        heroBtns.forEach((b) => b.classList.toggle('active', b === btn));
        heroPanels.forEach((p) => p.classList.toggle('active', p.getAttribute('data-hero-panel') === key));
      });
    });
  }

  // Pricing Page Interactive Product Filter Tabs
  const pricingBtns = document.querySelectorAll('[data-pricing-filter]');
  const pricingSections = document.querySelectorAll('[data-pricing-section]');
  if (pricingBtns.length > 0 && pricingSections.length > 0) {
    pricingBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const target = btn.getAttribute('data-pricing-filter');
        pricingBtns.forEach((b) => b.classList.toggle('active', b === btn));
        pricingSections.forEach((sec) => {
          const slug = sec.getAttribute('data-pricing-section');
          sec.style.display = (target === 'all' || slug === target) ? '' : 'none';
        });
      });
    });
  }

  // Interactive 50/50 Annual Plan Estimator on /pricing
  const estRoot = document.querySelector('[data-plan-estimator]');
  if (estRoot) {
    try {
      const catalog = JSON.parse(estRoot.getAttribute('data-catalog') || '[]');
      if (catalog.length > 0) {
        let selectedProductId = catalog[0].id;
        let selectedTier = 'professional';

        const formatInr = (n) => '₹' + Math.round(n).toLocaleString('en-IN');
        const prodBtns = estRoot.querySelectorAll('[data-est-product]');
        const tierBtns = estRoot.querySelectorAll('[data-est-tier]');
        const outProd = estRoot.querySelector('[data-est-out-product]');
        const outTier = estRoot.querySelector('[data-est-out-tier]');
        const outAnnual = estRoot.querySelector('[data-est-out-annual]');
        const outHalf1 = estRoot.querySelector('[data-est-out-half1]');
        const outHalf2 = estRoot.querySelector('[data-est-out-half2]');
        const outPromo = estRoot.querySelector('[data-est-out-promo]');
        const applyBtn = estRoot.querySelector('[data-est-apply]');

        const renderEst = () => {
          const prod = catalog.find((p) => Number(p.id) === Number(selectedProductId)) || catalog[0];
          const plan = (prod.plans && prod.plans[selectedTier]) || Object.values(prod.plans || {})[0];
          if (!plan) return;
          const half = Number(plan.price) / 2;
          if (outProd) outProd.textContent = prod.name;
          if (outTier) outTier.textContent = plan.name;
          if (outAnnual) outAnnual.textContent = formatInr(plan.price);
          if (outHalf1) outHalf1.textContent = formatInr(half);
          if (outHalf2) outHalf2.textContent = formatInr(half);
          if (outPromo) {
            outPromo.textContent = prod.promo_eligible
              ? 'Selected Product: Eligible for 10% instant discount (confirm with sales).'
              : 'Standard Annual Pricing (10% instant discount applies to selected products only).';
          }
          if (applyBtn) {
            applyBtn.setAttribute('data-prefill-product', String(prod.id));
            applyBtn.setAttribute('data-prefill-tier', selectedTier);
            applyBtn.setAttribute('data-prefill-type', 'subscription');
          }
        };

        prodBtns.forEach((b) => {
          b.addEventListener('click', () => {
            selectedProductId = Number(b.getAttribute('data-est-product'));
            prodBtns.forEach((x) => x.classList.toggle('active', x === b));
            renderEst();
          });
        });

        tierBtns.forEach((b) => {
          b.addEventListener('click', () => {
            selectedTier = String(b.getAttribute('data-est-tier'));
            tierBtns.forEach((x) => x.classList.toggle('active', x === b));
            renderEst();
          });
        });

        if (applyBtn) {
          applyBtn.addEventListener('click', () => {
            const prodSel = document.querySelector('select[name="product_id"]');
            const tierSel = document.querySelector('select[name="plan_tier"]');
            if (prodSel) prodSel.value = String(selectedProductId);
            if (tierSel) tierSel.value = selectedTier;
          });
        }

        renderEst();
      }
    } catch (e) {
      // Fail gracefully if JSON parse fails
    }
  }

  // Smooth progressive scroll reveal for cards & sections
  if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const targets = document.querySelectorAll('.bento-card, .workflow-node, .promo-banner, .estimator-shell');
    if (targets.length > 0) {
      document.documentElement.classList.add('js-ready');
      targets.forEach((el) => el.classList.add('reveal'));
      const obs = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('in-view');
            obs.unobserve(entry.target);
          }
        });
      }, { threshold: 0.08 });
      targets.forEach((el) => obs.observe(el));
    }
  }

  // Quick Demo Modal controller (open, close, Escape, backdrop click)
  const demoModal = document.querySelector('[data-demo-modal]');
  if (demoModal) {
    const openModal = () => {
      demoModal.hidden = false;
      const firstInput = demoModal.querySelector('input[name="full_name"]');
      if (firstInput) firstInput.focus();
    };
    const closeModal = () => { demoModal.hidden = true; };

    document.querySelectorAll('[data-open-demo-modal]').forEach((el) => {
      el.addEventListener('click', openModal);
    });
    demoModal.querySelectorAll('[data-close-demo-modal]').forEach((el) => {
      el.addEventListener('click', closeModal);
    });
    demoModal.addEventListener('click', (e) => {
      if (e.target === demoModal) closeModal();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !demoModal.hidden) closeModal();
    });
  }

  // Live FAQ Search Filter on /faqs
  const faqSearch = document.querySelector('[data-faq-search]');
  const faqItems = document.querySelectorAll('[data-faq-item]');
  if (faqSearch && faqItems.length > 0) {
    faqSearch.addEventListener('input', () => {
      const q = faqSearch.value.trim().toLowerCase();
      faqItems.forEach((item) => {
        const text = (item.getAttribute('data-faq-text') || '').toLowerCase();
        item.style.display = (!q || text.includes(q)) ? '' : 'none';
      });
    });
  }
});
