<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Registro Gestor Freelance</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="css/gestor.css">

</head>
<body>

<div class="container-fluid">

  <!-- HEADER SIMPLE -->
  <div class="row bg-dark text-white p-3">
    <div class="col">
      <h3 class="mb-0">Brito's Inmobiliaria</h3>
      <small>Registro de Gestores Freelance</small>
    </div>
  </div>

  <!-- CONTENIDO -->
  <div class="container mt-4">

    <div class="card shadow p-4">

      <h4 class="mb-3">Crear Cuenta de Gestor</h4>
      <p class="text-muted">Completa todos los campos para registrarte</p>

      <form action="guardar-gestor-publico.php" method="POST" onsubmit="return validarFormulario()">

        <div class="row">
          <div class="col-md-4">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control mt-1">
          </div>

          <div class="col-md-4">
            <label>RUT</label>
            <input type="text" name="rut" class="form-control mt-1">
          </div>

          <div class="col-md-4">
            <label>Fecha de Nacimiento</label>
            <input type="date" name="fecha" class="form-control mt-1">
          </div>
        </div>

        <div class="row mt-3">
          <div class="col-md-4">
            <label>Email</label>
            <input type="email" name="email" class="form-control mt-1">
          </div>

          <div class="col-md-4">
            <label>Contraseña</label>
            <input type="password" name="clave" class="form-control mt-1">
          </div>

          <div class="col-md-4">
            <label>Sexo</label>
            <select name="sexo" class="form-select mt-1">
              <option value="">Seleccionar</option>
              <option value="H">Hombre</option>
              <option value="M">Mujer</option>
            </select>
          </div>
        </div>

        <div class="row mt-3">
          <div class="col-md-4">
            <label>Teléfono</label>
            <input type="number" name="telefono" class="form-control mt-1">
          </div>
        </div>

        <div class="mt-4">
          <button type="submit" class="btn btn-primary w-100">
            Registrarse
          </button>
        </div>

      </form>

    </div>
  </div>
</div>

<!-- SWEETALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function validarFormulario() {

    let nombre = document.querySelector("[name='nombre']").value;
    let rut = document.querySelector("[name='rut']").value;
    let fecha = document.querySelector("[name='fecha']").value;
    let email = document.querySelector("[name='email']").value;
    let clave = document.querySelector("[name='clave']").value;
    let sexo = document.querySelector("[name='sexo']").value;
    let telefono = document.querySelector("[name='telefono']").value;

    if (nombre === "" || rut === "" || fecha === "" || email === "" || clave === "" || sexo === "" || telefono === "") {

        Swal.fire({
            icon: 'error',
            title: 'Campos incompletos',
            text: 'Debes completar todos los campos'
        });

        return false;
    }

    if (!email.includes("@")) {

        Swal.fire({
            icon: 'warning',
            title: 'Email inválido',
            text: 'Ingresa un correo válido'
        });

        return false;
    }

    if (clave.length < 6) {

        Swal.fire({
            icon: 'error',
            title: 'Contraseña débil',
            text: 'Debe tener mínimo 6 caracteres'
        });

        return false;
    }

    if (telefono.length < 8) {

        Swal.fire({
            icon: 'warning',
            title: 'Teléfono inválido',
            text: 'Número demasiado corto'
        });

        return false;
    }

    Swal.fire({
        icon: 'success',
        title: 'Registro enviado',
        text: 'Se ha enviado tu solicitud correctamente'
    });

    return true;
}
</script>

</body>
</html>