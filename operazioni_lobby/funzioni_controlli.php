<?php
    include("../check_login.inc");
    include("../connessione_db.inc");

    $email = $_SESSION['email_utente'];

    /**
     * Restituisce il numero di lobby attive a cui l'utente partecipa
     * 
     * @param Email $email_utente L'email dell'utente di cui si vuole sapere il numero di lobby a cui partecipa
     * @author Matteo Disegno <m.disegno@studenti.poliba.it>
     * @return num_partecipazioni
     */
    function num_lobby_attive_utente($email_utente){
        $sql = "
            SELECT COUNT(*) AS num_lobby
            FROM lobby JOIN partecipazioni ON lobby.id_lobby=partecipazioni.id_lobby
            WHERE email='evilmatteo@gmail.com' AND (data>CURRENT_DATE OR (data=CURRENT_DATE AND ora_fine>CURRENT_TIME));
        ";

        $result=$conn->query($sql);

        $row = mysqli_fetch_array($result);
        $num_partecipazioni = $row['num_lobby'];

        return $num_partecipazioni;
    }

    /**
     * Restituisce il numero di questionari che l'utente non ha ancora compilato
     * 
     * @param Email $email_utente L'email dell'utente di cui si vuole sapere il numero di questionari non compilati
     * @author Matteo Disegno <m.disegno@studenti.poliba.it>
     * @return num_questionari
     */
    function num_questionari_utente($email_utente){
        $sql = "            
            SELECT COUNT(*) AS num_questionari
            FROM lobby JOIN partecipazioni ON lobby.id_lobby=partecipazioni.id_lobby
            WHERE email='evilmatteo@gmail.com' AND (data<CURRENT_DATE OR (data=CURRENT_DATE AND ora_fine<CURRENT_TIME))
            AND lobby.id_lobby NOT IN (
                SELECT lobby.id_lobby
                FROM questionario JOIN lobby ON questionario.id_lobby=lobby.id_lobby
                WHERE email='evilmatteo@gmail.com' 
            );
        ";

        $result=$conn->query($sql);

        $row = mysqli_fetch_array($result);
        $num_questionari = $row['num_questionari'];

        return $num_questionari;
    }

?>