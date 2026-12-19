document.addEventListener('DOMContentLoaded', function () {
    const section = document.querySelector('.testimonial-demo');
    if (!section) return;

    const carousel = section.querySelector('.testimonial-demo__carousel');
    const track = section.querySelector('[data-testimonial-track]');
    const cards = Array.from(track.querySelectorAll('.testimonial-story'));
    const previousButton = section.querySelector('[data-testimonial-prev]');
    const nextButton = section.querySelector('[data-testimonial-next]');
    const progress = section.querySelector('[data-testimonial-progress]');
    const socialLinks = section.querySelector('[data-testimonial-social]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    let visibleCardsCount = 1;
    let currentIndex = 0;
    let scrollFrame = null;
    let dragState = null;

    function getVisibleCardsCount() {
        if (cards.length === 0) return 0;

        const trackRect = track.getBoundingClientRect();
        const fullyVisibleCount = cards.filter(function (card) {
            const cardRect = card.getBoundingClientRect();
            return cardRect.left >= trackRect.left && cardRect.right <= trackRect.right;
        }).length;

        return Math.max(1, fullyVisibleCount);
    }

    function getMaxIndex() {
        return Math.max(0, cards.length - visibleCardsCount);
    }

    function updateInterface() {
        const total = cards.length;
        const position = total === 0 ? 0 : currentIndex + 1;
        const maxIndex = getMaxIndex();

        carousel.dataset.hasOverflow = String(maxIndex > 0);
        progress.setAttribute('aria-valuemax', String(Math.max(total, 1)));
        progress.setAttribute('aria-valuenow', String(Math.max(position, 1)));
        progress.querySelector('span').style.transform =
            `scaleX(${maxIndex <= 0 ? 1 : (currentIndex / maxIndex)})`;

        previousButton.disabled = currentIndex <= 0;
        nextButton.disabled = currentIndex >= maxIndex || total === 0;
        socialLinks?.classList.toggle('is-highlighted', maxIndex > 0 && currentIndex >= maxIndex);

        cards.forEach(function (card, index) {
            card.classList.toggle('is-current', index === currentIndex);
        });
    }

    function goTo(index) {
        if (cards.length === 0) return;

        currentIndex = Math.max(0, Math.min(index, getMaxIndex()));
        const card = cards[currentIndex];
        track.scrollTo({
            left: card.offsetLeft,
            behavior: reducedMotion.matches ? 'auto' : 'smooth',
        });
        updateInterface();
    }

    function findNearestCard() {
        if (cards.length === 0) return;

        let nearestIndex = 0;
        let nearestDistance = Infinity;

        cards.forEach(function (card, index) {
            const distance = Math.abs(card.offsetLeft - track.scrollLeft);
            if (distance < nearestDistance) {
                nearestDistance = distance;
                nearestIndex = index;
            }
        });

        currentIndex = nearestIndex;
        updateInterface();
    }

    previousButton.addEventListener('click', function () {
        goTo(currentIndex - 1);
    });

    nextButton.addEventListener('click', function () {
        goTo(currentIndex + 1);
    });

    track.addEventListener('scroll', function () {
        if (scrollFrame !== null) cancelAnimationFrame(scrollFrame);
        scrollFrame = requestAnimationFrame(findNearestCard);
    }, { passive: true });

    track.addEventListener('pointerdown', function (event) {
        if (event.pointerType !== 'mouse' || event.button !== 0) return;
        if (
            event.target instanceof Element
            && event.target.closest('a, button, summary, input, select, textarea, [contenteditable="true"]')
        ) return;

        dragState = {
            pointerId: event.pointerId,
            startX: event.clientX,
            startScrollLeft: track.scrollLeft,
        };

        track.setPointerCapture(event.pointerId);
        track.classList.add('is-dragging');
        event.preventDefault();
    });

    track.addEventListener('pointermove', function (event) {
        if (!dragState || dragState.pointerId !== event.pointerId) return;

        track.scrollLeft = dragState.startScrollLeft - (event.clientX - dragState.startX);
        event.preventDefault();
    });

    function finishDrag(event) {
        if (!dragState || dragState.pointerId !== event.pointerId) return;

        if (track.hasPointerCapture(event.pointerId)) {
            track.releasePointerCapture(event.pointerId);
        }
        track.classList.remove('is-dragging');
        dragState = null;
        findNearestCard();
        goTo(currentIndex);
    }

    track.addEventListener('pointerup', finishDrag);
    track.addEventListener('pointercancel', finishDrag);

    track.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowRight') {
            event.preventDefault();
            goTo(currentIndex + 1);
        } else if (event.key === 'ArrowLeft') {
            event.preventDefault();
            goTo(currentIndex - 1);
        } else if (event.key === 'Home') {
            event.preventDefault();
            goTo(0);
        } else if (event.key === 'End') {
            event.preventDefault();
            goTo(getMaxIndex());
        }
    });

    function updateVisibleCardsCount() {
        visibleCardsCount = getVisibleCardsCount();
        currentIndex = Math.min(currentIndex, getMaxIndex());
        updateInterface();
    }

    window.addEventListener('resize', function () {
        requestAnimationFrame(updateVisibleCardsCount);
    });

    updateVisibleCardsCount();
});
