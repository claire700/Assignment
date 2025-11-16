<?php
include 'connect.php';

if (isset($_GET['deleteid'])) {
	

	$id=$_GET['deleteid'];
	$delete=$con->query("DELETE from item where item_id='$id'");

	if ($delete) {
		header('location:select.php');
	}
}

?>