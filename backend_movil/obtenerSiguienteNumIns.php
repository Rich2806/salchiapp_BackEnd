<?php
include '../backend/conexion.php';

// Buscamos el último número de insumo registrado
$query = "SELECT num_insumo FROM insumo ORDER BY id_insumo DESC LIMIT 1";
$resultado = $mysqli->query($query);

if ($resultado && $resultado->num_rows > 0) {
    $fila = $resultado->fetch_assoc();
    $ultimo_codigo = $fila['num_insumo']; // Ejemplo: "INS-0015"
    
    // Extraemos solo los números (quitamos los primeros 4 caracteres "INS-")
    $numero = (int) substr($ultimo_codigo, 4);
    $siguiente_numero = $numero + 1;
} else {
    // Si la tabla está vacía, empezamos en 1
    $siguiente_numero = 1;
}

// Formateamos para que siempre tenga 4 dígitos con ceros a la izquierda (DecimalFormat de PHP)
$nuevo_codigo = sprintf("INS-%04d", $siguiente_numero);

echo $nuevo_codigo; // Devolverá algo como "INS-0016"

include '../backend/cerrar_conexion.php';
?>