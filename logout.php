<?php
session_start();
// Verificar que hay una sesión activa
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}
require_once 'conexion.php';
// Si existe token de "recordar", eliminarlo de la base de datos
if (isset($_COOKIE['remember_token'])) {
    $sql = "UPDATE usuarios SET remember_token = NULL WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $_SESSION['usuario_id']);
    $stmt->execute();
    $stmt->close();
    // Eliminar cookie del navegador
    setcookie('remember_token', '', time() - 3600, '/', '', false, true);
}
// Opcional: Registrar logout en tabla de logs
$sql_log = "INSERT INTO logs_sesion (usuario_id, accion, ip_address, user_agent, fecha) VALUES (?, 'logout', ?, ?, NOW())";
$stmt_log = $conn->prepare($sql_log);
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
$stmt_log->bind_param("iss", $_SESSION['usuario_id'], $ip, $user_agent);
$stmt_log->execute();
$stmt_log->close();
// Guardar nombre para mensaje de despedida
$nombre_usuario = $_SESSION['usuario_nombre'] ?? 'Usuario';
// Eliminar todas las variables de sesión
$_SESSION = array();
// Eliminar cookie de sesión si existe
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}
// Destruir la sesión
session_destroy();
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sesión Cerrada</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .logout-container {
            background: white;
            padding: 3rem;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 400px;
            width: 90%;
        }

        .logout-icon {
            font-size: 4rem;
            color: #28a745;
            margin-bottom: 1rem;
        }

        h1 {
            color: #333;
            margin-bottom: 1rem;
        }

        p {
            color: #666;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .btn-group {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .btn-primary {
            background: #007bff;
            color: white;
        }

        .btn-primary:hover {
            background: #0056b3;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #545b62;
        }

        .security-note {
            background: #f8f9fa;
            border-left: 4px solid #28a745;
            padding: 1rem;
            margin-top: 2rem;
            text-align: left;
            font-size: 0.9rem;
        }
    </style>

</head>

<body>
    <div class="logout-container">
        <div class="logout-icon">✓</div>
        <h1>Sesión Cerrada</h1>
        <p>¡Hasta luego, <?php echo htmlspecialchars($nombre_usuario); ?>!</p>
        <p>Tu sesión ha sido cerrada de forma segura. Todos los datos temporales han sido eliminados.</p>
        <div class="btn-group">
            <a href="login.php" class="btn btn-primary">Iniciar Sesión</a>
            <a href="index.html" class="btn btn-secondary">Página Principal</a>
        </div>

        <div class="security-note">
            <strong>Nota de Seguridad:</strong><br>
            • Tu sesión ha sido completamente eliminada<br>
            • Las cookies de "recordar" han sido borradas<br>
            • Es seguro cerrar el navegador
        </div>
    </div>

    <script>
        // Opcional: Redirigir automáticamente después de 10 segundos
        setTimeout(function() {
            window.location.href = 'login.php';
        }, 10000);
        // Prevenir uso del botón "atrás" del navegador
        history.pushState(null, null, location.href);
        window.onpopstate = function() {
            history.go(1);
        };
    </script>
</body>

</html>