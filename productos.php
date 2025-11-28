<?php
require_once 'sesion.php';
require_once 'conexion.php';
$conexion = $conn;
verificarSesion();
// Determinar si es edición o creación
$edicion = false;
$producto = null;
if (isset($_GET['id'])) {
$id = (int)$_GET['id'];
$edicion = true;

// Obtener datos del producto
$stmt = $conexion->prepare(
"SELECT p.*, c.nombre as categoria_nombre
FROM productos p
JOIN categorias c ON p.categoria_id = c.id
WHERE p.id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
if ($resultado->num_rows === 0) {
header("Location: listar.php?error=no_encontrado");
exit();
}
$producto = $resultado->fetch_assoc();
}
// Obtener categorías para el select
$categorias = $conexion->query(
"SELECT id, nombre FROM categorias ORDER BY nombre"
);
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $edicion ? 'Editar' : 'Crear'; ?> Producto</title>
<link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="contenedor">
<form method="post"
action="<?php echo $edicion ? 'actualizar.php?id='.$id : 'guardar.php'; ?>"
enctype="multipart/form-data"
class="form-producto">
<h2><?php echo $edicion ? 'Editar' : 'Crear'; ?> Producto</h2>
<div class="form-group">
<label for="nombre">Nombre:</label>
<input type="text" id="nombre" name="nombre"
value="<?php echo $edicion ? htmlspecialchars($producto['nombre']) : ''; ?>"
required>
</div>

<div class="form-group">
<label for="descripcion">Descripción:</label>
<textarea id="descripcion" name="descripcion" rows="4"><?php echo $edicion ? htmlspecialchars($producto['descripcion']) : ''; ?></textarea>
</div>

<div class="form-row">
<div class="form-group col">
<label for="precio">Precio:</label>
<input type="number" id="precio" name="precio"
step="0.01" min="0"
value="<?php echo $edicion ? $producto['precio'] : ''; ?>"
required>
</div>

<div class="form-group col">
<label for="stock">Stock:</label>
<input type="number" id="stock" name="stock"
min="0"
value="<?php echo $edicion ? $producto['stock'] : ''; ?>"
required>
</div>
</div>

<div class="form-group">
<label for="categoria_id">Categoría:</label>
<select id="categoria_id" name="categoria_id" required>
<option value="">Seleccionar categoría</option>
<?php while ($cat = $categorias->fetch_assoc()): ?>
<option value="<?php echo $cat['id']; ?>"
<?php echo ($edicion && $producto['categoria_id'] == $cat['id']) ? 'selected' : ''; ?>>
<?php echo htmlspecialchars($cat['nombre']); ?>
</option>
<?php endwhile; ?>
</select>
</div>

<div class="form-actions">
<button type="submit" class="btn btn-primary">
<?php echo $edicion ? 'Actualizar' : 'Guardar'; ?> Producto
</button>
<a href="listar.php" class="btn btn-secondary">Cancelar</a>
</div>
</form>
</div>
</body>
</html>