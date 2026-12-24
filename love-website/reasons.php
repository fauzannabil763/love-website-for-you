<?php
require __DIR__ . '/includes/auth.php';
$page_title = 'Reasons I Love You';
require __DIR__ . '/includes/header.php';

$reasons = [
    'Cara kamu membuat hari biasa terasa lebih berarti.',
    'Cerita-cerita kecil yang kamu bagikan kepadaku.',
    'Caramu menjadi diri sendiri.',
    'Kenangan sederhana yang kita buat bersama.',
    'Karena aku masih ingin terus belajar menjadi lebih baik dalam hubungan ini.',
    'Karena bersamamu, aku merasa cukup — dan itu langka.'
];
$total = count($reasons);
?>
<section class="page-heading">
    <p class="eyebrow">A FEW THINGS I TREASURE</p>
    <h1>Reasons I Love You <span class="heart-inline">♡</span></h1>
    <p class="lead">Tekan setiap kartu untuk membaca pesannya.</p>
    <div class="ornament" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
        </svg>
    </div>
</section>

<section class="reasons-progress" id="reasonsProgress" data-total="<?= $total ?>" aria-live="polite">
    <div class="progress-head">
        <span class="progress-label">opened so far</span>
        <span class="progress-count"><strong id="progressCount">0</strong> <span>/ <?= $total ?></span></span>
    </div>
    <div class="progress-bar" id="progressBar" role="progressbar"
         aria-valuemin="0" aria-valuemax="<?= $total ?>" aria-valuenow="0">
        <div class="progress-fill" id="progressFill"></div>
    </div>
</section>

<section class="reason-grid">
    <?php foreach ($reasons as $i => $reason): ?>
    <button class="reason-card" type="button" aria-expanded="false">
        <span class="reason-number">
            <span class="reason-num-dot" aria-hidden="true"></span>
            reason · <?= sprintf('%02d', $i + 1) ?>
        </span>
        <span class="reason-front">
            <span class="reason-front-main">
                <svg class="reason-heart" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
                <span>A little reason</span>
            </span>
            <span class="reason-front-hint">
                tap to open
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14M13 6l6 6-6 6"/>
                </svg>
            </span>
        </span>
        <span class="reason-back"><?= htmlspecialchars($reason) ?></span>
    </button>
    <?php endforeach; ?>
</section>

<section class="next-step">
    <p class="tiny">masih ada satu hal lagi untukmu...</p>
    <a class="button" href="music.php">
        Dengar lagu kita
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M9 18V5l12-2v13"/>
            <circle cx="6" cy="18" r="3"/>
            <circle cx="18" cy="16" r="3"/>
        </svg>
    </a>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>