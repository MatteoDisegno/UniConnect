<?php
    include("../connessione_db.inc");

    $email = $conn->mysqli_real_escape_string($_POST["email"]);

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
        $_SESSION["password"] = $conn->mysqli_real_escape_string($_POST["password"]);
        $_SESSION["nome"] = $conn->mysqli_real_escape_string($_POST["nome"]);
        $_SESSION["cognome"] = $conn->mysqli_real_escape_string($_POST["cognome"]);
        $_SESSION["eta"] = $conn->mysqli_real_escape_string($_POST["eta"]);
        $_SESSION["corso"] = $conn->mysqli_real_escape_string($_POST["corso"]);
        header('Location: invio_mail_verifica.php');
    }
?>