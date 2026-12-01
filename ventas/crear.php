<?php
// FORMULARIO para registrar una nueva venta (cliente, fecha, estado). Despues se agregan los productos.
require_once "../config/conexion.php";
// Carga los datos de la lista desplegable (llave foranea) desde la base de datos
$clientes = $conexion->query("select id_cliente, nombre from clientes order by nombre");

// Datos para el header: titulo de la pagina, opcion activa del menu y ruta base (../ en subcarpetas)
$titulo = "Nueva venta";
$activo = "ventas";
$BASE = "../";
// Carga la parte superior comun: <head>, estilos y menu
require "../includes/header.php";
?>
<div class="col-lg-6">
    <h2 class="mb-4">Registrar nueva venta</h2>
    <?php /* Formulario: al enviar, los datos viajan por POST a guardar.php */ ?>
    <form action="guardar.php" method="post">
        <div class="mb-3">
            <label class="form-label">Cliente</label>
            <?php /* Lista desplegable llena desde la base de datos: guarda el id (llave foranea) */ ?>
            <select class="form-select" name="id_cliente" required>
                <option value="">-- Seleccione --</option>
                <?php /* Recorre cada fila del resultado y dibuja una fila <tr> de la tabla */ ?>
                <?php while ($fila = $clientes->fetch_assoc()) { ?>
                    <option value="<?= $fila['id_cliente'] ?>"><?= htmlspecialchars($fila['nombre']) ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Fecha</label>
            <input type="date" class="form-control" name="fecha" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Estado</label>
            <select class="form-select" name="estado" required>
                <option value="Pendiente">Pendiente</option>
                <option value="Pagada">Pagada</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Guardar y agregar productos</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
<?php require "../includes/footer.php"; ?>
