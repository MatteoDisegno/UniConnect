<?php
    include("../check_login.inc");
    include("../connessione_db.inc");

    if(!isset($_POST['id_lobby_scelta'])){
        header("Location: visualizza_lobby_partecipate.php");
        exit();
    }

    /*
    Bisogna rifare tutti i controlli se la lobby selezionata è idonea
    Oppure se l'utente ha raggiunto il limite o stanno questionari di fare
    magari li aggiungo quando siamo arrivati ai questionari
    */
    $id_lobby_scelta = $_POST["id_lobby_scelta"];
    $email_utente = $_SESSION['email_utente'];

    $sql = "
        DELETE FROM `partecipazioni`
        WHERE email='$email_utente' AND id_lobby='$id_lobby_scelta';
    ";

    $conn->query($sql);

    header("Location: visualizza_lobby_partecipate.php");
?>