<?php
    if(session_status()==PHP_SESSION_NONE){
      session_start();
    }
    include("../check_login.inc");
?>
<!DOCTYPE html>
<html lang='it'>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Lascia una recensione</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="stile_recensione.css?v=2">
    </head>
    <body>
        <nav class="navbar navbar-expand-lg fixed-top app-navbar">
            <div class="container-fluid">

                <a class="navbar-brand m-0" href="../home.php">
                    <img src="../logo.png" alt="UniConnect" class="navbar-logo">
                </a>

                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipale" aria-controls="menuPrincipale" aria-expanded="false" aria-label="Apri il menu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="menuPrincipale">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                        <li class="nav-item">
                            <a class="nav-link-account text-decoration-none" href="../operazioni_account/visualizzazione_account.php">
                                <i class="bi bi-person-circle fs-5"></i>Account
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn-logout text-decoration-none" href="../logout.php">
                                <i class="bi bi-box-arrow-right"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>

            </div>
        </nav>

        <main class="container app-container pt-4 pb-4">
            <section class="hero p-4 mb-4">
                <h1 class="h2 fw-bold mb-1">Lascia una recensione</h1>
                <p class="mb-0">La tua opinione ci aiuta a migliorare UniConnect</p>
            </section>

            <section class="box">
                <form action="invio_recensione.php" method="post">
                    <label for="recensione" class="d-flex align-items-center gap-2">
                        <i class="bi bi-stars fs-5" style="color: #6d28d9;"></i>
                        <h6 class="mb-0">Raccontaci la tua esperienza con il nostro sito!</h6>
                    </label>
                    <textarea maxlength="750" class="campo" name="recensione" id="recensione" rows="6" style="font-size: 0.9rem;" placeholder="Cosa ti è piaciuto di più? Cosa potremmo migliorare...?"></textarea>
                    <small id="cont">0/750</small>
                    <div class="bottoni">
                        <a class="btn-indietro" href="visualizzazione_recensione.php"><i class="bi bi-arrow-left me-2"></i>Torna indietro</a>
                        <input type="submit" name="submit" value="Invia" class="btn-invia">
                    </div>
                </form>
            </section>
        </main>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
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