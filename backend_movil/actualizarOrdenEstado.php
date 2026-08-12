<?php
//1.- Abrir la conexion
include '../backend/conexion.php';

//2.- Prepara la instrucción (query) para la base datos.
$query ="UPDATE ORDEN_SALIDA SET estado = ? WHERE id_orden = ?";

$stmt = $mysqli->prepare($query);
$stmt->bind_param('si',
$_POST['estado'],
$_POST['id_orden']
);


// 3.- Ejecutar la instrucción
$stmt->execute();

//4.- preparar la respuesta de la base de datos.
if($stmt->affected_rows>0){        
            echo "1";
    }
           
$stmt->close();

 //5.- Cerrar la conexión de la base de datos.
 include '../backend/cerrar_conexion.php';

?>