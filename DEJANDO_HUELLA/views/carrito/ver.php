<?php 
$titulo = 'Carrito de Compras';
include 'views/layouts/header.php'; 
?>

<div class="contenedor">
    <h1>Tu Carrito</h1>
    
    <?php if (empty($productosCarrito)): ?>
        <div class="carrito-vacio">
            <p>Tu carrito está vacío.</p>
            <a href="index.php?accion=catalogo" class="btn btn-primario">Ver productos</a>
        </div>
    <?php else: ?>
        <form method="POST" action="index.php?accion=actualizar_carrito">
            <table class="tabla-carrito">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Talla</th>
                        <th>Color</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productosCarrito as $item): ?>
                        <tr>
                            <td>
                                <div class="carrito-producto">
                                    <img src="<?php echo htmlspecialchars($item['producto']['imagen']); ?>" 
                                        alt="<?php echo htmlspecialchars($item['producto']['nombre']); ?>">
                                    <span><?php echo htmlspecialchars($item['producto']['nombre']); ?></span>
                                </div>
                            </td>
                            <td>$<?php echo number_format($item['producto']['precio'], 2); ?></td>
                            <td><?php echo htmlspecialchars($item['talla']); ?></td>
                            <td><?php echo htmlspecialchars($item['color']); ?></td>
                            <td>
                                <input type="number" 
                                    name="cantidades[<?php echo $item['indice']; ?>]" 
                                    value="<?php echo $item['cantidad']; ?>" 
                                    min="1" max="10" 
                                    class="input-cantidad">
                            </td>
                            <td class="subtotal">$<?php echo number_format($item['subtotal'], 2); ?></td>
                            <td>
                                <a href="index.php?accion=eliminar_carrito&id=<?php echo $item['indice']; ?>" 
                                class="btn btn-eliminar"
                                onclick="return confirm('¿Eliminar este producto del carrito?')">
                                    Eliminar
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5"><strong>Total:</strong></td>
                        <td colspan="2" class="total-carrito">
                            <strong>$<?php echo number_format($total, 2); ?> MXN</strong>
                        </td>
                    </tr>
                </tfoot>
            </table>
            
            <div class="carrito-acciones">
                <button type="submit" class="btn btn-secundario">Actualizar carrito</button>
                <a href="index.php?accion=checkout" class="btn btn-primario btn-grande">Proceder al pago</a>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php include 'views/layouts/footer.php'; ?>
