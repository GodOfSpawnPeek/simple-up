document.addEventListener('DOMContentLoaded', () => {
    const counters = document.querySelectorAll('.stat-number[data-target]');
    if (!counters.length) {
        return;
    }

    const animateCounter = (el) => {
        if (el.dataset.animateStarted === 'true') {
            return;
        }
        const targetValue = parseFloat(el.dataset.target);
        if (isNaN(targetValue)) {
            return;
        }

        el.dataset.animateStarted = 'true';
        const suffix = el.dataset.suffix || '';
        const originalText = el.dataset.original || `${targetValue}${suffix}`;
        const decimals = (el.dataset.target.split('.')[1] || '').length;
        const duration = 1500;
        const startTime = performance.now();

        const update = (currentTime) => {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const currentValue = (targetValue * progress).toFixed(decimals);
            el.textContent = `${currentValue}${suffix}`;

            if (progress < 1) {
                requestAnimationFrame(update);
            } else {
                el.textContent = originalText;
            }
        };

        requestAnimationFrame(update);
    };

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.4,
        });

        counters.forEach((counter) => observer.observe(counter));
    } else {
        counters.forEach((counter) => animateCounter(counter));
    }

    const slider = document.querySelector('.industry-slider');
    if (slider) {
        const viewport = slider.querySelector('.industry-slider__viewport');
        const track = slider.querySelector('.industry-slider__track');
        const cards = slider.querySelectorAll('.industry-card');
        const prevBtn = document.querySelector('.industry-slider__btn--prev');
        const nextBtn = document.querySelector('.industry-slider__btn--next');

        let index = 0;
        let cardWidth = 0;
        let gap = 0;
        let visible = 3;

        const recalc = () => {
            if (!cards.length) return;
            const cardRect = cards[0].getBoundingClientRect();
            cardWidth = cardRect.width;
            const trackStyles = window.getComputedStyle(track);
            gap = parseFloat(trackStyles.columnGap || trackStyles.gap || 0);
            visible = Math.max(1, Math.round(viewport.offsetWidth / (cardWidth + gap)));
            index = Math.min(index, Math.max(0, cards.length - visible));
            updatePosition();
        };

        const updatePosition = () => {
            const offset = index * (cardWidth + gap);
            track.style.transform = `translateX(-${offset}px)`;
        };

        prevBtn?.addEventListener('click', () => {
            index = Math.max(0, index - 1);
            updatePosition();
        });

        nextBtn?.addEventListener('click', () => {
            const maxIndex = Math.max(0, cards.length - visible);
            index = Math.min(maxIndex, index + 1);
            updatePosition();
        });

        window.addEventListener('resize', () => {
            clearTimeout(slider._resizeTimer);
            slider._resizeTimer = setTimeout(recalc, 200);
        });

        const onWheel = (event) => {
            if (!viewport.contains(event.target)) {
                return;
            }
            event.preventDefault();
            const delta = Math.sign(event.deltaY);
            const maxIndex = Math.max(0, cards.length - visible);
            index = Math.min(maxIndex, Math.max(0, index + delta));
            updatePosition();
        };

        recalc();
        window.addEventListener('wheel', onWheel, { passive: false });
        slider._cleanupWheel = () => window.removeEventListener('wheel', onWheel);
    }
});

