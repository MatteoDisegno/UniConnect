<html>
    <head>
        <title>Lobby archiviate</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">  </head>
    </head>
    <body>
        <h1>Cronologia Lobby</h1>

        <?php
            include("../check_login.inc");
            include("../connessione_db.inc");

            /*
                DESCRIZIONE QUERY

                [1]
                    SELECT id_lobby FROM `lobby` 
                    WHERE data<CURRENT_DATE OR (data=CURRENT_DATE AND ora_fine<CURRENT_TIME)

                    Seleziona le Lobby scadute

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

                    Estrai le informazione delle lobby scadute a cui ha partecipato l'utente
                    e conta quante persone hanno partecipato alle stesse.

            */
            $email = $_SESSION['email_utente'];

            $sql = "
                SELECT lobby.id_lobby,titolo,descrizione,categoria,capienza,luogo,data,ora_inizio,ora_fine,COUNT(*) 
                FROM lobby JOIN partecipazioni ON lobby.id_lobby=partecipazioni.id_lobby
                WHERE lobby.id_lobby IN (
                        SELECT id_lobby FROM `lobby` 
                        WHERE data<CURRENT_DATE OR (data=CURRENT_DATE AND ora_fine<CURRENT_TIME)
                        )
                    AND lobby.id_lobby IN (
                        SELECT id_lobby FROM partecipazioni
                        WHERE email=?
                        )
                GROUP BY id_lobby;
            ";

            $result = $conn->execute_query($sql,[$email]);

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

                    $string_lobby = "
                        <div background-color='lightblue'>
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
                            <br>
                    ";

                    $sql = "
                        SELECT id_questionario,valutazione
                        FROM questionario
                        WHERE email='$email' AND id_lobby='$id_lobby';
                    ";

                    $result=$conn->query($sql);

                    if($result->num_rows>0){
                        //Questionario già compilato
                        $row = mysqli_fetch_array($result);
                        $valutazione_presente = $row['valutazione'];
                        $string_lobby = $string_lobby .  "
                            <form method='post'>
                                <h5>Lobby valutata</h5>
                                <input type='number' class='form-control' value='$valutazione_presente' disabled>
                                <button type='submit' class='btn btn-primary' disabled>Compilato</button>
                            </form>";

                    }else{
                        //Questionario non compilato
                        $string_lobby = $string_lobby .  "
                            <form action='inserisci_questionario.php' method='post'>
                                <h5>Valuta l'esperienza della Lobby</h5>
                                <label for='valutazione'>1-5</label>
                                <input type='number' class='form-control' min='1' max='5' name='valutazione' required>
                                <input type='hidden' name='id_lobby_scelta' value=$id_lobby>
                                <button type='submit' class='btn btn-primary'>Invia</button>
                            </form>";
                    }


                    $string_lobby = $string_lobby . "
                            <form action='mostra_partecipanti.php' method='post'>
                                <input type='hidden' name='id_lobby_scelta' value=$id_lobby>
                                <button type='submit' class='btn btn-primary'>Mostra partecipanti</button>
                            </form>
                            <form action='chat_lobby.php' method='post'>
                                <input type='hidden' name='id_lobby_scelta' value=$id_lobby>
                                <button type='submit' class='btn btn-primary'>Chat Lobby archiviata</button>
                            </form>
                        </div>
                    ";
                    echo $string_lobby;
                }
            }else{
                echo "<h3>Non è stata archiviata ancora nessuna Lobby</h3>";
            }

        ?>
        <br>
        <a class="btn btn-danger" href="../home.php">Torna indietro</a>
    </body>
</html>