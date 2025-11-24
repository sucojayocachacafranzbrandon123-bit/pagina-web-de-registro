<html>
<head>
<title>Problema</title>
</head>
<body>
<?php
$conexion = mysqli_connect("localhost", "root", "", "registro") or
die("Problemas con la conexión");
mysqli_query($conexion, "insert into docentes(nombre,Apellidopaterno,Apellidomaterno,sexo,materia,fecha,colegio,instituto,foto) values
('$_REQUEST[nombre]','$_REQUEST[paterno]','$_REQUEST[materno]','$_REQUEST[sexo]','$_REQUEST[materia]','$_REQUEST[colegio]','$_REQUEST[instituto]','$_REQUEST[fecha]')")
or die("Problemas en el select" . mysqli_error($conexion));
mysqli_close($conexion);
echo "El docente o profesor fue dado de alta.";
?>
</body>
</html>



