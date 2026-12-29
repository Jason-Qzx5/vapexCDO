// VapeX JavaScript

// Navigation scroll behavior
const navbar = document.querySelector('.navbar');

window.addEventListener('scroll', () => {
    if (window.scrollY > 100) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// Mobile menu toggle
const navLinks = document.querySelector('.nav-links');
const hamburger = document.querySelector('.hamburger');

if (hamburger) {
    hamburger.addEventListener('click', () => {
        navLinks.classList.toggle('active');
        if (navLinks.classList.contains('active')) {
            document.body.style.overflow = 'hidden';
            // Prevent background scrolling while menu is open
            document.body.style.position = 'fixed';
            document.body.style.top = `-${window.pageYOffset}px`;
        } else {
            document.body.style.overflow = '';
            document.body.style.position = '';
            document.body.style.top = '';
        }
    });

    // Close menu with Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && navLinks.classList.contains('active')) {
            navLinks.classList.remove('active');
            document.body.style.overflow = '';
            document.body.style.position = '';
            document.body.style.top = '';
        }
    });

    // Close menu when a link is clicked
    document.querySelectorAll('.nav-links a').forEach(link => {
        link.addEventListener('click', () => {
            navLinks.classList.remove('active');
            document.body.style.overflow = '';
            document.body.style.position = '';
            document.body.style.top = '';
        });
    });

    // Prevent background scrolling while menu is open
    document.addEventListener('scroll', () => {
        if (navLinks.classList.contains('active')) {
            navLinks.classList.remove('active');
            document.body.style.overflow = '';
            document.body.style.position = '';
            document.body.style.top = '';
        }
    }, { passive: true });
}

// FAQ Accordion
document.querySelectorAll('.accordion-header').forEach(header => {
    header.addEventListener('click', () => {
        const content = header.nextElementSibling;
        const item = header.parentElement;
        
        // Close other items
        document.querySelectorAll('.accordion-item').forEach(item => {
            if (item !== item.parentElement) {
                item.querySelector('.accordion-content').classList.remove('open');
            }
        });
        
        content.classList.toggle('open');
    });
});

// Messenger button handling
const messengerBtn = document.getElementById('messenger-btn');

// Check if messenger URL is configured
const MESSENGER_URL = null; // This would be configured dynamically

if (MESSENGER_URL) {
    messengerBtn.addEventListener('click', (e) => {
        e.preventDefault();
        window.open(MESSENGER_URL, '_blank', { 
            ariaLabel: 'Contact VapeX on Facebook Messenger',
            focus: 'yes'
        });
    });
} else {
    messengerBtn.disabled = true;
    messengerBtn.style.opacity = '0.5';
    messengerBtn.style.pointerEvents = 'none';
}

// Focus indicators for accessibility
document.addEventListener('keydown', (e) => {
    if (e.key === 'Tab') {
        document.body.classList.add('keyboard-nav');
    }
});

// Remove keyboard nav class on mouse use
document.addEventListener('mousedown', () => {
    document.body.classList.remove('keyboard-nav');
});

// Get current year for footer
const yearElement = document.getElementById('year');
if (yearElement) {
    yearElement.textContent = new Date().getFullYear();
}

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});