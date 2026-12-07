<?php
require_once __DIR__ . '/config/koneksi.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$ekskul = null;
if ($id) {
  $stmt = $conn->prepare("SELECT * FROM ekstrakurikuler WHERE id = ? AND aktif = 1");
  $stmt->bind_param('i', $id);
  $stmt->execute();
  $ekskul = $stmt->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $ekskul ? htmlspecialchars($ekskul['nama']) : 'Ekstrakurikuler' ?> | SMK Cibitung 1</title>
  <link href="asset/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>
<main class="section-space">
  <div class="container">
    <?php if ($ekskul): ?>
      <a href="ekstrakurikuler.php" class="text-decoration-none d-inline-block mb-3">&larr; Kembali ke daftar</a>
      <div class="row g-4">
        <div class="col-lg-7">
          <?php $foto = !empty($ekskul['foto']) ? htmlspecialchars($ekskul['foto']) : 'img/placeholder.jpg'; ?>
          <img class="detail-hero-img" src="<?= $foto ?>" alt="<?= htmlspecialchars($ekskul['nama']) ?>" onerror="this.style.display='none'">
        </div>
        <div class="col-lg-5">
          <span class="category-badge"><?= htmlspecialchars($ekskul['kategori']) ?></span>
          <h1 class="section-title mt-3"><?= htmlspecialchars($ekskul['nama']) ?></h1>
          <p><?= nl2br(htmlspecialchars($ekskul['deskripsi'] ?: 'Deskripsi belum tersedia.')) ?></p>
          <div class="content-card p-3 mb-3">
            <strong>Jadwal Latihan</strong>
            <p class="mb-0 mt-1"><?= htmlspecialchars($ekskul['jadwal'] ?: 'Jadwal menyusul') ?></p>
          </div>
          <div class="content-card p-3 mb-4">
            <strong>Pembina</strong>
            <p class="mb-0 mt-1"><?= htmlspecialchars($ekskul['nama_pembina'] ?: 'Belum ditentukan') ?></p>
          </div>
          <a class="btn btn-primary-custom w-100" href="pendaftaran.php?id=<?= (int)$ekskul['id'] ?>">Daftar Sekarang</a>
        </div>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <h2>Ekstrakurikuler tidak ditemukan</h2>
        <a class="btn btn-dark-custom mt-3" href="ekstrakurikuler.php">Lihat semua ekskul</a>
      </div>
    <?php endif; ?>
  </div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="asset/js/jquery.js"></script>
    <script src="asset/js/bootstrap.bundle.min.js"></script>
</body>
</html>