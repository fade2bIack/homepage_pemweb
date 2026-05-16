<div class="row justify-content-center mt-5 mb-5" data-aos="fade-up">
    <div class="col-md-5">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <i class="bi bi-person-plus display-4 text-primary"></i>
                    <h3 class="fw-bold text-primary mt-2">Create Account</h3>
                    <p class="text-muted small">Daftar untuk mengakses fitur lengkap</p>
                </div>

                <form action="user/proses_register.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Username</label>
                        <input type="text" name="username" class="form-control rounded-pill px-3" placeholder="Masukkan username" required autofocus>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Password</label>
                        <input type="password" name="password" class="form-control rounded-pill px-3" placeholder="Buat password" required>
                    </div>
                    
                    <button type="submit" name="register" class="btn btn-primary w-100 rounded-pill fw-bold mb-3 shadow-sm">Sign Up</button>
                    
                    <div class="text-center">
                        <p class="small text-muted mb-0">Sudah punya akun? 
                            <a href="index.php?hal=login" class="text-primary fw-bold text-decoration-none">Login di sini</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>