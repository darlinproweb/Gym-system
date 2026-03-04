<?php require_once 'views/layout/header.php'; ?>

<div class="page-header">
    <h1>Nuevo Cliente</h1>
    <a href="<?php echo BASE_URL; ?>client" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
</div>

<div class="form-card">
    <form action="<?php echo BASE_URL; ?>client/create" method="POST">
        <div class="form-group">
            <label for="name">Nombre Completo *</label>
            <input type="text" name="name" class="form-control" value="<?php echo $data['name']; ?>" required>
            <span style="color:var(--danger-color); font-size: 0.8rem;"><?php echo $data['name_err']; ?></span>
        </div>
        <div class="form-group">
            <label for="phone">Teléfono</label>
            <input type="text" name="phone" class="form-control" value="<?php echo $data['phone']; ?>">
        </div>
        <div class="form-group">
            <label for="age">Edad</label>
            <input type="number" name="age" class="form-control" value="<?php echo $data['age']; ?>" min="1" max="120">
        </div>
        <div class="form-group">
            <label for="join_date">Fecha de Inscripción *</label>
            <input type="date" name="join_date" class="form-control" value="<?php echo $data['join_date']; ?>" required>
        </div>
        
        <button type="submit" class="btn btn-primary" style="margin-top: 10px;">Guardar Cliente</button>
    </form>
</div>

<?php require_once 'views/layout/footer.php'; ?>
