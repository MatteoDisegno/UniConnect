<?php

if(session_status()==PHP_SESSION_NONE){
  session_start();
}
include("../check_login.inc");
include("../connessione_db.inc");

$email = $_SESSION['email_utente'];

$password_attuale =  $conn ->real_escape_string($_POST['password_attuale']);
$hashed_password_attuale = hash('sha256',$password_attuale);

$sql = "SELECT * FROM utente WHERE email= ?";
$result = $conn->execute_query($sql,[$email]);
$row = $result->fetch_assoc();

$pw = $row['password'];

if(strcmp($hashed_password_attuale, $pw) != 0){
    $msg = "Password errata";
    header('Location: form_cambio_password.php?msg_err='.$msg);
    exit;
}

$password = $conn ->real_escape_string($_POST['password']);
$password_ripetuta = $conn ->real_escape_string($_POST['password_ripetuta']);



$uppercase = preg_match('@[A-Z]@', $password);
$lowercase = preg_match('@[a-z]@', $password);
$number    = preg_match('@[0-9]@', $password);
$specialChars = preg_match('@[^\w]|_@', $password);

if(!$uppercase || !$lowercase || !$number || !$specialChars || strlen($password) < 8) {
    $msg = "La password non è abbastanza forte";
    header('Location: form_cambio_password.php?msg_pw='.$msg);
    exit;
}

if(strcmp($password,$password_ripetuta) != 0){
    $msg = "Errore nella conferma password";
    header('Location: form_cambio_password.php?msg_conf='.$msg);
    exit;
}



$hashed_password = hash('sha256',$password);

$sql = "UPDATE utente SET password=? WHERE email=?";

$conn->execute_query($sql,[$hashed_password,$email]);


header("Location: visualizzazione_account.php");

?>