<?php
require_once 'models/Pedido.php';
require_once 'models/Carrito.php';

class PedidoController {
    private $pedidoModel;
    private $carritoModel;
    
    public function __construct() {
        $this->pedidoModel = new Pedido();
        $this->carritoModel = new Carrito();
    }
    
    public function mostrarCheckout() {
        $items = $this->carritoModel->obtenerItems();
        if (empty($items)) {
            header('Location: index.php?accion=ver_carrito');
            exit;
        }
        
        $total = $this->carritoModel->calcularTotal();
        require_once 'views/pedidos/checkout.php';
    }
    
    public function procesarPago() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datosCliente = [
                'nombre' => $_POST['nombre'],
                'email' => $_POST['email'],
                'telefono' => $_POST['telefono'],
                'direccion' => $_POST['direccion']
            ];
            
            $items = $this->carritoModel->obtenerItems();
            $total = $this->carritoModel->calcularTotal();
            
            // Crear pedido
            $pedido = $this->pedidoModel->crear($datosCliente, $items, $total);
            
            // Vaciar carrito
            $this->carritoModel->vaciar();
            
            // Mostrar confirmación
            $_SESSION['ultimo_pedido'] = $pedido['folio'];
            echo "<!DOCTYPE html>
            <html lang='es-MX'>
            <head>
                <meta charset='UTF-8'>
                <title>Pedido Confirmado</title>
                <link rel='stylesheet' href='public/css/estilos.css'>
            </head>
            <body>
                <div class='contenedor' style='text-align:center; padding:60px 20px;'>
                    <h1>¡Pedido Confirmado!</h1>
                    <p style='font-size:1.5em; color:#d4af37; margin:20px 0;'>Tu folio de pedido es: <strong>{$pedido['folio']}</strong></p>
                    <p>Te enviaremos un correo de confirmación a: <strong>{$datosCliente['email']}</strong></p>
                    <a href='index.php' class='btn btn-primario' style='margin-top:30px;'>Volver al inicio</a>
                </div>
            </body>
            </html>";
            exit;
        }
    }
}
?>
