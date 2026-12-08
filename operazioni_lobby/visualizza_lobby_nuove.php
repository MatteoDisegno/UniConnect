<html>
    <head>
        <title>Lobby nuove</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">  </head>
    </head>
    <body>
        <h1>Lobby nuove in programma! WOOOOOOOOOOOOH</h1>

        <?php
            include("../check_login.inc");
            include("../connessione_db.inc");

            /*
                DESCRIZIONE QUERY

                [1]
                    SELECT id_lobby FROM `lobby` 
                    WHERE data>CURRENT_DATE OR (data=CURRENT_DATE AND ora_inizio>CURRENT_TIME)

                    Seleziona le Lobby nuove (quindi non scadute),
                    Non mostra le lobby programmate per oggi se sono già iniziate.

                [2]

                    SELECT id_lobby FROM partecipazioni
                    WHERE email='$email'

                    Lobby in cui l'utente corrente partecipa

                [3]
                    SELECT lobby.id_lobby,titolo,descrizione,categoria,capienza,luogo,data,ora_inizio,ora_fine,COUNT(*) 
                    FROM lobby JOIN partecipazioni ON lobby.id_lobby=partecipazioni.id_lobby
                    WHERE lobby.id_lobby IN (
                            [1]
                            )
                        AND lobby.id_lobby NOT IN (
                            [2]
                            )
                    GROUP BY id_lobby;

                    Estrai le informazione delle lobby valide a cui non partecipa l'utente
                    e conta quante persone partecipano alle stesse.

            */
            $email = $_SESSION['email_utente'];

            $sql = "
                SELECT lobby.id_lobby,titolo,descrizione,categoria,capienza,luogo,data,ora_inizio,ora_fine,COUNT(*) 
                FROM lobby JOIN partecipazioni ON lobby.id_lobby=partecipazioni.id_lobby
                WHERE lobby.id_lobby IN (
                        SELECT id_lobby FROM `lobby` 
                        WHERE data>CURRENT_DATE OR (data=CURRENT_DATE AND ora_inizio>CURRENT_TIME)
                        )
                    AND lobby.id_lobby NOT IN (
                        SELECT id_lobby FROM partecipazioni
                        WHERE email='$email'
                        )
                GROUP BY id_lobby;
            ";

            $result = $conn->query($sql);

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
                    $num_partecipanti = $row['COUNT(*)'];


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
                            <h5>Dalle $ora_inizio alle $ora_fine</h5>
                            <form action='iscrizione_lobby.php' method='post'>
                                <input type='hidden' name='id_lobby_scelta' value=$id_lobby>
                                <button type='submit' class='btn btn-primary'>Invia</button>
                            </form>
                        </div>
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