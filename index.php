<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bejelentkezés</title>
    <link rel="stylesheet" href="../FilmKezelo/css/bejelentekzes.css">
</head>
<body>
    <main>
        <form action="./functions/signin.php" method="post">
            <h3>Bejelentkezés</h3>
            <hr>
            <label for="email">Email:</label><br>
            <input type="email" name="email" id="email">
            <label for="jelszo">Jelszó:</label>
            <input type="password" name="jelszo" id="jelszo">
            <button type="submit">Bejelentkezés</button>
            <p>Nincs még fiókja? <a href="regisztracio.php">Regisztráljon!</a></p>
        </form>
    </main>
</body>
</html>