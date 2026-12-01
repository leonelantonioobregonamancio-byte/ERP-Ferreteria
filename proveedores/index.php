<?php
// LISTADO de proveedores (READ): tabla con buscador/filtros y botones de editar y eliminar.
require_once "../config/conexion.php";
// Datos para el header: titulo de la pagina, opcion activa del menu y ruta base (../ en subcarpetas)
$titulo = "Proveedores";
$activo = "proveedores";
$BASE = "../";

// Texto del buscador (si no se escribio nada queda vacio)
$q = $_GET['q'] ?? "";
// Los % permiten buscar el texto en cualquier parte (LIKE)
$buscar = "%" . $q . "%";
// Busqueda con LIKE: la consulta se prepara y los ? se llenan despues con bind_param
$stmt = $conexion->prepare("select * from proveedores where nombre like ? or ruc like ? order by id_proveedor");
// bind_param asocia los valores a los ?: s = texto, i = entero, d = decimal
$stmt->bind_param("ss", $buscar, $buscar);
$stmt->execute();
// Resultado de la consulta: se recorre mas abajo con while para dibujar la tabla
$lista = $stmt->get_result();

// Carga la parte superior comun: <head>, estilos y menu
require "../includes/header.php";
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Proveedores</h2>
    <a href="crear.php" class="btn btn-primary">+ Nuevo proveedor</a>
</div>
<?php /* Buscador/filtros: envia los datos por GET (se ven en la URL) y la pagina vuelve a consultar con ellos */ ?>
<form method="get" class="row g-2 mb-3">
    <div class="col-8 col-md-5"><input type="text" name="q" class="form-control" placeholder="Buscar por nombre o RUC" value="<?= htmlspecialchars($q) ?>"></div>
    <div class="col-4"><button class="btn btn-secondary">Buscar</button> <a href="index.php" class="btn btn-link">Limpiar</a></div>
</form>
<div class="table-responsive">
    <?php /* Tabla de resultados (Bootstrap) */ ?>
    <table class="table table-hover bg-white">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Razon social</th>
                <th>RUC</th>
                <th>Telefono</th>
                <th>Correo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php /* Recorre cada fila del resultado y dibuja una fila <tr> de la tabla */ ?>
            <?php while ($fila = $lista->fetch_assoc()) { ?>
                <tr>
                    <td><?= $fila['id_proveedor'] ?></td>
                    <td><?= htmlspecialchars($fila['nombre']) ?></td>
                    <td><?= htmlspecialchars($fila['ruc']) ?></td>
                    <td><?= htmlspecialchars($fila['telefono']) ?></td>
                    <td><?= htmlspecialchars($fila['correo']) ?></td>
                    <td>
                        <?php /* Boton Editar: lleva a editar.php con el id en la URL */ ?>
                        <a class="btn btn-sm btn-warning" href="editar.php?id=<?= $fila['id_proveedor'] ?>"><i class="bi bi-pencil-square"></i></a>
                        <?php /* Boton Eliminar: confirm() pide confirmacion en JavaScript; si acepta va a eliminar.php (es el unico JavaScript propio del proyecto) */ ?>
                        <a class="btn btn-sm btn-danger" onclick="return confirm('Realmente desea eliminar el proveedor?')" href="eliminar.php?id=<?= $fila['id_proveedor'] ?>"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<?php require "../includes/footer.php"; ?>
