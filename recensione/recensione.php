<?php
    if(session_status()==PHP_SESSION_NONE){
      session_start();
    }
    include("../check_login.inc");

?>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lascia una recensione</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6">
                <div class="card rounded-5">
                    <div class="card-header bg-primary text-white">
                        Feedback
                    </div>
                    <div class="card-body">
                        <form action="invio_recensione.php" method="post">
                            <div class="form-group">
                                <label for="recensione">Raccontaci la tua esperienza con il nostro sito!</label>
                                <textarea maxlength="750" class="form-control" name="recensione" id="recensione" rows="3"></textarea>
                                <small id="cont" class="text-muted">0/750</small>
                            </div>
                            <br>
                            <input type="submit" name="submit" value="Invia" class="btn btn-primary btn-block">
                        </form>
                    </div>
                    <div align="center" class="card-footer">
                        <a class="btn btn-secondary" style="font-size:15px;" href="visualizzazione_recensione.php" role="button">Torna indietro</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
 <script>
    const textarea = document.getElementById("recensione");
    const cont = document.getElementById("cont");
    const max = textarea.maxLength;

    textarea.addEventListener("input", function () {
        cont.textContent = textarea.value.length + "/" + max;
    });
 </script>    
</body>
</html>