<?php
//1.- Abrir la conexion
include '../backend/conexion.php';

//2.- Prepara la instrucción (query) para la base datos.
$query ="SELECT * FROM lote WHERE id_insumo = ? AND fecha_caducidad >= DATE_ADD(CURDATE(), INTERVAL 7 DAY);";

$stmt = $mysqli->prepare($query);

$stmt->bind_param("s", $_POST['id_insumo']);
// 3.- Ejecutar la instrucción
$stmt->execute();

//4.- preparar la respuesta de la base de datos.
$resultado= $stmt->get_result();
$respuesta = array();
$i=0;
if($resultado->num_rows>0){
  while(  $row=$resultado->fetch_assoc()){  
        $respuesta[$i]= array_map('utf8_encode',$row);
        $i++;
  }
}
echo json_encode($respuesta);

//5.- Cerrar la conexión de la base de datos.
 include '../backend/cerrar_conexion.php';
?>