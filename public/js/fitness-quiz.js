(() => {
const initializedQuizForms = document.documentElement.__fitnessQuizForms ||
  (document.documentElement.__fitnessQuizForms = new WeakSet());

function initializeFitnessQuiz() {
  const form = document.querySelector('#fitness-quiz-form');
  if (!form || initializedQuizForms.has(form)) return;
  initializedQuizForms.add(form);

  const panel = form.querySelector('[data-quiz-panel]');
  const leadPanel = form.querySelector('[data-lead-panel]');
  const successPanel = form.querySelector('[data-success-panel]');
  const stepCount = form.querySelector('[data-step-count]');
  const progressTrack = form.querySelector('[data-progress-track]');
  const progressBar = form.querySelector('[data-progress-bar]');
  const progressMeta = form.querySelector('[data-progress-meta]');
  const kicker = form.querySelector('[data-question-kicker]');
  const title = form.querySelector('[data-question-title]');
  const description = form.querySelector('[data-question-description]');
  const optionsContainer = form.querySelector('[data-quiz-options]');
  const profileFields = form.querySelector('[data-profile-fields]');
  const backButton = form.querySelector('[data-quiz-back]');
  const continueButton = form.querySelector('[data-quiz-continue]');
  const status = form.querySelector('[data-quiz-status]');
  const resultDescription = form.querySelector('[data-result-description]');
  const resultSummary = form.querySelector('[data-result-summary]');
  const resultBackButton = form.querySelector('[data-result-back]');
  const submitButton = form.querySelector('[data-submit-button]');
  const formMessage = form.querySelector('[data-form-message]');
  const successMessage = form.querySelector('[data-success-message]');

  const lucideIconMarkup = {
    target: '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
    dumbbell: '<path d="M17.596 12.768a2 2 0 1 0 2.829-2.829l-1.768-1.767a2 2 0 0 0 2.828-2.829l-2.828-2.828a2 2 0 0 0-2.829 2.828l-1.767-1.768a2 2 0 1 0-2.829 2.829z"/><path d="m2.5 21.5 1.4-1.4"/><path d="m20.1 3.9 1.4-1.4"/><path d="M5.343 21.485a2 2 0 1 0 2.829-2.828l1.767 1.768a2 2 0 1 0 2.829-2.829l-6.364-6.364a2 2 0 1 0-2.829 2.829l1.768 1.767a2 2 0 0 0-2.828 2.829z"/><path d="m9.6 14.4 4.8-4.8"/>',
    activity: '<path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2"/>',
    flame: '<path d="M12 3q1 4 4 6.5t3 5.5a1 1 0 0 1-14 0 5 5 0 0 1 1-3 1 1 0 0 0 5 0c0-2-1.5-3-1.5-5q0-2 2.5-4"/>',
    calendarDays: '<path d="M8 2v3"/><path d="M16 2v3"/><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M8 13h.01"/><path d="M12 13h.01"/><path d="M16 13h.01"/><path d="M8 17h.01"/><path d="M12 17h.01"/><path d="M16 17h.01"/>',
    clipboardList: '<rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4"/><path d="M12 16h4"/><path d="M8 11h.01"/><path d="M8 16h.01"/>',
    trendingDown: '<path d="M16 17h6v-6"/><path d="m22 17-8.5-8.5-5 5L2 7"/>',
    apple: '<path d="M12 6.528V3a1 1 0 0 1 1-1"/><path d="M18.237 21A15 15 0 0 0 22 11a6 6 0 0 0-10-4.472A6 6 0 0 0 2 11a15.1 15.1 0 0 0 3.763 10 3 3 0 0 0 3.648.648 5.5 5.5 0 0 1 5.178 0A3 3 0 0 0 18.237 21"/>',
    messageCircle: '<path d="M2.992 16.342a2 2 0 0 1 .094 1.167l-1.065 3.29a1 1 0 0 0 1.236 1.168l3.413-.998a2 2 0 0 1 1.099.092 10 10 0 1 0-4.777-4.719"/>',
    layers: '<path d="M12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83z"/><path d="M2 12a1 1 0 0 0 .58.91l8.6 3.91a2 2 0 0 0 1.65 0l8.58-3.9A1 1 0 0 0 22 12"/><path d="M2 17a1 1 0 0 0 .58.91l8.6 3.91a2 2 0 0 0 1.65 0l8.58-3.9A1 1 0 0 0 22 17"/>',
    mapPin: '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
    monitor: '<rect width="20" height="14" x="2" y="3" rx="2"/><line x1="8" x2="16" y1="21" y2="21"/><line x1="12" x2="12" y1="17" y2="21"/>',
    shuffle: '<path d="m18 14 4 4-4 4"/><path d="m18 2 4 4-4 4"/><path d="M2 18h1.973a4 4 0 0 0 3.3-1.7l5.454-8.6a4 4 0 0 1 3.3-1.7H22"/><path d="M2 6h1.972a4 4 0 0 1 3.6 2.2"/><path d="M22 18h-6.041a4 4 0 0 1-3.3-1.8l-.359-.45"/>',
    compass: '<circle cx="12" cy="12" r="10"/><path d="m16.24 7.76-1.804 5.411a2 2 0 0 1-1.265 1.265L7.76 16.24l1.804-5.411a2 2 0 0 1 1.265-1.265z"/>',
    sprout: '<path d="M14 9.536V7a4 4 0 0 1 4-4h1.5a.5.5 0 0 1 .5.5V5a4 4 0 0 1-4 4 4 4 0 0 0-4 4c0 2 1 3 1 5a5 5 0 0 1-1 3"/><path d="M4 9a5 5 0 0 1 8 4 5 5 0 0 1-8-4"/><path d="M5 21h14"/>',
    rotateCw: '<path d="M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/>',
    trophy: '<path d="M10 14.66V17a1 1 0 0 1-1 1 2 2 0 0 0-2 2v2"/><path d="M14 14.66V17a1 1 0 0 0 1 1 2 2 0 0 1 2 2v2"/><path d="M17.916 10H19.5A2.5 2.5 0 0 0 22 7.5V5a1 1 0 0 0-1-1h-3"/><path d="M4 22h16"/><path d="M6 9a6 6 0 0 0 12 0V3a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1z"/><path d="M6.084 10H4.5A2.5 2.5 0 0 1 2 7.5V5a1 1 0 0 1 1-1h3"/>',
    userRoundPlus: '<path d="M2 21a8 8 0 0 1 13.292-6"/><circle cx="10" cy="8" r="5"/><path d="M19 16v6"/><path d="M22 19h-6"/>',
    thumbsUp: '<path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88"/><path d="M7 10v12"/>',
    star: '<path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.12 2.12 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.12 2.12 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.12 2.12 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.12 2.12 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.12 2.12 0 0 0 1.597-1.16z"/>',
    rocket: '<path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"/><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09"/><path d="M9 12a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.4 22.4 0 0 1-4 2z"/><path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 .05 5 .05"/>',
    search: '<path d="m21 21-4.34-4.34"/><circle cx="11" cy="11" r="8"/>'
  };

  function createLucideIcon(name, className) {
    const markup = lucideIconMarkup[name];
    if (!markup) throw new Error(`Unknown Lucide icon: ${name}`);

    const icon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    icon.setAttribute('viewBox', '0 0 24 24');
    icon.setAttribute('fill', 'none');
    icon.setAttribute('stroke', 'currentColor');
    icon.setAttribute('stroke-width', '1.6');
    icon.setAttribute('stroke-linecap', 'round');
    icon.setAttribute('stroke-linejoin', 'round');
    icon.setAttribute('aria-hidden', 'true');
    icon.classList.add(className);
    icon.innerHTML = markup;
    return icon;
  }

  const questions = [
    {
      key: 'goal',
      kicker: 'Obiectivul tău',
      title: 'Ce schimbare vrei să obții?',
      description: 'Alege ce contează cel mai mult pentru tine acum.',
      options: [
        ['weight_loss', 'Slăbire și definire', 'target'],
        ['strength', 'Forță și energie', 'activity'],
        ['muscle_gain', 'Masă musculară', 'dumbbell'],
        ['energy', 'Mobilitate și sănătate', 'flame']
      ]
    },
    {
      key: 'obstacle',
      kicker: 'Provocarea ta',
      title: 'Ce te-a împiedicat cel mai mult până acum?',
      description: 'Ne ajută să înțelegem unde ai nevoie de sprijin.',
      options: [
        ['consistency', 'Să rămân consecvent(ă)', 'calendarDays'],
        ['no_plan', 'Să știu ce să fac și cum să progresez', 'clipboardList'],
        ['plateau', 'Am stagnat și nu mai văd progres', 'trendingDown'],
        ['nutrition', 'Să-mi organizez alimentația și energia', 'apple']
      ]
    },
    {
      key: 'support',
      kicker: 'Sprijinul potrivit',
      title: 'De ce tip de sprijin ai avea cea mai mare nevoie?',
      description: 'Poți alege varianta care ți-ar face începutul mai ușor.',
      options: [
        ['training_plan', 'Un program de antrenament clar', 'dumbbell'],
        ['nutrition', 'Structură și ghidaj pentru alimentație', 'apple'],
        ['accountability', 'Feedback și responsabilizare constantă', 'messageCircle'],
        ['both', 'Un plan complet, cu antrenament și nutriție', 'layers']
      ]
    },
    {
      key: 'location',
      kicker: 'Locul antrenamentelor',
      title: 'Unde ți-ar plăcea să te antrenezi?',
      description: 'Alege formatul cel mai potrivit pentru programul tău.',
      options: [
        ['gym_cluj', 'La sală, în Cluj-Napoca', 'mapPin'],
        ['online', 'Online, de oriunde', 'monitor'],
        ['mixed', 'Combinat: sală și online', 'shuffle'],
        ['undecided', 'Încă nu sunt sigur(ă)', 'compass']
      ]
    },
    {
      key: 'experience',
      kicker: 'Experiența ta',
      title: 'Cum ai descrie experiența ta cu antrenamentele?',
      description: 'Nu există un răspuns greșit — planul se adaptează nivelului tău.',
      options: [
        ['beginner', 'Sunt la început', 'sprout'],
        ['returning', 'Revin după o pauză', 'rotateCw'],
        ['intermediate', 'Am experiență și mă antrenez regulat', 'activity'],
        ['advanced', 'Mă antrenez de câțiva ani', 'trophy']
      ]
    },
    {
      key: 'coaching',
      kicker: 'Experiență cu un antrenor',
      title: 'Ai mai lucrat cu un antrenor personal?',
      description: 'Experiența anterioară ne ajută să găsim abordarea potrivită.',
      options: [
        ['never', 'Nu, ar fi prima dată', 'userRoundPlus'],
        ['positive', 'Da, și a fost o experiență bună', 'thumbsUp'],
        ['not_a_fit', 'Da, dar nu a fost potrivit pentru mine', 'messageCircle']
      ]
    },
    {
      key: 'profile',
      kicker: 'Despre tine',
      title: 'Câteva detalii despre tine',
      description: 'Vârsta este necesară; înălțimea, greutatea și sexul sunt opționale.',
      profile: true
    },
    {
      key: 'availability',
      kicker: 'Timpul tău',
      title: 'Câte zile pe săptămână poți aloca?',
      description: 'Un program realist este mai ușor de susținut în timp.',
      options: [
        ['one_two', '1–2 zile', 'calendarDays'],
        ['three', '3 zile', 'activity'],
        ['four_plus', '4 sau mai multe zile', 'dumbbell']
      ]
    },
    {
      key: 'motivation',
      kicker: 'Motivația ta',
      title: 'Cât de pregătit(ă) te simți să începi?',
      description: 'Alege un număr de la 1 (încă mă gândesc) la 10 (sunt gata).',
      rating: true,
      options: Array.from({ length: 10 }, function (_, index) {
        return [String(index + 1), String(index + 1), 'star'];
      })
    },
    {
      key: 'start',
      kicker: 'Următorul pas',
      title: 'Când ai vrea să începi?',
      description: 'Alege ce se potrivește cel mai bine planurilor tale.',
      options: [
        ['now', 'Cât mai curând', 'rocket'],
        ['soon', 'În următoarele 2–4 săptămâni', 'calendarDays'],
        ['exploring', 'Deocamdată doar mă informez', 'search']
      ]
    }
  ];

  const recommendations = {
    weight_loss: 'Un plan gradual de antrenament și obiceiuri sustenabile te poate ajuta să avansezi fără soluții extreme.',
    muscle_gain: 'Un program progresiv de forță, cu recuperare și alimentație potrivite, poate susține obiectivul tău.',
    strength: 'Un plan structurat de forță, adaptat experienței și timpului tău, este un punct bun de pornire.',
    energy: 'Un program echilibrat, cu accent pe mișcare, tehnică și recuperare, poate construi o rutină sustenabilă.'
  };

  const hiddenAnswers = {};
  questions.filter(function (question) {
    return !question.profile;
  }).forEach(function (question) {
    let input = form.querySelector(`[data-answer="${question.key}"]`);

    if (!input) {
      input = document.createElement('input');
      input.type = 'hidden';
      input.name = `answers[${question.key}]`;
      input.dataset.answer = question.key;
      form.append(input);
    }

    hiddenAnswers[question.key] = input;
  });

  const progressStorageKey = 'raducodoiu:fitness-quiz-progress:v1';
  let currentStep = 0;
  let answers = {};
  let advanceTimeout;
  let isSubmitting = false;
  let storageWarningShown = false;

  function removeSavedProgress() {
    try {
      window.sessionStorage.removeItem(progressStorageKey);
    } catch (error) {
      console.warn('Quiz progress could not be cleared from this tab.', error);
    }
  }

  function loadSavedProgress() {
    let serializedProgress;

    try {
      serializedProgress = window.sessionStorage.getItem(progressStorageKey);
    } catch (error) {
      console.warn('Quiz progress could not be read from this tab.', error);
      return null;
    }

    if (!serializedProgress) return null;

    let savedProgress;
    try {
      savedProgress = JSON.parse(serializedProgress);
    } catch (error) {
      console.warn('Saved quiz progress is invalid and will be ignored.', error);
      removeSavedProgress();
      return null;
    }

    if (
      !savedProgress ||
      savedProgress.version !== 1 ||
      !Number.isInteger(savedProgress.currentStep) ||
      savedProgress.currentStep < 0 ||
      savedProgress.currentStep >= questions.length ||
      !savedProgress.answers ||
      typeof savedProgress.answers !== 'object' ||
      Array.isArray(savedProgress.answers)
    ) {
      console.warn('Saved quiz progress is invalid and will be ignored.');
      removeSavedProgress();
      return null;
    }

    const restoredAnswers = {};
    questions.forEach(function (question) {
      const value = savedProgress.answers[question.key];
      if (question.options && question.options.some((option) => option[0] === value)) {
        restoredAnswers[question.key] = value;
      }
    });

    const savedProfile = savedProgress.profile && typeof savedProgress.profile === 'object'
      ? savedProgress.profile
      : {};
    const profile = {};
    ['age', 'height_cm', 'weight_kg'].forEach(function (name) {
      if (typeof savedProfile[name] === 'string') profile[name] = savedProfile[name];
    });

    const selectedSex = profileFields.querySelector('input[name="sex"]:checked');
    const sexChoices = Array.from(profileFields.querySelectorAll('input[name="sex"]'))
      .map((input) => input.value);
    if (typeof savedProfile.sex === 'string' && sexChoices.includes(savedProfile.sex)) {
      profile.sex = savedProfile.sex;
    } else if (selectedSex) {
      profile.sex = selectedSex.value;
    }

    return {
      currentStep: savedProgress.currentStep,
      answers: restoredAnswers,
      profile: profile
    };
  }

  function readProfileValues() {
    const profile = {};
    ['age', 'height_cm', 'weight_kg'].forEach(function (name) {
      profile[name] = profileFields.querySelector(`[name="${name}"]`).value;
    });
    const selectedSex = profileFields.querySelector('input[name="sex"]:checked');
    profile.sex = selectedSex ? selectedSex.value : '';
    return profile;
  }

  function saveProgress() {
    try {
      window.sessionStorage.setItem(progressStorageKey, JSON.stringify({
        version: 1,
        currentStep: currentStep,
        answers: answers,
        profile: readProfileValues()
      }));
      storageWarningShown = false;
    } catch (error) {
      console.warn('Quiz progress could not be saved in this tab.', error);
      if (!storageWarningShown) {
        status.textContent = 'Salvarea progresului nu este disponibilă în acest tab.';
        storageWarningShown = true;
      }
    }
  }

  function restoreProfileValues(profile) {
    ['age', 'height_cm', 'weight_kg'].forEach(function (name) {
      if (typeof profile[name] === 'string') {
        profileFields.querySelector(`[name="${name}"]`).value = profile[name];
      }
    });

    if (profile.sex) {
      profileFields.querySelectorAll('input[name="sex"]').forEach(function (input) {
        input.checked = input.value === profile.sex;
      });
    }
  }

  const savedProgress = loadSavedProgress();
  if (savedProgress) {
    currentStep = savedProgress.currentStep;
    answers = savedProgress.answers;
    restoreProfileValues(savedProgress.profile);
  }

  const initialGoal = new URLSearchParams(window.location.search).get('goal');
  const hasInitialGoal = questions[0].options.some((option) => option[0] === initialGoal);
  if (hasInitialGoal) {
    answers.goal = initialGoal;
    currentStep = Math.max(currentStep, 1);
  }

  Object.keys(hiddenAnswers).forEach(function (key) {
    hiddenAnswers[key].value = answers[key] || '';
  });

  function setProgress(step) {
    const value = step + 1;
    stepCount.textContent = `Pasul ${value} din ${questions.length}`;
    progressBar.style.width = `${(value / questions.length) * 100}%`;
    progressTrack.setAttribute('aria-valuenow', String(value));
  }

  function renderQuestion() {
    const question = questions[currentStep];

    panel.hidden = false;
    leadPanel.hidden = true;
    successPanel.hidden = true;
    const isHeroFirstStep = currentStep === 0;
    panel.classList.toggle('quiz-panel--hero-first', isHeroFirstStep);
    progressMeta.hidden = isHeroFirstStep;
    kicker.hidden = isHeroFirstStep;
    description.hidden = isHeroFirstStep;
    setProgress(currentStep);
    kicker.textContent = question.kicker;
    title.textContent = isHeroFirstStep ? 'Care este obiectivul tău?' : question.title;
    description.textContent = question.description;
    optionsContainer.replaceChildren();
    optionsContainer.classList.toggle('quiz-options--rating', Boolean(question.rating));
    profileFields.hidden = !question.profile;
    continueButton.hidden = !question.profile;
    backButton.hidden = currentStep === 0;
    form.querySelector('.quiz-navigation').hidden = isHeroFirstStep;
    status.textContent = question.profile
      ? 'Completează vârsta pentru a continua.'
      : 'Alege o variantă pentru a continua.';

    if (question.options) {
      question.options.forEach(function (option) {
        const button = document.createElement('button');
        const label = document.createElement('span');
        const indicator = document.createElement('span');
        const icon = createLucideIcon(option[2], 'quiz-option-icon');
        const selected = answers[question.key] === option[0];

        button.className = 'quiz-option';
        button.type = 'button';
        button.dataset.choice = option[0];
        button.setAttribute('aria-pressed', String(selected));
        if (selected) button.classList.add('is-selected');

        label.className = 'quiz-option-label';
        label.textContent = option[1];
        indicator.className = 'quiz-option-indicator';
        indicator.setAttribute('aria-hidden', 'true');
        button.append(icon, label, indicator);
        optionsContainer.append(button);
      });
    }

    title.focus({ preventScroll: true });
  }

  function renderLead() {
    window.clearTimeout(advanceTimeout);
    panel.hidden = true;
    leadPanel.hidden = false;
    successPanel.hidden = true;
    resultDescription.textContent = recommendations[answers.goal] || recommendations.energy;
    resultSummary.textContent = [
      `Obiectiv: ${questions[0].options.find((option) => option[0] === answers.goal)?.[1] || ''}`,
      `Format: ${questions[3].options.find((option) => option[0] === answers.location)?.[1] || ''}`,
      `Disponibilitate: ${questions[7].options.find((option) => option[0] === answers.availability)?.[1] || ''}`
    ].join(' · ');
    if (formMessage) formMessage.hidden = true;
    const firstContactField = leadPanel.querySelector('input[name="name"]');
    (firstContactField || resultBackButton).focus({ preventScroll: true });
  }

  function advance() {
    window.clearTimeout(advanceTimeout);
    if (currentStep === questions.length - 1) {
      renderLead();
      return;
    }

    currentStep += 1;
    saveProgress();
    renderQuestion();
  }

  optionsContainer.addEventListener('click', function (event) {
    const choiceButton = event.target.closest('[data-choice]');
    if (!choiceButton) return;

    const question = questions[currentStep];
    answers[question.key] = choiceButton.dataset.choice;
    hiddenAnswers[question.key].value = choiceButton.dataset.choice;
    optionsContainer.querySelectorAll('[data-choice]').forEach(function (button) {
      const selected = button === choiceButton;
      button.classList.toggle('is-selected', selected);
      button.setAttribute('aria-pressed', String(selected));
    });
    status.textContent = 'Răspuns selectat';
    saveProgress();

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    advanceTimeout = window.setTimeout(advance, reducedMotion ? 0 : 160);
  });

  backButton.addEventListener('click', function () {
    window.clearTimeout(advanceTimeout);
    currentStep = Math.max(0, currentStep - 1);
    saveProgress();
    renderQuestion();
  });

  profileFields.addEventListener('input', saveProgress);
  profileFields.addEventListener('change', saveProgress);

  continueButton.addEventListener('click', function () {
    const profileInputs = profileFields.querySelectorAll('input, select');
    const invalidInput = Array.from(profileInputs).find(function (input) {
      return !input.checkValidity();
    });

    if (invalidInput) {
      invalidInput.reportValidity();
      return;
    }
    advance();
  });

  resultBackButton.addEventListener('click', function () {
    currentStep = questions.length - 1;
    saveProgress();
    renderQuestion();
  });

  if (submitButton) {
    form.addEventListener('submit', async function (event) {
      event.preventDefault();
      if (isSubmitting) return;

      formMessage.hidden = true;

      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }

      isSubmitting = true;
      submitButton.disabled = true;
      submitButton.textContent = 'Se trimite…';

      try {
        const response = await fetch(form.action, {
          method: 'POST',
          headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: new FormData(form)
        });
        const contentType = response.headers.get('content-type') || '';
        const result = contentType.includes('application/json') ? await response.json() : {};

        if (!response.ok) {
          const firstError = result.errors ? Object.values(result.errors).flat()[0] : null;
          throw new Error(firstError || result.message || 'Trimiterea nu este disponibilă acum. Încearcă din nou mai târziu sau sună direct.');
        }

        successMessage.textContent = result.message;
        removeSavedProgress();
        form.reset();
        panel.hidden = true;
        leadPanel.hidden = true;
        successPanel.hidden = false;
        successPanel.querySelector('a').focus({ preventScroll: true });
      } catch (error) {
        formMessage.textContent = error instanceof Error
          ? error.message
          : 'A apărut o problemă la trimitere. Încearcă din nou.';
        formMessage.hidden = false;
      } finally {
        isSubmitting = false;
        submitButton.disabled = false;
        submitButton.innerHTML = 'Trimite evaluarea <span aria-hidden="true">→</span>';
      }
    });
  }

  renderQuestion();
  if (savedProgress || hasInitialGoal) {
    saveProgress();
    if (savedProgress) status.textContent = 'Progresul tău anterior a fost restaurat.';
  }
}

document.addEventListener('DOMContentLoaded', initializeFitnessQuiz);
document.addEventListener('turbo:load', function () {
  initializeFitnessQuiz();

  const questionTitle = document.querySelector('[data-quiz-panel]:not([hidden]) [data-question-title]');
  if (!questionTitle) return;

  window.requestAnimationFrame(function () {
    if (questionTitle.isConnected) questionTitle.focus({ preventScroll: true });
  });
});
initializeFitnessQuiz();
})();
