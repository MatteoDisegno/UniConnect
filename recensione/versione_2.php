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

/* ---------- 2. ELENCO DELLE RECENSIONI ----------
   ATTENZIONE: nome tabella/colonne da adattare al tuo database.
   Qui si assume una tabella "recensioni" con una colonna "id"
   e il testo in "recensione". */
$recensioni = $conn->execute_query("SELECT * FROM recensione ORDER BY id_recensione DESC");
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recensioni - UniConnect</title>
    <link rel ="stylesheet" href = "style_recensione.css">
</head>
<body>
<header>
    <a class="logo" href="../home.php">UniConnect</a>
    <nav>
        <a class="pill account" href="account.php">Account</a>
        <a class="pill logout" href="logout.php">Logout</a>
    </nav>
</header>

<main>
    <section class="hero">
        <h1>Recensioni</h1>
        <p>Scopri cosa pensano gli altri studenti di UniConnect.</p>
    </section>

    <!-- 1. ISTOGRAMMA -->
    <section class="card">
        <h2><span class="icona">★</span> Valutazioni (<?= $totale ?> voti)</h2>
        <div class="sommario">
            <div><div class="media"><?= number_format($media, 1, ',', '') ?></div><small>media su 5</small></div>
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
    <section class="card">
        <div class="testa">
            <h2>Recensioni inviate</h2>
            <a class="btn" href="lascia_recensione.php">Scrivi una recensione</a>
        </div>
        <?php if ($recensioni && $recensioni->num_rows > 0): ?>
            <?php while ($r = $recensioni->fetch_assoc()): ?>
                <div class="recensione">
                    <p><?= nl2br(htmlspecialchars($r['recensione'])) ?></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="vuoto">Nessuna recensione ancora.</div>
        <?php endif; ?>
    </section>
</main>

</body>
</html>