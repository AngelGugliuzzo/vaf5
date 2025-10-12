<?php

function personajes($conn){
    $sqlquery = "SELECT * FROM personajes";
    $result = $conn->query($sqlquery);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function listar_todo($conn, $tabla){
    $sqlquery = "SELECT * FROM " . $tabla . ";";
    $result = $conn->query($sqlquery);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function categoria_particular($conn, $tabla, $id){
    $sqlquery = "SELECT * FROM " . $tabla . " WHERE id= " . $id . ";";
    $result = $conn->query($sqlquery);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function menu($conn){
    $sqlquery = "SELECT items FROM menu";
    $result = $conn->query($sqlquery);
   //return mysqli_fetch_assoc($result);
   return $result->fetch_all(MYSQLI_ASSOC);
}


function desa($conn) {
    $sql = "SELECT distinct nombre_equipo FROM creditos";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result);
}




?>