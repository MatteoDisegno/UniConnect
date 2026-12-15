<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include("../check_login.inc");
include("../connessione_db.inc");

// Conta quanti voti ci sono per ogni valutazione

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

$max = max($dati);        // la barra più lunga = 100%
$totale = array_sum($dati);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Statistiche</title>
    <style>
        .grafico { width: 500px; font-family: sans-serif; }
        .riga { display: flex; align-items: center; margin-bottom: 8px; }
        .etichetta { width: 80px; }
        .barra-contenitore { flex: 1; background: #eee; }
        .barra {
            background: #4a90d9;
            color: white;
            padding: 4px 6px;
            text-align: right;
            box-sizing: border-box;
            min-width: 24px;
        }
    </style>
</head>
<body>
    <h2>Valutazioni (<?= $totale ?> voti)</h2>
    <div class="grafico">
        <?php foreach ($dati as $stelle => $conteggio): ?>
            <?php $percentuale = $max > 0 ? ($conteggio / $max) * 100 : 0; ?>
            <div class="riga">
                <div class="etichetta"><?= $stelle ?> ★</div>
                <div class="barra-contenitore">
                    <div class="barra" style="width: <?= $percentuale ?>%;">
                        <?= $conteggio ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>