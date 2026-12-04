<?php

    session_start();

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;

    require 'Exception.php';
    require 'PHPMailer.php';
    require 'SMTP.php';

    function inviomail($email, $oggetto, $messaggio){

        if(filter_var($email,FILTER_VALIDATE_EMAIL)){

        //TO DO: non mettere su github la password della mail magari
        // Non è la vera password della mail è una che si crea appositamente per altre
        // applicazioni come la nostra.

            //invia la mail
            $mail = new PHPMailer();
            $mail->CharSet ='UTF-8'; //Per visualizzare nel testo della mail i caratteri accentati
            $mail->IsSMTP(); // Utilizzo della classe SMTP al posto del comando php mail()
            $mail->SMTPAuth = true; // Autenticazione SMTP
            $mail->Host = "smtp.gmail.com";
            $mail->Port = 587;
            $mail->SMTPDebug  = 3;
            $mail->SMTPSecure = 'tls';
            $mail->Username = "uniconnect.assistance@gmail.com"; // Nome utente SMTP autenticato
            $mail->Password = "ofidakclzuposmgq"; // Password account email con SMTP autenticato
            $mail->Priority    = 1; // Highest priority - Email priority (1 = High, 3 = Normal, 5 = low)
            $mail->From     = "uniconnect.assistance@gmail.com";
            $mail->FromName = "UniConnect";
            $mail->AddAddress($email);
            $mail->IsHTML(true);
            $mail->Subject  =  $oggetto;
            $mail->Body     =  $messaggio;
            $mail->AltBody  =  "";
            //$mail->AddAttachment($_FILES['up_file']['tmp_name'],$_FILES["up_file"]['name']); 
            if(!$mail->Send()){
                    echo "errore nell'invio della mail: ".$mail->ErrorInfo;
                    return false;
            }else{
                    echo "Tutto a posto";
                    return true;
            }
        }else{
            echo "Mail non formattata correttamente";
            return false;
        }
    }  

    //COMPOSIZIONE EMAIL CON CODICE DI CONFERMA

    $dest = $_SESSION["email_reg"];
    $oggetto_mail = "Codice registrazione UniConnect";
       
    $n1 = rand(0,9);
    $n2 = rand(0,9);
    $n3 = rand(0,9);
    $n4 = rand(0,9);
    $n5 = rand(0,9);
    $n6 = rand(0,9);
    $codice = $n1.$n2.$n3.$n4.$n5.$n6;
    $_SESSION['codice_conferma'] = $codice;

    $messaggio_mail = "Il codice di conferma è: ".$codice;

    if(inviomail($dest,$oggetto_mail,$messaggio_mail)){
        header("Location: form_codice_conferma.php");
    }else{
        echo "Qualcosa è andato storto";
    }
?>

