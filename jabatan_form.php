<?php
require 'koneksi.php';
$id = isset($_GET['id'])?(int)$_GET['id']:0; $nama=""; $pokok=""; $tunj="";
if ($id){ $q=mysqli_query($conn,"SELECT * FROM jabatan WHERE id=$id"); if($row=mysqli_fetch_assoc($q)){ $nama=$row['nama_jabatan']; $pokok=$row['gaji_pokok']; $tunj=$row['tunjangan']; } }
if ($_SERVER['REQUEST_METHOD']==='POST'){
  $nama=$_POST['nama']; $pokok=(int)$_POST['pokok']; $tunj=(int)$_POST['tunj'];
  if ($id){ mysqli_query($conn,"UPDATE jabatan SET nama_jabatan='$nama', gaji_pokok=$pokok, tunjangan=$tunj WHERE id=$id"); }
  else { mysqli_query($conn,"INSERT INTO jabatan(nama_jabatan,gaji_pokok,tunjangan) VALUES('$nama',$pokok,$tunj)"); }
  header("Location: jabatan_list.php"); exit;
}
include 'layout_top.php';
?>
  <h2><?= $id?'Edit':'Tambah' ?> Jabatan</h2>
  <div class="card">
    <form method="post">
      <label>Nama Jabatan</label>
      <input class="input" type="text" name="nama" value="<?= htmlspecialchars($nama) ?>" required>

      <div class="form-row">
        <div>
          <label>Gaji Pokok</label>
          <input class="input" type="number" name="pokok" value="<?= $pokok ?>" required>
        </div>
        <div>
          <label>Tunjangan</label>
          <input class="input" type="number" name="tunj" value="<?= $tunj ?>" required>
        </div>
      </div>

      <div class="space"></div>
      <button class="btn" type="submit">Simpan</button>
      <a class="btn btn-secondary" href="jabatan_list.php">Batal</a>
    </form>
  </div>
<?php include 'layout_bottom.php'; ?>
