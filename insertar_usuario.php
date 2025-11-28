<?php
require 'conexion.php';

// Obtener datos del formulario
$nombre = "Laura";
$apellido = "González";
$email = "laura@email.com";
$password = password_hash("mi_clave_123", PASSWORD_DEFAULT);
$telefono = "555-1234";

// Insertar datos en la base de datos
$sql = "INSERT INTO usuarios (nombre, apellido, email, password, telefono) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $nombre, $apellido, $email, $password, $telefono);
if ($stmt->execute() === TRUE) {
    echo "Usuario insertado correctamente";
} else {
    echo "Error al insertar usuario: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>