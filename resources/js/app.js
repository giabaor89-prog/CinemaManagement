import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Lycoria — Navbar scroll effect
document.addEventListener('DOMContentLoaded', () => {
    const nav = document.getElementById('mainNav');
    if (nav) {
        window.addEventListener('scroll', () => {
            nav.style.background = window.scrollY > 40
                ? 'rgba(8,8,16,0.97)'
                : 'rgba(8,8,16,0.85)';
        }, { passive: true });
    }
});
