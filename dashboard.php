<?php
session_start();

// Función para verificar sesión
function verificarSesion()
{
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: login.php');
        exit();
    }

    // Verificar tiempo de sesión (2 horas)
    if (isset($_SESSION['login_time'])) {
        $tiempo_limite = 2 * 60 * 60;
        if (time() - $_SESSION['login_time'] > $tiempo_limite) {
            session_destroy();
            header('Location: login.php?mensaje=sesion_expirada');
            exit();
        }
    }
}

verificarSesion();
require_once 'conexion.php';

// Obtener datos del usuario logueado
$sql = "SELECT nombre, apellido, email, telefono, fecha_registro FROM usuarios WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['usuario_id']);
$stmt->execute();
$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();
$stmt->close();

// Estadísticas
$sql_stats = "
    SELECT
        (SELECT COUNT(*) FROM usuarios) as total_usuarios,
        (SELECT COUNT(*) FROM usuarios WHERE DATE(fecha_registro) = CURDATE()) as usuarios_hoy
";
$resultado_stats = $conn->query($sql_stats);
$stats = $resultado_stats->fetch_assoc();

$conn->close();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Panel de Control</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        .header {
            background: #007bff;
            color: white;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .welcome {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .stats {
            display: flex;
            gap: 1rem;
        }

        .card {
            flex: 1;
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .logout {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>Panel de Control</h2>
        <a class="logout" href="logout.php">Cerrar Sesión</a>
    </div>

    <div class="container">

        <div class="welcome">
            <h3>Bienvenido, <?php echo htmlspecialchars($usuario['nombre']); ?> 👋</h3>
            <p><strong>Correo:</strong> <?php echo htmlspecialchars($usuario['email']); ?></p>
            <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($usuario['telefono']); ?></p>
            <p><strong>Fecha de registro:</strong> <?php echo $usuario['fecha_registro']; ?></p>
        </div>

        <div class="stats">
            <div class="card">
                <h3>Total Usuarios</h3>
                <p style="font-size: 2rem;"><?php echo $stats['total_usuarios']; ?></p>
            </div>

            <div class="card">
                <h3>Registrados Hoy</h3>
                <p style="font-size: 2rem;"><?php echo $stats['usuarios_hoy']; ?></p>
            </div>
        </div>

    </div>

</body>

</html>