<?php

    session_start();
    
    include("../connessione_db.inc");

    $email = $_POST["email"];

    /*
        TO DO: SANITIZZAZIONE QUERY SQL
    */
    
    $sql = "SELECT * FROM utente WHERE email='$email'";
    $result = $conn->query($sql);

    if($result->num_rows >0){
        //EMAIL GIA ESISTENTE NEL DB
        header('Location: Login.php');
    }else{
        //EMAIL NON PRESENTE NEL DB
        $_SESSION["email"] = $email;
        $_SESSION["password"] = $_POST["password"];
        $_SESSION["nome"] = $_POST["nome"];
        $_SESSION["cognome"] = $_POST["cognome"];
        $_SESSION["eta"] = $_POST["eta"];
        $_SESSION["corso"] = $_POST["corso"];
        header('Location: invio_mail_verifica.php');
    }
?>