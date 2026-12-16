document.addEventListener('DOMContentLoaded', () => {
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const loader = document.querySelector('.page-loader');
  if (loader) window.setTimeout(() => loader.classList.add('hide'), 350);
  if (window.AOS) AOS.init({duration: reducedMotion.matches ? 0 : 700, once: true, offset: 60});

  const navbar = document.getElementById('mainNavbar');
  const backToTop = document.getElementById('backToTop');
  const navPanel = document.getElementById('mainNav');
  const navToggle = navbar?.querySelector('.navbar-toggler');
  const navClose = navbar?.querySelector('.nav-close');
  const onScroll = () => {
    if (navbar) navbar.classList.toggle('scrolled', window.scrollY > 20);
    if (backToTop) backToTop.classList.toggle('show', window.scrollY > 500);
  };
  window.addEventListener('scroll', onScroll, {passive: true});
  onScroll();

  if (backToTop) backToTop.addEventListener('click', () => {
    window.scrollTo({top: 0, behavior: reducedMotion.matches ? 'auto' : 'smooth'});
  });

  document.querySelectorAll('.navbar-nav .nav-link, .navbar-nav .dropdown-item').forEach(link => {
    const url = new URL(link.href, window.location.href);
    if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash === window.location.hash) {
      link.classList.add('active');
      link.closest('.dropdown')?.querySelector('.dropdown-toggle')?.classList.add('active');
    }
  });

  const boardAccordions = Array.from(document.querySelectorAll('[data-board-accordion]'));
  if (boardAccordions.length) {
    const mobileBoard = window.matchMedia('(max-width: 767px)');
    const setBoardAccordionState = () => {
      boardAccordions.forEach(details => {
        if (mobileBoard.matches) details.removeAttribute('open');
        else details.setAttribute('open', '');
      });
    };
    setBoardAccordionState();
    mobileBoard.addEventListener('change', setBoardAccordionState);
  }

  const hideNav = (restoreFocus = false) => {
    if (!navPanel || !window.bootstrap?.Collapse) return;
    window.bootstrap.Collapse.getOrCreateInstance(navPanel).hide();
    if (restoreFocus) navToggle?.focus();
  };
  navClose?.addEventListener('click', () => hideNav(true));
  navPanel?.querySelectorAll('a:not(.dropdown-toggle)').forEach(link => {
    link.addEventListener('click', () => {
      if (window.innerWidth < 1200) hideNav();
    });
  });

  const fallbackCopy = text => {
    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.setAttribute('readonly', '');
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    try {
      textarea.select();
      textarea.setSelectionRange(0, textarea.value.length);
      return document.execCommand('copy');
    } finally {
      textarea.remove();
    }
  };
  const copyText = async text => {
    if (navigator.clipboard?.writeText) {
      try {
        await navigator.clipboard.writeText(text);
        return true;
      } catch {
        // Use the legacy copy method if clipboard access is unavailable.
      }
    }
    try {
      return fallbackCopy(text);
    } catch {
      return false;
    }
  };
  document.querySelectorAll('[data-copy-account]').forEach(button => {
    const label = button.querySelector('[data-copy-label]');
    const feedback = button.parentElement.querySelector('[data-copy-feedback]');
    const defaultLabel = label?.textContent ?? 'Salin Nomor Rekening';
    let resetTimer = 0;
    button.addEventListener('click', async () => {
      const accountNumber = (button.dataset.copyAccount ?? '').replace(/\s+/g, '');
      if (!/^\d+$/.test(accountNumber)) {
        if (feedback) feedback.textContent = 'Nomor rekening tidak valid.';
        return;
      }
      button.disabled = true;
      const copied = await copyText(accountNumber);
      button.disabled = false;
      window.clearTimeout(resetTimer);
      if (copied) {
        if (label) label.textContent = 'Tersalin ✓';
        if (feedback) feedback.textContent = 'Nomor rekening berhasil disalin.';
      } else {
        if (label) label.textContent = defaultLabel;
        if (feedback) feedback.textContent = 'Tidak dapat menyalin otomatis. Silakan salin nomor rekening secara manual.';
      }
      resetTimer = window.setTimeout(() => {
        if (label) label.textContent = defaultLabel;
        if (feedback) feedback.textContent = '';
      }, 2000);
    });
  });

  document.addEventListener('click', event => {
    if (window.innerWidth < 1200 && navPanel?.classList.contains('show') && navbar && !navbar.contains(event.target)) hideNav();
  });
  document.addEventListener('keydown', event => {
    if (!navPanel?.classList.contains('show')) return;
    if (event.key === 'Escape') {
      hideNav(true);
      return;
    }
    if (event.key !== 'Tab') return;
    const focusable = Array.from(navPanel.querySelectorAll('a[href],button:not(:disabled),[tabindex]:not([tabindex="-1"])'))
      .filter(element => element.getClientRects().length > 0);
    if (!focusable.length) return;
    const first = focusable[0];
    const last = focusable[focusable.length - 1];
    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  });

  document.querySelectorAll('[data-lightbox]').forEach(item => item.addEventListener('click', () => {
    const modal = document.getElementById('galleryModal');
    if (!modal) return;
    const image = modal.querySelector('img');
    image.src = item.dataset.lightbox;
    image.alt = item.dataset.title || '';
    modal.querySelector('.modal-title').textContent = item.dataset.title || '';
  }));

  document.querySelectorAll('[data-hero-slider]').forEach(slider => {
    const slides = Array.from(slider.querySelectorAll('[data-hero-slide]'));
    const dots = Array.from(slider.querySelectorAll('[data-slide-to]'));
    const previous = slider.querySelector('[data-slide-prev]');
    const next = slider.querySelector('[data-slide-next]');
    const toggle = slider.querySelector('[data-slide-toggle]');
    if (slides.length < 2) return;

    let activeIndex = 0;
    let timer = 0;
    let pointerStartX = 0;
    let pointerStartY = 0;
    let userPaused = false;
    let pointerPaused = false;
    let focusPaused = false;
    const showSlide = index => {
      activeIndex = (index + slides.length) % slides.length;
      slides.forEach((slide, slideIndex) => {
        const active = slideIndex === activeIndex;
        slide.hidden = !active;
        slide.classList.toggle('is-active', active);
        slide.setAttribute('aria-hidden', String(!active));
      });
      dots.forEach((dot, dotIndex) => {
        if (dotIndex === activeIndex) dot.setAttribute('aria-current', 'true');
        else dot.removeAttribute('aria-current');
      });
    };
    const stopTimer = () => {
      window.clearInterval(timer);
      timer = 0;
    };
    const startTimer = (force = false) => {
      stopTimer();
      if (!userPaused && !reducedMotion.matches && !document.hidden && (force || (!pointerPaused && !focusPaused))) {
        timer = window.setInterval(() => showSlide(activeIndex + 1), 5500);
      }
    };
    previous?.addEventListener('click', () => { showSlide(activeIndex - 1); startTimer(); });
    next?.addEventListener('click', () => { showSlide(activeIndex + 1); startTimer(); });
    dots.forEach(dot => dot.addEventListener('click', () => {
      showSlide(Number(dot.dataset.slideTo));
      startTimer();
    }));
    toggle?.addEventListener('click', () => {
      userPaused = !userPaused;
      toggle.setAttribute('aria-pressed', String(userPaused));
      toggle.setAttribute('aria-label', userPaused ? 'Lanjutkan perpindahan slide' : 'Jeda perpindahan slide');
      const icon = toggle.querySelector('i');
      if (icon) icon.className = userPaused ? 'bi bi-play-fill' : 'bi bi-pause-fill';
      if (userPaused) stopTimer();
      else {
        pointerPaused = false;
        focusPaused = false;
        startTimer(true);
      }
    });
    slider.addEventListener('mouseenter', () => { pointerPaused = true; stopTimer(); });
    slider.addEventListener('mouseleave', () => { pointerPaused = false; startTimer(); });
    slider.addEventListener('focusin', () => { focusPaused = true; stopTimer(); });
    slider.addEventListener('focusout', event => {
      if (!slider.contains(event.relatedTarget)) {
        focusPaused = false;
        startTimer();
      }
    });
    slider.addEventListener('touchstart', event => {
      const touch = event.changedTouches[0];
      pointerStartX = touch.clientX;
      pointerStartY = touch.clientY;
    }, {passive: true});
    slider.addEventListener('touchend', event => {
      const touch = event.changedTouches[0];
      const deltaX = touch.clientX - pointerStartX;
      const deltaY = touch.clientY - pointerStartY;
      if (Math.abs(deltaX) > 48 && Math.abs(deltaX) > Math.abs(deltaY)) {
        showSlide(activeIndex + (deltaX < 0 ? 1 : -1));
        startTimer();
      }
    }, {passive: true});
    document.addEventListener('visibilitychange', () => document.hidden ? stopTimer() : startTimer());
    reducedMotion.addEventListener?.('change', startTimer);
    showSlide(0);
    startTimer();
  });

  const counters = Array.from(document.querySelectorAll('[data-count]'));
  if (counters.length) {
    const animateCounter = element => {
      const target = Number(element.dataset.count);
      if (!Number.isFinite(target)) return;
      if (reducedMotion.matches) {
        element.textContent = new Intl.NumberFormat('id-ID').format(target);
        return;
      }
      const startedAt = performance.now();
      const duration = 1400;
      const tick = now => {
        const progress = Math.min((now - startedAt) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        element.textContent = new Intl.NumberFormat('id-ID').format(Math.round(target * eased));
        if (progress < 1) window.requestAnimationFrame(tick);
      };
      window.requestAnimationFrame(tick);
    };
    if ('IntersectionObserver' in window) {
      const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (!entry.isIntersecting) return;
          observer.unobserve(entry.target);
          animateCounter(entry.target);
        });
      }, {threshold: 0.35});
      counters.forEach(counter => observer.observe(counter));
    } else {
      counters.forEach(animateCounter);
    }
  }
});
