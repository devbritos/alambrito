<?php
// 1. Inicializamos la sesión y la conexión
session_start();
include("setup/config.php");
$conexion = conectar();

// 2. Control de accesos (Si no está el ID guardado por el login, para afuera)
if (!isset($_SESSION['idusuario'])) {
    header("Location: index.php"); // Te manda al index donde está tu formulario
    exit();
}

$id_usuario_sesion = (int)$_SESSION['idusuario'];
$rol_sesion        = $_SESSION['rol']; 
$nombre_usuario    = $_SESSION['nombre'];

// 3. CONSULTA INTELIGENTE SEGÚN EL ROL
// 3. CONSULTA INTELIGENTE SEGÚN EL ROL
if ($rol_sesion === 'administrador') {
    // El administrador sigue viendo todo el catálogo
    $sql = "SELECT * FROM propiedades WHERE estado = 1 ORDER BY idprop DESC";
} else {
    // Para el propietario, filtramos usando la nueva columna 'id_usuario'
    $sql = "SELECT * FROM propiedades WHERE estado = 1 AND id_usuario = $id_usuario_sesion ORDER BY idprop DESC";
}
$result = mysqli_query($conexion, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brito's Inmobiliaria - Administración</title>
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

          <a href="admin-propiedades.php" class="menu-link active">Administrar propiedades</a>
          <a href="galeria.php" class="menu-link">Ver Catálogo</a>
          
          <?php if ($rol_sesion === 'administrador') { ?>
                <a href="dashboard.php" class="menu-link">Inicio</a>
              <a href="admin-propietarios.php" class="menu-link">Propietarios</a>
              <a href="admin-gestores.php" class="menu-link">Gestores</a>
              <a href="#" class="menu-link">Usuarios</a>
              <a href="#" class="menu-link">Reportes</a>
          <?php } ?>
          
          <a href="#" class="menu-link">Mensajes</a>
          <a href="#" class="menu-link">Configuración</a>
        </nav>
      </aside>

      <main class="col-lg-10 px-0">

        <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
          <div>
            <h3 class="mb-1">
                <?php echo ($rol_sesion === 'administrador') ? 'Gestión Global de Propiedades' : 'Mis Propiedades Publicadas'; ?>
            </h3>
            <small>Bienvenido, <strong><?php echo htmlspecialchars($nombre_usuario); ?></strong> (<?php echo ucfirst($rol_sesion); ?>)</small>
          </div>

          <div class="d-flex gap-2">
            <a href="cerrar-sesion.php" class="btn btn-light">Cerrar sesión</a>
          </div>
        </div>

        <div class="content-area p-4">

          <div class="welcome-box mb-4">
            <div class="row align-items-center">
              <div class="col-md-8">
                <h4 class="mb-2">Panel de Control de Inmuebles</h4>
                <p class="mb-0">
                  Desde aquí puedes revisar, registrar, modificar y aplicar bajas lógicas a los inmuebles asignados a tu cuenta en el sistema.
                </p>
              </div>
            
              <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="ingresar-propiedad.php" class="btn btn-warning fw-bold">+ Ingresar Propiedad</a>
              </div>
            </div>
          </div>

          <div class="card-panel mt-4 bg-white p-3 rounded shadow-sm">
            <div class="table-responsive">
                <table class="table align-middle table-hover">
                <thead class="table-light">
                    <tr>
                    <th>ID</th>
                    <th>Foto Principal</th>
                    <th>Título</th>
                    <th>Descripción</th>
                    <th>Precio (CLP)</th>
                    <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                  <?php
                    if (mysqli_num_rows($result) > 0) {
                        while($datos = mysqli_fetch_array($result)) {
                            $id_prop = (int)$datos['idprop'];
                  ?>
                    <tr>
                    <td><strong>#<?php echo $id_prop; ?></strong></td>
                    <td>
                        <?php
                        $sqlFoto = "SELECT nombrefoto FROM fotopropiedades WHERE idprop = $id_prop AND principal = 1 AND estado = 1 LIMIT 1";
                        $resultFoto = mysqli_query($conexion, $sqlFoto);
                        
                        if ($datosFoto = mysqli_fetch_array($resultFoto)) {
                            $ruta_imagen = "img/" . $datosFoto['nombrefoto'];
                        } else {
                            $ruta_imagen = "img/default-casa.jpg";
                        }
                        ?>
                        <img src="<?php echo $ruta_imagen; ?>" width="50px" height="50px" class="rounded shadow-sm" style="object-fit: cover;">
                    </td>
                    <td><span class="fw-semibold"><?php echo htmlspecialchars($datos['titulo']); ?></span></td>
                    <td><p class="mb-0 text-truncate" style="max-width: 250px;"><?php echo htmlspecialchars($datos['descripcion']); ?></p></td>
                    <td><strong>$<?php echo number_format($datos['precio'], 0, ',', '.'); ?></strong></td>
                    <td class="acciones-col text-center">
                        <div class="d-flex gap-3 justify-content-center">
                            <a href="edit-propiedades.php?idprop=<?php echo $id_prop; ?>" title="Editar Propiedad">  
                                <img src="img/edit.png" width="22px">
                            </a>
                            <a href="crud-propiedades.php?idprop=<?php echo $id_prop; ?>" title="Galería de Fotos">  
                                <img src="img/galeria.png" width="22px">
                            </a>
                            <a href="eliminar-propiedad.php?idprop=<?php echo $id_prop; ?>" title="Eliminar Propiedad" onclick="return confirm('¿Estás seguro de que deseas eliminar esta propiedad?');">
                                <img src="img/trash.jpg" width="22px">
                            </a>
                        </div>
                    </td>
                    </tr>
                  <?php
                        }
                    } else {
                  ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No se encontraron propiedades disponibles en este perfil.</td>
                    </tr>
                  <?php } ?>
                </tbody>
                </table>
            </div>
          </div>

        </div>
      </main>

    </div>
  </div>
</body>
</html>