<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
header("Location: login.php");
exit();
}
// Verificar si se envió un archivo
if (!isset($_FILES['archivo']) ||
$_FILES['archivo']['error'] !== UPLOAD_ERR_OK) {
echo "Error al subir el archivo";
exit();
}
// Verificar tamaño máximo (2MB)
$max_size = 2 * 1024 * 1024; // 2MB en bytes
if ($_FILES['archivo']['size'] > $max_size) {
echo "El archivo excede el tamaño máximo permitido (2MB)";
exit();
}
// Verificar tipo de archivo
$allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime_type = finfo_file($finfo, $_FILES['archivo']['tmp_name']);
finfo_close($finfo);
if (!in_array($mime_type, $allowed_types)) {
echo "Tipo de archivo no permitido. Solo se aceptan imágenes JPG, PNG y GIF";
exit();
}
// Generar nombre único para el archivo
$extension = pathinfo($_FILES['archivo']['name'], PATHINFO_EXTENSION);
$nombre_archivo = uniqid('img_') . '.' . $extension;
// Directorio de destino
$directorio = 'uploads/perfiles/';
// Crear directorio si no existe
if (!is_dir($directorio)) {
mkdir($directorio, 0755, true);
}
// Ruta completa del archivo
$ruta_archivo = $directorio . $nombre_archivo;
// Mover archivo del directorio temporal al destino final
if (move_uploaded_file($_FILES['archivo']['tmp_name'], $ruta_archivo)) {
// Actualizar ruta de imagen en la base de datos
require_once 'conexion.php';
$conexion = $conn;
$stmt = $conexion->prepare(
"UPDATE usuarios SET foto_perfil = ? WHERE id = ?"
);
$stmt->bind_param("si", $ruta_archivo, $_SESSION['usuario_id']);
$stmt->execute();
// Redireccionar
header("Location: perfil.php?actualizado=1");
} else {
echo "Error al guardar el archivo";
}
?>