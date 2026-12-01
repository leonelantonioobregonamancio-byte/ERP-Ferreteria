<?php
// FORMULARIO para registrar un nuevo proveedor (CREATE, paso 1). Envia los datos a guardar.php por POST.
$titulo = "Nuevo proveedor";
$activo = "proveedores";
$BASE = "../";
// Carga la parte superior comun: <head>, estilos y menu
require "../includes/header.php";
?>
<div class="col-lg-6">
    <h2 class="mb-4">Registrar nuevo proveedor</h2>
    <?php /* Formulario: al enviar, los datos viajan por POST a guardar.php */ ?>
    <form action="guardar.php" method="post">
        <div class="mb-3">
            <label class="form-label">Razon social</label>
            <input type="text" class="form-control" name="nombre" maxlength="100" required>
        </div>
        <div class="mb-3">
            <label class="form-label">RUC (11 digitos)</label>
            <input type="text" class="form-control" name="ruc" maxlength="11" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Telefono</label>
            <input type="text" class="form-control" name="telefono" maxlength="15">
        </div>
        <div class="mb-3">
            <label class="form-label">Correo</label>
            <input type="email" class="form-control" name="correo" maxlength="100">
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
<?php require "../includes/footer.php"; ?>
