<?php
// En el hosting gratuito se cambian estos 4 datos por los del proveedor
// Datos de conexion a MySQL (en XAMPP: host localhost, usuario root, sin clave)
$servidor = "localhost";
$user = "root";
$clave = "";
$bd = "bd_ferreteria_final";

// mysqli: abre la conexion; set_charset utf8mb4 permite tildes y la letra n con tilde
// Si falla, se detiene la pagina con un mensaje corto (sin mostrar datos tecnicos)
try {
    $conexion = new mysqli($servidor, $user, $clave, $bd);
    $conexion->set_charset("utf8mb4");
} catch (Exception $e) {
    exit("No se pudo conectar a la bd");
}
?>
