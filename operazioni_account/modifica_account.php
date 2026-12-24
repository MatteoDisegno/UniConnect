<?php

if(session_status()==PHP_SESSION_NONE){
  session_start();
}
include("../check_login.inc");
include("../connessione_db.inc");

$nome = trim($_POST['nome']);
$cognome = trim($_POST['cognome']);
$eta = (int)$_POST['eta'];
$corso = trim($_POST['corso']);


$email = $_SESSION['email_utente'];

if($eta <= 0) {
    $msg = "Inserire età valida!";
    header('Location: form_modifica_account.php?msg='.$msg);
    exit;
}

$sql = "UPDATE utente SET nome=?, cognome=?, eta=?, corso=? WHERE email=?";

$conn->execute_query($sql,[$nome,$cognome,$eta,$corso,$email]);

$_SESSION["nome_utente"] = $nome;
$_SESSION["cognome_utente"] = $cognome;

header("Location: visualizzazione_account.php");

?>