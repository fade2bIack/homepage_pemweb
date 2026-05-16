<?php
session_start();
include_once '../koneksi.php'; 

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password']; 
    $role = 'user'; 

    // 1. Cek dulu apakah username sudah ada yang pakai (Sudah benar pakai 'users')
    $cek_user = $koneksi->query("SELECT * FROM users WHERE username = '$username'");
    
    if ($cek_user->num_rows > 0) {
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <style>* { font-family: 'Poppins', sans-serif; }</style>
        <script>
            window.onload = function() {
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops...',
                    text: 'Username sudah terdaftar! Pilih username lain.',
                    confirmButtonColor: '#2c3e50'
                }).then(() => {
                    window.history.back();
                });
            };
        </script>";
    } else {
        // 2. Bikin ID manual dengan mencari ID paling besar di tabel
        $cari_id = $koneksi->query("SELECT MAX(id) as max_id FROM users");
        $data_id = $cari_id->fetch_assoc();
        
        // Kalau tabel masih kosong, mulai dari ID 1. Kalau ada isinya, tambah 1 dari ID terbesar.
        $id_baru = ($data_id['max_id'] == null) ? 1 : $data_id['max_id'] + 1; 

        // 3. Masukkan ke database! (Perbaiki 'user' jadi 'users' dan masukkan $id_baru ke kolom 'id')
        $insert = $koneksi->query("INSERT INTO users (id, username, password, role) VALUES ('$id_baru', '$username', '$password', '$role')");

        if ($insert) {
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <style>* { font-family: 'Poppins', sans-serif; }</style>
            <script>
                window.onload = function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Registrasi Berhasil!',
                        text: 'Akun kamu sudah dibuat. Silakan Login!',
                        showConfirmButton: false,
                        timer: 2000,
                        timerProgressBar: true
                    }).then(() => {
                        window.location.href = '../index.php?hal=login';
                    });
                };
            </script>";
        } else {
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <style>* { font-family: 'Poppins', sans-serif; }</style>
            <script>
                window.onload = function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Terjadi kesalahan saat menyimpan data.',
                        confirmButtonColor: '#2c3e50'
                    }).then(() => {
                        window.history.back();
                    });
                };
            </script>";
        }
    }
}
?>