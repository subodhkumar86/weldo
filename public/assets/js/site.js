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
});
