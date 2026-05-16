<?php
// Pastikan hanya admin yang bisa mengakses halaman form ini
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    echo "<script>alert('Akses Ditolak! Hanya Admin yang bisa menambah/mengubah data.'); window.location='index.php?hal=level_list';</script>";
    exit;
}

// Cek apakah ini untuk proses EDIT atau TAMBAH baru
$id = '';
$nama = '';
$proses = 'simpan'; 

if(isset($_REQUEST['idedit'])){
    $idedit = $_REQUEST['idedit'];
    $sql = "SELECT * FROM level WHERE id='$idedit'";
    $result = mysqli_query($koneksi, $sql);
    $row = mysqli_fetch_assoc($result);
    
    $id = $row['id'];
    $nama = $row['nama'];
    $proses = 'ubah'; // Mengubah mode menjadi 'ubah'
}
?>

<div class="card shadow-sm border-0 rounded-4 mx-auto mt-4" style="max-width: 600px;">
  <div class="card-body p-4 p-md-5">
    <h3 class="fw-bold text-primary mb-4 border-bottom pb-2">
      <?= $proses == 'ubah' ? 'Edit' : 'Tambah' ?> Level Pendidikan
    </h3>
    
    <form action="level_proses.php" method="POST">
      
      <div class="mb-3">
        <label class="form-label fw-bold">ID Level</label>
        <input type="number" name="id" class="form-control rounded-3" value="<?= $id ?>" <?= $proses == 'ubah' ? 'readonly' : 'required' ?> placeholder="Contoh: 1, 2, 3...">
        <?php if($proses == 'simpan'): ?>
            <small class="text-muted">Masukkan angka ID secara manual (tanpa auto increment).</small>
        <?php endif; ?>
      </div>

      <div class="mb-4">
        <label class="form-label fw-bold">Nama Level</label>
        <input type="text" name="nama" class="form-control rounded-3" value="<?= $nama ?>" required placeholder="Contoh: TK, SD, SMP...">
      </div>

      <input type="hidden" name="proses" value="<?= $proses ?>">

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary rounded-pill shadow-sm px-4">Simpan Data</button>
        <a href="index.php?hal=level_list" class="btn btn-outline-secondary rounded-pill shadow-sm px-4">Batal</a>
      </div>
    </form>
  </div>
</div>