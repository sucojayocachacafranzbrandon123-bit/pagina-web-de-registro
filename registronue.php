<html>
<head>
<title>Problema</title>
</head>
<body>
<?php
$conexion = mysqli_connect("localhost", "root", "", "registro") or
die("Problemas con la conexión");
mysqli_query($conexion, "insert into nuevos(nombre,apellidop,apellidom,sexo,Fecha,rude) values
('$_REQUEST[nombre]','$_REQUEST[paterno]','$_REQUEST[materno]','$_REQUEST[sexo]','$_REQUEST[Fecha]','$_REQUEST[rude]')")
or die("Problemas en el select" . mysqli_error($conexion));
mysqli_close($conexion);
echo "El alumno fue dado de alta.";
?>
</body>
</html>