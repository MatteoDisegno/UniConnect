<?php

    include("../connessione_db.inc");

    session_start();

    if($_SESSION["codice_conferma"]==$_POST["codice_inserito"] && $_POST["codice_inserito"] != ""){

        $email = $_SESSION['email_reg'];
        $password = $_SESSION["password_reg"];
        $hashed_password = hash('sha256',$password);
        $nome = $_SESSION["nome_reg"];
        $cognome = $_SESSION["cognome_reg"];
        $eta = $_SESSION["eta_reg"];
        $corso = $_SESSION["corso_reg"];

        //Stato account 1 = account attivo

        $query = "INSERT INTO `utente`(`email`, `password`, `nome`, `cognome`, `eta`, `corso`, `stato_account`) 
        VALUES (?, ?, ?, ? ,?, ? ,1)";

        $conn->execute_query($query,[$email,$hashed_password,$nome,$cognome,$eta,$corso]);

        unset($_SESSION['email_reg']);
        unset($_SESSION['password_reg']);
        unset($_SESSION['nome_reg']);
        unset($_SESSION['cognome_reg']);
        unset($_SESSION['eta_reg']);
        unset($_SESSION['corso_reg']);
        unset($_SESSION['codice_conferma']);

        header('Location: ../index.php');
        exit;
    }else{
        header("Location: form_codice_conferma.php?err_msg=Codice sbagliato!");
        exit;
    }

?>