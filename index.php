<?php require 'koneksi.php'; include 'layout_top.php'; ?>
  <h2>Beranda</h2>
  <p class="note">Pilih menu di bawah untuk mengelola data penggajian.</p>

  <div class="grid grid-2">
    <div class="card">
      <h3>Data Jabatan</h3>
      <p>Kelola gaji pokok & tunjangan per jabatan.</p>
      <a class="btn" href="jabatan_list.php">Buka</a>
    </div>
    <div class="card">
      <h3>Data Karyawan</h3>
      <p>Tambah/edit karyawan dan hubungkan ke jabatan.</p>
      <a class="btn" href="karyawan_list.php">Buka</a>
    </div>
    <div class="card">
      <h3>Hitung & Simpan Slip</h3>
      <p>Masukkan periode, lembur, dan potongan.</p>
      <a class="btn" href="gaji_input.php">Mulai Hitung</a>
    </div>
    <div class="card">
      <h3>Daftar Slip Gaji</h3>
      <p>Lihat semua slip gaji dan cetak.</p>
      <a class="btn" href="gaji_list.php">Lihat</a>
    </div>
    <div class="card">
      <h3>Pencarian Karyawan</h3>
      <p>Cari karyawan dengan 2 syarat (AND / OR).</p>
      <a class="btn" href="cari_karyawan.php">Cari</a>
    </div>  
  </div>
<?php include 'layout_bottom.php'; ?>


