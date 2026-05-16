<div class="card shadow-sm border-0 rounded-4 mx-auto mt-4" style="max-width: 400px;">
  <div class="card-body p-4 p-md-5">
    <div class="text-center mb-4">
      <h3 class="fw-bold text-primary">Login Form</h3>
      <p class="text-muted small">Silakan masuk menggunakan akun yang tersedia.</p>
    </div>
    
    <<form action="user/proses_login.php" method="POST">
      <div class="mb-3">
        <label class="form-label fw-bold">Username</label>
        <input type="text" name="username" class="form-control rounded-3" placeholder="Masukkan username" required>
      </div>
      <div class="mb-4">
        <label class="form-label fw-bold">Password</label>
        <input type="password" name="password" class="form-control rounded-3" placeholder="Masukkan password" required>
      </div>
      <button type="submit" class="btn btn-primary w-100 rounded-pill shadow-sm fw-bold">Masuk</button>
    </form>
  </div>
</div>