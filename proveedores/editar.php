<?php
// FORMULARIO de edicion del proveedor, cargado con sus datos actuales (UPDATE, paso 1). Envia a actualizar.php.
if (!isset($_GET['id'])) {
    header("Location:index.php");
    exit;
}
// Recibe el id por la URL (metodo GET)
$id = $_GET['id'];

// Conecta con la base de datos (crea la variable $conexion)
require_once "../config/conexion.php";
// Busca el registro a editar (consulta preparada: el ? se llena con bind_param y evita inyeccion SQL)
$stmt = $conexion->prepare("select * from proveedores where id_proveedor=?");
// bind_param asocia los valores a los ?: s = texto, i = entero, d = decimal
$stmt->bind_param("i", $id);
$stmt->execute();
// get_result + fetch_assoc: obtiene el registro como arreglo asociativo
$fila = $stmt->get_result()->fetch_assoc();
// Si el registro no existe, vuelve al listado con mensaje de error
if (!$fila) {
    header("Location:index.php?msg=error_no_existe");
    exit;
}

// Datos para el header: titulo de la pagina, opcion activa del menu y ruta base (../ en subcarpetas)
$titulo = "Editar proveedor";
$activo = "proveedores";
$BASE = "../";
// Carga la parte superior comun: <head>, estilos y menu
require "../includes/header.php";
?>
<div class="col-lg-6">
    <h2 class="mb-4">Editar proveedor</h2>
    <?php /* Formulario: al enviar, los datos viajan por POST a actualizar.php */ ?>
    <form action="actualizar.php" method="post">
        <?php /* Campo oculto: lleva el id del registro sin mostrarlo al usuario */ ?>
        <input type="hidden" name="id" value="<?= $fila['id_proveedor'] ?>">
        <div class="mb-3">
            <label class="form-label">Razon social</label>
            <input type="text" class="form-control" name="nombre" maxlength="100" value="<?= htmlspecialchars($fila['nombre']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">RUC (11 digitos)</label>
            <input type="text" class="form-control" name="ruc" maxlength="11" value="<?= htmlspecialchars($fila['ruc']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Telefono</label>
            <input type="text" class="form-control" name="telefono" maxlength="15" value="<?= htmlspecialchars($fila['telefono']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Correo</label>
            <input type="email" class="form-control" name="correo" maxlength="100" value="<?= htmlspecialchars($fila['correo']) ?>">
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
<?php require "../includes/footer.php"; ?>
