<?php
// Elimina una venta: primero devuelve el stock de sus productos; el detalle se borra solo (ON DELETE CASCADE).
if (!isset($_GET['id'])) {
    header("Location:index.php");
    exit;
}

// Conecta con la base de datos (crea la variable $conexion)
require_once "../config/conexion.php";
// Recibe el id por la URL (metodo GET)
$id = $_GET['id'];

// try/catch: si la base de datos falla (ej. dato duplicado) se captura el error y se muestra un mensaje
try {
    // Antes de borrar la venta se devuelve al stock lo que se habia vendido
    $stmt = $conexion->prepare("select id_producto, cantidad from detalle_venta where id_venta=?");
    // bind_param asocia los valores a los ?: s = texto, i = entero, d = decimal
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $lineas = $stmt->get_result();
    while ($linea = $lineas->fetch_assoc()) {
        // Devuelve al stock la cantidad que se habia vendido
        $devolver = $conexion->prepare("update productos set stock = stock + ? where id_producto=?");
        $devolver->bind_param("ii", $linea['cantidad'], $linea['id_producto']);
        $devolver->execute();
    }

    // El detalle se elimina automaticamente (on delete cascade)
    $consulta = $conexion->prepare("delete from ventas where id_venta=?");
    $consulta->bind_param("i", $id);
    $consulta->execute();
    $consulta->close();
    $conexion->close();

    // Exito: vuelve al listado mostrando el mensaje de confirmacion
    header("Location:index.php?msg=eliminado");
    exit;
// Si hubo error: vuelve con un mensaje (o se detiene) sin mostrar detalles tecnicos
} catch (Exception $e) {
    exit("No se pudo eliminar la venta");
}
?>
