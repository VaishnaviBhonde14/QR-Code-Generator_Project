<?php
   require 'connection.php';
   if($_SERVER['REQUEST_METHOD']=="POST")
   {

	$fname   = $_POST['fullname'];
	$email   = $_POST['email'];
	$mobilno = $_POST['mobilno'];
	$address = $_POST['address'];
	$gender  = $_POST['gender'];
	$uname  =  $_POST['username'];
	$pwd     = $_POST['password'];
	$cpwd    = $_POST['confirmpassword'];
	$hint    = $_POST['hint'];
    
	$duplicate = mysqli_query($conn,"SELECT * FROM register WHERE uname ='$username' OR email = '$email'");
	if(mysqli_num_rows($duplicate)>0){
		echo 
		"<script> alert('Username or Email has Already taken');</script>";
	}
	else{
		if($pwd  == $cpwd){
			$query = "INSERT INTO  register values('','$fname','$email','$mobilno','$address','$gender','$uname','$pwd','$cpwd','$hint')";
			
	        $data = mysqli_query($conn,$query);
			echo
			"<script> alert('Registration Successful'); </script>";
			//header("Location: login.php");
		}
		else{
			echo
			"<script> alert('Password Dose Not Match'); </script>";
		}
	}
}
?>


<!DOCTYPE html>

<html>
<head>
	<title> Registration Form</title>
	<style>
		body {
		    font-family: Arial, sans-serif;
			background-image: url(img6.jpg);
		}
		form {
			background:"transperent";
			padding: 50px;
			border-radius: 10px;
			box-shadow: 0 0 10px rgba(19, 19, 19, 0.3);
			max-width: 400px;
			margin: 0 auto;
		}
		input[type="text"], input[type="email"], input[type="password"] {
			display: block;
			width: 100%;
			padding: 10px;
			margin-bottom: 5px;
			border-radius: 10px;
			border: none;
			box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
			font-size: 16px;
			font-family: Arial, sans-serif;
			color: #555;
		}
	    button{
			background-color: #030b13;
			color: white;	
			padding: 10px 20px;
			border: none;
			border-radius: 5px;
			cursor: pointer;
		}
		label {
			display: block;
			font-size: 20px;
			font-family: Arial, sans-serif;
			color: #06e4e4;
			margin: bottom;
		}
		h2 {
			font-size: 30px;
			font-family: Arial, sans-serif;
			color: #1d65f6;
			text-align: center;
			margin: bottom;
		}
	</style>
<html>
<body background="img6.jpg" style="background-repeat:no-repeat;background-size:100% 100%;">
		<form action="" method="POST" >
			<h2>New User Registration</h2>
			
			<label for="fullname">Full Name:</label>
			<input type="text" placeholder="Enter Full Name" id="fullname1" name="fullname" ><br>
                        <label for="email">Email:</label>
			<input type="text" placeholder="Enter email id " id="email1" name="email" required><br>
			<label for="mobilno">Mobile No:</label>
			<input type="text" placeholder="Enter Full Name" id="mobilno1" name="mobilno" required><br>
	
			<label for="address">Address:</label>
			<textarea class="textarea" rows="5" cols="54" placeholder="Enter Address " id="address1" name="address" required></textarea><br>
	
			<label for="gender">Gender:</label>
			<input type="radio" name="gender" id="male1"  value="m" required>
			<span id="male" style="font-size: 20px;">Male</span>
			<input type="radio" name="gender" id="Female1" value="f" required>
			<span id="Female" style="font-size: 20px;">Female</span>
	
			<label for="username">Username:</label>
			<input type="text" placeholder="Enter Username" id="username" name="username" required><br>

			
			<label for="password">Enter Password:</label>
			<input type="password" placeholder="Enter Password" id="password" name="password" required><br>
	         
			<label for="conformpassword">Conform Password:</label>
			<input type="password"placeholder=" Enter Confirm Password" id="confirmpassword" name="confirmpassword" required><br>
	      
			<label for="security-question">Security Question:</label>
              <select id="security-question" name="security-question"  style="width: 420px; height: 45px; ">
                <option value="Choose Hint Question" style="font-size: 15px;">Choose Hint Question</option>
                <option value="What was your childhood nickname?" style="font-size: 15px;">What was your childhood nickname?</option>
                <option value="What is your favorite place?" style="font-size: 15px;">What is your favorite place?</option>
                <option value="What is your favorite color?" style="font-size: 15px;">What is your favorite color?</option><br>
             </select><br><br>
            <label for="hint answer">Hint answer:</label>
            <input type="text" size="10" name="hint">
	  
			<button type="submit"  name="register">Register</button><br>
	        <span>After registration: <a href="http://localhost/QR/login.php" style="color:white;">Login</a></span>		
		</form>
</body>
</html>

