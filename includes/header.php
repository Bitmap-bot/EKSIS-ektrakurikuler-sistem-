<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark eksis-navbar sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
      <span class="brand-mark">EKSIS</span>
      <span>
        <strong>SMK CIBITUNG 1</strong>
        <small class="d-block brand-subtitle">Ekstrakurikuler</small>
      </span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Buka navigasi">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNavigation">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item"><a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage === 'ekstrakurikuler.php' || $currentPage === 'detail-eskul.php' || $currentPage === 'detail-ekskul.php' ? 'active' : '' ?>" href="ekstrakurikuler.php">Daftar Ekskul</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage === 'berita.php' || $currentPage === 'berita-detail.php' ? 'active' : '' ?>" href="berita.php">Berita</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage === 'galeri.php' ? 'active' : '' ?>" href="galeri.php">Galeri</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage === 'kontak.php' ? 'active' : '' ?>" href="kontak.php">Kontak</a></li>
      </ul>
    </div>
  </div>
</nav>