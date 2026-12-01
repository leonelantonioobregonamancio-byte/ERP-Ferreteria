<?php
// Recibe el formulario de editar.php, valida y actualiza el cliente en la base de datos (UPDATE, paso 2).
require_once "../config/conexion.php";

// Si la pagina se abre sin enviar el formulario, vuelve a la pagina anterior
if (!isset($_POST['id'])) {
    header("Location:index.php");
    exit;
}

// Recibe los datos del formulario (metodo POST); trim() quita espacios sobrantes; ?? usa un valor por defecto si no llega
$id = $_POST['id'];
$nombre = trim($_POST['nombre'] ?? "");
$dni = trim($_POST['dni'] ?? "");
$telefono = trim($_POST['telefono'] ?? "");
$direccion = trim($_POST['direccion'] ?? "");

// Validacion en el servidor: si hay datos vacios o invalidos, regresa con mensaje de error
if ($nombre == "" || strlen($nombre) > 100 || !is_numeric($dni) || strlen($dni) != 8) {
    header("Location:editar.php?id=$id&msg=error_datos");
    exit;
}

// try/catch: si la base de datos falla (ej. dato duplicado) se captura el error y se muestra un mensaje
try {
    // UPDATE: modifica el registro indicado por el id; los ? se llenan con bind_param
    $consulta = $conexion->prepare("update clientes set nombre=?, dni=?, telefono=?, direccion=? where id_cliente=?");
    // bind_param asocia los valores a los ?: s = texto, i = entero, d = decimal
    $consulta->bind_param("ssssi", $nombre, $dni, $telefono, $direccion, $id);
    $consulta->execute();
    $consulta->close();
    $conexion->close();

    // Exito: vuelve al listado mostrando el mensaje de confirmacion
    header("Location:index.php?msg=actualizado");
    exit;
// Si hubo error: vuelve con un mensaje (o se detiene) sin mostrar detalles tecnicos
} catch (Exception $e) {
    header("Location:editar.php?id=$id&msg=error_bd");
    exit;
}
?>
