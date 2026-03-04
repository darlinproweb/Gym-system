<?php require_once 'views/layout/header.php'; ?>

<div class="page-header">
    <h1>Gestión de Pagos</h1>
    <a href="<?php echo BASE_URL; ?>payment/create" class="btn btn-primary"><i class="fas fa-plus"></i> Registrar Nuevo Pago</a>
</div>

<div class="search-container" style="margin-bottom: 1.5rem; display: flex; gap: 10px; flex-wrap: wrap;">
    <input type="text" id="searchInput" class="form-control" placeholder="Buscar por cliente, método o nota..." onkeyup="filterTable()" style="flex: 1; min-width: 200px;">
    
    <div style="display: flex; gap: 5px; align-items: center;">
        <label for="startDate" style="color: var(--muted-color); font-size: 0.9rem;">Desde:</label>
        <input type="date" id="startDate" class="form-control" onchange="filterTable()" style="width: auto;">
        
        <label for="endDate" style="color: var(--muted-color); font-size: 0.9rem; margin-left: 10px;">Hasta:</label>
        <input type="date" id="endDate" class="form-control" onchange="filterTable()" style="width: auto;">
    </div>
</div>

<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Monto</th>
                <th>Método</th>
                <th>Nota</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($data['payments'])): ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: var(--muted-color)">No hay pagos registrados.</td>
                </tr>
            <?php
else: ?>
                <?php foreach ($data['payments'] as $payment): ?>
                    <tr data-date="<?php echo $payment->payment_date; ?>">
                        <td><?php echo date('d M, Y', strtotime($payment->payment_date)); ?></td>
                        <td style="font-weight: 500;"><a href="<?php echo BASE_URL; ?>client/show/<?php echo $payment->client_id; ?>" style="color:white; text-decoration:none;"><?php echo $payment->client_name; ?></a></td>
                        <td style="color: var(--success-color); font-weight: bold;">$<?php echo number_format($payment->amount, 2); ?></td>
                        <td><span class="badge badge-active"><?php echo $payment->method; ?></span></td>
                        <td style="color: #aaa;"><?php echo $payment->note ?: '-'; ?></td>
                    </tr>
                <?php
    endforeach; ?>
            <?php
endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'views/layout/footer.php'; ?>
