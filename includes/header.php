<?php
// Cada pagina define antes: $titulo, $activo y $BASE ("" en la raiz, "../" en los modulos)
$mensajes = [
    "guardado" => ["success", "Registro guardado correctamente."],
    "actualizado" => ["success", "Registro actualizado correctamente."],
    "eliminado" => ["success", "Registro eliminado correctamente."],
    "error_datos" => ["danger", "Datos incompletos o invalidos. Revise el formulario."],
    "error_bd" => ["danger", "No se pudo guardar. Verifique que el dato no este duplicado."],
    "error_relacion" => ["danger", "No se puede eliminar: tiene registros relacionados."],
    "error_stock" => ["danger", "Cantidad invalida o stock insuficiente."],
    "error_no_existe" => ["danger", "El registro no existe."],
];
$msg = $_GET['msg'] ?? "";
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <?php /* VIEWPORT (celular): hace que el telefono use su ancho real y no muestre la pagina como de PC */ ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?> | Ferreteria El Constructor</title>
    <?php /* BOOTSTRAP CSS: trae las clases responsive (col-, navbar-, table-responsive) */ ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- El CSS se imprime dentro de la pagina para que el celular siempre lo reciba -->
    <style>
        <?php readfile(__DIR__ . "/../css/estilo.css"); ?>
    </style>
    <?php /* BOOTSTRAP JS: es lo unico de JavaScript; hace funcionar el boton de las 3 rayitas del menu */ ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <?php /* MENU RESPONSIVE: navbar-expand-lg = menu completo solo en pantalla grande; en celular se oculta */ ?>
    <nav class="navbar navbar-expand-lg barra">
        <div class="container">
            <a class="navbar-brand" href="<?= $BASE ?>index.php"><i class="bi bi-tools"></i> El Constructor</a>
            <?php /* Boton de las 3 rayitas: data-bs-toggle="collapse" muestra/oculta el elemento que indica data-bs-target (#menu) */ ?>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <?php /* Este es el menu que se despliega; su id="menu" coincide con el data-bs-target del boton */ ?>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link <?= $activo == 'productos' ? 'active' : '' ?>" href="<?= $BASE ?>productos/index.php"><i class="bi bi-box-seam"></i> Productos</a></li>
                    <li class="nav-item"><a class="nav-link <?= $activo == 'categorias' ? 'active' : '' ?>" href="<?= $BASE ?>categorias/index.php"><i class="bi bi-tags"></i> Categorias</a></li>
                    <li class="nav-item"><a class="nav-link <?= $activo == 'proveedores' ? 'active' : '' ?>" href="<?= $BASE ?>proveedores/index.php"><i class="bi bi-truck"></i> Proveedores</a></li>
                    <li class="nav-item"><a class="nav-link <?= $activo == 'clientes' ? 'active' : '' ?>" href="<?= $BASE ?>clientes/index.php"><i class="bi bi-people"></i> Clientes</a></li>
                    <li class="nav-item"><a class="nav-link <?= $activo == 'ventas' ? 'active' : '' ?>" href="<?= $BASE ?>ventas/index.php"><i class="bi bi-cart-check"></i> Ventas</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <main class="container my-4">
        <?php if (isset($mensajes[$msg])) { ?>
            <div class="alert alert-<?= $mensajes[$msg][0] ?>"><?= $mensajes[$msg][1] ?></div>
        <?php } ?>
