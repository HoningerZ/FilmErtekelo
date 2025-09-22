<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bejelentkezés</title>
    <link rel="stylesheet" href="../FilmKezelo/css/regisztracio.css">
</head>
<body>
    <main>
        <form action="./functions/signup.php" method="post">
            <h3>Regisztráció</h3>
            <hr>
            <div class="grid">
                <div class="elem">
                <label for="username">Felhasználónév:</label><br>
                <input type="text" name="username" id="username">
                </div>
                <div class="elem">
                <label for="name">Teljes név:</label><br>
                <input type="text" name="name" id="name">
                </div>
                <div class="elem">
                <label for="email">Email:</label><br>
                <input type="email" name="email" id="email">
                </div>
                <div class="elem">
                <label for="phone">Telefonszám:</label><br>
                <input type="text" name="phone" id="phone">
                </div>
                <div class="elem">
                <label for="password">Jelszó:</label><br>
                <input type="password" name="password" id="password">
                </div>
                <div class="elem">
                <label for="password2">Jelszó újra:</label><br>
                <input type="password" name="password2" id="password2">
                </div>
                
            </div>
            <button type="submit">Regisztráció</button><br>
            <button id="reset" type="reset">Törlés</button>
            <p>Rendelkezik már fiókkal? <a href="index.php">Jelentkezzen be!</a></p>
        </form>
    </main>
</body>
</html>