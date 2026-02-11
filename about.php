<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us | Digital Crime Evidence Storage</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/main.css">
    <style>
        .feature-box {
            transition: transform 0.3s;
            border-radius: 15px;
        }
        .feature-box:hover {
            transform: translateY(-10px);
        }
        .section-title {
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background-color: #0d6efd;
        }
    </style>
</head>
<body class="bg-light">

<?php include('includes/header.php'); ?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="admin_login.php">Admin Login</a></li>
                <li class="nav-item"><a class="nav-link" href="officer_login.php">Officer Login</a></li>
                <li class="nav-item"><a class="nav-link active" href="about.php">About Us</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="row mb-5 text-center">
        <div class="col-md-10 mx-auto">
            <h1 class="fw-bold text-dark section-title">About Our Forensic System</h1>
            <p class="lead text-secondary">The Digital Crime Evidence Storage System (DCESS) is a specialized framework designed to maintain the sanctity of digital evidence from the point of collection to the courtroom.</p>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card h-100 feature-box shadow-sm border-0 p-4">
                <div class="text-primary mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-shield-check" viewBox="0 0 16 16">
                        <path d="M8 14.933a.615.615 0 0 0 .1-.025c.076-.023.174-.061.294-.118.24-.113.547-.29.893-.533a10.726 10.726 0 0 0 2.287-2.233c1.527-1.997 2.807-5.031 2.253-9.188a.48.48 0 0 0-.328-.39c-.651-.213-1.75-.56-2.837-.855C9.552 1.29 8.531 1.067 8 1.067v13.866zM5.072.56C6.157.265 7.31 0 8 0s1.843.265 2.928.56c1.11.3 2.229.655 2.887.87a1.54 1.54 0 0 1 1.044 1.262c.596 4.477-.787 7.795-2.465 9.99a11.775 11.775 0 0 1-2.517 2.453 7.159 7.159 0 0 1-1.048.625c-.28.132-.581.24-.829.24s-.548-.108-.829-.24a7.158 7.158 0 0 1-1.048-.625 11.777 11.777 0 0 1-2.517-2.453C1.928 10.487.545 7.169 1.141 2.692A1.54 1.54 0 0 1 2.185 1.43 62.456 62.456 0 0 1 5.072.56z"/>
                    </svg>
                </div>
                <h5 class="fw-bold">Integrity Assurance</h5>
                <p class="text-muted small">Utilizing advanced hashing algorithms to ensure that digital files remain unchanged from the original moment of capture.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 feature-box shadow-sm border-0 p-4">
                <div class="text-success mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-diagram-3" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M6 3.5A1.5 1.5 0 0 1 7.5 2h1A1.5 1.5 0 0 1 10 3.5v1A1.5 1.5 0 0 1 8.5 6v1H14a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-1 0V8h-5v.5a.5.5 0 0 1-1 0V8h-5v.5a.5.5 0 0 1-1 0v-1A.5.5 0 0 1 2 7h5.5V6A1.5 1.5 0 0 1 6 4.5v-1z"/>
                    </svg>
                </div>
                <h5 class="fw-bold">Chain of Custody</h5>
                <p class="text-muted small">Every access request, download, and modification is recorded in an immutable log, providing a transparent history for legal scrutiny.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 feature-box shadow-sm border-0 p-4">
                <div class="text-danger mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-file-earmark-lock" viewBox="0 0 16 16">
                        <path d="M10 7v1.076c.54.166 1 .597 1 1.224v2.4c0 .816-.781 1.3-1.5 1.3h-3c-.719 0-1.5-.484-1.5-1.3V9.3c0-.627.46-1.058 1-1.224V7a2 2 0 1 1 4 0zM7 7v1h2V7a1 1 0 0 0-2 0z"/>
                        <path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z"/>
                    </svg>
                </div>
                <h5 class="fw-bold">Role-Based Access</h5>
                <p class="text-muted small">Granular permission settings ensure that only authorized Admin and Investigative Officers can view specific evidence folders.</p>
            </div>
        </div>
    </div>

    <div class="row align-items-center mt-5 p-4 bg-white rounded shadow-sm">
        <div class="col-md-6">
            <h3 class="fw-bold text-dark">Our Mission</h3>
            <p class="text-secondary">In an era where digital crimes are evolving rapidly, our mission is to provide law enforcement agencies with a centralized, reliable, and high-performance repository. We aim to eliminate the risks of data loss, physical damage to evidence, and unauthorized tampering.</p>
            <ul class="list-unstyled">
                <li><i class="bi bi-check-circle-fill text-primary"></i> 24/7 Secure Evidence Access</li>
                <li><i class="bi bi-check-circle-fill text-primary"></i> Advanced Search & Tagging</li>
                <li><i class="bi bi-check-circle-fill text-primary"></i> Court-Ready Audit Reports</li>
            </ul>
        </div>
        <div class="col-md-6 text-center">
            
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>