<?php
session_start();
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';
$db = Database::getInstance();

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $clave => $valor) {
        if ($clave !== 'submit') {
            $db->query("UPDATE configuracion SET valor = ? WHERE clave = ?", [$valor, $clave]);
        }
    }
    $mensaje = "Configuración actualizada correctamente";
}

$config = $db->fetchAll("SELECT * FROM configuracion");
$configuraciones = [];
foreach ($config as $item) {
    $configuraciones[$item['clave']] = $item['valor'];
}
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <title>Configuración | Admin Dejando Huella</title>
    <link rel="stylesheet" href="../public/css/admin.css">
</head>
<body>
    <div class="admin-container">
        <?php include 'sidebar.php'; ?>
        
        <main class="main-content">
            <header class="admin-header">
                <h1>Configuración del Sitio</h1>
            </header>
            
            <?php if ($mensaje): ?>
                <div class="alert-success"><?php echo $mensaje; ?></div>
            <?php endif; ?>
            
            <div class="section">
                <form method="POST">
                    <div class="form-grupo">
                        <label>Nombre del sitio:</label>
                        <input type="text" name="sitio_nombre" value="<?php echo htmlspecialchars($configuraciones['sitio_nombre'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-grupo">
                        <label>Email de contacto:</label>
                        <input type="email" name="sitio_email" value="<?php echo htmlspecialchars($configuraciones['sitio_email'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-grupo">
                        <label>Teléfono:</label>
                        <input type="text" name="sitio_telefono" value="<?php echo htmlspecialchars($configuraciones['sitio_telefono'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-grupo">
                        <label>Costo de envío (MXN):</label>
                        <input type="number" step="0.01" name="envio_costo" value="<?php echo $configuraciones['envio_costo'] ?? 0; ?>">
                    </div>
                <!-- esto lo voy a activar cuando el cliente lo autorice -->
                <!-- <div class="form-grupo">
                        <label>Envío gratis desde (MXN):</label>
                        <input type="number" step="0.01" name="envio_gratis_desde" value="<?php echo $configuraciones['envio_gratis_desde'] ?? 0; ?>">
                    </div> -->
                    
                    <button type="submit" name="submit">Guardar Configuración</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
