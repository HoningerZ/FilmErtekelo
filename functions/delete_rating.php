<?php


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header( 'Location: ../profil.php' );
    exit;
}
echo "Ez a funkció nincs megvalósítva xD";
$mu=$_POST["filmid"];
    session_start();
    include "connect.php";
    if (isset($_SESSION["felhasznalo"])) {
        $user_name = $_SESSION["felhasznalo"]->felhasznalonev;
        $stmt = mysqli_prepare( $conn,"DELETE from ertekeles WHERE mu_id=? AND felhasznalo=?");
        mysqli_stmt_bind_param($stmt, "is", $mu, $user_name );
        $sikeres = mysqli_stmt_execute($stmt);


        include "./connect.php";
        $tomb = array();
        $sql="SELECT COUNT(*) AS 'db' FROM ertekeles WHERE mu_id={$mu};";
        $result=$conn->query($sql);
        if($result->num_rows)
        {
            while($row=$result->fetch_object())
            {
                array_push($tomb,$row);
                            
            }
        }
        $db=$tomb[0]->db;
        echo "db megvan".$db."<br>";
        $tomb = array();
        $sql="SELECT ertekeles FROM ertekeles WHERE mu_id={$mu};";
        $result=$conn->query($sql);
        $n=0;
        $osszeg=0;
        if($result->num_rows)
        {
            while($row=$result->fetch_object())
            {
                $osszeg+=$row->ertekeles;
                $n++;
                            
            }
        }
        echo "osszeg: ".$osszeg."<br>";
        if($n==0){
            $ujatlag=0;
        }else{
            $ujatlag=$osszeg/$n;
        }
        echo "ujatlag megvan".$ujatlag."<br>";
        $stmt = mysqli_prepare($conn, "UPDATE mu SET ertekeles = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "di", $ujatlag, $mu);
        $sikeres = mysqli_stmt_execute($stmt);
        header( 'Location: ../profil.php' );

    }else{
        echo "
        <script>
            alert('Ez nem kéne mehtörténjen, de nem vagy bejelentkezve!');
            window.location.href = '../profil.php';
        </script>
        ";
    }
?>