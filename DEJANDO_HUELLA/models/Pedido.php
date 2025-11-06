<?php
class Pedido {
    
    public function crear($datosCliente, $items, $total) {
        // Generar folio único
        $folio = 'DH' . date('Ymd') . sprintf('%04d', rand(1, 9999));
        
        $pedido = [
            'folio' => $folio,
            'fecha' => date('Y-m-d H:i:s'),
            'cliente' => $datosCliente,
            'items' => $items,
            'total' => $total,
            'estado' => 'pendiente'
        ];
        
        // Aquí guardarías en base de datos
        // Por ahora lo guardamos en sesión para demostración
        if (!isset($_SESSION['pedidos'])) {
            $_SESSION['pedidos'] = [];
        }
        $_SESSION['pedidos'][] = $pedido;
        
        return $pedido;
    }
    
    public function obtenerPorFolio($folio) {
        if (isset($_SESSION['pedidos'])) {
            foreach ($_SESSION['pedidos'] as $pedido) {
                if ($pedido['folio'] === $folio) {
                    return $pedido;
                }
            }
        }
        return null;
    }
}
?>
