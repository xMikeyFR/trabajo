<?php
session_start();
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';
$db = Database::getInstance();

// Obtener todos los productos
$productos = $db->fetchAll("SELECT p.*, m.nombre as marca, c.nombre as categoria 
                            FROM productos p
                            INNER JOIN marcas m ON p.marca_id = m.id
                    INNER JOIN categorias c ON p.categoria_id = c.id
ORDER BY p.id DESC");
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <title>Productos | Admin Dejando Huella</title>
    <link rel="stylesheet" href="../public/css/admin.css">
</head>
<body>
    <div class="admin-container">
        <?php include 'sidebar.php'; ?>
        
        <main class="main-content">
            <header class="admin-header">
                <h1>Gestión de Productos</h1>
                <a href="agregar_producto.php" class="btn-small">➕ Agregar Producto</a>
            </header>
            
            <div class="section">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Imagen</th>
                            <th>Nombre</th>
                            <th>Marca</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productos as $prod): ?>
                            <tr>
                                <td><?php echo $prod['id']; ?></td>
                                <td>
                                    <?php if ($prod['imagen_principal']): ?>
                                        <img src="../<?php echo $prod['imagen_principal']; ?>" alt="" style="width:50px;height:50px;object-fit:contain;">
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($prod['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($prod['marca']); ?></td>
                                <td><?php echo htmlspecialchars($prod['categoria']); ?></td>
                                <td>$<?php echo number_format($prod['precio'], 2); ?></td>
                                <td><?php echo $prod['stock_total']; ?></td>
                                <td>
                                    <?php if ($prod['activo']): ?>
                                        <span class="badge badge-success">Activo</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Inactivo</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="editar_producto.php?id=<?php echo $prod['id']; ?>" class="btn-small">Editar</a>
                                    <a href="eliminar_producto.php?id=<?php echo $prod['id']; ?>" class="btn-small btn-danger" onclick="return confirm('¿Eliminar este producto?')">Eliminar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
