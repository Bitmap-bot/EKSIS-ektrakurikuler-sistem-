<?php
session_start();

// Pastikan hanya admin yang sudah login bisa membuka halaman ini.
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
  header('Location: login.php');
  exit;
}
require_once __DIR__ . '/../config/koneksi.php';

// Jalankan aksi admin ketika formulir dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['ubah_status'])) {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
    $status = $_POST['status'] ?? '';
    if ($id && in_array($status, ['Menunggu', 'Diterima', 'Ditolak'], true)) {
      $stmt = $conn->prepare("UPDATE pendaftaran SET status = ? WHERE id = ?");
      $stmt->bind_param('si', $status, $id);
      $stmt->execute();
    }
  }
  if (isset($_POST['hapus'])) {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
    if ($id) {
      $stmt = $conn->prepare("DELETE FROM pendaftaran WHERE id = ?");
      $stmt->bind_param('i', $id);
      $stmt->execute();
    }
  }
  header('Location: pendaftaran.php');
  exit;
}

// Ambil data pendaftaran 
$search = trim($_GET['q'] ?? '');
if ($search !== '') {
  $like = '%' . $search . '%';
  $stmt = $conn->prepare(
    "SELECT p.*, e.nama AS nama_ekskul
     FROM pendaftaran p
     JOIN ekstrakurikuler e ON e.id = p.id_ekskul
     WHERE p.nama_lengkap LIKE ? OR p.kelas LIKE ? OR e.nama LIKE ?
     ORDER BY p.tanggal_daftar DESC"
  );
  $stmt->bind_param('sss', $like, $like, $like);
  $stmt->execute();
  $pendaftaran = $stmt->get_result();
} else {
  $pendaftaran = $conn->query(
    "SELECT p.*, e.nama AS nama_ekskul
     FROM pendaftaran p
     JOIN ekstrakurikuler e ON e.id = p.id_ekskul
     ORDER BY p.tanggal_daftar DESC"
  );
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Pendaftaran | Admin</title>
  <link href="../asset/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="admin-wrap">
<div class="container-fluid">
  <div class="row">
    <aside class="col-md-3 col-lg-2 admin-sidebar">
      <h2 class="fs-5 mb-4">Admin EKSIS</h2>
      <a href="pendaftaran.php">Data Pendaftaran</a>
      <a href="logout.php" class="mt-3">Keluar</a>
    </aside>
    <main class="col-md-9 col-lg-10 p-4">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h1 class="section-title fs-3 mb-0">Data Pendaftaran</h1>
        <form class="d-flex" method="get">
          <input class="form-control me-2" type="search" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Cari nama, kelas, ekskul">
          <button class="btn btn-dark-custom" type="submit">Cari</button>
        </form>
      </div>
      <div class="content-card p-3 overflow-auto">
        <table class="table align-middle mb-0">
          <thead>
            <tr>
              <th>Nama</th><th>NIS/NISN</th><th>Kelas</th><th>Ekstrakurikuler</th>
              <th>No. HP</th><th>Tanggal</th><th>Status</th><th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($pendaftaran && $pendaftaran->num_rows > 0): ?>
            <?php while ($row = $pendaftaran->fetch_assoc()): ?>
            <?php
            $warnaStatus = 'warning';

            if ($row['status'] === 'Diterima') {
              $warnaStatus = 'success';
            } elseif ($row['status'] === 'Ditolak') {
              $warnaStatus = 'danger';
            }
            ?>

            <tr>
              <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
              <td><?= htmlspecialchars($row['nis_nisn']) ?></td>
              <td><?= htmlspecialchars($row['kelas']) ?></td>
              <td><?= htmlspecialchars($row['nama_ekskul']) ?></td>
              <td><?= htmlspecialchars($row['no_hp']) ?></td>
              <td><?= date('d/m/Y H:i', strtotime($row['tanggal_daftar'])) ?></td>
              <td><span class="badge text-bg-<?= $warnaStatus ?>"><?= htmlspecialchars($row['status']) ?></span></td>
              <td class="text-nowrap">
                <form method="post" class="d-inline">
                  <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                  <select name="status" class="form-select form-select-sm d-inline w-auto" aria-label="Status pendaftaran">
                    <?php foreach (['Menunggu','Diterima','Ditolak'] as $status): ?>
                      <option value="<?= $status ?>" <?= $row['status'] === $status ? 'selected' : '' ?>><?= $status ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button class="btn btn-sm btn-primary" type="submit" name="ubah_status">Simpan</button>
                </form>
                <form method="post" class="d-inline" onsubmit="return confirm('Hapus data pendaftaran ini?')">
                  <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                  <button class="btn btn-sm btn-danger" type="submit" name="hapus">Hapus</button>
                </form>
              </td>
              
            </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="8" class="text-center py-5 text-secondary">Belum ada data pendaftaran.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </main>
  </div>
</div>
    <script src="../asset/js/jquery.js"></script>
    <script src="../asset/js/bootstrap.bundle.min.js"></script>
</body>
</html>
