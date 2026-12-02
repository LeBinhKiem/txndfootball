const homeBanner = document.querySelector('[data-home-banner]');

if (homeBanner) {
    const slides = Array.from(homeBanner.querySelectorAll('.home-banner__slide'));
    const images = slides.map((slide) => slide.querySelector('img'));
    const controls = homeBanner.querySelector('[data-banner-controls]');
    const status = homeBanner.querySelector('[data-banner-status]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let current = 0;
    let changeRequest = 0;
    let isFading = false;
    let timer;

    function slideIndex(step, from = current) {
        return (from + step + slides.length) % slides.length;
    }

    function preloadNeighbors() {
        images[slideIndex(1)].loading = 'eager';
        images[slideIndex(-1)].loading = 'eager';
    }

    function scheduleNextSlide() {
        window.clearTimeout(timer);
        if (!document.hidden) {
            timer = window.setTimeout(() => changeSlide(1), 5000);
        }
    }

    async function changeSlide(step, announce = false) {
        if (isFading) return;

        window.clearTimeout(timer);
        const request = ++changeRequest;
        let next = slideIndex(step);

        while (next !== current) {
            const image = images[next];
            image.loading = 'eager';
            const ready = await image.decode().then(() => true, () => false);

            if (request !== changeRequest) return;
            if (ready) break;
            next = slideIndex(step, next);
        }

        scheduleNextSlide();
        if (next === current) return;

        const outgoing = slides[current];
        const incoming = slides[next];
        outgoing.setAttribute('aria-hidden', 'true');
        incoming.classList.add('home-banner__slide--entering');
        incoming.hidden = false;
        current = next;
        preloadNeighbors();

        if (announce) {
            status.textContent = status.dataset.label.replace('{current}', current + 1);
        }

        if (!reducedMotion.matches && typeof incoming.animate === 'function') {
            isFading = true;
            const fade = incoming.animate([{ opacity: 0 }, { opacity: 1 }], {
                duration: 650,
                easing: 'ease-in-out',
            });
            await fade.finished.catch(() => {});
        }

        outgoing.hidden = true;
        outgoing.removeAttribute('aria-hidden');
        incoming.classList.remove('home-banner__slide--entering');
        isFading = false;
    }

    controls.querySelectorAll('[data-banner-step]').forEach((button) => {
        button.addEventListener('click', () => changeSlide(Number(button.dataset.bannerStep), true));
    });
    controls.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
            event.preventDefault();
            changeSlide(event.key === 'ArrowLeft' ? -1 : 1, true);
        }
    });
    document.addEventListener('visibilitychange', scheduleNextSlide);

    controls.hidden = false;
    preloadNeighbors();
    scheduleNextSlide();
}
