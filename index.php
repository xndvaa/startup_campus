<?php
include 'config/koneksi.php';

$pesan_sukses = "";
if (isset($_POST['submit_ide'])) {
    $nama_startup     = mysqli_real_escape_string($conn, $_POST['nama_startup']);
    $pendiri          = mysqli_real_escape_string($conn, $_POST['pendiri']);
    $kampus           = mysqli_real_escape_string($conn, $_POST['kampus']);
    $kategori         = mysqli_real_escape_string($conn, $_POST['kategori']);
    $deskripsi        = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $kebutuhan_tim    = mysqli_real_escape_string($conn, $_POST['kebutuhan_tim']);
    $progress_terkini = mysqli_real_escape_string($conn, $_POST['progress_terkini']);
    $kontak_wa        = mysqli_real_escape_string($conn, $_POST['kontak_wa']);

    $sql = "INSERT INTO ide_bisnis (nama_startup, pendiri, kampus, kategori, deskripsi, kebutuhan_tim, progress_terkini, kontak_wa)
            VALUES ('$nama_startup', '$pendiri', '$kampus', '$kategori', '$deskripsi', '$kebutuhan_tim', '$progress_terkini', '$kontak_wa')";
    if (mysqli_query($conn, $sql)) {
        $pesan_sukses = "Ide bisnis berhasil dipublikasikan ke katalog inkubasi!";
    }
}

$data_ide = mysqli_query($conn, "SELECT * FROM ide_bisnis ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StartUp Campus | Platform Inkubasi & Kolaborasi Mahasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav>
    <a href="index.php" class="logo">StartUp<span>Campus</span></a>
    <div class="nav-links">
        <a href="#showcase">Showcase Ide</a>
        <a href="#ajukan">Ajukan Ide</a>
        <a href="privasi.php">Kebijakan Privasi</a>
        <a href="https://wa.me/628157729475" target="_blank">Hubungi Admin</a>
    </div>
</nav>

<section class="hero">
    <h1>Inkubasi & Kolaborasi Kewirausahaan Mahasiswa</h1>
    <p>Wadah digital lintas perguruan tinggi untuk memamerkan ide bisnis, menemukan partner tim terbaik, mendokumentasikan progres usaha, dan terhubung dengan calon mitra strategis.</p>
    <a href="#ajukan" class="btn">+ Daftarkan Ide Bisnis</a>
    <a href="#showcase" class="btn btn-outline">Jelajahi Startup</a>
</section>

<div class="container" id="showcase">
    <h2 class="section-title">Showcase Ide Bisnis & Pencarian Tim</h2>
    <div class="grid">
        <?php while ($row = mysqli_fetch_assoc($data_ide)) : ?>
            <div class="card">
                <span class="badge"><?= htmlspecialchars($row['kategori']); ?></span>
                <h3><?= htmlspecialchars($row['nama_startup']); ?></h3>
                <div class="meta">Oleh <strong><?= htmlspecialchars($row['pendiri']); ?></strong> • <?= htmlspecialchars($row['kampus']); ?></div>
                <p><?= htmlspecialchars($row['deskripsi']); ?></p>
                
                <div class="box-info">
                    <strong>Kebutuhan Tim:</strong> <?= htmlspecialchars($row['kebutuhan_tim']); ?>
                </div>
                <div class="box-info">
                    <strong>Progres Usaha:</strong> <?= htmlspecialchars($row['progress_terkini']); ?>
                </div>
                
                <br>
                <a href="detail.php?id=<?= $row['id']; ?>" class="btn">Kolaborasi / Ajukan Mitra</a>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<div class="container" id="ajukan">
    <h2 class="section-title">Publikasikan Ide & Cari Partner Tim</h2>
    <div class="card form-box">
        <?php if ($pesan_sukses) : ?>
            <div class="box-info" style="border-left-color: #22c55e; color: #86efac;"><?= $pesan_sukses; ?></div>
        <?php endif; ?>

        <form method="POST" action="#ajukan">
            <div class="form-group">
                <label>Nama Ide / Startup</label>
                <input type="text" name="nama_startup" required placeholder="Contoh: KopiLokal Hub">
            </div>
            <div class="form-group">
                <label>Nama Ketua / Pendiri</label>
                <input type="text" name="pendiri" required placeholder="Nama lengkap mahasiswa">
            </div>
            <div class="form-group">
                <label>Asal Perguruan Tinggi</label>
                <input type="text" name="kampus" required placeholder="Contoh: UIN Salatiga">
            </div>
            <div class="form-group">
                <label>Kategori Bisnis</label>
                <select name="kategori">
                    <option value="Teknologi & Aplikasi">Teknologi & Aplikasi</option>
                    <option value="Kuliner & F&B">Kuliner & F&B</option>
                    <option value="EduTech & Komunitas">EduTech & Komunitas</option>
                    <option value="Ekonomi Kreatif">Ekonomi Kreatif</option>
                    <option value="Green Business">Green Business</option>
                </select>
            </div>
            <div class="form-group">
                <label>Deskripsi Masalah & Solusi Bisnis</label>
                <textarea name="deskripsi" rows="3" required placeholder="Jelaskan masalah yang diselesaikan dan solusi bisnismu..."></textarea>
            </div>
            <div class="form-group">
                <label>Partner / Anggota Tim yang Dicari</label>
                <input type="text" name="kebutuhan_tim" required placeholder="Contoh: Dicari Programmer Web & Spesialis Pemasaran">
            </div>
            <div class="form-group">
                <label>Dokumentasi Perkembangan Usaha Saat Ini</label>
                <input type="text" name="progress_terkini" required placeholder="Contoh: Tahap riset pasar & pembuatan prototipe">
            </div>
            <div class="form-group">
                <label>Nomor WhatsApp Ketua Tim</label>
                <input type="text" name="kontak_wa" required placeholder="08xxxxxxxxxx">
            </div>
            <button type="submit" name="submit_ide" class="btn">Publikasikan ke Inkubator</button>
        </form>
    </div>
</div>

<footer>
    <div class="footer-grid">
        <div>
            <strong style="color:#fff;">StartUp Campus</strong><br>
            Platform Inkubasi dan Kolaborasi Kewirausahaan Mahasiswa.
        </div>
        <div>
            <strong>Kontak Resmi:</strong><br>
            WhatsApp: <a href="https://wa.me/628157729475" target="_blank">0815-7729-475</a><br>
            Email: <a href="mailto:startupcampus@gmail.com">startupcampus@gmail.com</a>
        </div>
        <div>
            <strong>Legal & Informasi:</strong><br>
            <a href="privasi.php">Kebijakan Privasi & Syarat Layanan</a>
        </div>
    </div>
</footer>

</body>
</html>