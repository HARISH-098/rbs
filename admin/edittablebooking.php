<?php
ob_start();
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit table booking- Restaurant Booking Admin Panel</title>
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
                        <h1 class="page-head-line">Update table booking</h1>
                        <h1 class="page-subhead-line">Welcome,table booking</h1>
     <div class="panel-heading">
     </div>
                        <div class="panel-body">
  
                    <form enctype="multipart/form-data" class="forms-sample" id="form" name="form" method="POST" action="">
		
					 <!-- photoupdate(edit) code start-->
					 <?php
					  if (isset($_POST['photoupdate']))
                      {
						   $id=$_GET['id'];
						   $path="1";
						  
					          $path="../image/".$_FILES['file']['name'];
							  if(file_exists("../image/".$_FILES['file']['name']))
                              {
                                echo"<p style=\"color:red; text-align:center; font-weight:bold\">File is not selected or Name Already Exits Please Rename the File and Try Again.</p>";
                            }
                            else
                            {
                                $allowed=array('gif','png','jpg','jpeg','JPG','PNG','GIF','JPEG');
                                $filename=$_FILES['file']['name'];
                                $ext=pathinfo($filename,PATHINFO_EXTENSION);
                                if(!in_array($ext,$allowed))
                                {
                                    echo"<p style=\"color:red; text-align:center; font-weight:bold;\">Not Compatible Format.Please Upload Only Image File.</p>";
                                }
                                
                                
                                else
                                {
                                  move_uploaded_file($_FILES['file']['tmp_name'],"../image/".$_FILES['file']['name']);  
                                }
                                 include('dbcon.php');
                                  $sql="UPDATE tbltablebooking SET photo='$path' where tbltable ='$id';";
                                 if(mysqli_query($con,$sql))
                                {
                                    echo"<h4 style=\"color:green; text-align:center;\">Record Update Successfully!</h4>";
                                    header("Location: manageadmin.php");
                               }								  
                                else
                                {
                                    echo"<h4 style=\"color:red; text-align:center;\">Error</h4>";
                                }
                                
                             }
                    }
                       ?>
                   <!-- phtoupdate code End-->
					 <!-- Edit code start-->
					 <?php
					  if (isset($_POST['btnupdate']))
                      {
						  $tablebookingid=$_GET['tablebookingid'];
						  $tableid=$_POST['tableid'];
						  $username=$_POST['username'];
						  $indate=$_POST['indate'];
                          $bookingprice=$_POST['bookingprice'];
                          $status=$_POST['status'];
                          $cdate=$_POST['cdate'];
						  if(empty($tablebookingid))
						  {
							  echo"<p style=\"color:red; text-align:center; \">Please Enter tablebookingid</p>";
						  }
                          else if(empty($tableid))
                          {
                              echo"<p style=\"color:red; text-align:center; \">Please Enter tableid</p>";
                          }
                          else if(empty($username))
                          {
                              echo"<p style=\"color:red; text-align:center; \">Please Enter username</p>";
                          }
                          else if(empty($indate))
                          {
                              echo"<p style=\"color:red; text-align:center; \">Please Enter indate</p>";
                          }
                          else if(empty($bookingprice))
                          {
                              echo"<p style=\"color:red; text-align:center; \">Please Enter bookingprice</p>";
                          }
                          else if(empty($status))
                          {
                              echo"<p style=\"color:red; text-align:center; \">Please Enter status</p>";
                          }
                          else if(empty($cdate))
                          {
                              echo"<p style=\"color:red; text-align:center; \">Please Enter cdate</p>";
                          }
						 
						  else
						  {
							  include('dbcon.php');
							  $sql="UPDATE tbltablebooking SET tableid='$tableid',username='$username',indate='$indate',bookingprice='$bookingprice',status='$status',cdate='$cdate' where tablebookingid ='$id';";
                              if(mysqli_query($con,$sql))
                              {
								  echo"<h4 style=\"color:green; text-align:center;\">Record Update Successfully!</h4>";
                                  header("Location:managetablebooking.php");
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
	                    $sql="SELECT * FROM tbltablebooking where tablebookingid='$id' ";
						$result=mysqli_query($con,$sql);
						echo"<table class=\"table table-striped table-success\">";
                        while($line=mysqli_fetch_array($result))
                        {	$id=$line['tablebookingid'];
                            $tableid=$line['tableid'];
                            $username=$line['username'];
                            $indate=$line['indate'];
                            $bookingprice=$line['bookingprice'];
                            $status=$line['status'];
                            $cdate=$line['cdate'];
                            echo"<tr><td>tablebookingid</td>";
                            echo"<td>";
			                echo $id;
			                echo"</td>";
			                echo"</tr>";

                            echo"<tr><td>tableid</td>";
			                echo"<td>";
			                echo "<input type=\"text\" id=\"tableid\" name=\"tableid\" class=\"form-control\" value=\"$tableid\">";
			                echo"</td>";
			                echo"</tr>";

                            echo"<tr><td>username</td>";
                            echo"<td>";
                            echo "<input type=\"text\" id=\"username\" name=\"username\" class=\"form-control\" value=\"$username\">";
                            echo"</td>";
                            echo"</tr>";

                            echo"<tr><td>indate</td>";
                            echo"<td>";
                            echo $line['indate'];
                            echo"</td>";
                            echo"</tr>";

                            echo"<tr><td>bookingprice</td>";
                            echo"<td>";
                            echo $line['bookingprice'];
                            echo"</td>";
                            echo"</tr>";

                            echo"<tr><td>status</td>";
                            echo"<td>";
                            echo $line['status'];
                            echo"</td>";
                            echo"</tr>";

                            echo"<tr><td>cdate</td>";
                            echo"<td>";
                            echo $line['cdate'];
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