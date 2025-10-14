<?php
  require_once "utils/db_connection.php"; 
  require_once "utils/funciones.php";
  //$personajes  = personajes($conn);
  $tabla = $_GET["categoria"] ? $_GET["categoria"] : FALSE;
  $peliculas = listar_todo($conn, $tabla);
?>

<?php require "partials/header.php" ?>


<h1 class="mt-2 text-center"><?=$tabla?></h1>


<?php
$i = 0;       // Contador para controlar la alternancia
foreach ($peliculas as $p):
  $i++;
  // Si $i es impar (1, 3, 5...), el texto va primero
  $clase_orden_texto = ($i % 2 != 0) ? 'order-md-1' : 'order-md-1';
  // Si $i es par (2, 4, 6...), el texto va segundo, la imagen va primera (por defecto)
  $clase_orden_imagen = ($i % 2 != 0) ? 'order-md-2' : 'order-md-2';
?>



  <main class="container">
  

    <div class="row featurette d-flex align-items-center my-5 border-bottom pb-4">

        <div class="col-md-6 <?= $clase_orden_texto; ?>">
            <h2 class="featurette-heading"><?=$tabla?> N° <?=$i; ?></h2>
            <p class="lead"><b class="text-white"><?= ($p['nombre_pelicula']) ?></b></p>
            <a href="<?=$tabla ?>.php?categoria=<?=$tabla ?>&id=<?= $p['id'] ?>" class="btn btn-warning">Ver Mas</a>
        </div>
    </div>


      <div class="col-md-6 <?= $clase_orden_imagen; ?>">
         <img class="img-fluid rounded shadow-lg"
          src="img/peliculas/<?= $p['ruta_imagen'] ?>"
          alt="<?=($p['ruta_imagen'])?>"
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













