<?php
include 'connect.php';
if (isset($_POST['signup'])) {
	$manager_name=$_POST['manager_name'];
	$password=$_POST['password'];
	$insert=$con->query("INSERT into manager(manager_name,password)values('$manager_name','$password')");
	
	if ($insert) {
		
		header('location:index.php');
	}

}


?>


<!DOCTYPE html>
<html>
<head>
	<title></title><link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<label class="nb"><img src="logo.png">Naeb<span class="span1">.com</span></label>
	<center>
	<fieldset>
		<legend align="center"><b>Register here</b></legend><br>
				<label class="nb"><img src="logo.png">Naeb<span class="span1">.com</span></label>
		<form method="POST" autocomplete="off">
			<br>
		<label class="label" style="margin-left: -165px;">MANAGER NAME:</label><br>
		<input type="text" name="manager_name" placeholder="Enter Username" required>
		<br><br><br>
		<label class="label" style="margin-left: -205px;">PASSWORD:</label><br>
		<input type="password" name="password" placeholder="Enter Password" required>
		<br><br><br>
		<input type="submit" name="signup" value="Register">
			
		</form>
	</fieldset>
</center>
</body>
</html>