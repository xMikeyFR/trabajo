<?php 
$titulo = 'Catálogo - Dejando Huella';
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo; ?></title>
    <link rel="stylesheet" href="public/css/estilos.css">
    <link rel="icon" type="image/png" href="public/imagenes/logo/logo-dh.png">
</head>
<body>
    <?php include __DIR__ . '/../layouts/header.php'; ?>

    <div class="contenedor" style="padding-top: 40px;">
        
        <?php if (empty($productos)): ?>
            <div class="sin-productos">
                <p>😔 No hay productos disponibles en esta categoría</p>
                <a href="index.php" class="btn btn-primario">Ver todos los productos</a>
            </div>
        <?php else: ?>
            <div class="catalogo-grid">
                <?php foreach ($productos as $producto): ?>
                    <div class="producto-card">
                        <?php if ($producto['nuevo']): ?>
                            <span class="badge-nuevo">NUEVO</span>
                        <?php endif; ?>
                        
                        <?php if ($producto['destacado']): ?>
                            <span class="badge-destacado">⭐ DESTACADO</span>
                        <?php endif; ?>
                        
                        <div class="producto-imagen">
                            <?php if ($producto['imagen_principal']): ?>
                                <img src="<?php echo htmlspecialchars($producto['imagen_principal']); ?>" 
                                     alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                            <?php else: ?>
                                <img src="public/imagenes/placeholder.jpg" alt="Sin imagen">
                            <?php endif; ?>
                        </div>
                        
                        <div class="producto-info">
                            <p class="producto-marca"><?php echo htmlspecialchars($producto['marca']); ?></p>
                            <h3><?php echo htmlspecialchars($producto['nombre']); ?></h3>
                            
                            <?php if ($producto['precio_anterior']): ?>
                                <div class="precio-contenedor">
                                    <span class="precio-anterior">$<?php echo number_format($producto['precio_anterior'], 2); ?></span>
                                    <span class="producto-precio">$<?php echo number_format($producto['precio'], 2); ?> MXN</span>
                                    <span class="descuento-badge">
                                        -<?php echo round((($producto['precio_anterior'] - $producto['precio']) / $producto['precio_anterior']) * 100); ?>%
                                    </span>
                                </div>
                            <?php else: ?>
                                <p class="producto-precio">$<?php echo number_format($producto['precio'], 2); ?> MXN</p>
                            <?php endif; ?>
                            
                            <?php if ($producto['stock_total'] > 0): ?>
                                <a href="index.php?accion=detalle&id=<?php echo $producto['id']; ?>" class="btn btn-primario">Ver detalles</a>
                            <?php else: ?>
                                <button class="btn btn-secundario" disabled>Agotado</button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php include __DIR__ . '/../layouts/footer.php'; ?>
</body>
</html>
