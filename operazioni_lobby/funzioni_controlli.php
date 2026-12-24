<?php
    include("../check_login.inc");
    //include("../connessione_db.inc");
    //$email = $_SESSION['email_utente'];

    /**
     * Restituisce il numero di lobby attive a cui l'utente partecipa
     * 
     * @param Email $email_utente L'email dell'utente di cui si vuole sapere il numero di lobby a cui partecipa
     * @param Database $database La connessione al database utilizzato
     * @author Matteo Disegno <m.disegno@studenti.poliba.it>
     * @return num_partecipazioni
     */
    function num_lobby_attive_utente($email_utente, $database){
        $sql = "
            SELECT COUNT(*) AS num_lobby
            FROM lobby JOIN partecipazioni ON lobby.id_lobby=partecipazioni.id_lobby
            WHERE email=? AND (data>CURRENT_DATE OR (data=CURRENT_DATE AND ora_fine>CURRENT_TIME));
        ";

        $result=$database->execute_query($sql,[$email_utente]);

        $row = mysqli_fetch_array($result);
        $num_partecipazioni = $row['num_lobby'];

        return $num_partecipazioni;
    }

    /**
     * Restituisce il numero di questionari che l'utente non ha ancora compilato
     * 
     * @param Email $email_utente L'email dell'utente di cui si vuole sapere il numero di questionari non compilati
     * @param Database $database La connessione al database utilizzato
     * @author Matteo Disegno <m.disegno@studenti.poliba.it>
     * @return num_questionari
     */
    function num_questionari_utente($email_utente, $database){
        $sql = "            
            SELECT COUNT(*) AS num_questionari
            FROM lobby JOIN partecipazioni ON lobby.id_lobby=partecipazioni.id_lobby
            WHERE email=? AND (data<CURRENT_DATE OR (data=CURRENT_DATE AND ora_fine<CURRENT_TIME))
            AND lobby.id_lobby NOT IN (
                SELECT lobby.id_lobby
                FROM questionario JOIN lobby ON questionario.id_lobby=lobby.id_lobby
                WHERE email=? 
            );
        ";

        $result=$database->execute_query($sql,[$email_utente,$email_utente]);

        $row = mysqli_fetch_array($result);
        $num_questionari = $row['num_questionari'];

        return $num_questionari;
    }

    /**
     * Restituisce una variabile booleana che indica se l'utente è iscritto o no alla lobby
     * 
     * @param Email $email_utente L'email dell'utente
     * @param ID_lobby $id_lobby L'ID della lobby
     * @param Database $database La connessione al database utilizzato
     * @author Matteo Disegno <m.disegno@studenti.poliba.it>
     * @return iscritto
     */
    function utente_iscritto_a_lobby($email_utente,$id_lobby,$database){
        $sql = "
            SELECT email,id_lobby
            FROM partecipazioni
            WHERE email=? AND id_lobby=?;
        ";

        $result=$database->execute_query($sql,[$email_utente,$id_lobby]);

        if($result->num_rows>0){
            $iscritto = true;
        }else{
            $iscritto = false;
        }

        return $iscritto;
    }

    /**
     * Restituisce una variabile booleana che indica se la lobby inserita è scaduta
     * 
     * @param ID_lobby $id_lobby L'ID della lobby
     * @param Database $database La connessione al database utilizzato
     * @author Matteo Disegno <m.disegno@studenti.poliba.it>
     * @return scaduta
     */
    function lobby_scaduta($id_lobby,$database){
        $sql = "
            SELECT id_lobby
            FROM lobby
            WHERE id_lobby=? AND (data<CURRENT_DATE OR (data=CURRENT_DATE AND ora_fine<CURRENT_TIME))
        ";

        $result=$database->execute_query($sql,[$id_lobby]);

        if($result->num_rows>0){
            $scaduta = true;
        }else{
            $scaduta = false;
        }

        return $scaduta;
    }

    /**
     * Restituisce il numero di iscritti ad una Lobby
     * 
     * @param ID_lobby $id_lobby L'ID della lobby
     * @param Database $database La connessione al database utilizzato
     * @author Matteo Disegno <m.disegno@studenti.poliba.it>
     * @return num_iscritti
     */
    function num_iscritti_lobby($id_lobby,$database){
        $sql = "
            SELECT email
            FROM partecipazioni
            WHERE id_lobby = ?; 
        ";

        $result=$database->execute_query($sql,[$id_lobby]);
        $num_iscritti = $result->num_rows;
        return $num_iscritti;
    }

    function controllo_data($email,$data,$fine,$inizio,$database){
        $sql = "
            SELECT COUNT(*) AS cont_data
            FROM partecipazioni
            JOIN lobby ON partecipazioni.id_lobby = lobby.id_lobby
                WHERE partecipazioni.email=?
                AND lobby.data=?
                AND lobby.ora_inizio < ? 
                AND lobby.ora_fine > ?;
        ";

        $result = $database->execute_query($sql, [$email, $data, $fine, $inizio]);
        $row = $result->fetch_assoc();
        return $row['cont_data'];
    }

?>