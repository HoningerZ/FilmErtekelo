<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header( 'Location: ../fooldal.php' );
    exit;
}

$ertekeles=$_POST["rating"];
$id=$_POST["dolog_id"];
session_start();
if (isset($_SESSION["felhasznalo"])) {
    $user_name = $_SESSION["felhasznalo"]->felhasznalonev;
    }



if(!empty($ertekeles) && !empty($id)){
    include "./connect.php";
    $tomb = array();
    $sql="SELECT COUNT(*) AS 'db' FROM ertekeles WHERE mu_id={$id} AND felhasznalo='{$user_name}';";
    $result=$conn->query($sql);

    
    if ($result) {
        $row = $result->fetch_assoc();
        $van_db = $row['db']; 
    }

    if($van_db>0){
        $stmt = mysqli_prepare( $conn,"DELETE from ertekeles WHERE mu_id=? AND felhasznalo=?");
        mysqli_stmt_bind_param($stmt, "is", $id, $user_name );
        $sikeres = mysqli_stmt_execute($stmt);
    }

    $stmt = mysqli_prepare( $conn,"INSERT INTO ertekeles(felhasznalo, mu_id, ertekeles) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sid", $user_name, $id, $ertekeles);
    $sikeres = mysqli_stmt_execute($stmt);
    $tomb = array();
        $sql="SELECT ertekeles FROM ertekeles WHERE mu_id={$id};";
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
        mysqli_stmt_bind_param($stmt, "di", $ujatlag, $id);
        $sikeres = mysqli_stmt_execute($stmt);



    

    

    header( 'Location: ../fooldal.php' );
    
}else{

}
?>