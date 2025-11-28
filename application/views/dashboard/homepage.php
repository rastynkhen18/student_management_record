

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Record Management System</title>
   
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    
    <style>
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background-color: #f8f9fa;
            min-height: 100vh;
        }

        .custom-navbar {
            background-color: #1a75b8 !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 12px 0;
        }

        .navbar-brand img {
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            text-decoration: none !important;
            color: white !important;
        }

        .navbar-brand h4 {
            margin: 0;
            margin-left: 15px;
            font-weight: 600;
            color: white;
        }

        .nav-link-custom {
            color:blue !important;
           
            font-weight: 500;
            text-decoration: none;
            padding: 8px 20px;
            border-radius: 6px;
            transition: background-color 0.3s ease;
        }

        .nav-link-custom:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white !important;
            text-decoration: none !important;
        }

        .hero-section {
            min-height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 0;
        }

        .hero-logo {
            max-width: 200px;
            border-radius: 16px;
            /* box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15); */
            margin-bottom: 2rem;
        }

        .hero-title {
            color: #1a75b8;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .hero-description {
            color: #6c757d;
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        .btn-custom {
            background-color: #1a75b8;
            border-color: #1a75b8;
            padding: 12px 30px;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            background-color: #15609a;
            border-color: #15609a;
            box-shadow: 0 4px 12px rgba(26, 117, 184, 0.3);
        }
    </style>
</head>
<body>
    
    <nav class="navbar navbar-expand-lg custom-navbar">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="<?= base_url('assets/icp_logo.png') ?>" alt="ICP Logo" width="60" height="60">
                <h4>Student Record Management</h4>
            </a>
            
             <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="btn btn-primary" href="<?php echo site_url('grant_access/index'); ?>">Grant Access</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
     
    
    <main class="hero-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 text-center">
                    <img src="<?= base_url('assets/icp_logo.png') ?>" alt="ICP Logo" class="img-fluid hero-logo">
                    <h1 class="display-4 hero-title">Welcome to ICP Student Records</h1>
                    <p class="lead hero-description">
                        Log in to access Student Records. You must be logged in to add, edit or delete records.
                    </p>
                    <a href="<?php echo site_url('login'); ?>" class="btn btn-primary btn-lg btn-custom">
                        Login to Continue
                    </a>
                </div>
            </div>
        </div>
    </main>

    
    <script src="<?= base_url('assets/js/jquery.js') ?>"></script>
    <script src="<?= base_url('assets/js/popper.js') ?>"></script>
    <script src="<?= base_url('assets/js/bootstrap.min.js') ?>"></script>
</body>
</html>