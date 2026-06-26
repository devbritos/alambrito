<?php
include("setup/config.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Propietarios | Brito's Inmobiliaria</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/admin-gestor.css">
</head>

<body>

<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<aside class="col-lg-2 sidebar">
  <div class="brand-box mb-4">
    <h2 class="brand-title">Brito's inmobiliaria</h2>
    <p class="brand-sub">Dashboard administrativo</p>
  </div>

  <nav>
    <a href="#" class="menu-link">Inicio</a>
    <a href="#" class="menu-link">Propiedades</a>
    <a href="#" class="menu-link active">Propietarios</a>
    <a href="#" class="menu-link">Gestores</a>
    <a href="#" class="menu-link">Usuarios</a>
    <a href="#" class="menu-link">Mensajes</a>
    <a href="#" class="menu-link">Reportes</a>
    <a href="#" class="menu-link">Configuración</a>
  </nav>
</aside>

<!-- MAIN -->
<main class="col-lg-10 px-0">

<div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
  <div>
    <h3 class="mb-1">Propietarios</h3>
  </div>

  <div class="d-flex gap-2">
    <button class="btn btn-light">Cerrar sesión</button>
  </div>
</div>

<div class="content-area">

<!-- HEADER -->
<div class="welcome-box">
  <div class="row align-items-center">
    <div class="col-md-8">
      <h4 class="mb-2">Gestión de Propietarios</h4>
      <p class="mb-0">
        Aquí puedes ingresar, editar y eliminar propietarios del sistema.
      </p>
    </div>

    <div class="col-md-4 text-md-end mt-3 mt-md-0">
      <a href="edit-propietario.php" class= "btn btn-blue">Propietarios por Habilitar</a>

      <a href="ingresar-propietario.php" class="btn btn-gold">
        Ingresar Propietario
      </a>
    </div>
  </div>
</div>

<!-- TABLE -->
<div class="card-panel mt-4">
<div class="table-responsive">

<table class="table align-middle">
<thead>
<tr>
  <th>ID</th>
  <th>Nombre</th>
  <th>Correo</th>
  <th>N° Propiedades</th>
  <th>Acciones</th>
</tr>
</thead>

<tbody>

<?php
$sql = "SELECT * FROM usuarios WHERE rol='propietario' AND estado = 1";
$result = mysqli_query(conectar(), $sql);

while($datos = mysqli_fetch_array($result))
{
?>

<tr>
  <td><?= $datos['id']; ?></td>
  <td><?= $datos['nombre']; ?></td>
  <td><?= $datos['usuario']; ?></td>
  <td>0</td>

  <td>
    <div class="d-flex gap-2">

      <button class="btn btn-sm btn-gold">
        Ver propiedades
      </button>

      <a href="edit-propietario.php?id=<?= $datos['id']; ?>">
        <img src="img/edit.png" width="25px">
      </a>

      <a href="delete-propietario.php?id=<?= $datos['id']; ?>" 
        onclick="return confirm('¿Eliminar este propietario?');">
          <img src="img/trash.jpg" width="35px">
      </a>

    </div>
  </td>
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