<?php
 require 'connection.php';
 if(!empty($_SESSION["id"])){
    $id = $_SESSION["id"];
    $result = mysqli_query($conn, "SELECT * FROM register WHERE id = &id");
    $row = mysqli_fetch_assoc($result);
 }
 else{
     //header("Location: login.php");
 }
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="urf-8">
    <title>Index</title>
    <style>
        body{
            text-align: center;
            background-image: url("img9.jpg");
        }
        a button{
            background-color: #05a812da;
            font-size: 25px;
            color: white;
            padding: 10px 10px;
            margin: 10px 0;
            border: none;
            cursor: pointer;
            width: 20%;
        }
    </style>
</head>
<body >
    <h1 style="color:#fff;">Welcome <? echo $row["name"]; </h1>
    <p style ="color:#fff;">Create your QR code and share the importand data through QR code</p><br><br>
    <a href="index.php"><button>Generate QR code</button></a>
</body>
</html>