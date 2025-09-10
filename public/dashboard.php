<?php
session_start();
if (!isset($_SESSION['id_guru'])) {
    header("Location: index.php");
    exit;
}

$nama_guru = isset($_SESSION['nama_guru']) ? $_SESSION['nama_guru'] : 'Nama Guru';

include "../config/database.php";
$result = mysqli_query($conn, "SELECT * FROM kelas");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pilih Kelas - Dashboard</title>
  
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  
</head>
<body>

  <!-- Navbar konsisten -->
  <nav class="navbar navbar-expand-lg shadow-sm">
    <div class="container">
      <a class="navbar-brand text-white fw-bold" href="dashboard.php">Sistem Absensi</a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link text-white" href="dashboard.php">Daftar Kelas</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="rekap.php">Rekap Absensi</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="tambah_siswa.php">Tambah Siswa</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="daftar_siswa.php">Daftar Siswa</a></li>
        </ul>

        <!-- Profil -->
        <ul class="navbar-nav ms-auto">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle"></i> <?= htmlspecialchars($nama_guru); ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="profil.php">Profil</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Content -->
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm">
          <div class="card-body p-4 p-md-5">
            <h3 class="card-title text-center fw-bold mb-4">Pilih Kelas</h3>
            <p class="text-center text-muted mb-4">Pilih kelas yang akan Anda kelola absensinya.</p>
            
            <form method="GET" action="absensi.php">
              <div class="input-group mb-3">
                 <span class="input-group-text">Kelas</span>
                 <select name="id_kelas" class="form-select form-select-lg" required>
                  <option value="" selected disabled>-- Daftar Kelas --</option>
                  <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <option value="<?= htmlspecialchars($row['id_kelas']) ?>">
                      <?= htmlspecialchars($row['nama_kelas']) ?>
                    </option>
                  <?php } ?>
                </select>
              </div>
              <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                  Lanjut
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
