<?php
// FORMULARIO para registrar un nuevo categoria (CREATE, paso 1). Envia los datos a guardar.php por POST.
$titulo = "Nueva categoria";
$activo = "categorias";
$BASE = "../";
// Carga la parte superior comun: <head>, estilos y menu
require "../includes/header.php";
?>
<div class="col-lg-6">
    <h2 class="mb-4">Registrar nueva categoria</h2>
    <?php /* Formulario: al enviar, los datos viajan por POST a guardar.php */ ?>
    <form action="guardar.php" method="post">
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" class="form-control" name="nombre" maxlength="60" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Descripcion</label>
            <input type="text" class="form-control" name="descripcion" maxlength="150">
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
<?php require "../includes/footer.php"; ?>
