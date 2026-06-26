    <?php
    include("setup/config.php");

    if (isset($_POST['accion'])) {

        switch ($_POST['accion']) {

            case 'guardar':
                guardar();
                break;

            case 'modificar':
                modificar();
                break;

            case 'eliminar':
                eliminar();
                break;

            case 'cancelar':
                cancelar();
                break;
        }
    }

    function guardar()
    {
        $conn = conectar();
        $rol = $_POST['rol'];

        $date = !empty($_POST['frmDate']) ? $_POST['frmDate'] : null;
        $dateSQL = $date ? "'$date'" : "NULL";
        if($_FILES["frmImg"]["name"]!=""){

        
        $sql = "INSERT INTO usuarios
        (rut, nombre, date, usuario, clave, sexo, telefono, estado, foto, rol)
        VALUES (
            '".$_POST['frmRut']."',
            '".$_POST['frmNombre']."',
            $dateSQL,
            '".$_POST['frmEmail']."',
            '".$_POST['frmPass']."',
            '".$_POST['frmSexo']."',
            '".$_POST['frmTelefono']."',
            '".$_POST['frmEstado']."',
            '".$_FILES['frmImg']["name"]."',
            '$rol'
        )";
            move_uploaded_file($_FILES["frmImg"]["tmp_name"], "img/".$_FILES["frmImg"]["name"]);
                }
        else{
                $sql = "INSERT INTO usuarios
        (rut, nombre, date, usuario, clave, sexo, telefono, estado, foto, rol)
        VALUES (
            '".$_POST['frmRut']."',
            '".$_POST['frmNombre']."',
            $dateSQL,
            '".$_POST['frmEmail']."',
            '".$_POST['frmPass']."',
            '".$_POST['frmSexo']."',
            '".$_POST['frmTelefono']."',
            '".$_POST['frmEstado']."',
            null,
            '$rol'
                )";

        }

        mysqli_query($conn, $sql);
        redirigir($rol);
    }

function modificar()
{
    $conn = conectar();
    $rol = $_POST['rol'];
    $id = $_POST['id'];

    $date = !empty($_POST['frmDate']) ? $_POST['frmDate'] : null;
    $dateSQL = $date ? "'$date'" : "NULL";

    $sqlFoto = "";
    if (isset($_FILES["frmImg"]) && $_FILES["frmImg"]["name"] != "") {
        $nombreFoto = time() . "_" . $_FILES["frmImg"]["name"];
        move_uploaded_file($_FILES["frmImg"]["tmp_name"], "img/" . $nombreFoto);
        $sqlFoto = ", foto = '$nombreFoto'";
    }


    $sql = "UPDATE usuarios SET
        rut='".$_POST['frmRut']."',
        nombre='".$_POST['frmNombre']."',
        date=$dateSQL,
        usuario='".$_POST['frmEmail']."',
        clave='".$_POST['frmPass']."',
        sexo='".$_POST['frmSexo']."',
        telefono='".$_POST['frmTelefono']."',
        estado='".$_POST['frmEstado']."'
        $sqlFoto 
        WHERE id='$id'";

    mysqli_query($conn, $sql);
    redirigir($rol);
}

    function eliminar()
    {
        $conn = conectar();
        $id = $_GET['id'];
        $rol = $_GET['rol'];

        $sql = "DELETE FROM usuarios WHERE id='$id'";
        mysqli_query($conn, $sql);

        redirigir($rol);
    }

    function cancelar()
    {
        $rol = $_POST['rol'];
        redirigir($rol);
    }

    function redirigir($rol)
    {
        if ($rol == "gestor") {
            header("Location: admin-gestor.php");
        } else {
            header("Location: admin-propietarios.php");
        }
        exit;
    }
    ?>