(() => {
const initializedHeroParallax = document.documentElement.__heroParallaxElements ||
  (document.documentElement.__heroParallaxElements = new WeakSet());

function initializeHeroParallax() {
  const hero = document.querySelector('[data-hero-parallax]');

  if (hero && window.matchMedia('(hover: hover) and (pointer: fine)').matches &&
      !window.matchMedia('(prefers-reduced-motion: reduce)').matches &&
      !initializedHeroParallax.has(hero)) {
    initializedHeroParallax.add(hero);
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
}

function handleHeroQuizClick(event) {
  if (!(event.target instanceof Element)) return;

  const option = event.target.closest('[data-hero-quiz-options] [data-goal]');
  if (!option) return;

  const options = option.closest('[data-hero-quiz-options]');
  const quiz = option.closest('[data-hero-quiz]');
  if (!options || !quiz) return;

  options.querySelectorAll('[data-goal]').forEach(function (button) {
    const selected = button === option;
    button.classList.toggle('is-selected', selected);
    button.setAttribute('aria-pressed', String(selected));
  });

  const destination = new URL(quiz.dataset.quizUrl, window.location.href);
  destination.searchParams.set('goal', option.dataset.goal);
  window.Turbo.visit(destination.toString());
}

if (document.documentElement.dataset.heroQuizClickInitialized !== 'true') {
  document.documentElement.dataset.heroQuizClickInitialized = 'true';
  document.addEventListener('click', handleHeroQuizClick);
}

if (document.documentElement.dataset.heroParallaxInitialized !== 'true') {
  document.documentElement.dataset.heroParallaxInitialized = 'true';
  document.addEventListener('DOMContentLoaded', initializeHeroParallax);
  document.addEventListener('turbo:load', initializeHeroParallax);
}
initializeHeroParallax();
})();
