<?php
// 1.- Abrir la conexion
include '../backend/conexion.php';

// Asegurar que la conexión trabaje con UTF-8 para evitar caracteres rotos
$mysqli->set_charset("utf8mb4");

// 2.- Prepara la instrucción (query) utilizando "?" para evitar Inyección SQL
$query = "SELECT * FROM insumo WHERE num_insumo = ?";
$stmt = $mysqli->prepare($query);

// Vincular la variable de forma segura ('s' indica que es un string)
$stmt->bind_param("s", $_GET['num_insumo']);

// 3.- Ejecutar la instrucción
$stmt->execute();

// 4.- Preparar la respuesta de la base de datos.
$resultado = $stmt->get_result();

$respuesta = array();

if($resultado->num_rows > 0){
  while($row = $resultado->fetch_assoc()){  
        // Se elimina utf8_encode. Se inserta el array directamente.
        $respuesta[] = $row;
  } 
}

// JSON_UNESCAPED_UNICODE fuerza a que los acentos se vean como texto legible en el JSON
echo json_encode($respuesta, JSON_UNESCAPED_UNICODE);

$stmt->close();

// 5.- Cerrar la conexión de la base de datos.
include '../backend/cerrar_conexion.php';
?>