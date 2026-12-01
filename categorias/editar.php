<?php
// FORMULARIO de edicion del categoria, cargado con sus datos actuales (UPDATE, paso 1). Envia a actualizar.php.
if (!isset($_GET['id'])) {
    header("Location:index.php");
    exit;
}
// Recibe el id por la URL (metodo GET)
$id = $_GET['id'];

// Conecta con la base de datos (crea la variable $conexion)
require_once "../config/conexion.php";
// Busca el registro a editar (consulta preparada: el ? se llena con bind_param y evita inyeccion SQL)
$stmt = $conexion->prepare("select * from categorias where id_categoria=?");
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
$titulo = "Editar categoria";
$activo = "categorias";
$BASE = "../";
// Carga la parte superior comun: <head>, estilos y menu
require "../includes/header.php";
?>
<div class="col-lg-6">
    <h2 class="mb-4">Editar categoria</h2>
    <?php /* Formulario: al enviar, los datos viajan por POST a actualizar.php */ ?>
    <form action="actualizar.php" method="post">
        <?php /* Campo oculto: lleva el id del registro sin mostrarlo al usuario */ ?>
        <input type="hidden" name="id" value="<?= $fila['id_categoria'] ?>">
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" class="form-control" name="nombre" maxlength="60" value="<?= htmlspecialchars($fila['nombre']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Descripcion</label>
            <input type="text" class="form-control" name="descripcion" maxlength="150" value="<?= htmlspecialchars($fila['descripcion']) ?>">
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
<?php require "../includes/footer.php"; ?>
