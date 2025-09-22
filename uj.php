<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../FilmKezelo/css/uj.css">
    <title>Új tartalom</title>
    <script>
        function radioChange(){
            let sorozat=document.getElementById("sorozat");
            if(sorozat.checked){
                document.getElementById("film_form").style.display="none";
                document.getElementById("sorozat_form").style.display="grid";
            }else{
                document.getElementById("film_form").style.display="grid";
                document.getElementById("sorozat_form").style.display="none";
            }
        }
        function saveSzerep_film(){
            let valami = document.getElementById("f_szinesznev");
            let szinesz_nev = valami.options[valami.selectedIndex].text;
            let szinesz_id=document.getElementById("f_szinesznev").value;
            let szerep=document.getElementById("f_szerep").value;
            document.getElementById("f_szereposztas").innerHTML+="<tr><td>"+szinesz_nev+"</td><td>"+szerep+"</td></tr>"
            document.getElementById("f_szerep").value="";
            document.getElementById("f_hidden_szerepek").value+=szinesz_id+"-"+szerep+";";

        }
        function saveSzerep_sorozat(){
            let valami = document.getElementById("s_szinesznev");
            let szinesz_nev = valami.options[valami.selectedIndex].text;
            let szinesz_id=document.getElementById("s_szinesznev").value;
            let szerep=document.getElementById("s_szerep").value;
            document.getElementById("s_szereposztas").innerHTML+="<tr><td>"+szinesz_nev+"</td><td>"+szerep+"</td></tr>"
            document.getElementById("s_szerep").value="";
            document.getElementById("s_hidden_szerepek").value+=szinesz_id+"-"+szerep+";";

        }
    </script>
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
        Sorozat<input type="radio" name="tipus" value="1" id="sorozat" onchange="radioChange()">
        <input type="radio" name="tipus" value="2" id="film" onchange="radioChange()" checked>Film
        <form action="./functions/save_new.php" method="post" enctype="multipart/form-data" id="film_form">
            <div class="elem">
                <input type="text" value="1" hidden name="tipus">
                <label for="fcim">Cím:</label><br>
                <input type="text" name="cim" id="fcim">
            </div>
            <div class="elem">
                <label for="fev">Megjelenés éve:</label><br>
                <input type="number" name="ev" id="fev">
            </div>
            <div class="elem">
                <label for="fmufaj">Műfaj:</label><br>
                <select id="fmufaj" name="mufaj">
                    <option value="Akció">Akció</option>
                    <option value="Dráma">Dráma</option>
                    <option value="Vígjáték">Vígjáték</option>
                    <option value="Horror">Horror</option>
                    <option value="Sci-fi">Sci-fi</option>
                    <option value="Fantasy">Fantasy</option>
                    <option value="Thriller">Thriller</option>
                    <option value="Romantikus">Romantikus</option>
                    <option value="Animáció">Animáció</option>
                    <option value="Dokumentumfilm">Dokumentumfilm</option>
                    <option value="Egyéb">Egyéb</option>
                </select>
            </div>
            <div class="elem">
                <label for="fev">Játékidő(perc):</label><br>
                <input type="number" name="hossz" id="fhossz">
            </div>
            <div class="elem">
                <label for="fkep"> Borítókép:</label><br>
                <input type="file" name="kep" id="fkep">
            </div>
            <div class="elem"></div>
            <div class="elem">
                <label for="f_szinesznev"> Színész:</label><br>
                <?php
                    include "./functions/connect.php";
                    $szineszek = array();
                    $sql="SELECT id, nev FROM szinesz";
                    $result=$conn->query($sql);
                    if($result->num_rows)
                    {
                        while($row=$result->fetch_object())
                        {
                            array_push($szineszek,$row);
                            
                        }
                    }
                    echo "<select name='szinesznev' id='f_szinesznev'>";
                    foreach ($szineszek as $szinesz) {
                        echo "<option value='{$szinesz->id}'>{$szinesz->nev}</option>";
                    }
                    echo "</select>";
                ?>
            
                <br><label for="f_szerep"> Szerep:</label><br>
                <input type="text" name="szerep" id="f_szerep"><br>
                <input type="text"  name="szerepek" hidden id="f_hidden_szerepek"><br>
                <input type="button" value="Szerep mentése" onclick="saveSzerep_film()">

            </div>
            <div class="elem">
                Szereposztás:
                <table id="f_szereposztas">
                    <tr>
                        <th>Színész</th>
                        <th>Szerep</th>
                    </tr>
                </table>
            </div>
            <button type="submit">Hozzáad</button>
        </form>
        <!--Sorozat-->
        <form action="./functions/save_new.php" method="post" enctype="multipart/form-data" id="sorozat_form">
            <div class="elem">
                <input type="text" value="2" hidden name="tipus">
                <label for="scim">Cím:</label><br>
                <input type="text" name="cim" id="scim">
            </div>
            <div class="elem">
                <label for="sevad">Évadok száma:</label><br>
                <input type="number" name="evadok" id="sevad">
            </div>
            <div class="elem">
                <label for="smufaj">Műfaj:</label><br>
                <select id="smufaj" name="mufaj">
                    <option value="Akció">Akció</option>
                    <option value="Dráma">Dráma</option>
                    <option value="Vígjáték">Vígjáték</option>
                    <option value="Horror">Horror</option>
                    <option value="Sci-fi">Sci-fi</option>
                    <option value="Fantasy">Fantasy</option>
                    <option value="Thriller">Thriller</option>
                    <option value="Romantikus">Romantikus</option>
                    <option value="Animáció">Animáció</option>
                    <option value="Dokumentumfilm">Dokumentumfilm</option>
                    <option value="Egyéb">Egyéb</option>
                </select>
            </div>
            <div class="elem">
                <label for="sreszek">Összes megjelent rész:</label><br>
                <input type="number" name="reszek" id="sreszek">
            </div>
            <div class="elem">
                <label for="skep"> Borítókép:</label><br>
                <input type="file" name="kep" id="skep">
            </div>
            <div class="elem"></div>
            <div class="elem">
                <label for="s_szinesznev"> Színész:</label><br>
                <?php
                    include "./functions/connect.php";
                    $szineszek = array();
                    $sql="SELECT id, nev FROM szinesz";
                    $result=$conn->query($sql);
                    if($result->num_rows)
                    {
                        while($row=$result->fetch_object())
                        {
                            array_push($szineszek,$row);
                            
                        }
                    }
                    echo "<select name='szinesznev' id='s_szinesznev'>";
                    foreach ($szineszek as $szinesz) {
                        echo "<option value='{$szinesz->id}'>{$szinesz->nev}</option>";
                    }
                    echo "</select>";
                ?>
                <br><label for="s_szerep"> Szerep:</label><br>
                <input type="text" name="szerep" id="s_szerep"><br>
                <input type="text"  name="szerepek" hidden id="s_hidden_szerepek"><br>
                <input type="button" value="Szerep mentése" onclick="saveSzerep_sorozat()">

            </div>
            <div class="elem">
                Szereposztás:
                <table id="s_szereposztas">
                    <tr>
                        <th>Színész</th>
                        <th>Szerep</th>
                    </tr>
                </table>
            </div>
            <button type="submit">Hozzáad</button>
        </form>
    </main>
</body>
</html>