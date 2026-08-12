<?php
//1.- Abrir la conexion
include '../backend/conexion.php';

//2.- Prepara la instrucción (query) para la base datos.
$query ="UPDATE lote SET cantidad = cantidad - ? WHERE num_lote = ?";

$stmt = $mysqli->prepare($query);
$stmt->bind_param('is',
$_POST['cantidad'],
$_POST['num_lote']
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