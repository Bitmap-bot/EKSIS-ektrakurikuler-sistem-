<?php
require_once __DIR__ . '/config/koneksi.php';
$kategoriFilter = trim($_GET['kategori'] ?? '');

if ($kategoriFilter !== '') {
  $stmt = $conn->prepare("SELECT * FROM ekstrakurikuler WHERE aktif = 1 AND kategori = ? ORDER BY nama ASC");
  $stmt->bind_param('s', $kategoriFilter);
  $stmt->execute();
  $ekskul = $stmt->get_result();
} else {
  $ekskul = $conn->query("SELECT * FROM ekstrakurikuler WHERE aktif = 1 ORDER BY nama ASC");
}
$kategoriList = $conn->query("SELECT DISTINCT kategori FROM ekstrakurikuler WHERE aktif = 1 ORDER BY kategori ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Ekstrakurikuler | SMK Cibitung 1</title>
  <link href="asset/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>
<header class="page-header"><div class="container"><h1>Daftar Ekstrakurikuler</h1></div></header>
<main class="section-space">
  <div class="container">
    <div class="filter-wrap mb-4">
      <a class="filter-btn text-decoration-none <?= $kategoriFilter === '' ? 'active' : '' ?>" href="ekstrakurikuler.php">Semua</a>
      <?php if ($kategoriList): while ($kategori = $kategoriList->fetch_assoc()):
        $namaKategori = $kategori['kategori'];
      ?>
        <a class="filter-btn text-decoration-none <?= $kategoriFilter === $namaKategori ? 'active' : '' ?>" href="ekstrakurikuler.php?kategori=<?= urlencode($namaKategori) ?>"><?= htmlspecialchars($namaKategori) ?></a>
      <?php endwhile; endif; ?>
    </div>
    <div class="row g-4">
      <?php if ($ekskul && $ekskul->num_rows): while ($item = $ekskul->fetch_assoc()):
        $foto = !empty($item['foto']) ? htmlspecialchars($item['foto']) : 'img/placeholder.jpg';
      ?>
        <div class="col-sm-6 col-lg-4">
          <article class="card-exskul">
            <img class="card-exskul-img" src="<?= $foto ?>" alt="<?= htmlspecialchars($item['nama']) ?>" onerror="this.style.display='none'">
            <div class="card-exskul-body">
              <span class="category-badge"><?= htmlspecialchars($item['kategori']) ?></span>
              <h3><?= htmlspecialchars($item['nama']) ?></h3>
              <p class="schedule mb-3"><?= htmlspecialchars($item['jadwal'] ?: 'Jadwal menyusul') ?></p>
              <a class="btn btn-dark-custom w-100" href="detail-eskul.php?id=<?= (int)$item['id'] ?>">Lihat Detail</a>
            </div>
          </article>
        </div>
      <?php endwhile; else: ?>
        <div class="col-12"><div class="empty-state">Tidak ada ekstrakurikuler pada kategori ini.</div></div>
      <?php endif; ?>
    </div>
  </div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="asset/js/jquery.js"></script>
    <script src="asset/js/bootstrap.bundle.min.js"></script>
</body>
</html>