<?php 
$titulo = 'Finalizar Compra';
include 'views/layouts/header.php'; 
?>

<div class="contenedor">
    <h1>Finalizar Compra</h1>
    
    <div class="checkout-contenedor">
        <div class="checkout-formulario">
            <h2>Datos de envío</h2>
            <form method="POST" action="index.php?accion=procesar_pago" id="form-checkout">
                <div class="form-grupo">
                    <label for="nombre">Nombre completo:</label>
                    <input type="text" name="nombre" id="nombre" required>
                </div>
                
                <div class="form-grupo">
                    <label for="email">Correo electrónico:</label>
                    <input type="email" name="email" id="email" required>
                </div>
                
                <div class="form-grupo">
                    <label for="telefono">Teléfono:</label>
                    <input type="tel" name="telefono" id="telefono" required>
                </div>
                
                <div class="form-grupo">
                    <label for="direccion">Dirección completa:</label>
                    <textarea name="direccion" id="direccion" rows="3" required></textarea>
                </div>
                
                <h2>Método de pago</h2>
                <div class="metodo-pago">
                    <p>Se procesará el pago mediante PayPal.</p>
                    <div id="paypal-button-container"></div>
                </div>
                
                <button type="submit" class="btn btn-primario btn-grande">
                    Confirmar pedido
                </button>
            </form>
        </div>
        
        <div class="checkout-resumen">
            <h2>Resumen del pedido</h2>
            <div class="resumen-items">
                <?php
                require_once 'models/Carrito.php';
                require_once 'models/Producto.php';
                $carrito = new Carrito();
                $productoModel = new Producto();
                
                foreach ($carrito->obtenerItems() as $item):
                    $producto = $productoModel->obtenerPorId($item['producto_id']);
                    if ($producto):
                ?>
                    <div class="resumen-item">
                        <span><?php echo htmlspecialchars($producto['nombre']); ?> (<?php echo $item['cantidad']; ?>x)</span>
                        <span>$<?php echo number_format($producto['precio'] * $item['cantidad'], 2); ?></span>
                    </div>
                <?php 
                    endif;
                endforeach; 
                ?>
            </div>
            <div class="resumen-total">
                <strong>Total:</strong>
                <strong>$<?php echo number_format($total, 2); ?> MXN</strong>
            </div>
        </div>
    </div>
</div>

<script src="https://www.paypal.com/sdk/js?client-id=TU_CLIENT_ID&currency=MXN"></script>
<script>
// Integración básica de PayPal (debes obtener tu client-id real)
paypal.Buttons({
    createOrder: function(data, actions) {
        return actions.order.create({
            purchase_units: [{
                amount: {
                    value: '<?php echo $total; ?>'
                }
            }]
        });
    },
    onApprove: function(data, actions) {
        return actions.order.capture().then(function(details) {
            document.getElementById('form-checkout').submit();
        });
    }
}).render('#paypal-button-container');
</script>

<?php include 'views/layouts/footer.php'; ?>
