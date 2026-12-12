<?php
    if(session_status()==PHP_SESSION_NONE){
      session_start();
    }
    include("../check_login.inc");
?>
<html>
    <head>
        <title>Cancella Account</title>
          <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">  
          <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <style>
            button{width:65%;height:90%;}
            h1{font-size:40px; font-family:"Arial Narrow" ;letter-spacing: 4px;}
            h2{font-size:40px; font-family:"Arial Narrow" ;letter-spacing: 4px;}
            a:link{width:65%;height:90%;color:white;font-size:40px;font-family:"Arial Narrow"; padding: 20px 0; letter-spacing: 3px;}
            a:hover{color:white;font-size:50px;font-family:"Arial Narrow"; padding: 10px; letter-spacing: 3px;}
        </style>
    </head>
    <body>
        <h1 align=center>Vuoi davvero cancellare l'account?</h1>
        <br>
        <table class="table" align = center width = "80%" height = "20%">
        <thead>
            <tbody>
                <tr>
                    <td align = center width = "50%"> 
                        <a class="btn btn-primary" role="button" href="eliminazione_account.php">Cancella l'account</a>
                    </td>
                    <td align = center width = "50%"> 
                        <a class="btn btn-primary" role="button" href="visualizzazione_account.php">Annulla</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </body>
</html>