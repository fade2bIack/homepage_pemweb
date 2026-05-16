<?php
session_start();
include_once 'koneksi.php';

// Cek apakah ada request Hapus dari URL (GET)
if(isset($_GET['aksi']) && $_GET['aksi'] == 'hapus'){
    $id = $_GET['id'];
    $sql = "DELETE FROM level WHERE id='$id'";
    mysqli_query($koneksi, $sql);
    
    // Kembali ke halaman daftar
    header('Location: index.php?hal=level_list');
    exit;
}

// Menangkap data dari form (POST) untuk Tambah/Edit
$id = $_POST['id'];
$nama = $_POST['nama'];
$proses = $_POST['proses'];

// Jalankan query sesuai mode (simpan atau ubah)
if($proses == 'simpan'){
    $sql = "INSERT INTO level (id, nama) VALUES ('$id', '$nama')";
} else if($proses == 'ubah'){
    $sql = "UPDATE level SET nama='$nama' WHERE id='$id'";
}

// Eksekusi query
if(mysqli_query($koneksi, $sql)){
    header('Location: index.php?hal=level_list');
} else {
    echo "Terjadi kesalahan: " . mysqli_error($koneksi);
}
?>