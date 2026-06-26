<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Ingresar Propietario</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/dashboard.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
    <a href="admin-propietarios.php" class="menu-link active">Propietarios</a>
    <a href="admin-gestor.php" class="menu-link">Gestores</a>
    <a href="#" class="menu-link">Usuarios</a>
  </nav>
</aside>

<!-- MAIN -->
<main class="col-lg-10 px-0">

<!-- TOPBAR -->
<div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
  <div>
    <h3 class="mb-1">Ingresar Propietario</h3>
  </div>

  <div class="d-flex gap-2">
    <button class="btn btn-light">Cerrar sesión</button>
  </div>
</div>

<!-- CONTENT -->
<div class="content-area">

<div class="welcome-box">
  <div class="row align-items-end">
    <div class="col-md-8">
      <h4 class="mb-2">Registro de Propietarios</h4>
      <p class="mb-0">
        El propietario será registrado en el sistema con acceso básico.
      </p>
    </div>
  </div>

  <form method="POST" action="guardar-propetario.php" onsubmit="return validarFormulario()">

    <div class="row mt-3">

      <div class="col-md-3">
        <label>Rut</label>
        <input type="text" name="rut" class="form-control mt-2">
      </div>

      <div class="col-md-3">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control mt-2">
      </div>

    </div>

    <div class="row mt-3">

      <div class="col-md-3">
        <label>Fecha</label>
        <input type="date" name="fecha" class="form-control mt-2">
      </div>

      <div class="col-md-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control mt-2">
      </div>

    </div>

    <div class="row mt-3">

      <div class="col-md-3">
        <label>Contraseña</label>
        <input type="password" name="clave" class="form-control mt-2">
      </div>

      <div class="col-md-3">
        <label>Sexo</label>
        <select name="sexo" class="form-select mt-2">
          <option value="">Seleccione</option>
          <option value="H">Hombre</option>
          <option value="M">Mujer</option>
        </select>
      </div>

    </div>

    <div class="row mt-3">

      <div class="col-md-3">
        <label>Teléfono</label>
        <input type="number" name="telefono" class="form-control mt-2">
      </div>

      <div class="col-md-3 mt-4">
        <button type="submit" class="btn btn-danger">
          Ingresar Propietario
        </button>
      </div>

    </div>

  </form>

</div>

</div>

</main>

</div>
</div>

<script>
function validarFormulario() {

let rut = document.querySelector("[name='rut']").value;
let nombre = document.querySelector("[name='nombre']").value;
let email = document.querySelector("[name='email']").value;
let clave = document.querySelector("[name='clave']").value;

if (rut === "" || nombre === "" || email === "" || clave === "") {
Swal.fire({
icon: 'error',
title: 'Campos vacíos',
text: 'Completa todos los campos obligatorios'
});
return false;
}

if (!email.includes("@")) {
Swal.fire({
icon: 'warning',
title: 'Email inválido'
});
return false;
}

if (clave.length < 6) {
Swal.fire({
icon: 'error',
title: 'Contraseña débil'
});
return false;
}

return true;
}
</script>

</body>
</html>