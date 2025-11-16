<?php
include 'connect.php';
session_start();
if (isset($_POST['login'])) {
	
	
	$manager_name=$_POST['manager_name'];
	$password=$_POST['password'];

	$select=$con->query("SELECT * from manager where manager_name='$manager_name' AND password='$password'");
    $row=mysqli_fetch_array($select);
    if (is_array($row)) {
    	
    	$_SESSION['manager_name']=$row['manager_name'];
    	$_SESSION['password']=$row['password'];
    }
    else{
    	echo "<script>alert('user not found')</script>";
    }
    if (isset($_SESSION['manager_name'])) {
    	
    	header("location: select.php");
    }
}

?>
<!DOCTYPE html>
<html>
<head>
	<title></title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<label class="nb"><img src="logo.png">Naeb<span class="span1">.com</span></label>
	<center>
	<fieldset>
		<legend align="center"><b>Login here</b></legend><br>
		
		<label class="nb"><img src="logo.png">Naeb<span class="span1">.com</span></label>
		<form method="POST" autocomplete="off">

		<label class="label" style="margin-left: -165px;">MANAGER NAME:</label><br>
		<input type="text" name="manager_name" placeholder="Enter Username" required>
		<br><br><br>
		<label class="label" style="margin-left: -205px;">PASSWORD:</label><br>
		<input type="password" name="password" placeholder="Enter Password" required>
		<br><br><br>
		<input type="submit" name="login" value="login"><br><br>
		<span class="span">I don't have an account?</span><br><br>

		&nbsp;&nbsp;
		<a href="signup.php"><input type="button" value="Create account"></a>
			
		</form>
	</fieldset>
</center>

</body>
</html>