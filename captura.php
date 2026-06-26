<?php
session_start();
include("setup/config.php");
$conexion = conectar(); // Guardamos la conexión en una variable limpia

$email = mysqli_real_escape_string($conexion, $_POST['frmEmail']);
$clave = mysqli_real_escape_string($conexion, $_POST['frmClave']);

$sql = "SELECT * FROM usuarios WHERE usuario = '$email' AND clave = '$clave' LIMIT 1";
$result = mysqli_query($conexion, $sql);

$contador = mysqli_num_rows($result);
$datos = mysqli_fetch_array($result);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Procesando Ingreso...</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<?php if($contador != 0) { 

    // Guardamos en la sesión con los nombres correctos para todo el sistema
    $_SESSION['idusuario'] = $datos['id']; // Si en tu BD se llama 'id', cámbialo a $datos['id']
    $_SESSION['nombre']    = $datos['nombre'];
    $_SESSION['rol']       = $datos['rol'];
    $_SESSION['usuario']   = $datos['usuario']; // 'administrador', 'propietario', 'gestor'

    // Evaluamos a dónde redirigir según el rol
    if($datos['rol'] == 'gestor'){
        $redirect = "dashboard-gestor.php";
    }
    else if($datos['rol'] == 'propietario'){
        // El propietario va directo a su gestor de propiedades personalizado
        $redirect = "dashboard-propietario.php";
    }
    else {
        // Administrador va al dashboard global
        $redirect = "dashboard.php";
    }
?>
    <script>
    Swal.fire({
        icon: 'success',
        title: '¡Bienvenido!',
        text: 'Inicio de sesión correcto',
        confirmButtonColor: '#ffc107'
    }).then(function(){
        window.location.href = "<?= $redirect ?>";
    });
    </script>

<?php } else { ?>

    <script>
    Swal.fire({
        icon: 'error',
        title: 'Error de acceso',
        text: 'Correo o contraseña incorrectos',
        confirmButtonColor: '#dc3545'
    }).then(function(){
        window.location.href = "index.php";
    });
    </script>

<?php } ?>

</body>
</html>