<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Info Baru</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="card">
        <h1>Halaman Info Baru</h1>
        <p>Daftar pengumuman di bawah ini diambil langsung dari database:</p>

        <ul style="margin-bottom: 24px; padding-left: 20px; color: #334155;">
            <?php foreach ($daftarInfo as $item) : ?>
                <li style="margin-bottom: 8px;"><?= $item['judul']; ?></li>
            <?php endforeach; ?>
        </ul>

        <a href="?url=info-baru-detail" class="btn">Baca Detail Info &rarr;</a>
        <br><br>
        <a href="?url=home" class="btn btn-secondary">&larr; Kembali ke Homepage</a>
    </div>
</body>
</html>