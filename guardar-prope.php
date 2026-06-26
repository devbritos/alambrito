<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once "setup/config.php";

$conn = conectar();

/* ===== DATOS ===== */
$nombre = $_POST['nombre'] ?? '';
$rut = $_POST['rut'] ?? '';
$fecha = $_POST['fecha'] ?? null;
$email = $_POST['email'] ?? '';
$clave = $_POST['clave'] ?? '';
$telefono = $_POST['telefono'] ?? '';

/* ===== VALIDACIÓN ===== */
if (
    $nombre == '' ||
    $rut == '' ||
    $email == '' ||
    $clave == '' ||
    $telefono == ''
) {
    die("Error: campos vacíos");
}

/* ===== FECHA ===== */
if ($fecha == '') {
    $fecha = null;
}

$dateSQL = $fecha ? "'$fecha'" : "NULL";

/* ===== VERIFICAR DUPLICADO ===== */
$check = "SELECT id FROM usuarios WHERE usuario = '$email'";
$result = mysqli_query($conn, $check);

if (mysqli_num_rows($result) > 0) {
    die("Error: usuario ya existe");
}

/* ===== INSERT ===== */
$sql = "INSERT INTO usuarios
(rut, nombre, date, usuario, clave, telefono, estado, rol)
VALUES (
    '$rut',
    '$nombre',
    $dateSQL,
    '$email',
    '$clave',
    '$telefono',
    0,
    'propietario'
)";

if (!mysqli_query($conn, $sql)) {
    die("Error SQL: " . mysqli_error($conn));
}

/* ===== SESIÓN ===== */
$_SESSION['usuario'] = $nombre;
$_SESSION['rol'] = 'propietario';

/* ===== REDIRECCIÓN ===== */
header("Location: dashboard-propietario.php");
exit;
?>