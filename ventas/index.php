<?php
// LISTADO de ventas (READ): tabla con buscador/filtros y botones de editar y eliminar.
require_once "../config/conexion.php";
// Datos para el header: titulo de la pagina, opcion activa del menu y ruta base (../ en subcarpetas)
$titulo = "Ventas";
$activo = "ventas";
$BASE = "../";

// Texto del buscador (si no se escribio nada queda vacio)
$q = $_GET['q'] ?? "";
$estado = $_GET['estado'] ?? "";
$desde = $_GET['desde'] ?? "";
$hasta = $_GET['hasta'] ?? "";
// Los % permiten buscar el texto en cualquier parte (LIKE)
$buscar = "%" . $q . "%";

// INNER JOIN ventas + clientes; el total se calcula con una subconsulta sobre detalle_venta
$consulta = "select v.id_venta, v.fecha, v.estado, c.nombre as cliente,
                    (select coalesce(sum(d.cantidad * d.precio_unitario), 0)
                     from detalle_venta d where d.id_venta = v.id_venta) as total
             from ventas v
             inner join clientes c on c.id_cliente = v.id_cliente
             where c.nombre like ?
             and (? = '' or v.estado = ?)
             and (? = '' or v.fecha >= ?)
             and (? = '' or v.fecha <= ?)
             order by v.id_venta";
$stmt = $conexion->prepare($consulta);
// bind_param asocia los valores a los ?: s = texto, i = entero, d = decimal
$stmt->bind_param("sssssss", $buscar, $estado, $estado, $desde, $desde, $hasta, $hasta);
$stmt->execute();
$ventas = $stmt->get_result();

// Carga la parte superior comun: <head>, estilos y menu
require "../includes/header.php";
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Ventas</h2>
    <a href="crear.php" class="btn btn-primary">+ Nueva venta</a>
</div>
<?php /* Buscador/filtros: envia los datos por GET (se ven en la URL) y la pagina vuelve a consultar con ellos */ ?>
<form method="get" class="row g-2 mb-3">
    <div class="col-12 col-md-3"><input type="text" name="q" class="form-control" placeholder="Cliente" value="<?= htmlspecialchars($q) ?>"></div>
    <div class="col-6 col-md-2">
        <select name="estado" class="form-select">
            <option value="">Todos los estados</option>
            <?php /* selected deja marcada la opcion que tiene el registro */ ?>
            <option value="Pendiente" <?= $estado == "Pendiente" ? "selected" : "" ?>>Pendiente</option>
            <option value="Pagada" <?= $estado == "Pagada" ? "selected" : "" ?>>Pagada</option>
        </select>
    </div>
    <div class="col-6 col-md-2"><input type="date" name="desde" class="form-control" value="<?= htmlspecialchars($desde) ?>"></div>
    <div class="col-6 col-md-2"><input type="date" name="hasta" class="form-control" value="<?= htmlspecialchars($hasta) ?>"></div>
    <div class="col-6 col-md-3"><button class="btn btn-secondary">Filtrar</button> <a href="index.php" class="btn btn-link">Limpiar</a></div>
</form>
<div class="table-responsive">
    <?php /* Tabla de resultados (Bootstrap) */ ?>
    <table class="table table-hover bg-white">
        <thead class="table-dark">
            <tr>
                <th>N°</th>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Estado</th>
                <th>Total</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php /* Recorre cada fila del resultado y dibuja una fila <tr> de la tabla */ ?>
            <?php while ($fila = $ventas->fetch_assoc()) { ?>
                <tr>
                    <td><?= $fila['id_venta'] ?></td>
                    <td><?= $fila['fecha'] ?></td>
                    <td><?= htmlspecialchars($fila['cliente']) ?></td>
                    <td><?= $fila['estado'] ?></td>
                    <td>S/ <?= $fila['total'] ?></td>
                    <td class="text-nowrap">
                        <?php /* Boton Ver: abre el detalle de la venta */ ?>
                        <a class="btn btn-sm btn-info" href="ver.php?id=<?= $fila['id_venta'] ?>"><i class="bi bi-eye"></i></a>
                        <?php /* Boton Editar: lleva a editar.php con el id en la URL */ ?>
                        <a class="btn btn-sm btn-warning" href="editar.php?id=<?= $fila['id_venta'] ?>"><i class="bi bi-pencil-square"></i></a>
                        <?php /* Boton Eliminar: confirm() pide confirmacion en JavaScript; si acepta va a eliminar.php (es el unico JavaScript propio del proyecto) */ ?>
                        <a class="btn btn-sm btn-danger" onclick="return confirm('Realmente desea eliminar la venta y su detalle?')" href="eliminar.php?id=<?= $fila['id_venta'] ?>"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<?php require "../includes/footer.php"; ?>
