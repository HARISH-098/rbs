<?php
	 ob_start();
	 include('dbcon.php');
	 $id=$_REQUEST['id'];
	 $s="delete from  `tbltable` where tableid='$id'";
	 if(mysqli_query($con,$s))
	{
		 header("location:managetable.php",true);
	}
?>