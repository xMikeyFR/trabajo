<?php
session_start();

// Inicializar carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Obtener la acción y parámetros
$accion = isset($_GET['accion']) ? $_GET['accion'] : 'inicio';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$categoria = isset($_GET['categoria']) ? $_GET['categoria'] : null;
$tipo = isset($_GET['tipo']) ? $_GET['tipo'] : null;

// Enrutamiento
switch ($accion) {
    case 'inicio':
    case 'catalogo':
        require_once 'controllers/ProductoController.php';
        $controller = new ProductoController();
        
        if ($categoria) {
            $controller->mostrarPorCategoria($categoria);
        } elseif ($tipo) {
            $controller->mostrarPorTipo($tipo);
        } else {
            $controller->mostrarCatalogo();
        }
        break;
    
    case 'detalle':
        require_once 'controllers/ProductoController.php';
        $controller = new ProductoController();
        $controller->mostrarDetalle($id);
        break;
    
    case 'agregar_carrito':
        require_once 'controllers/CarritoController.php';
        $controller = new CarritoController();
        $controller->agregar();
        break;
    
    case 'ver_carrito':
        require_once 'controllers/CarritoController.php';
        $controller = new CarritoController();
        $controller->ver();
        break;
    
    case 'actualizar_carrito':
        require_once 'controllers/CarritoController.php';
        $controller = new CarritoController();
        $controller->actualizar();
        break;
    
    case 'eliminar_carrito':
        require_once 'controllers/CarritoController.php';
        $controller = new CarritoController();
        $controller->eliminar($id);
        break;
    
    case 'checkout':
        require_once 'controllers/PedidoController.php';
        $controller = new PedidoController();
        $controller->mostrarCheckout();
        break;
    
    case 'procesar_pago':
        require_once 'controllers/PedidoController.php';
        $controller = new PedidoController();
        $controller->procesarPago();
        break;
    
    case 'ayuda':
        require_once 'views/ayuda.php';
        break;
    
    default:
        require_once 'controllers/ProductoController.php';
        $controller = new ProductoController();
        $controller->mostrarCatalogo();
        break;
}
?>

