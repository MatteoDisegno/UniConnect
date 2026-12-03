<html>
    <head>
        <title>Form conferma</title>
    </head>
    <body>
        <h1>Sei veramente tu????</h1>
        <h2>Inserisci il codice di conferma inviato tramite mail all'indirizzo che hai fornito</h2>

        <?php
        //TO DO: aggiustare TUTTA la grafica
            if(isset($_GET["err_msg"])){
                $contenuto = $_GET["err_msg"];
                $messaggio = "
                <div color='red'>
                    <h2>".$contenuto."</h2>
                </div>
                ";
                echo $messaggio;
            }
        ?>

        <div class="container">
            <form action="aggiunta_account.php" method="post">

                <div class="form-group">
                    <label for="email">Codice verifica</label>
                    <input type="text" class="form-control" name="codice_inserito">
                </div>       
                
                <table width="100%">
                    <tr>
                        <td>
                        <button type="reset" class="btn btn-secondary">Reset</button>
                        <button type="submit" class="btn btn-primary">Registrati!</button>
                        </td>
                        <td>
                        <div align="right">
                                <a class="btn btn-danger" href="form_registrazione.php">Annulla tutto</a>
                        </div>
                        </td>
                    </tr>
                </table>
            </form>
        </div>
    </body>
</html>