<?php
require 'conexion.php';

$id_usuario = 1; // ID del usuario a actualizar
$nuevo_nombre = "Juan Carlos";
$nuevo_apellido = "Pérez Rodríguez";
$nuevo_telefono = "555-9876";
$nuevo_activo = true;

$sql = "UPDATE usuarios 
        SET nombre = ?, apellido = ?, telefono = ?, activo = ? 
        WHERE id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
die("Error en prepare: " . $conexion->error);
}
$stmt->bind_param("sssii", $nuevo_nombre, $nuevo_apellido, $nuevo_telefono, $nuevo_activo, $id_usuario);
if ($stmt->execute()) {
if ($stmt->affected_rows > 0) {
echo "Usuario actualizado correctamente";
echo "<br>Registros afectados: " . $stmt->affected_rows;
} else {
echo "No se encontró el usuario con ID: " . $id_usuario;
}
} else {
echo "Error al actualizar: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>