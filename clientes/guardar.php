<?php
// Recibe el formulario de crear.php, valida los datos e inserta el cliente en la base de datos (CREATE, paso 2).
require_once "../config/conexion.php";

// Si la pagina se abre sin enviar el formulario, vuelve a la pagina anterior
if (!isset($_POST['nombre'])) {
    header("Location:crear.php");
    exit;
}

// Recibe los datos del formulario (metodo POST); trim() quita espacios sobrantes; ?? usa un valor por defecto si no llega
$nombre = trim($_POST['nombre']);
$dni = trim($_POST['dni'] ?? "");
$telefono = trim($_POST['telefono'] ?? "");
$direccion = trim($_POST['direccion'] ?? "");

// Validaciones en el servidor
if ($nombre == "" || strlen($nombre) > 100 || !is_numeric($dni) || strlen($dni) != 8) {
    header("Location:crear.php?msg=error_datos");
    exit;
}

// try/catch: si la base de datos falla (ej. dato duplicado) se captura el error y se muestra un mensaje
try {
    // INSERT: null en el id porque es AUTO_INCREMENT; los ? se llenan con bind_param
    $consulta = $conexion->prepare("insert into clientes values(null,?,?,?,?)");
    // bind_param asocia los valores a los ?: s = texto, i = entero, d = decimal
    $consulta->bind_param("ssss", $nombre, $dni, $telefono, $direccion);
    $consulta->execute();
    $consulta->close();
    $conexion->close();

    // Exito: vuelve al listado mostrando el mensaje de confirmacion
    header("Location:index.php?msg=guardado");
    exit;
// Si hubo error: vuelve con un mensaje (o se detiene) sin mostrar detalles tecnicos
} catch (Exception $e) {
    header("Location:crear.php?msg=error_bd");
    exit;
}
?>
