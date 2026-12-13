<?php
    include("../check_login.inc");
    include("../connessione_db.inc");
    include("funzioni_controlli.php");

    $email = $_SESSION['email_utente'];

    $sql = "
        SELECT id_lobby,titolo,descrizione,categoria,capienza,luogo,data,ora_inizio,ora_fine
        FROM lobby 
        WHERE 
        id_lobby NOT IN (
        SELECT lobby.id_lobby
        FROM lobby LEFT JOIN partecipazioni ON lobby.id_lobby=partecipazioni.id_lobby
        WHERE email=?)
        AND (data>CURRENT_DATE OR (data=CURRENT_DATE AND ora_inizio>CURRENT_TIME))
    ";

    $result = $conn->execute_query($sql,[$email]);
?>
<html>
    <head>
        <title>Lobby nuove</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">  </head>
    </head>
    <body>
        <h1>Lobby nuove in programma!</h1>

        <?php           
            if($result->num_rows>0){
                foreach($result as $row){
                    $id_lobby = $row['id_lobby'];
                    $titolo = $row['titolo'];
                    $descrizione = $row['descrizione'];
                    $categoria = $row['categoria'];
                    $capienza = $row['capienza'];
                    $luogo = $row['luogo'];
                    $data = $row['data'];
                    $ora_inizio = $row['ora_inizio'];
                    $ora_fine = $row['ora_fine'];
                    
                    $num_partecipanti = num_iscritti_lobby($id_lobby,$conn);

                    if($num_partecipanti>=$capienza){
                        $string_button = "<button type='submit' class='btn btn-primary' disabled>Invia</button>";
                    }else{
                        $string_button = "<button type='submit' class='btn btn-primary'>Invia</button>";                                
                    }          
                    
                    $string_form = "<form action='iscrizione_lobby.php' method='post'>
                                <input type='hidden' name='id_lobby_scelta' value=$id_lobby>"
                                . $string_button . "</form>";

                    $string_lobby = "
                        <div background-color=lightblue>
                            <h3>$titolo</h3>
                            <br>
                            <h5>Descrizione: $descrizione</h5>
                            <br>
                            <h5>Categoria: $categoria</h5>
                            <br>
                            <h5>Partecipanti: $num_partecipanti su $capienza</h5>
                            <br>
                            <h5>Luogo: $luogo</h5>
                            <br>
                            <h5>Data: $data</h5>
                            <br>
                            <h5>Dalle $ora_inizio alle $ora_fine</h5>"
                            . $string_form .
                        "</div>
                    ";
                    echo $string_lobby;
                }
            }else{
                echo "<h3>Non ce nessuna lobby a cui partecipare ;( ... creane una tu!</h3>";
            }

        ?>
        <br>
        <a href="../home.php">Torna indietro</a>
    </body>
</html>