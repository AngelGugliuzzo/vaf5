
<?php
require_once "utils/db_connection.php";
require_once "utils/funciones.php";
$tabla = $_GET["categoria"] ? $_GET["categoria"]  : FALSE;
$id = $_GET["id"] ? $_GET["id"] : FALSE;
$personajes= categoria_particular($conn, $tabla, $id);


/* echo "<pre>";
    var_dump($personaje);
echo "</pre>"; */

//INSERT INTO personajes (id, nombre_personaje, descripcion, nombre_actor, biografia, ruta_imagen) VALUES
?>

<?php require "partials/header.php"   ?>

<main class="container">

    <?php foreach ($personajes as $p) {  ?>
        <div class="card mb-3 mt-5 mx-auto" style="max-width: 1000px;">
            <div class="row g-0">
                <div class="col-md-4">
                    <img src="img/personajes/<?= $p['ruta_imagen'] ?>" class="img-fluid rounded-start" alt="<?= $p['ruta_imagen'] ?>">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title"><b>Nombre del Personaje : </b><?= $p['nombre_personaje'] ?></h5>
                        <p class="card-text"><b>Descripción : </b> <?= $p['descripcion'] ?></p>
                        <p class="card-text"> <b>Actor Intéprete : </b>  <?= $p['nombre_actor'] ?></p>
                        <p class="card-text"><b>biografía del Intérprete : <b><?=$p['biografia'] ?></p>
                        
                        
                       <!-- <a href="index.php" class="btn btn-warning">Volver</a>-->
                         <a href="personajes2.php?categoria=personajes" class="btn btn-warning">Volver</a>
                    </div>
                </div>
            </div>
        </div>
    <?php }   ?>


</main>

<?php require "partials/boton_navegacion.php"?>
<?php require "partials/footer.php"?>

