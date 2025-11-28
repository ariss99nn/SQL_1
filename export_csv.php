<?php
require_once 'sesion.php';
require_once 'conexion.php';
verificarSesion();
$conexion = $conn;
// Obtener datos a exportar
$sql = "SELECT p.id, p.nombre,
p.descripcion, p.precio,
p.stock, c.nombre as categoria
FROM productos p
JOIN categorias c
ON p.categoria_id = c.id
ORDER BY p.nombre";
$resultado = $conexion->query($sql);
// Configurar cabeceras
header('Content-Type: text/csv;
charset=utf-8');
header('Content-Disposition:
attachment;
filename=productos_' .
date('Y-m-d') . '.csv');

// Crear recurso de salida
$output = fopen('php://output', 'w');
// Escribir BOM para UTF-8
fprintf($output,
chr(0xEF).chr(0xBB).chr(0xBF));
// Escribir cabeceras
fputcsv($output,
['ID', 'Nombre', 'Descripción',
'Precio', 'Stock', 'Categoría']);
// Escribir datos
while ($fila =
$resultado->fetch_assoc()) {
fputcsv($output, [
$fila['id'],
$fila['nombre'],
$fila['descripcion'],
$fila['precio'],
$fila['stock'],
$fila['categoria']
]);
}
fclose($output);
exit();
?>