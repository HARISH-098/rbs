<?php
ob_start();
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Update Profile</title>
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
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <h1 class="page-head-line">Update Profile</h1>
                        <h1 class="page-subhead-line">Welcome, </h1>
                        <h3 style="color:green;">Welcome, 
                            <?php
                                    if(!isset($_SESSION['user']))
                                {
                                    header('location:login.php');
                                }
                                else
                                {
                                    echo $_SESSION['user'];
                                }
                            ?>      
                        </h3>
     <div class="panel-heading">
     </div>
                        <div class="panel-body">
  
                    <form enctype="multipart/form-data" class="forms-sample" id="form" name="form" method="POST" action="">
		
					 <!-- photoupdate(edit) code start-->
					<?php
					    if (isset($_POST['photoupdate']))
                        {
                            $un=$_SESSION['user'];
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
                                    include('dbcon.php');
                                    $sql="UPDATE tbluser SET photo='$path' where username ='$un';";
                                    if(mysqli_query($con,$sql))
                                    {
                                        echo"<h4 style=\"color:green; text-align:center;\">Record Update Successfully!</h4>";
                                        header("Location: myprofile.php");
                                    }								  
                                    else
                                    {
                                        echo"<h4 style=\"color:red; text-align:center;\">Error</h4>";
                                    }
                                
                                }
                            }
                        }
                    ?>
                   <!-- phtoupdate code End-->
					 <!-- Edit code start-->
					<?php
					    if (isset($_POST['btnupdate']))
                        {
                            $un=$_SESSION['user'];
                            $name=$_POST['name'];
                            $email=$_POST['emailid'];
                            $mobile=$_POST['mobileno'];
                            if(empty($name))
                            {
                                echo"<p style=\"color:red; text-align:center; \">Please Enter Name</p>";
                            }
                            else if(empty($email))
                            {
                                echo"<p style=\"color:red; text-align:center; \">Please Enter Email Id</p>";
                            }
                            else if(empty($mobile))
                            {
                                echo"<p style=\"color:red; text-align:center; \">Please Enter Mobile No</p>";
                            }
                            else
                            {
                                include('dbcon.php');
                                $sql="UPDATE tbluser SET fullname='$name',emailid='$email',mobileno='$mobile' where username ='$un';";
                                if(mysqli_query($con,$sql))
                                {
                                    echo"<h4 style=\"color:green; text-align:center;\">Record Update Successfully!</h4>";
                                    header("Location:myprofile.php");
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
						$un=$_SESSION['user'];
	                    $sql="SELECT * FROM tbluser where username='$un' ";
						$result=mysqli_query($con,$sql);
						echo"<table class=\"table table-striped table-success\">";
                        while($line=mysqli_fetch_array($result))
                        {	$id=$line['userid'];
                            $name=$line['fullname'];
							$photo=$line['photo'];
							$username=$line['username'];
							$email=$line['emailid'];
							$mobile=$line['mobileno'];
							$regdate=$line['cdate'];
							
							echo"<tr>";
							echo"<tr><td colspan=\"2\">";
			                echo "<img src=\"$photo\" class=\"p\" style=\"margin-left:200px;height:200px; width:200px;border-radius:200px;\" />";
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

                            echo"<tr><td>Name</td>";
							echo"<td>";
							echo"<input type=\"text\" id=\"name\" name=\"name\" class=\"form-control\" value=\"$name\" />";
                            echo"</td>";
							echo"</tr>";
							
							echo"<tr><td>User Name</td>";
			                echo"<td>";
			                echo $line['username'];
			                echo"</td>";
			                echo"</tr>";
							
							
							
							echo"<tr><td>Email id</td>";
							echo"<td>";
							echo"<input type=\"text\" id=\"emailid\" name=\"emailid\" class=\"form-control\"  value=\"$email\"/>";
							echo"</td>";
							echo"</tr>";
							
							echo"<tr><td>Mobile No</td>";
							echo"<td>";
							echo"<input type=\"text\" id=\"mobileno\" name=\"mobileno\" class=\"form-control\"  value=\"$mobile\"/>";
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