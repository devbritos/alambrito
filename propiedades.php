<?php
include("setup/config.php");
$conexion = conectar();

// Capturamos los filtros para la búsqueda combinada solicitada por la rúbrica
$tipo_filtro = isset($_GET['tipo']) ? mysqli_real_escape_string($conexion, $_GET['tipo']) : '';
$region_filtro = isset($_GET['region']) ? mysqli_real_escape_string($conexion, $_GET['region']) : '';
$comuna_filtro = isset($_GET['comuna']) ? mysqli_real_escape_string($conexion, $_GET['comuna']) : '';

// Base de la consulta SQL incluyendo el filtro de estado activo para no mostrar lo eliminado
$sql = "SELECT * FROM propiedades WHERE estado = 1";

// Filtros combinados dinámicos
if (!empty($tipo_filtro)) {
    $sql .= " AND tipo = '$tipo_filtro'";
}
if (!empty($region_filtro)) {
    $sql .= " AND region = '$region_filtro'";
}
if (!empty($comuna_filtro)) {
    $sql .= " AND comuna LIKE '%$comuna_filtro%'";
}

$result = mysqli_query($conexion, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brito's Inmobiliaria - Galería</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/admin-gestor.css">
</head>
<body>  
  <div class="container-fluid">
    <div class="row">

      <aside class="col-lg-2 sidebar">
        <div class="brand-box mb-4">
          <h2 class="brand-title">Brito's inmobiliaria</h2>
          <p class="brand-sub">Catálogo Público</p>
        </div>

        <nav>
          <a href="dashboard.php" class="menu-link">Inicio</a>
          <a href="admin-propiedades.php" class="menu-link active">Propiedades</a>
          <a href="admin-propietarios.php" class="menu-link">Propietarios</a>
          <a href="#" class="menu-link">Gestores</a>
          <a href="#" class="menu-link">Usuarios</a>
          <a href="#" class="menu-link">Mensajes</a>
          <a href="#" class="menu-link">Reportes</a>
          <a href="#" class="menu-link">Configuración</a>
        </nav>
      </aside>

      <main class="col-lg-10 px-0">

        <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
          <div>
            <h3 class="mb-1">GALERÍA DE PROPIEDADES</h3>
          </div>
          <div class="d-flex gap-2">
            <button class="btn btn-light">Cerrar sesión</button>
          </div>
        </div>

        <div class="content-area p-4">
            
            <div class="card shadow-sm mb-4 border-0">
                <div class="card-header bg-dark text-white fw-bold">Filtrar Propiedades</div>
                <div class="card-body bg-light">
                    <form method="GET" action="" class="row g-3">
                        
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Tipo de Propiedad</label>
                            <select name="tipo" class="form-select">
                                <option value="">Todos los tipos</option>
                                <option value="casa" <?php echo ($tipo_filtro == 'casa') ? 'selected' : ''; ?>>Casas</option>
                                <option value="departamento" <?php echo ($tipo_filtro == 'departamento') ? 'selected' : ''; ?>>Departamentos</option>
                                <option value="terreno" <?php echo ($tipo_filtro == 'terreno') ? 'selected' : ''; ?>>Terrenos</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Región</label>
                            <select name="region" class="form-select">
                                <option value="">Todas las regiones</option>
                                <option value="Coquimbo" <?php echo ($region_filtro == 'Coquimbo') ? 'selected' : ''; ?>>Región de Coquimbo</option>
                                <option value="Metropolitana" <?php echo ($region_filtro == 'Metropolitana') ? 'selected' : ''; ?>>Región Metropolitana</option>
                                <option value="Valparaiso" <?php echo ($region_filtro == 'Valparaiso') ? 'selected' : ''; ?>>Región de Valparaíso</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Comuna</label>
                            <input type="text" name="comuna" class="form-control" placeholder="Ej: La Serena" value="<?php echo htmlspecialchars($comuna_filtro); ?>">
                        </div>

                        <div class="col-md-3 d-flex align-items-end gap-2">
                            <button type="submit" class="btn btn-primary w-100 fw-bold">Buscar</button>
                            <a href="galeria.php" class="btn btn-secondary w-100">Limpiar</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row g-4">
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($propiedad = mysqli_fetch_array($result)) {
                        $id_prop = $propiedad['idprop'];

                        // Consultamos todas las fotos activas de esta propiedad específica para armar el carrusel
                        $sql_fotos = "SELECT nombrefoto FROM fotopropiedades WHERE idprop = $id_prop AND estado = 1 ORDER BY principal DESC";
                        $res_fotos = mysqli_query($conexion, $sql_fotos);
                ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm border-0 dynamic-card">
                                
                                <div id="carousel-prop-<?php echo $id_prop; ?>" class="carousel slide bg-light position-relative" data-bs-ride="false" style="height: 220px; overflow: hidden;">
                                    
                                    <span class="badge bg-dark position-absolute top-0 end-0 m-2 text-uppercase" style="z-index: 5;">
                                        <?php echo $propiedad['tipo']; ?>
                                    </span>

                                    <div class="carousel-inner h-100">
                                        <?php 
                                        if (mysqli_num_rows($res_fotos) > 0) {
                                            $is_first = true;
                                            while ($foto = mysqli_fetch_array($res_fotos)) {
                                                $ruta_img = "img/" . $foto['nombrefoto'];
                                        ?>
                                                <div class="carousel-item <?php echo $is_first ? 'active' : ''; ?> h-100">
                                                    <img src="<?php echo $ruta_img; ?>" class="d-block w-100 h-100" style="object-fit: cover;" alt="Propiedad">
                                                </div>
                                        <?php 
                                                $is_first = false;
                                            }
                                        } else { 
                                            // Fallback si la propiedad no posee ninguna imagen cargada
                                        ?>
                                            <div class="carousel-item active h-100">
                                                <img src="img/default-casa.jpg" class="d-block w-100 h-100" style="object-fit: cover;" alt="Por defecto">
                                            </div>
                                        <?php } ?>
                                    </div>

                                    <?php if (mysqli_num_rows($res_fotos) > 1) { ?>
                                        <button class="carousel-control-prev" type="button" data-bs-target="#carousel-prop-<?php echo $id_prop; ?>" data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                            <span class="visually-hidden">Anterior</span>
                                        </button>
                                        <button class="carousel-control-next" type="button" data-bs-target="#carousel-prop-<?php echo $id_prop; ?>" data-bs-slide="next">
                                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                            <span class="visually-hidden">Siguiente</span>
                                        </button>
                                    <?php } ?>
                                </div>
                                
                                <div class="card-body d-flex flex-column justify-content-between">
                                    <div>
                                        <h5 class="card-title fw-bold text-dark mb-1 text-truncate">
                                            <?php echo $propiedad['titulo']; ?>
                                        </h5>
                                        <p class="text-muted small mb-3">
                                            Ubicacion:<?php echo $propiedad['comuna'] . ", " . $propiedad['region']; ?>
                                        </p>
                                        <h4 class="text-success fw-bold mb-0">
                                            $<?php echo number_format($propiedad['precio'], 0, ',', '.'); ?>
                                        </h4>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <a href="detalle-propiedad.php?idprop=<?php echo $id_prop; ?>" class="btn btn-outline-primary w-100 fw-bold">
                                            Ver más detalles
                                        </a>
                                    </div>
                                </div>

                            </div>
                        </div>
                <?php
                    }
                } else {
                ?>
                    <div class="col-12">
                        <div class="alert alert-info text-center shadow-sm">
                            <h5 class="mb-1 fw-bold">Sin resultados</h5>
                            <p class="mb-0">No encontramos propiedades que coincidan con los filtros aplicados.</p>
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>

        </div>
      </main>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>