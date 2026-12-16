(() => {
  'use strict';

  // Responsive navigation for small screens.
  const menuButton = document.querySelector('[data-menu-toggle]');
  const menu = document.querySelector('[data-menu]');
  if (menuButton && menu) {
    menuButton.addEventListener('click', () => {
      const isOpen = menu.classList.toggle('is-open');
      menuButton.setAttribute('aria-expanded', String(isOpen));
    });
  }

  // Reveal interface sections gently as they enter the viewport.
  const revealTargets = document.querySelectorAll(
    '.dashboard-hero, .page-banner, .stat-card, .module-card, .panel, .report-panel, .page-heading'
  );
  revealTargets.forEach((element, index) => {
    element.setAttribute('data-reveal', '');
    element.style.transitionDelay = `${Math.min(index % 6, 5) * 45}ms`;
  });

  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries, currentObserver) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          currentObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.06 });
    revealTargets.forEach(element => observer.observe(element));
  } else {
    revealTargets.forEach(element => element.classList.add('is-visible'));
  }

  // Count-up animation for dashboard & report totals.
  const counters = document.querySelectorAll('[data-count]');
  const animateCounter = element => {
    const target = Number.parseInt(element.dataset.count || '0', 10);
    if (!Number.isFinite(target) || target <= 0) return;
    const duration = 650;
    const start = performance.now();
    const tick = now => {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      element.textContent = Math.round(target * eased).toLocaleString();
      if (progress < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  };
  if ('IntersectionObserver' in window && counters.length) {
    const counterObserver = new IntersectionObserver((entries, currentObserver) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          currentObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.4 });
    counters.forEach(counter => counterObserver.observe(counter));
  } else {
    counters.forEach(animateCounter);
  }

  // Animate report progress bars smoothly when visible.
  const bars = document.querySelectorAll('.report-bar-fill[data-bar-width]');
  if (bars.length) {
    const animateBar = bar => {
      const targetWidth = bar.dataset.barWidth || '0%';
      requestAnimationFrame(() => {
        bar.style.width = targetWidth;
      });
    };
    if ('IntersectionObserver' in window) {
      const barObserver = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            animateBar(entry.target);
            currentObserver.unobserve(entry.target);
          }
        });
      }, { threshold: 0.2 });
      bars.forEach(bar => barObserver.observe(bar));
    } else {
      bars.forEach(animateBar);
    }
  }

  // Subtle live character counter for textareas with maxlength.
  document.querySelectorAll('textarea[maxlength]').forEach(textarea => {
    const max = Number.parseInt(textarea.getAttribute('maxlength') || '0', 10);
    if (!max) return;
    const hint = document.createElement('div');
    hint.className = 'field-hint';
    const counter = document.createElement('span');
    counter.className = 'char-counter';
    const updateCounter = () => {
      const len = textarea.value.length;
      counter.textContent = `${len} / ${max} characters`;
      counter.classList.toggle('is-near-limit', len >= Math.floor(max * 0.85));
    };
    updateCounter();
    hint.appendChild(document.createElement('span'));
    hint.appendChild(counter);
    textarea.insertAdjacentElement('afterend', hint);
    textarea.addEventListener('input', updateCounter);
  });

  // Prevent accidental double submission while a form is being processed.
  document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', () => {
      const submit = form.querySelector('button[type="submit"], input[type="submit"]');
      if (!submit || submit.dataset.noLoading === 'true') return;
      submit.dataset.originalText = submit.textContent;
      submit.classList.add('is-submitting');
      submit.setAttribute('aria-disabled', 'true');
    });
  });
})();
