<?php
$page_title = $page_title ?? 'A Little Place for You';

// Deteksi halaman aktif dari nama file
$current = basename($_SERVER['PHP_SELF'] ?? '');

$nav_items = [
    'home.php'      => 'Home',
    'memories.php'  => 'Memories',
    'letter.php'    => 'Letter',
    'reasons.php'   => 'Reasons',
    'music.php'     => 'Music',
    'final.php'     => 'For You',
];

$is_active = function (string $file) use ($current): bool {
    return $current === $file;
};
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f9e5ec">
    <title><?= htmlspecialchars($page_title) ?> ♡</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>

<div class="floating-hearts" aria-hidden="true">
    <span>♡</span><span>♥</span><span>♡</span><span>♥</span><span>♡</span>
</div>

<header class="site-header">
    <a class="brand" href="home.php">
        a little place for you <span>♡</span>
    </a>

    <nav class="nav" aria-label="Main navigation">
        <?php foreach ($nav_items as $file => $label): ?>
            <a href="<?= htmlspecialchars($file) ?>"
               class="<?= $is_active($file) ? 'is-active' : '' ?>"
               <?php if ($is_active($file)): ?>aria-current="page"<?php endif; ?>>
                <?= htmlspecialchars($label) ?>
            </a>
        <?php endforeach; ?>
    </nav>
</header>

<main class="container" id="main">