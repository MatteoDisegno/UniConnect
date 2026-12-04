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
        $msg = urlencode("Indirizzo email già in uso, cambia indirizzo o torna indietro e procedi con il login!");
        header("Location: form_registrazione.php?err_msg=" . $msg);
    }else{
        //EMAIL NON PRESENTE NEL DB
        $_SESSION["email_reg"] = $email;
        $_SESSION["password_reg"] = $_POST["password"];
        $_SESSION["nome_reg"] = $_POST["nome"];
        $_SESSION["cognome_reg"] = $_POST["cognome"];
        $_SESSION["eta_reg"] = $_POST["eta"];
        $_SESSION["corso_reg"] = $_POST["corso"];
        header('Location: invio_mail_verifica.php');
    }
?>