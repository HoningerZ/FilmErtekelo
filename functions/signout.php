<?php
session_start();
unset($_SESSION["felhasznalo"]);
session_destroy();
header("Location: ../");
exit();
?>
