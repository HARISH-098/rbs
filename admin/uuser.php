<?php
	 ob_start();
	 include('dbcon.php');
	 $id=$_REQUEST['id'];
	 $s="update tbluser set status=1 where userid='$id'";
	 if(mysqli_query($con,$s))
	{
		 header("location:blockuser.php",true);
	}
?>