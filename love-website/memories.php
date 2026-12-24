<?php
require __DIR__ . '/includes/auth.php';
$page_title = 'Our Memories';
require __DIR__ . '/includes/header.php';

$memories = [
    ['foto1.jpg',  'Our favorite moment',   'Ini adalah moment pertama kali kita bertemu.'],
    ['foto2.jpg',  'A day to remember',     'Foto PAP ini adalah foto pertama yang kirim ke aku.'],
    ['foto3.jpg',  'Just us',               'Ini foto kamu waktu pertama kali menerima paket di asrama yang mang paketya gabisa masuk.'],
    ['foto4.jpg',  'The first hello',       'Awal dari semuanya — hari yang nggak pernah aku lupa. Dan dari sini perjalanan semuanya baru dimulai'],
    ['foto5.jpg',  'Laughing together',     'Suara tawamu yang selalu berhasil bikin hariku lebih ringan.'],
    ['foto6.jpg',  'A quiet afternoon',     'Tidak ada yang istimewa, tapi justru itu yang bikin istimewa.'],
    ['foto7.jpg',  'Somewhere with you',    'Tempatnya istimewah dan ditemani oleh seseorang istemewah, jadi sangat IST.'],
    ['foto8.jpg',  'Little adventure',      'Dua orang, satu tujuan, banyak cerita di jalan.'],
    ['foto9.jpg',  'Us, again',             'Setiap foto dengan kamu selalu terasa seperti pulang.'],
    ['foto10.jpg', 'A moment to keep',      'Yang aku ingin ingat sampai tua.'],
    ['foto11.jpg', 'Just because',          'Karena hari itu kamu kelihatan bahagia, dan aku suka itu.'],
    ['foto12.jpg', 'To be continued...',    'Masih banyak momen yang ingin aku buat bersamamu.'],
];
?>
<section class="page-heading">
    <p class="eyebrow">LITTLE MOMENTS, BIG MEANING</p>
    <h1>Our Memories <span class="heart-inline">♡</span></h1>
    <p class="lead">Beberapa kenangan yang ingin aku simpan baik-baik.</p>
    <div class="ornament" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
        </svg>
    </div>
</section>

<section class="gallery">
    <?php foreach ($memories as $memory): ?>
    <article class="photo-card" data-caption="<?= htmlspecialchars($memory[1]) ?>">
        <div class="photo-media">
            <img src="assets/images/<?= htmlspecialchars($memory[0]) ?>"
                 alt="<?= htmlspecialchars($memory[1]) ?>"
                 loading="lazy"
                 onerror="this.style.display='none'; this.nextElementSibling.style.display='grid'; this.closest('.photo-card').classList.add('no-img');">
            <div class="image-placeholder">
                Tambahkan<br><strong><?= htmlspecialchars($memory[0]) ?></strong><br>di assets/images
            </div>
            <span class="photo-zoom" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m21 21-4.3-4.3M11 8v6M8 11h6"/>
                </svg>
            </span>
        </div>
        <div class="photo-caption">
            <h3><?= htmlspecialchars($memory[1]) ?></h3>
            <p><?= htmlspecialchars($memory[2]) ?></p>
        </div>
    </article>
    <?php endforeach; ?>
</section>

<section class="next-step">
    <p class="tiny">masih ada sesuatu untukmu...</p>
    <a class="button" href="letter.php">
        Baca suratku
        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
        </svg>
    </a>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>