<?php
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header( 'Location: ../szineszek.php' );
        exit;
    }

    include "connect.php";
    $nev=$_POST['nev'];
    $nemzetiseg=$_POST['nemzetiseg'];
    $datum=$_POST["datum"];

    if(!empty($nev)&&!empty($nemzetiseg)&&!empty($datum)){
        $stmt = mysqli_prepare( $conn,"INSERT INTO szinesz(nev, szuletesi_datum, allampolgarsag, fajlnev) VALUES (?, ?, ?, ?)");
        $fajlnev="-";
        mysqli_stmt_bind_param($stmt, "ssss", $nev, $datum, $nemzetiseg, $fajlnev);
        $sikeres = mysqli_stmt_execute($stmt);
        if($sikeres){
                $last_id = mysqli_insert_id($conn);
                $target_dir = "../img/actor"; 
                $target_file = $target_dir . basename($_FILES["kep"]["name"]);
                $uploadOk = 1;
                $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
                 //-------kep ellenorzese hogy kep e
                $check = getimagesize($_FILES["kep"]["tmp_name"]);
                if ($check == false) {
                    $uploadOk=0;
                    echo "
                        <script>
                            alert('Nem töltötél fel képet');
                            window.location.href = '../szineszek.php';
                        </script>
                        ";
                }
                //-------------------tipusok------------------------
                if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
                    $uploadOk=0;
                    echo "
                        <script>
                            alert('Csak a jpg, jpeg és png fájlok elfogadottak.');
                            window.location.href = '../szineszek.php';
                        </script>
                        ";
                }
                //-------------------feltoltes-----------------------
                if($uploadOk){
                    $ujnev=$last_id.".".$imageFileType;
                    $target_file = $target_dir . "/" . $ujnev;
                    if (move_uploaded_file($_FILES["kep"]["tmp_name"], $target_file)) {
                    } else {
                        echo "Hiba történt a fájl feltöltése közben.";
                    }
                    $stmt = mysqli_prepare($conn, "UPDATE szinesz SET fajlnev = ? WHERE id = ?");
                    $uj_fajlnev=$last_id.".".$imageFileType;
                    mysqli_stmt_bind_param($stmt, "si", $uj_fajlnev, $last_id);
                    $sikeres = mysqli_stmt_execute($stmt);
                }
            }
            header( 'Location: ../szineszek.php' );
                
    }else{
            echo "
                <script>
                alert('Töltsön ki minden mezőt.');
                window.location.href = '../szineszek.php';
                </script>
            ";
        
    }
?>