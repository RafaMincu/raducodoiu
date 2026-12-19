function initializeBackgroundAudio() {
  const audio = document.getElementById('background-audio');
  const preferenceKey = 'background-audio-enabled';
  const positionKey = 'background-audio-position';
  const continuingKey = 'background-audio-continuing';

  if (!audio || document.documentElement.dataset.audioPlayerInitialized === 'true') return;
  document.documentElement.dataset.audioPlayerInitialized = 'true';

  const savedPreference = localStorage.getItem(preferenceKey);
  const savedPosition = Number.parseFloat(localStorage.getItem(positionKey) || '0');
  const shouldResume = savedPreference === 'true' || sessionStorage.getItem(continuingKey) === 'true';
  const shouldStartOnInteraction = savedPreference !== 'false';

  function updatePlaybackState(isPlaying) {
    const toggle = document.getElementById('background-audio-toggle');
    const playIcon = document.getElementById('background-audio-play-icon');
    const pauseIcon = document.getElementById('background-audio-pause-icon');

    if (!toggle || !playIcon || !pauseIcon) return;

    toggle.setAttribute('aria-pressed', String(isPlaying));
    toggle.setAttribute('aria-label', isPlaying ? 'Pune melodia pe pauză' : 'Redă melodia');
    playIcon.classList.toggle('hidden', isPlaying);
    pauseIcon.classList.toggle('hidden', !isPlaying);
  }

  function formatTime(seconds) {
    const minutes = Math.floor(seconds / 60);
    const remainingSeconds = Math.floor(seconds % 60).toString().padStart(2, '0');

    return `${minutes}:${remainingSeconds}`;
  }

  function updateSeek() {
    const seek = document.getElementById('background-audio-seek');

    if (!seek || !Number.isFinite(audio.duration)) return;

    const progress = audio.duration > 0 ? (audio.currentTime / audio.duration) * 100 : 0;
    seek.max = String(audio.duration);
    seek.value = String(audio.currentTime);
    seek.disabled = audio.duration <= 0;
    seek.style.setProperty('--audio-progress', `${progress}%`);
    seek.setAttribute('aria-valuetext', `${formatTime(audio.currentTime)} / ${formatTime(audio.duration)}`);
  }

  function savePlaybackPosition() {
    if (Number.isFinite(audio.currentTime)) {
      localStorage.setItem(positionKey, String(audio.currentTime));
    }
  }

  function restorePlaybackPosition() {
    if (!Number.isFinite(audio.duration)) return;

    if (Number.isFinite(savedPosition) && savedPosition > 0) {
      audio.currentTime = Math.min(savedPosition, audio.duration);
    }

    updateSeek();
  }

  function setStatus(message) {
    const status = document.getElementById('background-audio-status');

    if (status) {
      status.textContent = message;
    }
  }

  async function playAudio() {
    try {
      await audio.play();
      localStorage.setItem(preferenceKey, 'true');
      sessionStorage.setItem(continuingKey, 'true');
      updatePlaybackState(true);
      setStatus('Melodia a pornit.');
    } catch (error) {
      updatePlaybackState(false);
      setStatus('Melodia nu a putut porni.');
      console.error('Nu s-a putut porni melodia:', error);
    }
  }

  function startAudioOnFirstClick() {
    document.removeEventListener('click', startAudioOnFirstClick);
    playAudio();
  }

  document.addEventListener('click', function (event) {
    if (!(event.target instanceof Element) || !event.target.closest('#background-audio-toggle')) return;

    document.removeEventListener('click', startAudioOnFirstClick);

    if (audio.paused) {
      playAudio();
      return;
    }

    audio.pause();
    savePlaybackPosition();
    localStorage.setItem(preferenceKey, 'false');
    sessionStorage.setItem(continuingKey, 'false');
    updatePlaybackState(false);
    setStatus('Melodia este pe pauză.');
  });

  document.addEventListener('input', function (event) {
    if (!(event.target instanceof HTMLInputElement) || event.target.id !== 'background-audio-seek') return;

    audio.currentTime = Number(event.target.value);
    savePlaybackPosition();
    updateSeek();
  });

  audio.addEventListener('loadedmetadata', restorePlaybackPosition);
  audio.addEventListener('durationchange', updateSeek);
  audio.addEventListener('timeupdate', function () {
    updateSeek();
    savePlaybackPosition();
  });
  audio.addEventListener('pause', savePlaybackPosition);
  audio.addEventListener('play', function () {
    updatePlaybackState(true);
  });

  audio.addEventListener('ended', function () {
    localStorage.setItem(positionKey, '0');
    sessionStorage.setItem(continuingKey, 'false');
    updatePlaybackState(false);
    setStatus('Melodia s-a terminat.');
  });

  window.addEventListener('pagehide', function () {
    savePlaybackPosition();

    if (!audio.paused) {
      sessionStorage.setItem(continuingKey, 'true');
    }
  });

  if (shouldResume || shouldStartOnInteraction) {
    document.addEventListener('click', startAudioOnFirstClick);
  }

  updateSeek();

  if (shouldResume) {
    const resumeWhenReady = () => {
      if (document.visibilityState === 'hidden') return;
      playAudio();
    };

    if (audio.readyState >= 1) {
      resumeWhenReady();
    } else {
      audio.addEventListener('loadedmetadata', resumeWhenReady, { once: true });
    }
  }
}

document.addEventListener('DOMContentLoaded', initializeBackgroundAudio);
document.addEventListener('turbo:load', initializeBackgroundAudio);
