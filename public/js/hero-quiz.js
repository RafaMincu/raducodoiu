document.addEventListener('DOMContentLoaded', function () {
  const quiz = document.querySelector('[data-hero-quiz]');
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
