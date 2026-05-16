<?php
session_start();
include_once 'koneksi.php';

// Fitur Hapus
if(isset($_GET['aksi']) && $_GET['aksi'] == 'hapus'){
    $id = $_GET['id'];
    // Hapus foto lama jika ada - Folder diganti ke img/
    $cek = mysqli_query($koneksi, "SELECT foto_sekolah FROM studies WHERE id='$id'");
    $data = mysqli_fetch_assoc($cek);
    if($data['foto_sekolah']) unlink("img/".$data['foto_sekolah']);

    mysqli_query($koneksi, "DELETE FROM studies WHERE id='$id'");
    header('Location: index.php?hal=studies_list');
    exit;
}

// Tangkap Data Form
$id         = $_POST['id'];
$nama       = $_POST['nama'];
$idlevel    = $_POST['idlevel'];
$ket        = $_POST['keterangan'];
$tahun      = $_POST['tahun_lulus'];
$proses     = $_POST['proses'];

// Pengelolaan File Foto
$foto       = $_FILES['foto_sekolah']['name'];
$tmp        = $_FILES['foto_sekolah']['tmp_name'];

if($proses == 'simpan'){
    // BAGIAN DIUBAH: Hapus time()."_" agar nama file tetap asli
    $nama_foto = $foto ? $foto : "";
    if($foto) move_uploaded_file($tmp, "img/".$nama_foto); // Folder diganti ke img/

    $sql = "INSERT INTO studies (id, nama, idlevel, keterangan, tahun_lulus, foto_sekolah) 
            VALUES ('$id', '$nama', '$idlevel', '$ket', '$tahun', '$nama_foto')";

} else if($proses == 'ubah'){
    if(!empty($foto)){
        // Jika upload foto baru, hapus foto lama - Folder diganti ke img/
        $cek = mysqli_query($koneksi, "SELECT foto_sekolah FROM studies WHERE id='$id'");
        $data = mysqli_fetch_assoc($cek);
        if($data['foto_sekolah']) unlink("img/".$data['foto_sekolah']);

        // BAGIAN DIUBAH: Hapus time()."_" agar nama file tetap asli
        $nama_foto = $foto;
        move_uploaded_file($tmp, "img/".$nama_foto); // Folder diganti ke img/
        
        $sql = "UPDATE studies SET nama='$nama', idlevel='$idlevel', keterangan='$ket', 
                tahun_lulus='$tahun', foto_sekolah='$nama_foto' WHERE id='$id'";
    } else {
        // Jika tidak upload foto baru
        $sql = "UPDATE studies SET nama='$nama', idlevel='$idlevel', keterangan='$ket', 
                tahun_lulus='$tahun' WHERE id='$id'";
    }
}

if(mysqli_query($koneksi, $sql)){
    header('Location: index.php?hal=studies_list');
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>