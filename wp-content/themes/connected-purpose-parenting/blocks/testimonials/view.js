(function () {
    const sliders = document.querySelectorAll('[data-testimonials]');

    sliders.forEach((root) => {
        const track = root.querySelector('[data-testimonials-track]');
        const prevBtn = root.querySelector('[data-testimonials-prev]');
        const nextBtn = root.querySelector('[data-testimonials-next]');

        if (!track || !prevBtn || !nextBtn) {
            return;
        }

        // The track's wrapper is what scrolls.
        const viewport = track.parentElement;
        const slides = Array.from(track.querySelectorAll('[data-testimonials-slide]'));
        const total = slides.length;

        let settleTimer;

        const current = () => Math.round(viewport.scrollLeft / viewport.clientWidth);

        // Name each slide for screen readers, and keep links in the hidden
        // slides out of the tab order.
        const update = () => {
            const index = current();

            slides.forEach((slide, i) => {
                slide.setAttribute('aria-label', (i + 1) + ' of ' + total);
                slide.inert = i !== index;
            });
        };

        // Loops: next from the last goes to the first, and back.
        const goTo = (index) => {
            const target = (index + total) % total;

            viewport.scrollTo({ left: target * viewport.clientWidth });
        };

        prevBtn.addEventListener('click', () => goTo(current() - 1));
        nextBtn.addEventListener('click', () => goTo(current() + 1));

        // Runs once scrolling (arrows or swipe) has stopped.
        viewport.addEventListener('scroll', () => {
            clearTimeout(settleTimer);
            settleTimer = setTimeout(update, 100);
        });

        update();
    });
})();
