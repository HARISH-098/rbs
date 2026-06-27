<?php
ob_start();
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit item booking- Restaurant Booking Admin Panel</title>
	<!-- BOOTSTRAP STYLES-->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
     <!-- FONTAWESOME STYLES-->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
     <!-- MORRIS CHART STYLES-->
    <link href="assets/js/morris/morris-0.4.3.min.css" rel="stylesheet" />
        <!-- CUSTOM STYLES-->
    <link href="assets/css/custom.css" rel="stylesheet" />
     <!-- GOOGLE FONTS-->
   <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
</head>
<body>
    <div id="wrapper">
    <?php
	include('header.php');
?>
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="page-head-line">Update Item Booking</h1>
                        <h1 class="page-subhead-line">Welcome, Item Booking </h1>
     <div class="panel-heading">
     </div>
                        <div class="panel-body">
  
                    <form enctype="multipart/form-data" class="forms-sample" id="form" name="form" method="POST" action="">
		
					 <!-- Edit code start-->
					 <?php
					  if (isset($_POST['btnupdate']))
                      {
						  $id=$_GET['id'];
						  $username=$_POST['username'];
						  $indate=$_POST['indate'];
						  $bookingprice=$_POST['bookingprice'];
						  if(empty($username))
						  {
							  echo"<p style=\"color:red; text-align:center; \">Please Enter Name</p>";
						  }
						  else if(empty($indate))
						  {
							  echo"<p style=\"color:red; text-align:center; \">Please Enter Email Id</p>";
						  }
						  else if(empty($bookingprice))
						  {
							  echo"<p style=\"color:red; text-align:center; \">Please Enter Mobile No</p>";
						  }
						  else
						  {
							  include('dbcon.php');
							  $sql="UPDATE tblmenuitembooking SET username='$username',indate='$indate',bookingprice='$bookingprice' where itembookingid='$id';";
                              if(mysqli_query($con,$sql))
                              {
								  echo"<h4 style=\"color:green; text-align:center;\">Record Update Successfully!</h4>";
                                  header("Location:manageitembooking.php");
								  echo'<script>clearinputs();</script>';
							  }								  
							  else
							  {
								  echo"<h4 style=\"color:red; text-align:center;\">Error</h4>";
							  }
						 }
					  }						  
					?>
					  <!-- Edit code End-->
					 
					 <form enctype="multipart/form-data" class="forms-sample" id="form" name="form" method="POST" action="">
					 <table class="table table-striped table-success">
					 <?php
					    include('dbcon.php');
						$id=$_GET['id'];
	                    $sql="SELECT * FROM tblmenuitembooking where itembookingid='$id' ";
						$result=mysqli_query($con,$sql);
						echo"<table class=\"table table-striped table-success\">";
                        while($line=mysqli_fetch_array($result))
                        {	$id=$line['itembookingid'];
                            $itemid=$line['itemid'];
							$username=$line['username'];
							$indate=$line['indate'];
							$bookingprice=$line['bookingprice'];
							$status=$line['status'];
							$regdate=$line['cdate'];
							
							
							echo"<tr><td>id</td>";
			                echo"<td>";
			                echo $id;
			                echo"</td>";
			                echo"</tr>";

                            echo"<tr><td>username</td>";
							echo"<td>";
							echo"<input type=\"text\" id=\"username\" name=\"username\" class=\"form-control\" value=\"$username\" />";
                            echo"</td>";
							echo"</tr>";
							
							
                            echo"<tr><td>indate</td>";
							echo"<td>";
							echo"<input type=\"text\" id=\"indate\" name=\"indate\" class=\"form-control\" value=\"$indate\" />";
                            echo"</td>";
							echo"</tr>";
							
							
							
							
							echo"<tr><td>bookingprice</td>";
							echo"<td>";
							echo"<input type=\"text\" id=\"bookingprice\" name=\"bookingprice\" class=\"form-control\"  value=\"$bookingprice\"/>";
							echo"</td>";
							echo"</tr>";
							
							
							echo"<tr><td>Regdate</td>";
			                echo"<td>";
			                echo $line['cdate'];
                            echo"</td>";
			                echo"</tr>";
							
							echo"<tr><td>Status</td>";
			                echo"<td>";
			                echo $line['status'];
			                echo"</td>";
			                echo"</tr>";
							
							echo"<td>";
							echo"<input type=\"submit\" id=\"btnupdate\" name=\"btnupdate\" value=\"Update\" class=\"btn btn-success\"/>";
							echo"</td>";
						 echo"</tr>";
						}
                        echo"</table>";
                       ?>			
					 
                    </div>
                </div>              
               </div>
            </div>     
           <!-- /. ROW  -->            
           <?php
	include('footer.php');
?>