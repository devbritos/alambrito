<?php
include("setup/config.php");
$conexion = conectar();

$idprop = isset($_GET['idprop']) ? (int)$_GET['idprop'] : 0;

if ($idprop == 0) {
    header("Location: admin-propiedades.php");
    exit;
}

$mensaje_swal = ""; // Variable para almacenar alertas de SweetAlert2 

// --- BLOQUE QUE PROCESA LA IMAGEN (Solo se ejecuta al presionar "Subir Imagen") ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['frmImgP'])) {
    $idprop = (int)$_POST['idprop'];
    
    // 1. VALIDAR CANTIDAD MÁXIMA (Rúbrica exige entre 1 y 10 fotografías) 
    $sql_count = "SELECT COUNT(*) as total FROM fotopropiedades WHERE idprop = $idprop";
    $res_count = mysqli_query($conexion, $sql_count);
    $row_count = mysqli_fetch_assoc($res_count);
    
    if ($row_count['total'] >= 10) {
        $mensaje_swal = "
            Swal.fire({
                icon: 'error',
                title: 'Límite alcanzado',
                text: 'Esta propiedad ya cuenta con el máximo de 10 fotografías permitidas.'
            });
        ";
    } else {
        $archivo = $_FILES['frmImgP'];
        
        // Validar que realmente se haya seleccionado un archivo [cite: 10]
        if ($archivo['error'] == UPLOAD_ERR_NO_FILE) {
            $mensaje_swal = "
                Swal.fire({
                    icon: 'warning',
                    title: 'Campo vacío',
                    text: 'Por favor, selecciona una imagen antes de continuar.'
                });
            ";
        } else {
            $nombre_original = $archivo['name'];
            $extension = strtolower(pathinfo($nombre_original, PATHINFO_EXTENSION));
            
            // 2. VALIDAR FORMATOS PERMITIDOS (JPG, JPEG, PNG, WEBP) 
            $formatos_permitidos = ['jpg', 'jpeg', 'png', 'webp'];
            
            if (!in_array($extension, $formatos_permitidos)) {
                $mensaje_swal = "
                    Swal.fire({
                        icon: 'error',
                        title: 'Formato no válido',
                        text: 'Solo se permiten imágenes en formato JPG, JPEG, PNG o WEBP.'
                    });
                ";
            } else {
                // 3. MOVER Y GUARDAR EN BASE DE DATOS
                $nuevo_nombre = time() . "_" . $nombre_original; // Evita nombres duplicados
                $ruta_destino = "img/" . $nuevo_nombre;
                
                if (move_uploaded_file($archivo['tmp_name'], $ruta_destino)) {
                    // Si es la primera imagen de la propiedad, será la principal automáticamente 
                    $principal = ($row_count['total'] == 0) ? 1 : 0;
                    
                    $sql_insert = "INSERT INTO fotopropiedades (idprop, nombrefoto, principal, estado) 
                                   VALUES ($idprop, '$nuevo_nombre', $principal, 1)";
                    mysqli_query($conexion, $sql_insert);
                    
                    $mensaje_swal = "
                        Swal.fire({
                            icon: 'success',
                            title: '¡Éxito!',
                            text: 'La fotografía se ha subido correctamente.',
                            showConfirmButton: true
                        }).then((result) => {
                            window.location.href = 'crud-propiedades.php?idprop=$idprop';
                        });
                    ";
                } else {
                    $mensaje_swal = "
                        Swal.fire({
                            icon: 'error',
                            title: 'Error de servidor',
                            text: 'No se pudo mover el archivo. Verifica los permisos de la carpeta img/ en AWS.'
                        });
                    ";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brito's Inmobiliaria - Subir Imágenes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/admin-gestor.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>  
  <div class="container-fluid">
    <div class="row">

      <aside class="col-lg-2 sidebar">
        <div class="brand-box mb-4">
          <h2 class="brand-title">Brito's inmobiliaria</h2>
          <p class="brand-sub">Dashboard administrativo</p>
        </div>
        <nav>
          <a href="dashboard.php" class="menu-link">Inicio</a>
          <a href="admin-propiedades.php" class="menu-link">Propiedades</a>
          <a href="admin-propietarios.php" class="menu-link">Propietarios</a>
          <a href="" class="menu-link active">Gestores</a>
          <a href="#" class="menu-link">Usuarios</a>
          <a href="#" class="menu-link">Mensajes</a>
          <a href="#" class="menu-link">Reportes</a>
          <a href="#" class="menu-link">Configuración</a>
        </nav>
      </aside>

      <main class="col-lg-10 px-0">

        <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
          <div>
            <h3 class="mb-1">CRUD PROPIEDADES</h3>
          </div>
          <div class="d-flex gap-2">
            <button class="btn btn-light">Cerrar sesión</button>
          </div>
        </div>

        <div class="content-area p-4">

          <div class="welcome-box mb-4">
            <div class="row align-items-center">
              <div class="col-md-8">
                <h4 class="mb-2">AÑADIR FOTOGRAFÍA</h4>
                <p class="mb-0">Subiendo imagen para la propiedad ID: <?php echo $idprop; ?></p>
              </div>
              <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="crud-propiedades.php?idprop=<?php echo $idprop; ?>" class="btn btn-blue">Volver al Catálogo</a>
              </div>
            </div>
          </div>

          <div class="container px-0 mb-4">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="card shadow-sm">
                        <div class="card-header bg-dark text-white fw-bold">NUEVA IMAGEN</div>
                        
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="card-body">
                                <div class="p-4 border rounded bg-light text-center">
                                    
                                    <input type="hidden" name="idprop" value="<?php echo $idprop; ?>">

                                    <label class="form-label fw-bold d-block mb-3">Selecciona el archivo de imagen:</label>
                                    <input type="file" class="form-control" id="frmImgP" name="frmImgP" required>
                                    <div class="form-text mt-2 text-start">
                                        • Formatos válidos: JPG, JPEG, PNG o WEBP. <br>
                                        • Permitido de 1 a 10 fotos por propiedad.
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex justify-content-end gap-2">
                                <a href="crud-propiedades.php?idprop=<?php echo $idprop; ?>" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-success">Guardar e Inserter</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
          </div>

        </div>
      </main>

    </div>
  </div>

  <script>
    <?php echo $mensaje_swal; ?>
  </script>
</body>
</html>