<?php
// Elimina un proveedor (DELETE). Antes comprueba que no tenga registros relacionados.
if (!isset($_GET['id'])) {
    header("Location:index.php");
    exit;
}

// Conecta con la base de datos (crea la variable $conexion)
require_once "../config/conexion.php";
// Recibe el id por la URL (metodo GET)
$id = $_GET['id'];

// No se puede eliminar un proveedor que tiene productos
$stmt = $conexion->prepare("select count(*) as total from productos where id_proveedor=?");
// bind_param asocia los valores a los ?: s = texto, i = entero, d = decimal
$stmt->bind_param("i", $id);
$stmt->execute();
$total = $stmt->get_result()->fetch_assoc()['total'];
// Si tiene registros relacionados, NO se elimina (integridad referencial) y se avisa con mensaje
if ($total > 0) {
    header("Location:index.php?msg=error_relacion");
    exit;
}

// try/catch: si la base de datos falla (ej. dato duplicado) se captura el error y se muestra un mensaje
try {
    // DELETE: borra el registro indicado por el id
    $consulta = $conexion->prepare("delete from proveedores where id_proveedor=?");
    $consulta->bind_param("i", $id);
    $consulta->execute();
    $consulta->close();
    $conexion->close();

    // Exito: vuelve al listado mostrando el mensaje de confirmacion
    header("Location:index.php?msg=eliminado");
    exit;
// Si hubo error: vuelve con un mensaje (o se detiene) sin mostrar detalles tecnicos
} catch (Exception $e) {
    header("Location:index.php?msg=error_relacion");
    exit;
}
?>
