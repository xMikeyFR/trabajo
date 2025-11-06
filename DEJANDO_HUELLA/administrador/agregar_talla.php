<?php
session_start();
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';
$db = Database::getInstance();

$producto_id = isset($_GET['producto_id']) ? intval($_GET['producto_id']) : 0;
$mensaje = '';
$error = '';

// Obtener producto
$producto = $db->fetchOne("SELECT nombre FROM productos WHERE id = ?", [$producto_id]);
if (!$producto) {
    header('Location: productos.php');
    exit;
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $talla = trim($_POST['talla']);
    $stock = intval($_POST['stock']);
    
    // Verificar si ya existe
    $existe = $db->fetchOne("SELECT id FROM producto_tallas WHERE producto_id = ? AND talla = ?", [$producto_id, $talla]);
    
    if ($existe) {
        $error = '⚠️ Esta talla ya existe para este producto';
    } else {
        $db->query("INSERT INTO producto_tallas (producto_id, talla, stock) VALUES (?, ?, ?)", 
                [$producto_id, $talla, $stock]);
        $mensaje = "✅ Talla agregada correctamente";
    }
}
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <title>Agregar Talla | Admin</title>
    <link rel="stylesheet" href="../public/css/admin.css">
</head>
<body>
    <div class="admin-container">
        <?php include 'sidebar.php'; ?>
        
        <main class="main-content">
            <header class="admin-header">
                <h1>➕ Agregar Talla</h1>
                <a href="editar_producto.php?id=<?php echo $producto_id; ?>" class="btn-small">← Volver al producto</a>
            </header>
            
            <div class="section">
                <h3>Producto: <?php echo htmlspecialchars($producto['nombre']); ?></h3>
                
                <?php if ($mensaje): ?>
                    <div class="alert-success"><?php echo $mensaje; ?></div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="post">
                    <div class="form-grupo">
                        <label>Talla:</label>
                        <select name="talla" required>
                            <option value="">-- Selecciona --</option>
                            <?php for ($i = 20; $i <= 35; $i += 0.5): ?>
                                <option value="<?php echo number_format($i, 1); ?>"><?php echo number_format($i, 1); ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    
                    <div class="form-grupo">
                        <label>Stock inicial:</label>
                        <input type="number" name="stock" min="0" value="0" required>
                    </div>
                    
                    <button type="submit">Agregar Talla</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
