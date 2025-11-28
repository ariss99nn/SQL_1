<?php
require 'sesion.php';
verificarSesion();

require 'conexion.php';

// Parámetros
$registrosPorPagina = 10;
$paginaActual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$inicio = ($paginaActual - 1) * $registrosPorPagina;

// Filtros
$condiciones = [];
$param = [];
$tipos = "";

// Filtro búsqueda
if (!empty($_GET['q'])) {
    $condiciones[] = "(p.nombre LIKE ? OR p.descripcion LIKE ?)";
    $busqueda = "%" . $_GET['q'] . "%";
    $param[] = $busqueda;
    $param[] = $busqueda;
    $tipos .= "ss";
}

// Filtro categoría
if (!empty($_GET['categoria'])) {
    $condiciones[] = "p.categoria_id = ?";
    $param[] = $_GET['categoria'];
    $tipos .= "i";
}

// Ordenamiento
$orden = "p.nombre ASC";
if (isset($_GET['orden'])) {
    switch ($_GET['orden']) {
        case "nombre_desc": $orden = "p.nombre DESC"; break;
        case "precio_asc":  $orden = "p.precio ASC"; break;
        case "precio_desc": $orden = "p.precio DESC"; break;
    }
}

// Construcción del SQL
$sql = "SELECT p.*, c.nombre AS categoria
        FROM productos p
        LEFT JOIN categorias c ON p.categoria_id = c.id";

if (!empty($condiciones)) {
    $sql .= " WHERE " . implode(" AND ", $condiciones);
}

$sql .= " ORDER BY $orden LIMIT ?, ?";

$param[] = $inicio;
$param[] = $registrosPorPagina;
$tipos .= "ii";

// Ejecutar
$stmt = $conn->prepare($sql);
$stmt->bind_param($tipos, ...$param);
$stmt->execute();
$resultado = $stmt->get_result();

// Mostrar
echo "<ul>";

while ($row = $resultado->fetch_assoc()) {
    echo "<li>
            <strong>{$row['nombre']}</strong> – \${$row['precio']} <br>
            <small>Categoría: {$row['categoria']}</small>
        </li>";
}

echo "</ul>";

// TOTAL DE REGISTROS
$sqlTotal = "SELECT COUNT(*) FROM productos";
$totalReg = $conn->query($sqlTotal)->fetch_row()[0];

$totalPaginas = ceil($totalReg / $registrosPorPagina);

// Paginación
echo "<div class='pagination'>";

if ($paginaActual > 1) {
    echo "<a href='?pagina=" . ($paginaActual - 1) . "'>Anterior</a>";
}

for ($i = 1; $i <= $totalPaginas; $i++) {
    if ($i == $paginaActual) {
        echo "<span class='actual'>$i</span>";
    } else {
        echo "<a href='?pagina=$i'>$i</a>";
    }
}

if ($paginaActual < $totalPaginas) {
    echo "<a href='?pagina=" . ($paginaActual + 1) . "'>Siguiente</a>";
}

echo "</div>";
