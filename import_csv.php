<?php
require_once 'sesion.php';
require_once 'conexion.php';
verificarSesion();
if ($_SERVER['REQUEST_METHOD'] ===
'POST' &&
isset($_FILES['archivo_csv'])) {
$archivo =
$_FILES['archivo_csv'];
$tipo_archivo =
mime_content_type(
$archivo['tmp_name']
);
if ($tipo_archivo !== 'text/csv'
&& $tipo_archivo !==
'text/plain') {
echo "El archivo debe ser CSV";
exit();
}
// Abrir archivo
$handle = fopen(
$archivo['tmp_name'], 'r'
);
if ($handle !== FALSE) {
// Leer cabeceras
$cabeceras = fgetcsv($handle);
// Inicializar contadores
$creados = 0;
$actualizados = 0;
$errores = 0;
$conexion =
$conn;
$conexion->begin_transaction();
try {
// Leer línea por línea
while (($datos =
fgetcsv($handle))
!== FALSE) {
// Procesar cada línea
// Validar y guardar/
// actualizar

// Implementación
// completa...
}
$conexion->commit();
echo "Importación completada";
} catch (Exception $e) {
$conexion->rollback();
echo "Error: " .
$e->getMessage();
}
fclose($handle);
}
}
?>