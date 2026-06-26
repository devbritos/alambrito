<?php
include("setup/config.php");

// Capturamos el filtro por tipo (aunque no esté en la tabla, lo dejamos listo para cuando agregues la columna)
$tipo_filtro = isset($_GET['tipo']) ? mysqli_real_escape_string(conectar(), $_GET['tipo']) : '';

// CONSULTA CORREGIDA: Solo con las columnas reales que existen en tus capturas de phpMyAdmin
$sql = "SELECT p.idprop, p.titulo, p.precio, p.descripcion, f.nombrefoto 
        FROM propiedades p 
        LEFT JOIN fotopropiedades f ON p.idprop = f.idprop AND f.principal = 1 AND f.estado = 1 
        WHERE p.estado = 1";

// Ejecutamos la consulta usando conectar() directamente tal como lo tienes en tus otros archivos
$result = mysqli_query(conectar(), $sql);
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
          <p class="brand-sub">Dashboard administrativo</p>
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
                        
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tipo de Propiedad</label>
                            <select name="tipo" class="form-select">
                                <option value="">Todos los tipos</option>
                                <option value="casa" <?php echo ($tipo_filtro == 'casa') ? 'selected' : ''; ?>>Casas</option>
                                <option value="departamento" <?php echo ($tipo_filtro == 'departamento') ? 'selected' : ''; ?>>Departamentos</option>
                                <option value="terreno" <?php echo ($tipo_filtro == 'terreno') ? 'selected' : ''; ?>>Terrenos</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Búsqueda rápida</label>
                            <input type="text" class="form-control" placeholder="Ej: La Serena..." disabled title="Columnas de ubicación pendientes en la BD">
                        </div>

                        <div class="col-md-4 d-flex align-items-end gap-2">
                            <button type="submit" class="btn btn-primary w-100 fw-bold">Buscar</button>
                            <a href="propiedades.php" class="btn btn-secondary w-100">Limpiar</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row g-4">
                <?php
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($propiedad = mysqli_fetch_array($result)) {
                        
                        // Validación de la imagen real en base a tus registros (sdep_1.jpg, etc.)
                        if (!empty($propiedad['nombrefoto']) && file_exists("img/" . $propiedad['nombrefoto'])) {
                            $imagen = "img/" . $propiedad['nombrefoto'];
                        } else {
                            $imagen = "img/default-casa.jpg"; 
                        }

                        $titulo_txt = !empty($propiedad['titulo']) ? $propiedad['titulo'] : 'Propiedad sin Título';
                        $precio_txt = !empty($propiedad['precio']) ? number_format($propiedad['precio'], 0, ',', '.') : '0';
                ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm border-0">
                                
                                <div style="height: 220px; overflow: hidden;" class="bg-light position-relative">
                                    <img src="<?php echo $imagen; ?>" class="card-img-top w-100 h-100" style="object-fit: cover;" alt="Propiedad">
                                    <span class="badge bg-dark position-absolute top-0 end-0 m-2 text-uppercase">
                                        Oferta
                                    </span>
                                </div>
                                
                                <div class="card-body d-flex flex-column justify-content-between">
                                    <div>
                                        <h5 class="card-title fw-bold text-dark mb-1 text-truncate">
                                            <?php echo $titulo_txt; ?>
                                        </h5>
                                        
                                        <p class="text-muted small mb-3 text-truncate">
                                            <?php echo !empty($propiedad['descripcion']) ? $propiedad['descripcion'] : 'Sin descripción disponible.'; ?>
                                        </p>
                                        
                                        <h4 class="text-success fw-bold mb-0">
                                            $<?php echo $precio_txt; ?>
                                        </h4>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <a href="detalle-propiedad.php?idprop=<?php echo $propiedad['idprop']; ?>" class="btn btn-outline-primary w-100 fw-bold">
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
                        <div class="alert alert-info text-center shadow-sm py-4">
                            <h5 class="mb-1 fw-bold">No se encontraron propiedades</h5>
                            <p class="mb-0 text-muted">Asegúrate de tener propiedades con estado = 1 en la base de datos.</p>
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
</body>
</html>