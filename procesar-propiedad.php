<?php
session_start();
include("setup/config.php");
// Desactivar excepciones para que el script no se detenga si hay un warning
mysqli_report(MYSQLI_REPORT_OFF);
$conexion = conectar();

$mensaje_swal = ""; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Captura de datos
    $id_usuario = (isset($_SESSION['idusuario'])) ? (int)$_SESSION['idusuario'] : 1; 
    $titulo = mysqli_real_escape_string($conexion, $_POST['titulo']);
    $tipo = mysqli_real_escape_string($conexion, $_POST['tipo']);
    $precio = (int)$_POST['precio'];
    $region = mysqli_real_escape_string($conexion, $_POST['region']);
    $comuna = mysqli_real_escape_string($conexion, $_POST['comuna']);
    $area_total = (int)$_POST['area_total'];
    $area_construida = isset($_POST['area_construida']) ? (int)$_POST['area_construida'] : 0;
    $dormitorios = (int)$_POST['dormitorios'];
    $baños = (int)$_POST['baños'];
    $descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']);
    $bodega = isset($_POST['bodega']) ? (int)$_POST['bodega'] : 0;
    $estacionamiento = isset($_POST['estacionamiento']) ? (int)$_POST['estacionamiento'] : 0;
    $logia = isset($_POST['logia']) ? (int)$_POST['logia'] : 0;
    $cocina = isset($_POST['cocina']) ? (int)$_POST['cocina'] : 0;
    $piscina = isset($_POST['piscina']) ? (int)$_POST['piscina'] : 0;

    // 2. Insertar Propiedad
    $sql_propiedad = "INSERT INTO propiedades (titulo, tipo, precio, region, comuna, area_total, area_construida, dormitorios, banos, descripcion, bodega, estacionamiento, logia, cocina, piscina, id_usuario, estado) 
                      VALUES ('$titulo', '$tipo', $precio, '$region', '$comuna', $area_total, $area_construida, $dormitorios, $baños, '$descripcion', $bodega, $estacionamiento, $logia, $cocina, $piscina, $id_usuario, 1)";
    
    if (mysqli_query($conexion, $sql_propiedad)) {
        $id_nueva_propiedad = mysqli_insert_id($conexion);
        
        // 3. Subir Imágenes
        $total_archivos = count($_FILES['fotos']['name']);
        if ($total_archivos > 0 && $_FILES['fotos']['error'][0] == 0) {
            for ($i = 0; $i < $total_archivos; $i++) {
                $nombre_original = $_FILES['fotos']['name'][$i];
                $tmp_name = $_FILES['fotos']['tmp_name'][$i];
                $nuevo_nombre = time() . "_" . $i . "_" . $nombre_original;
                $ruta_destino = "img/" . $nuevo_nombre;
                
                if (move_uploaded_file($tmp_name, $ruta_destino)) {
                    $principal = ($i == 0) ? 1 : 0;
                    $sql_foto = "INSERT INTO fotopropiedades (idprop, nombrefoto, principal, estado) VALUES ($id_nueva_propiedad, '$nuevo_nombre', $principal, 1)";
                    mysqli_query($conexion, $sql_foto);
                }
            }
        }
        $mensaje_swal = "Swal.fire({icon: 'success', title: '¡Publicación Exitosa!', text: 'Propiedad guardada.'}).then(() => { window.location.href = 'admin-propiedades.php'; });";
    } else {
        $mensaje_swal = "Swal.fire({icon: 'error', title: 'Error', text: 'No se pudo guardar la propiedad: " . mysqli_error($conexion) . "'});";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Procesando...</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <script> <?php echo $mensaje_swal; ?> </script>
</body>
</html>