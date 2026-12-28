const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ---------- Hero portrait reveal ---------- */
const portraitReveal = document.querySelector('[data-portrait-reveal]');
if (portraitReveal) {
    if (reduceMotion) {
        portraitReveal.classList.remove('is-revealing');
    } else {
        requestAnimationFrame(() => {
            setTimeout(() => portraitReveal.classList.remove('is-revealing'), 280);
        });
    }
}

/* ---------- Footer year ---------- */
document.querySelectorAll('[data-year]').forEach((el) => {
    el.textContent = new Date().getFullYear();
});

/* ---------- Mobile navigation ---------- */
const navToggle = document.querySelector('[data-nav-toggle]');
const mobileNav = document.querySelector('[data-mobile-nav]');

if (navToggle && mobileNav) {
    navToggle.addEventListener('click', () => {
        const isOpen = mobileNav.classList.toggle('flex');
        mobileNav.classList.toggle('hidden', !isOpen);
        navToggle.setAttribute('aria-expanded', String(isOpen));
        navToggle.classList.toggle('is-open', isOpen);
    });

    mobileNav.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            mobileNav.classList.add('hidden');
            mobileNav.classList.remove('flex');
            navToggle.setAttribute('aria-expanded', 'false');
            navToggle.classList.remove('is-open');
        });
    });
}

/* ---------- Scrolled header state + scroll-spy ---------- */
const header = document.querySelector('[data-site-header]');
const navLinks = Array.from(document.querySelectorAll('[data-nav-link]'));
const sections = navLinks
    .map((link) => document.querySelector(link.getAttribute('href')))
    .filter(Boolean);

const onScroll = () => {
    if (header) {
        header.classList.toggle('is-scrolled', window.scrollY > 12);
    }
};
onScroll();
window.addEventListener('scroll', onScroll, { passive: true });

if (sections.length) {
    const spy = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const id = `#${entry.target.id}`;
                navLinks.forEach((link) => {
                    link.classList.toggle('is-active', link.getAttribute('href') === id);
                });
            });
        },
        { rootMargin: '-45% 0px -50% 0px', threshold: 0 },
    );
    sections.forEach((section) => spy.observe(section));
}

/* ---------- Scroll reveal ---------- */
if (!reduceMotion) {
    const revealTargets = document.querySelectorAll('.reveal, .reveal-stagger');
    const revealObserver = new IntersectionObserver(
        (entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in-view');
                    obs.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.15, rootMargin: '0px 0px -8% 0px' },
    );
    revealTargets.forEach((el) => revealObserver.observe(el));
} else {
    document.querySelectorAll('.reveal, .reveal-stagger').forEach((el) => el.classList.add('in-view'));
}

/* ---------- Hero terminal typing effect ---------- */
const typeTarget = document.querySelector('[data-typewriter]');
if (typeTarget) {
    const lines = JSON.parse(typeTarget.getAttribute('data-typewriter'));
    const outputEl = typeTarget.querySelector('[data-typewriter-output]');

    if (reduceMotion) {
        outputEl.textContent = lines[lines.length - 1];
    } else {
        let lineIndex = 0;
        let charIndex = 0;

        const typeNext = () => {
            if (lineIndex >= lines.length) return;
            const current = lines[lineIndex];

            if (charIndex <= current.length) {
                outputEl.textContent = current.slice(0, charIndex);
                charIndex += 1;
                setTimeout(typeNext, 22 + Math.random() * 28);
            } else {
                lineIndex += 1;
                charIndex = 0;
                if (lineIndex < lines.length) {
                    setTimeout(typeNext, 450);
                }
            }
        };

        setTimeout(typeNext, 500);
    }
}

/* ---------- Lightbox gallery ---------- */
const lightbox = document.querySelector('[data-lightbox]');

