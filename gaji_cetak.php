<?php
require 'koneksi.php';

function rupiah($n){
  // Format ala Indonesia: Rp 1.234.567
  return 'Rp ' . number_format((int)$n, 0, ',', '.');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "
  SELECT s.*, 
         k.nama AS nama_karyawan, k.nik,
         j.nama_jabatan, j.gaji_pokok, j.tunjangan
  FROM slip_gaji s
  JOIN karyawan k ON k.id = s.karyawan_id
  JOIN jabatan  j ON j.id = k.jabatan_id
  WHERE s.id = $id
";
$r = mysqli_query($conn, $sql);
$g = mysqli_fetch_assoc($r);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Slip Gaji</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
  :root{
    --ink:#0f172a;
    --muted:#6b7280;
    --line:#e5e7eb;
    --accent:#0ea5e9;
  }
  *{box-sizing:border-box}
  body{
    font-family: ui-sans-serif, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
    color:var(--ink); margin:0; background:#f8fafc;
  }
  .sheet{
    max-width: 720px; margin:24px auto; background:#fff;
    border:1px solid #e5e7eb; border-radius:12px; overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.06);
  }
  .header{
    display:flex; align-items:center; justify-content:space-between;
    padding:18px 22px; background:linear-gradient(90deg,#0ea5e9,#22d3ee);
    color:#fff;
  }
  .brand{
    font-weight:700; letter-spacing:.3px; font-size:18px;
  }
  .sub{
    font-size:12px; opacity:.95
  }
  .title{
    padding:16px 22px 10px; border-bottom:1px solid var(--line);
  }
  .title h2{ margin:0 0 6px 0; font-size:20px }
  .meta{
    display:grid; grid-template-columns:1fr 1fr; gap:8px 24px;
    padding:14px 22px; font-size:14px;
  }
  .meta div{ display:flex; justify-content:space-between; }
  .section{ padding:10px 22px 18px; }
  table{ width:100%; border-collapse:collapse; font-size:14px; }
  th, td{ padding:10px 12px; border-bottom:1px solid var(--line); }
  th{ text-align:left; color:#111827; background:#f9fafb }
  tfoot td{ font-weight:700; }
  .right{ text-align:right; }
  .muted{ color:var(--muted) }
  .grid2{ display:grid; grid-template-columns:1fr 1fr; gap:24px; }
  .sign{
    padding:14px 22px 28px; display:flex; justify-content:space-between; gap:24px;
  }
  .sign .box{
    flex:1; border-top:1px dashed var(--line); padding-top:24px; text-align:center;
    color:#374151; font-size:14px;
  }
  .toolbar{
    position:sticky; top:0; background:#0b1226; color:#e5e7eb; padding:10px;
    display:flex; justify-content:center; gap:12px;
  }
  .btn{
    background:#22d3ee; color:#082f35; border:none; padding:8px 12px; border-radius:8px; cursor:pointer; font-weight:600;
  }
  .btn.secondary{ background:#1f2937; color:#e5e7eb }
  @media print{
    .toolbar{ display:none }
    body{ background:#fff }
    .sheet{ box-shadow:none; border:none; margin:0 }
  }
</style>
</head>
<body>

<?php if(!$g): ?>
  <div class="sheet" style="padding:26px">
    <h3>Data slip tidak ditemukan.</h3>
    <p class="muted">Periksa kembali tautan atau ID slip gaji-nya.</p>
  </div>
<?php else: ?>

<div class="toolbar">
  <button class="btn" onclick="window.print()">Cetak / Simpan PDF</button>
  <a class="btn secondary" href="gaji_list.php">Kembali ke Daftar Slip</a>
</div>

<div class="sheet">
  <!-- Header perusahaan -->
  <div class="header">
    <div>
      <div class="brand"></div>
      <div class="sub"></div>
    </div>
    <div class="sub">Tanggal Cetak: <?= date('d/m/Y H:i') ?></div>
  </div>

  <!-- Judul -->
  <div class="title">
    <h2>Slip Gaji</h2>
    <div class="muted">Periode: <b><?= htmlspecialchars($g['periode']) ?></b></div>
  </div>

  <!-- Identitas -->
  <div class="meta">
    <div><span>NIK</span><span><b><?= htmlspecialchars($g['nik']) ?></b></span></div>
    <div><span>Nama</span><span><b><?= htmlspecialchars($g['nama_karyawan']) ?></b></span></div>
    <div><span>Jabatan</span><span><b><?= htmlspecialchars($g['nama_jabatan']) ?></b></span></div>
    <div><span>Slip #</span><span><b><?= (int)$g['id'] ?></b></span></div>
  </div>

  <!-- Rincian perhitungan -->
  <div class="section grid2">
    <div>
      <table>
        <thead>
          <tr><th colspan="2">Pendapatan</th></tr>
        </thead>
        <tbody>
          <tr><td>Gaji Pokok</td><td class="right"><?= rupiah($g['gaji_pokok']) ?></td></tr>
          <tr><td>Tunjangan</td><td class="right"><?= rupiah($g['tunjangan']) ?></td></tr>
          <tr><td>Lembur (<?= (int)$g['lembur_jam'] ?> jam × <?= rupiah($g['lembur_tarif']) ?>)</td><td class="right"><?= rupiah($g['lembur_jam']*$g['lembur_tarif']) ?></td></tr>
        </tbody>
        <tfoot>
          <tr><td>Total Pendapatan (Gaji Kotor)</td><td class="right"><?= rupiah($g['gaji_kotor']) ?></td></tr>
        </tfoot>
      </table>
    </div>

    <div>
      <table>
        <thead>
          <tr><th colspan="2">Potongan</th></tr>
        </thead>
        <tbody>
          <tr><td>BPJS</td><td class="right">- <?= rupiah($g['potongan_bpjs']) ?></td></tr>
          <tr><td>Absen</td><td class="right">- <?= rupiah($g['potongan_absen']) ?></td></tr>
          <tr><td>Lain-lain</td><td class="right">- <?= rupiah($g['potongan_lain']) ?></td></tr>
        </tbody>
        <tfoot>
          <tr>
            <td><b>Gaji Bersih Diterima</b></td>
            <td class="right"><b><?= rupiah($g['gaji_bersih']) ?></b></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

  <!-- Tanda tangan -->
  <div class="sign">
    <div class="box">
      <div>Disetujui Oleh</div><br><br><br>
      <div>( _____________________ )</div>
    </div>
    <div class="box">
      <div>Diterima Oleh</div><br><br><br>
      <div>( <?= htmlspecialchars($g['nama_karyawan']) ?> )</div>
    </div>
  </div>

  <!-- Catatan -->
  <div class="section muted" style="padding-top:0">
    <small>Catatan: Slip ini dicetak otomatis dari sistem dan sah tanpa tanda tangan basah.</small>
  </div>
</div>
<?php endif; ?>

</body>
</html>
