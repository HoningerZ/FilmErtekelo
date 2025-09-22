<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/profil.css">
    <title>Profil</title>
</head>
<body>
    <div id="menu">
        <a href="fooldal.php">Értékelés</a>
        <a href="szineszek.php">Színészek</a>
        <a href="uj.php">Új tartalom</a>
        <a href="statisztika.php">Statisztikák</a>
        <a href="profil.php">Profil</a>
    </div>
    <div class="lap">
        <?php
            session_start();
            if (isset($_SESSION["felhasznalo"])) {
                $user_name = $_SESSION["felhasznalo"]->felhasznalonev;
            }
            echo "<h2>{$user_name}</h2>";
            include "./functions/connect.php";
            $adatok = array();
            $sql="SELECT * FROM felhasznalo WHERE felhasznalonev='$user_name'";
            $result=$conn->query($sql);
            if($result->num_rows)
            {
                while($row=$result->fetch_object())
                {
                    array_push($adatok,$row);
                        
                }
            }
            $felhasznalom=$adatok[0];
        ?>
        <form action="" method="post">
        <div class="grid">
            <?php
                echo"
                    <div class='elem'>
                    <label for='name'>Teljes név:</label><br>
                    <input type='text' name='name' id='name' value='{$felhasznalom->nev}' disabled>
                    </div>
                    <div class='elem'>
                    <label for='email'>Email:</label><br>
                    <input type='email' name='email' id='email' value='{$felhasznalom->email}' disabled>
                    </div>
                    <div class='elem'>
                    <label for='phone'>Telefonszám:</label><br>
                    <input type='text' name='phone' id='phone' value='{$felhasznalom->telefon}' disabled>
                    </div>
                    <div class='elem'>
                    <a href='./functions/signout.php' id='logout'>Kijelentkezés</a>
                    </div>
                ";
            ?>
                
        </div>
        </form>
    </div>
    <div class="lap">
        <h1>Értékeléseim</h1>
        <table>
            <tr>
                <th>Film/Sorozat címe</th>
                <th>Értékelésem</th>
                <th>Törlés</th>
            </tr>
            <?php
                $adatok=array();
                $sql="SELECT ertekeles.mu_id,ertekeles.ertekeles, mu.cim FROM ertekeles,mu WHERE mu.id=ertekeles.mu_id AND felhasznalo='$user_name';";
                $result=$conn->query($sql);
                if($result->num_rows)
                {
                    while($row=$result->fetch_object())
                    {
                        array_push($adatok,$row);
                            
                    }
                }
                foreach($adatok as $film){
                    echo"
                        <form action='./functions/delete_rating.php' method='post'>
                            <tr>
                                <td>{$film->cim}</td>
                                <td>{$film->ertekeles}</td>
                                <input type='hidden' name='filmid' value='{$film->mu_id}' >
                                <td><button type='submit'>Törlés</button></td>
                            </tr>
                        </form>
                    ";
                }
            ?>
            
        </table>
    </div>
</body>
</html>