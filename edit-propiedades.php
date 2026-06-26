<?php
include("setup/config.php");
$conexion = conectar();

// 1. VERIFICAR QUE SE ESTÁ PASANDO UN ID VÁLIDO
if (!isset($_GET['idprop']) || empty($_GET['idprop'])) {
    header("Location: admin-propiedades.php");
    exit();
}

$idprop = (int)$_GET['idprop'];

// 2. PROCESAR LA ACTUALIZACIÓN CUANDO SE ENVÍA EL FORMULARIO (POST)
$mensaje_swal = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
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
    
    // Características Adicionales (Radios)
    $bodega = isset($_POST['bodega']) ? (int)$_POST['bodega'] : 0;
    $estacionamiento = isset($_POST['estacionamiento']) ? (int)$_POST['estacionamiento'] : 0;
    $logia = isset($_POST['logia']) ? (int)$_POST['logia'] : 0;
    $cocina = isset($_POST['cocina']) ? (int)$_POST['cocina'] : 0;
    $piscina = isset($_POST['piscina']) ? (int)$_POST['piscina'] : 0;

    $sql_update = "UPDATE propiedades SET 
                    titulo = '$titulo', 
                    tipo = '$tipo', 
                    precio = $precio, 
                    region = '$region', 
                    comuna = '$comuna', 
                    area_total = $area_total, 
                    area_construida = $area_construida, 
                    dormitorios = $dormitorios, 
                    banos = $baños, 
                    descripcion = '$descripcion', 
                    bodega = $bodega, 
                    estacionamiento = $estacionamiento, 
                    logia = $logia, 
                    cocina = $cocina, 
                    piscina = $piscina 
                   WHERE idprop = $idprop";

    if (mysqli_query($conexion, $sql_update)) {
        $mensaje_swal = "
            Swal.fire({
                icon: 'success',
                title: '¡Actualización Exitosa!',
                text: 'Los datos de la propiedad se han modificado correctamente.',
                showConfirmButton: true
            }).then(() => { window.location.href = 'admin-propiedades.php'; });
        ";
    } else {
        $error_db = mysqli_error($conexion);
        $mensaje_swal = "
            Swal.fire({
                icon: 'error',
                title: 'Error al actualizar',
                text: 'Detalle: $error_db'
            });
        ";
    }
}

// 3. OBTENER LOS DATOS ACTUALES DE LA PROPIEDAD PARA RELLENAR EL FORMULARIO
$sql_select = "SELECT * FROM propiedades WHERE idprop = $idprop";
$resultado = mysqli_query($conexion, $sql_select);

if (mysqli_num_rows($resultado) == 0) {
    header("Location: admin-propiedades.php");
    exit();
}

