<?php
    if(session_status()==PHP_SESSION_NONE){
      session_start();
    }
    include("../check_login.inc");

    include("../connessione_db.inc");

?>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recensioni</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">

    <div class="container py-5">

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <h1 class="h2 mb-0">
                <i class="bi bi-chat-square-text me-2"></i>Elenco delle Recensioni
            </h1>
            <div class="d-flex gap-2">
                <a href="../home.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Torna indietro
                </a>
                <a href="recensione.php" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>Invia una recensione
                </a>
            </div>
        </div>

        <?php

        $query = "SELECT * FROM recensione ORDER BY data_recensione DESC, ora_recensione DESC";
        $result = $conn->query($query);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) { 

            $data = new DateTime($row['data_recensione']);
            $data_recensione = $data->format("d/m/Y");

            $ora = new DateTime($row['ora_recensione']);
            $ora_recensione = $ora->format("H:i");

            ?>

            <div class="card mb-3 shadow-sm">
                <div class="card-header bg-white text-muted small">
                    <i class="bi bi-calendar-event me-1"></i><?php echo $data_recensione; ?>
                    <i class="bi bi-clock ms-3 me-1"></i><?php echo $ora_recensione; ?>
                </div>
                <div class="card-body">
                    <!-- n12br() serve per permettere di andare a capo, da \n a <br> -->
                    <p class="card-text"><?php echo nl2br(htmlspecialchars($row['recensione'])); ?></p>
                </div>
            </div>

        <?php    }
        } else {
            echo '<div class="alert alert-info">Non è presente alcuna recensione!</div>';
        }

        $result->close();
        ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
</body>
</html>