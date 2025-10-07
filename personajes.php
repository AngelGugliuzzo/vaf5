<?php
require_once "utils/db_connection.php";
require_once "utils/funciones.php";

//cqapturar lo que viene por url, con la supervariable $_get

$tabla = $_GET["categoria"] ? $_GET["categoria"] : FALSE;

//var_dump($tabla)

$categorias = listar_todo($conn, $tabla);

/*echo "<pre>";
var_dump($categorias); 
echo "<pre>";*/
?>

<?php require "partials/header.php" ?>

<main>
    <!--bootstrap trbabaja en 4x3creamos preview para cada tabla, porque todas tienen  el nombre nombre en la tabla, -->
    <h1 class="text-center" > guia de <?=$tabla?></h1>


    <div class="container">
        <div class="row">
            <?php foreach ($categorias as $c) { ?>
                <div class="col-4 mt-4 mb-4">  <!--bootstrap trbabaja en 4x3-->

                    <div class= style="width: 18rem;"><!--ancho 18rem-->
                    <img height="400px" src="img/<?=$tabla?>/<?= $c['ruta_imagen']?>" class="card-img-top" alt="<?=$c['nombre_personaje']?>">
                    <div class="card-body">


                    <h5 class="card-title"><?= $c['nombre_personaje']?></h5>


                   <!-- <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>-->
                    <a href="<?=$tabla ?>.php?categoria=<?=$tabla ?>&id=<?= $c['id'] ?>" class="btn btn-warning">ver mas</a>
  </div>
</div>

                </div>
            <?php } ?>

        </div>
    </div>


</main>

<?php require "partials/boton_navegacion.php"?>

<?php require "partials/footer.php" ?>




git init
git add README.md
git commit -m "first commit"
git branch -M main
git remote add origin https://github.com/AngelGugliuzzo/vaf5.git
git push -u origin main