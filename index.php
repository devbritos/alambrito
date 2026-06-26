<?php
include("setup/config.php");
$conexion = conectar();

// 1. CAPTURA DE FILTROS
$where_clauses = ["estado = 1"]; 

if (isset($_GET['comuna']) && $_GET['comuna'] != '' && $_GET['comuna'] != 'Comuna') {
    $comuna_filtro = mysqli_real_escape_string($conexion, $_GET['comuna']);
    $where_clauses[] = "comuna = '$comuna_filtro'";
}

if (isset($_GET['region']) && $_GET['region'] != '' && $_GET['region'] != 'Región') {
    $region_filtro = mysqli_real_escape_string($conexion, $_GET['region']);
    $where_clauses[] = "region = '$region_filtro'";
}

if (isset($_GET['tipo']) && $_GET['tipo'] != '' && $_GET['tipo'] != 'Tipo') {
    $tipo_filtro = mysqli_real_escape_string($conexion, $_GET['tipo']);
    $where_clauses[] = "tipo = '$tipo_filtro'";
}

$where_sql = implode(' AND ', $where_clauses);
$sql_propiedades = "SELECT * FROM propiedades WHERE $where_sql ORDER BY idprop DESC";
$result_propiedades = mysqli_query($conexion, $sql_propiedades);

// Consultas para los selectores dinámicos
$res_comunas_db = mysqli_query($conexion, "SELECT DISTINCT comuna FROM propiedades WHERE estado = 1 AND comuna != ''");
$res_regiones_db = mysqli_query($conexion, "SELECT DISTINCT region FROM propiedades WHERE estado = 1 AND region != ''");
$res_tipos_db = mysqli_query($conexion, "SELECT DISTINCT tipo FROM propiedades WHERE estado = 1 AND tipo != ''");

// Variable para almacenar los modales y renderizarlos al final del HTML
$modales_html = "";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>brito inmobiliaria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .mini-carousel-btn {
            width: 15%;
            background: rgba(0,0,0,0.3);
            border-radius: 5px;
        }
    </style>
</head>

<body>
<header id="main-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="m-0"><img src="img/logo.png" alt=""></h1>
            <nav id="nav">
                <a href="propetario.php" class="_blank">Registrar Propietario</a>
                <a href="freelance.php">Registrar Gestor Freelance</a>
                <a href="#">Contacto</a>
            </nav>
        </div>
    </div>
</header>

