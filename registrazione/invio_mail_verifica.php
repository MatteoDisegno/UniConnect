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
            $mail->SMTPDebug  = 2;
            $mail->Debugoutput = 'error_log';
            $mail->SMTPSecure = 'tls';
            $mail->Username = "uniconnect.assistance@gmail.com"; // Nome utente SMTP autenticato
            $mail->Password = "ofidakclzuposmgq"; // Password account email con SMTP autenticato
            $mail->Priority    = 1; // Highest priority - Email priority (1 = High, 3 = Normal, 5 = low)
            $mail->From     = "uniconnect.assistance@gmail.com";
            $mail->FromName = "UniConnect";
            $mail->AddAddress($email);
            $mail->AddEmbeddedImage(__DIR__ . '/../logo.png', 'logo'); //Per permettere l'inserimento del logo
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

    $messaggio_mail = "
    <table role='presentation' width='100%' cellpadding='0' cellspacing='0' style='background:#f4f6fb; font-family:Arial,sans-serif;'>
      <tr><td align='center' style='padding:24px 12px;'>
        <table role='presentation' width='100%' cellpadding='0' cellspacing='0' style='max-width:480px; background:#ffffff; border-radius:16px; overflow:hidden;'>
        <tr><td align='center' style='padding:24px; background:#ffffff; border-bottom:4px solid #6d28d9;'>
        <img src='cid:logo' alt='UniConnect' width='300' style='max-width:100%; height:auto;'>
        </td></tr>
          <tr><td align='center' style='padding:32px 24px; color:#334155; font-size:16px; line-height:1.5;'>
            <h2 style='margin:0 0 8px; color:#0f172a;'>Conferma il tuo account</h2>
            <p style='margin:0 0 24px;'>Inserisci questo codice per completare la registrazione:</p>
            <div style='display:inline-block; background:#f3e8ff; color:#6d28d9; border-radius:12px; padding:14px 28px; font-size:32px; font-weight:bold; letter-spacing:8px;'>$codice</div>
            <p style='margin:24px 0 0; font-size:13px; color:#64748b;'>Se non hai richiesto tu la registrazione, ignora questa mail.</p>
          </td></tr>
        </table>
      </td></tr>
    </table>";

    if(inviomail($dest,$oggetto_mail,$messaggio_mail)){
        header("Location: form_codice_conferma.php");
    }else{
        echo "Qualcosa è andato storto";
    }
?>

