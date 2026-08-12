<?php
include '../backend/conexion.php';
// Esto obligará a que los acentos se guarden correctamente desde el inicio
$mysqli->set_charset("utf8mb4");

$num_insumo = $_POST['num_insumo'];
$descripcion = $_POST['descripcion'];
$proveedor = $_POST['proveedor'];

// Insertamos directamente NULL en url_imagen
$query = "INSERT INTO insumo (num_insumo, descripcion, proveedor) VALUES (?, ?, ?)";
$stmt = $mysqli->prepare($query);

// 'sss' porque los 3 datos que recibimos son de tipo String (texto)
$stmt->bind_param('sss', $num_insumo, $descripcion, $proveedor);

if ($stmt->execute()) {
    echo "1"; // Éxito
} else {
    echo "0"; // Error
}

$stmt->close();
include '../backend/cerrar_conexion.php';
?>