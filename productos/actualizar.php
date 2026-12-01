<?php
// Recibe el formulario de editar.php, valida y actualiza el producto en la base de datos (UPDATE, paso 2).
require_once "../config/conexion.php";

// Si la pagina se abre sin enviar el formulario, vuelve a la pagina anterior
if (!isset($_POST['id'])) {
    header("Location:index.php");
    exit;
}

// Recibe los datos del formulario (metodo POST); trim() quita espacios sobrantes; ?? usa un valor por defecto si no llega
$id = $_POST['id'];
$nombre = trim($_POST['nombre'] ?? "");
$descripcion = trim($_POST['descripcion'] ?? "");
$marca = trim($_POST['marca'] ?? "");
$id_categoria = $_POST['id_categoria'] ?? 0;
$id_proveedor = $_POST['id_proveedor'] ?? 0;
$precio = $_POST['precio'] ?? 0;
$stock = $_POST['stock'] ?? 0;
$unidad = trim($_POST['unidad_medida'] ?? "");

// Validacion en el servidor: si hay datos vacios o invalidos, regresa con mensaje de error
if ($nombre == "" || $marca == "" || $unidad == "" || $id_categoria == 0 || $id_proveedor == 0 || !is_numeric($precio) || $precio <= 0 || !is_numeric($stock) || $stock < 0) {
    header("Location:editar.php?id=$id&msg=error_datos");
    exit;
}

// try/catch: si la base de datos falla (ej. dato duplicado) se captura el error y se muestra un mensaje
try {
    // Consulta preparada (SQL en la linea siguiente); los ? se llenan con bind_param
    $consulta = $conexion->prepare(
        "update productos set nombre=?, descripcion=?, marca=?, precio=?, stock=?, unidad_medida=?, id_categoria=?, id_proveedor=? where id_producto=?"
    );
    // bind_param asocia los valores a los ?: s = texto, i = entero, d = decimal
    $consulta->bind_param("sssdisiii", $nombre, $descripcion, $marca, $precio, $stock, $unidad, $id_categoria, $id_proveedor, $id);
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
