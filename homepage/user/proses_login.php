<?php
session_start();
include_once '../koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = mysqli_query($koneksi, $sql);
$user = mysqli_fetch_assoc($result);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
    </style>
</head>
<body>
    <script>
        <?php if($user): ?>
            <?php 
                // Set session jika berhasil
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
            ?>
            // Animasi Login Sukses
            Swal.fire({
                icon: 'success',
                title: 'Welcome Back!',
                text: 'Halo <?= $user['username'] ?>, kamu berhasil login.',
                showConfirmButton: false,
                timer: 2000, // Durasi animasi 2 detik
                timerProgressBar: true,
                backdrop: `rgba(44, 62, 80, 0.5)` // Background agak gelap elegan
            }).then(() => {
                window.location.href = '../index.php?hal=main';
            });

        <?php else: ?>
            // Animasi Login Gagal
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal!',
                text: 'Username atau Password salah. Coba lagi ya!',
                confirmButtonColor: '#e74c3c', // Warna merah khas tema Flatly
                confirmButtonText: 'Kembali'
            }).then(() => {
                window.location.href = '../index.php?hal=login';
            });
        <?php endif; ?>
    </script>
</body>
</html>