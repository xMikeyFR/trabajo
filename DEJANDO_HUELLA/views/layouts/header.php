<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($titulo) ? $titulo : 'Dejando Huella'; ?> - Tienda de Tenis</title>
    
    <!-- ✅ Fuente cursiva elegante de Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="public/css/estilos.css">
    <link rel="icon" type="image/png" href="public/imagenes/logo/logo-dh.png">
    
    <style>
        /* ✅ Logo con fuente cursiva elegante */
        .logo-texto {
            font-family: 'Great Vibes', cursive;
            font-size: 2.2em;
            font-weight: 400;
            background: linear-gradient(135deg, #d4af37, #f4e09d);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: 2px;
        }
        
        /* Botón de registro destacado */
        .btn-registro {
            background: linear-gradient(135deg, #d4af37, #b89530) !important;
            color: #000 !important;
            padding: 10px 20px !important;
            border-radius: 25px !important;
            font-weight: 700 !important;
            margin-left: 10px !important;
        }

        .btn-registro:hover {
            transform: translateY(-3px) !important;
            box-shadow: 0 6px 20px rgba(212, 175, 55, 0.5) !important;
        }
    </style>
</head>
<body>
    <header class="header-principal">
        <div class="contenedor">
            <div class="logo">
                <a href="index.php">
                    <img src="public/imagenes/logo/logo-dh.png" alt="Dejando Huella Logo" class="logo-imagen">
                    <span class="logo-texto">DejandoHuella</span>
                </a>
            </div>
            <nav class="navegacion">
                <!-- Menú Calzado con dropdown -->
                <div class="nav-dropdown">
                    <a href="index.php?accion=catalogo&tipo=calzado" class="nav-link">Calzado ▼</a>
                    <div class="dropdown-content">
                        <a href="index.php?accion=catalogo&categoria=dama"> Dama</a>
                        <a href="index.php?accion=catalogo&categoria=caballero"> Caballero</a>
                        <a href="index.php?accion=catalogo&categoria=unisex"> Unisex</a>
                        <a href="index.php?accion=catalogo&categoria=running"> Running</a>
                        <hr>
                        <a href="index.php?accion=catalogo&categoria=travis-scott">🎤 Travis Scott</a>
                        <a href="index.php?accion=catalogo&categoria=kyrie-irving">🏀 Kyrie Irving</a>
                    </div>
                </div>
                
                <a href="index.php?accion=catalogo&tipo=ropa" class="nav-link">Ropa</a>
                <a href="index.php?accion=catalogo&tipo=accesorio" class="nav-link">Accesorios</a>
                <a href="index.php?accion=ayuda" class="nav-link">Ayuda</a>
                
                <a href="index.php?accion=ver_carrito" class="carrito-link nav-link">
                    🛒 Carrito 
                    <?php 
                    if (isset($_SESSION['carrito']) && count($_SESSION['carrito']) > 0) {
                        $total_items = array_sum(array_column($_SESSION['carrito'], 'cantidad'));
                        echo '<span class="badge">' . $total_items . '</span>';
                    }
                    ?>
                </a>
                
                <!-- Sistema de autenticación -->
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <!-- Usuario logueado -->
                    <div class="nav-dropdown">
                        <a href="#" class="nav-link"> <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?> ▼</a>
                        <div class="dropdown-content">
                            <?php if (isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'admin'): ?>
                                <a href="administrador/dashboard.php">⚙️ Panel Admin</a>
                                <hr>
                            <?php endif; ?>
                            <a href="views/auth/perfil.php"> Mi Perfil</a>
                            <a href="views/auth/mis_pedidos.php">📦 Mis Pedidos</a>
                            <a href="views/auth/logout.php"> Cerrar Sesión</a>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Usuario no logueado -->
                    <a href="views/auth/login.php" class="nav-link"> Iniciar Sesión</a>
                    <a href="views/auth/registro.php" class="nav-link btn-registro">Registrarse</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="contenido-principal">
