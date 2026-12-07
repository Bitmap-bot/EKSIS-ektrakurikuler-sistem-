<?php
require_once __DIR__ . '/config/koneksi.php';


$ekskulCount = $conn->query(
    "SELECT COUNT(*) AS total FROM ekstrakurikuler WHERE aktif = 1"
)->fetch_assoc()['total'] ?? 0;

$pendaftaranCount = $conn->query(
    "SELECT COUNT(*) AS total FROM pendaftaran"
)->fetch_assoc()['total'] ?? 0;

$berita = $conn->query(
    "SELECT * FROM berita ORDER BY tanggal DESC, id DESC LIMIT 3"
);

$ekskul = $conn->query(
    "SELECT * FROM ekstrakurikuler WHERE aktif = 1 ORDER BY nama ASC LIMIT 3"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> EKSIS</title>
    <link rel="stylesheet" href="asset/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <main>
        <!--pembuka halaman -->
        <section class="hero">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <p class="section-kicker text-warning">Wadah Kreativitas & Prestasi</p>
                        <h1>Kembangkan Talenta Bersama Ekstrakurikuler</h1>
                        <p class="mt-3">
                            Temukan kegiatan yang sesuai dengan minatmu, kenali pembina dan jadwal latihan,
                            lalu daftar secara online.
                        </p>
                        <a class="btn btn-primary-custom" href="ekstrakurikuler.php">
                            Lihat Daftar Ekstrakurikuler
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistik dan daftar eskul -->
        <section class="section-space">
            <div class="container">
                <div class="row g-3 mb-5">
                    <div class="col-6 col-md-3">
                        <div class="stat-card">
                            <strong><?= (int) $ekskulCount ?></strong>
                            <span>Ekstrakurikuler</span>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="stat-card">
                            <strong><?= (int) $pendaftaranCount ?></strong>
                            <span>Pendaftar</span>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-end mb-4">
                    <div>
                        <p class="section-kicker mb-1">Pilihanmu</p>
                        <h2 class="section-title mb-0">Ekstrakurikuler Unggulan</h2>
                    </div>
                    <a class="btn btn-outline-primary d-none d-md-inline" href="ekstrakurikuler.php">
                        Lihat Semua
                    </a>
                </div>

                <div class="row g-4">
                    <?php if ($ekskul && $ekskul->num_rows > 0): ?>
                        <?php while ($ekskulItem = $ekskul->fetch_assoc()): ?>
                            <?php
                            $fotoEkskul = !empty($ekskulItem['foto'])
                                ? htmlspecialchars($ekskulItem['foto'])
                                : 'img/placeholder.jpg';
                            ?>
                            <div class="col-md-4">
                                <article class="card-exskul">
                                    <img
                                        class="card-exskul-img"
                                        src="<?= $fotoEkskul ?>"
                                        alt="<?= htmlspecialchars($ekskulItem['nama']) ?>"
                                        onerror="this.style.display='none'"
                                    >
                                    <div class="card-exskul-body">
                                        <span class="category-badge">
                                            <?= htmlspecialchars($ekskulItem['kategori']) ?>
                                        </span>
                                        <h3><?= htmlspecialchars($ekskulItem['nama']) ?></h3>
                                        <p class="schedule mb-3">
                                            <?= htmlspecialchars($ekskulItem['jadwal'] ?: 'Jadwal menyusul') ?>
                                        </p>
                                        <a
                                            class="btn btn-dark-custom w-100"
                                            href="detail-eskul.php?id=<?= (int) $ekskulItem['id'] ?>"
                                        >
                                            Lihat Detail
                                        </a>
                                    </div>
                                </article>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="empty-state">Belum ada ekstrakurikuler yang tersedia.</div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- Daftar berita terbaru -->
        <section class="section-space section-alt">
            <div class="container">
                <p class="section-kicker mb-1">Informasi Terbaru</p>
                <h2 class="section-title mb-4">Berita & Kegiatan</h2>

                <div class="row g-4">
                    <?php if ($berita && $berita->num_rows > 0): ?>
                        <?php while ($beritaItem = $berita->fetch_assoc()): ?>
                            <?php
                            $fotoBerita = !empty($beritaItem['gambar'])
                                ? htmlspecialchars($beritaItem['gambar'])
                                : 'img/placeholder.jpg';
                            ?>
                            <div class="col-md-4">
                                <article class="news-card">
                                    <img
                                        src="<?= $fotoBerita ?>"
                                        alt="<?= htmlspecialchars($beritaItem['judul']) ?>"
                                        onerror="this.style.display='none'"
                                    >
                                    <div class="news-card-body">
                                        <p class="news-date">
                                            <?= date('d M Y', strtotime($beritaItem['tanggal'])) ?>
                                        </p>
                                        <h3><?= htmlspecialchars($beritaItem['judul']) ?></h3>
                                        <a href="berita-detail.php?id=<?= (int) $beritaItem['id'] ?>">
                                            Baca selengkapnya
                                        </a>
                                    </div>
                                </article>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="empty-state">Belum ada berita.</div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>

    <script src="asset/js/jquery.js"></script>
    <script src="asset/js/bootstrap.bundle.min.js"></script>
</body>
</html>
