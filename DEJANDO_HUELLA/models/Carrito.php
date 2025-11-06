<?php
class Carrito {
    
    public function agregar($productoId, $talla, $color, $cantidad = 1) {
        $item = [
            'producto_id' => $productoId,
            'talla' => $talla,
            'color' => $color,
            'cantidad' => $cantidad
        ];
        
        // Verificar si el producto ya existe con misma talla y color
        $encontrado = false;
        foreach ($_SESSION['carrito'] as &$itemCarrito) {
            if ($itemCarrito['producto_id'] == $productoId && 
                $itemCarrito['talla'] == $talla && 
                $itemCarrito['color'] == $color) {
                $itemCarrito['cantidad'] += $cantidad;
                $encontrado = true;
                break;
            }
        }
        
        if (!$encontrado) {
            $_SESSION['carrito'][] = $item;
        }
    }
    
    public function obtenerItems() {
        return isset($_SESSION['carrito']) ? $_SESSION['carrito'] : [];
    }
    
    public function actualizarCantidad($indice, $cantidad) {
        if (isset($_SESSION['carrito'][$indice])) {
            $_SESSION['carrito'][$indice]['cantidad'] = max(1, intval($cantidad));
        }
    }
    
    public function eliminar($indice) {
        if (isset($_SESSION['carrito'][$indice])) {
            unset($_SESSION['carrito'][$indice]);
            $_SESSION['carrito'] = array_values($_SESSION['carrito']);
        }
    }
    
    public function vaciar() {
        $_SESSION['carrito'] = [];
    }
    
    public function calcularTotal() {
        require_once 'models/Producto.php';
        $productoModel = new Producto();
        $total = 0;
        
        foreach ($this->obtenerItems() as $item) {
            $producto = $productoModel->obtenerPorId($item['producto_id']);
            if ($producto) {
                $total += $producto['precio'] * $item['cantidad'];
            }
        }
        
        return $total;
    }
    
    public function contarItems() {
        $total = 0;
        foreach ($this->obtenerItems() as $item) {
            $total += $item['cantidad'];
        }
        return $total;
    }
}
?>
