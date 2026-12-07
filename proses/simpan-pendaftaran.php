<?php
session_start();

// menerima data yang dikirim dari formulir
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: ../pendaftaran.php');
  exit;
}

require_once __DIR__ . '/../config/koneksi.php';

// Ambil data yang dikirim dari formulir
$namaLengkap = trim($_POST['nama_lengkap'] ?? '');
$nisNisn = trim($_POST['nis_nisn'] ?? '');
$kelas = trim($_POST['kelas'] ?? '');
$idEkskul = filter_var($_POST['id_ekskul'] ?? '', FILTER_VALIDATE_INT);
$nomorHp = trim($_POST['no_hp'] ?? '');
$alasan = trim($_POST['alasan'] ?? '');
$errors = [];

// cek kolom yagn wajib apa sudah di isi satu per satu
if ($namaLengkap === '') {
  $errors[] = 'Nama lengkap wajib diisi.';
}

if ($nisNisn === '') {
  $errors[] = 'NIS/NISN wajib diisi.';
}

if ($kelas === '') {
  $errors[] = 'Kelas wajib diisi.';
}

if (!$idEkskul) {
  $errors[] = 'Pilihan ekstrakurikuler wajib diisi.';
}

if ($nomorHp === '') {
  $errors[] = 'Nomor HP/WA wajib diisi.';
}

if ($alasan === '') {
  $errors[] = 'Alasan mengikuti ekstrakurikuler wajib diisi.';
}

// untuk mengecek eskul itu aktif dan ada
if (!$errors) {
  $cekEkskul = $conn->prepare(
    "SELECT id FROM ekstrakurikuler WHERE id = ? AND aktif = 1"
  );
  $cekEkskul->bind_param('i', $idEkskul);
  $cekEkskul->execute();

  if (!$cekEkskul->get_result()->fetch_assoc()) {
    $errors[] = 'Ekstrakurikuler yang dipilih tidak tersedia.';
  }
}

// Jika ada kesalahan simpan pesannya lalu kembali ke formulir
if ($errors) {
  $_SESSION['pendaftaran_errors'] = $errors;
  header('Location: ../pendaftaran.php');
  exit;
}

// Simpan data pendaftar ke tabel pendaftaran
$stmt = $conn->prepare(
  "INSERT INTO pendaftaran (nama_lengkap, nis_nisn, kelas, id_ekskul, no_hp, alasan)
   VALUES (?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param(
  'sssiss',
  $namaLengkap,
  $nisNisn,
  $kelas,
  $idEkskul,
  $nomorHp,
  $alasan
);

// Setelah berhasil kembali ke formulir dengan pesan sukss
if ($stmt->execute()) {
  header('Location: ../pendaftaran.php?sukses=1');
  exit;
}

$_SESSION['pendaftaran_errors'] = ['Pendaftaran gagal disimpan. Silakan coba lagi.'];
header('Location: ../pendaftaran.php');
