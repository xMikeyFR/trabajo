<?php
session_start();
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';
$db = Database::getInstance();

// Obtener todos los pedidos
$pedidos = $db->fetchAll("SELECT * FROM pedidos ORDER BY fecha_pedido DESC");
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <title>Pedidos | Admin Dejando Huella</title>
    <link rel="stylesheet" href="../public/css/admin.css">
</head>
<body>
    <div class="admin-container">
        <?php include 'sidebar.php'; ?>
        
        <main class="main-content">
            <header class="admin-header">
                <h1>Gestión de Pedidos</h1>
            </header>
            
            <div class="section">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Folio</th>
                            <th>Cliente</th>
                            <th>Email</th>
                            <th>Total</th>
                            <th>Estado Pedido</th>
                            <th>Estado Pago</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pedidos)): ?>
                            <tr>
                                <td colspan="8" style="text-align:center;">No hay pedidos registrados</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($pedidos as $pedido): ?>
                                <tr>
                                    <td><strong><?php echo $pedido['folio']; ?></strong></td>
                                    <td><?php echo htmlspecialchars($pedido['cliente_nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($pedido['cliente_email']); ?></td>
                                    <td>$<?php echo number_format($pedido['total'], 2); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $pedido['estado_pedido']; ?>">
                                            <?php echo ucfirst($pedido['estado_pedido']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?php echo $pedido['estado_pago']; ?>">
                                            <?php echo ucfirst($pedido['estado_pago']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])); ?></td>
                                    <td>
                                        <a href="ver_pedido.php?id=<?php echo $pedido['id']; ?>" class="btn-small">Ver Detalle</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
