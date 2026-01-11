<?php
  require 'connection.php';
  if(isset($_POST["submit"]))
  {
	$uname = $_POST["uname"];
	$password = $_POST["psw"];
	$result = mysqli_query($conn, "SELECT * FROM  register WHERE  uname ='$uname'");
	$row = mysqli_fetch_assoc($result);
	if(mysqli_num_rows($result)>0){
		if($password == $row["password"]){
			$_SESSION["login"] = true;
			$_SESSION["id"] = $row["&id"];
			header("Location: welcome.php");
		}
		else{
			echo
			"<script> alert('Wrong Password'); </script>";
		}
	}
        else{
		echo
		"<script> alert('User Not Register') </script>";
	
	  }
		
  }
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login Form</title>
  <style>
		form {
		  
          box-shadow: 0 0 10px rgba(237, 226, 226, 0.3);
		  margin: 120px auto;
		  padding: 100px;
		  max-width: 400px;
                  margin: 0 auto;
                  padding-top: 30px;
		}
		h1 {
		 color: #ec0909;
		 font-size: 50px;
		 margin-bottom: 60px;
		}
		input[type=text], input[type=password] {
			padding: 10px;
                  border-radius: 20px;
			margin: 5px 0 20px 0;
			display: inline-block;
			border: 1px solid #ccc;
			box-sizing: border-box;
			width: 100%;
                  font-size: 15px;
		}
		button {
			background-color: #f7450f;
			font-size: 20px;
			color: white;
			padding: 10px 10px;
			margin: 10px 0;
			border: none;
			cursor: pointer;
			width: 100%;
		}
		button:hover {
			opacity: 0.8;
		}
		.cancelbtn {
			background-color: #20be1b;
		}
		.container {
			padding: 16px;
		}
		span.psw
         {
			text-align: center;
			padding-top: 30px;
            font-size: 20px;	
        }
        
        span.psw a {
                color: #320ff7;
			
		}
		.newuser {
			text-align: center;
			padding-top: 10px;
            font-size: 20px;
		}
		.newuser a {
			color: #e00a0a;
		}
		label{
			font-size: 20px;
            color: #e60d55;
		}
	</style>
</head>
<body background="img3.jpg" style="background-repeat:no-repeat;background-size:100% 120%;"></body>
	<form action="" method="post">
		<div class="container">
            <h1>Login</h1>
			<label for="uname"><b>Username</b></label>
			<input type="text" placeholder="Enter Username" name="uname"  id="uname" required value="">

			<label for="psw"><b>Password</b></label>
			<input type="password" placeholder="Enter Password" name="psw" id="psw" required value="">
		     
		   
			   <button type="submit" name="submit">Login</button>
	        
			<span class="psw"><a href="f.php">Forgot password?</a></span>
		</div>

		<!--<div class="container newuser">
			<span>New user? <a href="registration.php">Create an account</a></span>
		</div>-->
	</form>
</body>
</html>