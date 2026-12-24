<?php
require __DIR__ . '/includes/auth.php';
$page_title = 'Music for You';
require __DIR__ . '/includes/header.php';

$song = [
    'title'  => 'Our little soundtrack',
    'artist' => '— for you, always —',
    'file'   => 'assets/music/Daniel Caesar & H.E.R. - Best Part, a Visual.mp3',
    'lyric'  => 'In a sea of people, my eyes will always search for you.',
    'note'   => 'Lagu ini selalu mengingatkanku padamu. Putar pelan-pelan, ya — biar waktu terasa berhenti sebentar.',
];
?>
<section class="page-heading">
    <p class="eyebrow">PRESS PLAY, TAKE A BREATH</p>
    <h1>Music for You <span class="heart-inline">♡</span></h1>
    <p class="lead">Ini adalah lagu yang sering aku putar dan yah kamu jugaa.</p>
    <div class="ornament" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
        </svg>
    </div>
</section>

<section class="music-stage">

    <div class="vinyl-stage">
        <div class="record" id="record">
            <span class="record-label" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
            </span>
        </div>

        <div class="tonearm" aria-hidden="true">
            <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <radialGradient id="tbase" cx="35%" cy="30%">
                        <stop offset="0%" stop-color="#f4c9d8"/>
                        <stop offset="60%" stop-color="#b8698a"/>
                        <stop offset="100%" stop-color="#7a3d52"/>
                    </radialGradient>
                    <linearGradient id="tarm" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0%" stop-color="#e3c3d1"/>
                        <stop offset="50%" stop-color="#a87a8a"/>
                        <stop offset="100%" stop-color="#8e5b6f"/>
                    </linearGradient>
                </defs>
                <circle cx="98" cy="22" r="14" fill="url(#tbase)"/>
                <circle cx="98" cy="22" r="14" fill="none" stroke="rgba(122,61,82,.3)" stroke-width="1"/>
                <circle cx="94" cy="18" r="4" fill="rgba(255,255,255,.4)"/>
                <line x1="90" y1="28" x2="20" y2="100" stroke="url(#tarm)" stroke-width="5" stroke-linecap="round"/>
                <rect x="6" y="92" width="26" height="12" rx="3" transform="rotate(-48 19 98)" fill="#8e5b6f" stroke="rgba(122,61,82,.4)" stroke-width="1"/>
                <rect x="10" y="95" width="12" height="4" rx="2" transform="rotate(-48 16 97)" fill="#c99aab" opacity=".7"/>
            </svg>
        </div>

        <div class="music-notes" id="musicNotes" aria-hidden="true"></div>
    </div>

    <div class="music-info">
        <p class="eyebrow">NOW PLAYING</p>
        <h2 class="song-title"><?= htmlspecialchars($song['title']) ?></h2>
        <p class="song-artist"><?= htmlspecialchars($song['artist']) ?></p>
    </div>

    <div class="visualizer" id="visualizer" aria-hidden="true"></div>

    <div class="music-controls">
        <audio id="audioPlayer" controls preload="none">
            <source src="<?= htmlspecialchars($song['file']) ?>" type="audio/mpeg">
            Browser kamu tidak mendukung pemutar audio.
        </audio>
    </div>

    <div class="lyric-card">
        <blockquote><?= htmlspecialchars($song['lyric']) ?></blockquote>
    </div>

    <p class="music-note"><em><?= htmlspecialchars($song['note']) ?></em></p>
    <p class="tiny">Gunakan lagu yang kamu miliki atau berhak kamu gunakan.</p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>