<?php
    if(session_status()==PHP_SESSION_NONE){
      session_start();
    }
    include("../check_login.inc");
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lascia una recensione</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style_recensione.css">
    <style>
        :root {
            --viola: #6d28d9;
            --viola-chiaro: #f3e8ff;
            --azzurro: #0ea5e9;
            --sfondo: #f4f6fb;
            --altezza-navbar: 76px;
            --margine-navbar: 2.5rem;
        }
        body { background-color: var(--sfondo); font-size: 1rem; padding-top: var(--altezza-navbar); }
        .app-container { max-width: 1200px; }

        /* ===== BARRA DI NAVIGAZIONE ===== */
        .app-navbar { min-height: var(--altezza-navbar); padding: 0; background-color: rgba(255,255,255,.92);
                      backdrop-filter: blur(8px); box-shadow: 0 2px 12px rgba(15,23,42,.08); }
        .app-navbar > .container-fluid { padding-left: 1.25rem; padding-right: 1.25rem; }
        .app-navbar::after { content: ""; position: absolute; left: 0; right: 0; bottom: 0; height: 3px;
                             background: linear-gradient(90deg, var(--viola), var(--azzurro)); }
        .navbar-logo { height: 48px; width: auto; }
        .btn-logout { display: inline-flex; align-items: center; gap: .5rem; padding: .55rem 1.25rem; border: none;
                      border-radius: 50rem; font-weight: 500; background-color: #fee2e2; color: #b91c1c;
                      transition: background-color .2s ease, color .2s ease; }
        .btn-logout:hover { background-color: #dc2626; color: #fff; }
        .app-navbar .nav-link-account { display: inline-flex; align-items: center; gap: .5rem; padding: .55rem 1.25rem;
                      border-radius: 50rem; font-weight: 500; color: var(--viola); background-color: var(--viola-chiaro);
                      transition: background-color .2s ease, color .2s ease; }
        .app-navbar .nav-link-account:hover { background-color: var(--viola); color: #fff; }

        /* ===== BOX DI BENVENUTO ===== */
        .hero { background: linear-gradient(135deg, var(--viola), var(--azzurro)); color: #fff; border-radius: 1.25rem; }

        /* ===== FORM RECENSIONE ===== */
        .box { background:#fff; border-radius:20px; box-shadow:0 4px 16px rgba(30,27,58,.07); padding:30px; margin-bottom:30px; }
        .box label { font-weight:600; margin-bottom:10px; display:block; }
        .campo { width:100%; border:1px solid #d9dcea; border-radius:14px; padding:14px; font:inherit; resize:vertical; background:#fff; }
        .campo:focus { outline:2px solid var(--viola); border-color:transparent; }
        #cont { color:#6b7280; font-size:.85rem; }
        .bottoni { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-top:20px; }
        .btn-indietro, .btn-invia { display:inline-block; border:0; border-radius:50rem; padding:.6rem 1.4rem; font:inherit; font-weight:500; text-decoration:none; cursor:pointer; }
        .btn-indietro { background-color:var(--viola-chiaro); color:var(--viola); transition:background-color .2s ease, color .2s ease; }
        .btn-indietro:hover { background-color:var(--viola); color:#fff; }
        .btn-invia { background:linear-gradient(90deg,var(--viola),var(--azzurro)); color:#fff; }
        .btn-invia:hover { opacity:.9; }
    </style>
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
            <p class="mb-0">La tua opinione ci aiuta a migliorare UniConnect.</p>
        </section>

        <section class="box">
            <form action="invio_recensione.php" method="post">
                <label for="recensione">Raccontaci la tua esperienza con il nostro sito!</label>
                <textarea maxlength="750" class="campo" name="recensione" id="recensione" rows="6"></textarea>
                <small id="cont">0/750</small>
                <div class="bottoni">
                    <a class="btn-indietro" href="visualizzazione_recensione.php">Torna indietro</a>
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