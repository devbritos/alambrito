<?php
include("setup/config.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brito's Inmobiliaria</title>
    <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">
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
          <a href="#" class="menu-link">Propiedades</a>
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
            <h3 class="mb-1">Gestores Freelance</h3>
          </div>

          <div class="d-flex gap-2">
            <button class="btn btn-light">Cerrar sesión</button>
          </div>
        </div>

        <div class="content-area">

          <div class="welcome-box">
            <div class="row align-items-center">
              <div class="col-md-8">
                <h4 class="mb-2">Aca podrás Ingresar, Habilitar, Eliminar y modificar Gestores</h4>
                <p class="mb-0">
                  Desde aquí puedes revisar propiedades, propietarios, gestores freelance
                  y actividad general del sistema.
                </p>
              </div>
            
              <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href = "gestor-habilitar.php" class ="btn btn-blue">Gestores por Habilitar</a>
                <a href = "ingresar-gestor.php" class = "btn btn-secondary">Ingresar Gestor</a>
              </div>
            </div>
          </div>

          <div class="card-panel mt-4">
            <div class="table-responsive">
                <table class="table align-middle">
                <thead>
                    <tr>
                    <th>Foto</th>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>N° De propiedades gestionadas</th>
                    <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                  <?php
                    $sql = "SELECT * FROM usuarios WHERE rol='gestor'";
                    $result = mysqli_query(conectar(), $sql);
                    while($datos = mysqli_fetch_array($result)) {
                  ?>
                    
                    <tr>
                    <td>
                        <?php if(empty($datos['foto'])) { ?>
                            <img width="42px" src="img/default.png" style="border-radius: 5px;">
                        <?php } else { ?> 
                            <img width="42px" src="img/<?php echo $datos['foto']; ?>" style="border-radius: 5px;">
                        <?php } ?>
                    </td>
                    
                    <td><?php echo $datos['id'];?></td>
                    <td><?php echo $datos['nombre']." ".$datos['apellido'];?></td>
                    <td><?php echo $datos['usuario'];?></td>
                    <td>0</td>
                    
                    <td class="acciones-col">
                        <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-gold">Ver propiedades</button>

                        <a href="edit-gestor.php?id=<?php echo $datos['id'];?>">  
                            <img src="img/edit.png" width="25px">
                        </a>

                        <a href="delete-usuario.php?id=<?= $datos['id'] ?>" onclick="return confirm('¿Eliminar este gestor?');">
                            <img src="img/trash.jpg" width="35px">
                        </a>
                        </div>
                    </td>
                    </tr>
                  <?php
                    }
                  ?>
                    </tr>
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

</html>