<div class="row g-4" data-aos="fade-up">
    <div class="col-md-12 mb-2">
        <div class="p-4 bg-white rounded-4 shadow-sm border-start border-primary border-4">
            <h3 class="fw-bold mb-1">Selamat Datang di Portal Portfolio</h3>
            <p class="text-muted mb-0">Silakan pilih menu di bawah ini untuk menjelajahi informasi.</p>
        </div>
    </div>

    <div class="col-md-4">
        <a href="index.php?hal=home" class="text-decoration-none">
            <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4">
                <div class="card-body">
                    <i class="bi bi-person-vcard text-primary mb-3" style="font-size: 3rem;"></i>
                    <h5 class="fw-bold text-dark">Beranda Profil</h5>
                    <p class="small text-muted">Lihat biodata singkat dan perkenalan saya.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="index.php?hal=studies_list" class="text-decoration-none">
            <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4">
                <div class="card-body">
                    <i class="bi bi-mortarboard text-success mb-3" style="font-size: 3rem;"></i>
                    <h5 class="fw-bold text-dark">Riwayat Studi</h5>
                    <p class="small text-muted">Eksplorasi daftar sekolah dan instansi pendidikan.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="index.php?hal=contact" class="text-decoration-none">
            <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4">
                <div class="card-body">
                    <i class="bi bi-envelope-paper text-warning mb-3" style="font-size: 3rem;"></i>
                    <h5 class="fw-bold text-dark">Hubungi Saya</h5>
                    <p class="small text-muted">Kirim pesan atau hubungi lewat kontak sosial media.</p>
                </div>
            </div>
        </a>
    </div>

    <?php if(!isset($_SESSION['username'])): ?>
    <div class="col-md-12">
        <div class="alert alert-light border-0 shadow-sm rounded-4 p-3 d-flex align-items-center">
            <i class="bi bi-info-circle-fill text-primary me-3 fs-4"></i>
            <span class="small text-muted">
                Anda sedang dalam mode <strong>Tamu</strong>. Beberapa fitur manajemen data hanya tersedia setelah Anda <a href="index.php?hal=login" class="fw-bold text-primary text-decoration-none">Login sebagai Admin</a>.
            </span>
        </div>
    </div>
    <?php endif; ?>
</div>