<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard | Brito's inmobiliaria</title>

  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />
    <link rel="stylesheet" href="css/dashboard.css">
  <style>

  </style>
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
          <a href="#" class="menu-link active">Propetarios</a>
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
            <h3 class="mb-1">Ingresar Gestor Freelance</h3>
            <small></small>
          </div>

          <div class="d-flex gap-2">
            <button class="btn btn-gold">Nueva propiedad</button>
            <button class="btn btn-light">Cerrar sesión</button>
          </div>
        </div>

        <div class="content-area">

          <div class="welcome-box">
            <div class="row align-items-end">
              <div class="col-md-8">
                <h4 class="mb-2">Ingresar Gestor</h4>
                <p class="mb-0">
                  Al Gestor le llegará un correo electronico para validar la creacion de la cuenta
                </p>
              </div>
            </div>
            <form method="POST" action="guardar-gestor.php" onsubmit="return validarFormulario()">

              <div class="row mt-2">
                  <div class="col-md-3">
                      <label class="form-label">Rut:</label>
                      <input type="text" name="rut" class="mt-2 form-control">
                  </div>

                  <div class="col-md-3">
                      <label>Nombre Completo</label>
                      <input type="text" name="nombre" class="mt-2 form-control">
                  </div>
              </div>

              <div class="row mt-2">
                  <div class="col-md-3">
                      <label>Fecha de Nacimiento:</label>
                      <input type="date" name="fecha" class="mt-2 form-control">
                  </div>

                  <div class="col-md-3">
                      <label>Correo Electrónico:</label>
                      <input type="email" name="email" class="mt-2 form-control">
                  </div>
              </div>

              <div class="row mt-2">
                  <div class="col-md-3">
                      <label>Contraseña:</label>
                      <input type="password" name="clave" class="mt-2 form-control">
                  </div>

                  <div class="col-md-3">
                      <label>Sexo:</label>
                      <select name="sexo" class="mt-2 form-select">
                          <option value="">Seleccione</option>
                          <option value="H">Hombre</option>
                          <option value="M">Mujer</option>
                      </select>
                  </div>
              </div>

              <div class="row mt-2">
                  <div class="col-md-3">
                      <label>Certificado de Antecedentes:</label>
                      <input type="file" name="archivo" class="mt-2 form-control">
                  </div>

                  <div class="col-md-3">
                      <label>Teléfono:</label>
                      <input type="number" name="telefono" class="mt-2 form-control">
                  </div>

                  <div class="col-md-3 mt-5 ms-5">
                      <button type="submit" class="btn btn-sm btn-danger">
                          Ingresar Datos
                      </button>
                  </div>
              </div>

              </form>
            </div>
           </div>
          </div>
          <!-- MÉTRICAS -->
        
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
            text: 'Debes completar todos los campos obligatorios'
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

    return true;
}
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
