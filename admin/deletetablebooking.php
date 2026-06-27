<?php
	 ob_start();
	 include('dbcon.php');
	 $id=$_REQUEST['id'];
	 $s="delete from  `tbltablebooking` where tablebookingid='$id'";
	 if(mysqli_query($con,$s))
	{
		 header("location:managetablebooking.php",true);
	}
?>