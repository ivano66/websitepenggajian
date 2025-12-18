<?php
require 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$nik=""; $nama=""; $jabatan_id="";

# Dropdown jabatan
$opt = mysqli_query($conn, "SELECT id, nama_jabatan, gaji_pokok FROM jabatan ORDER BY nama_jabatan");

# Jika edit, ambil data existing
if ($id) {
  $q = mysqli_query($conn, "SELECT * FROM karyawan WHERE id=$id");
  if ($row = mysqli_fetch_assoc($q)) {
    $nik = $row['nik'];
    $nama = $row['nama'];
    $jabatan_id = $row['jabatan_id'];
  }
}

$err = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nik = trim($_POST['nik']);
  $nama = trim($_POST['nama']);
  $jabatan_id = (int)$_POST['jabatan_id'];

  if ($nik === "" || $nama === "" || !$jabatan_id) {
    $err = "Harap isi semua field.";
  } else {
    # Cek NIK unik (biar rapih, tapi sederhana)
    $unikSql = $id
      ? "SELECT id FROM karyawan WHERE nik='$nik' AND id<>$id"
      : "SELECT id FROM karyawan WHERE nik='$nik'";
    $cek = mysqli_query($conn, $unikSql);
    if (mysqli_num_rows($cek) > 0) {
      $err = "NIK sudah dipakai.";
    } else {
      if ($id) {
        mysqli_query($conn, "UPDATE karyawan SET nik='$nik', nama='$nama', jabatan_id=$jabatan_id WHERE id=$id");
      } else {
        mysqli_query($conn, "INSERT INTO karyawan(nik,nama,jabatan_id) VALUES('$nik','$nama',$jabatan_id)");
      }
      header("Location: karyawan_list.php"); exit;
    }
  }
}

include 'layout_top.php';
?>
  <h2><?= $id ? 'Edit' : 'Tambah' ?> Karyawan</h2>
  <?php if($err): ?><p class="note" style="color:#fca5a5"><b><?= $err ?></b></p><?php endif; ?>

  <div class="card">
    <form method="post">
      <div class="form-row">
        <div>
          <label>NIK</label>
          <input class="input" type="text" name="nik" value="<?= htmlspecialchars($nik) ?>" required>
        </div>
        <div>
          <label>Nama</label>
          <input class="input" type="text" name="nama" value="<?= htmlspecialchars($nama) ?>" required>
        </div>
      </div>

      <label>Jabatan</label>
      <select class="input" name="jabatan_id" required>
        <option value="">- pilih -</option>
        <?php mysqli_data_seek($opt, 0); while($j = mysqli_fetch_assoc($opt)): ?>
          <option value="<?= $j['id'] ?>" <?= ($j['id']==$jabatan_id?'selected':'') ?>>
            <?= htmlspecialchars($j['nama_jabatan']) ?>
          </option>
        <?php endwhile; ?>
      </select>

      <div class="space"></div>
      <button class="btn" type="submit">Simpan</button>
      <a class="btn btn-secondary" href="karyawan_list.php">Batal</a>
    </form>
  </div>
<?php include 'layout_bottom.php'; ?>
