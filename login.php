<?php
session_start();

// Si ya está logueado, redirigir
if (isset($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit();
}

require_once 'conexion.php'; // --> Esto crea $conn
$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitizar
    $email = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));
    $password = $_POST['password'] ?? '';
    $recordar = isset($_POST['recordar']);

    // Validaciones
    if (empty($email) || empty($password)) {
        $error = 'Por favor complete todos los campos';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Formato de email inválido';
    } else {

        // ---- OJO: aquí estaba TU ERROR PRINCIPAL ----
        // USABAS $conexion → NO EXISTE
        // SE CAMBIA A $conn

        $sql = "SELECT id, nombre, apellido, email, password, activo 
                FROM usuarios 
                WHERE email = ?";

        $stmt = $conn->prepare($sql);   // ← CORREGIDO
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows === 1) {
            $usuario = $resultado->fetch_assoc();

            // Verificar si está activo
            if (!$usuario['activo']) {
                $error = "Tu cuenta está inactiva. Contacta soporte.";
            } 
            // Verificar contraseña
            elseif (password_verify($password, $usuario['password'])) {

                // Crear sesión
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];

                // Recordar usuario (opcional)
                if ($recordar) {
                    setcookie('usuario_email', $email, time() + (86400 * 30), "/");
                } else {
                    setcookie('usuario_email', '', time() - 3600, "/");
                }

                header('Location: dashboard.php');
                exit();
            } else {
                $error = "Credenciales incorrectas";
            }

        } else {
            $error = "No existe una cuenta con ese correo";
        }

        $stmt->close();
    }

    $conn->close(); // ← CORRECTO
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 400px;
            margin: 100px auto;
            padding: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
        }

        .error {
            color: red;
            margin-bottom: 15px;
            padding: 10px;
            background: #ffe6e6;
            border-radius: 4px;
        }

        .checkbox {
            width: auto;
            margin-right: 5px;
        }
    </style>
</head>

<body>
    <h2>Iniciar Sesión</h2>

    <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required>
        </div>

        <div class="form-group">
            <input type="checkbox" id="recordar" name="recordar" class="checkbox">
            <label for="recordar" style="display: inline;">Recordarme</label>
        </div>

        <button type="submit">Iniciar Sesión</button>
    </form>

    <p><a href="registro_form.html">¿No tienes cuenta? Regístrate</a></p>
</body>

</html>