<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  $stmt = $conn->prepare("SELECT id, username, password FROM admin WHERE username = ?");
  $stmt->bind_param('s', $username);
  $stmt->execute();
  $admin = $stmt->get_result()->fetch_assoc();

  if ($admin && password_verify($password, $admin['password'])) {
    session_regenerate_id(true);
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_id'] = (int)$admin['id'];
    $_SESSION['admin_username'] = $admin['username'];
    header('Location: pendaftaran.php');
    exit;
  }
  $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Admin | SMK Cibitung 1</title>
  <link href="../asset/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="admin-wrap d-flex align-items-center">
  <main class="container">
    <div class="row justify-content-center">
      <div class="col-md-5 col-lg-4">
        <form class="form-card" method="post">
          <div class="text-center mb-4">
            <span class="brand-mark d-inline-grid mx-auto">EKSIS</span>
            <h1 class="section-title fs-4 mt-3 mb-1">Masuk Admin</h1>
            <p class="text-secondary">Website Ekstrakurikuler</p>
          </div>
          <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
          <div class="mb-3">
            <label class="form-label" for="username">Username</label>
            <input class="form-control" id="username" name="username" autocomplete="username" required>
          </div>
          <div class="mb-4">
            <label class="form-label" for="password">Password</label>
            <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
          </div>
          <button class="btn btn-dark-custom w-100" type="submit">Masuk</button>
        </form>
      </div>
    </div>
  </main>
    <script src="../asset/js/jquery.js"></script>
    <script src="../asset/js/bootstrap.bundle.min.js"></script>
</body>
</html>
