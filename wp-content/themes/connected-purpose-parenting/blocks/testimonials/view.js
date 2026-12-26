(function () {
    // How far a drag must go (share of the width), or how fast a flick
    // must be (px per ms), to move to the next slide. Less springs back.
    const SWIPE_DISTANCE = 0.2;
    const FLICK_SPEED = 0.4;

    // Pixels moved before a touch counts as a sideways drag or a scroll.
    const DRAG_START = 8;

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const sliders = document.querySelectorAll('[data-testimonials]');

    sliders.forEach((root) => {
        const track = root.querySelector('[data-testimonials-track]');
        const prevBtn = root.querySelector('[data-testimonials-prev]');
        const nextBtn = root.querySelector('[data-testimonials-next]');

        if (!track || !prevBtn || !nextBtn) {
            return;
        }

        // The track's wrapper is the window the slides move through.
        const viewport = track.parentElement;
        const slides = Array.from(track.querySelectorAll('[data-testimonials-slide]'));
        const total = slides.length;

        // A copy of the last slide before the first, and the first after the
        // last, so the loop always slides forward. Copies are hidden from
        // screen readers and the keyboard.
        const copy = (slide) => {
            const clone = slide.cloneNode(true);

            clone.removeAttribute('data-testimonials-slide');
            clone.setAttribute('aria-hidden', 'true');
            clone.inert = true;

            return clone;
        };

        track.prepend(copy(slides[total - 1]));
        track.append(copy(slides[0]));

        // Position 0 is the copy of the last slide, so the first real one is 1.
        let position = 1;
        let moving = false;
        let drag = null;
        let blockClick = false;
        let settleTimer;

        const place = (offset = 0) => {
            track.style.transform = 'translateX(calc(' + (position * -100) + '% + ' + offset + 'px))';
        };

        // Moves without animating, then turns the animation back on.
        const jump = () => {
            track.style.transition = 'none';
            place();
            void track.offsetWidth;
            track.style.transition = '';
        };

        // Name each slide for screen readers, and keep links in the hidden
        // slides out of the tab order.
        const update = () => {
            slides.forEach((slide, i) => {
                slide.setAttribute('aria-label', (i + 1) + ' of ' + total);
                slide.inert = i !== position - 1;
            });
        };

        // After landing on a copy, swap to the real slide it copies.
        const settle = () => {
            clearTimeout(settleTimer);
            moving = false;

            if (position === 0) {
                position = total;
                jump();
            } else if (position === total + 1) {
                position = 1;
                jump();
            }

            update();
        };

        const goTo = (target) => {
            position = target;
            track.style.transition = '';
            place();

            if (reduceMotion.matches) {
                settle();
                return;
            }

            // The timer is a backup in case transitionend never fires.
            moving = true;
            clearTimeout(settleTimer);
            settleTimer = setTimeout(settle, 500);
        };

        track.addEventListener('transitionend', (event) => {
            if (event.target === track && event.propertyName === 'transform') {
                settle();
            }
        });

        prevBtn.addEventListener('click', () => {
            if (!moving) {
                goTo(position - 1);
            }
        });

        nextBtn.addEventListener('click', () => {
            if (!moving) {
                goTo(position + 1);
            }
        });

        /* ---------- Dragging (touch, pen, and mouse) ---------- */

        viewport.addEventListener('pointerdown', (event) => {
            blockClick = false;

            if (moving || !event.isPrimary || event.button !== 0) {
                return;
            }

            drag = {
                id: event.pointerId,
                startX: event.clientX,
                startY: event.clientY,
                lastX: event.clientX,
                lastTime: event.timeStamp,
                speed: 0,
                active: false,
            };
        });

        viewport.addEventListener('pointermove', (event) => {
            if (!drag || event.pointerId !== drag.id) {
                return;
            }

            const dx = event.clientX - drag.startX;
            const dy = event.clientY - drag.startY;

            // Decide once whether this is a sideways drag or a page scroll.
            if (!drag.active) {
                if (Math.abs(dy) > DRAG_START && Math.abs(dy) > Math.abs(dx)) {
                    drag = null;
                    return;
                }

                if (Math.abs(dx) < DRAG_START) {
                    return;
                }

                drag.active = true;
                viewport.setPointerCapture(event.pointerId);
                viewport.classList.add('isDragging');
                track.style.transition = 'none';
            }

            const elapsed = event.timeStamp - drag.lastTime;

            if (elapsed > 0) {
                drag.speed = (event.clientX - drag.lastX) / elapsed;
            }

            drag.lastX = event.clientX;
            drag.lastTime = event.timeStamp;

            // The slide follows the finger, up to one full slide either way.
            const width = viewport.clientWidth;

            place(Math.max(-width, Math.min(width, dx)));
        });

        const endDrag = (event) => {
            if (!drag || event.pointerId !== drag.id) {
                return;
            }

            const wasActive = drag.active;
            const dx = event.clientX - drag.startX;

            // A pause before letting go cancels the flick.
            const speed = event.timeStamp - drag.lastTime > 100 ? 0 : drag.speed;

            drag = null;

            if (!wasActive) {
                return;
            }

            viewport.classList.remove('isDragging');
            blockClick = true;

            const far = Math.abs(dx) > viewport.clientWidth * SWIPE_DISTANCE;
            let target = position;

            if (event.type === 'pointerup') {
                if (dx < 0 && (far || speed < -FLICK_SPEED)) {
                    target = position + 1;
                } else if (dx > 0 && (far || speed > FLICK_SPEED)) {
                    target = position - 1;
                }
            }

            goTo(target);
        };

        viewport.addEventListener('pointerup', endDrag);
        viewport.addEventListener('pointercancel', endDrag);

        // A drag that ends on a link shouldn't follow it.
        viewport.addEventListener('click', (event) => {
            if (blockClick) {
                event.preventDefault();
                event.stopPropagation();
                blockClick = false;
            }
        }, true);

        // Stop the browser dragging links and images instead.
        viewport.addEventListener('dragstart', (event) => event.preventDefault());

        jump();
        update();
    });
})();