<div id="p-background">
    <div class="container">
        <div class="row align-items-start">

            <div class="col-7 banner mt-4">
                <div id="demo" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
                        <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
                        <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
                    </div>

                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="img/c1.png" alt="publicidad 1" class="d-block w-100">
                        </div>
                        <div class="carousel-item ">
                            <img src="img/car2.png" alt="publicidad 2" class="d-block w-100">
                        </div>
                        <div class="carousel-item">
                            <img src="img/c3.png" alt="publicidad 3" class="d-block w-100">
                        </div>
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
            </div>

            <div class="col-4 d-flex justify-content-center mt-3 loginb">
                <div class="login w-100">
                    <form action="captura.php" method="POST" name="frmLogin" id="frmLogin" onsubmit="return validar()" novalidate>
                        <label>Email:</label>
                        <input type="email" class="form-control mb-2" name="frmEmail" id="fEmail">

                        <label>Password:</label>
                        <input type="password" name="frmClave" id="fClave" class="form-control mb-2">

                        <button type="submit" class="btn btn-primary w-100 mb-2">Ingresar</button>
                    </form>
                    <button class="btn btn-secondary w-100">Recuperar contraseña</button>
                </div>

                <div id="contact" class="w-100 mt-3">
                    <p class="con">Contacto:</p>
                    <p>Numero de Telefono: <span class="subazul">+56 976423627</span></p>
                    <p>Correo Electronico: <span class="subazul">britos.inmobilaria@gmail.com</span></p>
                    <p class="con">DISTRITO BRILLADOR III, LA SERENA</p>
                    <p>Calle 28 #1720, Sector Pinamar, La Serena</p>
                    <p>MAR a VIE 10:00 a 14:00 / 15:00 a 17:30</p>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="container mt-3">
    <div class="filtros-box">
        <form method="GET" action="index.php">
            <div class="row justify-content-center">
                <div class="col-auto">
                    <div class="row g-2">

                        <div class="col-auto">
                            <select name="tipo" class="form-select form-select-sm text-capitalize">
                                <option value="">Tipo</option>
                                <?php while($t = mysqli_fetch_array($res_tipos_db)) { 
                                    $selected = (isset($_GET['tipo']) && $_GET['tipo'] == $t['tipo']) ? 'selected' : '';
                                ?>
                                    <option value="<?php echo htmlspecialchars($t['tipo']); ?>" <?php echo $selected; ?>>
                                        <?php echo htmlspecialchars($t['tipo']); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="col-auto">
                            <select name="comuna" class="form-select form-select-sm">
                                <option value="">Comuna</option>
                                <?php while($com = mysqli_fetch_array($res_comunas_db)) { 
                                    $selected = (isset($_GET['comuna']) && $_GET['comuna'] == $com['comuna']) ? 'selected' : '';
                                ?>
                                    <option value="<?php echo htmlspecialchars($com['comuna']); ?>" <?php echo $selected; ?>>
                                        <?php echo htmlspecialchars($com['comuna']); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="col-auto">
                            <select name="region" class="form-select form-select-sm">
                                <option value="">Región</option>
                                <?php while($reg = mysqli_fetch_array($res_regiones_db)) { 
                                    $selected = (isset($_GET['region']) && $_GET['region'] == $reg['region']) ? 'selected' : '';
                                ?>
                                    <option value="<?php echo htmlspecialchars($reg['region']); ?>" <?php echo $selected; ?>>
                                        <?php echo htmlspecialchars($reg['region']); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary btn-sm px-3">Buscar</button>
                            <?php if (isset($_GET['comuna']) || isset($_GET['region']) || isset($_GET['tipo'])) { ?>
                                <a href="index.php" class="btn btn-sm text-muted">Limpiar</a>
                            <?php } ?>
                        </div>

                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="container mt-4">
    <div class="background-house px-3">
        <div class="row">
            <?php
            if (mysqli_num_rows($result_propiedades) > 0) {
                while($propiedad = mysqli_fetch_array($result_propiedades)) {
                    $id_prop = (int)$propiedad['idprop'];
                    
                    $sql_fotos = "SELECT nombrefoto FROM fotopropiedades WHERE idprop = $id_prop AND estado = 1 ORDER BY principal DESC";
                    $res_fotos = mysqli_query($conexion, $sql_fotos);
                    $fotos_array = [];
                    while($f = mysqli_fetch_array($res_fotos)){
                        $fotos_array[] = $f['nombrefoto'];
                    }
            ?>
                <div class="col-4 mb-4">
                    <div id="fotoCarousel_<?php echo $id_prop; ?>" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner" style="border-radius: 5px; overflow: hidden;">
                            <?php 
                            if(count($fotos_array) > 0) {
                                foreach($fotos_array as $index => $foto) {
                                    $active = ($index == 0) ? 'active' : '';
                            ?>
                                    <div class="carousel-item <?php echo $active; ?>">
                                        <img src="img/<?php echo $foto; ?>" class="d-block w-100" style="height: 200px; object-fit: cover;">
                                    </div>
                            <?php 
                                }
                            } else { 
                            ?>
                                <div class="carousel-item active">
                                    <img src="img/terreno1.webp" class="d-block w-100" style="height: 200px; object-fit: cover;">
                                </div>
                            <?php } ?>
                        </div>
                        
                        <?php if(count($fotos_array) > 1) { ?>
                            <button class="carousel-control-prev mini-carousel-btn" type="button" data-bs-target="#fotoCarousel_<?php echo $id_prop; ?>" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true" style="width: 1.5rem; height: 1.5rem;"></span>
                            </button>
                            <button class="carousel-control-next mini-carousel-btn" type="button" data-bs-target="#fotoCarousel_<?php echo $id_prop; ?>" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true" style="width: 1.5rem; height: 1.5rem;"></span>
                            </button>
                        <?php } ?>
                    </div>

                    <label class="text-capitalize d-block mt-2 fw-bold text-dark" style="font-size: 1.1rem;">
                        <?php echo htmlspecialchars($propiedad['tipo']); ?>:
                    </label>
                    <p class="text-truncate mb-1" style="max-width: 90%; font-weight: 500;">
                        <?php echo htmlspecialchars($propiedad['titulo']); ?>
                    </p>
                    <p class="mb-2">CLP $<?php echo number_format($propiedad['precio'], 0, ',', '.'); ?></p>
                    
                    <button type="button" class="button-red border-0 text-center d-inline-block pt-1" style="width: 100px; height: 32px;" data-bs-toggle="modal" data-bs-target="#modalDetalle_<?php echo $id_prop; ?>">
                        Ver mas
                    </button>
                </div>

                <?php 
                // AQUÍ ESTÁ LA MAGIA: Guardamos el Modal en memoria en lugar de imprimirlo dentro del col-4
                ob_start(); 
                ?>
                <div class="modal fade" id="modalDetalle_<?php echo $id_prop; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content text-start">
                            <div class="modal-header bg-dark text-white">
                                <h5 class="modal-title fw-bold"><?php echo htmlspecialchars($propiedad['titulo']); ?></h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <h6 class="fw-bold text-danger border-bottom pb-2">Información Principal</h6>
                                        <p class="mb-1"><strong>Tipo:</strong> <span class="text-capitalize"><?php echo htmlspecialchars($propiedad['tipo']); ?></span></p>
                                        <p class="mb-1"><strong>Ubicación:</strong> <?php echo htmlspecialchars($propiedad['comuna']) . ', ' . htmlspecialchars($propiedad['region']); ?></p>
                                        <p class="mb-1"><strong>Precio:</strong> CLP $<?php echo number_format($propiedad['precio'], 0, ',', '.'); ?></p>
                                        <p class="mb-1"><strong>Dormitorios:</strong> <?php echo htmlspecialchars($propiedad['dormitorios']); ?></p>
                                        <p class="mb-1"><strong>Baños:</strong> <?php echo htmlspecialchars($propiedad['banos']); ?></p>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <h6 class="fw-bold text-danger border-bottom pb-2">Distribución y Extras</h6>
                                        <p class="mb-1"><strong>Área Total:</strong> <?php echo htmlspecialchars($propiedad['area_total']); ?> m²</p>
                                        <?php if($propiedad['area_construida'] > 0) { ?>
                                            <p class="mb-1"><strong>Área Construida:</strong> <?php echo htmlspecialchars($propiedad['area_construida']); ?> m²</p>
                                        <?php } ?>
                                        
                                        <div class="mt-2">
                                            <strong>Incluye:</strong><br>
                                            <?php if($propiedad['bodega']) echo '<span class="badge bg-secondary me-1">Bodega</span>'; ?>
                                            <?php if($propiedad['estacionamiento']) echo '<span class="badge bg-secondary me-1">Estacionamiento</span>'; ?>
                                            <?php if($propiedad['logia']) echo '<span class="badge bg-secondary me-1">Logia</span>'; ?>
                                            <?php if($propiedad['cocina']) echo '<span class="badge bg-secondary me-1">Cocina</span>'; ?>
                                            <?php if($propiedad['piscina']) echo '<span class="badge bg-secondary me-1">Piscina</span>'; ?>
                                            <?php 
                                                if(!$propiedad['bodega'] && !$propiedad['estacionamiento'] && !$propiedad['logia'] && !$propiedad['cocina'] && !$propiedad['piscina']) {
                                                    echo '<span class="text-muted small">Sin extras especificados.</span>';
                                                }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mt-3 bg-light p-3 rounded">
                                    <h6 class="fw-bold text-dark">Descripción del inmueble:</h6>
                                    <p class="mb-0" style="white-space: pre-wrap; font-size: 0.95rem;"><?php echo htmlspecialchars($propiedad['descripcion']); ?></p>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
                $modales_html .= ob_get_clean(); // Terminamos de guardar el modal
                ?>

            <?php 
                }
            } else { ?>
                <div class="col-12 text-center py-4">
                    <p class="text-muted">No hay propiedades libres con esos filtros.</p>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<footer id="main-footer" class="mt-4">
    <p>Inmobiliaria Brito's 2019&copy;</p>
</footer>

<!-- Imprimimos todos los modales juntos justo antes de los scripts -->
<?php echo $modales_html; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function validar() {
    let email = document.getElementById("fEmail").value.trim();
    let clave = document.getElementById("fClave").value.trim();
    let regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if(email == "") {
        Swal.fire({ icon:'error', title:'Error', text:'Ingrese un correo' });
        return false;
    }
    if(!regexEmail.test(email)) {
        Swal.fire({ icon:'error', title:'Correo inválido' });
        return false;
    }
    if(clave == "") {
        Swal.fire({ icon:'error', title:'Error', text:'Ingrese contraseña' });
        return false;
    }
    return true;
}
</script>
</body>
</html>