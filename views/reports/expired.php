<?php require_once 'views/layout/header.php'; ?>

<div class="page-header">
    <h1><?php echo $data['title']; ?></h1>
    <a href="<?php echo BASE_URL; ?>dashboard" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Dashboard</a>
</div>

<div class="table-container">
    <div style="margin-bottom: 20px;">
        <p style="color: var(--muted-color);"><i class="fas fa-info-circle"></i> Lista de clientes cuya membresía ya ha caducado. Es recomendable contactarlos para gestionar su renovación.</p>
    </div>
    
    <table class="table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Fecha de Vencimiento</th>
                <th>Días de Retraso</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($data['clients'])): ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: var(--success-color);"><i class="fas fa-check-circle"></i> No hay clientes con membresía vencida.</td>
                </tr>
            <?php
else: ?>
                <?php
    $today = strtotime(date('Y-m-d'));
    foreach ($data['clients'] as $client):
        $end_date = strtotime($client->membership_end);
        $days_diff = abs(round(($end_date - $today) / (60 * 60 * 24)));
?>
                    <tr style="border-left: 3px solid var(--danger-color);">
                        <td style="font-weight: 500;"><a href="<?php echo BASE_URL; ?>client/show/<?php echo $client->id; ?>" style="color:white; text-decoration:none;"><?php echo $client->name; ?></a></td>
                        <td><?php echo $client->phone ?: '-'; ?></td>
                        <td style="color: var(--danger-color); font-weight: bold;"><?php echo date('d M, Y', strtotime($client->membership_end)); ?></td>
                        <td style="color: var(--warning-color);"><?php echo $days_diff; ?> días</td>
                        <td>
                            <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $client->phone); ?>" target="_blank" class="btn btn-success" style="background-color: #25D366; color: white; padding: 0.3rem 0.6rem; font-size: 0.8rem; margin-right: 5px;" title="Contactar por WhatsApp"><i class="fab fa-whatsapp"></i></a>
                            <a href="<?php echo BASE_URL; ?>payment/create/<?php echo $client->id; ?>" class="btn btn-primary" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;"><i class="fas fa-dollar-sign"></i> Renovar</a>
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
