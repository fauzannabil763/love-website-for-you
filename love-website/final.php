<?php
require __DIR__ . '/includes/auth.php';
$page_title = 'One Last Thing';
require __DIR__ . '/includes/header.php';
?>
<section class="hero final-hero">
    <p class="eyebrow">BEFORE YOU GO</p>
    <h1>One more thing... <span class="heart-inline">♡</span></h1>
    <p class="lead">Aku tidak berharap satu website bisa menyelesaikan semuanya. Aku hanya ingin kamu tahu bahwa perasaanmu penting, dan aku bersedia mendengarkan ketika kamu siap.</p>

    <div class="final-heart" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
        </svg>
    </div>

    <p class="lead">Terima kasih sudah menjadi bagian dari cerita hidupku. Take your time, okay?</p>

    <div class="final-cta-row">
        <a class="button" href="home.php">
            Read it again
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/>
                <path d="M21 3v5h-5"/>
                <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/>
                <path d="M3 21v-5h5"/>
            </svg>
        </a>
        <a class="text-link" href="memories.php">revisit our memories</a>
    </div>

    <div class="hero-note">made with all my heart, for you</div>
</section>

<section class="final-journey">
    <p class="eyebrow" style="text-align:center;margin:0 0 22px">the journey we made</p>
    <div class="journey-grid">
        <a href="memories.php" class="journey-card">
            <span class="journey-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                    <circle cx="12" cy="13" r="4"/>
                </svg>
            </span>
            <span class="journey-title">Memories</span>
            <span class="journey-meta">little moments</span>
        </a>

        <a href="letter.php" class="journey-card">
            <span class="journey-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                     stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="4" width="20" height="16" rx="2"/>
                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                </svg>
            </span>
            <span class="journey-title">A Letter</span>
            <span class="journey-meta">words for you</span>
        </a>

        <a href="reasons.php" class="journey-card">
            <span class="journey-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
            </span>
            <span class="journey-title">Reasons</span>
            <span class="journey-meta">why I love you</span>
        </a>

        <a href="music.php" class="journey-card">
            <span class="journey-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 18V5l12-2v13"/>
                    <circle cx="6" cy="18" r="3"/>
                    <circle cx="18" cy="16" r="3"/>
                </svg>
            </span>
            <span class="journey-title">Music</span>
            <span class="journey-meta">our soundtrack</span>
        </a>
    </div>
</section>

<section class="final-sign">
    <div class="ornament" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
        </svg>
    </div>
    <p class="sign-closing">with all my heart,</p>
    <p class="sign-name">— your person</p>
    <p class="sign-date"><?= date('j F Y') ?></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>