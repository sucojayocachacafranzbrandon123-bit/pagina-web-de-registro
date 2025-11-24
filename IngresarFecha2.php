<?php

include 'inscripcion de estudiantes nuevos.html';

$conexion=mysqli_connect('localhost','root','durtecks','registro');

if (isset($_REQUEST['ingresar'])) {

    $fecha=$_POST['fecha'];
    
    $consulta="INSERT INTO estudiantes (Hora_actual) VALUES('$fecha')";
    $ejecutar=mysqli_query($conexion,$consulta);

    if ($ejecutar) {
        echo '<script alert("Fecha Ingresa Correctamente")</script>';
    }else{
        echo '<script alert("Error")</script>';
    }
}

