<?php
// DETALLE de una venta: datos del cliente, productos vendidos con subtotales, total y formulario para agregar productos.
if (!isset($_GET['id'])) {
    header("Location:index.php");
    exit;
}
// Recibe el id por la URL (metodo GET)
$id = $_GET['id'];

// Conecta con la base de datos (crea la variable $conexion)
require_once "../config/conexion.php";

// INNER JOIN ventas + clientes
$stmt = $conexion->prepare(
    "select v.id_venta, v.fecha, v.estado, c.nombre as cliente, c.dni
     from ventas v inner join clientes c on c.id_cliente = v.id_cliente
     where v.id_venta=?"
);
// bind_param asocia los valores a los ?: s = texto, i = entero, d = decimal
$stmt->bind_param("i", $id);
$stmt->execute();
$venta = $stmt->get_result()->fetch_assoc();
// Si el registro no existe, vuelve al listado con mensaje de error
if (!$venta) {
    header("Location:index.php?msg=error_no_existe");
    exit;
}

// INNER JOIN detalle_venta + productos + categorias
$stmt = $conexion->prepare(
    "select d.id_detalle, p.nombre as producto, c.nombre as categoria, d.cantidad, d.precio_unitario
     from detalle_venta d
     inner join productos p on p.id_producto = d.id_producto
     inner join categorias c on c.id_categoria = p.id_categoria
     where d.id_venta=? order by d.id_detalle"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$detalle = $stmt->get_result();

$productos = $conexion->query("select id_producto, nombre, precio, stock from productos where stock > 0 order by nombre");
// Acumulador del total de la venta
$total = 0;

// Datos para el header: titulo de la pagina, opcion activa del menu y ruta base (../ en subcarpetas)
$titulo = "Detalle de venta";
$activo = "ventas";
$BASE = "../";
// Carga la parte superior comun: <head>, estilos y menu
require "../includes/header.php";
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Venta N° <?= $venta['id_venta'] ?></h2>
    <a href="index.php" class="btn btn-secondary">Volver</a>
</div>
<div class="card mb-3">
    <div class="card-body row">
        <div class="col-md-4"><small>Cliente</small>
            <div><?= htmlspecialchars($venta['cliente']) ?> (DNI <?= $venta['dni'] ?>)</div>
        </div>
        <div class="col-md-4"><small>Fecha</small>
            <div><?= $venta['fecha'] ?></div>
        </div>
        <div class="col-md-4"><small>Estado</small>
            <div><?= $venta['estado'] ?></div>
        </div>
    </div>
</div>

<div class="table-responsive">
    <?php /* Tabla de resultados (Bootstrap) */ ?>
    <table class="table bg-white">
        <thead class="table-dark">
            <tr>
                <th>Producto</th>
                <th>Categoria</th>
                <th>Cantidad</th>
                <th>Precio unitario</th>
                <th>Subtotal</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php /* Recorre cada fila del resultado y dibuja una fila <tr> de la tabla */ ?>
            <?php while ($fila = $detalle->fetch_assoc()) {
                $subtotal = $fila['cantidad'] * $fila['precio_unitario'];
                $total = $total + $subtotal;
            ?>
                <tr>
                    <td><?= htmlspecialchars($fila['producto']) ?></td>
                    <td><?= htmlspecialchars($fila['categoria']) ?></td>
                    <td><?= $fila['cantidad'] ?></td>
                    <td>S/ <?= $fila['precio_unitario'] ?></td>
                    <td>S/ <?= number_format($subtotal, 2) ?></td>
                    <td><a class="btn btn-sm btn-danger" onclick="return confirm('Quitar este producto de la venta?')" href="quitar.php?id=<?= $fila['id_detalle'] ?>&venta=<?= $id ?>"><i class="bi bi-trash"></i></a></td>
                </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="text-end">Total</th>
                <th colspan="2">S/ <?= number_format($total, 2) ?></th>
            </tr>
        </tfoot>
    </table>
</div>

<div class="card">
    <div class="card-body">
        <h5>Agregar producto</h5>
        <?php /* Formulario: al enviar, producto y cantidad viajan por POST a agregar.php */ ?>
        <form action="agregar.php" method="post" class="row g-2">
            <?php /* Campo oculto: lleva el id del registro sin mostrarlo al usuario */ ?>
            <input type="hidden" name="id_venta" value="<?= $id ?>">
            <div class="col-md-7">
                <select name="id_producto" class="form-select" required>
                    <option value="">-- Producto --</option>
                    <?php while ($p = $productos->fetch_assoc()) { ?>
                        <option value="<?= $p['id_producto'] ?>"><?= htmlspecialchars($p['nombre']) ?> - S/ <?= $p['precio'] ?> (stock <?= $p['stock'] ?>)</option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-6 col-md-3"><input type="number" name="cantidad" class="form-control" min="1" placeholder="Cantidad" required></div>
            <div class="col-6 col-md-2"><button type="submit" class="btn btn-primary w-100">Agregar</button></div>
        </form>
    </div>
</div>
<?php require "../includes/footer.php"; ?>
