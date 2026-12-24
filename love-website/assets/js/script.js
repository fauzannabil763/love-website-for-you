document.addEventListener('DOMContentLoaded', () => {
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Envelope / Letter ---------- */
  const openLetter = document.getElementById('openLetter');
  const letterPaper = document.getElementById('letterPaper');
  if (openLetter && letterPaper) {
    openLetter.setAttribute('aria-expanded', 'false');
    openLetter.addEventListener('click', () => {
      letterPaper.hidden = !letterPaper.hidden;
      openLetter.setAttribute('aria-expanded', String(!letterPaper.hidden));
      const label = openLetter.querySelector('.envelope-label');
      if (label) label.textContent = letterPaper.hidden ? 'for you' : 'your letter is open';
      if (!letterPaper.hidden) {
        requestAnimationFrame(() => {
          letterPaper.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
        });
      }
    });
  }

  /* ---------- Reason cards ---------- */
  document.querySelectorAll('.reason-card').forEach(card => {
    card.setAttribute('aria-expanded', 'false');
    card.addEventListener('click', () => {
      const open = card.classList.toggle('open');
      card.setAttribute('aria-expanded', String(open));
    });
  });

    /* ---------- Reasons progress tracker ---------- */
  const reasonsProgress = document.getElementById('reasonsProgress');
  if (reasonsProgress) {
    const total = parseInt(reasonsProgress.dataset.total, 10) || 0;
    const progressCount = document.getElementById('progressCount');
    const progressFill  = document.getElementById('progressFill');
    const progressBar   = document.getElementById('progressBar');
    const progressLabel = reasonsProgress.querySelector('.progress-label');

    function updateProgress() {
      const opened = document.querySelectorAll('.reason-card.open').length;
      if (progressCount) progressCount.textContent = opened;
      if (progressFill)  progressFill.style.width = total ? (opened / total * 100) + '%' : '0%';
      if (progressBar)   progressBar.setAttribute('aria-valuenow', String(opened));

      const complete = total > 0 && opened === total;
      reasonsProgress.classList.toggle('complete', complete);
      if (progressLabel) {
        progressLabel.textContent = complete ? 'all opened ♡' : 'opened so far';
      }
    }

    // Listener di-attach SETELAH handler toggle di atas,
    // pakai setTimeout(0) supaya baca DOM setelah class .open ter-toggle.
    document.querySelectorAll('.reason-card').forEach(card => {
      card.addEventListener('click', () => setTimeout(updateProgress, 0));
    });

    updateProgress(); // inisialisasi
  }

    /* ---------- Music (persistent across pages) ---------- */
  const AUDIO_STORAGE_KEY = 'loveApp.audio';

  const mainAudio   = document.getElementById('audioPlayer');   // ada di music.php
  const globalAudio = document.getElementById('globalAudio');   // ada di mini player
  const audio       = mainAudio || globalAudio;
  const record      = document.getElementById('record');
  const visualizer  = document.getElementById('visualizer');
  const musicNotes  = document.getElementById('musicNotes');
  const miniPlayer  = document.getElementById('miniPlayer');
  const miniToggle  = document.getElementById('miniToggle');
  const miniFill    = document.getElementById('miniFill');
  const miniClose   = document.getElementById('miniClose');

  // --- Visualizer bars (music.php) ---
  if (visualizer && !visualizer.children.length) {
    const barHeights = [32,58,44,72,40,66,48,76,54,68,42,74,50,64,38,70,52,62,46,68,40,60];
    barHeights.forEach(h => {
      const bar = document.createElement('span');
      bar.style.height = h + '%';
      bar.style.animationDelay = (-Math.random() * 1.4).toFixed(2) + 's';
      bar.style.animationDuration = (0.85 + Math.random() * 0.7).toFixed(2) + 's';
      visualizer.appendChild(bar);
    });
  }

  // --- Music notes (music.php) ---
  let noteTimer = null;
  function spawnMusicNote() {
    if (!musicNotes) return;
    const chars = ['♪', '♫', '♬', '♩', '♭', '♮'];
    const note = document.createElement('span');
    note.className = 'music-note-float';
    note.textContent = chars[Math.floor(Math.random() * chars.length)];
    const angle = Math.random() * Math.PI * 2;
    const radius = 30 + Math.random() * 70;
    note.style.setProperty('--nx', (Math.cos(angle) * radius).toFixed(1) + 'px');
    note.style.setProperty('--nr', ((Math.random() - 0.5) * 70).toFixed(1) + 'deg');
    note.style.left = (50 + (Math.random() - 0.5) * 25) + '%';
    note.style.top  = (50 + (Math.random() - 0.5) * 25) + '%';
    note.style.fontSize = (14 + Math.random() * 14).toFixed(1) + 'px';
    note.style.animationDuration = (3 + Math.random() * 1.5).toFixed(2) + 's';
    musicNotes.appendChild(note);
    setTimeout(() => note.remove(), 4600);
  }
  function startMusicNotes() {
    if (reduceMotion || noteTimer) return;
    noteTimer = setInterval(() => {
      if (document.hidden) return;
      spawnMusicNote();
    }, 480);
  }
  function stopMusicNotes() {
    if (noteTimer) { clearInterval(noteTimer); noteTimer = null; }
  }

  // --- State persistence ---
  const readAudioState = () => {
    try { return JSON.parse(sessionStorage.getItem(AUDIO_STORAGE_KEY) || 'null'); }
    catch (e) { return null; }
  };
  const writeAudioState = () => {
    if (!audio) return;
    try {
      sessionStorage.setItem(AUDIO_STORAGE_KEY, JSON.stringify({
        src:     audio.currentSrc || audio.src || '',
        time:    audio.currentTime || 0,
        playing: !audio.paused && !audio.ended,
        volume:  audio.volume,
      }));
    } catch (e) {}
  };
  const clearAudioState = () => {
    try { sessionStorage.removeItem(AUDIO_STORAGE_KEY); } catch (e) {}
  };

  const savedState = readAudioState();

  if (audio) {
    // --- Restore src (mini player punya <audio> kosong) ---
    if (globalAudio && audio === globalAudio && savedState && savedState.src) {
      audio.src = savedState.src;
    }

    // --- Restore volume ---
    if (savedState && typeof savedState.volume === 'number') {
      audio.volume = savedState.volume;
    }

    // --- Restore position ---
    const seekToSaved = () => {
      try {
        if (savedState && savedState.time > 0 &&
            (isNaN(audio.duration) || savedState.time < audio.duration - 0.5)) {
          audio.currentTime = savedState.time;
        }
      } catch (e) {}
    };
    if (audio.readyState >= 1) seekToSaved();
    else audio.addEventListener('loadedmetadata', seekToSaved, { once: true });

    // --- Attempt autoplay if was playing before navigation ---
    if (savedState && savedState.playing) {
      const tryResume = () => {
        const p = audio.play();
        if (p && p.catch) {
          p.catch(() => {
            // Autoplay diblokir browser → tampilkan mini player (paused)
            if (miniPlayer) miniPlayer.hidden = false;
          });
        }
      };
      if (audio.readyState >= 2) tryResume();
      else audio.addEventListener('canplay', tryResume, { once: true });

      // Retry sekali saat user klik di mana saja (unlock autoplay)
      const resumeOnClick = () => {
        if (audio.paused && savedState.playing) {
          audio.play().catch(() => {});
        }
        document.removeEventListener('click', resumeOnClick);
      };
      document.addEventListener('click', resumeOnClick);
    }

    // --- Save state ---
    let lastSave = 0;
    audio.addEventListener('timeupdate', () => {
      const now = Date.now();
      if (now - lastSave > 800) { lastSave = now; writeAudioState(); }
    });
    audio.addEventListener('seeked', writeAudioState);
    audio.addEventListener('volumechange', writeAudioState);
    window.addEventListener('pagehide', writeAudioState);
    window.addEventListener('beforeunload', writeAudioState);
    document.addEventListener('visibilitychange', () => {
      if (document.hidden) writeAudioState();
    });

    // --- Visual updates on play/pause ---
    audio.addEventListener('play', () => {
      writeAudioState();
      if (record) record.classList.add('playing');
      if (visualizer) visualizer.classList.add('playing');
      if (miniPlayer) {
        miniPlayer.hidden = false;
        miniPlayer.classList.add('playing');
      }
      startMusicNotes();
    });
    ['pause', 'ended'].forEach(ev => {
      audio.addEventListener(ev, () => {
        writeAudioState();
        if (record) record.classList.remove('playing');
        if (visualizer) visualizer.classList.remove('playing');
        if (miniPlayer) miniPlayer.classList.remove('playing');
        stopMusicNotes();
      });
    });
  }

  // --- Mini player controls ---
  if (miniPlayer && globalAudio) {
    // Show mini player kalau ada state tersimpan
    if (savedState && savedState.src) {
      miniPlayer.hidden = false;
      if (savedState.playing === false) miniPlayer.classList.remove('playing');
    }

    if (miniToggle) {
      miniToggle.addEventListener('click', () => {
        if (globalAudio.paused) globalAudio.play().catch(() => {});
        else globalAudio.pause();
      });
    }

    globalAudio.addEventListener('timeupdate', () => {
      if (!miniFill) return;
      const pct = globalAudio.duration ? (globalAudio.currentTime / globalAudio.duration) * 100 : 0;
      miniFill.style.width = pct + '%';
    });

    if (miniClose) {
      miniClose.addEventListener('click', () => {
        globalAudio.pause();
        try { globalAudio.currentTime = 0; } catch (e) {}
        clearAudioState();
        miniPlayer.hidden = true;
        miniPlayer.classList.remove('playing');
      });
    }
  }
  /* ---------- Days together badge (fallback kalau PHP tidak mengisi) ---------- */
  const badge = document.getElementById('daysBadge');
  if (badge && badge.dataset.anniversary) {
    const start = new Date(badge.dataset.anniversary + 'T00:00:00');
    if (!isNaN(start)) {
      const diff = Math.floor((Date.now() - start.getTime()) / 86400000);
      if (diff >= 0) {
        const count = badge.querySelector('#daysCount') || badge.querySelector('strong');
        if (count && !count.textContent.trim()) {
          count.textContent = diff.toLocaleString('id-ID');
        }
        badge.hidden = false;
      }
    }
  }

  /* ---------- Gallery lightbox ---------- */
  const gallery = document.querySelector('.gallery');
  let lightbox = null;

  if (gallery) {
    const cards = [...gallery.querySelectorAll('.photo-card')];
    cards.forEach(card => {
      const img = card.querySelector('img');
      if (!img) return;
      card.setAttribute('tabindex', '0');
      card.setAttribute('role', 'button');
      card.addEventListener('click', () => openFromCard(card));
      card.addEventListener('keydown', e => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          openFromCard(card);
        }
      });
    });
  }

  function openFromCard(card) {
    const img = card.querySelector('img');
    if (!img || img.style.display === 'none') return;
    const src = card.dataset.src || img.getAttribute('src');
    const caption =
      card.dataset.caption ||
      (card.querySelector('.photo-caption h3')?.textContent || '').trim();
    if (!lightbox) lightbox = createLightbox();
    lightbox.open(src, caption);
  }

  function createLightbox() {
    const overlay = document.createElement('div');
    overlay.className = 'lightbox';
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-label', 'Foto kenangan');
    overlay.innerHTML = `
      <button class="lightbox-close" aria-label="Tutup">✕</button>
      <div class="lightbox-inner">
        <img alt="">
        <div class="lightbox-caption"></div>
      </div>`;
    document.body.appendChild(overlay);

    const imgEl = overlay.querySelector('img');
    const capEl = overlay.querySelector('.lightbox-caption');
    const closeBtn = overlay.querySelector('.lightbox-close');

    function close() {
      overlay.classList.remove('open');
      document.body.style.overflow = '';
      setTimeout(() => { imgEl.src = ''; }, 300);
    }
    overlay.addEventListener('click', e => {
      if (e.target === overlay) close();
    });
    closeBtn.addEventListener('click', close);
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape' && overlay.classList.contains('open')) close();
    });

    return {
      open(src, caption) {
        imgEl.src = src;
        imgEl.alt = caption || 'Foto kenangan';
        capEl.textContent = caption || '';
        overlay.classList.add('open');
        document.body.style.overflow = 'hidden';
        closeBtn.focus();
      }
    };
  }

  /* ---------- Floating hearts ---------- */
  if (!reduceMotion) {
    let active = 0;
    const maxActive = 18;
    setInterval(() => {
      if (document.hidden || active >= maxActive) return;
      const heart = document.createElement('span');
      heart.className = 'heart-particle';
      heart.textContent = Math.random() > .5 ? '♡' : '♥';
      heart.style.left = (5 + Math.random() * 90) + 'vw';
      heart.style.fontSize = (12 + Math.random() * 16) + 'px';
      heart.style.animationDuration = (6 + Math.random() * 3) + 's';
      document.body.appendChild(heart);
      active++;
      setTimeout(() => { heart.remove(); active--; }, 9500);
    }, 1800);
  }

  /* ---------- Scroll reveal ---------- */
   const revealEls = document.querySelectorAll(
    '.mini-card,.photo-card,.reason-card,.music-stage,.days-badge,.journey-card'
  );
  if ('IntersectionObserver' in window && !reduceMotion) {
    const io = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('reveal-in');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    revealEls.forEach(el => io.observe(el));
  }

  /* ---------- Heart burst saat tombol diklik ---------- */
  if (!reduceMotion) {
    document.querySelectorAll('.button').forEach(btn => {
      btn.addEventListener('click', e => {
        const rect = btn.getBoundingClientRect();
        const x = e.clientX || rect.left + rect.width / 2;
        const y = e.clientY || rect.top + rect.height / 2;
        burst(x, y);
      });
    });
  }
  function burst(x, y) {
    for (let i = 0; i < 6; i++) {
      const p = document.createElement('span');
      p.className = 'burst-heart';
      p.textContent = '♥';
      p.style.left = x + 'px';
      p.style.top = y + 'px';
      const angle = (Math.PI * 2 * i) / 6 + Math.random() * 0.6;
      const dist = 30 + Math.random() * 40;
      p.style.setProperty('--dx', Math.cos(angle) * dist + 'px');
      p.style.setProperty('--dy', Math.sin(angle) * dist + 'px');
      document.body.appendChild(p);
      setTimeout(() => p.remove(), 800);
    }
  }
});