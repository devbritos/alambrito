<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "setup/config.php";

$conn = conectar();

if ($conn) {
    echo "CONEXION OK";
} else {
    echo "ERROR CONEXION";
}
?>




