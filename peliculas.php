<?php
  require_once "utils/db_connection.php"; 
  require_once "utils/funciones.php";
  //$personajes  = personajes($conn);
  $tabla = $_GET["categoria"] ? $_GET["categoria"] : FALSE;

//var_dump($tabla)

$personajes = listar_todo($conn, $tabla);

?>

<?php require "partials/header.php" ?>


<!--<img src="img/peliculas2/vafafiches2.png" class="d-block w-100" alt="...">-->
<h1 class="mt-2 text-center"><?=$tabla?></h1>

<?php
$i = 0;       // Contador para controlar la alternancia
foreach ($personajes as $p):
  $i++;
  // Si $i es impar (1, 3, 5...), el texto va primero
  $clase_orden_texto = ($i % 2 != 0) ? 'order-md-2' : 'order-md-2';
  // Si $i es par (2, 4, 6...), el texto va segundo, la imagen va primera (por defecto)
  $clase_orden_imagen = ($i % 2 != 0) ? 'order-md-1' : 'order-md-1';
?>

  <main class="container">
    

    <div class="row featurette d-flex align-items-center my-5 border-bottom pb-4">

      <div class="col-md-6 <?= $clase_orden_texto; ?>">
<!-- en la p, en el b, poener entre los<b class="text-white">-->
        <h2 class="featurette-heading">PELICULA N° <?= $i; ?></h2>
        <p class="lead"><b class="text-white"><?= ($p['nombre_pelicula']) ?></b></p>
        <a href="#" class="btn btn-primary">Más detalles</a>

      </div>

      <div class="col-md-6 <?= $clase_orden_imagen; ?>">
        <img class="img-fluid rounded shadow-lg"
          src="img/peliculas/<?= $p['foto_peli'] ?>"
          alt="<?=($p['foto_peli'])?>"
          style="object-fit: cover; height: 250px; width:300px;">
      </div>

     
    </div>
  </main>
<?php endforeach; ?>


<!--<a href="index.php" class="btn btn-primary ms-auto">RETORNAR AL INICIO</a>-->

<!--<div class="d-flex">
       <a href="index.php" class="btn btn-primary ms-auto">RETORNAR AL INICIO</a>
</div>-->
<?php require "partials/boton_navegacion.php"?>

<?php require "partials/footer.php" ?>













