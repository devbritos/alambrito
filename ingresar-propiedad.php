<?php
// Iniciamos la sesión para comprobar los datos del usuario conectado
session_start();
include("setup/config.php");
$conexion = conectar();

// Rescatamos datos de la sesión actual (modifica los índices según cómo los guardes en tu login)
$id_usuario_sesion = isset($_SESSION['idusuario']) ? (int)$_SESSION['idusuario'] : 1; 
$rol_sesion        = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'propietario'; // 'administrador' o 'propietario'
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Publicar Propiedad | Brito's inmobiliaria</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="css/dashboard.css">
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
          <a href="admin-propiedades.php" class="menu-link">Mis Propiedades</a>
          <a href="#" class="menu-link active">Publicar</a>
          <?php if ($rol_sesion === 'administrador') { ?>
            <a href="admin-propietarios.php" class="menu-link">Propietarios</a>
            <a href="#" class="menu-link">Gestores</a>
            <a href="#" class="menu-link">Usuarios</a>
          <?php } ?>
          <a href="#" class="menu-link">Mensajes</a>
          <a href="#" class="menu-link">Configuración</a>
        </nav>
      </aside>

      <main class="col-lg-10 px-0">
        <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
          <div>
            <h3 class="mb-1">Panel principal (<?php echo ucfirst($rol_sesion); ?>)</h3>
            <small>Resumen general de la inmobiliaria</small>
          </div>

          <div class="d-flex gap-2">
            <button class="btn btn-light">Cerrar sesión</button>
          </div>
        </div>

        <div class="content-area p-4">
          
          <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-dark text-white fw-bold py-3">
              <h5 class="mb-0">Formulario de Publicación de Inmuebles</h5>
            </div>
            
            <div class="card-body bg-light p-4">
              <p class="text-muted small mb-4">Por favor complete los campos obligatorios. Las características adicionales seleccionadas se verán reflejadas directamente en la tarjeta pública de la propiedad.</p>
              
