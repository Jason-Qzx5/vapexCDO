import './bootstrap';

const header = document.querySelector('[data-header]');
const menuToggle = document.querySelector('[data-menu-toggle]');
const mobileNav = document.querySelector('[data-mobile-nav]');

const updateHeader = () => header?.classList.toggle('is-scrolled', window.scrollY > 24);
updateHeader();
window.addEventListener('scroll', updateHeader, { passive: true });

menuToggle?.addEventListener('click', () => {
    const open = menuToggle.getAttribute('aria-expanded') !== 'true';
    menuToggle.setAttribute('aria-expanded', String(open));
    menuToggle.classList.toggle('is-open', open);
    mobileNav?.classList.toggle('is-open', open);
    document.body.style.overflow = open ? 'hidden' : '';
});

mobileNav?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
        menuToggle?.setAttribute('aria-expanded', 'false');
        menuToggle?.classList.remove('is-open');
        mobileNav.classList.remove('is-open');
        document.body.style.overflow = '';
    });
});

const reveals = document.querySelectorAll('[data-reveal]');
if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });
    reveals.forEach((item) => observer.observe(item));
} else {
    reveals.forEach((item) => item.classList.add('is-visible'));
}

    document.querySelectorAll('.stock-set-form input[type="number"]').forEach((input) => {
        input.addEventListener('change', () => input.closest('form').submit());
    });

    document.querySelectorAll('[data-product-name]').forEach((button) => {
        button.addEventListener('click', () => {
            const productName = button.dataset.productName;
            const text = `Hello VapeX, I would like to inquire about this product: ${productName}`;
            const url = new URL(button.href);
            url.searchParams.set('text', text);
            button.href = url.toString();
        });
    });
