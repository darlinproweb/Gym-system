<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/css/style.css">
</head>
<body>
    <?php if (isset($_SESSION['user_id'])): ?>
        <nav class="sidebar">
            <h2>GYMPRO<span style="color:white">.</span></h2>
            <ul>
                <li><a href="<?php echo BASE_URL; ?>dashboard"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                <li><a href="<?php echo BASE_URL; ?>client"><i class="fas fa-users"></i> Clientes</a></li>
                <li><a href="<?php echo BASE_URL; ?>payment"><i class="fas fa-money-bill-wave"></i> Pagos</a></li>
                <li><a href="<?php echo BASE_URL; ?>report/expired"><i class="fas fa-exclamation-triangle"></i> Vencidos</a></li>
                <li><a href="<?php echo BASE_URL; ?>setting"><i class="fas fa-cog"></i> Configuración</a></li>
                <li><a href="<?php echo BASE_URL; ?>backup"><i class="fas fa-cloud-download-alt"></i> BackUp</a></li>
                <li style="margin-top: 50px;"><a href="<?php echo BASE_URL; ?>auth/logout" style="color: var(--danger-color)"><i class="fas fa-sign-out-alt"></i> Salir</a></li>
            </ul>
        </nav>
        <main class="main-content">
            <?php if (isset($_SESSION['msg'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $_SESSION['msg'];
        unset($_SESSION['msg']); ?>
                </div>
            <?php
    endif; ?>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger" style="background: rgba(255, 78, 78, 0.1); color: var(--danger-color); padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid var(--danger-color);">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error'];
        unset($_SESSION['error']); ?>
                </div>
            <?php
    endif; ?>
        <?php
endif; ?>
