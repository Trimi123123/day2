
<?php

$host = "localhost";
$user = "root";
$psw = "";
$dbname = "day2";


try{
  $conn = new PDO ("mysql:host=$host;" , $user ,$psw);

  echo"connected";
}catch(Exeption $e){

   echo "not connected";
}


?>




