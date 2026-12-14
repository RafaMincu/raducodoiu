document.addEventListener('DOMContentLoaded', function () {
  const hero = document.querySelector('[data-hero-parallax]');
  const quiz = document.querySelector('[data-hero-quiz]');

  if (hero && window.matchMedia('(hover: hover) and (pointer: fine)').matches &&
      !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const scene = hero.querySelector('.fitness-hero__grid');
    const maxShift = 5;

    if (scene) {
      hero.addEventListener('pointermove', function (event) {
        const bounds = scene.getBoundingClientRect();
        if (!bounds.width || !bounds.height) return;

        const x = Math.max(0, Math.min(1, (event.clientX - bounds.left) / bounds.width));
        const y = Math.max(0, Math.min(1, (event.clientY - bounds.top) / bounds.height));

        scene.style.setProperty('--hero-parallax-x', `${(x - 0.5) * maxShift * 2}px`);
        scene.style.setProperty('--hero-parallax-y', `${(y - 0.5) * maxShift * 2}px`);
      }, { passive: true });

      hero.addEventListener('pointerleave', function () {
        scene.style.setProperty('--hero-parallax-x', '0px');
        scene.style.setProperty('--hero-parallax-y', '0px');
      });
    }
  }

  if (!quiz) return;

  const options = quiz.querySelector('[data-hero-quiz-options]');

  options.addEventListener('click', function (event) {
    const option = event.target.closest('[data-goal]');
    if (!option || !options.contains(option)) return;

    options.querySelectorAll('[data-goal]').forEach(function (button) {
      const selected = button === option;
      button.classList.toggle('is-selected', selected);
      button.setAttribute('aria-pressed', String(selected));
    });

    const destination = new URL(quiz.dataset.quizUrl, window.location.href);
    destination.searchParams.set('goal', option.dataset.goal);
    window.location.assign(destination.toString());
  });
});
