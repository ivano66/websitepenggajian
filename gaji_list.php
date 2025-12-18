<?php
require 'koneksi.php';
$q=mysqli_query($conn,"SELECT s.id,s.periode,s.gaji_bersih,k.nama,k.nik FROM slip_gaji s JOIN karyawan k ON k.id=s.karyawan_id ORDER BY s.periode DESC,k.nama");
include 'layout_top.php';
?>
  <h2>Daftar Slip Gaji</h2>
  <div class="card">
    <table class="table">
      <tr><th>Periode</th><th>NIK</th><th>Nama</th><th>Gaji Bersih</th><th>Aksi</th></tr>
      <?php while($r=mysqli_fetch_assoc($q)): ?>
      <tr>
        <td><?= $r['periode'] ?></td>
        <td><?= $r['nik'] ?></td>
        <td><?= htmlspecialchars($r['nama']) ?></td>
        <td><?= number_format($r['gaji_bersih']) ?></td>
        <td><a class="btn" href="gaji_cetak.php?id=<?= $r['id'] ?>" target="_blank">Cetak</a></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
<?php include 'layout_bottom.php'; ?>
