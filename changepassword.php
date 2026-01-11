

<!DOCTYPE html>
<head>
    <title>
        change password Form
    </title>
    <style>
       form{
        
            background:"transperent";
            box-shadow: 0 0 10px rgba(237, 226, 226, 0.3);
			margin: 120px auto;
			padding: 100px;
			max-width: 400px;
            margin: 0 auto;
            padding-top: 30px;
       }
       h1{
            text-align: center;
            padding-top: 30px;
            font-size: 40px;
            color: rgb(236, 223, 223);
        }
        label{
			font-size: 20px;
            color: #06e96c;
		}
        button {
			background-color: #320ff7;
			font-size: 20px;
			color: white;
			padding: 10px 10px;
			margin: 10px 0;
			border: none;
			cursor: pointer;
			width: 100%;
		}
        input[type="password"] {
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
		span{
			font-size: 16px;
		}
    </style>
</head>
<body background="img9.jpg" style="background-repeat:no-repeat;background-size:100% 200%;">

<form action="" method="post">

    <h1>Change PassWord</h1>
	

<label for="password">Old Password:</label>
<input type="password" placeholder="Enter old password" id="oldpassword" name="op" required><br>


<label for="password">New Password:</label>
<input type="password" placeholder="Enter new password" id="newpassword" name="np" required><br>

<label for="confirm_password">Confirm Password:</label>
<input type="password" placeholder="Enter confirm Password" id="confirm_password" name="c_np" required><br>

    <button type="submit">Submit</button><br><br>
	<span>After change password: <a href="http://localhost/QR/welcome.php">HomePage</a></span>
</form>
</body>

 


