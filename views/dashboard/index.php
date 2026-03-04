<?php require_once 'views/layout/header.php'; ?>

<div class="page-header">
    <h1>Dashboard</h1>
    <p style="color: var(--muted-color); margin-top: 5px;">Resumen general del gimnasio</p>
</div>

<div class="dash-cards">
    <div class="card" style="border-left-color: var(--success-color);">
        <h3>Clientes Activos</h3>
        <div class="value"><?php echo $data['active_clients'] ?? 0; ?></div>
        <div style="color: var(--muted-color); font-size: 0.8rem; margin-top: 10px;">
            <i class="fas fa-check-circle" style="color: var(--success-color);"></i> Membresía al día
        </div>
    </div>
    
    <div class="card" style="border-left-color: var(--warning-color);">
        <h3>Por Vencer (3 días)</h3>
        <div class="value"><?php echo $data['expiring_soon'] ?? 0; ?></div>
        <div style="color: var(--muted-color); font-size: 0.8rem; margin-top: 10px;">
            <i class="fas fa-exclamation-triangle" style="color: var(--warning-color);"></i> Próximos a vencer
        </div>
    </div>
    
    <div class="card" style="border-left-color: var(--danger-color);">
        <h3>Vencidos</h3>
        <div class="value"><?php echo $data['expired_clients'] ?? 0; ?></div>
        <div style="color: var(--muted-color); font-size: 0.8rem; margin-top: 10px;">
            <i class="fas fa-times-circle" style="color: var(--danger-color);"></i> Requieren renovación
        </div>
    </div>
    
    <div class="card" style="border-left-color: var(--primary-color);">
        <h3>Ingresos (Mes Actual)</h3>
        <div class="value">$<?php echo number_format($data['current_income'] ?? 0, 2); ?></div>
        <div style="color: var(--muted-color); font-size: 0.8rem; margin-top: 10px;">
            <i class="fas fa-money-bill-wave" style="color: var(--primary-color);"></i> Total recaudado
        </div>
    </div>
</div>

<div class="table-container" style="margin-top: 2rem;">
    <h2 style="margin-bottom: 1.5rem; font-size: 1.2rem; margin-top: 0.5rem; color: white;">Últimos Pagos Registrados</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Monto</th>
                <th>Fecha</th>
                <th>Método</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($data['recent_payments'])): ?>
                <tr>
                    <td colspan="4" style="text-align: center; color: var(--muted-color);">No hay pagos recientes registrados.</td>
                </tr>
            <?php
else: ?>
                <?php foreach ($data['recent_payments'] as $payment): ?>
                    <tr>
                        <td style="font-weight: 500; color: white;">
                            <?php echo htmlspecialchars($payment->client_name ?? 'Desconocido'); ?>
                        </td>
                        <td style="color: var(--success-color); font-weight: bold;">
                            $<?php echo number_format($payment->amount ?? 0, 2); ?>
                        </td>
                        <td style="color: #ccc;">
                            <?php echo date('d M, Y', strtotime($payment->payment_date)); ?>
                        </td>
                        <td>
                            <span class="badge" style="background-color: rgba(29, 53, 87, 0.4); color: #87bfff; border: 1px solid #1D3557;">
                                <?php echo htmlspecialchars(ucfirst($payment->method ?? 'N/A')); ?>
                            </span>
                        </td>
                    </tr>
                <?php
    endforeach; ?>
            <?php
endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'views/layout/footer.php'; ?>
