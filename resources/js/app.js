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

// Muted looping videos (x-media autoplay): play only while on screen and
// never for visitors who asked for reduced motion -------------------------
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const playQuietly = (video) => {
    // Browsers may refuse autoplay (data saver, low power); the poster stays, which is fine.
    video.play().catch(() => {});
};

const autoVideos = document.querySelectorAll('video[data-autoplay]');
if (autoVideos.length && !reduceMotion && 'IntersectionObserver' in window) {
    const watcher = new IntersectionObserver((entries) => {
        entries.forEach(({ target: video, isIntersecting }) => {
            if (video.dataset.userPaused) return;
            if (isIntersecting) {
                playQuietly(video);
            } else if (!video.paused) {
                video.dataset.autoPausing = '1';
                video.pause();
            }
        });
    }, { threshold: 0.2 });

    autoVideos.forEach((video) => {
        // A pause from the visitor (native controls) sticks until they press play.
        video.addEventListener('pause', () => {
            if (video.dataset.autoPausing) delete video.dataset.autoPausing;
            else if (video.controls) video.dataset.userPaused = '1';
        });
        video.addEventListener('play', () => {
            if (video.controls) delete video.dataset.userPaused;
        });
        watcher.observe(video);
    });
}

// Home hero: rotating messages + one button that stops all motion --------
const hero = document.querySelector('[data-hero]');
if (hero) {
    const messages = [...(hero.querySelector('[data-rotator]')?.children ?? [])];
    const videos = hero.querySelectorAll('video');
    const toggle = hero.querySelector('[data-hero-pause]');
    let current = 0;
    let timer = null;

    const next = () => {
        messages[current].removeAttribute('data-active');
        current = (current + 1) % messages.length;
        messages[current].setAttribute('data-active', '');
    };

    const setPaused = (paused) => {
        hero.classList.toggle('is-paused', paused);
        clearInterval(timer);
        timer = !paused && messages.length > 1 ? setInterval(next, 5000) : null;
        videos.forEach((video) => {
            video.dataset.userPaused = paused ? '1' : '';
            if (paused) video.pause();
            else playQuietly(video);
        });
        if (toggle) {
            toggle.setAttribute('aria-pressed', String(paused));
            toggle.setAttribute('aria-label', paused ? toggle.dataset.labelPlay : toggle.dataset.labelPause);
        }
    };

    toggle?.addEventListener('click', () => setPaused(!hero.classList.contains('is-paused')));
    if (reduceMotion) setPaused(true);
    else if (messages.length > 1) timer = setInterval(next, 5000);
}
