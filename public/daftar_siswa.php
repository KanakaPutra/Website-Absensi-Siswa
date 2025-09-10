<?php
session_start();
if (!isset($_SESSION['id_guru'])) {
    header("Location: index.php");
    exit;
}

$nama_guru = isset($_SESSION['nama_guru']) ? $_SESSION['nama_guru'] : 'Nama Guru';

include "../config/database.php";

// Ambil daftar kelas
$kelas = mysqli_query($conn, "SELECT * FROM kelas");

// Jika kelas dipilih
$id_kelas = isset($_GET['id_kelas']) ? $_GET['id_kelas'] : '';
$siswa = null;
if ($id_kelas) {
    $siswa = mysqli_query($conn, "SELECT * FROM siswa WHERE id_kelas = '$id_kelas' ORDER BY nama_siswa ASC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Siswa</title>

  <!-- Bootstrap -->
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
      <div class="col-lg-8">
        <div class="card shadow-sm">
          <div class="card-body p-4">
            <h3 class="fw-bold mb-4 text-center">Daftar Siswa</h3>

            <!-- Pilih kelas -->
            <form method="GET" class="row g-3 mb-4">
              <div class="col-md-8">
                <select name="id_kelas" class="form-select" required>
                  <option value="">-- Pilih Kelas --</option>
                  <?php while ($row = mysqli_fetch_assoc($kelas)) { ?>
                    <option value="<?= $row['id_kelas'] ?>" <?= ($id_kelas == $row['id_kelas']) ? 'selected' : '' ?>>
                      <?= htmlspecialchars($row['nama_kelas']) ?>
                    </option>
                  <?php } ?>
                </select>
              </div>
              <div class="col-md-4 d-grid">
                <button type="submit" class="btn btn-primary fw-semibold">
                  <i class="bi bi-search"></i> Lihat
                </button>
              </div>
            </form>

            <!-- Tabel siswa -->
            <?php if ($id_kelas && $siswa && mysqli_num_rows($siswa) > 0): ?>
              <div class="table-responsive">
                <table class="table table-bordered table-striped">
                  <thead class="table-dark">
                    <tr>
                      <th width="10%">No</th>
                      <th>Nama Siswa</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($siswa)) { ?>
                      <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama_siswa']) ?></td>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>
            <?php elseif ($id_kelas): ?>
              <div class="alert alert-warning text-center">Belum ada siswa di kelas ini.</div>
            <?php endif; ?>

          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
