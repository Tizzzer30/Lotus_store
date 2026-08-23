document.addEventListener('DOMContentLoaded', function () {
  const revealItems = document.querySelectorAll('[data-reveal], .product-card-client, .new-card, .spotlight-item, .split-section, .promo-banner');

  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        revealObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.18 });

  revealItems.forEach((item) => {
    item.setAttribute('data-reveal', 'true');
    revealObserver.observe(item);
  });

  document.querySelectorAll('.product-card-client, .new-card, .spotlight-item, .product-card').forEach((card) => {
    card.addEventListener('pointermove', function (event) {
      const rect = card.getBoundingClientRect();
      const x = ((event.clientX - rect.left) / rect.width) * 2 - 1;
      const y = ((event.clientY - rect.top) / rect.height) * 2 - 1;
      const rotateY = x * 8;
      const rotateX = y * -8;
      card.style.transform = `perspective(1200px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-6px)`;
      card.style.transition = 'transform 0.12s ease, box-shadow 0.2s ease';
    });

    card.addEventListener('pointerleave', function () {
      card.style.transform = '';
      card.style.transition = 'transform 0.25s ease, box-shadow 0.25s ease';
    });
  });

  const heroAreas = document.querySelectorAll('.hero, .catalog-hero');
  heroAreas.forEach((area) => {
    area.addEventListener('pointermove', function (event) {
      const rect = area.getBoundingClientRect();
      const x = (event.clientX - rect.left) / rect.width - 0.5;
      const y = (event.clientY - rect.top) / rect.height - 0.5;
      const target = area.querySelector('.hero__content, .catalog-copy, .hero-media');
      if (!target) return;
      target.style.transform = `translate(${x * 12}px, ${y * 12}px)`;
    });

    area.addEventListener('pointerleave', function () {
      const target = area.querySelector('.hero__content, .catalog-copy, .hero-media');
      if (target) target.style.transform = 'translate(0, 0)';
    });
  });

  const navbar = document.querySelector('.navbar-lotus, .navbar');
  const setNavbarState = () => {
    if (!navbar) return;
    navbar.classList.toggle('scrolled', window.scrollY > 16);
  };
  setNavbarState();
  window.addEventListener('scroll', setNavbarState, { passive: true });
});
