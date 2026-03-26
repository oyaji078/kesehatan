<?php
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Sistem Informasi Kesehatan' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(135deg, #111F35 0%, #1a2a4e 100%); border-bottom: 3px solid #F63049;">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php" style="color: #F63049 !important;">
                <i class="bi bi-hospital"></i> ABIPUTRA CARE
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Data Master
                        </a>
                        <ul class="dropdown-menu" style="background: rgba(17, 31, 53, 0.95); border: 1px solid #F63049;">
                            <li><a class="dropdown-item" href="pasien.php" style="color: #fff;">Data Pasien</a></li>
                            <li><a class="dropdown-item" href="dokter.php" style="color: #fff;">Data Dokter</a></li>
                            <li><a class="dropdown-item" href="rekam_medis.php" style="color: #fff;">Rekam Medis</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link" style="color: #F63049; font-weight: 600;">Hi, <?= $_SESSION['nama_lengkap'] ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php" style="color: #F63049;"><i class="bi bi-box-arrow-right"></i> Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container-fluid my-4">
