<?php
// PAGINA DE INICIO: muestra los contadores de cada modulo y la alerta de stock bajo.
require_once "config/conexion.php";
// Datos para el header: titulo de la pagina, opcion activa del menu y ruta base (../ en subcarpetas)
$titulo = "Inicio";
$activo = "inicio";
$BASE = "";

$n_productos = $conexion->query("select count(*) as total from productos")->fetch_assoc()['total'];
$n_categorias = $conexion->query("select count(*) as total from categorias")->fetch_assoc()['total'];
$n_proveedores = $conexion->query("select count(*) as total from proveedores")->fetch_assoc()['total'];
$n_clientes = $conexion->query("select count(*) as total from clientes")->fetch_assoc()['total'];
$n_ventas = $conexion->query("select count(*) as total from ventas")->fetch_assoc()['total'];
$stock_bajo = $conexion->query("select count(*) as total from productos where stock < 15")->fetch_assoc()['total'];

// Carga la parte superior comun: <head>, estilos y menu
require "includes/header.php";
?>
<div class="hero mb-4">
    <h2 class="mb-1"><i class="bi bi-tools"></i> Ferreteria El Constructor</h2>
    <p class="mb-0">Sistema de gestion de inventario y ventas.</p>
</div>
<?php if ($stock_bajo > 0) { ?>
    <div class="aviso-stock mb-4">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div><strong>Atencion:</strong> hay <?= $stock_bajo ?> producto(s) con stock bajo (menos de 15).</div>
        <a href="productos/index.php?bajo=1" class="btn btn-sm btn-warning">Ver productos</a>
    </div>
<?php } ?>
<?php /* GRILLA RESPONSIVE: col-12 = 1 tarjeta por fila en celular, col-sm-6 = 2 en tablet, col-lg-4 = 3 en PC.
         Las 5 tarjetas usan las mismas clases. */ ?>
<div class="row g-3">
    <div class="col-12 col-sm-6 col-lg-4">
        <a href="productos/index.php" class="card-modulo text-decoration-none">
            <div class="icono ic-azul"><i class="bi bi-box-seam"></i></div>
            <div class="cifra"><?= $n_productos ?></div>
            <div class="etiqueta">Productos</div>
        </a>
    </div>
    <div class="col-12 col-sm-6 col-lg-4">
        <a href="categorias/index.php" class="card-modulo text-decoration-none">
            <div class="icono ic-verde"><i class="bi bi-tags"></i></div>
            <div class="cifra"><?= $n_categorias ?></div>
            <div class="etiqueta">Categorias</div>
        </a>
    </div>
    <div class="col-12 col-sm-6 col-lg-4">
        <a href="proveedores/index.php" class="card-modulo text-decoration-none">
            <div class="icono ic-ambar"><i class="bi bi-truck"></i></div>
            <div class="cifra"><?= $n_proveedores ?></div>
            <div class="etiqueta">Proveedores</div>
        </a>
    </div>
    <div class="col-12 col-sm-6 col-lg-4">
        <a href="clientes/index.php" class="card-modulo text-decoration-none">
            <div class="icono ic-cian"><i class="bi bi-people"></i></div>
            <div class="cifra"><?= $n_clientes ?></div>
            <div class="etiqueta">Clientes</div>
        </a>
    </div>
    <div class="col-12 col-sm-6 col-lg-4">
        <a href="ventas/index.php" class="card-modulo text-decoration-none">
            <div class="icono ic-rojo"><i class="bi bi-cart-check"></i></div>
            <div class="cifra"><?= $n_ventas ?></div>
            <div class="etiqueta">Ventas</div>
        </a>
    </div>
</div>
<?php require "includes/footer.php"; ?>
