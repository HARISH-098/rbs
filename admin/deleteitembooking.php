<?php
	 ob_start();
	 include('dbcon.php');
	 $id=$_REQUEST['id'];
	 $s="delete from `tblmenuitembooking` where itembookingid='$id'";
	 if(mysqli_query($con,$s))
	{
		 header("location:manageitembooking.php",true);
	}
?>