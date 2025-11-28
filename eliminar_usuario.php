<?php
require 'conexion.php';

$id_usuario = 4; // ID del usuario a eliminar

$sql = "DELETE FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Error en prepare: " . $conn->error);
}
$stmt->bind_param("i", $id_usuario);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "Usuario eliminado correctamente";
        echo "<br>Registros afectados: " . $stmt->affected_rows;
    } else {
        echo "No se encontró el usuario con ID: " . $id_usuario;
    }
} else {
    echo "Error al eliminar: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>