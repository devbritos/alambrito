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
          <a href="#" class="menu-link">Mis Propiedades</a>
          <a href="#" class="menu-link active">Publicar</a>
          <a href="#" class="menu-link">Solicitudes</a>
          <a href="#" class="menu-link">Mensajes</a>
          <a href="#" class="menu-link">Configuración</a>
          
        </nav>
      </aside>

      <!-- MAIN -->
      <main class="col-lg-10 px-0">
        <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
          <div>
            <h3 class="mb-1">Panel principal (Propetario)</h3>
            <small>Resumen general de la inmobiliaria</small>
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
                <h4 class="mb-2">Publicar</h4>
                <p class="mb-0">
                  Desde aquí puedes subir tus propiedades
                </p>
              </div>
            </div>
            <div class = "row mt-2">
                <div class = "col-md-3">
                    <label class = "form-label"> Tipo de propiedad: </label>
                    <select class = "mt-2 form-select">
                        <option selected>Seleccione Tipo</option>
                        <option value = "1">Terreno</option>
                        <option value="2">Casa</option>
                        <option value="3">Departamento</option>
                    </select>
                </div>
                <div class= "col-md-3">
                    <label class = "mt-2">Subir imagen del inmuble:</label>
                    <input type="file" class = "mt-2 form-control" accept="image/*">
                </div>
                <div class= "col-md-2">
                    <label class = "mt-2">Cuenta con Bodega?</label>
                    <input type="radio" class = "mt-2">Si
                    <input type="radio" class = "mt-2">No
                </div>
                <div class= "col-md-2">
                    <label class = "mt-2">Cuenta con Estacionamiento?</label>
                    <input type="radio" class = "mt-2">Si
                    <input type="radio" class = "mt-2">No
                </div>
            </div>
            <div class = "row mt-2">
                <div class = "col-md-3">
                    <label>Cantidad de baños:</label>
                    <input type="number" class = "mt-2 form-control">
                </div>
                <div class = "col-md-3">
                    <label>Descripcion:</label>
                    <input type="text" class = "mt-2 form-control">
                </div>
                <div class= "col-md-1">
                    <label class = "mt-2">Cuenta con Logia?</label>
                    <input type="radio" class = "mt-2">Si
                    <input type="radio" class = "mt-2">No
                </div>
                <div class= "col-md-2 ms-5">
                    <label class = "mt-2 ms-5">Cuenta con Cocina Amoblada?</label>
                    <input type="radio" class = "mt-2 ms-5">Si
                    <input type="radio" class = "mt-2">No
                </div>
            </div>
            <div class = "row mt-2">
                <div class = "col-md-3">
                    <label>Cantidad de Dormitorios:</label>
                    <input type="number" class = "mt-2 form-control">
                </div>
                <div class = "col-md-3">
                    <label>Area total del terreno:</label>
                    <input type="text" class = "mt-2 form-control">
                </div>
                <div class= "col-md-2">
                    <label class = "mt-2">Cuenta con Antejardin?</label>
                    <input type="radio" class = "mt-2">Si
                    <input type="radio" class = "mt-2">No
                </div>
                <div class= "col-md-2">
                    <label class = "mt-2">Cuenta con Patio Trasero?</label>
                    <input type="radio" class = "mt-2">Si
                    <input type="radio" class = "mt-2">No
                </div>
            </div>
            <div class = "row mt-2">
                <div class = "col-md-3">
                    <label>Area construida: </label>
                    <input type="text" class = "mt-2 form-control">
                </div>
                <div class = "col-md-3">
                    <label>Precio en $:</label>
                    <input type="number" class = "mt-2 form-control">
                </div>
                <div class= "col-md-1">
                    <label class = "mt-2">Cuenta con Piscina?</label>
                    <input type="radio" class = "mt-2">Si
                    <input type="radio" class = "mt-2">No
                </div>
                <div class = "col-md-3 mt-5 ms-5">
                  <button class = "btn btn-sm btn-danger">Publicar Propiedad</button>
                </div>
            </div>
           </div>
          </div>
          <!-- MÉTRICAS -->
        
          </div>

        </div>
      </main>

    </div>
  </div>

</body>
</html>
