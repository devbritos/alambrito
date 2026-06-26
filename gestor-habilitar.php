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
    <link rel="stylesheet" href="css/gestor-habilitar.css   ">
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
          <a href="#" class="menu-link">Propiedades</a>
          <a href="admin-propetarios.php" class="menu-link">Propietarios</a>
          <a href="#" class="menu-link active">Gestores</a>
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

          <div class="card-panelt mt-1">
            <div class="row align-items-center">
              <div class="col-md-8">
                <h4 class="mb-2">Gestores por Habilitar</h4>
                <p class="mb-0">
                  Desde aqui Podras Habilitar los gestores que se registraron y estan en estado PENDIENTE
                </p>
              </div>
            
              <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="admin-gestor.php" class =" btn btn-blue">Gestores Activos</a>
                <button class="btn btn-gold">Ver reportes</button>
              </div>
            </div>
          </div>

          <div class="card-panel mt-4">
            <div class="table-responsive">
                <table class="table align-middle">
                <thead>
                    <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Rut</th>
                    <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                  <?php
                    $sql = "select * from usuarios where estado = 0";
                    $result = mysqli_query(conectar(),$sql);
                    while($datos= mysqli_fetch_array($result))
                    {
                  ?>
                    <tr>
                    <td><?php echo $datos['nombre'];?></td>
                    <td></td>
                    <td></td>
                    <td class="acciones-col">
                        <div class="d-flex gap-2">
                        <?php
                        if (isset($_POST['allow']))
                          {
                            $id = $_POST['id'];
                            $sql = "UPDATE usuarios set estado = 1 where id = '$id'";
                            mysqli_query(conectar(), $sql);
                          }?>
                        <form method= "POST">
                        <input type="hidden" name ="id" value="<?php echo $datos['id']; ?>">
                        <button name = "allow" class="btn btn-sm habilitar">Habilitar</button>
                        </form>
                        <button class="btn btn-sm btn-danger">Eliminar</button>
                      <?php
                      }
                        ?>
                        </div>
                    </td>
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