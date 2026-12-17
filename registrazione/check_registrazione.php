<?php

    session_start();
    
    include("../connessione_db.inc");

    $email = $_POST["email"];
    $password = $_POST["password"];
    $eta = $_POST["eta"];

    $dominio = "@studenti.poliba.it";

    
    $sql = "SELECT * FROM utente WHERE email=?";
    $result = $conn->execute_query($sql,[$email]);

    if($result->num_rows >0){
        //EMAIL GIA ESISTENTE NEL DB
        $msg = urlencode("Indirizzo email già in uso, cambia indirizzo o torna indietro e procedi con il login!");
        header("Location: form_registrazione.php?err_msg=" . $msg);
        exit;
    }else{
        
      //CONTROLLO DOMINIO
       /* $dominio_email = strstr($email, '@'); 
       if(strcmp($dominio,$dominio_email) != 0){
         $msg = "Indirizzo mail non valido!";
         header('Location: form_registrazione.php?msg_dom='.$msg);
         exit;
       } */

       //CONTROLLO ETA'
       if($eta <= 0) {
         $msg = "Inserire età valida!";
         header('Location: form_registrazione.php?msg_eta='.$msg);
         exit;
       }

        $uppercase = preg_match('@[A-Z]@', $password);
        $lowercase = preg_match('@[a-z]@', $password);
        $number    = preg_match('@[0-9]@', $password);
        $specialChars = preg_match('@[^\w]|_@', $password);

        if(!$uppercase || !$lowercase || !$number || !$specialChars || strlen($password) < 8) {
            $msg = "La password non è abbastanza forte!";
            header('Location: form_registrazione.php?msg='.$msg);
            exit;
        }
        $_SESSION["email_reg"] = $email;
        $_SESSION["password_reg"] = $_POST["password"];
        $_SESSION["nome_reg"] = $_POST["nome"];
        $_SESSION["cognome_reg"] = $_POST["cognome"];
        $_SESSION["eta_reg"] = $_POST["eta"];
        $_SESSION["corso_reg"] = $_POST["corso"];
        header('Location: invio_mail_verifica.php');
    }
?>