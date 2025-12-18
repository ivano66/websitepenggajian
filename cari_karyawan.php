<?php
require 'koneksi.php';

$kolom1 = $_GET['kolom1'] ?? 'nama';
$nilai1 = $_GET['nilai1'] ?? '';
$kolom2 = $_GET['kolom2'] ?? 'nama_jabatan';
$nilai2 = $_GET['nilai2'] ?? '';
$op     = $_GET['op'] ?? 'AND';

$map = [
  'nama'         => 'k.nama',
  'nik'          => 'k.nik',
  'nama_jabatan' => 'j.nama_jabatan'
];

$where = "1=1";
$params = [];

if ($nilai1 !== '' && isset($map[$kolom1])) {
  $c = $map[$kolom1];
  $where = "$c LIKE ?";
  $params[] = "%$nilai1%";
}

if ($nilai2 !== '' && isset($map[$kolom2])) {
  $c2 = $map[$kolom2];
  $where = "($where) $op ($c2 LIKE ?)";
  $params[] = "%$nilai2%";
}

$sql = "
SELECT k.id, k.nik, k.nama, j.nama_jabatan
FROM karyawan k
JOIN jabatan j ON j.id = k.jabatan_id
WHERE $where
ORDER BY k.nama
";

$stmt = mysqli_prepare($conn, $sql);
if (!empty($params)) {
  $types = str_repeat('s', count($params));
  mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

include 'layout_top.php';
?>

<h2>Pencarian Karyawan</h2>

<div class="card" style="max-width:720px;">
  <form method="get" style="display:grid; gap:12px;">

    <div class="form-row">
      <div>
        <label>Kriteria 1</label>
        <select class="input" name="kolom1">
          <option value="nama" <?= $kolom1=='nama'?'selected':'' ?>>Nama</option>
          <option value="nik" <?= $kolom1=='nik'?'selected':'' ?>>NIK</option>
          <option value="nama_jabatan" <?= $kolom1=='nama_jabatan'?'selected':'' ?>>Jabatan</option>
        </select>
      </div>
      <div>
        <label>Nilai 1</label>
        <input class="input" type="text" name="nilai1"
               placeholder="contoh: Budi / EMP001 / Staff"
               value="<?= htmlspecialchars($nilai1) ?>">
      </div>
    </div>

    <div>
      <label>Operator</label>
      <select class="input" name="op">
        <option value="AND" <?= $op=='AND'?'selected':'' ?>>AND (keduanya harus sesuai)</option>
        <option value="OR" <?= $op=='OR'?'selected':'' ?>>OR (salah satu sesuai)</option>
      </select>
    </div>

    <div class="form-row">
      <div>
        <label>Kriteria 2</label>
        <select class="input" name="kolom2">
          <option value="nama" <?= $kolom2=='nama'?'selected':'' ?>>Nama</option>
          <option value="nik" <?= $kolom2=='nik'?'selected':'' ?>>NIK</option>
          <option value="nama_jabatan" <?= $kolom2=='nama_jabatan'?'selected':'' ?>>Jabatan</option>
        </select>
      </div>
      <div>
        <label>Nilai 2</label>
        <input class="input" type="text" name="nilai2"
               placeholder="contoh: Siti / Supervisor"
               value="<?= htmlspecialchars($nilai2) ?>">
      </div>
    </div>

    <div>
      <button class="btn" type="submit">Cari</button>
      <a class="btn btn-secondary" href="cari_karyawan.php">Reset</a>
    </div>

  </form>
</div>

<div class="space"></div>

<div class="card">
  <table class="table">
    <tr><th>ID</th><th>NIK</th><th>Nama</th><th>Jabatan</th></tr>

    <?php if($res && mysqli_num_rows($res) > 0): ?>
      <?php while($r = mysqli_fetch_assoc($res)): ?>
        <tr>
          <td><?= $r['id'] ?></td>
          <td><?= htmlspecialchars($r['nik']) ?></td>
          <td><?= htmlspecialchars($r['nama']) ?></td>
          <td><?= htmlspecialchars($r['nama_jabatan']) ?></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="4" class="note">Tidak ada hasil.</td></tr>
    <?php endif; ?>

  </table>
</div>

<?php include 'layout_bottom.php'; ?>
