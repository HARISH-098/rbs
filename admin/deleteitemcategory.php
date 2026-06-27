<?php
	 ob_start();
	 include('dbcon.php');
	 $id=$_REQUEST['id'];
	 $s="delete from  `tblitemcategory` where itemcatid='$id'";
	 if(mysqli_query($con,$s))
	{
		 header("location:manageitemcategory.php",true);
	}
?>