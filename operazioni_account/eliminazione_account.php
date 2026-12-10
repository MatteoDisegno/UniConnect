<?php

if(session_status()==PHP_SESSION_NONE){
    session_start();
}
include("../check_login.inc");

include("../connessione_db.inc");

$email = $_SESSION['email_utente'];

$sql = "DELETE FROM utente WHERE email='$email'";
$conn->query($sql);

$_SESSION = [];

header("Location: ../home.php?msg='Account Eliminato con successo'");

?>