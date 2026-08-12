<?php
include '../backend/conexion.php';

$query = "INSERT INTO MOVIMIENTO (fecha, tipo, destino, id_empleado) VALUES(?,?,?,?)";
$stmt = $mysqli->prepare($query);
$stmt->bind_param('sssi', $_POST['fecha'], $_POST['tipo'], $_POST['destino'], $_POST['id_empleado']);

if ($stmt->execute()) {
    echo $mysqli->insert_id; // Devuelve el ID generado (Ej: 504) a Android
} else {
    echo "0";
}
$stmt->close();
include '../backend/cerrar_conexion.php';
?>