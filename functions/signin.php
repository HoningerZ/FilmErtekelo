<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header( 'Location: ../index.php' );
    exit;
}

session_start();
    include 'connect.php';
    $users=array();
    $jelszo=$_POST['jelszo'];
    $email=$_POST['email'];
    $sql="SELECT * FROM felhasznalo";
    $result=$conn->query($sql);
    if($result->num_rows)
    {
        while($row=$result->fetch_object())
        {
            array_push($users,$row);
                         
        }
    } 
    $mindenjo=false;
    foreach ($users as $elem) {
        if ($elem->email==$email) {
            
            if (password_verify($jelszo,$elem->jelszo)) {
                $mindenjo=true;
                $_SESSION["felhasznalo"] = $elem;
                header( 'Location: ../fooldal.php' );
                break;
            }  
        }
        
         
            
    }
    if (!$mindenjo) {
        echo "
        <script>
            alert('Nem megfelelő email vagy jelszó.');
            window.location.href = '../index.php';
        </script>
        ";   
    }

?>