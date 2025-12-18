<?php
require 'koneksi.php';

# Hapus data (opsional, aman dengan confirm JS)
if (isset($_GET['hapus'])) {
  $id = (int) $_GET['hapus'];
  mysqli_query($conn, "DELETE FROM karyawan WHERE id=$id");
  header("Location: karyawan_list.php"); exit;
}

# Ambil data karyawan + nama jabatan
$q = mysqli_query($conn, "
  SELECT k.id, k.nik, k.nama, j.nama_jabatan
  FROM karyawan k
  JOIN jabatan j ON j.id = k.jabatan_id
  ORDER BY k.id DESC
");

include 'layout_top.php';
?>
  <div class="center">
    <h2>Data Karyawan</h2>
    <div>
      <a class="btn" href="karyawan_form.php">+ Tambah Karyawan</a>
      <a class="btn btn-secondary" href="index.php">Kembali</a>
    </div>
  </div>
  <div class="space"></div>

  <div class="card">
    <table class="table">
      <tr>
        <th>ID</th><th>NIK</th><th>Nama</th><th>Jabatan</th><th>Aksi</th>
      </tr>
      <?php while($r = mysqli_fetch_assoc($q)): ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td><?= htmlspecialchars($r['nik']) ?></td>
        <td><?= htmlspecialchars($r['nama']) ?></td>
        <td><?= htmlspecialchars($r['nama_jabatan']) ?></td>
        <td>
          <a class="btn btn-secondary" href="karyawan_form.php?id=<?= $r['id'] ?>">Edit</a>
          <a class="btn btn-danger" href="karyawan_list.php?hapus=<?= $r['id'] ?>" onclick="return confirm('Hapus karyawan ini?')">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
<?php include 'layout_bottom.php'; ?>
