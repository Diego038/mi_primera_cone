<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guardar registros</title>
</head>
<body>
    
<h2>AGREGAR PRODUCTO NUEVO</h2><br><br>

<form action="" method="POST">
<label>ingresa el nombre del producto</label>
<input type="text" name="nomnbre_produ" require placeholder="Digita aca"> <br><br>

<label>Ingresa la categoria</label>
<input type="text" name="cat_produ" require placeholder="Digite aca"><br><br>

<label>Ingresa el precio</label><br> <br>
<input type="number" name="precio_produ" step="0.01" require placeholder="Digitar aca"><br><br>

<button type="submit" name="guardar">Guardar</button>

</form>

</body>
</html>

<?php
include 'conexion.php';

if (isset($_POST['guardar'])) {

$nombre = $_POST['nomnbre_produ'];
$categoria = $_POST['cat_produ'];
$precio = $_POST['precio_produ'];

$sql = "INSERT INTO productos (nomnbre_produ, cat_produ, precio_produ)
       VALUES ('$nombre','$categoria','$precio')";

    mysqli_query($conexion, $sql);

}
?>


