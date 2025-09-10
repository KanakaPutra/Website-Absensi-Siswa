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

// Proses form tambah siswa
$success = $error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_siswa = mysqli_real_escape_string($conn, $_POST['nama_siswa']);
    $id_kelas = $_POST['id_kelas'];

    if ($nama_siswa && $id_kelas) {
        $insert = mysqli_query($conn, "INSERT INTO siswa (nama_siswa, id_kelas) 
                                       VALUES ('$nama_siswa', '$id_kelas')");
        if ($insert) {
            $success = "Siswa berhasil ditambahkan!";
        } else {
            $error = "Gagal menambahkan siswa.";
        }
    } else {
        $error = "Semua field wajib diisi.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Siswa</title>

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
      <div class="col-lg-6">
        <div class="card shadow-sm">
          <div class="card-body p-4">
            <h3 class="fw-bold mb-4 text-center">Tambah Siswa Baru</h3>

            <!-- Pesan sukses/error -->
            <?php if ($success): ?>
              <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
              <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <!-- Form tambah siswa -->
            <form method="POST">
              <div class="mb-3">
                <label for="nama_siswa" class="form-label">Nama Siswa</label>
                <input type="text" name="nama_siswa" id="nama_siswa" class="form-control" required>
              </div>
              <div class="mb-3">
                <label for="id_kelas" class="form-label">Kelas</label>
                <select name="id_kelas" id="id_kelas" class="form-select" required>
                  <option value="">-- Pilih Kelas --</option>
                  <?php while ($row = mysqli_fetch_assoc($kelas)) { ?>
                    <option value="<?= $row['id_kelas'] ?>"><?= htmlspecialchars($row['nama_kelas']) ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                  <i class="bi bi-person-plus-fill"></i> Tambah Siswa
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
