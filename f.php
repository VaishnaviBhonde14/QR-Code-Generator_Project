<?php include("connection.php") ; ?>
<?php
// Assuming you have a database connection established in conndb.php
//session_start();


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve user inputs from the form
    $username = $_POST["uname"];
    $sechint = $_POST["hint"];
    $newPassword = $_POST["password"];
    $confirmPassword = $_POST["confirm-password"];

    // Validate user inputs (you can add more validation as per your requirements)

    if (empty($username) || empty($sechint) || empty($newPassword) || empty($confirmPassword)) {
        $error = "Please fill in all the fields.";
    } elseif ($newPassword != $confirmPassword) {
        $error = "Passwords do not match.";
    } else {
        // Check if the username and security hint match in the database
        $query = "SELECT * FROM register WHERE uname = '$username' && hint = '$sechint'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) == 1) {
            // Update the user's password
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $updateQuery = "UPDATE register SET password = '$newPassword' WHERE uname = '$username'";
            mysqli_query($conn, $updateQuery);

            // Redirect to a success page or login page
            header("Location: welcome.php");
            exit();
        } else {
            $error = "Invalid username or security hint.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password Form</title>
    <style>
         body {
   font-family: Arial, sans-serif;
  
   text-align: center;
   background-color: #ccffcc;
  }
  h1 {
   color: blue;
   margin-top: 50px;
  }
  form {
   background-color: #c9181834;
   border-radius: 10px;
   box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
   padding: 20px;
   margin-top: 20px;
   width: 400px;
   margin: auto;
  }
  label {
   display: block;
   margin-top: 20px;
   color: #ccffcc;
   text-align: left;
  }
  input[type="text"], input[type="password"] {
   padding: 10px;
   border: none;
   border-radius: 10px;
   width: 100%;
   margin-top: 5px;
   margin-bottom: 10px;
   box-sizing: border-box;
  }
  button[type="submit"] {
   padding: 10px 20px;
   background-color: #09e476;
   color: #FFF;
   border: none;
   border-radius: 5px;
   cursor: pointer;
   margin-top: 20px;
  }
  button[type="submit"]:hover {
   background-color: #db1515;
  }
    </style>
</head>
<body background="img9.jpg" style="background-repeat:no-repeat;background-size:100% 120%;">
    <h1>Forgot Password</h1>
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <label for="username">Username :</label>
        <input type="text" id="username" name="uname" required placeholder="Enter your username">

        <label for="sechint">Security Hint:</label>
        <input type="text" id="sechint" name="hint" required placeholder="Enter your security hint">

        <label for="password">New Password:</label>
        <input type="password" id="password" name="password" required placeholder="Enter your new password">

        <label for="confirm-password">Confirm New Password:</label>
        <input type="password" id="confirm-password" name="confirm-password" required placeholder="Confirm your new password">

        <a href="login.php"><button type="submit">Reset Password</button></a>

        <?php if (isset($error)) : ?>
            <p><?php echo $error; ?></p>
        <?php endif; ?>
    </form>
</body>
</html>