if (lightbox) {
    const imageEl = lightbox.querySelector('[data-lightbox-image]');
    const captionEl = lightbox.querySelector('[data-lightbox-caption]');
    const counterEl = lightbox.querySelector('[data-lightbox-counter]');
    const prevBtn = lightbox.querySelector('[data-lightbox-prev]');
    const nextBtn = lightbox.querySelector('[data-lightbox-next]');
    const closeBtn = lightbox.querySelector('[data-lightbox-close]');

    let activeGroup = [];
    let activeIndex = 0;
    let lastFocused = null;

    const renderSlide = () => {
        const item = activeGroup[activeIndex];
        if (!item) return;
        imageEl.src = item.src;
        imageEl.alt = item.caption || '';
        captionEl.textContent = item.caption || '';
        counterEl.textContent =
            activeGroup.length > 1 ? `${activeIndex + 1} / ${activeGroup.length}` : '';
        prevBtn.classList.toggle('hidden', activeGroup.length < 2);
        nextBtn.classList.toggle('hidden', activeGroup.length < 2);
    };

    const openLightbox = (group, index) => {
        activeGroup = group;
        activeIndex = index;
        lastFocused = document.activeElement;
        renderSlide();
        lightbox.classList.add('is-open');
        lightbox.setAttribute('aria-hidden', 'false');
        document.body.classList.add('overflow-hidden');
        closeBtn.focus();
    };

    const closeLightbox = () => {
        lightbox.classList.remove('is-open');
        lightbox.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('overflow-hidden');
        imageEl.src = '';
        if (lastFocused instanceof HTMLElement) lastFocused.focus();
    };

    const step = (delta) => {
        if (!activeGroup.length) return;
        activeIndex = (activeIndex + delta + activeGroup.length) % activeGroup.length;
        renderSlide();
    };

    document.querySelectorAll('[data-gallery]').forEach((gallery) => {
        const triggers = Array.from(gallery.querySelectorAll('[data-lightbox-trigger]'));
        const group = triggers.map((el) => ({
            src: el.getAttribute('data-src'),
            caption: el.getAttribute('data-caption') || '',
        }));

        triggers.forEach((trigger, index) => {
            trigger.addEventListener('click', () => openLightbox(group, index));
        });
    });

    closeBtn.addEventListener('click', closeLightbox);
    prevBtn.addEventListener('click', () => step(-1));
    nextBtn.addEventListener('click', () => step(1));

    lightbox.addEventListener('click', (event) => {
        if (event.target === lightbox) closeLightbox();
    });

    document.addEventListener('keydown', (event) => {
        if (!lightbox.classList.contains('is-open')) return;
        if (event.key === 'Escape') closeLightbox();
        if (event.key === 'ArrowLeft') step(-1);
        if (event.key === 'ArrowRight') step(1);
    });

    /* touch swipe */
    let touchStartX = null;
    lightbox.addEventListener(
        'touchstart',
        (event) => {
            touchStartX = event.touches[0].clientX;
        },
        { passive: true },
    );
    lightbox.addEventListener(
        'touchend',
        (event) => {
            if (touchStartX === null) return;
            const delta = event.changedTouches[0].clientX - touchStartX;
            if (Math.abs(delta) > 40) step(delta > 0 ? -1 : 1);
            touchStartX = null;
        },
        { passive: true },
    );
}

/* ---------- Video card hover preview ---------- */
const canHoverPreview = window.matchMedia('(hover: hover) and (pointer: fine)').matches && !reduceMotion;

if (canHoverPreview) {
    document.querySelectorAll('[data-video-trigger]').forEach((trigger) => {
        const preview = trigger.querySelector('[data-video-preview]');
        if (!preview) return;

        trigger.addEventListener('mouseenter', () => {
            preview.play().catch(() => {});
        });
        trigger.addEventListener('mouseleave', () => {
            preview.pause();
        });
    });
}

/* ---------- Video modal ---------- */
const videoModal = document.querySelector('[data-video-modal]');

if (videoModal) {
    const videoEl = videoModal.querySelector('video');
    const sourceEl = videoModal.querySelector('source');
    const labelEl = videoModal.querySelector('[data-video-modal-label]');
    const closeBtn = videoModal.querySelector('[data-video-modal-close]');
    let lastFocused = null;

    const openVideo = (src, label) => {
        lastFocused = document.activeElement;
        sourceEl.src = src;
        videoEl.load();
        labelEl.textContent = label || '';
        videoModal.classList.add('is-open');
        videoModal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('overflow-hidden');
        videoEl.play().catch(() => {});
        closeBtn.focus();
    };

    const closeVideo = () => {
        videoEl.pause();
        videoModal.classList.remove('is-open');
        videoModal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('overflow-hidden');
        sourceEl.src = '';
        videoEl.load();
        if (lastFocused instanceof HTMLElement) lastFocused.focus();
    };

    document.querySelectorAll('[data-video-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            trigger.querySelector('[data-video-preview]')?.pause();
            openVideo(trigger.getAttribute('data-src'), trigger.getAttribute('data-label'));
        });
    });

    closeBtn.addEventListener('click', closeVideo);
    videoModal.addEventListener('click', (event) => {
        if (event.target === videoModal) closeVideo();
    });
    document.addEventListener('keydown', (event) => {
        if (videoModal.classList.contains('is-open') && event.key === 'Escape') closeVideo();
    });
}
