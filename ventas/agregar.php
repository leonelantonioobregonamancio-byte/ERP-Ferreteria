<?php
// Agrega un producto a la venta: valida el stock, guarda la linea en detalle_venta y DESCUENTA el stock.
require_once "../config/conexion.php";

// Si la pagina se abre sin enviar el formulario, vuelve a la pagina anterior
if (!isset($_POST['id_venta'])) {
    header("Location:index.php");
    exit;
}

// Recibe los datos del formulario (metodo POST); trim() quita espacios sobrantes; ?? usa un valor por defecto si no llega
$id_venta = $_POST['id_venta'];
$id_producto = $_POST['id_producto'] ?? 0;
$cantidad = $_POST['cantidad'] ?? 0;

// Validacion en el servidor: si hay datos vacios o invalidos, regresa con mensaje de error
if ($id_producto == 0 || !is_numeric($cantidad) || $cantidad < 1) {
    header("Location:ver.php?id=$id_venta&msg=error_stock");
    exit;
}

// try/catch: si la base de datos falla (ej. dato duplicado) se captura el error y se muestra un mensaje
try {
    // Se busca el precio y el stock actual del producto
    $stmt = $conexion->prepare("select precio, stock from productos where id_producto=?");
    // bind_param asocia los valores a los ?: s = texto, i = entero, d = decimal
    $stmt->bind_param("i", $id_producto);
    $stmt->execute();
    $producto = $stmt->get_result()->fetch_assoc();

    // Validar que alcance el stock
    if (!$producto || $cantidad > $producto['stock']) {
        header("Location:ver.php?id=$id_venta&msg=error_stock");
        exit;
    }

    // INSERT: null en el id porque es AUTO_INCREMENT; los ? se llenan con bind_param
    $consulta = $conexion->prepare("insert into detalle_venta values(null,?,?,?,?)");
    $consulta->bind_param("iiid", $id_venta, $id_producto, $cantidad, $producto['precio']);
    $consulta->execute();

    // Descontar el stock
    $descontar = $conexion->prepare("update productos set stock = stock - ? where id_producto=?");
    $descontar->bind_param("ii", $cantidad, $id_producto);
    $descontar->execute();

    header("Location:ver.php?id=$id_venta&msg=guardado");
    exit;
// Si hubo error: vuelve con un mensaje (o se detiene) sin mostrar detalles tecnicos
} catch (Exception $e) {
    exit("No se pudo agregar el producto a la venta");
}
?>
