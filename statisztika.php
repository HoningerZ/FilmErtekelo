<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/statisztika.css">
    <title>Document</title>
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
        <div class="kartya">
            <h2>Értékelések száma műfajonként</h2>
            <?php
                include "./functions/connect.php";
                $mufajok = array();
                $sql="SELECT mu.mufaj, COUNT(ertekeles.ertekeles) as db FROM mu, ertekeles WHERE mu.id=ertekeles.mu_id GROUP BY mu.mufaj;";
                $result=$conn->query($sql);
                if($result->num_rows)
                {
                    while($row=$result->fetch_object())
                    {
                        array_push($mufajok,$row);
                        
                    }
                }
                echo"<table>
                    <tr><th>Műfaj</th><th>Értékelése száma</th></tr>
                ";
                foreach($mufajok as $mufaj){
                    echo "
                        <tr>
                            <td>{$mufaj->mufaj}</td> 
                            <td>{$mufaj->db}</td>
                        </tr>
                    ";
                }
                echo"</table>";
            ?>
        </div>
        <div class="kartya">
        <h2>Átlagos értékelés műfajonként</h2>
            <?php
                include "./functions/connect.php";
                $tomb = array();
                $sql="SELECT mufaj, AVG(ertekeles) AS atlag FROM mu GROUP BY mufaj;";
                $result=$conn->query($sql);
                if($result->num_rows)
                {
                    while($row=$result->fetch_object())
                    {
                        array_push($tomb,$row);
                        
                    }
                }
                echo"<table>
                    <tr><th>Műfaj</th><th>Átlag</th></tr>
                ";
                foreach($tomb as $elem){
                    echo "
                        <tr>
                            <td>{$elem->mufaj}</td> 
                            <td>".number_format($elem->atlag, 2) ."</td>
                        </tr>
                    ";
                }
                echo"</table>";
            ?>
        </div>
        <div class="kartya">
            <h2>Legtöbb szerep</h2>
            <?php
                include "./functions/connect.php";
                $szineszek = array();
                $sql="SELECT szinesz.nev, COUNT(szereples.szerep) AS szam FROM szinesz JOIN szereples ON szinesz.id = szereples.szinesz_id GROUP BY szinesz.nev ORDER BY szam DESC LIMIT 5;";
                $result=$conn->query($sql);
                if($result->num_rows)
                {
                    while($row=$result->fetch_object())
                    {
                        array_push($szineszek,$row);
                        
                    }
                }
                echo"<table>
                    <tr><th>Név</th><th>Szerepek száma</th></tr>
                ";
                foreach($szineszek as $szinesz){
                    echo "
                        <tr>
                            <td>{$szinesz->nev}</td> 
                            <td>{$szinesz->szam}</td>
                        </tr>
                    ";
                }
                echo"</table>";
            ?>
        </div>
    </main>
</body>
</html>