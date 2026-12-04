(() => {
    'use strict';
    const dot = document.querySelector('.cursor-dot');
    const ring = document.querySelector('.cursor-ring');
    if (!dot || !ring) return;

    let mouseX = 0, mouseY = 0;
    let ringX = 0, ringY = 0;

    document.addEventListener('mousemove', (e) => {
        mouseX = e.clientX;
        mouseY = e.clientY;
        dot.style.transform = `translate(${mouseX}px, ${mouseY}px)`;
    });

    const animate = () => {
        ringX += (mouseX - ringX) * 0.18;
        ringY += (mouseY - ringY) * 0.18;
        ring.style.transform = `translate(${ringX}px, ${ringY}px)`;
        requestAnimationFrame(animate);
    };
    animate();

    const interactive = 'a, button, input, textarea, select, label, .card';
    document.addEventListener('mouseover', (e) => {
        if (e.target.closest(interactive)) ring.classList.add('hover');
    });
    document.addEventListener('mouseout', (e) => {
        if (e.target.closest(interactive)) ring.classList.remove('hover');
    });
})();