
(() => {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (reducedMotion || !('IntersectionObserver' in window)) {
        return;
    }

    const targets = document.querySelectorAll([
        '.catalog-section h2',
        '.training-card',
        '.training-detail__sections > section',
        '.training-detail__registration',
        '.training-recommendations h2',
        '.site-footer__inner > *',
    ].join(','));

    if (!targets.length) {
        return;
    }

    document.documentElement.classList.add('js-reveal');

    // Kartu dalam satu grid muncul bergantian (stagger) agar terasa lebih hidup.
    document.querySelectorAll('.training-grid').forEach((grid) => {
        grid.querySelectorAll('.training-card').forEach((card, index) => {
            card.style.setProperty('--reveal-delay', `${(index % 3) * 90}ms`);
        });
    });

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                const target = entry.target;
                target.classList.add('is-visible');
                observer.unobserve(target);
                // Hapus jeda stagger setelah muncul agar efek hover terasa langsung.
                target.addEventListener('transitionend', () => target.style.removeProperty('--reveal-delay'), { once: true });
            }
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.1 });

    targets.forEach((target) => {
        target.classList.add('reveal');
        observer.observe(target);
    });
})();