<?php
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    echo "<script>alert('Akses Ditolak!'); window.location='index.php?hal=studies_list';</script>";
    exit;
}

$id = ''; $nama = ''; $idlevel = ''; $ket = ''; $tahun = ''; $proses = 'simpan';

if(isset($_REQUEST['idedit'])){
    $idedit = $_REQUEST['idedit'];
    $sql = "SELECT * FROM studies WHERE id='$idedit'";
    $result = mysqli_query($koneksi, $sql);
    $row = mysqli_fetch_assoc($result);
    
    $id = $row['id'];
    $nama = $row['nama'];
    $idlevel = $row['idlevel'];
    $ket = $row['keterangan'];
    $tahun = $row['tahun_lulus'];
    $proses = 'ubah';
}
?>

<div class="card shadow-sm border-0 rounded-4 mx-auto mt-4" style="max-width: 700px;">
  <div class="card-body p-4 p-md-5">
    <h3 class="fw-bold text-primary mb-4 border-bottom pb-2">Form Data Studies</h3>
    
    <form action="studies_proses.php" method="POST" enctype="multipart/form-data">
      <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label fw-bold">ID Data</label>
            <input type="number" name="id" class="form-control rounded-3" value="<?= $id ?>" <?= $proses == 'ubah' ? 'readonly' : 'required' ?>>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label fw-bold">Tingkat Pendidikan</label>
            <select name="idlevel" class="form-select rounded-3" required>
                <option value="">-- Pilih Tingkat --</option>
                <?php
                $sql_l = "SELECT * FROM level";
                $res_l = mysqli_query($koneksi, $sql_l);
                while($l = mysqli_fetch_assoc($res_l)){
                    $selected = ($l['id'] == $idlevel) ? 'selected' : '';
                    echo "<option value='".$l['id']."' $selected>".$l['nama']."</option>";
                }
                ?>
            </select>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Nama Instansi/Sekolah</label>
        <input type="text" name="nama" class="form-control rounded-3" value="<?= $nama ?>" required>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label fw-bold">Tahun Lulus</label>
            <input type="text" name="tahun_lulus" class="form-control rounded-3" value="<?= $tahun ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label fw-bold">Foto Sekolah</label>
            <input type="file" name="foto_sekolah" class="form-control rounded-3">
            <?php if($proses == 'ubah'): ?>
                <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto.</small>
            <?php endif; ?>
        </div>
      </div>

      <div class="mb-4">
        <label class="form-label fw-bold">Keterangan</label>
        <textarea name="keterangan" class="form-control rounded-3" rows="3"><?= $ket ?></textarea>
      </div>

      <input type="hidden" name="proses" value="<?= $proses ?>">
      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Data</button>
        <a href="index.php?hal=studies_list" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
      </div>
    </form>
  </div>
</div>