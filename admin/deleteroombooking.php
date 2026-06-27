<?php
	 ob_start();
	 include('dbcon.php');
	 $id=$_REQUEST['id'];
	 $s="delete from tblroombooking where roombookingid='$id'";
	 if(mysqli_query($con,$s))
	{
		 header("location:manageroombooking.php",true);
	}
?>