<?php

session_start();
include("setup/config.php");

// 1. Validar inmediatamente si NO existe la sesión
if(!isset($_SESSION['usuario'])) {
    // Si no hay sesión, lo mandamos al error y detenemos la ejecución de este archivo
    header("Location: error.php");
    exit(); 
}
// Si el código llega hasta aquí, significa que la sesión sí existe y cargará el HTML de abajo

?>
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

  <style>
    :root{
      --gris-header: #8a8a8a;
      --beige-fondo: #f2f1dc;
      --azul-principal: #233ea9;
      --azul-oscuro: #14213d;
      --dorado: #d6b24c;
      --blanco: #ffffff;
      --gris-card: #f8f9fa;
      --texto: #2f2f2f;
      --borde-suave: #e4e4e4;
    }

    body{
      background-color: var(--beige-fondo);
      color: var(--texto);
      font-family: Arial, Helvetica, sans-serif;
    }

    .sidebar{
      min-height: 100vh;
      background: linear-gradient(180deg, var(--azul-oscuro), var(--azul-principal));
      color: var(--blanco);
      padding: 24px 16px;
    }

    .brand-box img{
      max-width: 180px;
    }

    .brand-title{
      font-size: 1.4rem;
      font-weight: bold;
      margin-bottom: 0;
    }

    .brand-sub{
      font-size: 0.9rem;
      color: #eaeaea;
    }

    .menu-link{
      display: block;
      color: var(--blanco);
      text-decoration: none;
      padding: 12px 14px;
      border-radius: 10px;
      margin-bottom: 8px;
      transition: 0.2s ease;
    }

    .menu-link:hover,
    .menu-link.active{
      background-color: rgba(255,255,255,0.14);
      color: var(--blanco);
    }

    .topbar{
      background-color  : var(--gris-header);
      padding: 18px 24px;
      color: var(--blanco);
      border-bottom: 6px solid var(--beige-fondo);
    }

    .content-area{
      padding: 24px;
    }

    .welcome-box{
      background-color: var(--blanco);
      border-radius: 16px;
      padding: 22px;
      box-shadow: 0 4px 14px rgba(0,0,0,0.08);
      margin-bottom: 24px;
    }

    .card-panel{
      background-color: var(--blanco);
      border-radius: 16px;
      padding: 20px;
      box-shadow: 0 4px 14px rgba(0,0,0,0.08);
      height: 100%;
    }

    .metric-card{
      border-left: 6px solid var(--dorado);
    }

    .metric-title{
      font-size: 0.95rem;
      color: #666;
      margin-bottom: 6px;
    }

    .metric-value{
      font-size: 1.8rem;
      font-weight: bold;
      color: var(--azul-oscuro);
    }

    .section-title{
      font-size: 1.15rem;
      font-weight: bold;
      margin-bottom: 16px;
      color: var(--azul-oscuro);
    }

    .btn-gold{
      background-color: var(--dorado);
      border: none;
      color: var(--blanco);
      font-weight: bold;
    }

    .btn-gold:hover{
      background-color: #bf9d3f;
      color: var(--blanco);
    }

    .btn-blue{
      background-color: var(--azul-principal);
      border: none;
      color: var(--blanco);
      font-weight: bold;
    }

    .btn-blue:hover{
      background-color: #1c3287;
      color: var(--blanco);
    }

    .table thead{
      background-color: var(--azul-oscuro);
      color: var(--blanco);
    }

    .property-img{
      width: 70px;
      height: 50px;
      object-fit: cover;
      border-radius: 8px;
    }

    .status-badge{
      padding: 6px 10px;
      border-radius: 999px;
      font-size: 0.8rem;
      font-weight: bold;
    }

    .status-active{
      background-color: #dff6e4;
      color: #228b4e;
    }

    .status-pending{
      background-color: #fff2d8;
      color: #b7791f;
    }

    .quick-box{
    background-color: var(--gris-card);
    border: 1px solid var(--borde-suave);
    border-radius: 12px;
    text-align: center;
    padding: 14px;
    height: 100%;
    }

    .quick-box h6{
      margin-top: 10px;
      margin-bottom: 0;
      color: var(--azul-oscuro);
    }

    .activity-item{
      border-bottom: 1px solid #ececec;
      padding: 12px 0;
    }

    .activity-item:last-child{
      border-bottom: none;
    }

    @media (max-width: 991px){
      .sidebar{
        min-height: auto;
      }
    }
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
          <a href="propiedades.php" class="menu-link">Propiedades</a>
          <a href="admin-propiedades.php" class="menu-link">Administrar propiedades</a>
          <a href="admin-propietarios.php" class="menu-link">Propietarios</a>
          <a href="admin-gestor.php" class="menu-link">Gestores</a>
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
            <h3 class="mb-1">Panel principal</h3>
            <small>Resumen general de la inmobiliaria</small>
          </div>

          <div class="d-flex gap-2">


            <a href = "cerrar.php"class="btn btn-light">Cerrar sesión</a>
          </div>
        </div>

        <div class="content-area">

          <div class="welcome-box">
            <div class="row align-items-center">
              <div class="col-md-8">
                <h4 class="mb-2">Bienvenido <?php echo $_SESSION['usuario'];?></h4>
                <p class="mb-0">
                  Desde aquí puedes revisar propiedades, propietarios, gestores freelance
                  y actividad general del sistema.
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
                <div class="metric-title">Propiedades activas</div>
                <div class="metric-value">24</div>
              </div>
            </div>

            <div class="col-md-6 col-xl-3">
              <div class="card-panel metric-card">
                <div class="metric-title">Propietarios registrados</div>
                <div class="metric-value">18</div>
              </div>
            </div>

            <div class="col-md-6 col-xl-3">
              <div class="card-panel metric-card">
                <div class="metric-title">Gestores freelance</div>
                <div class="metric-value">9</div>
              </div>
            </div>

            <div class="col-md-6 col-xl-3">
              <div class="card-panel metric-card">
                <div class="metric-title">Solicitudes pendientes</div>
                <div class="metric-value">6</div>
              </div>
            </div>
          </div>

          <!-- ACCIONES RÁPIDAS -->
          <div class="row g-4 mb-4">
            <div class="col-md-3">
              <div class="quick-box">
                <div class="fs-3"></div>
                <h6>Agregar propiedad</h6>
              </div>
            </div>
            <div class="col-md-3">
              <div class="quick-box">
                <div class="fs-3"></div>
                <h6>Registrar propietario</h6>
              </div>
            </div>
            <div class="col-md-3">
              <div class="quick-box">
                <div class="fs-3"></div>
                <h6>Registrar gestor</h6>
              </div>
            </div>
            <div class="col-md-3">
              <div class="quick-box">
                <div class="fs-3"></div>
                <h6>Ver mensajes</h6>
              </div>
            </div>
          </div>

          <div class="row g-4">
            <!-- TABLA -->
            <div class="col-xl-8">
              <div class="card-panel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h5 class="section-title mb-0">Últimas propiedades</h5>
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
                <h5 class="section-title">Actividad reciente</h5>

                <div class="activity-item">
                  <strong>Nuevo propietario registrado</strong>
                  <div class="text-muted">Hace 10 minutos</div>
                </div>

                <div class="activity-item">
                  <strong>Se agregó una nueva propiedad</strong>
                  <div class="text-muted">Hace 35 minutos</div>
                </div>

                <div class="activity-item">
                  <strong>Gestor freelance aceptado</strong>
                  <div class="text-muted">Hace 1 hora</div>
                </div>

                <div class="activity-item">
                  <strong>Consulta enviada desde contacto</strong>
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
