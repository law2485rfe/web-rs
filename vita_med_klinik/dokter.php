<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Dokter - Vita Med</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>Data Dokter</h1>
</header>

<nav>
  <a href="index.php">🏠 Dashboard</a>
  <a href="tambah_dokter.php">➕ Tambah Dokter</a>
  <a href="pasien.php">👨‍⚕️ Data Pasien</a>
  <a href="penyakit.php">🦠 Jenis Penyakit</a>
</nav>

<main>
  <div class="form-box">
    <h3>Daftar Dokter</h3>

    <table>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Spesialis</th>
        <th>No. HP</th>
        <th>Aksi</th>
      </tr>

      <?php
      $no = 1;
      $q = mysqli_query($conn, "SELECT * FROM dokter ORDER BY nama ASC");

      while ($d = mysqli_fetch_assoc($q)) {
        echo '<tr>
                <td>' . $no . '</td>
                <td>' . htmlspecialchars($d['nama']) . '</td>
                <td>' . htmlspecialchars($d['spesialis']) . '</td>
                <td>' . htmlspecialchars($d['no_hp']) . '</td>
                <td>
                  <a href="edit_dokter.php?id=' . $d['id'] . '">✏️ Edit</a> |
                  <a class="link-delete" href="hapus_dokter.php?id=' . $d['id'] . '" onclick="return confirm(\'Yakin ingin menghapus dokter ini?\')">🗑️ Hapus</a>
                </td>
              </tr>';
        $no++;
      }
      ?>
    </table>

    <?php
    // Kalau belum ada data dokter
    if (mysqli_num_rows($q) == 0) {
      echo "<p class='small-muted'>Belum ada data dokter.</p>";
    }
    ?>
  </div>
</main>

<footer>
  <p>© 2025 Rumah Sakit Vita Med | Sistem Informasi Dokter</p>
</footer>
</body>
</html>
