<?php
session_start();
include_once 'koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Home Page - Tugas 1</title>
    <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.2/dist/flatly/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        /* Tambahkan min-vh-100 agar body setinggi layar */
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: #f8f9fa; 
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .card { transition: transform 0.3s ease, box-shadow 0.3s ease; border: none; }
        .card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important; }
        .btn-primary { border-radius: 30px; padding: 10px 25px; transition: 0.3s; }
        .btn-primary:hover { transform: scale(1.05); }
        /* Navbar animation */
        .navbar-nav .nav-link { position: relative; }
        .navbar-nav .nav-link::after { content: ''; position: absolute; width: 0; height: 2px; bottom: 0; left: 0; background-color: #fff; transition: 0.3s; }
        .navbar-nav .nav-link:hover::after { width: 100%; }
        
        /* Hilangkan padding bawah berlebih pada kolom konten */
        .col-md-9 { padding-bottom: 0 !important; }
    </style>
</head>
<body>
    <div class="container-fluid mt-3 d-flex flex-column flex-grow-1">
        
        <div class="row">
            <div class="col-md-12">
                <?php include_once 'layout/header.php'; ?>
            </div>
        </div>

        <div class="row mb-1"> 
            <div class="col-md-12">
                <?php include_once 'layout/menu.php'; ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3">
                <?php include_once 'layout/sidebar.php'; ?>
            </div>

          <div class="col-md-9">
        <?php
        // 1. DAFTAR HALAMAN PUBLIK (Bisa dibuka siapa saja)
        // Pastikan 'home' ada di sini
        $public_pages = ['main', 'home', 'studies_list', 'studies_detail', 'level_list', 'level_detail', 'about', 'contact', 'login','register'];

        // 2. DEFAULT HALAMAN: Set ke 'main'
        $hal = isset($_REQUEST['hal']) ? $_REQUEST['hal'] : 'main';

        // 3. LOGIKA PROTEKSI
        if (!isset($_SESSION['username']) && !in_array($hal, $public_pages)) {
            $hal = 'main'; 
        }

        // 4. INCLUDE FILE
        if(file_exists('pages/' . $hal . '.php')){
            include_once 'pages/' . $hal . '.php';
        } else if(file_exists('user/' . $hal . '.php')){
            include_once 'user/' . $hal . '.php';
        } else {
            include_once 'pages/main.php';
        }
        ?>
        </div>
        </div>

        <div class="row mt-auto pt-4"> 
            <div class="col-md-12">
                <?php include_once 'layout/footer.php'; ?>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        AOS.init({ duration: 1000, once: true });
    </script>
</body>
</html>