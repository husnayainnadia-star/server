<?php
$page = 'contact';
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['name']) && !empty($_POST['message'])) {
    // Simulasi kirim pesan (bisa diganti dengan mail() atau simpan ke database)
    $success = true;
}
require 'partials/header.php';
?>

<section class="page">
    <h1>Hubungi Kami</h1>
    <p>Ada pertanyaan? Kirimkan pesan melalui formulir di bawah.</p>

    <?php if ($success): ?>
        <p class="alert">Terima kasih, <?= htmlspecialchars($_POST['name']) ?>! Pesan Anda sudah kami terima.</p>
    <?php endif; ?>

    <form method="post" class="form">
        <label for="name">Nama</label>
        <input type="text" id="name" name="name" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="message">Pesan</label>
        <textarea id="message" name="message" rows="5" required></textarea>

        <button type="submit" class="btn">Kirim Pesan</button>
    </form>
</section>

<?php require 'partials/footer.php'; ?>
