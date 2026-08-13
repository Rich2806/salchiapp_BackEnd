<?php
include '../backend/conexion.php';

$tipo = $_POST['tipo']; // 'Empleados' o 'Sucursales'
$busqueda = "%" . $_POST['busqueda'] . "%"; // Le agregamos % para buscar coincidencias parciales (LIKE)

$datos = array();

if ($tipo == "Empleados") {
    // Buscamos en empleados por nombre o num_empleado
    $query = "SELECT num_empleado, nombre, telefono, puesto, area FROM empleado WHERE nombre LIKE ? OR num_empleado LIKE ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('ss', $busqueda, $busqueda);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    while ($fila = $resultado->fetch_assoc()) {
        $datos[] = $fila; // Guardamos cada empleado en el arreglo
    }
    $stmt->close();

} else if ($tipo == "Sucursales") {
    // Buscamos en sucursales por nombre
    $query = "SELECT nombre_sucursal, calle, num_interior, num_exterior, colonia, codigo_postal, ubicacion, telefono FROM sucursal WHERE nombre_sucursal LIKE ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('s', $busqueda);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    while ($fila = $resultado->fetch_assoc()) {
        $datos[] = $fila; 
    }
    $stmt->close();
}

// Convertimos el arreglo de PHP a formato JSON para Android
echo json_encode($datos);

include '../backend/cerrar_conexion.php';
?>