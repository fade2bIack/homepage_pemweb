<?php
// Ambil role secara aman. Jika belum login, role dianggap kosong biar nggak error
$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
?>

<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
            <h3 class="fw-bold text-primary mb-0">Data Studies (Riwayat Pendidikan)</h3>
            
            <?php if($role == 'admin'): ?>
                <a href="index.php?hal=studies_form" class="btn btn-primary rounded-pill shadow-sm px-4">
                    + Tambah Data
                </a>
            <?php endif; ?>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center" width="5%">ID</th>
                        <th>Nama Instansi</th>
                        <th>Tingkat</th>
                        <th>Tahun Lulus</th>
                        <th class="text-center" width="25%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM studies ORDER BY id ASC";
                    $result = mysqli_query($koneksi, $sql);
                    
                    while($row = mysqli_fetch_assoc($result)):
                        // Trik mengambil nama level tanpa menggunakan JOIN
                        $idlevel = $row['idlevel'];
                        $sql_level = "SELECT nama FROM level WHERE id='$idlevel'";
                        $res_level = mysqli_query($koneksi, $sql_level);
                        
                        // Cek apakah data level ditemukan
                        $nama_level = "-";
                        if($row_level = mysqli_fetch_assoc($res_level)){
                            $nama_level = $row_level['nama'];
                        }
                    ?>
                    <tr>
                        <td class="text-center fw-bold"><?= $row['id'] ?></td>
                        <td><?= $row['nama'] ?></td>
                        <td><span class="badge bg-info text-dark"><?= $nama_level ?></span></td>
                        <td><?= $row['tahun_lulus'] ?></td>
                        
                        <td class="text-center">
                            <a href="index.php?hal=studies_detail&id=<?= $row['id'] ?>" class="btn btn-sm btn-info text-white rounded-pill px-3 shadow-sm">Detail</a>
                            
                            <?php if($role == 'admin'): ?>
                                <a href="index.php?hal=studies_form&idedit=<?= $row['id'] ?>" class="btn btn-sm btn-warning rounded-pill px-3 shadow-sm">Edit</a>
                                <a href="studies_proses.php?aksi=hapus&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger rounded-pill px-3 shadow-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>