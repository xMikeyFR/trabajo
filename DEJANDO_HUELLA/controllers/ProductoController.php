<?php
require_once 'models/Producto.php';

class ProductoController {
    private $productoModel;
    
    public function __construct() {
        $this->productoModel = new Producto();
    }
    
    public function mostrarCatalogo() {
        $productos = $this->productoModel->obtenerTodos();
        require_once 'views/productos/catalogo.php';
    }
    
    public function mostrarPorCategoria($categoriaSlug) {
        $productos = $this->productoModel->obtenerPorCategoria($categoriaSlug);
        require_once 'views/productos/catalogo.php';
    }
    
    public function mostrarPorTipo($tipo) {
        $productos = $this->productoModel->obtenerPorTipo($tipo);
        require_once 'views/productos/catalogo.php';
    }
    
    public function mostrarDetalle($id) {
        $producto = $this->productoModel->obtenerPorId($id);
        if (!$producto) {
            header('Location: index.php');
            exit;
        }
        require_once 'views/productos/detalle.php';
    }
}
?>
