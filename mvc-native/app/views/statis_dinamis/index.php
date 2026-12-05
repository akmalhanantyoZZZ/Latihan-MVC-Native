<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Statis VS Halaman Dinamis</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="card">
        <h1>Halaman Statis VS Halaman Dinamis</h1>
        <p>Berikut perbandingan alur perjalanan kode berdasarkan analogi kafe di proyek MVC Native ini:</p>

        <h3>1. Web Statis "Info Baru" (Tanpa Database)</h3>
        <p>
            <code>public/index.php</code> (Kasir) &rarr; 
            <code>app/controllers/InfoBaruController.php</code> (Barista) &rarr; 
            <code>app/views/info_baru/index.php</code> (Gelas saji) &rarr; 
            [<code>public/index.php</code> (Kasir - laporan ke kasir jika menambah halaman atau alamat URL baru)]
        </p>

        <h3>2. Web Dinamis "Info Baru" (Dengan Database)</h3>
        <p>
            <code>public/index.php</code> (Kasir) &rarr; 
            <code>app/controllers/InfoBaruController.php</code> (Barista) &rarr; 
            <code>app/models/InfoBaru.php</code> (Petugas gudang) &rarr; 
            <code>config/database.php</code> (Kunci gudang yang akan digunakan oleh petugas gudang) &rarr; 
            <code>app/controllers/InfoBaruController.php</code> (Barista) &rarr; 
            <code>app/views/info_baru/index.php</code> (Gelas saji) &rarr; 
            [<code>public/index.php</code> (Kasir - laporan ke kasir jika menambah halaman atau alamat URL baru)]
        </p>

        <br>
        <a href="?url=home" class="btn btn-secondary">&larr; Kembali ke Homepage</a>
    </div>
</body>
</html>