/**
 * Main JavaScript File
 */

(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        initializeMenu();
        initializeTestimonials();
        initializeNewsletter();
        initializeContactForm();
    });

    /**
     * Mobile Menu Toggle
     */
    function initializeMenu() {
        const header = document.querySelector('.site-header');
        const nav = document.querySelector('.main-navigation');

        if (!header || !nav) return;

        // Add hamburger menu for mobile
        const isMobile = window.innerWidth <= 768;
        if (isMobile) {
            const hamburger = document.createElement('button');
            hamburger.className = 'hamburger-menu';
            hamburger.innerHTML = '<i class="fas fa-bars"></i>';
            header.querySelector('.container').appendChild(hamburger);

            hamburger.addEventListener('click', function() {
                nav.classList.toggle('active');
            });

            // Close menu when link is clicked
            nav.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', function() {
                    nav.classList.remove('active');
                });
            });
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.site-header')) {
                nav.classList.remove('active');
            }
        });
    }

    /**
     * Testimonials Carousel
     */
    function initializeTestimonials() {
        const carousel = document.querySelector('.testimonials-carousel');
        if (!carousel) return;

        const cards = carousel.querySelectorAll('.testimonial-card');
        let currentIndex = 0;

        // Auto-scroll testimonials
        setInterval(function() {
            currentIndex = (currentIndex + 1) % cards.length;
            const scrollAmount = currentIndex * (cards[0].offsetWidth + 30);
            carousel.scrollTo({
                left: scrollAmount,
                behavior: 'smooth'
            });
        }, 5000);
    }

    /**
     * Newsletter Form
     */
    function initializeNewsletter() {
        const form = document.querySelector('.newsletter-form');
        if (!form) return;

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = form.querySelector('input[type="email"]').value;

            if (email) {
                // You can send this to a server or integrate with a service
                console.log('Newsletter signup:', email);
                alert('Thank you for subscribing!');
                form.reset();
            }
        });
    }

    /**
     * Contact Form
     */
    function initializeContactForm() {
        const form = document.querySelector('.contact-form form');
        if (!form) return;

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(form);
            const name = formData.get('contact_name');
            const email = formData.get('contact_email');
            const message = formData.get('contact_message');

            if (name && email && message) {
                console.log('Contact form submitted:', { name, email, message });
                alert('Thank you for your message! We\'ll get back to you soon.');
                form.reset();
            }
        });
    }

    /**
     * Smooth Scroll for anchor links
     */
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && document.querySelector(href)) {
                e.preventDefault();
                document.querySelector(href).scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });

    /**
     * Image lazy loading
     */
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.removeAttribute('data-src');
                    }
                    observer.unobserve(img);
                }
            });
        });

        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }

})();

/* Responsive Menu CSS for mobile */
@media (max-width: 768px) {
    .hamburger-menu {
        display: block;
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: var(--primary-maroon);
    }

    .main-navigation {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        flex-direction: column;
        width: 100%;
    }

    .main-navigation.active {
        display: flex;
    }

    .main-navigation ul {
        flex-direction: column;
        gap: 0.5rem;
        width: 100%;
    }

    .main-navigation ul li {
        width: 100%;
        padding: 1rem;
        border-bottom: 1px solid var(--border-color);
    }
}
