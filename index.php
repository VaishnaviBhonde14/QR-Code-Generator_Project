<?php
$f = "visit.php";
if(!file_exists($f)){
	touch($f);
	$handle =  fopen($f, "w" ) ;
	fwrite($handle,0) ;
	fclose ($handle);
}
 
include('libs/phpqrcode/qrlib.php'); 

function getUsernameFromEmail($email) {
	$find = '@';
	$pos = strpos($email, $find);
	$username = substr($email, 0, $pos);
	return $username;
}

if(isset($_POST['submit']) ) {
	$tempDir = 'temp/'; 
	$name = $_POST['mail'];
	
	$filename =($name);
	$body =  $_POST['msg'];
	$codeContents = 'mailto:'.$name.'?subject='.urlencode($subject).'&body='.urlencode($body); 
	QRcode::png($codeContents, $tempDir.''.$filename.'.png', QR_ECLEVEL_L, 5);
}
?>

<!DOCTYPE html>
<html lang="en-US">
	<head>
	<title>(QR) Code Generator</title>
	<link rel="stylesheet" href="libs/css/bootstrap.min.css">
	<link rel="stylesheet" href="libs/style.css">
	<script src="libs/navbarclock.js"></script>
	<style>
		h1{
			font-size:28px; 
			color:#fff;  
			position:relative; 
			left: 38%;
		}
		.input-field{
			border: 3px groove rgb(120, 156, 214);
          	border-radius: 10px;
         	width: 25em;
        	padding: .5em 2em 2em 2em;
	        margin:1em 5em 5em 3em;
	        height:30em;
		}
		.qr-field{
			border: 3px groove cornflowerblue;
	        border-radius: 10px;
	        width: 24em;
	        height:25em;
	        padding: .5em 2em 2em 2em;
	        margin:-31em 3em 5em;
	        float:right;
			text-align:center;
		}
		.qrframe{
			border:2px solid black; 
			width:210px; 
			height:210px; 
			position:relative; 
			left:12%;
		}
	</style>
	</head>
	<body style="background-color:#e0ffff">
		<nav class="navbar-inverse" style="background-color:gray" role="navigation">
			<a href ="logout.php"><button style="background-color: #fff;  width: 7%; position:absolute; right:0px; ">Logout</button></a>
            <h1>QR Code Generator</h1>
		</nav>
		<div class="myoutput">
			<div class="input-field" >
				<h3>Please Fill-out All Fields</h3>
				<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" >
					<div class="form-group">
						<label style="font-size:15px;">Name</label>
						<input type="name" class="form-control" name="mail" style="width:20em;" placeholder="Enter your Name" value="<?php echo @$email; ?>" required />
					</div>
					
					<div class="form-group">
						<label style="font-size:15px;">Text</label>
						<textarea rows="9" cols="30" type="text" class="form-control" name="msg" style="width:20em;" value="<?php echo @$body; ?>" required pattern="[a-zA-Z0-9 .]+" placeholder="Enter your message"></textarea>
					</div>
					<div class="form-group">
						<input type="submit" name="submit" class="btn btn-primary submitBtn" style="width:20em; margin:0;" />
					</div>
				</form>
			</div>
			<?php
			if(!isset($filename)){
				$filename = "author";
			}
			?>
			<div class="qr-field">
				<h2 style="text-align:center">QR Code Result: </h2>
			
					<div class="qrframe">
							<?php echo '<img src="temp/'. @$filename.'.png" style="width:200px; height:200px;"><br>'; ?>
					</div>
					<a class="btn btn-primary submitBtn" style="width:210px; margin:6px 0;" href="download.php?file=<?php echo $filename; ?>.png ">Download QR Code</a>
			</div>
		</div>
             
	</body>
	<footer></footer>
</html>