<?php
session_start();
// Hancurkan semua session
session_destroy();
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
        // Animasi Logout
        Swal.fire({
            icon: 'info',
            title: 'Sampai Jumpa!',
            text: 'Kamu berhasil keluar dari sistem.',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true,
            iconColor: '#3498db'
        }).then(() => {
            window.location.href = '../index.php?hal=main';
        });
    </script>
</body>
</html>