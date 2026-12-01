(() => {
    'use strict';

    const intro = document.getElementById('page-intro');
    if (!intro) return;

    const HOLD_MS = 500;
    const FADE_MS = 600;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    document.body.classList.add('intro-active');

    const finish = () => {
        intro.remove();
        document.body.classList.remove('intro-active');
    };

    const leave = () => {
        intro.classList.add('is-leaving');
        window.setTimeout(finish, reducedMotion ? 0 : FADE_MS);
    };

    const start = () => {
        window.setTimeout(leave, reducedMotion ? 0 : HOLD_MS);
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start, { once: true });
    } else {
        start();
    }
})();
