(() => {
    // Only enable the custom cursor on devices with a fine pointer (mouse/trackpad)
    if (!window.matchMedia('(pointer: fine)').matches) return;

    const dot = document.querySelector('.cursor-dot');
    const ring = document.querySelector('.cursor-ring');
    if (!dot || !ring) return;

    document.documentElement.classList.add('has-custom-cursor');

    let mouseX = 0, mouseY = 0;
    let ringX = 0, ringY = 0;

    document.addEventListener('mousemove', (e) => {
        mouseX = e.clientX;
        mouseY = e.clientY;
        dot.style.transform = `translate(${mouseX}px, ${mouseY}px)`;
    });

    // Ring follows with slight easing for a smooth, deliberate feel
    const animate = () => {
        ringX += (mouseX - ringX) * 0.18;
        ringY += (mouseY - ringY) * 0.18;
        ring.style.transform = `translate(${ringX}px, ${ringY}px)`;
        requestAnimationFrame(animate);
    };
    animate();

    // Expand ring over interactive elements
    const interactive = 'a, button, input, textarea, select, label, .card';

    document.addEventListener('mouseover', (e) => {
        if (e.target.closest(interactive)) ring.classList.add('hover');
    });

    document.addEventListener('mouseout', (e) => {
        if (e.target.closest(interactive)) ring.classList.remove('hover');
    });

    // Hide cursor when leaving the window
    document.addEventListener('mouseleave', () => {
        dot.style.opacity = '0';
        ring.style.opacity = '0';
    });
    document.addEventListener('mouseenter', () => {
        dot.style.opacity = '';
        ring.style.opacity = '';
    });
})();