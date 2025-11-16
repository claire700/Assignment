<?php 
session_start();
if ($_SESSION['manager_name']) {
	
 ?>
<?php
include 'connect.php';

if (isset($_POST['send'])) {
	
	 $name=$_POST['name'];
	 $quantity=$_POST['quant'];
	  $owner=$_POST['owner'];


	  $sql=mysqli_query($con,"insert into `item`(item_name,quantity,owner_name) values('$name','$quantity','$owner')");
	  if ($sql) {
	  	header('location:select.php');
	  }
else{
	die(mysqli_error($con));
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
		<legend align="center"><b>New item</b></legend><br>
		<label class="nb"><img src="logo.png">Naeb<span class="span1">.com</span></label>
		<form method="POST" autocomplete="off">
			<label class="label" style="margin-left: -170px;">ITEM NAME:</label><br>
		<input type="text" name="name" required placeholder="Enter item name"><br><br>
			<label class="label" style="margin-left: -180px;">QUANTITY:</label><br>
		<input type="text" name="quant" required placeholder="Enter item quantity"><br><br>
		
			<label class="label" style="margin-left: -150px;">OWNER NAME:</label><br>
		<input type="text" name="owner" required placeholder="Enter item owner"><br><br><br>

		<input type="submit" name="send" value="submit">
			
		</form>
	</fieldset>
</center>

</body>
</html>

<?php 
}
else{
	header('location:index.php');
}

 ?>