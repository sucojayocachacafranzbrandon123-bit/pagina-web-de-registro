<html>
<head>
<title>Problema</title>
</head>
<body>
<?php
$conexion = mysqli_connect("localhost", "root", "", "registro") or
die("Problemas con la conexión");
mysqli_query($conexion, "insert into directores(nombre,Apaterno,Amaterno,sexo,Turno,fecha) values
('$_REQUEST[nombre]','$_REQUEST[paterno]','$_REQUEST[materno]','$_REQUEST[sexo]','$_REQUEST[turno]','$_REQUEST[fecha]')")
or die("Problemas en el select" . mysqli_error($conexion));
mysqli_close($conexion);
echo "El director fue dado de alta.";
?>
</body>
</html>

