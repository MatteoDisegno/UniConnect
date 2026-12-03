<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UniConnect Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #4facfe, #6a11cb);
            background-attachment: fixed;
        }

        .home-card {
            background: rgba(255, 255, 255, 0.92);
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center">

    <div class="home-card p-5 text-center">
        <h1 class="mb-4">Benvenuto su UniConnect</h1>

        <div class="d-flex justify-content-center gap-3 mb-4">
            <a class="btn btn-primary btn-lg" href="login/login_form.php" role="button">Accedi</a>
            <a class="btn btn-outline-primary btn-lg" href="registrazione/form_registrazione.php" role="button">Registrati</a>
        </div>

        <p class="text-muted mb-0">Sviluppato da Matteo Disegno, Michele Lorusso, Chiara Lippolis</p>
    </div>

</body>
</html>

