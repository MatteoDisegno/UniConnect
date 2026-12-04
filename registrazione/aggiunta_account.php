<?php

    include("../connessione_db.inc");

    session_start();

    if($_SESSION["codice_conferma"]==$_POST["codice_inserito"] && $_POST["codice_inserito"] != ""){

        $email = $_SESSION['email'];
        $password = $_SESSION["password"];
        $hashed_password = hash('sha256',$password);
        $nome = $_SESSION["nome"];
        $cognome = $_SESSION["cognome"];
        $eta = $_SESSION["eta"];
        $corso = $_SESSION["corso"];

        //Stato account 1 = account attivo

        //TO DO: sanitizzazione input
        $query = "INSERT INTO `utente`(`email`, `password`, `nome`, `cognome`, `eta`, `corso`, `stato_account`) 
        VALUES ('$email','$hashed_password','$nome','$cognome',$eta,'$corso',1)";

        echo "$query";

        $conn->query($query);

        unset($_SESSION['email']);
        unset($_SESSION['password']);
        unset($_SESSION['nome']);
        unset($_SESSION['cognome']);
        unset($_SESSION['eta']);
        unset($_SESSION['corso']);
        unset($_SESSION['codice_conferma']);

        header('Location: ../index.php');
    }else{
        header("Location: form_codice_conferma.php?err_msg=Codice sbagliato!");
    }

?>