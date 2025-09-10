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

// Filter data absensi
$id_kelas = isset($_GET['id_kelas']) ? $_GET['id_kelas'] : '';
$tanggal  = isset($_GET['tanggal']) ? $_GET['tanggal'] : '';

$queryAbsensi = null;
if ($id_kelas && $tanggal) {
    $queryAbsensi = mysqli_query($conn, "
        SELECT s.nama_siswa, a.keterangan 
        FROM absensi a
        JOIN siswa s ON a.id_siswa = s.id_siswa
        WHERE s.id_kelas = '$id_kelas' AND a.tanggal = '$tanggal'
    ");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rekap Absensi</title>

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
            <h3 class="card-title fw-bold mb-4 text-center">Rekap Absensi</h3>

            <!-- Filter -->
            <form method="GET" class="row g-3 mb-4">
              <div class="col-md-5">
                <label for="id_kelas" class="form-label">Kelas</label>
                <select name="id_kelas" id="id_kelas" class="form-select" required>
                  <option value="">-- Pilih Kelas --</option>
                  <?php while ($row = mysqli_fetch_assoc($kelas)) { ?>
                    <option value="<?= $row['id_kelas'] ?>" <?= ($id_kelas == $row['id_kelas']) ? 'selected' : '' ?>>
                      <?= htmlspecialchars($row['nama_kelas']) ?>
                    </option>
                  <?php } ?>
                </select>
              </div>
              <div class="col-md-5">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" class="form-control" value="<?= htmlspecialchars($tanggal) ?>" required>
              </div>
              <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Tampilkan</button>
              </div>
            </form>

            <!-- Tabel Rekap -->
            <?php if ($id_kelas && $tanggal): ?>
              <?php if ($queryAbsensi && mysqli_num_rows($queryAbsensi) > 0): ?>
                <table class="table table-bordered table-hover text-center align-middle">
                  <thead class="table-primary">
                    <tr>
                      <th>No</th>
                      <th>Nama Siswa</th>
                      <th>Keterangan</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($queryAbsensi)) { ?>
                      <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama_siswa']) ?></td>
                        <td>
                          <?php 
                          $status = $row['keterangan'];
                          $badgeClass = match($status) {
                              'Hadir' => 'bg-success',
                              'Izin'  => 'bg-warning text-dark',
                              'Sakit' => 'bg-info text-dark',
                              'Alfa'  => 'bg-danger',
                              default => 'bg-secondary'
                          };
                          ?>
                          <span class="badge <?= $badgeClass ?>"><?= $status ?></span>
                        </td>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
              <?php else: ?>
                <div class="alert alert-warning text-center">Tidak ada data absensi untuk kelas & tanggal ini.</div>
              <?php endif; ?>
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
