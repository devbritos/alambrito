<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once "setup/config.php";

$conn = conectar();

/* ====== DATOS DEL FORMULARIO ====== */
$nombre = $_POST['nombre'] ?? '';
$rut = $_POST['rut'] ?? '';
$fecha = $_POST['fecha'] ?? null;
$email = $_POST['email'] ?? '';
$clave = $_POST['clave'] ?? '';
$sexo = $_POST['sexo'] ?? '';
$telefono = $_POST['telefono'] ?? '';

/* ====== VALIDACIÓN BÁSICA ====== */
if (
    $nombre == '' ||
    $rut == '' ||
    $email == '' ||
    $clave == '' ||
    $sexo == '' ||
    $telefono == ''
) {
    die("Error: Campos vacíos");
}

/* ====== FECHA NULL SI VIENE VACÍA ====== */
if ($fecha == '') {
    $fecha = null;
}

$dateSQL = $fecha ? "'$fecha'" : "NULL";

/* ====== VERIFICAR SI YA EXISTE USUARIO ====== */
$check = "SELECT id FROM usuarios WHERE usuario = '$email'";
$resultCheck = mysqli_query($conn, $check);

if (mysqli_num_rows($resultCheck) > 0) {
    die("Error: Este email ya está registrado");
}

/* ====== INSERTAR USUARIO ====== */
$sql = "INSERT INTO usuarios
(rut, nombre, date, usuario, clave, sexo, telefono, estado, rol)
VALUES (
    '$rut',
    '$nombre',
    $dateSQL,
    '$email',
    '$clave',
    '$sexo',
    '$telefono',
    0,
    'gestor'
)";

if (!mysqli_query($conn, $sql)) {
    die("Error SQL: " . mysqli_error($conn));
}

/* ====== LOGIN AUTOMÁTICO ====== */
$_SESSION['usuario'] = $nombre;
$_SESSION['rol'] = 'gestor';

/* ====== REDIRECCIÓN ====== */
header("Location: dashboard-gestor.php");
exit;
?>