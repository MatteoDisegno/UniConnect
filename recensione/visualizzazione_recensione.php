<?php
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    include("../check_login.inc");
    include("../connessione_db.inc");

    /* ---------- 1. ISTOGRAMMA DELLE VALUTAZIONI ---------- */
    $sql = "SELECT valutazione, COUNT(*) AS totale
            FROM questionario
            GROUP BY valutazione";
    $result = $conn->execute_query($sql);

    // [valutazione => totale], ad esempio [5 => 4, 4 => 3, 1 => 1]
    $conteggi = [];
    while ($riga = $result->fetch_assoc()) {
        $conteggi[$riga['valutazione']] = $riga['totale'];
    }

    // Tutte le stelle da 5 a 1, anche quelle senza voti (valore 0)
    $dati = [];
    for ($stelle = 5; $stelle >= 1; $stelle--) {
        $dati[$stelle] = $conteggi[$stelle] ?? 0;
    }

    $max = max($dati);            // la barra più lunga = 100%
    $totale = array_sum($dati);
    $somma = 0;
    foreach ($dati as $s => $c) { $somma += $s * $c; }
    $media = $totale > 0 ? $somma / $totale : 0;

    $query = "SELECT * FROM recensione ORDER BY data_recensione DESC, ora_recensione DESC";
    $recensioni = $conn->query($query);

    // Trasforma data e ora del database in "d/m/Y" e "H:i"
    function formattaDataOra($data, $ora) {
        $d = new DateTime($data);
        $o = new DateTime($ora);
        return $d->format("d/m/Y") . " · " . $o->format("H:i");
    }

?>
<!DOCTYPE html>
<html lang='it'>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Recensioni</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="stile_visualizzazione_recensione.css?v=2">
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
            <section class="hero p-4 mb-3 d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h1 class="h2 fw-bold mb-1">Recensioni</h1>
                    <p class="mb-0">Scopri cosa pensano gli altri studenti di UniConnect!</p>
                </div>
                <a class="btn-home-outline" href="../home.php">
                    <i class="bi bi-house-door-fill"></i> Torna alla Home
                </a>
            </section>

            <!-- 1. ISTOGRAMMA -->
            <section class="box">
                <h2><span class="icona">★</span> Valutazioni esperienza Lobby (<?= $totale ?> voti)</h2>
                <div class="sommario">
                    <div class="media"><?= number_format($media, 1, ',', '') ?></div>
                    <small>media su 5</small>
                </div>
                <?php foreach ($dati as $stelle => $conteggio): ?>
                    <?php $percentuale = $max > 0 ? ($conteggio / $max) * 100 : 0; ?>
                    <div class="riga">
                        <div class="etichetta"><?= $stelle ?> <span>★</span></div>
                        <div class="barra-contenitore">
                            <div class="barra" style="width: <?= $percentuale ?>%;"><?= $conteggio ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </section>

            <!-- 2. ELENCO RECENSIONI (anonime) -->
            <section class="box">
                <div class="testa">
                    <h2>Recensioni sulla piattaforma</h2>
                    <a class="btn-recensione" href="recensione.php">Scrivi una recensione</a>
                </div>
                <?php if ($recensioni && $recensioni->num_rows > 0): ?>
                    <?php while ($r = $recensioni->fetch_assoc()): ?>
                        <div class="recensione">
                            <small class="quando"><?= formattaDataOra($r['data_recensione'], $r['ora_recensione']) ?></small>
                            <p><?= nl2br(htmlspecialchars($r['recensione'])) ?></p>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="vuoto">Nessuna recensione ancora.</div>
                <?php endif; ?>
            </section>
        </main>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>