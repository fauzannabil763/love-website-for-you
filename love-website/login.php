<?php
session_start();
require __DIR__ . '/config/password.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = $_POST['code'] ?? '';
    if (password_verify($code, $secret_code_hash)) {
        session_regenerate_id(true);
        $_SESSION['login'] = true;
        header('Location: home.php');
        exit;
    }
    $error = 'Hmm, kode kamu belum tepat. Coba ingat-ingat lagi ya ♡';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secret Code ♡</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-card">
        <div class="big-heart">♡</div>
        <p class="eyebrow">A PRIVATE LITTLE WEBSITE</p>
        <h1>A little place<br>made just for you.</h1>
        <p class="muted">Masukkan kode rahasia kita untuk membuka halaman ini.</p>
        <form method="post" class="login-form">
            <input type="password" name="code" placeholder="Secret code..." required autofocus>
            <button class="button" type="submit">Open My Heart ♡</button>
        </form>
        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <p class="tiny">psst... this place is only for you</p>
    </div>
</body>
</html>
