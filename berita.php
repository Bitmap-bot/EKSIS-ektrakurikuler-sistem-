<?php
require_once __DIR__ . '/config/koneksi.php';
$berita = $conn->query("SELECT * FROM berita ORDER BY tanggal DESC, id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Berita SMK Cibitung 1</title>
  <link href="asset/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>
<header class="page-header"><div class="container"><h1>Berita & Prestasi</h1></div></header>
<main class="section-space">
  <div class="container">
    <div class="row g-4">
      <?php if ($berita && $berita->num_rows): while ($item = $berita->fetch_assoc()):
        $foto = !empty($item['gambar']) ? htmlspecialchars($item['gambar']) : 'img/placeholder.jpg';
      ?>
        <div class="col-md-6 col-lg-4">
          <article class="news-card">
            <img src="<?= $foto ?>" alt="<?= htmlspecialchars($item['judul']) ?>" onerror="this.style.display='none'">
            <div class="news-card-body">
              <p class="news-date"><?= date('d M Y', strtotime($item['tanggal'])) ?></p>
              <h3><?= htmlspecialchars($item['judul']) ?></h3>
              <a href="berita-detail.php?id=<?= (int)$item['id'] ?>">Baca selengkapnya</a>
            </div>
          </article>
        </div>
      <?php endwhile; else: ?>
        <div class="col-12"><div class="empty-state">Belum ada berita yang diterbitkan.</div></div>
      <?php endif; ?>
    </div>
  </div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="asset/js/jquery.js"></script>
    <script src="asset/js/bootstrap.bundle.min.js"></script>
</body>
</html>