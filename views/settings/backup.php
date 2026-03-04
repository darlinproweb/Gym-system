<?php require_once 'views/layout/header.php'; ?>

<div class="page-header">
    <h1><i class="fas fa-cloud-download-alt"></i> BackUp y Seguridad</h1>
    <a href="<?php echo BASE_URL; ?>backup/create" class="btn btn-primary" style="background-color: var(--success-color);"><i class="fas fa-database"></i> Generar Nuevo BackUp</a>
</div>

<div class="alert" style="background-color: rgba(42, 157, 143, 0.1); border-left: 4px solid var(--success-color); margin-bottom: 2rem;">
    <p><i class="fas fa-info-circle"></i> <strong>Nota:</strong> Los respaldos generados aquí puedes descargarlos directamente a tu computadora (o disco en la nube como Google Drive / OneDrive) para mayor seguridad. Formato: archivo SQL.</p>
</div>

<div class="table-container">
    <h2 style="margin-bottom: 1.5rem; font-size: 1.2rem;">Historial de Respaldos (Locales)</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Archivo</th>
                <th>Tamaño</th>
                <th>Fecha de Creación</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($data['backups'])): ?>
                <tr>
                    <td colspan="4" style="text-align: center; color: var(--muted-color)">No hay archivos de respaldo generados aún.</td>
                </tr>
            <?php
else: ?>
                <?php foreach ($data['backups'] as $backup): ?>
                    <tr>
                        <td style="font-weight: 500; color: #87bfff;"><i class="fas fa-file-code" style="margin-right:8px; color: var(--muted-color)"></i><?php echo htmlspecialchars($backup['name']); ?></td>
                        <td><span class="badge" style="background-color: #2b2b2b; color: #ccc; border: 1px solid #444;"><?php echo $backup['size']; ?></span></td>
                        <td><?php echo $backup['date']; ?></td>
                        <td style="display: flex; gap: 5px; flex-wrap: wrap;">
                            <a href="<?php echo BASE_URL; ?>backup/download/<?php echo urlencode($backup['name']); ?>" class="btn btn-primary" style="padding: 0.3rem 0.6rem; font-size: 0.8rem; background-color: var(--success-color);"><i class="fas fa-download"></i> Descargar</a>
                            
                            <form action="<?php echo BASE_URL; ?>backup/delete/<?php echo urlencode($backup['name']); ?>" method="POST" style="margin: 0;" onsubmit="return confirm('¿Seguro que deseas eliminar este respaldo de forma permanente?');">
                                <button type="submit" class="btn btn-danger" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;" title="Eliminar"><i class="fas fa-trash"></i></button>
                            </form>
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
