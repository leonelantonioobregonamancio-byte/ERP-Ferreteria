<?php
// FORMULARIO para registrar un nuevo producto (CREATE, paso 1). Envia los datos a guardar.php por POST.
require_once "../config/conexion.php";
// Carga los datos de la lista desplegable (llave foranea) desde la base de datos
$categorias = $conexion->query("select id_categoria, nombre from categorias order by nombre");
$proveedores = $conexion->query("select id_proveedor, nombre from proveedores order by nombre");

// Datos para el header: titulo de la pagina, opcion activa del menu y ruta base (../ en subcarpetas)
$titulo = "Nuevo producto";
$activo = "productos";
$BASE = "../";
// Carga la parte superior comun: <head>, estilos y menu
require "../includes/header.php";
?>
<div class="col-lg-7">
    <h2 class="mb-4">Registrar nuevo producto</h2>
    <?php /* Formulario: al enviar, los datos viajan por POST a guardar.php */ ?>
    <form action="guardar.php" method="post">
        <div class="mb-3">
            <label class="form-label">Nombre producto</label>
            <input type="text" class="form-control" name="nombre" maxlength="100" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Descripcion</label>
            <input type="text" class="form-control" name="descripcion" maxlength="255">
        </div>
        <div class="mb-3">
            <label class="form-label">Marca</label>
            <input type="text" class="form-control" name="marca" maxlength="60" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Categoria</label>
            <?php /* Lista desplegable llena desde la base de datos: guarda el id (llave foranea) */ ?>
            <select class="form-select" name="id_categoria" required>
                <option value="">-- Seleccione --</option>
                <?php /* Recorre cada fila del resultado y dibuja una fila <tr> de la tabla */ ?>
                <?php while ($fila = $categorias->fetch_assoc()) { ?>
                    <option value="<?= $fila['id_categoria'] ?>"><?= htmlspecialchars($fila['nombre']) ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Proveedor</label>
            <select class="form-select" name="id_proveedor" required>
                <option value="">-- Seleccione --</option>
                <?php while ($fila = $proveedores->fetch_assoc()) { ?>
                    <option value="<?= $fila['id_proveedor'] ?>"><?= htmlspecialchars($fila['nombre']) ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Precio</label>
            <input type="number" class="form-control" name="precio" step="0.01" min="0.01" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Stock</label>
            <input type="number" class="form-control" name="stock" min="0" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Unidad de medida</label>
            <input type="text" class="form-control" name="unidad_medida" value="Unidad" maxlength="20" required>
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
<?php require "../includes/footer.php"; ?>
