<?php
ob_start();
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit table- Restaurant Booking Admin Panel</title>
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
                        <h1 class="page-head-line">Update table</h1>
                        <h1 class="page-subhead-line">Welcome,table</h1>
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
                                  $sql="UPDATE tbltable SET photo='$path' where tbltable ='$id';";
                                 if(mysqli_query($con,$sql))
                                {
                                    echo"<h4 style=\"color:green; text-align:center;\">Record Update Successfully!</h4>";
                                    header("Location: managetable.php");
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
						  $id=$_GET['id'];
						  $persons=$_POST['persons'];
						  $deposite=$_POST['deposite'];
                          if(empty($deposite))
						  {
							  echo"<p style=\"color:red; text-align:center; \">Please Enter deposite</p>";
						  }
						  else if(empty($persons))
						  {
							  echo"<p style=\"color:red; text-align:center; \">Please Enter persons</p>";
						  }
						  else
						  {
							  include('dbcon.php');
							  $sql="UPDATE tbltable SET persons='$persons',deposite='$deposite' where tableid ='$id';";
                              if(mysqli_query($con,$sql))
                              {
								  echo"<h4 style=\"color:green; text-align:center;\">Record Update Successfully!</h4>";
                                  header("Location:managetable.php");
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
	                    $sql="SELECT * FROM tbltable where tableid='$id' ";
						$result=mysqli_query($con,$sql);
						echo"<table class=\"table table-striped table-success\">";
                        while($line=mysqli_fetch_array($result))
                        {	$id=$line['tableid'];
                            $description=$line['description'];
							$persons=$line['persons'];
							$deposite=$line['deposite'];
							$photo=$line['photo'];
							$cdate=$line['cdate'];
							
							echo"<tr>";
							echo"<tr><td colspan=\"2\">";
			                echo "<img src=\"$photo\" class=\"p\"  />";
							echo"</td>";
							echo"<td>";
							echo "Change Photo :  <input type=\"file\" name=\"file\" id=\"file\" class=\"file\" value=\"\">";
							echo "<input type=\"submit\" name=\"photoupdate\" id=\"photoupdate\" value=\"Update\"   class=\"btn btn-success photoupdate\">";
							echo"</td>";
							echo"</tr>";
							
							echo"<tr><td>id</td>";
			                echo"<td>";
			                echo $id;
			                echo"</td>";
			                echo"</tr>";
							
							echo"<tr><td>persons</td>";
			                echo"<td>";
			                echo "<input type=\"text\" id=\"persons\" name=\"persons\" class=\"form-control\" value=\"$persons\">";
			                echo"</td>";
			                echo"</tr>";
							
							
							
							echo"<tr><td>deposite</td>";
							echo"<td>";
							echo "<input type=\"text\" id=\"deposite\" name=\"deposite\" class=\"form-control\" value=\"$deposite\"/>";
							echo"</td>";
							echo"</tr>";
							
							echo"<tr><td>Regdate</td>";
			                echo"<td>";
			                echo $line['cdate'];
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