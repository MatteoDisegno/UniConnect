<!DOCTYPE html>
<html lang='it'>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>UniConnect Home</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="stile_index.css?v=2">
    </head>
    <body>
        <!-- Barra superiore: logo a sinistra, pulsanti a destra (menu a tendina su schermi piccoli) -->
        <nav class="navbar navbar-expand-lg app-navbar">
            <div class="container-fluid">
                <a class="navbar-brand m-0" href="index.php">
                    <img src="logo.png" alt="UniConnect" class="navbar-logo">
                </a>

                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipale" aria-controls="menuPrincipale" aria-expanded="false" aria-label="Apri il menu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="menuPrincipale">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                        <li class="nav-item">
                            <a class="nav-link-sezione text-decoration-none" href="#come-funziona">Come funziona</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn-registrati text-decoration-none" href="registrazione/form_registrazione.php">
                                <i class="bi bi-person-plus me-2"></i>Registrati
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn-accedi text-decoration-none" href="login/login_form.php">
                                <i class="bi bi-box-arrow-in-right"></i>Accedi
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Presentazione -->
        <header class="hero-index">
            <div class="container app-container">
                <div class="row align-items-center g-4">

                    <div class="col-lg-6 text-center text-lg-start" >
                        <h1 class="titolo-hero"> Benvenuti su<br>
                                <span class="testo-gradiente">Un<span class="i-cappello">&#305;<i class="bi bi-mortarboard-fill cappello-i"></i></span>Connect</span>
                        </h1>
                        <p class="sottotitolo-hero mx-auto mx-lg-0">
                            Crea o unisciti ad una Lobby per studiare, pranzare o stare in compagnia.
                            Incontra altri studenti, chatta con il gruppo e raccontaci la tua esperienza.
                        </p>

                        <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3">
                            <a class="btn-hero-principale text-decoration-none" href="login/login_form.php">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Accedi
                            </a>
                            <a class="btn-hero-secondario text-decoration-none" href="registrazione/form_registrazione.php">
                                <i class="bi bi-person-plus me-2"></i>Registrati
                            </a>
                        </div>
                    </div>

                    <!-- Esempio di Lobby -->
                    <div class="col-lg-6">
                        <div class="anteprima-wrapper">
                            <div class="anteprima-lobby">
                                <div class="anteprima-testata d-flex justify-content-between align-items-center">
                                    <span class="fw-bold">Progetto Ing. del Software</span>
                                    <span class="badge rounded-pill badge-categoria">Gruppo di lavoro</span>
                                </div>
                                <ul class="lobby-info p-3 mb-0">
                                    <li><i class="bi bi-people-fill"></i>Partecipanti: 3/5 </li>
                                    <li><i class="bi bi-geo-alt-fill"></i>Politecnico di Bari</li>
                                    <li><i class="bi bi-calendar-event-fill"></i>11/01/2027</li>
                                    <li><i class="bi bi-clock-fill"></i>Dalle 9:00 alle 12:00</li>
                                </ul>
                                <div class="anteprima-stelle">
                                    <span class="small text-muted">La tua valutazione</span>
                                    <span class="stelle-esempio">
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill vuota"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="anteprima-chat">
                                <i class="bi bi-chat-dots-fill me-2"></i>Nuovo messaggio nella chat
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </header>

        <!-- Come funziona -->
        <section id="come-funziona" class="sezione-funzioni">
            <div class="container app-container">

                <div class="text-center mb-5">
                    <h2 class="fw-bold mb-2">Come funziona</h2>
                    <p class="text-muted mb-0">Entra a far parte della community degli studenti universitari in tre semplici passi: </p>
                </div>

                <div class="row g-4">

                    <div class="col-12 col-md-4">
                        <div class="card card-funzione h-100 text-center p-4">
                            <div class="icon-circle mx-auto mb-3"><i class="bi bi-plus-circle"></i></div>
                            <h5 class="fw-semibold">Crea o scegli una Lobby</h5>
                            <p class="text-muted mb-0">Organizza un nuovo incontro oppure iscriviti a una delle lobby già disponibili.</p>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="card card-funzione h-100 text-center p-4">
                            <div class="icon-circle mx-auto mb-3"><i class="bi bi-chat-dots"></i></div>
                            <h5 class="fw-semibold">Partecipa e chatta</h5>
                            <p class="text-muted mb-0">Scopri chi partecipa e parla con il gruppo nella chat della lobby.</p>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="card card-funzione h-100 text-center p-4">
                            <div class="icon-circle mx-auto mb-3"><i class="bi bi-star"></i></div>
                            <h5 class="fw-semibold">Valuta l'esperienza</h5>
                            <p class="text-muted mb-0">A fine lobby lascia da 1 a 5 stelle o scrivi una recensione.</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Piè di pagina -->
        <footer class="footer-index text-center">
            <p class="mb-0">Sviluppato da Matteo Disegno, Chiara Lippolis, Michele Lorusso</p>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>