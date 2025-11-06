<aside class="sidebar">
    <div class="logo">
        <link rel="stylesheet" href="../public/css/admin.css">

        <img src="../public/imagenes/logo/logo-dh.png" alt="Logo" style="width:80px; margin-bottom:10px;">
        <h2>DejandoHuella</h2>
        <p>Admin Panel</p>
    </div>
    <nav class="menu">
        <a href="dashboard.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'class="active"' : ''; ?>>
            <span class="menu-icon"></span>
            <span>Dashboard</span>
        </a>
        
        <a href="productos.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'productos.php') ? 'class="active"' : ''; ?>>
            <span class="menu-icon"></span>
            <span>Productos</span>
        </a>
        
        <a href="agregar_producto.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'agregar_producto.php') ? 'class="active"' : ''; ?>>
            <span class="menu-icon"></span>
            <span>Agregar Producto</span>
        </a>
        
        <a href="categorias.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'categorias.php') ? 'class="active"' : ''; ?>>
            <span class="menu-icon"></span>
            <span>Categorías</span>
        </a>
        
        <a href="pedidos.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'pedidos.php') ? 'class="active"' : ''; ?>>
            <span class="menu-icon"></span>
            <span>🛒Pedidos</span>
        </a>
        
        <a href="configuracion.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'configuracion.php') ? 'class="active"' : ''; ?>>
            <span class="menu-icon"></span>
            <span>Configuración</span>
        </a>
        
        <hr>
        
        <a href="../index.php" target="_blank">
            <span class="menu-icon"></span>
            <span>Ver Sitio</span>
        </a>
        
        <a href="logout.php">
            <span class="menu-icon"></span>
            <span>Cerrar Sesión</span>
        </a>
    </nav>
    
    <div class="sidebar-footer">
        <p>Usuario: <strong><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></strong></p>
    </div>
</aside>
