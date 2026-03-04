<?php require_once 'views/layout/header.php'; ?>

<div class="page-header">
    <h1>Gestión de Clientes</h1>
    <div style="display: flex; gap: 10px;">
        <a href="<?php echo BASE_URL; ?>notification/send" class="btn btn-secondary" title="Enviar recordatorios"><i class="fab fa-whatsapp"></i> Notificar Pendientes</a>
        <a href="<?php echo BASE_URL; ?>client/create" class="btn btn-primary"><i class="fas fa-plus"></i> Nuevo Cliente</a>
    </div>
</div>

<div class="search-container" style="margin-bottom: 1.5rem;">
    <input type="text" id="searchInput" class="form-control" placeholder="Buscar cliente, teléfono o estado..." onkeyup="filterTable()" style="max-width: 350px;">
</div>

<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Vencimiento</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data['clients'] as $client): ?>
                <?php
    $status_class = '';
    $status_text = '';
    $today = strtotime(date('Y-m-d'));

    if (!$client->membership_end) {
        $status_class = 'badge-danger';
        $status_text = 'Sin membresía';
    }
    else {
        $end_date = strtotime($client->membership_end);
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
            $status_text = 'Activa';
        }
    }
?>
                <tr>
                    <td style="font-weight: 500;"><a href="<?php echo BASE_URL; ?>client/show/<?php echo $client->id; ?>" style="color:white; text-decoration:none;"><?php echo $client->name; ?></a></td>
                    <td><?php echo $client->phone ?: '-'; ?></td>
                    <td style="color: #ccc;"><?php echo $client->membership_end ? date('d M, Y', strtotime($client->membership_end)) : 'N/A'; ?></td>
                    <td><span class="badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span></td>
                    <td style="display: flex; gap: 5px; flex-wrap: wrap;">
                        <a href="<?php echo BASE_URL; ?>client/show/<?php echo $client->id; ?>" class="btn btn-secondary" style="padding: 0.3rem 0.6rem; font-size: 0.8rem; background-color: #17a2b8;" title="Ver Perfil"><i class="fas fa-user-circle"></i> Perfil</a>
                        <a href="<?php echo BASE_URL; ?>payment/create/<?php echo $client->id; ?>" class="btn btn-primary" style="padding: 0.3rem 0.6rem; font-size: 0.8rem; width: auto;"><i class="fas fa-dollar-sign"></i> Pagar</a>
                        <a href="<?php echo BASE_URL; ?>client/edit/<?php echo $client->id; ?>" class="btn btn-secondary" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;" title="Editar"><i class="fas fa-edit"></i></a>
                        <form action="<?php echo BASE_URL; ?>client/delete/<?php echo $client->id; ?>" method="POST" style="margin: 0;" onsubmit="return confirmDelete();">
                            <button type="submit" class="btn btn-danger" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;" title="Eliminar"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php
endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once 'views/layout/footer.php'; ?>
