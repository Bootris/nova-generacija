import './bootstrap';

// Mobile menu -----------------------------------------------------------
const menu = document.getElementById('mobile-menu');
const menuToggle = document.getElementById('menu-toggle');

const setMenu = (open) => {
    if (!menu) return;
    menu.hidden = !open;
    document.body.classList.toggle('overflow-hidden', open);
    menuToggle?.setAttribute('aria-expanded', String(open));
    if (open) {
        document.getElementById('menu-close')?.focus();
    } else {
        menuToggle?.focus();
    }
};

menuToggle?.addEventListener('click', () => setMenu(true));
document.getElementById('menu-close')?.addEventListener('click', () => setMenu(false));
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && menu && !menu.hidden) setMenu(false);
});

// Header shadow once the page scrolls -----------------------------------
const header = document.getElementById('site-header');
const onScroll = () => header?.classList.toggle('shadow-[0_8px_24px_-16px_rgb(2_47_112/0.35)]', window.scrollY > 8);
onScroll();
window.addEventListener('scroll', onScroll, { passive: true });

// Cookie notice: only necessary cookies, so it is a notice, not a consent wall.
const COOKIE_KEY = 'ng-cookie-notice';
const notice = document.getElementById('cookie-notice');

try {
    if (notice && !localStorage.getItem(COOKIE_KEY)) notice.hidden = false;
} catch {
    // Storage blocked: keep the notice hidden rather than show it on every page.
}

document.getElementById('cookie-ok')?.addEventListener('click', () => {
    try {
        localStorage.setItem(COOKIE_KEY, '1');
    } catch {
        // ignore
    }
    if (notice) notice.hidden = true;
});

// Copy link -------------------------------------------------------------
document.querySelectorAll('[data-copy]').forEach((button) => {
    button.addEventListener('click', async () => {
        const label = button.querySelector('[data-copy-label]') ?? button;
        const original = label.textContent;
        try {
            await navigator.clipboard.writeText(button.dataset.copy);
            label.textContent = button.dataset.copied ?? original;
            setTimeout(() => {
                label.textContent = original;
            }, 2000);
        } catch {
            window.prompt('', button.dataset.copy);
        }
    });
});

// Horizontal scrollers (home: media mentions) ----------------------------
document.querySelectorAll('[data-scroll]').forEach((button) => {
    button.addEventListener('click', () => {
        const track = document.getElementById(button.dataset.scroll);
        if (!track) return;
        const step = Math.max(track.clientWidth * 0.8, 280) * Number(button.dataset.dir || 1);
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        track.scrollBy({ left: step, behavior: reduce ? 'auto' : 'smooth' });
    });
});

// Join form: parental consent appears for applicants under 18 ------------
document.querySelectorAll('[data-join-form]').forEach((form) => {
    const age = form.querySelector('[data-age]');
    const minor = form.querySelector('[data-minor]');
    if (!age || !minor) return;

    const sync = () => {
        const value = Number.parseInt(age.value, 10);
        const isMinor = Number.isFinite(value) && value >= 12 && value < 18;
        minor.hidden = !isMinor;
        minor.querySelector('input[type="checkbox"]')?.toggleAttribute('required', isMinor);
    };

    age.addEventListener('input', sync);
    sync();
});

// Flash messages: bring the confirmation into view after a redirect ------
const flash = document.querySelector('[data-flash]');
if (flash && !window.location.hash) {
    flash.scrollIntoView({ block: 'center' });
}
