<?php require_once 'views/layout/header.php'; ?>

<div class="page-header">
    <h1>Perfil: <?php echo $data['client']->name; ?></h1>
    <a href="<?php echo BASE_URL; ?>client" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
</div>

<div style="display: flex; gap: 2rem; flex-wrap: wrap;">
    <div style="flex: 1; min-width: 300px;">
        <div class="card" style="margin-bottom: 2rem;">
            <h3><i class="fas fa-user"></i> Información del Cliente</h3>
            <div style="margin-top: 1.5rem; line-height: 2;">
                <p><span style="color:var(--muted-color)">Teléfono:</span> <?php echo $data['client']->phone ?: 'No registrado'; ?></p>
                <p><span style="color:var(--muted-color)">Edad:</span> <?php echo $data['client']->age ?: 'No registrada'; ?></p>
                <p><span style="color:var(--muted-color)">Inscripción:</span> <?php echo date('d M, Y', strtotime($data['client']->join_date)); ?></p>
                
                <?php
$status_class = '';
$status_text = '';
$today = strtotime(date('Y-m-d'));

if (!$data['client']->membership_end) {
    $status_class = 'badge-secondary';
    $status_text = 'Sin membresía';
}
else {
    $end_date = strtotime($data['client']->membership_end);
    $days_diff = round(($end_date - $today) / (60 * 60 * 24));

    if ($days_diff < 0) {
        $status_class = 'badge-danger';
        $status_text = 'Vencida';
    }
    elseif ($days_diff <= 3) {
        $status_class = 'badge-warning';
        $status_text = 'Por vencer (' . $days_diff . 'd)';
    }
    else {
        $status_class = 'badge-active';
        $status_text = 'Activa (' . $days_diff . 'd restantes)';
    }
}
?>
                <p><span style="color:var(--muted-color)">Vencimiento:</span> 
                    <?php echo $data['client']->membership_end ? date('d M, Y', strtotime($data['client']->membership_end)) : 'N/A'; ?>
                </p>
                <p><span style="color:var(--muted-color)">Estado:</span> <span class="badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span></p>
            </div>
            <div style="margin-top: 2rem;">
                <a href="<?php echo BASE_URL; ?>payment/create/<?php echo $data['client']->id; ?>" class="btn btn-primary"><i class="fas fa-dollar-sign"></i> Registrar Pago</a>
            </div>
        </div>
    </div>
    
    <div style="flex: 2; min-width: 300px;">
        <div class="table-container">
            <h2 style="font-size: 1.2rem; margin-bottom: 1.5rem;">Historial de Pagos</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Monto</th>
                        <th>Método</th>
                        <th>Nota</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['payments'])): ?>
                        <tr><td colspan="4" style="text-align: center; color: var(--muted-color)">No hay pagos registrados.</td></tr>
                    <?php
else: ?>
                        <?php foreach ($data['payments'] as $payment): ?>
                            <tr>
                                <td><?php echo date('d M, Y', strtotime($payment->payment_date)); ?></td>
                                <td style="color: var(--success-color); font-weight: bold;">$<?php echo number_format($payment->amount, 2); ?></td>
                                <td><?php echo $payment->method; ?></td>
                                <td><?php echo $payment->note ?: '-'; ?></td>
                            </tr>
                        <?php
    endforeach; ?>
                    <?php
endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'views/layout/footer.php'; ?>
