<?php

if(session_status()==PHP_SESSION_NONE){
  session_start();
}
include("../check_login.inc");
include("../connessione_db.inc");

$password = $conn ->real_escape_string($_POST['password']);
$nome = $conn ->real_escape_string($_POST['nome']);
$cognome = $conn ->real_escape_string($_POST['cognome']);
$eta = $conn ->real_escape_string($_POST['eta']);
$corso = $conn ->real_escape_string($_POST['corso']);

$uppercase = preg_match('@[A-Z]@', $password);
$lowercase = preg_match('@[a-z]@', $password);
$number    = preg_match('@[0-9]@', $password);
$specialChars = preg_match('@[^\w]@', $password);

if(!$uppercase || !$lowercase || !$number || !$specialChars || strlen($password) < 8) {
    $msg = "La password non è abbastanza forte";
    header('Location: form_modifica_account.php?msg='.$msg);
    exit;
}

$email = $_SESSION['email_utente'];
$hashed_password = hash('sha256',$password);

$sql = "UPDATE utente SET password='$hashed_password', nome='$nome', cognome='$cognome', eta='$eta', corso='$corso' WHERE email='$email';";

$conn->query($sql);

$_SESSION["nome_utente"] = $nome;
$_SESSION["cognome_utente"] = $cognome;

header("Location: ../home.php");

?>