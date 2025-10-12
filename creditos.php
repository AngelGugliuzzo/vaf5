
<?php require_once "utils/db_connection.php"?>
<?php require_once "utils/funciones.php"?>

<?php
$tabla = $_GET["categoria"] ? $_GET["categoria"] : FALSE;

 $creditos = listar_todo($conn,$tabla);
?>

<?php require "partials/header.php" ?>

<div class="p-5">
  
            <?php require "partials/titulo1_de_creditos.php" ?>

    <?php foreach ($creditos as $d){?>
    <div class="card mb-3" style="max-width: 540px;">
        <div class="row g-0">
            <div class="col-md-4">
             <img height="400px" src="img/<?=$tabla?>/<?=$d['ruta_imagen']?>" class="img-fluid rounded-start" alt="<?=$d['ruta_imagen']?>">   
            <!--<img height="400px" src="img/desarrolladores/<?=$tabla?>/<?=$d['ruta_imagen']?>" class="img-fluid rounded-start" alt="...">-->
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h5 class="card-title"><?=$d['nombre_desarrollador']?></h5>
                    <p class="card-text">Fecha de Nacimiento:<?=$d['fecha_nacimiento']?> </p>
                    <p class="card-text"><small class="text-body-secondary"><?=$d['dir_mail']?></small></p>
                </div>
            </div>
        </div>
    </div>
    <?php } ?>
    </div>
    <?php require "partials/boton_navegacion.php"?>
    <?php require "partials/footer.php" ?>

   
  