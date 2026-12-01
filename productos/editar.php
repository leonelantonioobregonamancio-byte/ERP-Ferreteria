<?php
// FORMULARIO de edicion del producto, cargado con sus datos actuales (UPDATE, paso 1). Envia a actualizar.php.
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
// Carga los datos de la lista desplegable (llave foranea) desde la base de datos
$categorias = $conexion->query("select id_categoria, nombre from categorias order by nombre");
$proveedores = $conexion->query("select id_proveedor, nombre from proveedores order by nombre");

// Datos para el header: titulo de la pagina, opcion activa del menu y ruta base (../ en subcarpetas)
$titulo = "Editar producto";
$activo = "productos";
$BASE = "../";
// Carga la parte superior comun: <head>, estilos y menu
require "../includes/header.php";
?>
<div class="col-lg-7">
    <h2 class="mb-4">Editar producto</h2>
    <?php /* Formulario: al enviar, los datos viajan por POST a actualizar.php */ ?>
    <form action="actualizar.php" method="post">
        <?php /* Campo oculto: lleva el id del registro sin mostrarlo al usuario */ ?>
        <input type="hidden" name="id" value="<?= $fila['id_producto'] ?>">
        <div class="mb-3">
            <label class="form-label">Nombre producto</label>
            <input type="text" class="form-control" name="nombre" maxlength="100" value="<?= htmlspecialchars($fila['nombre']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Descripcion</label>
            <input type="text" class="form-control" name="descripcion" maxlength="255" value="<?= htmlspecialchars($fila['descripcion']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Marca</label>
            <input type="text" class="form-control" name="marca" maxlength="60" value="<?= htmlspecialchars($fila['marca']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Categoria</label>
            <?php /* Lista desplegable llena desde la base de datos: guarda el id (llave foranea) */ ?>
            <select class="form-select" name="id_categoria" required>
                <?php while ($c = $categorias->fetch_assoc()) { ?>
                    <option value="<?= $c['id_categoria'] ?>" <?= $fila['id_categoria'] == $c['id_categoria'] ? "selected" : "" ?>><?= htmlspecialchars($c['nombre']) ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Proveedor</label>
            <select class="form-select" name="id_proveedor" required>
                <?php while ($p = $proveedores->fetch_assoc()) { ?>
                    <option value="<?= $p['id_proveedor'] ?>" <?= $fila['id_proveedor'] == $p['id_proveedor'] ? "selected" : "" ?>><?= htmlspecialchars($p['nombre']) ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Precio</label>
            <input type="number" class="form-control" name="precio" step="0.01" min="0.01" value="<?= $fila['precio'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Stock</label>
            <input type="number" class="form-control" name="stock" min="0" value="<?= $fila['stock'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Unidad de medida</label>
            <input type="text" class="form-control" name="unidad_medida" maxlength="20" value="<?= htmlspecialchars($fila['unidad_medida']) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
<?php require "../includes/footer.php"; ?>
