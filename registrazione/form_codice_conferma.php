<html>
    <head>
        <title>Form conferma</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">  
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    </head>
    <body>
        <h1 class="text-center mt-4">Sei veramente tu????</h1>
        <h2 class="text-center fs-5 mb-4">Inserisci il codice di conferma inviato tramite mail all'indirizzo che hai fornito</h2>

        <?php
        //TO DO: aggiustare TUTTA la grafica
            if(isset($_GET["err_msg"])){
                $contenuto = $_GET["err_msg"];
                $messaggio = "
                <div class='alert alert-danger mx-auto mt-3 text-center' role='alert' style='width: fit-content; max-width: 90%;'>
                    <i class='bi bi-exclamation-triangle-fill me-2'></i>$contenuto
                </div>
                ";
                echo $messaggio;
            }
        ?>

        <div class="container">
            <form action="aggiunta_account.php" method="post" class="mx-auto" style="width: 400px; max-width: 90%;">

                <div class="mb-3">
                    <label for="email">Codice verifica</label>
                    <input type="text" class="form-control" name="codice_inserito">
                </div>       
            
                <div class="d-flex justify-content-between">
                    <div>
                        <button type="reset" class="btn btn-secondary">Reset</button>
                        <button type="submit" class="btn btn-primary">Registrati!</button>
                    </div>
                    <a class="btn btn-danger" href="form_registrazione.php">Annulla tutto</a>
                </div>

            </form>
        </div>
    </body>
</html>