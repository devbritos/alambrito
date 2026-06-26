<?php
include("setup/config.php");

$rut = $_POST['rut'];
$nombre = $_POST['nombre'];
$fecha = $_POST['fecha'];
$email = $_POST['email'];
$clave = $_POST['clave'];
$sexo = $_POST['sexo'];
$telefono = $_POST['telefono'];
$rol = $_POST['rol'];
$sql = "INSERT INTO usuarios 
(rut, nombre, date, usuario, clave, estado, sexo, telefono,rol)
VALUES 
('$rut', '$nombre', '$fecha', '$email', '$clave', 0, '$sexo', '$telefono','gestor')";

$result = mysqli_query(conectar(), $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>
<?php if ($result) { ?>
    Swal.fire({
        icon: 'success',
        title: 'Guardado',
        text: 'Gestor ingresado correctamente'
    }).then(() => {
        window.location = 'admin-gestor.php';
    });
<?php } else { ?>
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: 'No se pudo guardar el gestor'
    });
<?php } ?>
</script>

</body>
</html>