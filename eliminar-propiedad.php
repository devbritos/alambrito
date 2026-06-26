<?php
include("setup/config.php");
$conexion = conectar();

// Inicializamos la variable que contendrá el script de SweetAlert2
$mensaje_swal = "";

if (isset($_GET['idprop'])) {
    $idprop = (int)$_GET['idprop'];
    
    // Ejecutamos la consulta para cambiar el estado a 0 (eliminación lógica)
    $sql = "UPDATE propiedades SET estado = 0 WHERE idprop = $idprop";
    
    if (mysqli_query($conexion, $sql)) {
        
        if (mysqli_affected_rows($conexion) > 0) {
            // ÉXITO: Se modificó la fila correctamente
            $mensaje_swal = "
                Swal.fire({
                    icon: 'success',
                    title: '¡Propiedad Eliminada!',
                    text: 'El inmueble se ha quitado del catálogo con éxito.',
                    showConfirmButton: true
                }).then(() => {
                    window.location.href = 'admin-propiedades.php';
                });
            ";
        } else {
            // ERROR: El ID no existía o ya estaba en estado 0
            $mensaje_swal = "
                Swal.fire({
                    icon: 'warning',
                    title: 'No se realizaron cambios',
                    text: 'La propiedad con ID $idprop no existe o ya había sido eliminada.',
                    showConfirmButton: true
                }).then(() => {
                    window.location.href = 'admin-propiedades.php';
                });
            ";
        }
        
    } else {
        // ERROR CRÍTICO: Falló la sintaxis SQL o falta la columna 'estado'
        $error_db = mysqli_real_escape_string($conexion, mysqli_error($conexion));
        $mensaje_swal = "
            Swal.fire({
                icon: 'error',
                title: 'Error de Base de Datos',
                text: 'No se pudo actualizar el estado. Detalle técnico: $error_db',
                showConfirmButton: true
            }).then(() => {
                window.history.back();
            });
        ";
    }
} else {
    // Si entran al archivo directo sin pasar un ID por la URL
    $mensaje_swal = "
        Swal.fire({
            icon: 'error',
            title: 'Acceso inválido',
            text: 'No se ha proporcionado ningún ID de propiedad para eliminar.',
            showConfirmButton: true
        }).then(() => {
            window.location.href = 'admin-propiedades.php';
        });
    ";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminando Propiedad...</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body class="bg-light">

    <div class="d-flex flex-column justify-content-center align-items-center vh-100 text-dark">
        <div class="spinner-border text-danger mb-3" style="width: 3rem; height: 3rem;" role="status"></div>
        <h5 class="fw-bold">Procesando baja del sistema...</h5>
        <p class="text-muted small">Actualizando estados en la base de datos de la inmobiliaria.</p>
    </div>

    <script>
        // Renderiza dinámicamente la alerta correspondiente según el resultado de PHP
        <?php echo $mensaje_swal; ?>
    </script>
</body>
</html>