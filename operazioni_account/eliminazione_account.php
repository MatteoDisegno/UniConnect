<?php

if(session_status()==PHP_SESSION_NONE){
    session_start();
}
include("../check_login.inc");

include("../connessione_db.inc");

$email = $_SESSION['email_utente'];

$sql = "DELETE FROM utente WHERE email= ? ";
$conn->execute_query($sql,[$email]);

$_SESSION = [];
//session_destroy();

header("Location: ../home.php?msg='Account Eliminato con successo'");

?>