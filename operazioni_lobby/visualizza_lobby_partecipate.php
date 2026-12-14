<?php
    include("../check_login.inc");
    include("../connessione_db.inc");

    /*
        DESCRIZIONE QUERY

        [1]
            SELECT id_lobby FROM `lobby` 
            WHERE data>CURRENT_DATE OR (data=CURRENT_DATE AND ora_fine<CURRENT_TIME)

            Seleziona le Lobby non ancora scadute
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

            Estrai le informazione delle lobby valide a cui partecipa l'utente
            e conta quante persone partecipano alle stesse.

    */
    $email = $_SESSION['email_utente'];

    $sql = "
        SELECT lobby.id_lobby,titolo,descrizione,categoria,capienza,luogo,data,ora_inizio,ora_fine,COUNT(*) 
        FROM lobby JOIN partecipazioni ON lobby.id_lobby=partecipazioni.id_lobby
        WHERE lobby.id_lobby IN (
                SELECT id_lobby FROM `lobby` 
                WHERE data>CURRENT_DATE OR (data=CURRENT_DATE AND ora_fine>CURRENT_TIME)
                )
            AND lobby.id_lobby IN (
                SELECT id_lobby FROM partecipazioni
                WHERE email=?
                )
        GROUP BY id_lobby;
    ";

    $result = $conn->execute_query($sql,[$email]);
?>

<html>
    <head>
        <title>Lobby partecipate</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">  </head>
    </head>
    <body>
        <h1>Lobby a cui partecipi</h1>

        <?php
        

            if($result->num_rows>0){
                foreach($result as $row){
                    $id_lobby = $row['id_lobby'];
                    $titolo = $row['titolo'];
                    $descrizione = $row['descrizione'];
                    $categoria = $row['categoria'];
                    $capienza = $row['capienza'];
                    $luogo = $row['luogo'];

                    $data_lobby = new DateTime($row['data']);
                    $data = $data_lobby->format("d/m/Y");

                    $inizio = new DateTime($row['ora_inizio']);
                    $ora_inizio = $inizio->format("H:i");

                    $fine = new DateTime($row['ora_fine']);
                    $ora_fine = $fine->format("H:i");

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
                            <form action='mostra_partecipanti.php' method='post'>
                                <input type='hidden' name='id_lobby_scelta' value=$id_lobby>
                                <button type='submit' class='btn btn-primary'>Mostra partecipanti</button>
                            </form>
                            <form action='chat_lobby.php' method='post'>
                                <input type='hidden' name='id_lobby_scelta' value=$id_lobby>
                                <button type='submit' class='btn btn-primary'>Chat Lobby</button>
                            </form>
                            <form action='disiscrizione_lobby.php' method='post'>
                                <input type='hidden' name='id_lobby_scelta' value=$id_lobby>
                                <button type='submit' class='btn btn-primary'>Cancella iscrizione</button>
                            </form>
                        </div>
                    ";
                    echo $string_lobby;
                }
            }else{
                echo "<h3>Non stai partecipando a nessuna Lobby al momento</h3>";
            }

        ?>
        <br>
        <a href="../home.php">Torna indietro</a>
    </body>
</html>