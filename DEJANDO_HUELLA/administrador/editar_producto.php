<?php
session_start();
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';
$db = Database::getInstance();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$mensaje = '';
$error = '';

// Obtener datos del producto
$producto = $db->fetchOne("SELECT * FROM productos WHERE id = ?", [$id]);
if (!$producto) {
    header('Location: productos.php');
    exit;
}

// Obtener categorías y marcas
$categorias = $db->fetchAll("SELECT * FROM categorias WHERE activo = 1 ORDER BY orden ASC");
$marcas = $db->fetchAll("SELECT * FROM marcas WHERE activo = 1 ORDER BY nombre ASC");

// Procesar actualización
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio = floatval($_POST['precio']);
    $marca_id = intval($_POST['marca_id']);
    $categoria_id = intval($_POST['categoria_id']);
    $tipo_producto = $_POST['tipo_producto'];
    $stock_total = intval($_POST['stock_total']);
    $activo = isset($_POST['activo']) ? 1 : 0;
    $destacado = isset($_POST['destacado']) ? 1 : 0;

    // ✅ SUBIR NUEVA IMAGEN CON VALIDACIÓN Y RUTA ABSOLUTA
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
                    $db->query("UPDATE productos SET imagen_principal = ? WHERE id = ?", [$imagen_principal, $id]);
                    $mensaje = '✅ Imagen actualizada correctamente';
                } else {
                    $error = '⚠️ Error al subir la imagen';
                }
            }
        }
    }

    // Actualizar datos del producto
    if (empty($error)) {
        $db->query(
            "UPDATE productos SET 
            nombre = ?, descripcion = ?, precio = ?, marca_id = ?, categoria_id = ?, 
            tipo_producto = ?, stock_total = ?, activo = ?, destacado = ?
            WHERE id = ?",
            [$nombre, $descripcion, $precio, $marca_id, $categoria_id, $tipo_producto, $stock_total, $activo, $destacado, $id]
        );

        $mensaje = "✅ Producto actualizado correctamente";
        $producto = $db->fetchOne("SELECT * FROM productos WHERE id = ?", [$id]); // Recargar datos
    }
}

// Obtener tallas y colores del producto
$tallas = $db->fetchAll("SELECT * FROM producto_tallas WHERE producto_id = ?", [$id]);
$colores = $db->fetchAll("SELECT * FROM producto_colores WHERE producto_id = ?", [$id]);
?>
<!DOCTYPE html>
<html lang="es-MX">

<head>
    <meta charset="UTF-8">
    <title>Editar Producto | Admin Dejando Huella</title>
    <link rel="stylesheet" href="../public/css/admin.css">
</head>

