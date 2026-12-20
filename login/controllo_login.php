<?php
    session_start();

    include("../connessione_db.inc");   

    $email = $_POST['email'];
    $password_inserita = $_POST['password'];

    $sql = "SELECT * FROM utente WHERE email=?";

    $result = $conn->execute_query($sql,[$email]);

    if($result->num_rows >0){
        //ESISTE UN ACCOUNT CON LA MAIL INSERITA
        $row = mysqli_fetch_array($result);
        $hash_inserito = hash("sha256",$password_inserita);
        $hash_password_vera = $row["password"];
        if($hash_inserito==$hash_password_vera){
            //L'HASH DELLE PASSWORD CORRISPONDONO
            $_SESSION["login_check"]=true;
            $_SESSION["email_utente"] = $email;
            $_SESSION["nome_utente"] = $row["nome"];
            $_SESSION["cognome_utente"] = $row["cognome"];
            header("Location: ../home.php");
        }else{
            //L'HASH DELLE PASSWORD NON CORRISPONDE
            $msg = urlencode("Email o password errati!");
            header("Location: login_form.php?err_msg=".$msg);
        }
    }else{
        //NON ESISTE UN ACCOUNT CON LA MAIL INSERITA
        $msg = urlencode("Email o password errati!");
        header("Location: login_form.php?err_msg=".$msg);
    }
?>