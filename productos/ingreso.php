<?php
// FORMULARIO de ingreso de mercaderia: muestra el producto y pide la cantidad a sumar (envia a sumar.php).
if (!isset($_GET['id'])) {
    header("Location:index.php");
    exit;
}
// Recibe el id por la URL (metodo GET)
$id = $_GET['id'];

// Conecta con la base de datos (crea la variable $conexion)
require_once "../config/conexion.php";
// Busca el registro a editar (consulta preparada: el ? se llena con bind_param y evita inyeccion SQL)
$stmt = $conexion->prepare("select * from productos where id_producto=?");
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
$titulo = "Ingreso de mercaderia";
$activo = "productos";
$BASE = "../";
// Carga la parte superior comun: <head>, estilos y menu
require "../includes/header.php";
?>
<div class="col-lg-6">
    <h2 class="mb-4">Ingreso de mercaderia</h2>
    <div class="d-flex justify-content-between mb-4">
        <div>
            <small>Producto seleccionado</small>
            <h4><?= htmlspecialchars($fila['nombre']) ?></h4>
        </div>
        <div>
            <small>Stock actual</small>
            <h4><?= $fila['stock'] ?> <?= htmlspecialchars($fila['unidad_medida']) ?></h4>
        </div>
    </div>
    <?php /* Formulario: al enviar, la cantidad viaja por POST a sumar.php */ ?>
    <form action="sumar.php" method="post">
        <?php /* Campo oculto: lleva el id del registro sin mostrarlo al usuario */ ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <div class="mb-3">
            <label class="form-label">Cantidad recibida</label>
            <input type="number" class="form-control" name="cantidad" min="1" required>
        </div>
        <button type="submit" class="btn btn-primary">Registrar ingreso</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
<?php require "../includes/footer.php"; ?>
