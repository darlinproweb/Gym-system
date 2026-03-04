<?php require_once 'views/layout/header.php'; ?>

<div class="page-header">
    <h1>Registrar Pago</h1>
    <a href="<?php echo BASE_URL; ?>payment" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
</div>

<div class="form-card">
    <div class="alert alert-success" style="background-color: rgba(42, 157, 143, 0.1); border-color: rgba(42, 157, 143, 0.5)">
        <i class="fas fa-info-circle"></i> Al registrar un pago, la membresía del cliente se extenderá automáticamente por 30 días.
    </div>
    
    <form action="<?php echo BASE_URL; ?>payment/create" method="POST">
        <div class="form-group">
            <label for="client_id">Cliente *</label>
            <select name="client_id" class="form-control" required style="background-color: #2d2d2d;">
                <option value="">Seleccione un cliente...</option>
                <?php foreach ($data['clients'] as $client): ?>
                    <option value="<?php echo $client->id; ?>" <?php echo($data['client_id'] == $client->id) ? 'selected' : ''; ?>>
                        <?php echo $client->name; ?> 
                        <?php echo($client->membership_end && strtotime($client->membership_end) < strtotime(date('Y-m-d'))) ? '(Vencido)' : ''; ?>
                    </option>
                <?php
endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="amount">Monto *</label>
            <div style="display: flex; align-items: center;">
                <span style="font-size: 1.5rem; color: #fff; margin-right: 10px;">$</span>
                <input type="number" step="0.01" name="amount" class="form-control" value="<?php echo $data['amount']; ?>" style="font-size: 1.2rem; font-weight: bold; color: var(--success-color);" required>
            </div>
            <span style="color:var(--danger-color); font-size: 0.8rem;"><?php echo $data['amount_err']; ?></span>
        </div>
        
        <div class="form-group">
            <label for="payment_date">Fecha de Pago *</label>
            <input type="date" name="payment_date" class="form-control" value="<?php echo $data['payment_date']; ?>" required>
        </div>
        
        <div class="form-group">
            <label for="method">Método de Pago *</label>
            <select name="method" class="form-control" required style="background-color: #2d2d2d;">
                <option value="Efectivo" <?php echo($data['method'] == 'Efectivo') ? 'selected' : ''; ?>>Efectivo</option>
                <option value="Transferencia" <?php echo($data['method'] == 'Transferencia') ? 'selected' : ''; ?>>Transferencia</option>
                <option value="Tarjeta" <?php echo($data['method'] == 'Tarjeta') ? 'selected' : ''; ?>>Tarjeta de Crédito/Débito</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="note">Nota (Opcional)</label>
            <textarea name="note" class="form-control" rows="3"><?php echo $data['note']; ?></textarea>
        </div>
        
        <button type="submit" class="btn btn-primary" style="margin-top: 10px; font-size: 1.1rem; padding: 1rem;"><i class="fas fa-check"></i> Procesar Pago</button>
    </form>
</div>

<?php require_once 'views/layout/footer.php'; ?>