<body>
    <div class="admin-container">
        <?php include 'sidebar.php'; ?>

        <main class="main-content">
            <header class="admin-header">
                <h1>Editar Producto #<?php echo $id; ?></h1>
                <a href="productos.php" class="btn-small">← Volver a productos</a>
            </header>

            <?php if ($mensaje): ?>
                <div class="alert-success"><?php echo $mensaje; ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="section">
                <form method="post" enctype="multipart/form-data">
                    <div class="form-grupo">
                        <label>Nombre del producto:</label>
                        <input type="text" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>
                    </div>

                    <div class="form-grupo">
                        <label>Marca:</label>
                        <select name="marca_id" required>
                            <?php foreach ($marcas as $marca): ?>
                                <option value="<?php echo $marca['id']; ?>" <?php echo ($marca['id'] == $producto['marca_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($marca['nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-grupo">
                        <label>Categoría:</label>
                        <select name="categoria_id" required>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['id'] == $producto['categoria_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-grupo">
                        <label>Tipo:</label>
                        <select name="tipo_producto" required>
                            <option value="calzado" <?php echo ($producto['tipo_producto'] == 'calzado') ? 'selected' : ''; ?>>Calzado</option>
                            <option value="ropa" <?php echo ($producto['tipo_producto'] == 'ropa') ? 'selected' : ''; ?>>Ropa</option>
                            <option value="accesorio" <?php echo ($producto['tipo_producto'] == 'accesorio') ? 'selected' : ''; ?>>Accesorio</option>
                        </select>
                    </div>

                    <div class="form-grupo">
                        <label>Precio (MXN):</label>
                        <input type="number" min="0" step="0.01" name="precio" value="<?php echo $producto['precio']; ?>" required>
                    </div>

                    <div class="form-grupo">
                        <label>Stock total:</label>
                        <input type="number" min="0" name="stock_total" value="<?php echo $producto['stock_total']; ?>" required>
                    </div>

                    <div class="form-grupo">
                        <label>Descripción:</label>
                        <textarea name="descripcion" required><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>
                    </div>

                    <div class="form-grupo">
                        <label>Imagen principal actual:</label>
                        <?php if ($producto['imagen_principal']): ?>
                            <img src="../<?php echo $producto['imagen_principal']; ?>" alt="" style="max-width:200px;display:block;margin:10px 0;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                        <?php else: ?>
                            <p style="color:#999;">No hay imagen</p>
                        <?php endif; ?>
                        <input type="file" name="imagen_principal" accept="image/*">
                        <small>Formatos: JPG, PNG, WEBP (máx. 5MB). Deja vacío si no quieres cambiar la imagen</small>
                    </div>

                    <div class="form-grupo">
                        <label><input type="checkbox" name="activo" <?php echo $producto['activo'] ? 'checked' : ''; ?>> Producto activo</label>
                    </div>

                    <div class="form-grupo">
                        <label><input type="checkbox" name="destacado" <?php echo $producto['destacado'] ? 'checked' : ''; ?>> Producto destacado</label>
                    </div>

                    <button type="submit">Actualizar Producto</button>
                </form>
            </div>

            <!-- Sección de tallas -->
            <div class="section">
                <h2>Tallas disponibles
                    <a href="agregar_talla.php?producto_id=<?php echo $id; ?>" class="btn-small" style="float:right;">➕ Agregar Talla</a>
                </h2>

                <?php if (empty($tallas)): ?>
                    <p>No hay tallas registradas. <a href="agregar_talla.php?producto_id=<?php echo $id; ?>">Agregar primera talla</a></p>
                <?php else: ?>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Talla</th>
                                <th>Stock</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tallas as $talla): ?>
                                <tr>
                                    <td><strong><?php echo $talla['talla']; ?></strong></td>
                                    <td>
                                        <input type="number"
                                            class="stock-editable"
                                            data-talla-id="<?php echo $talla['id']; ?>"
                                            value="<?php echo $talla['stock']; ?>"
                                            min="0"
                                            style="width:80px;padding:5px;border:1px solid #ddd;border-radius:5px;">
                                    </td>
                                    <td>
                                        <a href="eliminar_talla.php?id=<?php echo $talla['id']; ?>&producto_id=<?php echo $id; ?>"
                                            class="btn-small btn-danger"
                                            onclick="return confirm('¿Eliminar esta talla?')">🗑️ Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <script>
                        // Actualizar stock automáticamente al cambiar
                        document.querySelectorAll('.stock-editable').forEach(input => {
                            input.addEventListener('change', function() {
                                const tallaId = this.dataset.tallaId;
                                const nuevoStock = this.value;

                                fetch('actualizar_stock_talla.php', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/x-www-form-urlencoded'
                                        },
                                        body: `talla_id=${tallaId}&stock=${nuevoStock}`
                                    })
                                    .then(res => res.json())
                                    .then(data => {
                                        if (data.success) {
                                            this.style.borderColor = '#28a745';
                                            setTimeout(() => this.style.borderColor = '#ddd', 1000);
                                        } else {
                                            alert('Error al actualizar');
                                            this.style.borderColor = '#dc3545';
                                        }
                                    });
                            });
                        });
                    </script>
                <?php endif; ?>
            </div>


            <!-- Sección de colores -->
            <div class="section">
                <h2>Colores disponibles</h2>
                <?php if (empty($colores)): ?>
                    <p>No hay colores registrados.</p>
                <?php else: ?>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Color</th>
                                <th>Stock</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($colores as $color): ?>
                                <tr>
                                    <td><?php echo $color['color']; ?></td>
                                    <td><?php echo $color['stock']; ?></td>
                                    <td><a href="eliminar_color.php?id=<?php echo $color['id']; ?>" class="btn-small btn-danger">Eliminar</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>

</html>