<?php
session_start();

/* ✅ Already logged in users redirect */
if (isset($_SESSION['email'])) {
    header("location: success.php");
    exit;
}

/* role handler */
$role = $_GET['role'] ?? 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Digital Crime Evidence Storage System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        /* Banner Black Side Background */
        #bannerCarousel {
            background-color: #000; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        #bannerCarousel .carousel-item img {
            height: 500px;
            object-fit: contain;
            width: 100%;
        }

        /* Professional Typography */
        .hero-title {
            font-size: 2.8rem;
            font-weight: 800;
            background: linear-gradient(90deg, #0d6efd, #0a4da2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .security-badge {
            background: #f8f9fa;
            border-left: 4px solid #0d6efd;
            padding: 15px;
            border-radius: 8px;
        }

        @media (max-width: 768px) {
            #bannerCarousel .carousel-item img { height: 300px; }
            .hero-title { font-size: 2rem; }
        }
    </style>
</head>
<body>

<?php include('includes/header.php'); ?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php if($role=='home') echo 'active'; ?>" href="index.php?role=home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php if($role=='admin') echo 'active'; ?>" href="index.php?role=admin">Admin Login </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php if($role=='officer') echo 'active'; ?>" href="index.php?role=officer">Officer Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about.php">About Us</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<?php if($role == 'home'){ ?>
<div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2500">
    <div class="carousel-inner">
        <div class="carousel-item active"><img src="img/banner1.jpg" class="d-block w-100"></div>
        <div class="carousel-item"><img src="img/banner2.jpg" class="d-block w-100"></div>
        <div class="carousel-item"><img src="img/banner3.jpg" class="d-block w-100"></div>
        <div class="carousel-item"><img src="img/banner4.jpg" class="d-block w-100"></div>
        <div class="carousel-item"><img src="img/banner5.jpg" class="d-block w-100"></div>
        <div class="carousel-item"><img src="img/banner6.jpg" class="d-block w-100"></div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>
<?php } ?>

<div class="container my-5" style="min-height: 450px;">

<?php
/* --- HOME DESIGN --- */
if ($role == 'home') {
?>
    <div class="row align-items-center py-4">
        <div class="col-lg-6">
            <h1 class="hero-title mb-3">Securing the Digital Chain of Custody</h1>
            <p class="lead text-secondary mb-4">
                The DCESS Portal provides a high-security environment for Law Enforcement to manage 
                digital forensic assets. Every file is protected by institutional-grade encryption.
            </p>
            
            <div class="security-badge mb-3 d-flex align-items-center">
                <i class="bi bi-shield-lock-fill text-primary fs-2 me-3"></i>
                <div>
                    <strong class="d-block">Data Integrity Guaranteed</strong>
                    <span class="small text-muted">All evidence is hashed with SHA-256 upon entry.</span>
                </div>
            </div>
            
            <div class="security-badge d-flex align-items-center">
                <i class="bi bi-journal-check text-success fs-2 me-3"></i>
                <div>
                    <strong class="d-block">Audit-Ready Documentation</strong>
                    <span class="small text-muted">Automatically generates court-admissible custody reports.</span>
                </div>
            </div>
        </div>
        <div class="col-lg-6 text-center d-none d-lg-block">
            <div class="p-5">
                <i class="bi bi-database-fill-lock text-primary shadow-sm" style="font-size: 10rem; opacity: 0.1; position: absolute; z-index: -1;"></i>
                <img src="https://img.icons8.com/clouds/500/000000/security-configuration.png" class="img-fluid" style="max-width: 80%" alt="Forensic Security">
            </div>
        </div>
    </div>
<?php
}

/* --- ADMIN LOGIN --- */
if ($role == 'admin') {
?>
<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card p-4 shadow-sm border-0 border-top border-success border-4">
            <h4 class="text-center mb-4 text-success fw-bold">Admin Portal Login</h4>
            <form method="POST" action="login_submit.php">
                <input type="hidden" name="role" value="admin">
                <div class="mb-3">
                    <input type="email" name="email" class="form-control py-2" placeholder="Admin Email" required>
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control py-2" placeholder="Secret Password" required>
                </div>
                <button class="btn btn-success w-100 py-2">Secure Access</button>
            </form>
        </div>
    </div>
</div>
<?php }

/* --- OFFICER LOGIN --- */
if ($role == 'officer') {
?>
<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card p-4 shadow-sm border-0 border-top border-primary border-4">
            <h4 class="text-center mb-4 text-primary fw-bold">Officer Login</h4>
            <form method="POST" action="login_submit.php">
                <input type="hidden" name="role" value="officer">
                <div class="mb-3">
                    <input type="email" name="email" class="form-control py-2" placeholder="Officer ID / Email" required>
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control py-2" placeholder="Password" required>
                </div>
                <button class="btn btn-primary w-100 py-2">Authenticate</button>
            </form>
        </div>
    </div>
</div>
<?php } ?>

</div>

<?php include('includes/footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> index.php