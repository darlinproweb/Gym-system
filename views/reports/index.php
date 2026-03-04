<?php require_once 'views/layout/header.php'; ?>

<div class="page-header">
    <h1>Reportes y Estadísticas</h1>
    <a href="<?php echo BASE_URL; ?>dashboard" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Dashboard</a>
</div>

<div class="dash-cards">
    <a href="<?php echo BASE_URL; ?>report/expired" style="text-decoration: none;">
        <div class="card" style="border-left-color: var(--danger-color); cursor: pointer;">
            <h3><i class="fas fa-user-times" style="color: var(--danger-color)"></i> Clientes Vencidos</h3>
            <div class="value" style="font-size: 1.2rem; margin-top: 10px; color: #a8a8a8;">Ver detalles <i class="fas fa-arrow-right"></i></div>
        </div>
    </a>
    
    <!-- Future implementation placeholders for reports -->
    <a href="#" style="text-decoration: none; opacity: 0.5;">
        <div class="card" style="border-left-color: var(--success-color);">
            <h3><i class="fas fa-chart-bar" style="color: var(--success-color)"></i> Reporte de Ingresos</h3>
            <div class="value" style="font-size: 1.2rem; margin-top: 10px; color: #a8a8a8;">Próximamente <i class="fas fa-lock"></i></div>
        </div>
    </a>
</div>

<?php require_once 'views/layout/footer.php'; ?>
