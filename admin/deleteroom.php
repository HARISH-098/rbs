<?php
	 ob_start();
	 include('dbcon.php');
	 $id=$_REQUEST['id'];
	 $s="delete from  `tblroom` where roomid='$id'";
	 if(mysqli_query($con,$s))
	{
		 header("location:manageroom.php",true);
	}
?>