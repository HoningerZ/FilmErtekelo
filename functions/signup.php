<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header( 'Location: ../regisztracio.php' );
    exit;
}

    if (!empty($_POST['username'])&&!empty($_POST['password'])&&!empty($_POST['password2'])&&!empty($_POST['email'])&&!empty($_POST['phone'])&&!empty($_POST['name'])) {
        $felhasznalo=$_POST['username'];
        $nev=$_POST['name'];
        $jelszo=$_POST['password'];
        $jelszo2=$_POST["password2"];
        if($jelszo!=$jelszo2){
            echo "
            <script>
                alert('A 2 jelszó nem egyezik.');
                window.location.href = '../regisztracio.php';
            </script>
            ";
            exit;
        }
        $email=$_POST['email'];
        $telefon=$_POST['phone'];
        $crypted=password_hash($jelszo,PASSWORD_DEFAULT);

        include 'connect.php';
        $sql="SELECT felhasznalonev FROM felhasznalo";
        $result=$conn->query($sql);
        $van=false;
        if($result->num_rows)
        {
            while($row=$result->fetch_object())
            {
                if ($row->felhasznalonev==$felhasznalo) {
                    $van=true;
                    break;
                }
                         
            }
        }
        if ($van) {
  
            echo "
            <script>
                alert('Ez a felhasználónév már foglalt.');
                window.location.href = '../regisztracio.php';
            </script>
            ";

        }
        else{
            $stmt = mysqli_prepare( $conn,"INSERT INTO felhasznalo(felhasznalonev, nev, email, jelszo, telefon) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssss", $felhasznalo, $nev, $email, $crypted, $telefon );
            $sikeres = mysqli_stmt_execute($stmt);
            header( 'Location: ../index.php' );
            return $sikeres;
        }
    }
    else{

        echo "
        <script>
            alert('Töltsön ki minden mezőt.');
            window.location.href = '../regisztracio.php';
        </script>
        ";
        
    }




?>