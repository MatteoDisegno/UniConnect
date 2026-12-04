<?php
    session_start();

    //Rimuove tutte le variabili impostate su $_SESSION quindi anche 
    //la variabile "login_check" usata per controllare se sei loggato

    $chiavi = array_keys($_SESSION);
    foreach ($chiavi as $key){
        unset($_SESSION[$key]);
    }

    header("Location: index.php");
?>