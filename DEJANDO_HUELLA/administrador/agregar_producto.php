<?php
session_start();
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';
$db = Database::getInstance();

$categorias = $db->fetchAll("SELECT * FROM categorias WHERE activo = 1 ORDER BY orden ASC");
$marcas = $db->fetchAll("SELECT * FROM marcas WHERE activo = 1 ORDER BY nombre ASC");

$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $slug = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $nombre));
    $descripcion = trim($_POST['descripcion']);
    $descripcion_corta = trim($_POST['descripcion_corta'] ?? '');
    $precio = floatval($_POST['precio']);
    $precio_anterior = !empty($_POST['precio_anterior']) ? floatval($_POST['precio_anterior']) : null;
    $marca_id = intval($_POST['marca_id']);
    $categoria_id = intval($_POST['categoria_id']);
    $tipo_producto = $_POST['tipo_producto'];
    $stock_total = intval($_POST['stock_total']);
    $destacado = isset($_POST['destacado']) ? 1 : 0;
    $nuevo = isset($_POST['nuevo']) ? 1 : 0;
    $imagen_principal = null;

    // ✅ SUBIR IMAGEN CON VALIDACIÓN Y RUTA ABSOLUTA
    if (isset($_FILES['imagen_principal']) && $_FILES['imagen_principal']['error'] === UPLOAD_ERR_OK) {
        $archivo = $_FILES['imagen_principal'];
        $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
        
        // Validar extensión
        $extensiones_permitidas = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (!in_array($extension, $extensiones_permitidas)) {
            $error = '⚠️ Solo se permiten imágenes JPG, JPEG, PNG, WEBP o GIF';
        } else {
            // Validar tamaño (máx 5MB)
            if ($archivo['size'] > 5 * 1024 * 1024) {
                $error = '⚠️ La imagen no debe superar 5MB';
            } else {
                $nombreArchivo = 'producto_' . uniqid() . '.' . $extension;
                
                // ✅ Ruta absoluta correcta
                $directorio = __DIR__ . '/../public/imagenes/productos/';
                
                // Crear directorio si no existe
                if (!file_exists($directorio)) {
                    mkdir($directorio, 0777, true);
                }
                
                $ruta_destino = $directorio . $nombreArchivo;
                
                if (move_uploaded_file($archivo['tmp_name'], $ruta_destino)) {
                    $imagen_principal = 'public/imagenes/productos/' . $nombreArchivo;
                } else {
                    $error = '⚠️ Error al subir la imagen';
                }
            }
        }
    }

    // Insertar producto si no hay errores
    if (empty($error)) {
        try {
            $db->query("INSERT INTO productos 
                (nombre, slug, marca_id, categoria_id, tipo_producto, descripcion, descripcion_corta, precio, precio_anterior, stock_total, imagen_principal, destacado, nuevo, activo) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)",
                [$nombre, $slug, $marca_id, $categoria_id, $tipo_producto, $descripcion, $descripcion_corta, $precio, $precio_anterior, $stock_total, $imagen_principal, $destacado, $nuevo]
            );

            $producto_id = $db->lastInsertId();
            $mensaje = "✅ Producto agregado correctamente. <a href='editar_producto.php?id=$producto_id' style='color:#d4af37;font-weight:bold;'>Ver producto</a>";
        } catch (Exception $e) {
            $error = "⚠️ Error al agregar producto: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <title>Agregar Producto | Admin Dejando Huella</title>
    <link rel="stylesheet" href="../public/css/admin.css">
</head>
<body>
    <div class="admin-container">
        <?php include 'sidebar.php'; ?>
        
        <main class="main-content">
            <header class="admin-header">
                <h1> Agregar Nuevo Producto</h1>
                <a href="productos.php" class="btn-small">← Volver a productos</a>
            </header>
            
            <?php if ($mensaje): ?>
                <div class="alert-success"><?php echo $mensaje; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="section">
                <form method="post" enctype="multipart/form-data" class="form-producto">
                    <div class="form-row">
                        <div class="form-grupo">
                            <label>Nombre del producto: <span class="requerido">*</span></label>
                            <input type="text" name="nombre" placeholder="Ej: Nike Air Jordan 1 High" required>
                        </div>
                        
                        <div class="form-grupo">
                            <label>Marca: <span class="requerido">*</span></label>
                            <select name="marca_id" required>
                                <option value="">-- Selecciona una marca --</option>
                                <?php foreach ($marcas as $marca): ?>
                                    <option value="<?php echo $marca['id']; ?>">
                                        <?php echo htmlspecialchars($marca['nombre']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-grupo">
                            <label>Categoría: <span class="requerido">*</span></label>
                            <select name="categoria_id" required>
                                <option value="">-- Selecciona categoría --</option>
                                <?php foreach ($categorias as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>">
                                        <?php echo htmlspecialchars($cat['nombre']); ?> (<?php echo ucfirst($cat['tipo']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-grupo">
                            <label>Tipo de producto: <span class="requerido">*</span></label>
                            <select name="tipo_producto" required>
                                <option value="calzado">Calzado</option>
                                <option value="ropa">Ropa</option>
                                <option value="accesorio">Accesorio</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-grupo">
                            <label>Precio (MXN): <span class="requerido">*</span></label>
                            <input type="number" min="0" step="0.01" name="precio" placeholder="2500.00" required>
                        </div>
                        
                        <div class="form-grupo">
                            <label>Precio anterior (opcional):</label>
                            <input type="number" min="0" step="0.01" name="precio_anterior" placeholder="3000.00">
                            <small>Deja vacío si no hay descuento</small>
                        </div>
                        
                        <div class="form-grupo">
                            <label>Stock total: <span class="requerido">*</span></label>
                            <input type="number" min="0" name="stock_total" placeholder="50" required>
                        </div>
                    </div>
                    
                    <div class="form-grupo">
                        <label>Descripción corta:</label>
                        <input type="text" name="descripcion_corta" placeholder="Breve descripción del producto" maxlength="500">
                    </div>
                    
                    <div class="form-grupo">
                        <label>Descripción completa: <span class="requerido">*</span></label>
                        <textarea name="descripcion" rows="5" placeholder="Descripción detallada del producto, características, materiales, etc." required></textarea>
                    </div>
                    
                    <div class="form-grupo">
                        <label>Imagen principal:</label>
                        <input type="file" name="imagen_principal" accept="image/*" class="input-file">
                        <small>Formatos aceptados: JPG, PNG, WEBP, GIF (máx. 5MB)</small>
                    </div>

                    <div class="form-checkboxes">
                        <label class="checkbox-label">
                            <input type="checkbox" name="destacado">
                            <span>⭐ Producto destacado</span>
                        </label>
                        
                        <label class="checkbox-label">
                            <input type="checkbox" name="nuevo" checked>
                            <span>🆕 Producto nuevo</span>
                        </label>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-submit">✓ Agregar Producto</button>
                        <a href="productos.php" class="btn-cancel">Cancelar</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
