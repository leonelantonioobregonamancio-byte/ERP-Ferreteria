<?php
// FORMULARIO de edicion del venta, cargado con sus datos actuales (UPDATE, paso 1). Envia a actualizar.php.
if (!isset($_GET['id'])) {
    header("Location:index.php");
    exit;
}
// Recibe el id por la URL (metodo GET)
$id = $_GET['id'];

// Conecta con la base de datos (crea la variable $conexion)
require_once "../config/conexion.php";
// Busca el registro a editar (consulta preparada: el ? se llena con bind_param y evita inyeccion SQL)
$stmt = $conexion->prepare("select * from ventas where id_venta=?");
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
// Carga los datos de la lista desplegable (llave foranea) desde la base de datos
$clientes = $conexion->query("select id_cliente, nombre from clientes order by nombre");

// Datos para el header: titulo de la pagina, opcion activa del menu y ruta base (../ en subcarpetas)
$titulo = "Editar venta";
$activo = "ventas";
$BASE = "../";
// Carga la parte superior comun: <head>, estilos y menu
require "../includes/header.php";
?>
<div class="col-lg-6">
    <h2 class="mb-4">Editar venta N° <?= $fila['id_venta'] ?></h2>
    <?php /* Formulario: al enviar, los datos viajan por POST a actualizar.php */ ?>
    <form action="actualizar.php" method="post">
        <?php /* Campo oculto: lleva el id del registro sin mostrarlo al usuario */ ?>
        <input type="hidden" name="id" value="<?= $fila['id_venta'] ?>">
        <div class="mb-3">
            <label class="form-label">Cliente</label>
            <?php /* Lista desplegable llena desde la base de datos: guarda el id (llave foranea) */ ?>
            <select class="form-select" name="id_cliente" required>
                <?php while ($c = $clientes->fetch_assoc()) { ?>
                    <option value="<?= $c['id_cliente'] ?>" <?= $fila['id_cliente'] == $c['id_cliente'] ? "selected" : "" ?>><?= htmlspecialchars($c['nombre']) ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Fecha</label>
            <input type="date" class="form-control" name="fecha" value="<?= $fila['fecha'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Estado</label>
            <select class="form-select" name="estado" required>
                <?php /* selected deja marcada la opcion que tiene el registro */ ?>
                <option value="Pendiente" <?= $fila['estado'] == "Pendiente" ? "selected" : "" ?>>Pendiente</option>
                <option value="Pagada" <?= $fila['estado'] == "Pagada" ? "selected" : "" ?>>Pagada</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
<?php require "../includes/footer.php"; ?>
