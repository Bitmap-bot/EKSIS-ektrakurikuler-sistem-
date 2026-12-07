<?php
require_once __DIR__ . '/config/koneksi.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$berita = null;
if ($id) {
  $stmt = $conn->prepare("SELECT * FROM berita WHERE id = ?");
  $stmt->bind_param('i', $id);
  $stmt->execute();
  $berita = $stmt->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $berita ? htmlspecialchars($berita['judul']) : 'Berita' ?> | SMK Cibitung 1</title>
  <link rel="stylesheet" href="asset/css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>
<main class="section-space">
  <div class="container">
    <?php if ($berita): ?>
      <article class="col-lg-8 mx-auto content-card p-4 p-md-5">
        <p class="news-date"><?= date('d M Y', strtotime($berita['tanggal'])) ?></p>
        <h1 class="section-title"><?= htmlspecialchars($berita['judul']) ?></h1>
        <?php if (!empty($berita['gambar'])): ?>
          <img class="detail-hero-img mb-4" src="<?= htmlspecialchars($berita['gambar']) ?>" alt="<?= htmlspecialchars($berita['judul']) ?>" onerror="this.style.display='none'">
        <?php endif; ?>
        <div><?= nl2br(htmlspecialchars($berita['isi'] ?: 'Isi berita belum tersedia.')) ?></div>
      </article>
    <?php else: ?>
      <div class="empty-state"><h2>Berita tidak ditemukan</h2><a class="btn btn-dark-custom mt-3" href="berita.php">Kembali</a></div>
    <?php endif; ?>
  </div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="asset/js/jquery.js"></script>
    <script src="asset/js/bootstrap.bundle.min.js"></script>
</body>
</html>
