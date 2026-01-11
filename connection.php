<?php
//error_reporting(0);
  session_start();
  $servername = "localhost";
  $username = "root";
  $password ="";
  $dbname ="db_connection";

  $conn = mysqli_connect($servername, $username, $password, $dbname);

  
  if($conn){
   // echo "Connection Ok";
  }
  else{
    echo "Connection failed";
  }

?>
