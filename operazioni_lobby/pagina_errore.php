<?php
    include("../check_login.inc");
    if(isset($_GET["err_msg_code"])){
        $codice = $_GET["err_msg_code"];
    }else{
        header("Location: ../home.php");
        exit();
    }
?>
<html>
    <head>
        <title>Avviso errore</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous" /> 
    </head>
    <body>
        <?php
            switch($codice){
            case 1:
                $contenuto = "Tentativo illegale di inserzione di un messaggio ad una Lobby a cui non partecipi";
                break;
            case 2:
                $contenuto = "Tentativo illegale di visualizzazione degli utenti di una Lobby a cui non partecipi";
                break;
            case 3:
                $contenuto = "Tentativo illegale di visualizzazione della chat di una Lobby a cui non partecipi";
                break;
            case 4:
                $contenuto = "Tentativo illegale di inserimento di questionario ad una lobby a cui non partecipi oppure non è scaduta";
                break;
            case 5:
                $contenuto = "Tentativo illegale di inserimento di un valore non consentito nel questionario";
                break;
            case 6:
                $contenuto = "Tentativo illegale di valutare una Lobby già valutata";
                break;
            case 7:
                $contenuto = "Tentativo illegale di inserzione di un messaggio in una Lobby scaduta";
                break;
            default:
                $contenuto = "Qualcosa è andato storto!";
            }
            $messaggio = "
            <div class='alert alert-danger mt-3 text-center d-flex align-items-center justify-content-center' role='alert' style='width: fit-content; max-width: 90%;'>
            <i class='bi bi-exclamation-triangle-fill me-2'></i>$contenuto
            </div>
            ";
            echo $messaggio;
        ?>
        <a class="btn btn-warning" align="center" href="../home.php">Torna all home</a>
    </body>
</html>