<?php
$servername = "localhost";
$username = "root";
$password = "12345";
$dbname = "tienda_online";
$set_charset = "utf8mb4";
// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);
// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
$conn->set_charset($set_charset);
?>