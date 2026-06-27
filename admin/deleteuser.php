<?php
	 ob_start();
	 include('dbcon.php');
	 $id=$_REQUEST['id'];
	 $s="delete from  `tbluser` where userid='$id'";
	 if(mysqli_query($con,$s))
	{
		 header("location:manageuser.php",true);
	}
?>