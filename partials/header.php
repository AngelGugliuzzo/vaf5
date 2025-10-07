<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> VOLVER AL FUTURO </title>
    <!--1 link css-->
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <!--2 custom css-->
  <link rel="stylesheet" href="css/estilos.css">

  <!--favicon-->
  <!--<link rel="shortcut icon" href="img/fav2.jpg" type="image/x-icon">-->

  
  </head>

  <body>

    <?php
        require_once "utils/db_connection.php"; 
        require_once "utils/funciones.php";
        $menu  = menu($conn);

      //echo"<pre>";
       // var_dump($menu);
     //echo "<pre>";

  ?>

  <nav class="navbar navbar-expand-lg bg-body-tertiary"> <!--este es el color cambiar-->
  <div class="container-fluid">

   <!-- <a class="navbar-brand" href="#"> volver al futuro </a>-->

     <a class="navbar-brand" ><img src="img/peliculas/logovaf1.jpg" class="d-block w-100" alt="..."> </a>
         <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">

      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
         

          <a class="nav-link active" aria-current="page" href="index.php">INICIO</a>
        </li>

       <!-- <li class="nav-item">
          <a class="nav-link" href="previews.php?categoria=protas">inicio</a>   la variable categoria, recibe las bases y despues va al index en tablas  
        </li>-->

        <!--preview es solo un modelo, n es ecesario que sea preview, aca es pelis-->
        <li class="nav-item">
          <a class="nav-link" href="pelis.php?categoria=peliculas">PELICULAS</a>
        </li>

       

        <li class="nav-item">
          <a class="nav-link" href="personajes.php?categoria=personajes">PERSONAJES</a>
        </li>

      <li class="nav-item">
          <a class="nav-link" href="previews.php?categoria=protas">VEHICULOS</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="previews.php?categoria=protas">LINEAS TEMPORALES</a>
        </li>

<li class="nav-item">
          <a class="nav-link" href="creditos.php?categoria=creditos">CREDITOS</a>
        </li>

    
        <!--<li class="nav-item">
          <a class="nav-link" href="previews.php?categoria=creditos">creditos</a>
        </li>-->



</ul>  

      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="buscar" aria-label="Buscar"/>
        <button class="btn btn-outline-success" type="submit">buscar</button>

      </form>
    </div>
  </div>
</nav>

 