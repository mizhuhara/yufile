import './bootstrap';

import Alpine from 'alpinejs';
import intersect from '@alpinejs/intersect';

Alpine.plugin(intersect);
window.Alpine = Alpine;
Alpine.start();

// Typing effect for hero section
document.addEventListener('DOMContentLoaded', function() {
    const typingElements = document.querySelectorAll('[data-typing-text]');
    typingElements.forEach(el => {
        const text = el.getAttribute('data-typing-text');
        const speed = parseInt(el.getAttribute('data-typing-speed') || '50');
        let index = 0;
        
        function type() {
            if (index < text.length) {
                el.textContent += text.charAt(index);
                index++;
                setTimeout(type, speed);
            }
        }
        type();
    });

    // Counter animation
    const counterElements = document.querySelectorAll('[data-counter]');
    const observerOptions = { threshold: 0.5 };
    
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                const target = parseInt(el.getAttribute('data-counter'));
                const duration = parseInt(el.getAttribute('data-duration') || '2000');
                const step = Math.max(1, Math.floor(target / (duration / 16)));
                let current = 0;
                
                const updateCounter = () => {
                    current += step;
                    if (current < target) {
                        el.textContent = current.toLocaleString();
                        requestAnimationFrame(updateCounter);
                    } else {
                        el.textContent = target.toLocaleString();
                    }
                };
                updateCounter();
                counterObserver.unobserve(el);
            }
        });
    }, observerOptions);
    
    counterElements.forEach(el => counterObserver.observe(el));

    // Ripple effect on buttons
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('[data-ripple]');
        if (!btn) return;
        
        const ripple = document.createElement('span');
        const rect = btn.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        
        ripple.style.cssText = `
            position: absolute;
            top: ${e.clientY - rect.top - size/2}px;
            left: ${e.clientX - rect.left - size/2}px;
            width: ${size}px;
            height: ${size}px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            pointer-events: none;
            animation: ripple 0.6s linear;
        `;
        
        btn.style.position = 'relative';
        btn.style.overflow = 'hidden';
        btn.appendChild(ripple);
        
        setTimeout(() => ripple.remove(), 600);
    });

    // Navbar scroll effect
    const navbar = document.querySelector('[data-navbar]');
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 20) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }
});

// Dark mode toggle
document.addEventListener('alpine:init', () => {
    Alpine.store('theme', {
        init() {
            const saved = localStorage.getItem('theme');
            if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
                this.isDark = true;
            }
        },
        isDark: false,
        toggle() {
            this.isDark = !this.isDark;
            document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
        }
    });
});
