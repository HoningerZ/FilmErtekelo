<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../FilmKezelo/css/szineszek.css">
    <title>Színészek</title>
</head>
<body>
    <div id="menu">
        <a href="fooldal.php">Értékelés</a>
        <a href="szineszek.php">Színészek</a>
        <a href="uj.php">Új tartalom</a>
        <a href="statisztika.php">Statisztikák</a>
        <a href="profil.php">Profil</a>
    </div>
    <main>
        <div id="ujszinesz">
             <h2>ÚJ SZÍNÉSZ:</h2>
            <form action="./functions/save_actor.php" method="post" enctype="multipart/form-data">
                <div class="elem">
                    <label>Név</label><br>
                    <input type="text" name="nev">
                </div>
                <div class="elem">
                    <label>Állampolgárság</label><br>
                    <input type="text" name="nemzetiseg">
                </div>
                <div class="elem">
                    <label>Születési idő:</label><br>
                    <input type="date" name="datum" min="1900-01-01" max="2100-12-31">
                </div>
                <div class="elem">
                <label>Fénykép:</label><br>
                <input type="file" name="kep" id="kep">
                </div>
                <button type="submit">Mentés</button>
            </form>
        </div>
        <h2>SZÍNÉSZEK</h2>
        <?php
            include "./functions/connect.php";
            $szineszek = array();
            $sql="SELECT nev, fajlnev, allampolgarsag, YEAR(szuletesi_datum) as 'ev' FROM szinesz";
            $result=$conn->query($sql);
            if($result->num_rows)
            {
                while($row=$result->fetch_object())
                {
                    array_push($szineszek,$row);
                    
                }
            }
            foreach($szineszek as $szinesz){
                echo("
                    <div class='szinesz'>
                        <div class='kep'>
                            <img src='./img/actor/{$szinesz->fajlnev}' alt='Kép a szinészről'>
                        </div>
                        <div class='adatok'>
                            <h2>{$szinesz->nev} ({$szinesz->ev})</h2>
                            <p>Állampolgárság: {$szinesz->allampolgarsag}</p>
                        
                        </div>
                    </div>
                        
                ");
            }
        ?>
       
    </main>
</body>
</html>