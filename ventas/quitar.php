<?php
// Quita un producto de la venta: DEVUELVE la cantidad al stock y borra la linea de detalle_venta.
if (!isset($_GET['id']) || !isset($_GET['venta'])) {
    header("Location:index.php");
    exit;
}

// Conecta con la base de datos (crea la variable $conexion)
require_once "../config/conexion.php";
// Recibe el id por la URL (metodo GET)
$id = $_GET['id'];
$id_venta = $_GET['venta'];

// try/catch: si la base de datos falla (ej. dato duplicado) se captura el error y se muestra un mensaje
try {
    // Buscar la linea para devolver su cantidad al stock
    $stmt = $conexion->prepare("select id_producto, cantidad from detalle_venta where id_detalle=? and id_venta=?");
    // bind_param asocia los valores a los ?: s = texto, i = entero, d = decimal
    $stmt->bind_param("ii", $id, $id_venta);
    $stmt->execute();
    $linea = $stmt->get_result()->fetch_assoc();

    if ($linea) {
        // Devuelve al stock la cantidad que se habia vendido
        $devolver = $conexion->prepare("update productos set stock = stock + ? where id_producto=?");
        $devolver->bind_param("ii", $linea['cantidad'], $linea['id_producto']);
        $devolver->execute();

        // DELETE: borra el registro indicado por el id
        $consulta = $conexion->prepare("delete from detalle_venta where id_detalle=?");
        $consulta->bind_param("i", $id);
        $consulta->execute();
    }

    header("Location:ver.php?id=$id_venta&msg=eliminado");
    exit;
// Si hubo error: vuelve con un mensaje (o se detiene) sin mostrar detalles tecnicos
} catch (Exception $e) {
    exit("No se pudo quitar el producto");
}
?>
