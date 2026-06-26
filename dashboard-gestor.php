<?php
include("setup/config.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard | Brito's inmobiliaria</title>
2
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
          <a href="#" class="menu-link active">Inicio</a>
          <a href="#" class="menu-link">Propiedades</a>
          <a href="#" class="menu-link">Clientes/Interesados</a>
          <a href="#" class="menu-link">Solicitudes</a>
          <a href="#" class="menu-link">Mensajes</a>
          <a href="#" class="menu-link">Configuración</a>
          
        </nav>
      </aside>

      <!-- MAIN -->
      <main class="col-lg-10 px-0">
        <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
          <div>
            <h3 class="mb-1">Panel principal (Gestor)</h3>
            <small>Resumen general de la inmobiliaria</small>
          </div>

          <div class="d-flex gap-2">
            <button class="btn btn-gold">Nueva propiedad</button>
            <button class="btn btn-light">Cerrar sesión</button>
          </div>
        </div>

        <div class="content-area">

          <div class="welcome-box">
            <div class="row align-items-center">
              <div class="col-md-8">
                <h4 class="mb-2">Bienvenido Gestor</h4>
                <p class="mb-0">
                  Desde aquí puedes revisar Propiedades y clientes interesados.
                </p>
              </div>
              <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <button class="btn btn-blue">Ver reportes</button>
              </div>
            </div>
          </div>

          <!-- MÉTRICAS -->
          <div class="row g-4 mb-4">
            <div class="col-md-6 col-xl-3">
              <div class="card-panel metric-card">
                <div class="metric-title">Propiedades Gestionadas</div>
                <div class="metric-value">24</div>
              </div>
            </div>

            <div class="col-md-6 col-xl-3">
              <div class="card-panel metric-card">
                <div class="metric-title">Clientes en este mes</div>
                <div class="metric-value">18</div>
              </div>
            </div>

            <div class="col-md-6 col-xl-3">
              <div class="card-panel metric-card">
                <div class="metric-title">Solicitudes</div>
                <div class="metric-value">9</div>
              </div>
            </div>

            <div class="col-md-6 col-xl-3">
              <div class="card-panel metric-card">
                <div class="metric-title">Mensajes</div>
                <div class="metric-value">6</div>
              </div>
            </div>
          </div>



          <div class="row g-4">
            <!-- TABLA -->
            <div class="col-xl-8">
              <div class="card-panel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h5 class="section-title mb-0">Últimas propiedades en Gestion</h5>
                  <button class="btn btn-sm btn-blue">Ver todas</button>
                </div>

                <div class="table-responsive">
                  <table class="table align-middle">
                    <thead>
                      <tr>
                        <th>Imagen</th>
                        <th>Título</th>
                        <th>Ubicación</th>
                        <th>Precio</th>
                        <th>Estado</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>
                          <img
                            src="https://images.unsplash.com/photo-1568605114967-8130f3a36994?q=80&w=600&auto=format&fit=crop"
                            class="property-img"
                            alt="propiedad"
                          />
                        </td>
                        <td>Casa sector San Joaquín</td>
                        <td>La Serena</td>
                        <td>UF 7.450</td>
                        <td><span class="status-badge status-active">Activa</span></td>
                      </tr>

                      <tr>
                        <td>
                          <img
                            src="https://images.unsplash.com/photo-1494526585095-c41746248156?q=80&w=600&auto=format&fit=crop"
                            class="property-img"
                            alt="propiedad"
                          />
                        </td>
                        <td>Departamento Cumbres del Milagro</td>
                        <td>La Serena</td>
                        <td>UF 5.200</td>
                        <td><span class="status-badge status-pending">Pendiente</span></td>
                      </tr>

                      <tr>
                        <td>
                          <img
                            src="https://images.unsplash.com/photo-1570129477492-45c003edd2be?q=80&w=600&auto=format&fit=crop"
                            class="property-img"
                            alt="propiedad"
                          />
                        </td>
                        <td>Casa avenida del Mar</td>
                        <td>Coquimbo</td>
                        <td>UF 6.800</td>
                        <td><span class="status-badge status-active">Activa</span></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <!-- ACTIVIDAD -->
            <div class="col-xl-4">
              <div class="card-panel">
                <h5 class="section-title">Ultimas solicitudes y/o Mensajes</h5>

                <div class="activity-item">
                  <strong>Quiero visitar mañana esta casa</strong>
                  <div class="text-muted">Hace 10 minutos</div>
                </div>

                <div class="activity-item">
                  <strong>Estoy interesado en comprarla</strong>
                  <div class="text-muted">Hace 35 minutos</div>
                </div>

                <div class="activity-item">
                  <strong>Hay una posibilidad de descuento? </strong>
                  <div class="text-muted">Hace 1 hora</div>
                </div>

                <div class="activity-item">
                  <strong>Alan Rodriguez Solicito visitar la casa</strong>
                  <div class="text-muted">Hace 2 horas</div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </main>

    </div>
  </div>

</body>
</html>