$propiedad = mysqli_fetch_array($resultado);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Editar Propiedad | Brito's inmobiliaria</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="css/dashboard.css">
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
          <a href="#" class="menu-link">Inicio</a>
          <a href="mis-propiedades.php" class="menu-link active">Mis Propiedades</a>
          <a href="#" class="menu-link">Solicitudes</a>
          <a href="#" class="menu-link">Mensajes</a>
          <a href="#" class="menu-link">Configuración</a>
        </nav>
      </aside>

      <main class="col-lg-10 px-0">
        <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
          <div>
            <h3 class="mb-1">Editar Propiedad #<?php echo $idprop; ?></h3>
            <small>Modifica los datos del inmueble seleccionado</small>
          </div>
          <div class="d-flex gap-2">
            <a href="admin-propiedades.php" class="btn btn-light">Volver al listado</a>
          </div>
        </div>

        <div class="content-area p-4">
          
          <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-dark text-white fw-bold py-3">
              <h5 class="mb-0">Formulario de Edición</h5>
            </div>
            
            <div class="card-body bg-light p-4">
              
              <form method="POST" class="needs-validation" novalidate>
                
                <div class="row g-3 mb-4">
                  <div class="col-md-6">
                    <label class="form-label fw-semibold">Título de la Publicación *</label>
                    <input type="text" name="titulo" class="form-control" value="<?php echo htmlspecialchars($propiedad['titulo']); ?>" required>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label fw-semibold">Tipo de propiedad *</label>
                    <select name="tipo" class="form-select" required>
                      <option value="terreno" <?php echo ($propiedad['tipo'] == 'terreno') ? 'selected' : ''; ?>>Terreno</option>
                      <option value="casa" <?php echo ($propiedad['tipo'] == 'casa') ? 'selected' : ''; ?>>Casa</option>
                      <option value="departamento" <?php echo ($propiedad['tipo'] == 'departamento') ? 'selected' : ''; ?>>Departamento</option>
                    </select>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label fw-semibold">Precio en $ (CLP) *</label>
                    <input type="number" name="precio" class="form-control" min="1" value="<?php echo $propiedad['precio']; ?>" required>
                  </div>
                </div>

                <div class="row g-3 mb-4">
                  <div class="col-md-3">
                    <label class="form-label fw-semibold">Región *</label>
                    <input type="text" name="region" class="form-control" value="<?php echo htmlspecialchars($propiedad['region']); ?>" required>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label fw-semibold">Comuna *</label>
                    <input type="text" name="comuna" class="form-control" value="<?php echo htmlspecialchars($propiedad['comuna']); ?>" required>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label fw-semibold">Área Total (m²) *</label>
                    <input type="number" name="area_total" class="form-control" min="1" value="<?php echo $propiedad['area_total']; ?>" required>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label fw-semibold">Área Construida (m²)</label>
                    <input type="number" name="area_construida" class="form-control" min="0" value="<?php echo $propiedad['area_construida']; ?>">
                  </div>
                </div>

                <div class="row g-3 mb-4">
                  <div class="col-md-3">
                    <label class="form-label fw-semibold">Cantidad de Dormitorios</label>
                    <input type="number" name="dormitorios" class="form-control" min="0" value="<?php echo $propiedad['dormitorios']; ?>">
                  </div>

                  <div class="col-md-3">
                    <label class="form-label fw-semibold">Cantidad de Baños</label>
                    <input type="number" name="baños" class="form-control" min="0" value="<?php echo $propiedad['banos']; ?>">
                  </div>

                  <div class="col-md-6">
                    <label class="form-label fw-semibold">Descripción de la Propiedad *</label>
                    <textarea name="descripcion" class="form-control" rows="2" required><?php echo htmlspecialchars($propiedad['descripcion']); ?></textarea>
                  </div>
                </div>

                <div class="card border-0 bg-white p-3 mb-4 shadow-sm">
                  <h6 class="fw-bold mb-3 text-secondary">Características Adicionales</h6>
                  <div class="row g-3">
                    
                    <div class="col-6 col-md-3">
                      <span class="d-block fw-semibold mb-2">¿Cuenta con Bodega?</span>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="bodega" id="bodega_si" value="1" <?php echo ($propiedad['bodega'] == 1) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="bodega_si">Sí</label>
                      </div>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="bodega" id="bodega_no" value="0" <?php echo ($propiedad['bodega'] == 0) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="bodega_no">No</label>
                      </div>
                    </div>

                    <div class="col-6 col-md-3">
                      <span class="d-block fw-semibold mb-2">¿Estacionamiento?</span>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="estacionamiento" id="est_si" value="1" <?php echo ($propiedad['estacionamiento'] == 1) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="est_si">Sí</label>
                      </div>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="estacionamiento" id="est_no" value="0" <?php echo ($propiedad['estacionamiento'] == 0) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="est_no">No</label>
                      </div>
                    </div>

                    <div class="col-6 col-md-2">
                      <span class="d-block fw-semibold mb-2">¿Tiene Logia?</span>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="logia" id="logia_si" value="1" <?php echo ($propiedad['logia'] == 1) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="logia_si">Sí</label>
                      </div>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="logia" id="logia_no" value="0" <?php echo ($propiedad['logia'] == 0) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="logia_no">No</label>
                      </div>
                    </div>

                    <div class="col-6 col-md-2">
                      <span class="d-block fw-semibold mb-2">¿Cocina Amoblada?</span>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="cocina" id="cocina_si" value="1" <?php echo ($propiedad['cocina'] == 1) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="cocina_si">Sí</label>
                      </div>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="cocina" id="cocina_no" value="0" <?php echo ($propiedad['cocina'] == 0) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="cocina_no">No</label>
                      </div>
                    </div>

                    <div class="col-6 col-md-2">
                      <span class="d-block fw-semibold mb-2">¿Tiene Piscina?</span>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="piscina" id="piscina_si" value="1" <?php echo ($propiedad['piscina'] == 1) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="piscina_si">Sí</label>
                      </div>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="piscina" id="piscina_no" value="0" <?php echo ($propiedad['piscina'] == 0) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="piscina_no">No</label>
                      </div>
                    </div>

                  </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                  <a href="admin-propiedades.php" class="btn btn-lg btn-secondary px-4">Cancelar</a>
                  <button type="submit" class="btn btn-lg btn-success px-5 fw-bold shadow">Guardar Cambios</button>
                </div>

              </form>

            </div>
          </div>

        </div>
      </main>

    </div>
  </div>

  <script>

    (() => {
      'use strict'
      const forms = document.querySelectorAll('.needs-validation')
      Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
          if (!form.checkValidity()) {
            event.preventDefault()
            event.stopPropagation()
          }
          form.classList.add('was-validated')
        }, false)
      })
    })()
  </script>

  <script>
    // Dispara SweetAlert2 si la actualización fue exitosa o dio error
    <?php echo $mensaje_swal; ?>
  </script>
</body>
</html>