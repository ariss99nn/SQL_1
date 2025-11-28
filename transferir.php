<?php
require_once 'conexion.php';

// Datos recibidos por POST
$monto = floatval($_POST['monto'] ?? 0);
$cuenta_origen = intval($_POST['cuenta_origen'] ?? 0);
$cuenta_destino = intval($_POST['cuenta_destino'] ?? 0);

// Validaciones básicas
if ($monto <= 0 || $cuenta_origen <= 0 || $cuenta_destino <= 0) {
    die("Datos inválidos");
}

try {

    // ⭐ INICIO DE TRANSACCIÓN
    $conn->begin_transaction();

    // 1️⃣ Verificar saldo de la cuenta origen
    $stmt1 = $conn->prepare("SELECT saldo FROM cuentas WHERE id = ?");
    $stmt1->bind_param("i", $cuenta_origen);
    $stmt1->execute();
    $resultado1 = $stmt1->get_result();

    if ($resultado1->num_rows === 0) {
        throw new Exception("La cuenta origen no existe");
    }

    $saldo_origen = $resultado1->fetch_assoc()['saldo'];

    if ($saldo_origen < $monto) {
        throw new Exception("Saldo insuficiente");
    }

    // 2️⃣ Restar saldo de la cuenta origen
    $stmt2 = $conn->prepare("UPDATE cuentas SET saldo = saldo - ? WHERE id = ?");
    $stmt2->bind_param("di", $monto, $cuenta_origen);
    $stmt2->execute();

    // 3️⃣ Sumar saldo a la cuenta destino
    $stmt3 = $conn->prepare("UPDATE cuentas SET saldo = saldo + ? WHERE id = ?");
    $stmt3->bind_param("di", $monto, $cuenta_destino);
    $stmt3->execute();

    // ⭐ TODO OK → CONFIRMAR TRANSACCIÓN
    $conn->commit();

    echo "Transferencia realizada con éxito";

} catch (Exception $e) {

    // ❌ ERROR → REVERTIR TODO
    $conn->rollback();

    echo "Error en la transferencia: " . $e->getMessage();
}

$conn->close();
?>
