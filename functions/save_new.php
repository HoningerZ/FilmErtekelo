<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header( 'Location: ../uj.php' );
    exit;
}
    include 'connect.php';
    $tipus=$_POST["tipus"];
    $cim=$_POST["cim"];
    $mufaj=$_POST["mufaj"];
    $szineszek=$_POST["szerepek"];
    if($tipus==2){
        //sorozat
        $evadok=$_POST["evadok"];
        $reszek=$_POST["reszek"];

        if(!empty($cim)&&!empty($mufaj)&&!empty($evadok)&&!empty($reszek)&&isset($_FILES['kep'])&& $_FILES['kep']['error'] == UPLOAD_ERR_OK){
            $target_file = $target_dir . basename($_FILES["kep"]["name"]);
            $uploadOk = 1;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            //-------------------tipusok------------------------
            if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
                echo "
                    <script>
                        alert('Csak a jpg, jpeg és png fájlok elfogadottak.');
                        window.location.href = '../uj.php';
                    </script>
                    ";
                    exit;
            }
            
            
            
            $stmt = mysqli_prepare( $conn,"INSERT INTO mu(ertekeles, mufaj, cim, fajlnev) VALUES (?, ?, ?, ?)");
            $ertekeles=0.0;
            $fajlnev="-";
            mysqli_stmt_bind_param($stmt, "dsss", $ertekeles, $mufaj, $cim, $fajlnev);
            $sikeres = mysqli_stmt_execute($stmt);
            if ($sikeres) {
                $last_id = mysqli_insert_id($conn);
                $target_dir = "../img"; 
                
                 //-------kep ellenorzese hogy kep e
                
                /*$check = getimagesize($_FILES["kep"]["tmp_name"]);
                if ($check == false) {
                    echo "
                        <script>
                            alert('Nem képet töltötél fel');
                            window.location.href = '../uj.php';
                        </script>
                        ";
                }*/
                
                //-------------------feltoltes-----------------------
                $ujnev=$last_id.".".$imageFileType;
                $target_file = $target_dir . "/" . $ujnev;
                if (move_uploaded_file($_FILES["kep"]["tmp_name"], $target_file)) {
                } else {
                    echo "Hiba történt a fájl feltöltése közben.";
                }


                $stmt = mysqli_prepare($conn, "UPDATE mu SET fajlnev = ? WHERE id = ?");
                $uj_fajlnev=$last_id.".".$imageFileType;
                mysqli_stmt_bind_param($stmt, "si", $uj_fajlnev, $last_id);
                $sikeres = mysqli_stmt_execute($stmt);
                $stmt = mysqli_prepare( $conn,"INSERT INTO sorozat(mu_id, evadok, reszek) VALUES (?, ?,?)");
                mysqli_stmt_bind_param($stmt, "iii", $last_id, $evadok, $reszek);
                $sikeres = mysqli_stmt_execute($stmt);
                if(!$sikeres){
                        echo "
                    <script>
                        alert('Hiba a beszúrás közben.');
                        window.location.href = '../uj.php';
                    </script>
                    ";
                }
                if(!empty($szineszek)){
                        $szineszek=substr($szineszek, 0, -1);
                        $parts = explode(";", $szineszek);
                        $tomb = array();
                        foreach ($parts as $part) {
                            if (!empty($part)) {
                                list($id, $szerep) = explode("-", $part);
                                $tomb[] = array("id" => $id, "szerep" => $szerep);
                            }
                        }
                        foreach($tomb as $elem){
                            $stmt = mysqli_prepare( $conn,"INSERT INTO szereples(szinesz_id, mu_id, szerep) VALUES (?, ?,?)");
                            mysqli_stmt_bind_param($stmt, "iis", $elem["id"], $last_id, $elem["szerep"]);
                            $sikeres = mysqli_stmt_execute($stmt);
                            if(!$sikeres){
                                echo "
                                    <script>
                                        alert('Hiba a szerepek mentésekor!.');
                                        window.location.href = '../uj.php';
                                    </script>
                                ";
                            }
                        }
                }else{
                    echo "
                        <script>
                            alert('Adj meg legalább egy színészt!.');
                            window.location.href = '../uj.php';
                        </script>
                    ";
                }
                header( 'Location: ../fooldal.php' );
                
            }else {
                echo "
                <script>
                    alert('Hiba a beszúrás közben.');
                    window.location.href = '../uj.php';
                </script>
                ";
            }
            
            
            header( 'Location: ../fooldal.php' );
            return $sikeres;
        }else{
            echo "
            <script>
                alert('Töltsön ki minden mezőt!.');
                window.location.href = '../uj.php';
            </script>
            ";
        }

    }else{
        //Film
        $megjelenes=$_POST["ev"];
        $jatekido=$_POST["hossz"];

        if(!empty($cim)&&!empty($mufaj)&&!empty($megjelenes)&&!empty($jatekido)&&isset($_FILES['kep'])&& $_FILES['kep']['error'] == UPLOAD_ERR_OK){
            $target_file = $target_dir . basename($_FILES["kep"]["name"]);
            $uploadOk = 1;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION)); 
            //-------------------tipusok------------------------
             if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
                echo "
                    <script>
                        alert('Csak a jpg, jpeg és png fájlok elfogadottak.');
                        window.location.href = '../uj.php';
                    </script>
                    ";
                    exit;
            }
            
            $stmt = mysqli_prepare( $conn,"INSERT INTO mu(ertekeles, mufaj, cim, fajlnev) VALUES (?, ?, ?, ?)");
            $ertekeles=0.0;
            $fajlnev="-";
            mysqli_stmt_bind_param($stmt, "dsss", $ertekeles, $mufaj, $cim, $fajlnev);
            $sikeres = mysqli_stmt_execute($stmt);
            if ($sikeres) {
                $last_id = mysqli_insert_id($conn);
                $target_dir = "../img"; 
                
                 //-------kep ellenorzese hogy kep e
                 /*$check = getimagesize($_FILES["kep"]["tmp_name"]);
                 if ($check == false) {
                     echo "
                         <script>
                             alert('Nem töltötél fel képet');
                             window.location.href = '../uj.php';
                         </script>
                         ";
                 }*/
                
                 //-------------------feltoltes-----------------------
                 $ujnev=$last_id.".".$imageFileType;
                 $target_file = $target_dir . "/" . $ujnev;
                 if (move_uploaded_file($_FILES["kep"]["tmp_name"], $target_file)) {
                 } else {
                     echo "Hiba történt a fájl feltöltése közben.";
                 }

                 $stmt = mysqli_prepare($conn, "UPDATE mu SET fajlnev = ? WHERE id = ?");
                $uj_fajlnev=$last_id.".".$imageFileType;
                mysqli_stmt_bind_param($stmt, "si", $uj_fajlnev, $last_id);
                $sikeres = mysqli_stmt_execute($stmt);
                $stmt = mysqli_prepare( $conn,"INSERT INTO film(mu_id, jatekido, megjelenes) VALUES (?, ?,?)");
                mysqli_stmt_bind_param($stmt, "iii", $last_id, $jatekido, $megjelenes);
                $sikeres = mysqli_stmt_execute($stmt);
                if(!$sikeres){
                    echo "
                <script>
                    alert('Hiba a beszúrás közben.');
                    window.location.href = '../uj.php';
                </script>
                ";
                }
                if(!empty($szineszek)){
                    $szineszek=substr($szineszek, 0, -1);
                    $parts = explode(";", $szineszek);
                    $tomb = array();
                    foreach ($parts as $part) {
                        if (!empty($part)) {
                            list($id, $szerep) = explode("-", $part);
                            $tomb[] = array("id" => $id, "szerep" => $szerep);
                        }
                    }
                    foreach($tomb as $elem){
                        $stmt = mysqli_prepare( $conn,"INSERT INTO szereples(szinesz_id, mu_id, szerep) VALUES (?, ?,?)");
                        mysqli_stmt_bind_param($stmt, "iis", $elem["id"], $last_id, $elem["szerep"]);
                        $sikeres = mysqli_stmt_execute($stmt);
                        if(!$sikeres){
                            echo "
                                <script>
                                    alert('Hiba a szerepek mentésekor!.');
                                    window.location.href = '../uj.php';
                                </script>
                            ";
                        }
                    }
            }else{
                echo "
                    <script>
                        alert('Adj meg legalább egy színészt!.');
                        window.location.href = '../uj.php';
                    </script>
                ";
            }
                header( 'Location: ../fooldal.php' );
            }else{
                echo "
                <script>
                    alert('Töltsön ki minden mezőt!.');
                    window.location.href = '../uj.php';
                </script>
                ";
            }
        }
        else{
            echo "
            <script>
                alert('Töltsön ki minden mezőt!.');
                window.location.href = '../uj.php';
            </script>
            ";
        }
    }




?>