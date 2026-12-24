</main>

<footer class="site-footer">
    <div class="footer-note">
        made with ♡, just for you
        <?php if (!empty($_SESSION)): ?>
        <form class="logout-form" method="post" action="logout.php" style="display:inline">
            <button class="text-button" type="submit">logout</button>
        </form>
        <?php endif; ?>
    </div>
</footer>

<?php
// Tampilkan mini player di semua halaman KECUALI music.php
$isMusicPage = basename($_SERVER['PHP_SELF'] ?? '') === 'music.php';
?>
<?php if (!$isMusicPage): ?>
<div class="mini-player" id="miniPlayer" hidden role="region" aria-label="Mini music player">
    <audio id="globalAudio" preload="metadata"></audio>
    <button class="mini-toggle" id="miniToggle" type="button" aria-label="Play / pause">
        <svg class="icon-play" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M8 5v14l11-7z"/>
        </svg>
        <svg class="icon-pause" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M6 5h4v14H6zM14 5h4v14h-4z"/>
        </svg>
    </button>
    <div class="mini-info">
        <p class="mini-title" id="miniTitle">Our little soundtrack</p>
        <div class="mini-progress">
            <div class="mini-fill" id="miniFill"></div>
        </div>
    </div>
    <button class="mini-close" id="miniClose" type="button" aria-label="Stop music">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M18 6L6 18M6 6l12 12"/>
        </svg>
    </button>
</div>
<?php endif; ?>

<script src="assets/js/script.js"></script>
</body>
</html>