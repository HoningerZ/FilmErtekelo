<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MovieStar</title>
    <link rel="stylesheet" href="../FilmKezelo/css/fooldal.css">
    <script>
        function Lenyit(){
            if(document.getElementById("nyithato").style.display=="none"){
                document.getElementById("nyithato").style.display="block";
                document.getElementById("lenyit").innerHTML="Mégsem ▲";
            }else{
                document.getElementById("nyithato").style.display="none";
                document.getElementById("lenyit").innerHTML="Több ▼";

            }
        }

        //PHP-s rész------------------------------
        <?php
                include "./functions/connect.php";
                session_start();
                if (isset($_SESSION["felhasznalo"])) {
                    $user_name = $_SESSION["felhasznalo"]->felhasznalonev;
                }
                $sql="SELECT mu_id FROM ertekeles WHERE felhasznalo='{$user_name}'";
                $ertekeltek=[];
                $result=$conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_object()) {
                        array_push($ertekeltek,$row->mu_id);
                    }
                }


                $sql="SELECT 
                MU.id,MU.cim,MU.ertekeles,MU.mufaj,MU.fajlnev,FILM.jatekido,FILM.megjelenes,SOROZAT.evadok,SOROZAT.reszek,
                (SELECT 
                    GROUP_CONCAT(CONCAT(SZINESZ.nev, ' - ', SZEREPLES.szerep) SEPARATOR ', ') FROM  SZEREPLES
                JOIN 
                    SZINESZ ON SZEREPLES.szinesz_id = SZINESZ.id
                WHERE 
                    SZEREPLES.mu_id = MU.id
                ) AS szereposztas
            FROM 
                MU
            LEFT JOIN 
                FILM ON MU.id = FILM.mu_id
            LEFT JOIN 
                SOROZAT ON MU.id = SOROZAT.mu_id;";
                $result=$conn->query($sql);
            $movies = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    if(in_array($row['id'],$ertekeltek)){
                        $row['ertekelte']=true;
                    }else{
                        $row['ertekelte']=false;
                    }
                    $movies[] = $row;
                }
            }
        ?>
        //--------------------------------------------------
        const movies = <?php echo json_encode($movies, JSON_PRETTY_PRINT); ?>;
        let indexglobal=0;
        function updateContent(index) {
            indexglobal=index
            const movie = movies[index];
            document.getElementById("cim").innerText = movie.cim;
            document.querySelector("#content img").src ="./img/"+ movie.fajlnev;
            document.querySelector("#ulertekeles ul li:nth-child(1)").innerHTML = `<b>Műfaj</b>: ${movie.mufaj}`;
            if(movie.evadok!==null){
                document.querySelector("#ulertekeles ul li:nth-child(2)").innerHTML = `<b>Évadok száma:</b> ${movie.evadok}`;
                document.querySelector("#ulertekeles ul li:nth-child(3)").innerHTML = `<b>Összes rész száma:</b> ${movie.reszek}`;
            }else{
                document.querySelector("#ulertekeles ul li:nth-child(2)").innerHTML = `<b>Játékidő:</b> ${movie.jatekido} perc`;
                document.querySelector("#ulertekeles ul li:nth-child(3)").innerHTML = `<b>Megjelenés éve:</b> ${movie.megjelenes}`;
            }
            document.getElementById("ertekeles_ertek").innerText =parseFloat(movie.ertekeles);
            document.querySelector("#szerepek").innerHTML=movie.szereposztas;
            document.getElementById("dolog_id").value=movie.id;
        }
        function leftArrow() {
            currentIndex = (indexglobal - 1 + movies.length) % movies.length; 
            updateContent(currentIndex);
        };

        function rightArrow() {
            currentIndex = (indexglobal + 1) % movies.length; 
            updateContent(currentIndex);
        };

    </script>
</head>
<body onload="updateContent(0)">
    <div id="menu">
        <a href="fooldal.php">Értékelés</a>
        <a href="szineszek.php">Színészek</a>
        <a href="uj.php">Új tartalom</a>
        <a href="statisztika.php">Statisztikák</a>
        <a href="profil.php">Profil</a>
    </div>
    <main>
        <div class="container">
            <button id="leftArrow" onclick="leftArrow()">&larr;</button>
            <div id="content" class="content">
                <img src="../FilmKezelo/img/starwarsII.jpg" alt="">
                <div id="cim">Star Wars II</div>
                <hr>
                <div id="ulertekeles">
                    <ul>
                        <li><b>Műfaj</b>: Sci-Fi</li>
                        <li><b>Játékidő:</b> 200 perc</li>
                        <li><b>Megjelenés éve:</b> 1983</li>
                    </ul>
                    <div id="ertekeles">
                        <div id="ertekeles_ertek">
                            8.6
                        </div>
                    </div>
                    
                </div>
                <div id="lenyit" onclick="Lenyit()">Több ▼      </div>
                <div id="nyithato">
                <div id="szineszesresz">
                    <h4>Szereposztás:</h4>
                    <ul id="szerepek">
                        <li>Valaki - Anakin</li>
                        <li>Más - Jabba</li>
                        <li>Vödör Úr - Darth Wader</li>
                        <li>Nemtudom - Semmi</li>
                    </ul>
                <form action="./functions/save_rating.php" id="rating_form" method="post" >
                    <label for="rating">Hogy tetszett?</label><br>
                    <span id="ratingValue">5</span><br>
                    <input type="range" id="rating" name="rating" min="0" max="10" step="0.5" value="5" oninput="document.getElementById('ratingValue').innerText = this.value">
                    <br>
                    <input type="text" id="dolog_id" name="dolog_id" hidden>
                    <button id="rate" type="submit">Beküldés</button>
                </form>
                </div>
                </div>
                
                
            </div>

        <button id="rightArrow" onclick="rightArrow()">&rarr;</button>
  </div>
    </main>
</body>
</html>