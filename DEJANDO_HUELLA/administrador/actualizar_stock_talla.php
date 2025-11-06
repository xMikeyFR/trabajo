<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'admin') {
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit;
}

require_once '../config/database.php';
$db = Database::getInstance();

$talla_id = isset($_POST['talla_id']) ? intval($_POST['talla_id']) : 0;
$nuevo_stock = isset($_POST['stock']) ? intval($_POST['stock']) : 0;

if ($talla_id > 0 && $nuevo_stock >= 0) {
    $db->query("UPDATE producto_tallas SET stock = ? WHERE id = ?", [$nuevo_stock, $talla_id]);
    echo json_encode(['success' => true, 'mensaje' => 'Stock actualizado']);
} else {
    echo json_encode(['success' => false, 'error' => 'Datos inválidos']);
}
