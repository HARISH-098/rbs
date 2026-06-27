<?php
	 ob_start();
	 include('dbcon.php');
	 $id=$_REQUEST['id'];
	 $s="delete from tbladminreg where adminid='$id'";
	 if(mysqli_query($con,$s))
	{
		 header("location:manageadmin.php",true);
	}
?>