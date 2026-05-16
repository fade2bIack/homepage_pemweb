<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm rounded-4 mb-1 px-3 py-2">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index.php?hal=main">
      <span class="bg-white text-primary px-2 py-1 rounded-3 me-2">My</span>Homepage
    </a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarColor01" aria-controls="navbarColor01" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarColor01">
      <ul class="navbar-nav me-auto gap-1">
        <li class="nav-item">
          <a class="nav-link rounded-3 px-3" href="index.php?hal=home">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link rounded-3 px-3" href="index.php?hal=about">About Me</a>
        </li>
        <li class="nav-item">
          <a class="nav-link rounded-3 px-3" href="index.php?hal=contact">Contact Me</a>
        </li>
        
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle rounded-3 px-3" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">My Studies</a>
          <div class="dropdown-menu rounded-3 shadow border-0 mt-2">
            <a class="dropdown-item" href="index.php?hal=level_list">Level Pendidikan</a>
            <a class="dropdown-item" href="index.php?hal=studies_list">Data Studies</a>
          </div>
        </li>
      </ul>
      
      <ul class="navbar-nav ms-auto">
        <?php if(isset($_SESSION['username'])): ?>
          <li class="nav-item d-flex align-items-center">
    <span class="text-white me-3 fs-5">
        Hi, <strong><?= $_SESSION['username'] ?></strong>
        
        <?php if(isset($_SESSION['role'])): ?>
            <span class="badge bg-light text-primary ms-2 px-3 py-2 text-uppercase rounded-pill shadow-sm align-middle fs-6">
                <?= $_SESSION['role'] ?>
            </span>
        <?php endif; ?>
    </span>
    
    <a href="user/logout.php" class="btn btn-outline-light px-4 py-2 shadow-sm rounded-pill fw-bold">Logout</a>
</li>
        <?php else: ?>
          <li class="nav-item d-flex gap-2">
            <a href="index.php?hal=login" class="btn btn-light text-primary btn-sm px-4 fw-bold shadow-sm rounded-pill">Login</a>
            <a href="index.php?hal=register" class="btn btn-outline-light btn-sm px-4 fw-bold shadow-sm rounded-pill">Sign Up</a>
          </li>
        <?php endif; ?>
      </ul>
      
    </div>
  </div>
</nav>