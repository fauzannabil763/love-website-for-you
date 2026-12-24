<?php
require __DIR__ . '/includes/auth.php';
$page_title = 'A Letter for You';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
    <p class="eyebrow">SOMETHING FROM MY HEART</p>
    <h1>A Letter for You <span>♡</span></h1>
    <p class="lead">Klik amplopnya untuk membuka surat kecil dariku.</p>
</section>
<div class="letter-wrap">
    <button class="envelope" id="openLetter" type="button" aria-label="Buka surat">
        <span class="envelope-heart">♡</span><span class="envelope-label">for you</span>
    </button>
    <article class="letter-paper" id="letterPaper" hidden>
        <p>Untuk kamu, orang yang berarti buat aku,</p>
        <p>Aku tahu mungkin ada sikap atau perkataanku yang membuat kamu kecewa dan marah. Aku tidak ingin mengecilkan perasaanmu atau memaksamu untuk langsung baik-baik saja, perihal atas kesalahan yang sudah bikin sakit hati kamu.</p>
        <p>Aku minta maaf. Aku ingin belajar memahami perasaanmu dengan lebih baik, mendengarkan tanpa membela diri, dan memperbaiki hal-hal yang memang perlu aku perbaiki.kemarin aku tau kesalahan yang sama dan yap aku gapunya pembelaan lagi karena itu yap kesalahan yaang aku buat tanpa sadar yang bikin sakit hati.</p>
        <p>Terima kasih sudah meluangkan waktu membaca surat ini. Kamu tidak harus membalas sekarang. Aku akan menghargai waktu dan ruang yang kamu butuhkan. Thank youu yaa LOVEE♡</p>
        <p class="signature">Dengan tulus,<br>aku ♡</p>
    </article>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
