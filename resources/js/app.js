import './bootstrap';

import Alpine from 'alpinejs';
import AOS from 'aos';

window.Alpine = Alpine;

Alpine.start();

AOS.init({
    duration: 900,
    once: true,
    offset: 80,
    easing: 'ease-out-cubic',
});

document.addEventListener('DOMContentLoaded', function () {
    const navbar = document.getElementById('navbar');

    if (navbar) {
        const handleScroll = () => {
            if (window.scrollY > 80) {
                navbar.classList.remove('navbar-transparent');
                navbar.classList.add('navbar-solid');
            } else {
                navbar.classList.remove('navbar-solid');
                navbar.classList.add('navbar-transparent');
            }
        };

        window.addEventListener('scroll', handleScroll, { passive: true });
        handleScroll();
    }

    const counters = document.querySelectorAll('[data-counter]');

    if (counters.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    const target = parseInt(el.dataset.counter);
                    const duration = parseInt(el.dataset.duration) || 2000;
                    const startTime = performance.now();

                    function update(currentTime) {
                        const elapsed = currentTime - startTime;
                        const progress = Math.min(elapsed / duration, 1);
                        const easeOut = 1 - Math.pow(1 - progress, 3);
                        const current = Math.floor(easeOut * target);

                        el.textContent = current.toLocaleString();

                        if (progress < 1) {
                            requestAnimationFrame(update);
                        } else {
                            el.textContent = target.toLocaleString();
                        }
                    }

                    requestAnimationFrame(update);
                    observer.unobserve(el);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach((counter) => observer.observe(counter));
    }
});


document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.category-item').forEach(function (row) {
        row.addEventListener('mouseenter', function () {
            row.querySelector('.cat-name').style.color = '#c8a96e';
            row.querySelector('.cat-sub').style.opacity = '1';
            row.querySelector('.cat-sub').style.transform = 'translateX(0)';
            row.querySelector('.cat-count').style.opacity = '0';
            row.querySelector('.cat-arrow').style.opacity = '1';
            row.querySelector('.cat-arrow').style.transform = 'translateX(0)';
        });
        row.addEventListener('mouseleave', function () {
            row.querySelector('.cat-name').style.color = '#fff';
            row.querySelector('.cat-sub').style.opacity = '0';
            row.querySelector('.cat-sub').style.transform = 'translateX(-8px)';
            row.querySelector('.cat-count').style.opacity = '1';
            row.querySelector('.cat-arrow').style.opacity = '0';
            row.querySelector('.cat-arrow').style.transform = 'translateX(-6px)';
        });
    });
});
