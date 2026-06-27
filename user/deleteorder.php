<?php
	 ob_start();
	 include('dbcon.php');
	 $id=$_REQUEST['id'];
	 $s="delete from tblcart where id='$id'";
	 if(mysqli_query($con,$s))
	{
		 header("location:createorder.php",true);
	}
?>