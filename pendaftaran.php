<?php
session_start();
require_once __DIR__ . '/config/koneksi.php';
// Siapkan daftar ekskul dan pilihan awal formulir
$selectedId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: '';
$daftarEkskul = $conn->query(
  "SELECT id, nama FROM ekstrakurikuler WHERE aktif = 1 ORDER BY nama ASC"
);
$errors = [];
$success = isset($_GET['sukses']);
$old = [
  'nama_lengkap' => '',
  'nis_nisn' => '',
  'kelas' => '',
  'id_ekskul' => $selectedId,
  'no_hp' => '',
  'alasan' => ''
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Form Pendaftaran | SMK Cibitung 1</title>
  <link href="asset/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>
<header class="page-header">
  <div class="container">
    <h1>Form Pendaftaran Ekstrakurikuler</h1>
  </div>
</header>
<main class="section-space">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <?php if ($success): ?>
          <div class="alert alert-success" role="alert">
            Pendaftaran berhasil dikirim. Data Anda telah tersimpan dan menunggu konfirmasi.
          </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['pendaftaran_errors'])): ?>
          <div class="alert alert-danger">
            <?php foreach ($_SESSION['pendaftaran_errors'] as $error): ?>
              <div><?= htmlspecialchars($error) ?></div>
            <?php endforeach; ?>
            <?php unset($_SESSION['pendaftaran_errors']); ?>
          </div>
        <?php endif; ?>
        <form class="form-card" action="proses/simpan-pendaftaran.php" method="post">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label" for="nama_lengkap">Nama Lengkap *</label>
              <input class="form-control" type="text" id="nama_lengkap" name="nama_lengkap" value="<?= htmlspecialchars($old['nama_lengkap']) ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="nis_nisn">NIS/NISN *</label>
              <input class="form-control" type="text" id="nis_nisn" name="nis_nisn" required>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="kelas">Kelas *</label>
              <input class="form-control" type="text" id="kelas" name="kelas" placeholder="Contoh: XI RPL 1" required>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="id_ekskul">Pilihan Ekstrakurikuler *</label>
              <select class="form-select" id="id_ekskul" name="id_ekskul" required>
                <option value="">-- Pilih ekstrakurikuler --</option>
                <?php if ($daftarEkskul): ?>
                  <?php while ($item = $daftarEkskul->fetch_assoc()): ?>
                    <?php
                    $selected = (string) $selectedId === (string) $item['id']
                      ? 'selected'
                      : '';
                    ?>
                    <option value="<?= (int) $item['id'] ?>" <?= $selected ?>>
                      <?= htmlspecialchars($item['nama']) ?>
                    </option>
                  <?php endwhile; ?>
                <?php endif; ?>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label" for="no_hp">Nomor HP/WA *</label>
              <input class="form-control" type="tel" id="no_hp" name="no_hp" maxlength="15" required>
            </div>
            <div class="col-12">
              <label class="form-label" for="alasan">Alasan Mengikuti Ekstrakurikuler *</label>
              <textarea class="form-control" id="alasan" name="alasan" rows="4" required></textarea>
            </div>
            <div class="col-12">
              <button class="btn btn-dark-custom w-100" type="submit">Kirim Pendaftaran</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="asset/js/jquery.js"></script>
    <script src="asset/js/bootstrap.bundle.min.js"></script>
</body>
</html>