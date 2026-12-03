<html>
    <head>
        <title>Form conferma</title>
    </head>
    <body>
        <h1>Sei veramente tu????</h1>
        <h2>Inserisci il codice di conferma inviato tramite mail all'indirizzo che hai fornito</h2>
        <div class="container">
            <form action="Verifica.php" method="post">

                <div class="form-group">
                <label for="email">Indirizzo e-mail</label>
                <input type="text" class="form-control" name="email">
                </div>

                <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" name="password" id="pw">
                <input type="checkbox" onclick="showPassword()">Mostra password
                </div>            
            </form>
        </div>
    </body>
</html>