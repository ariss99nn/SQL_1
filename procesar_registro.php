<?php
session_start();
require_once 'conexion.php';

// Array para errores
$errores = [];

// Asegurar que es POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registro_form.html');
    exit();
}

// Sanitizar input
$nombre    = trim($_POST['nombre'] ?? '');
$apellido  = trim($_POST['apellido'] ?? '');
$email     = trim($_POST['email'] ?? '');
$password  = $_POST['password'] ?? '';
$password2 = $_POST['password2'] ?? '';
$telefono  = trim($_POST['telefono'] ?? '');

// Validaciones -------------------------

if (empty($nombre)) $errores[] = "El nombre es obligatorio";
if (empty($apellido)) $errores[] = "El apellido es obligatorio";

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "Email no válido";
}

if (strlen($password) < 6) {
    $errores[] = "La contraseña debe tener al menos 6 caracteres";
}

if ($password !== $password2) {
    $errores[] = "Las contraseñas no coinciden";
}

if (!empty($telefono) && !preg_match('/^[0-9\-\+\(\)\s]+$/', $telefono)) {
    $errores[] = "Formato de teléfono no válido";
}

// Si hay errores → mostrarlos
if (!empty($errores)) {
    echo "<h2>Errores en el registro</h2>";
    echo "<ul>";
    foreach ($errores as $e) echo "<li>$e</li>";
    echo "</ul>";
    echo "<a href='registro_form.html'>Volver</a>";
    exit();
}

// Verificar si email ya existe
$sql = "SELECT id FROM usuarios WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "El email ya está registrado.";
    exit();
}
$stmt->close();

// Insertar usuario
$sql = "INSERT INTO usuarios (nombre, apellido, email, telefono, password, fecha_registro, activo)
        VALUES (?, ?, ?, ?, ?, NOW(), 1)";

$stmt = $conn->prepare($sql);

// Hash seguro
$hash = password_hash($password, PASSWORD_BCRYPT);

$stmt->bind_param("sssss", $nombre, $apellido, $email, $telefono, $hash);

if ($stmt->execute()) {
    echo "<h2>Registro exitoso</h2>";
    echo "<a href='registro_form.html'>Volver</a>";
} else {
    echo "Error al registrar: " . $conn->error;
}

$stmt->close();
$conn->close();
?>