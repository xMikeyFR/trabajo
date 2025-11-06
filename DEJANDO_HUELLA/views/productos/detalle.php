<?php 
$titulo = $producto['nombre'];
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($producto['nombre']); ?> - Dejando Huella</title>
    <link rel="stylesheet" href="public/css/estilos.css">
    <style>
        .detalle-container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
        }

        .imagen-principal {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .imagen-principal img {
            width: 100%;
            height: auto;
            object-fit: contain;
        }

        .info-producto {
            padding: 20px 0;
        }

        .marca-producto {
            color: #d4af37;
            font-size: 1.1em;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .nombre-producto {
            font-size: 2.5em;
            color: #000;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .precio-detalle {
            font-size: 2.5em;
            color: #d4af37;
            font-weight: 800;
            margin: 20px 0;
        }

        .descripcion-producto {
            color: #666;
            font-size: 1.1em;
            line-height: 1.8;
            margin: 30px 0;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 10px;
        }

        .selector-grupo {
            margin: 30px 0;
        }

        .selector-grupo label {
            display: block;
            font-weight: 700;
            margin-bottom: 10px;
            font-size: 1.1em;
        }

        .selector-grupo select,
        .selector-grupo input[type="number"] {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s;
        }

        .selector-grupo select:focus,
        .selector-grupo input:focus {
            outline: none;
            border-color: #d4af37;
        }

        .btn-agregar-carrito {
            width: 100%;
            background: linear-gradient(135deg, #d4af37, #b89530);
            color: #000;
            padding: 18px;
            border: none;
            border-radius: 8px;
            font-size: 1.2em;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 30px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-agregar-carrito:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.5);
        }


        .caracteristicas {
            margin: 40px 0;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .caracteristicas h3 {
            color: #000;
            font-size: 1.8em;
            margin-bottom: 20px;
            border-bottom: 3px solid #d4af37;
            padding-bottom: 10px;
        }

        .caracteristicas ul {
            list-style: none;
        }

        .caracteristicas li {
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 1.1em;
        }

        .caracteristicas li:before {
            content: "✓";
            color: #d4af37;
            font-weight: 700;
            margin-right: 10px;
        }

        @media (max-width: 768px) {
            .detalle-container {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .nombre-producto {
                font-size: 1.8em;
            }

            .precio-detalle {
                font-size: 2em;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../layouts/header.php'; ?>

    <div class="detalle-container">
        <!-- Imagen del producto -->
        <div class="imagen-principal">
            <?php if ($producto['imagen_principal']): ?>
                <img src="<?php echo htmlspecialchars($producto['imagen_principal']); ?>" 
                    alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
            <?php else: ?>
                <img src="public/imagenes/placeholder.jpg" alt="Sin imagen">
            <?php endif; ?>
        </div>

        <!-- Información del producto -->
        <div class="info-producto">
            <p class="marca-producto"><?php echo htmlspecialchars($producto['marca']); ?></p>
            <h1 class="nombre-producto"><?php echo htmlspecialchars($producto['nombre']); ?></h1>
            
            <div class="precio-detalle">
                $<?php echo number_format($producto['precio'], 2); ?> MXN
            </div>

            <div class="descripcion-producto">
                <p><?php echo nl2br(htmlspecialchars($producto['descripcion'])); ?></p>
            </div>

            <!-- Formulario para agregar al carrito -->
            <form action="index.php?accion=agregar_carrito" method="POST">
                <input type="hidden" name="producto_id" value="<?php echo $producto['id']; ?>">
                
                <!-- Selector de talla -->
                <?php
                require_once 'config/database.php';
                $db = Database::getInstance();
                $tallas = $db->fetchAll("SELECT * FROM producto_tallas WHERE producto_id = ? AND stock > 0", [$producto['id']]);
                ?>
                
                <?php if (!empty($tallas)): ?>
                    <div class="selector-grupo">
                        <label for="talla">Talla:</label>
                        <select name="talla" id="talla" required>
                            <option value="">Selecciona una talla</option>
                            <?php foreach ($tallas as $talla): ?>
                                <option value="<?php echo $talla['talla']; ?>">
                                    <?php echo $talla['talla']; ?> (<?php echo $talla['stock']; ?> disponibles)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>

                <!-- Selector de cantidad -->
                <div class="selector-grupo">
                    <label for="cantidad">Cantidad:</label>
                    <input type="number" name="cantidad" id="cantidad" value="1" min="1" max="<?php echo $producto['stock_total']; ?>" required>
                </div>

                <!-- Botón agregar al carrito -->
                <?php if ($producto['stock_total'] > 0): ?>
                    <button type="submit" class="btn-agregar-carrito">
                        🛒 Agregar al Carrito
                    </button>
                <?php else: ?>
                    <button class="btn-agregar-carrito" disabled style="background:#ccc;cursor:not-allowed;">
                        Producto Agotado
                    </button>
                <?php endif; ?>
            </form>
        </div>
    </div>
    <?php include __DIR__ . '/../layouts/footer.php'; ?>
</body>
</html>
