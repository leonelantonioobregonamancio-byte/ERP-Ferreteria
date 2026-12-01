<?php
// LISTADO de productos (READ): tabla con buscador/filtros y botones de editar y eliminar.
require_once "../config/conexion.php";
// Datos para el header: titulo de la pagina, opcion activa del menu y ruta base (../ en subcarpetas)
$titulo = "Productos";
$activo = "productos";
$BASE = "../";

// Texto del buscador (si no se escribio nada queda vacio)
$q = $_GET['q'] ?? "";
$id_categoria = $_GET['categoria'] ?? 0;
// Si llega ?bajo=1 en la URL, solo se muestran los productos con stock bajo
$bajo = isset($_GET['bajo']) ? 1 : 0;
// Los % permiten buscar el texto en cualquier parte (LIKE)
$buscar = "%" . $q . "%";

// INNER JOIN: se muestran los nombres de categoria y proveedor en lugar de los id
// Filtros: texto (nombre o marca), categoria (0 = todas) y stock bajo (0 = todos)
$consulta = "select p.id_producto, p.nombre, p.marca, p.precio, p.stock, p.unidad_medida,
                    c.nombre as categoria, v.nombre as proveedor
             from productos p
             inner join categorias c on c.id_categoria = p.id_categoria
             inner join proveedores v on v.id_proveedor = p.id_proveedor
             where (p.nombre like ? or p.marca like ?)
             and (? = 0 or p.id_categoria = ?)
             and (? = 0 or p.stock < 15)
             order by p.id_producto";
$stmt = $conexion->prepare($consulta);
// bind_param asocia los valores a los ?: s = texto, i = entero, d = decimal
$stmt->bind_param("ssiii", $buscar, $buscar, $id_categoria, $id_categoria, $bajo);
$stmt->execute();
$productos = $stmt->get_result();

// Carga los datos de la lista desplegable (llave foranea) desde la base de datos
$categorias = $conexion->query("select id_categoria, nombre from categorias order by nombre");

// Carga la parte superior comun: <head>, estilos y menu
require "../includes/header.php";
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Productos</h2>
    <a href="crear.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo producto</a>
</div>
<?php /* FILTROS RESPONSIVE: col-12 = cada campo ocupa toda la fila en celular; col-md-* = se reparten en columnas en PC.
         method="get": los datos viajan en la URL y se leen arriba con $_GET */ ?>
<?php /* Buscador/filtros: envia los datos por GET (se ven en la URL) y la pagina vuelve a consultar con ellos */ ?>
<form method="get" class="row g-2 barra-filtros mx-0">
    <div class="col-12 col-md-4"><input type="text" name="q" class="form-control" placeholder="Buscar por nombre o marca" value="<?= htmlspecialchars($q) ?>"></div>
    <div class="col-12 col-md-3">
        <select name="categoria" class="form-select">
            <option value="0">Todas las categorias</option>
            <?php while ($c = $categorias->fetch_assoc()) { ?>
                <option value="<?= $c['id_categoria'] ?>" <?= $id_categoria == $c['id_categoria'] ? "selected" : "" ?>><?= htmlspecialchars($c['nombre']) ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="col-12 col-md-2 d-flex align-items-center">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="bajo" value="1" id="bajo" <?= $bajo ? "checked" : "" ?>>
            <label class="form-check-label" for="bajo">Stock bajo</label>
        </div>
    </div>
    <div class="col-12 col-md-3 d-flex gap-2 align-items-center">
        <button class="btn btn-secondary"><i class="bi bi-funnel"></i> Filtrar</button>
        <a href="index.php" class="btn btn-outline-secondary">Limpiar</a>
    </div>
</form>
<?php /* TABLA RESPONSIVE: si es mas ancha que la pantalla, se desliza de lado en vez de romper la pagina */ ?>
<div class="table-responsive">
    <?php /* Tabla de resultados (Bootstrap) */ ?>
    <table class="table table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Marca</th>
                <th>Categoria</th>
                <th>Proveedor</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php /* Recorre cada fila del resultado y dibuja una fila <tr> de la tabla */ ?>
            <?php while ($fila = $productos->fetch_assoc()) {
                // Color del stock: menos de 15 = bajo, menos de 30 = medio, resto = ok
                if ($fila['stock'] < 15) {
                    $clase = "stock-bajo";
                } elseif ($fila['stock'] < 30) {
                    $clase = "stock-medio";
                } else {
                    $clase = "stock-ok";
                }
            ?>
                <tr>
                    <td class="text-muted"><?= $fila['id_producto'] ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($fila['nombre']) ?></td>
                    <td><?= htmlspecialchars($fila['marca']) ?></td>
                    <td><span class="etiqueta-cat"><?= htmlspecialchars($fila['categoria']) ?></span></td>
                    <td><?= htmlspecialchars($fila['proveedor']) ?></td>
                    <td class="precio">S/ <?= $fila['precio'] ?></td>
                    <td><span class="badge-stock <?= $clase ?>"><?= $fila['stock'] ?> <?= htmlspecialchars($fila['unidad_medida']) ?></span></td>
                    <td class="text-nowrap">
                        <a class="btn btn-sm btn-primary" title="Ingresar stock" href="ingreso.php?id=<?= $fila['id_producto'] ?>"><i class="bi bi-plus"></i></a>
                        <a class="btn btn-sm btn-warning" title="Editar" href="editar.php?id=<?= $fila['id_producto'] ?>"><i class="bi bi-pencil-square"></i></a>
                        <a class="btn btn-sm btn-danger" title="Eliminar" onclick="return confirm('Realmente desea eliminar el producto?')" href="eliminar.php?id=<?= $fila['id_producto'] ?>"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<?php require "../includes/footer.php"; ?>
