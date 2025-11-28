<?php require 'sesion.php'; verificarSesion(); ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda Online</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Catálogo de Productos</h2>

<form method="GET" action="index.php">

    <input type="text" name="q" placeholder="Buscar..." value="<?= $_GET['q'] ?? '' ?>">

    <select name="categoria">
        <option value="">-- Categoría --</option>
        <option value="1" <?= ((($_GET['categoria'] ?? '') == 1) ? 'selected' : '') ?>>Electrónicos</option>
        <option value="2" <?= ((($_GET['categoria'] ?? '') == 2) ? 'selected' : '') ?>>Ropa</option>
        <option value="3" <?= ((($_GET['categoria'] ?? '') == 3) ? 'selected' : '') ?>>Hogar</option>
        <option value="4" <?= ((($_GET['categoria'] ?? '') == 4) ? 'selected' : '') ?>>Deportes</option>
    </select>

    <select name="orden">
        <option value="nombre_asc">Nombre A → Z</option>
        <option value="nombre_desc">Nombre Z → A</option>
        <option value="precio_asc">Precio menor a mayor</option>
        <option value="precio_desc">Precio mayor a menor</option>
    </select>

    <button type="submit">Aplicar filtros</button>
</form>

<div id="lista-productos">
    <?php include 'productos_listado.php'; ?>
</div>

</body>
</html>
