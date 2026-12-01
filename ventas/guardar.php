<?php
// Recibe crear.php, valida e inserta la venta; luego lleva a ver.php para agregar productos.
require_once "../config/conexion.php";

// Si la pagina se abre sin enviar el formulario, vuelve a la pagina anterior
if (!isset($_POST['id_cliente'])) {
    header("Location:crear.php");
    exit;
}

// Recibe los datos del formulario (metodo POST); trim() quita espacios sobrantes; ?? usa un valor por defecto si no llega
$id_cliente = $_POST['id_cliente'];
$fecha = $_POST['fecha'] ?? "";
$estado = $_POST['estado'] ?? "";

// Validaciones en el servidor
if ($id_cliente == 0 || $fecha == "" || ($estado != "Pendiente" && $estado != "Pagada")) {
    header("Location:crear.php?msg=error_datos");
    exit;
}

// try/catch: si la base de datos falla (ej. dato duplicado) se captura el error y se muestra un mensaje
try {
    // INSERT: null en el id porque es AUTO_INCREMENT; los ? se llenan con bind_param
    $consulta = $conexion->prepare("insert into ventas values(null,?,?,?)");
    // bind_param asocia los valores a los ?: s = texto, i = entero, d = decimal
    $consulta->bind_param("ssi", $fecha, $estado, $id_cliente);
    $consulta->execute();
    // insert_id: id que MySQL acaba de generar para la venta
    $id_venta = $conexion->insert_id;
    $consulta->close();
    $conexion->close();

    // Despues de crear la venta se agregan los productos
    header("Location:ver.php?id=$id_venta&msg=guardado");
    exit;
// Si hubo error: vuelve con un mensaje (o se detiene) sin mostrar detalles tecnicos
} catch (Exception $e) {
    header("Location:crear.php?msg=error_bd");
    exit;
}
?>
