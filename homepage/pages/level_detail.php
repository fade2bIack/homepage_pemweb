<?php

// Menangkap ID dari URL
$id = $_GET['id'];

// Memanggil data level berdasarkan ID
$sql = "SELECT * FROM level WHERE id='$id'";
$result = mysqli_query($koneksi, $sql);
$row = mysqli_fetch_assoc($result);
?>

<div class="card shadow-sm border-0 rounded-4 mx-auto mt-4" style="max-width: 500px;">
    <div class="card-body p-4 p-md-5">
        <div class="text-center mb-4 border-bottom pb-3">
            <h3 class="fw-bold text-primary mb-0">🔍 Detail Level Pendidikan</h3>
        </div>
        
        <table class="table table-borderless fs-5">
            <tr>
                <th width="40%" class="text-muted">ID Level</th>
                <td class="fw-bold">: <?= $row['id'] ?></td>
            </tr>
            <tr>
                <th class="text-muted">Nama Level</th>
                <td class="fw-bold text-primary">: <?= $row['nama'] ?></td>
            </tr>
        </table>
        
        <div class="mt-4 text-center">
            <a href="index.php?hal=level_list" class="btn btn-outline-secondary rounded-pill shadow-sm px-5">Kembali</a>
        </div>
    </div>
</div>