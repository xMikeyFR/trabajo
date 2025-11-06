<?php
session_start();

// Verificar que sea administrador
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';
$db = Database::getInstance();

// Estadísticas
$totalProductos = $db->fetchOne("SELECT COUNT(*) as total FROM productos WHERE activo = 1")['total'];
$totalPedidos = $db->fetchOne("SELECT COUNT(*) as total FROM pedidos")['total'];
$totalCategorias = $db->fetchOne("SELECT COUNT(*) as total FROM categorias WHERE activo = 1")['total'];
$ventasTotal = $db->fetchOne("SELECT COALESCE(SUM(total), 0) as total FROM pedidos WHERE estado_pago = 'completado'")['total'];

// Productos recientes
$productosRecientes = $db->fetchAll("SELECT p.*, m.nombre as marca FROM productos p
                                    INNER JOIN marcas m ON p.marca_id = m.id
                                    ORDER BY p.fecha_creacion DESC LIMIT 5");

// Pedidos pendientes
$pedidosPendientes = $db->fetchAll("SELECT * FROM pedidos WHERE estado_pedido = 'pendiente' ORDER BY fecha_pedido DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Administrador | Dejando Huella</title>
    <link rel="stylesheet" href="../public/css/admin.css">
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo">
                <h2>DejandoHuella</h2>
                <p>Admin Panel</p>
            </div>
            <nav class="menu">
                <a href="dashboard.php" class="active"> Dashboard</a>
                <a href="productos.php">Productos</a>
                <a href="agregar_producto.php"> Agregar Producto</a>
                <a href="categorias.php"> Categorías</a>
                <a href="pedidos.php">🛒 Pedidos</a>
                <a href="configuracion.php"> Configuración</a>
                <hr>
                <a href="../index.php" target="_blank"> Ver Sitio</a>
                <a href="logout.php"> Cerrar Sesión</a>
            </nav>
        </aside>
        
        <!-- Contenido principal -->
        <main class="main-content">
            <header class="admin-header">
                <h1>Dashboard</h1>
                <div class="user-info">
                    <span>Bienvenido, <strong><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></strong></span>
                </div>
            </header>
            
            <!-- Estadísticas -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📦</div>
                    <div class="stat-info">
                        <h3><?php echo $totalProductos; ?></h3>
                        <p>Productos Activos</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">🛒</div>
                    <div class="stat-info">
                        <h3><?php echo $totalPedidos; ?></h3>
                        <p>Pedidos Totales</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">🏷️</div>
                    <div class="stat-info">
                        <h3><?php echo $totalCategorias; ?></h3>
                        <p>Categorías</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">💰</div>
                    <div class="stat-info">
                        <h3>$<?php echo number_format($ventasTotal, 2); ?></h3>
                        <p>Ventas Totales</p>
                    </div>
                </div>
            </div>
            
            <!-- Productos recientes -->
            <div class="section">
                <h2>Productos Recientes</h2>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Marca</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productosRecientes as $prod): ?>
                            <tr>
                                <td><?php echo $prod['id']; ?></td>
                                <td><?php echo htmlspecialchars($prod['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($prod['marca']); ?></td>
                                <td>$<?php echo number_format($prod['precio'], 2); ?></td>
                                <td><?php echo $prod['stock_total']; ?></td>
                                <td>
                                    <a href="editar_producto.php?id=<?php echo $prod['id']; ?>" class="btn-small">Editar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pedidos pendientes -->
            <div class="section">
                <h2>Pedidos Pendientes</h2>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Folio</th>
                            <th>Cliente</th>
                            <th>Total</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pedidosPendientes)): ?>
                            <tr>
                                <td colspan="5" style="text-align:center;">No hay pedidos pendientes</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($pedidosPendientes as $pedido): ?>
                                <tr>
                                    <td><?php echo $pedido['folio']; ?></td>
                                    <td><?php echo htmlspecialchars($pedido['cliente_nombre']); ?></td>
                                    <td>$<?php echo number_format($pedido['total'], 2); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($pedido['fecha_pedido'])); ?></td>
                                    <td><span class="badge badge-warning">Pendiente</span></td>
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
