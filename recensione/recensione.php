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
    <title>Feedback</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6">
                <div class="card rounded-5">
                    <div class="card-header bg-primary text-white">
                        Lascia una Recensione
                    </div>
                    <div class="card-body">
                        <form action="invio_recensione.php" method="post">
                            <div class="form-group">
                                <label for="recensione">Raccontaci la tua esperienza con il nostro sito!</label>
                                <textarea class="form-control" name="recensione" id="improvement" rows="3"></textarea>
                            </div>
                            <br>
                            <input type="submit" name="submit" value="Invia" class="btn btn-primary btn-block">
                        </form>
                    </div>
                    <div align="center" class="card-footer">
                        <a class="btn btn-secondary" style="font-size:15px;" href="../home.php" role="button">Torna indietro</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>