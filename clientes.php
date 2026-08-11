<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registros Tabla Clientes</title>
    <link rel="stylesheet" href="./css/clientes.css">   
</head>
<body>



<center>
    <header class="header">
        <h1 class="f2">Farmacia ViVra</h1>
    </header>

    <main class="contenedor-principal">
        <section class="seccion-formulario">
            <form action="" method="POST"> 
                <h2>Agregar cliente</h2>

                <label for="nombre"><h3>Ingresa nombre del cliente</h3></label>
                <input type="text" id="nombre" name="nombre_clien" required placeholder="Digite nombre"><br><br>

                <label for="apellido"><h3>Ingresa apellido</h3></label>
                <input type="text" id="apellido" name="apellido_clien" required placeholder="Digite apellido"><br><br>

                <label for="fna"><h3>Ingresa fecha de nacimiento</h3></label>
                <input type="date" id="fna" name="fna_clien" required><br><br>

                <label for="gmail"><h3>Ingresa e-mail</h3></label>
                <input type="email" id="gmail" name="gmail_clien" required placeholder="Digite correo electrónico"><br><br>

                <label for="tel"><h3>Ingresa teléfono</h3></label>
                <input type="number" id="tel" name="tel_clien" required placeholder="Digite teléfono"><br><br>

                <button type="submit" name="guardar">Enviar</button>
            </form>
        </section>

        <nav>
            <a href="./index.php">Ir a menú principal</a><br>
            <a href="./productos.php">Ir a productos</a>
        </nav>
    </main>

    <footer>
        <h2 class="f1">Somos tu mejor opción</h2>
        <a href="https://www.instagram.com/" target="_blank">Instagram</a><br>
        <a href="https://www.facebook.com/" target="_blank">Facebook</a>
    </footer>
</center>
</body>
</html>


<?php 
include 'conexion.php';

if (isset($_POST['guardar'])){

$nombre = $_POST['nombre_clien'];
$apellido = $_POST['apellido_clien'];
$nacimiento = $_POST['fna_clien'];
$correo = $_POST['gmail_clien'];
$numero = $_POST['tel_clien'];

    $slq = "INSERT INTO  cliente(nombre_clien, apellido_clien, fna_clien, gmail_clien, tel_clien)
        VALUES ('$nombre','$apellido','$nacimiento','$correo','$numero')";

    mysqli_query($conexion, $slq);


}


?>