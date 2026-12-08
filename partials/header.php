<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= ucfirst($page) ?> — Website Kami</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar">
    <a href="index.php" class="logo">WebsiteKu</a>
    <div class="nav-links">
        <a href="index.php" <?= $page === 'home' ? 'class="active"' : '' ?>>Beranda</a>
        <a href="about.php" <?= $page === 'about' ? 'class="active"' : '' ?>>Tentang</a>
        <a href="contact.php" <?= $page === 'contact' ? 'class="active"' : '' ?>>Kontak</a>
    </div>
</nav>
<main>
