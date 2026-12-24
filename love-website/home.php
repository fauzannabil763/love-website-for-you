<?php
require __DIR__ . '/includes/auth.php';
$page_title = 'Welcome';
require __DIR__ . '/includes/header.php';

// ⚙️ Set tanggal jadian kalian (format YYYY-MM-DD), contoh: '2024-02-14'.
// Biarkan null untuk menyembunyikan badge "days together".
$anniversary = null;
$daysTogether = null;
if ($anniversary) {
    try {
        $start = new DateTime($anniversary);
        $today = new DateTime('today');
        if ($start <= $today) {
            $daysTogether = (int) $start->diff($today)->days;
        }
    } catch (Exception $e) { /* abaikan */ }
}
?>
<section class="hero">
    <?php if ($daysTogether !== null): ?>
    <div class="days-badge" id="daysBadge" data-anniversary="<?= htmlspecialchars($anniversary) ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="4" width="18" height="18" rx="2"/>
            <path d="M16 2v4M8 2v4M3 10h18"/>
        </svg>
        <span><strong id="daysCount"><?= $daysTogether ?></strong> days together</span>
    </div>
    <?php endif; ?>

    <p class="eyebrow">HEY, MY FAVORITE PERSON</p>
    <h1>Hi, Syifa Alifa Bilbinaaa. <span class="heart-inline">♡</span></h1>
    <p class="lead">Aku membuat tempat kecil ini khusus untuk kamu. Tidak harus buru-buru membacanya, ya.</p>
    <a class="button" href="memories.php">
        Let's start our little story
        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
        </svg>
    </a>
    <div class="hero-note">one page at a time, with all my heart</div>
</section>

<section class="intro-grid">
    <a class="mini-card" href="memories.php">
        <span class="mini-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                <circle cx="12" cy="13" r="4"/>
            </svg>
        </span>
        <h3>Our memories</h3>
        <p>Potongan cerita yang selalu ingin aku simpan.</p>
        <span class="mini-cta">lihat kenangan
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14M13 6l6 6-6 6"/>
            </svg>
        </span>
    </a>

    <a class="mini-card" href="letter.php">
        <span class="mini-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="2" y="4" width="20" height="16" rx="2"/>
                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
            </svg>
        </span>
        <h3>A letter for you</h3>
        <p>Ada beberapa hal yang ingin aku sampaikan.</p>
        <span class="mini-cta">buka surat
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14M13 6l6 6-6 6"/>
            </svg>
        </span>
    </a>

    <a class="mini-card" href="music.php">
        <span class="mini-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M9 18V5l12-2v13"/>
                <circle cx="6" cy="18" r="3"/>
                <circle cx="18" cy="16" r="3"/>
            </svg>
        </span>
        <h3>Our little soundtrack</h3>
        <p>Sebuah lagu untuk menemani kamu membaca.</p>
        <span class="mini-cta">putar lagu
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14M13 6l6 6-6 6"/>
            </svg>
        </span>
    </a>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>