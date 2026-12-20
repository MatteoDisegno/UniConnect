<?php
    if(session_status()==PHP_SESSION_NONE){
      session_start();
    }
    
    //Se il login non è stato fatto ti butta in index.php

    if(!isset($_SESSION["login_check"]) || $_SESSION["login_check"] == false){
        Header("Location: index.php");
    }
?>