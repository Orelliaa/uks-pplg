gsap.registerPlugin(ScrollTrigger);

const lenis = new Lenis({ duration: 1.1, smoothWheel: true });
lenis.on('scroll', ScrollTrigger.update);
gsap.ticker.add((time) => lenis.raf(time * 1000));
gsap.ticker.lagSmoothing(0);

document.querySelectorAll('.reveal-title').forEach((el) => {
    const words = el.textContent.trim().split(/\s+/);
    el.innerHTML = words.map((word) => `<span class="word">${word}</span>`).join(' ');

    gsap.from(el.querySelectorAll('.word'), {
        opacity: 0,
        y: 20,
        stagger: 0.06,
        duration: 0.6,
        ease: 'power2.out',
        scrollTrigger: { trigger: el, start: 'top 85%' },
    });
});

document.querySelectorAll('.count').forEach((el) => {
    const target = parseInt(el.textContent, 10) || 0;
    const counter = { value: 0 };

    gsap.to(counter, {
        value: target,
        duration: 1.2,
        ease: 'power1.out',
        scrollTrigger: { trigger: el, start: 'top 90%' },
        onUpdate: () => {
            el.textContent = Math.round(counter.value);
        },
    });
});

import('https://cdn.jsdelivr.net/npm/motion@11/+esm')
    .then(({ animate, stagger }) => {
        animate(
            '.card, .stat',
            { opacity: [0, 1], transform: ['translateY(20px)', 'translateY(0px)'] },
            { duration: 0.5, delay: stagger(0.08) }
        );

        document.querySelectorAll('.card').forEach((card) => {
            card.addEventListener('mouseenter', () => animate(card, { transform: 'translateY(-4px)' }, { duration: 0.2 }));
            card.addEventListener('mouseleave', () => animate(card, { transform: 'translateY(0px)' }, { duration: 0.2 }));
        });
    })
    .catch(() => {});