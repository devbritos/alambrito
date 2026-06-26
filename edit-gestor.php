  <?php
  include("setup/config.php");

  $id = $_GET['id'];
  $sqlEdit = "select * from usuarios where id = '$id'";
  $resultEditar = mysqli_query(conectar(),$sqlEdit);
  $datosEditar = mysqli_fetch_array($resultEditar);
  if(isset($_FILES["frmImg"])){
      echo $_FILES["frmImg"]["name"];
      echo $_FILES["frmImg"]["size"];
      echo $_FILES["frmImg"]["type"];
      echo $_FILES["frmImg"]["tmp_name"];
  }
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
  <script>
      function validar(accion)
      {
          document.getElementById("accion").value=accion;    
          document.getElementById("formEdit").submit();
      }
  </script>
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
            <a href="#" class="menu-link">Propietarios</a>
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
                  <button class="btn habilitar">Ingresar Gestor</button>
                </div>
              </div>
            </div>
            <div class = "card mt-4">
              <div class ="card-header">CRUD GESTORES</div>
                  <div class = "card-body">
                      <form action = "crud-usuario.php" method = "POST" id = "formEdit" name = "formEdit" enctype ="multipart/form-data">
                          <div class = "row mt-2">
                              <div class = "col-md-3">
                                  <label class = "form-label"> Rut: </label>
                                  <div>
                                      <input type="text" name = "frmRut" class = "mt-2 form-control" placeholder="12.027.946-2" value = "<?php echo $datosEditar['rut'];?>">
                                  </div>
                              </div>
                              <div class= "col-md-3">
                                  <label class = "mt-2">Nombre Completo</label>
                                  <input type="text" class = "mt-2 form-control" name = "frmNombre" value="<?php echo $datosEditar['nombre'];?>">
                              </div>
                          </div>
                          <div class = "row mt-2">
                              <div class = "col-md-3">
                                  <label>Fecha de Nacimiento:</label>
                                  <input type="date" class = "mt-2 form-control" name = "frmDate" value ="<?php echo $datosEditar['date'];?>">
                              </div>
                              <div class = "col-md-3">
                                  <label>Correo Electronico:</label>
                                  <input type="email" name = "frmEmail" placeholder= "ejemplo@pnk.cl" class= "mt-2 form-control" value="<?php echo $datosEditar['usuario'];?>">
                              </div>
                              <div class = "col-sm-1">
                                  <input type="hidden" name = "id" id ="id" value ="<?= $datosEditar['id']?>">
                                  <input type="hidden" name = "accion" id ="accion">
                                  <input type="hidden" name="rol" value="gestor">
                                  <button type="button" class = "btn btn-outline-primary" onclick ="validar(this.value)" value= "modificar">Guardar</button>
                              </div>
                              <div class = "col-sm-1 pe-3">    
                              <button type="button" class = "btn btn-outline-danger" onclick ="validar(this.value)" value= "eliminar">Eliminar</button>
                              </div>
                              <div class = "col-sm-1 ps-2">
                                  <button type="button" class = "btn btn-outline-secondary" onclick ="validar(this.value)" value= "cancelar">Cancelar</button>
                              </div>
                          </div>
                          <div class = "row mt-2">
                              <div class = "col-md-3">
                                  <label>Contraseña:</label>
                                  <input type="password" class = "mt-2 form-control" name = "frmPass">
                              </div>
                              <div class = "col-md-3">
                                  <label>Sexo:</label>
                                  <select class ="mt-2 form-select" name = "frmSexo" value="<?php echo $datosEditar['sexo'];?>">
                                      <option value = "1">Hombre</option>
                                      <option value= "2">Mujer</option>
                                      <option value="3">Wea</option>
                                  </select>
                              </div>
                              <div class = "col-md-3">
                                  <label>Estado:</label>
                                  <select class ="mt-2 form-select" name = "frmEstado" value="<?php echo $datosEditar['estado'];?>">
                                      <option value = "0">Deshabilitado</option>
                                      <option value= "1">Activo</option>
                                  </select>
                              </div>
                              <div class="col-md-3">
                                  <label>Teléfono:</label>
                                  <input type="text" name="frmTelefono" class="mt-2 form-control" 
                                        value="<?php echo isset($datosEditar['telefono']) ? $datosEditar['telefono'] : ''; ?>">
                            </div>
                          </div>
                          <div class = "row">
                              <div class = "col-md-3">
                                  <label>Subir imagen: </label>
                                  <input type="file" id = "frmImg" name = "frmImg">
                              </div>
                          </div>
                      </form>
                  </div>
            </div>
            <div class="card-panel mt-4">
              <div class="table-responsive">
                  <table class="table align-middle">
                  <thead>
                      <tr>
                      <th>Foto:</th>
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
                      $result = mysqli_query(conectar(),$sql);
                      while($datos= mysqli_fetch_array($result))
                      {
                    ?>
                      
                      <tr>
                      <td><?php if($datos['foto']== ""){?><img width ="42px" src = "img/default.png"><?php }else { ?> <img width ="42px"src ="img/<?php echo $datos['foto'];?>"><?php }?> </td>
                      <td><?php echo $datos['id'];?></td>
                      <td><?php echo $datos['nombre']." ".$datos['apellido'];?></td>
                      <td><?php echo $datos['usuario'];?></td>
                      <td>0</td>
                      <td class="acciones-col">
                          <div class="d-flex gap-2">
                          <button class="btn btn-sm btn-gold">Ver propiedades</button>
                          <img src="img/edit.png" alt="editar" width="32px">                       
                          <img src="img/trash.jpg" alt="editar" width="35px"> 
                          </div>
                      </td>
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