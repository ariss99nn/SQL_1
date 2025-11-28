<?php
require_once 'conexion.php';

$sql = "SELECT id, nombre, apellido, email, telefono, fecha_registro, activo 
        FROM usuarios 
        ORDER BY fecha_registro DESC";

$resultado = $conn->query($sql);
?>
<!DOCTYPE html>
<html>

<head>
    <title>Lista de Usuarios</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .activo {
            color: green;
        }

        .inactivo {
            color: red;
        }
    </style>
</head>

<body>
    <h1>Lista de Usuarios Registrados</h1>

    <?php
    if ($resultado && $resultado->num_rows > 0) {

        echo "<p>Total de usuarios: " . $resultado->num_rows . "</p>";
        echo "<table>";
        echo "<tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Fecha Registro</th>
                <th>Estado</th>
              </tr>";

        while ($fila = $resultado->fetch_assoc()) {

            $estado = $fila["activo"] ? "Activo" : "Inactivo";
            $clase = $fila["activo"] ? "activo" : "inactivo";

            echo "<tr>";
            echo "<td>" . $fila["id"] . "</td>";
            echo "<td>" . $fila["nombre"] . "</td>";
            echo "<td>" . $fila["apellido"] . "</td>";
            echo "<td>" . $fila["email"] . "</td>";
            echo "<td>" . ($fila["telefono"] ? $fila["telefono"] : "No especificado") . "</td>";
            echo "<td>" . date("d/m/Y H:i", strtotime($fila["fecha_registro"])) . "</td>";
            echo "<td class='$clase'>$estado</td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p>No hay usuarios registrados.</p>";
    }

    $conn->close();
    ?>
</body>

</html>
