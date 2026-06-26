<?php
include("setup/config.php");

if(isset($_GET['estado']))
    {
     $sql ="UPDATE fotopropiedades SET estado = '".$_GET['estado']."' WHERE fotopropiedades.idfoto=".$_GET['idfoto'];
     $result = mysqli_query(conectar(), $sql);
     header("Location:crud-propiedades.php?idprop=".$_GET['idprop']);
    }else{
$sql="UPDATE fotopropiedades SET principal = '0' WHERE idprop=".$_GET['idprop'];
$result = mysqli_query(conectar(), $sql);

$sql ="UPDATE fotopropiedades SET principal = '1' WHERE idfoto=".$_GET['idfoto'];
$result = mysqli_query(conectar(), $sql);

header("Location:crud-propiedades.php?idprop=".$_GET['idprop']);


}
?>