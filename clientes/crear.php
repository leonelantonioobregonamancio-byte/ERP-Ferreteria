<?php
// FORMULARIO para registrar un nuevo cliente (CREATE, paso 1). Envia los datos a guardar.php por POST.
$titulo = "Nuevo cliente";
$activo = "clientes";
$BASE = "../";
// Carga la parte superior comun: <head>, estilos y menu
require "../includes/header.php";
?>
<div class="col-lg-6">
    <h2 class="mb-4">Registrar nuevo cliente</h2>
    <?php /* Formulario: al enviar, los datos viajan por POST a guardar.php */ ?>
    <form action="guardar.php" method="post">
        <div class="mb-3">
            <label class="form-label">Nombre completo</label>
            <input type="text" class="form-control" name="nombre" maxlength="100" required>
        </div>
        <div class="mb-3">
            <label class="form-label">DNI (8 digitos)</label>
            <input type="text" class="form-control" name="dni" maxlength="8" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Telefono</label>
            <input type="text" class="form-control" name="telefono" maxlength="15">
        </div>
        <div class="mb-3">
            <label class="form-label">Direccion</label>
            <input type="text" class="form-control" name="direccion" maxlength="150">
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
<?php require "../includes/footer.php"; ?>
