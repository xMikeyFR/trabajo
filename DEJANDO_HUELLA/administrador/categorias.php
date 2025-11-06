<?php
session_start();
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';
$db = Database::getInstance();

$categorias = $db->fetchAll("SELECT * FROM categorias ORDER BY orden ASC");
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorías | Admin Dejando Huella</title>
    <link rel="stylesheet" href="../public/css/admin.css">
    <style>
        /* Estilos específicos para categorías */
        .btn-agregar {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #d4af37, #b89530);
            color: #000 !important;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1em;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
        }

        .btn-agregar:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(212, 175, 55, 0.5);
        }

        .btn-icon {
            font-size: 1.4em;
            font-weight: 900;
        }

        .tabla-wrapper {
            overflow-x: auto;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        .admin-table thead {
            background: linear-gradient(135deg, #000000, #1a1a1a);
            color: #d4af37;
        }

        .admin-table th {
            padding: 16px;
            text-align: left;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.85em;
            border-bottom: 3px solid #d4af37;
        }

        .admin-table td {
            padding: 14px 16px;
            border-bottom: 1px solid #f0f0f0;
        }

        .admin-table tbody tr {
            transition: all 0.2s;
        }

        .admin-table tbody tr:hover {
            background-color: #f9f9f9;
            transform: scale(1.01);
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .admin-table tbody tr:last-child td {
            border-bottom: none;
        }

        .slug-code {
            background: #f4f4f4;
            padding: 4px 10px;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            font-size: 0.9em;
            color: #666;
            border: 1px solid #e0e0e0;
        }

        .badge-tipo {
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 0.8em;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-genero {
            background: #e3f2fd;
            color: #1976d2;
        }

        .badge-deporte {
            background: #fff3e0;
            color: #f57c00;
        }

        .badge-celebridad {
            background: #f3e5f5;
            color: #7b1fa2;
        }

        .badge-general {
            background: #e8f5e9;
            color: #388e3c;
        }

        .badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: 700;
            text-transform: uppercase;
        }

        .badge-success {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
        }

        .badge-danger {
            background: linear-gradient(135deg, #dc3545, #c41e3a);
            color: white;
        }

        .btn-editar {
            background: linear-gradient(135deg, #007bff, #0056b3) !important;
            color: white !important;
            padding: 8px 16px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9em;
            transition: all 0.3s;
            display: inline-block;
        }

        .btn-editar:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.4);
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include 'sidebar.php'; ?>
        
        <main class="main-content">
            <header class="admin-header">
                <h1> Gestión de Categorías</h1>
                <a href="agregar_categoria.php" class="btn-agregar">
                    <span class="btn-icon">+</span>
                    Agregar Categoría
                </a>
            </header>
            
            <div class="section">
                <div class="tabla-wrapper">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Slug</th>
                                <th>Tipo</th>
                                <th>Orden</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categorias as $cat): ?>
                                <tr>
                                    <td><strong><?php echo $cat['id']; ?></strong></td>
                                    <td><?php echo htmlspecialchars($cat['nombre']); ?></td>
                                    <td><code class="slug-code"><?php echo $cat['slug']; ?></code></td>
                                    <td>
                                        <span class="badge-tipo badge-<?php echo $cat['tipo']; ?>">
                                            <?php echo ucfirst($cat['tipo']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $cat['orden']; ?></td>
                                    <td>
                                        <?php if ($cat['activo']): ?>
                                            <span class="badge badge-success">✓ Activa</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger">✕ Inactiva</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="editar_categoria.php?id=<?php echo $cat['id']; ?>" class="btn-editar">Editar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
