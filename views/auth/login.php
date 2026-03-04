<?php require_once 'views/layout/header.php'; ?>

<div class="auth-container">
    <div class="auth-card">
        <h2>Bienvenido a GymPro</h2>
        <form action="<?php echo BASE_URL; ?>auth/login" method="POST">
            <div class="form-group">
                <label for="username">Usuario</label>
                <input type="text" name="username" class="form-control <?php echo(!empty($data['username_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['username']; ?>">
                <span style="color:var(--danger-color); font-size: 0.8rem;"><?php echo $data['username_err']; ?></span>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" name="password" class="form-control <?php echo(!empty($data['password_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['password']; ?>">
                <span style="color:var(--danger-color); font-size: 0.8rem;"><?php echo $data['password_err']; ?></span>
            </div>
            <button type="submit" class="btn btn-primary">Ingresar al Sistema</button>
        </form>
    </div>
</div>

<?php require_once 'views/layout/footer.php'; ?>
