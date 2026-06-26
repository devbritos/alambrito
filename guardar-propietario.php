    <?php
    include("setup/config.php");

    $rut = $_POST['rut'];
    $nombre = $_POST['nombre'];
    $fecha = $_POST['fecha'];
    $email = $_POST['email'];
    $clave = $_POST['clave'];
    $sexo = $_POST['sexo'];
    $telefono = $_POST['telefono'];

    $sql = "INSERT INTO usuarios 
    (rut, nombre, date, usuario, clave, estado, sexo, telefono, rol)
    VALUES 
    ('$rut', '$nombre', '$fecha', '$email', '$clave', 1, '$sexo', '$telefono', 'propietario')";

    mysqli_query(conectar(), $sql);
    ?>

    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="UTF-8">
    <title>Guardando...</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>

    <script>
    Swal.fire({
        icon: 'success',
        title: 'Propietario registrado',
        text: 'Se guardó correctamente',
        confirmButtonText: 'OK'
    }).then(() => {
        window.location = "dashboard-propietario.php";
    });
    </script>

    </body>
    </html>