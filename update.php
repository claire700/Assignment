<?php 
session_start();
if ($_SESSION['manager_name']) {

 ?>
<?php
    include 'connect.php';

$id=$_GET['updateid'];

$sql="select * from item where item_id='$id'";

$res=mysqli_query($con,$sql);

$row=mysqli_fetch_assoc($res);

$name=$row['item_name'];
$quant=$row['quantity'];
$owner=$row['owner_name'];

if (isset($_POST['send'])) {
	$name=$_POST['name'];
	$quant=$_POST['quant'];
	$owner=$_POST['owner'];

$update=mysqli_query($con,"update item set item_name='$name',quantity='$quant',owner_name='$owner' where item_id='$id'");
	

	if ($update) {
		header('location:select.php');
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
	
	<center><fieldset>
		<legend align="center"><b>Update item</b></legend><br>
		<label class="nb"><img src="logo.png">Naeb<span class="span1">.com</span></label>
		<form method="POST">
			<label class="label">item name</label>
		<input type="text" name="name" required value="<?php echo $name ?>"><br><br>
			<label class="label">quantity</label>
		<input type="text" name="quant" required value="<?php echo $quant ?>"><br><br>
		
			<label class="label">owner name</label>
		<input type="text" name="owner" required value="<?php echo $owner ?>"><br><br><br>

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