<form action="procesar-propiedad.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
  
                <?php if ($rol_sesion === 'administrador') { 
                    // 1. Corregida la consulta agregando la coma y trayendo apellido para mejor visualización
                    $sql_propietarios = "SELECT id, nombre, apellido FROM usuarios WHERE rol = 'propietario'";
                    $res_prop = mysqli_query($conexion, $sql_propietarios);
                ?>
                  <div class="row g-3 mb-4 p-3 bg-white rounded border border-danger-subtle shadow-sm">
                    <div class="col-md-12">
                      <label class="form-label fw-bold text-danger">Asignar Dueño de la Propiedad (Módulo Administrativo)</label>
                      
                      <select name="idusuario" class="form-select border-danger" required>
                        <option value="" disabled selected>-- Seleccione el Propietario al que pertenece este Inmueble --</option>
                        
                        <?php while ($prop = mysqli_fetch_array($res_prop)) { ?>
                          <option value="<?php echo $prop['id']; ?>">
                            <?php echo htmlspecialchars($prop['nombre'] . ' ' . $prop['apellido']); ?> (ID: <?php echo $prop['id']; ?>)
                          </option>
                        <?php } ?>
                        
                      </select>
                      <div class="invalid-feedback">Debe asociar un propietario a este registro.</div>
                    </div>
                  </div>
                <?php } else { ?>
                  <input type="hidden" name="idusuario" value="<?php echo $id_usuario_sesion; ?>">
                <?php } ?>

                <div class="row g-3 mb-4">
                  <div class="col-md-6">
                    <label class="form-label fw-semibold">Título de la Publicación *</label>
                    <input type="text" name="titulo" class="form-control" placeholder="Ej: Espectacular Departamento Vista al Mar" required>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label fw-semibold">Tipo de propiedad *</label>
                    <select name="tipo" class="form-select" required>
                      <option value="" disabled selected>Seleccione Tipo</option>
                      <option value="terreno">Terreno</option>
                      <option value="casa">Casa</option>
                      <option value="departamento">Departamento</option>
                    </select>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label fw-semibold">Precio en $ (CLP) *</label>
                    <input type="number" name="precio" class="form-control" min="1" placeholder="Ej: 45000000" required>
                  </div>
                </div>

                <div class="row g-3 mb-4">
                  <div class="col-md-3">
                    <label class="form-label fw-semibold">Región *</label>
                    <input type="text" name="region" class="form-control" placeholder="Ej: Coquimbo" required>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label fw-semibold">Comuna *</label>
                    <input type="text" name="comuna" class="form-control" placeholder="Ej: La Serena" required>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label fw-semibold">Área Total (m²) *</label>
                    <input type="number" name="area_total" class="form-control" min="1" placeholder="Ej: 120" required>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label fw-semibold">Área Construida (m²)</label>
                    <input type="number" name="area_construida" class="form-control" min="0" placeholder="Ej: 90 (0 si es Terreno)">
                  </div>
                </div>

                <div class="row g-3 mb-4">
                  <div class="col-md-3">
                    <label class="form-label fw-semibold">Cantidad de Dormitorios</label>
                    <input type="number" name="dormitorios" class="form-control" min="0" value="0">
                  </div>

                  <div class="col-md-3">
                    <label class="form-label fw-semibold">Cantidad de Baños</label>
                    <input type="number" name="baños" class="form-control" min="0" value="0">
                  </div>

                  <div class="col-md-6">
                    <label class="form-label fw-semibold">Descripción de la Propiedad *</label>
                    <textarea name="descripcion" class="form-control" rows="2" placeholder="Describa el entorno, conectividad, etc." required></textarea>
                  </div>
                </div>

                <div class="row g-3 mb-4">
                  <div class="col-12">
                    <div class="card border-secondary-subtle">
                      <div class="card-body bg-white">
                        <label class="form-label fw-bold text-dark">Subir imágenes del inmueble (Mínimo 1, Máximo 10) *</label>
                        <input type="file" name="fotos[]" class="form-control" accept=".jpg, .jpeg, .png, .webp" multiple required>
                        <div class="form-text text-muted">Puedes seleccionar hasta 10 fotos juntas. Formatos permitidos: JPG, JPEG, PNG o WEBP.</div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="card border-0 bg-white p-3 mb-4 shadow-sm">
                  <h6 class="fw-bold mb-3 text-secondary">Características Adicionales (Se reflejarán en las Cards)</h6>
                  <div class="row g-3">
                    
                    <div class="col-6 col-md-3">
                      <span class="d-block fw-semibold mb-2">¿Cuenta con Bodega?</span>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="bodega" id="bodega_si" value="1">
                        <label class="form-check-label" for="bodega_si">Sí</label>
                      </div>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="bodega" id="bodega_no" value="0" checked>
                        <label class="form-check-label" for="bodega_no">No</label>
                      </div>
                    </div>

                    <div class="col-6 col-md-3">
                      <span class="d-block fw-semibold mb-2">¿Estacionamiento?</span>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="estacionamiento" id="est_si" value="1">
                        <label class="form-check-label" for="est_si">Sí</label>
                      </div>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="estacionamiento" id="est_no" value="0" checked>
                        <label class="form-check-label" for="est_no">No</label>
                      </div>
                    </div>

                    <div class="col-6 col-md-2">
                      <span class="d-block fw-semibold mb-2">¿Tiene Logia?</span>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="logia" id="logia_si" value="1">
                        <label class="form-check-label" for="logia_si">Sí</label>
                      </div>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="logia" id="logia_no" value="0" checked>
                        <label class="form-check-label" for="logia_no">No</label>
                      </div>
                    </div>

                    <div class="col-6 col-md-2">
                      <span class="d-block fw-semibold mb-2">¿Cocina Amoblada?</span>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="cocina" id="cocina_si" value="1">
                        <label class="form-check-label" for="cocina_si">Sí</label>
                      </div>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="cocina" id="cocina_no" value="0" checked>
                        <label class="form-check-label" for="cocina_no">No</label>
                      </div>
                    </div>

                    <div class="col-6 col-md-2">
                      <span class="d-block fw-semibold mb-2">¿Tiene Piscina?</span>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="piscina" id="piscina_si" value="1">
                        <label class="form-check-label" for="piscina_si">Sí</label>
                      </div>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="piscina" id="piscina_no" value="0" checked>
                        <label class="form-check-label" for="piscina_no">No</label>
                      </div>
                    </div>

                  </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                  <button type="submit" class="btn btn-lg btn-danger px-5 fw-bold shadow">Publicar Propiedad</button>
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
</body>
</html>