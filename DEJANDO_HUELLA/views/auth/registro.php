<?php
session_start();

if (isset($_SESSION['usuario_id'])) {
    header('Location: ../../index.php');
    exit;
}

$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once '../../config/database.php';
    
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmar = $_POST['confirmar_password'];
    
    if ($password !== $confirmar) {
        $error = 'Las contraseñas no coinciden';
    } elseif (strlen($password) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres';
    } else {
        $db = Database::getInstance();
        
        $existe = $db->fetchOne("SELECT id FROM usuarios WHERE email = ?", [$email]);
        if ($existe) {
            $error = 'Este correo electrónico ya está registrado';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $db->query("INSERT INTO usuarios (nombre, email, password, rol) VALUES (?, ?, ?, 'cliente')",
                    [$nombre, $email, $hash]);
            
            $exito = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Dejando Huella</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1a1a1a 0%, #000000 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .registro-container {
            background: white;
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(212, 175, 55, 0.3);
            max-width: 500px;
            width: 100%;
            animation: fadeIn 0.5s;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-texto {
            font-size: 2.5em;
            font-weight: 800;
            background: linear-gradient(135deg, #d4af37, #f4e09d);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        h2 {
            text-align: center;
            color: #000;
            margin-bottom: 10px;
            font-size: 1.8em;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }

        .form-grupo {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1em;
            transition: all 0.3s;
        }

        input:focus {
            outline: none;
            border-color: #d4af37;
            box-shadow: 0 0 10px rgba(212, 175, 55, 0.2);
        }

        .btn-registro {
            width: 100%;
            background: linear-gradient(135deg, #d4af37, #b89530);
            color: #000;
            padding: 15px;
            border: none;
            border-radius: 10px;
            font-size: 1.1em;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 10px;
        }

        .btn-registro:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.5);
        }

        .alert-error {
            background: #fee;
            color: #c00;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #c00;
            font-weight: 600;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #28a745;
            font-weight: 600;
            text-align: center;
        }

        .alert-success a {
            color: #155724;
            text-decoration: underline;
            font-weight: 700;
        }

        .links {
            text-align: center;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid #e0e0e0;
        }

        .links a {
            color: #d4af37;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .links a:hover {
            color: #b89530;
            text-decoration: underline;
        }

        .volver {
            text-align: center;
            margin-top: 20px;
        }

        .volver a {
            color: #666;
            text-decoration: none;
        }

        .volver a:hover {
            color: #d4af37;
        }
    </style>
</head>
<body>
    <div class="registro-container">
        <div class="logo">
            <h1 class="logo-texto">DejandoHuella</h1>
        </div>
        
        <h2>Crear Cuenta</h2>
        <p class="subtitle">Regístrate para comprar</p>
        
        <?php if ($error): ?>
            <div class="alert-error"> <?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($exito): ?>
            <div class="alert-success">
                ¡Registro exitoso!<br>
                <a href="login.php">Iniciar sesión ahora</a>
            </div>
        <?php else: ?>
            <form method="POST">
                <div class="form-grupo">
                    <label for="nombre">Nombre completo</label>
                    <input type="text" name="nombre" id="nombre" placeholder="Juan Pérez" required>
                </div>
                
                <div class="form-grupo">
                    <label for="email">Correo electrónico</label>
                    <input type="email" name="email" id="email" placeholder="tu@email.com" required>
                </div>
                
                <div class="form-grupo">
                    <label for="password">Contraseña</label>
                    <input type="password" name="password" id="password" placeholder="••••••••" required minlength="6">
                </div>
                
                <div class="form-grupo">
                    <label for="confirmar_password">Confirmar contraseña</label>
                    <input type="password" name="confirmar_password" id="confirmar_password" placeholder="••••••••" required>
                </div>
                
                <button type="submit" class="btn-registro">Crear Cuenta</button>
            </form>
            
            <div class="links">
                <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
            </div>
        <?php endif; ?>
        
        <div class="volver">
            <a href="../../index.php">← Volver a la tienda</a>
        </div>
    </div>
</body>
</html>
