<?php
$conexion = mysqli_connect("localhost","root","","navidad");

if($_POST){
    $n  = $_POST['nom'];
    $c  = $_POST['co']; 
    $d  = $_POST['di']; 
    $t  = $_POST['te']; 

    $sql = "INSERT INTO datos (Nombre, Correo, Direccion, Telefono)
            VALUES ('$n', '$c', '$d', '$t')";

    $resultado = mysqli_query($conexion, $sql);

    if (!$resultado) {
        die("Error SQL: " . mysqli_error($conexion));
    }

    echo 'Cuestionario guardado :3, Espero que te la pases bien en estas fechas!!!';
}
?>