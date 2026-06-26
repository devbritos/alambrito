<?php
include("setup/config.php");
$id = $_GET['id'];

$sql = "DELETE FROM usuarios WHERE id='$id'";
mysqli_query(conectar(), $sql);

header("Location: admin-propietarios.php");
?>