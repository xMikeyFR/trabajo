<?php
require_once 'models/Carrito.php';
require_once 'models/Producto.php';

class CarritoController {
    private $carritoModel;
    private $productoModel;
    
    public function __construct() {
        $this->carritoModel = new Carrito();
        $this->productoModel = new Producto();
    }
    
    public function agregar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productoId = intval($_POST['producto_id']);
            $talla = $_POST['talla'];
            $color = $_POST['color'];
            $cantidad = isset($_POST['cantidad']) ? intval($_POST['cantidad']) : 1;
            
            $this->carritoModel->agregar($productoId, $talla, $color, $cantidad);
            
            header('Location: index.php?accion=ver_carrito');
            exit;
        }
    }
    
    public function ver() {
        $items = $this->carritoModel->obtenerItems();
        $productosCarrito = [];
        
        foreach ($items as $indice => $item) {
            $producto = $this->productoModel->obtenerPorId($item['producto_id']);
            if ($producto) {
                $productosCarrito[] = [
                    'indice' => $indice,
                    'producto' => $producto,
                    'talla' => $item['talla'],
                    'color' => $item['color'],
                    'cantidad' => $item['cantidad'],
                    'subtotal' => $producto['precio'] * $item['cantidad']
                ];
            }
        }
        
        $total = $this->carritoModel->calcularTotal();
        require_once 'views/carrito/ver.php';
    }
    
    public function actualizar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cantidades'])) {
            foreach ($_POST['cantidades'] as $indice => $cantidad) {
                $this->carritoModel->actualizarCantidad($indice, $cantidad);
            }
        }
        header('Location: index.php?accion=ver_carrito');
        exit;
    }
    
    public function eliminar($indice) {
        $this->carritoModel->eliminar($indice);
        header('Location: index.php?accion=ver_carrito');
        exit;
    }
}
?>
