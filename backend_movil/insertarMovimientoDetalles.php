<?php
include '../backend/conexion.php';

$cantidad = $_POST['cantidad'];
$num_lote = $_POST['num_lote'];
$id_movimiento = $_POST['id_movimiento']; 

$mysqli->begin_transaction();

try {
    // 1. Obtener id_lote
    $stmt_lote = $mysqli->prepare("SELECT id_lote FROM lote WHERE num_lote = ?");
    $stmt_lote->bind_param('s', $num_lote);
    $stmt_lote->execute();
    $stmt_lote->bind_result($id_lote);
    $stmt_lote->fetch();
    $stmt_lote->close();

    // 2. Actualizar Stock (Restar cantidad)
    $stmt_update = $mysqli->prepare("UPDATE lote SET cantidad = cantidad - ? WHERE id_lote = ?");
    $stmt_update->bind_param('ii', $cantidad, $id_lote);
    $stmt_update->execute();
    $stmt_update->close();

    // 3. Insertar Detalle
    $stmt_insert = $mysqli->prepare("INSERT INTO MOVIMIENTO_DETALLES (id_movimiento, id_lote, cantidad) VALUES (?,?,?)");
    $stmt_insert->bind_param('iii', $id_movimiento, $id_lote, $cantidad);
    $stmt_insert->execute();
    $stmt_insert->close();

    $mysqli->commit(); // Si todo salió bien, guardamos definitivamente
    echo "1";

} catch (Exception $e) {
    $mysqli->rollback(); // Si hubo error, deshacemos todo
    echo "0";
}
include '../backend/cerrar_conexion.php';
?>