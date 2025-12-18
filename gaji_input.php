<?php
require 'koneksi.php';
$karyawan = mysqli_query($conn,"SELECT k.id, k.nik, k.nama FROM karyawan k ORDER BY k.nama");
$notif=""; $hasil=null;

if ($_SERVER['REQUEST_METHOD']==='POST'){
  $karyawan_id=(int)$_POST['karyawan_id']; $periode=$_POST['periode'];
  $lembur_jam=(int)$_POST['lembur_jam']; $lembur_tarif=(int)$_POST['lembur_tarif'];
  $pot_bpjs=(int)$_POST['pot_bpjs']; $pot_absen=(int)$_POST['pot_absen']; $pot_lain=(int)$_POST['pot_lain'];

  $r=mysqli_query($conn,"SELECT j.gaji_pokok, j.tunjangan FROM karyawan k JOIN jabatan j ON j.id=k.jabatan_id WHERE k.id=$karyawan_id");
  if($base=mysqli_fetch_assoc($r)){
    $gaji_kotor=$base['gaji_pokok']+$base['tunjangan']+($lembur_jam*$lembur_tarif);
    $pot_total=$pot_bpjs+$pot_absen+$pot_lain; $gaji_bersih=$gaji_kotor-$pot_total;

    $sql="INSERT INTO slip_gaji (karyawan_id,periode,lembur_jam,lembur_tarif,potongan_bpjs,potongan_absen,potongan_lain,gaji_kotor,gaji_bersih)
          VALUES ($karyawan_id,'$periode',$lembur_jam,$lembur_tarif,$pot_bpjs,$pot_absen,$pot_lain,$gaji_kotor,$gaji_bersih)
          ON DUPLICATE KEY UPDATE lembur_jam=VALUES(lembur_jam),lembur_tarif=VALUES(lembur_tarif),
          potongan_bpjs=VALUES(potongan_bpjs),potongan_absen=VALUES(potongan_absen),potongan_lain=VALUES(potongan_lain),
          gaji_kotor=VALUES(gaji_kotor),gaji_bersih=VALUES(gaji_bersih)";
    mysqli_query($conn,$sql);
    $hasil=['kotor'=>$gaji_kotor,'bersih'=>$gaji_bersih];
    $notif="Slip tersimpan.";
  }
}
include 'layout_top.php';
?>
  <div class="center">
    <h2>Hitung & Simpan Slip</h2>
    <a class="btn btn-secondary" href="gaji_list.php">Lihat Slip</a>
  </div>
  <?php if($notif): ?><p class="note"><b><?= $notif ?></b>
    <?php if($hasil): ?> | Gaji Kotor: Rp <?= number_format($hasil['kotor']) ?>, Bersih: <b>Rp <?= number_format($hasil['bersih']) ?></b><?php endif; ?>
  </p><?php endif; ?>

  <div class="card">
    <form method="post">
      <div class="form-row">
        <div>
          <label>Karyawan</label>
          <select class="input" name="karyawan_id" required>
            <option value="">- pilih -</option>
            <?php while($k=mysqli_fetch_assoc($karyawan)): ?>
              <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama']) ?> (<?= $k['nik'] ?>)</option>
            <?php endwhile; ?>
          </select>
        </div>
        <div>
          <label>Periode</label>
          <input class="input" type="month" name="periode" required>
        </div>
      </div>

      <div class="form-row">
        <div>
          <label>Lembur (jam)</label>
          <input class="input" type="number" name="lembur_jam" value="0" required>
        </div>
        <div>
          <label>Tarif Lembur</label>
          <input class="input" type="number" name="lembur_tarif" value="15000" required>
        </div>
      </div>

      <div class="form-row">
        <div>
          <label>Potongan BPJS</label>
          <input class="input" type="number" name="pot_bpjs" value="0" required>
        </div>
        <div>
          <label>Potongan Absen</label>
          <input class="input" type="number" name="pot_absen" value="0" required>
        </div>
      </div>

      <label>Potongan Lain</label>
      <input class="input" type="number" name="pot_lain" value="0" required>

      <div class="space"></div>
      <button class="btn" type="submit">Hitung & Simpan</button>
    </form>
  </div>
<?php include 'layout_bottom.php'; ?>
