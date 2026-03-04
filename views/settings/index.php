<?php require_once 'views/layout/header.php'; ?>

<div class="page-header">
    <h1>Configuración del Gimnasio</h1>
</div>

<div class="form-card">
    <form action="<?php echo BASE_URL; ?>setting/update" method="POST">
        <div class="form-group">
            <label for="monthly_price">Precio de la Mensualidad (Inscripción) *</label>
            <input type="number" step="0.01" min="0" name="monthly_price" class="form-control" value="<?php echo htmlspecialchars($data['monthly_price'] ?? '30.00'); ?>" required>
        </div>
        
        <div class="form-group" style="margin-top: 20px;">
            <label for="backup_path">Ruta de Respaldo por Nube (Opcional)</label>
            <p style="font-size: 0.8rem; color: var(--muted-color); margin-bottom: 5px;">Ejemplo para Google Drive/OneDrive: <code>C:\Users\TuUsuario\Google Drive\GymRespaldos</code></p>
            <input type="text" name="backup_path" class="form-control" value="<?php echo htmlspecialchars($data['backup_path'] ?? ''); ?>" placeholder="Dejar en blanco para usar la carpeta por defecto del sistema">
        </div>

        <hr style="margin: 30px 0; border: 0; border-top: 1px solid #ddd;">
        
        <h3>Configuración de WhatsApp (Notificaciones Automáticas)</h3>
        <p style="font-size: 0.9rem; margin-bottom: 20px;">Configura aquí tu API local (Gimnasio WhatsApp API) o un proveedor externo. Los mensajes se pueden enviar manualmente desde la lista de clientes o Dashboard.</p>

        <div class="form-group">
            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                <input type="checkbox" name="whatsapp_enabled" value="1" <?php echo($data['whatsapp_enabled'] == '1') ? 'checked' : ''; ?>>
                Habilitar envío de notificaciones por WhatsApp
            </label>
        </div>

        <div class="form-group" style="margin-top: 20px;">
            <label for="whatsapp_api_url">API URL (Para tu API local usa: <code>http://localhost:3001</code>)</label>
            <input type="text" name="whatsapp_api_url" class="form-control" value="<?php echo htmlspecialchars($data['whatsapp_api_url'] ?? ''); ?>" placeholder="http://localhost:3001 O https://api.ultramsg.com">
        </div>

        <div class="form-group" style="margin-top: 20px;">
            <label for="whatsapp_instance_id">Instance ID <small style="font-weight:normal; color:var(--muted-color);">(Solo para proveedor externo)</small></label>
            <input type="text" name="whatsapp_instance_id" class="form-control" value="<?php echo htmlspecialchars($data['whatsapp_instance_id'] ?? ''); ?>" placeholder="Opcional si usas tu propia API">
        </div>

        <div class="form-group" style="margin-top: 20px;">
            <label for="whatsapp_token">Token <small style="font-weight:normal; color:var(--muted-color);">(Solo para proveedor externo)</small></label>
            <input type="text" name="whatsapp_token" class="form-control" value="<?php echo htmlspecialchars($data['whatsapp_token'] ?? ''); ?>" placeholder="Opcional si usas tu propia API">
        </div>

        <div class="form-group" style="margin-top: 20px;">
            <label for="whatsapp_message">Plantilla del Mensaje</label>
            <p style="font-size: 0.8rem; color: var(--muted-color); margin-bottom: 5px;">Usa <code>{name}</code> para el nombre del cliente y <code>{date}</code> para la fecha de vencimiento civil.</p>
            <textarea name="whatsapp_message" class="form-control" rows="3" required><?php echo htmlspecialchars($data['whatsapp_message'] ?? 'Hola {name}, te recordamos que tu membresía vence el {date}. ¡Esperamos verte pronto por el gimnasio!'); ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="margin-top: 15px;"><i class="fas fa-save"></i> Guardar Configuración</button>
    </form>
</div>

<?php require_once 'views/layout/footer.php'; ?>
