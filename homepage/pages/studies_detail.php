<?php


$id = $_GET['id'];
$sql = "SELECT * FROM studies WHERE id='$id'";
$result = mysqli_query($koneksi, $sql);
$row = mysqli_fetch_assoc($result);

// Mengambil nama level
$idlevel = $row['idlevel'];
$sql_level = "SELECT nama FROM level WHERE id='$idlevel'";
$res_level = mysqli_query($koneksi, $sql_level);
$row_level = mysqli_fetch_assoc($res_level);
$nama_level = $row_level ? $row_level['nama'] : 'Tidak diketahui';
?>

<div class="card shadow-sm border-0 rounded-4 mx-auto mt-4" style="max-width: 700px;">
    <div class="row g-0">
        <div class="col-md-5">
            <?php 
            // 1. UBAH DARI 'uploads/' MENJADI 'img/'
            // 2. Tambahkan pengecekan file_exists agar lebih akurat
            $path_foto = 'img/' . $row['foto_sekolah'];
            if (!empty($row['foto_sekolah']) && file_exists($path_foto)) {
                $foto = $path_foto;
            } else {
                $foto = 'https://placehold.co/400x500/cccccc/ffffff?text=Foto+Not+Found';
            }
            ?>
            <img src="<?= $foto ?>" class="img-fluid rounded-start h-100 object-fit-cover" alt="Foto Sekolah" 
                 onerror="this.src='https://placehold.co/400x500/cccccc/ffffff?text=Error+Loading+Image'">
        </div>
        <div class="col-md-7">
            <div class="card-body p-4">
                <h4 class="fw-bold text-primary border-bottom pb-2 mb-3">Detail Pendidikan</h4>
                
                <table class="table table-borderless mb-0">
                    <tr>
                        <th width="35%" class="text-muted pb-1">ID Data</th>
                        <td class="pb-1">: <?= $row['id'] ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted pb-1">Instansi</th>
                        <td class="fw-bold pb-1">: <?= $row['nama'] ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted pb-1">Tingkat</th>
                        <td class="pb-1">: <span class="badge bg-info text-dark"><?= $nama_level ?></span></td>
                    </tr>
                    <tr>
                        <th class="text-muted pb-1">Tahun Lulus</th>
                        <td class="pb-1">: <?= $row['tahun_lulus'] ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted pb-1 align-top">Keterangan</th>
                        <td class="pb-1">: <?= $row['keterangan'] ?></td>
                    </tr>
                </table>
                
                <div class="mt-4 pt-3 border-top">
                    <a href="index.php?hal=studies_list" class="btn btn-outline-secondary rounded-pill shadow-sm px-4">Kembali ke Daftar</a>
                </div>
            </div>
        </div>
    </div>
</div>