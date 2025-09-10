<?php
session_start();
if (!isset($_SESSION['id_guru'])) {
    header("Location: index.php");
    exit;
}
include "../config/database.php";

$nama_guru = isset($_SESSION['nama_guru']) ? $_SESSION['nama_guru'] : 'Nama Guru';

$id_kelas = $_GET['id_kelas'];
$siswa = mysqli_query($conn, "SELECT * FROM siswa WHERE id_kelas = $id_kelas");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Absensi</title>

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
      <div class="col-lg-8">
        <div class="card shadow-sm">
          <div class="card-body p-4">
            <h3 class="fw-bold mb-4 text-center">Form Absensi</h3>

            <form method="POST" action="simpan_absensi.php">
              <input type="hidden" name="id_kelas" value="<?= $id_kelas ?>">

              <div class="table-responsive">
                <table class="table table-bordered align-middle text-center">
                  <thead>
                    <tr>
                      <th>Nama Siswa</th>
                      <th>Keterangan</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php while ($row = mysqli_fetch_assoc($siswa)) { ?>
                      <tr>
                        <td class="text-start"><?= htmlspecialchars($row['nama_siswa']) ?></td>
                        <td>
                          <select name="keterangan[<?= $row['id_siswa'] ?>]" class="form-select">
                            <option value="Hadir">Hadir</option>
                            <option value="Izin">Izin</option>
                            <option value="Sakit">Sakit</option>
                            <option value="Alfa">Alfa</option>
                          </select>
                        </td>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>

              <div class="d-flex justify-content-between mt-4">
                <a href="dashboard.php" class="btn btn-secondary btn-lg">
                  <i class="bi bi-arrow-left-circle"></i> Kembali
                </a>
                <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                  <i class="bi bi-save-fill"></i> Simpan Absensi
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
