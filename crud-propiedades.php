<?php
include("setup/config.php");

$idprop = isset($_GET['idprop']) ? (int)$_GET['idprop'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brito's Inmobiliaria</title>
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
            <a class="btn btn-danger" href="subir-imgp.php?idprop=<?php echo $idprop;?>">Agregar Imagenes</a>
            <button class="btn btn-light">Cerrar sesión</button>
          </div>
        </div>

        <div class="content-area p-4">
            <?php
            if ($idprop > 0) {
                $sql = "SELECT * FROM fotopropiedades WHERE idprop = $idprop";
                $result = mysqli_query(conectar(), $sql);
                
                while($datos = mysqli_fetch_array($result)) {
            ?>
                  <div class="welcome-box mb-4">
                    <div class="row align-items-center">
                      <div class="col-md-8">
                        <h4 class="mb-2">CRUD PROPIEDADES</h4>
                        <p class="mb-0">Mostrando fotos de la propiedad ID: <?php echo $idprop; ?></p>
                      </div>
                    
                      <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <a href="admin-propiedades.php" class="btn btn-blue">Retroceder</a>
                      </div>
                    </div>
                  </div>

                  <div class="container px-0 mb-4">
                    <div class="row">
                        <div class="col-md-6 col-lg-4">
                            <div class="card shadow-sm">
                                <div class="card-header bg-dark text-white fw-bold">PROPIEDAD</div>
                                <div class="card-body text-center">
                                    <div class="p-2 border rounded bg-light">
                                        <img src="img/<?php echo $datos['nombrefoto'];?>" style="max-width: 100%; height: 200px; object-fit: cover;">
                                    </div>
                                </div>
                                <div class="card-footer d-flex justify-content-center gap-3">
                                          <?php
                                          
                                          if ($datos['principal'] == 1) { 
                                          ?>
                                              <img src="img/star.png" width="32px" title="Main marker" style="cursor:pointer;">
                                          <?php 
                                          } else { 
                                          ?> 
                                              <a href="crud-estados.php?idfoto=<?php echo $datos['idfoto']; ?>&idprop=<?php echo $idprop; ?>">
                                                  <img src="img/starempty.png" width="32px" title="desmain marker" style="cursor:pointer;">
                                              </a>
                                          <?php
                                          

                                         
                                          if ($datos['estado'] == 1) { 
                                          ?>  
                                              <a href="crud-estados.php?estado=0&idfoto=<?php echo $datos['idfoto']; ?>&idprop=<?php echo $idprop; ?>">     
                                              <img src="img/check.png" width="32px" title="Habilitar" style="cursor:pointer;">
                                              </a>
                                          <?php 
                                          } else { 
                                          ?>
                                              <a href="crud-estados.php?estado=1&idfoto=<?php echo $datos['idfoto']; ?>&idprop=<?php echo $idprop; ?>">
                                              <img src="img/descheck.png" width="32px" title="Habilitar" style="cursor:pointer;">
                                              </a>
                                          <?php
                                          }}
                                          ?>
                                </div>
                            </div>
                        </div>
                    </div>
                  </div>
            <?php 
                }
            } else { 
            ?>
                <div class="alert alert-danger shadow-sm">
                    <h5 class="alert-heading fw-bold">Error de parámetro</h5>
                    <p class="mb-0">No se ha detectado ningún ID de propiedad en la URL. Asegúrate de venir desde el panel de propiedades.</p>
                </div>
            <?php 
            } 
            ?>
        </div>

      </main>

    </div>
  </div>
</body>
</html>