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

    $vettore_parametri = [$email];
    $filtri_attivi = false;

    if(isset($_POST['categoria_filtro'])){
        $sql = $sql . " AND categoria = ?";
        array_push($vettore_parametri,$_POST['categoria_filtro']);
        $filtri_attivi = true;
    }

    if(isset($_POST['data_filtro']) && $_POST['data_filtro']!=""){
        $sql = $sql . " AND data = ?";
        array_push($vettore_parametri,$_POST['data_filtro']);
        $filtri_attivi = true;
    }    

    if(isset($_POST['testo_filtro'])){
        $parole_chiave = explode(" ",$conn->real_escape_string($_POST['testo_filtro']));
        foreach($parole_chiave as $parola){
            $parola_modificata = "%" . $parola . "%";
            $sql = $sql . " AND (titolo LIKE ? OR descrizione LIKE ?)";
            array_push($vettore_parametri,$parola_modificata);
            array_push($vettore_parametri,$parola_modificata);
        }      
        $filtri_attivi = true;
    }   

    $result = $conn->execute_query($sql,$vettore_parametri);
    
?>
<html>
    <head>
        <title>Lobby nuove</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">  </head>
    </head>
    <body>
        <div class='container' style="display:flex; flex-direction: row; justify-content: center; align-items: center; column-gap: 10%; width=100%">
            <h1 width='30%'>Lobby nuove in programma!</h1>
            <form width='30%' action='visualizza_lobby_nuove.php' method='post'>

                <label for="testo">Parole chiave</label>
                <input type="text" id="testo" name = "testo_filtro">

                <label for="categoria">Tipo</label>
                <select id="categoria" name="categoria_filtro">
                    <option value="" disabled selected>-- Seleziona --</option>
                    <option value="gruppo di lavoro">Gruppo di lavoro</option>
                    <option value="svago">Svago</option>
                    <option value="pranzo">Pranzo</option>
                </select>

                <label for="data">Data</label>
                <input type="date" id="data" name="data_filtro">

                <button type="submit" class="btn btn-success">Filtra</button>
            </form>
            <a width='10%' class="btn btn-danger" align="right" href="../home.php">Torna indietro</a>
        </div>
        <?php           
            if($result->num_rows>0){
                $numero_lobby = 0;

                foreach($result as $row){

                    $flag_categoria = true;
                    $flag_data = true;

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

                    
                    $num_partecipanti = num_iscritti_lobby($id_lobby,$conn);

                    //PARTE GRAFICA 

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
            }else if($filtri_attivi){
                echo "<h3>Non ce nessuna lobby con i filtri applicati</h3>";
            }else{
                echo "<h3>Non ce nessuna lobby a cui partecipare ;( ... creane una tu!</h3>";
            }
        ?>
    </body>
</html>