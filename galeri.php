<?php
require_once __DIR__ . '/config/koneksi.php';
$galeri = $conn->query("SELECT * FROM galeri ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Galeri SMK Cibitung 1  </title>
  <link href="asset/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>
<header class="page-header"><div class="container"><h1>Galeri Kegiatan</h1></div></header>
<main class="section-space">
  <div class="container">
    <div class="row g-4">
      <?php if ($galeri && $galeri->num_rows): while ($foto = $galeri->fetch_assoc()):
        $path = htmlspecialchars($foto['gambar']);
      ?>
        <div class="col-6 col-md-4">
          <img class="gallery-item" src="<?= $path ?>" alt="<?= htmlspecialchars($foto['judul'] ?: 'Foto kegiatan') ?>" onerror="this.style.display='none'">
        </div>
      <?php endwhile; else: ?>
        <div class="col-12"><div class="empty-state">Belum ada foto galeri.</div></div>
      <?php endif; ?>
    </div>
  </div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="asset/js/jquery.js"></script>
    <script src="asset/js/bootstrap.bundle.min.js"></script>
</body>
</html>