<?php
session_start();
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';
$db = Database::getInstance();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$producto_id = isset($_GET['producto_id']) ? intval($_GET['producto_id']) : 0;

if ($id > 0) {
    $db->query("DELETE FROM producto_tallas WHERE id = ?", [$id]);
}

header("Location: editar_producto.php?id=$producto_id");
exit;
