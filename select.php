<?php 
session_start();
if ($_SESSION['manager_name']) {


 ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<link rel="stylesheet" type="text/css" href="style.css">
	<style type="text/css">
		
	.new{
		height: 40px;
		background: blue;
		border: none;
		border-radius: 5px;
		color: white;
	}

	.new:hover{
	   background: white;
	   border: 2px solid black;
	   color: black;
    }
    
    input[type='button']{
      width: 9%;
     }

     .oper{
     	width: 45%;
     	background-color: green;
     	border: none;
     	border-radius: 4px;
     	color: white;
     	height: 25px;
     }

     .opera{
     	width: 45%;
     	background-color: red;
     	border: none;
     	border-radius: 4px;
     	color: white;
     	height: 25px;
     }

     a{
     	color: white;
     }

    
   	
</style>
</head>
<body>


<div><label class="nb"><img src="logo.png">Naeb<span class="span1">.com</span></label></div>

<table border="0" cellpadding="3" align="center">

	<h1 align="center">Our items</h1>
	
	<tr>
	<th bgcolor="dodgerblue">item_id</th>
	<th bgcolor="dodgerblue">item_name</th>
	<th bgcolor="dodgerblue">quantity</th>
	<th bgcolor="dodgerblue">owner_name</th>
	<th bgcolor="dodgerblue">operation</th>
	</tr>

    <?php
 
    include 'connect.php';

     $select=mysqli_query($con,"SELECT * FROM item");
	 if($select){
     while ($row=mysqli_fetch_assoc($select)) {

     	$id=$row['item_id'];
     	$name=$row['item_name'];
     	$quant=$row['quantity'];
     	$owner=$row['owner_name'];


     	echo "

     	 <tr>
     	
     	<td bgcolor='#ddd'>$id</td>
     	<td bgcolor='#ddd'>$name</td>
     	<td bgcolor='#ddd'>$quant</td>
     	<td bgcolor='#ddd'>$owner</td>
     	<td bgcolor='#ddd'>
     	    &nbsp;&nbsp;<button style='color: red;' class='opera'><a href='delete.php? deleteid=$id'>delete</a></button>
<button style='color: indigo;' class='oper'>     		<a href='update.php? updateid=$id'>update</a></button>

     	</td>


     </tr>

     	";

     	 }
	}
     	
     ?>

  

	


    
<a href="insert.php"><input type="button" value="new item" class="new"></a>
&nbsp;&nbsp;
<a href="logout.php"><input type="button" value="logout" class="new"></a>

</body>
</html>

<?php 

}
else{
	header('location:index.php');
}
 ?>



  
