<?php
include("setup/config.php");

$id = $_GET['id'];
$sqlEdit = "SELECT * FROM usuarios WHERE id = '$id' AND rol='propietario'";
$resultEditar = mysqli_query(conectar(), $sqlEdit);
$datosEditar = mysqli_fetch_array($resultEditar);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brito's Inmobiliaria</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/admin-gestor.css">

    <script>
        function validar(accion)
        {
            document.getElementById("accion").value = accion;
            document.getElementById("formEdit").submit();
        }
    </script>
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
    </nav>
</aside>

<!-- MAIN -->
<main class="col-lg-10 px-0">

<div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
    <h3>Editar Propietario</h3>
</div>

<div class="content-area">

<div class="card mt-4">
<div class="card-header">CRUD PROPIETARIO</div>

<div class="card-body">

<form action="crud-usuario.php" method="POST" id="formEdit">

    <input type="hidden" name="id" value="<?= $datosEditar['id'] ?>">
    <input type="hidden" name="accion" id="accion">
    <input type="hidden" name="rol" value="propietario">

    <div class="row">

        <div class="col-md-3">
            <label>RUT</label>
            <input type="text" name="frmRut" class="form-control mt-2"
            value="<?= $datosEditar['rut'] ?>">
        </div>

        <div class="col-md-3">
            <label>Nombre</label>
            <input type="text" name="frmNombre" class="form-control mt-2"
            value="<?= $datosEditar['nombre'] ?>">
        </div>

        <div class="col-md-3">
            <label>Fecha</label>
            <input type="date" name="frmDate" class="form-control mt-2"
            value="<?= $datosEditar['date'] ?>">
        </div>

        <div class="col-md-3">
            <label>Email</label>
            <input type="email" name="frmEmail" class="form-control mt-2"
            value="<?= $datosEditar['usuario'] ?>">
        </div>

    </div>

    <div class="row mt-3">

        <div class="col-md-3">
            <label>Contraseña</label>
            <input type="password" name="frmPass" class="form-control mt-2">
        </div>

        <div class="col-md-3">
            <label>Sexo</label>
            <select name="frmSexo" class="form-select mt-2">
                <option value="1">Hombre</option>
                <option value="2">Mujer</option>
            </select>
        </div>

        <div class="col-md-3">
            <label>Estado</label>
            <select name="frmEstado" class="form-select mt-2">
                <option value="0">Deshabilitado</option>
                <option value="1">Activo</option>
            </select>
        </div>

    </div>

    <div class="row mt-4">

        <div class="col-md-2">
            <button type="button" class="btn btn-primary w-100"
            onclick="validar('modificar')">
                Modificar
            </button>
        </div>

        <div class="col-md-2">
            <button type="button" class="btn btn-danger w-100"
            onclick="validar('eliminar')">
                Eliminar
            </button>
        </div>

        <div class="col-md-2">
            <button type="button" class="btn btn-secondary w-100"
            onclick="validar('cancelar')">
                Cancelar
            </button>
        </div>

    </div>

</form>

</div>
</div>

</div>
</main>

</div>
</div>

</body>
</html>