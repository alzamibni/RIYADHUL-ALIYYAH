import './bootstrap';

const phoneInput = document.querySelector('input[name="guardian_phone"]');
phoneInput?.addEventListener('input', () => {
    phoneInput.value = phoneInput.value.replace(/\D/g, '').slice(0, 15);
});

const header = document.querySelector('.site-header');
window.addEventListener('scroll', () => {
    header?.classList.toggle('scrolled', window.scrollY > 50);
}, { passive: true });

const menuButton = document.querySelector('#menuButton');
const mobileNav = document.querySelector('#mobileNav');

menuButton?.addEventListener('click', () => {
    const isOpen = menuButton.classList.toggle('open');
    mobileNav?.classList.toggle('open', isOpen);
    menuButton.setAttribute('aria-expanded', String(isOpen));
});

mobileNav?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
        menuButton?.classList.remove('open');
        mobileNav.classList.remove('open');
        menuButton?.setAttribute('aria-expanded', 'false');
    });
});

const searchOverlay = document.querySelector('#searchOverlay');
document.querySelector('#searchButton')?.addEventListener('click', () => {
    searchOverlay?.classList.add('open');
    searchOverlay?.setAttribute('aria-hidden', 'false');
    searchOverlay?.querySelector('input')?.focus();
});
document.querySelector('#searchClose')?.addEventListener('click', () => {
    searchOverlay?.classList.remove('open');
    searchOverlay?.setAttribute('aria-hidden', 'true');
});
searchOverlay?.querySelector('form')?.addEventListener('submit', (event) => {
    event.preventDefault();
    const input = searchOverlay.querySelector('input');
    const query = input?.value.trim().toLowerCase();
    if (!query) return;

    const cards = [...document.querySelectorAll('.news-card')];
    const match = cards.find((card) => card.dataset.search?.includes(query));
    if (match) {
        cards.forEach((card) => card.style.opacity = card === match ? '1' : '.35');
        match.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    searchOverlay.classList.remove('open');
    searchOverlay.setAttribute('aria-hidden', 'true');
});

const videoModal = document.querySelector('#videoModal');
const profileVideo = document.querySelector('#profileVideo');
document.querySelector('#videoButton')?.addEventListener('click', () => {
    videoModal?.classList.add('open');
    videoModal?.setAttribute('aria-hidden', 'false');
    profileVideo?.play().catch(() => {
        profileVideo?.focus();
    });
});
const closeVideo = () => {
    videoModal?.classList.remove('open');
    videoModal?.setAttribute('aria-hidden', 'true');
    profileVideo?.pause();
    if (profileVideo) profileVideo.currentTime = 0;
};
document.querySelector('#videoClose')?.addEventListener('click', closeVideo);
videoModal?.addEventListener('click', (event) => {
    if (event.target === videoModal) {
        closeVideo();
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    searchOverlay?.classList.remove('open');
    closeVideo();
});

const counters = document.querySelectorAll('[data-count]');
const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const element = entry.target;
        const target = Number(element.dataset.count);
        let current = 0;
        const increment = Math.max(1, Math.ceil(target / 45));
        const timer = window.setInterval(() => {
            current = Math.min(target, current + increment);
            element.textContent = String(current);
            if (current === target) window.clearInterval(timer);
        }, 25);
        observer.unobserve(element);
    });
}, { threshold: 0.5 });
counters.forEach((counter) => observer.observe(counter));

const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            revealObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.12 });

document.querySelectorAll('.about-section, .partners, .news-section, .quick-card, .stat').forEach((element) => {
    element.classList.add('reveal');
    revealObserver.observe(element);
});
