<?php
include 'config/koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$notif = "";

// Update progress usaha
if (isset($_POST['update_progress'])) {
    $progress_baru = mysqli_real_escape_string($conn, $_POST['progress_terkini']);
    mysqli_query($conn, "UPDATE ide_bisnis SET progress_terkini='$progress_baru' WHERE id=$id");
    $notif = "Dokumentasi perkembangan usaha berhasil diperbarui!";
}

// Kirim pengajuan tim / mitra
if (isset($_POST['kirim_minat'])) {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_pengaju']);
    $peran  = mysqli_real_escape_string($conn, $_POST['peran_pengaju']);
    $kontak = mysqli_real_escape_string($conn, $_POST['kontak']);
    $pesan  = mysqli_real_escape_string($conn, $_POST['pesan']);

    mysqli_query($conn, "INSERT INTO minat_mitra (id_ide, nama_pengaju, peran_pengaju, kontak, pesan)
                         VALUES ($id, '$nama', '$peran', '$kontak', '$pesan')");
    $notif = "Pengajuan kolaborasi berhasil dikirim ke tim pendiri!";
}

$ide = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM ide_bisnis WHERE id=$id"));
$list_minat = mysqli_query($conn, "SELECT * FROM minat_mitra WHERE id_ide=$id ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Startup | StartUp Campus</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav>
    <a href="index.php" class="logo">StartUp<span>Campus</span></a>
    <div class="nav-links">
        <a href="index.php">← Kembali ke Beranda</a>
        <a href="privasi.php">Kebijakan Privasi</a>
    </div>
</nav>

<div class="container">
    <?php if (!$ide) : ?>
        <div class="card">Data startup tidak ditemukan.</div>
    <?php else : ?>
        <?php if ($notif) : ?>
            <div class="box-info" style="border-left-color:#22c55e; color:#86efac; margin-bottom:20px;"><?= $notif; ?></div>
        <?php endif; ?>

        <div class="card" style="margin-bottom:25px;">
            <span class="badge"><?= htmlspecialchars($ide['kategori']); ?></span>
            <h2><?= htmlspecialchars($ide['nama_startup']); ?></h2>
            <div class="meta">Pendiri: <?= htmlspecialchars($ide['pendiri']); ?> (<?= htmlspecialchars($ide['kampus']); ?>) • WA Tim: <?= htmlspecialchars($ide['kontak_wa']); ?></div>
            <p><?= htmlspecialchars($ide['deskripsi']); ?></p>
            <div class="box-info"><strong>Kebutuhan Anggota Tim:</strong> <?= htmlspecialchars($ide['kebutuhan_tim']); ?></div>
            <div class="box-info"><strong>Log Perkembangan Usaha:</strong> <?= htmlspecialchars($ide['progress_terkini']); ?></div>
        </div>

        <div class="grid">
            <!-- Form Ajukan Kerja Sama / Gabung Tim -->
            <div class="card">
                <h3>Gabung Tim / Jadi Mitra Bisnis</h3><br>
                <form method="POST">
                    <div class="form-group">
                        <label>Nama Lengkap / Instansi</label>
                        <input type="text" name="nama_pengaju" required>
                    </div>
                    <div class="form-group">
                        <label>Peran Kolaborasi</label>
                        <select name="peran_pengaju">
                            <option value="Calon Anggota Tim">Calon Anggota Tim (Co-Founder/Staff)</option>
                            <option value="Mitra / Investor">Mitra Bisnis / Investor / Mentor</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Kontak (WhatsApp / Email)</label>
                        <input type="text" name="kontak" required>
                    </div>
                    <div class="form-group">
                        <label>Pesan / Keahlian / Bentuk Kerja Sama</label>
                        <textarea name="pesan" rows="3" required></textarea>
                    </div>
                    <button type="submit" name="kirim_minat" class="btn">Kirim Pengajuan</button>
                </form>
            </div>

            <!-- Form Update Perkembangan Usaha -->
            <div class="card">
                <h3>Dokumentasi Progres Usaha</h3><br>
                <form method="POST">
                    <div class="form-group">
                        <label>Catat Perkembangan Terbaru Startup</label>
                        <textarea name="progress_terkini" rows="4" required><?= htmlspecialchars($ide['progress_terkini']); ?></textarea>
                    </div>
                    <button type="submit" name="update_progress" class="btn">Simpan Progres</button>
                </form>

                <hr style="border-color: var(--border-glamour); margin: 25px 0;">
                <h4>Daftar Calon Tim & Mitra Masuk:</h4><br>
                <?php while ($m = mysqli_fetch_assoc($list_minat)) : ?>
                    <div class="box-info">
                        <strong><?= htmlspecialchars($m['nama_pengaju']); ?></strong> (<?= $m['peran_pengaju']; ?>)<br>
                        <small>Kontak: <?= htmlspecialchars($m['kontak']); ?></small><br>
                        <?= htmlspecialchars($m['pesan']); ?>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>