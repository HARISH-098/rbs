<?php
    ob_start();
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My profile</title>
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
    <!-- /. NAV SIDE  -->
        <div id="page-wrapper" >
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h2>MY PROFILE</h2>   
                        <h5>Welcome</h5>
                        <h3 style="color:green;">Welcome, 
                            <?php
                                    session_start();
                                    if(!isset($_SESSION['admin']))
                                {
                                    header('location:login.php');
                                }
                                else
                                {
                                    echo $_SESSION['admin'];
                                }
                            ?>      
                        </h3>
                    </div>
                    <div class="col-md-12">
                	  <!-- Edit code End-->
					 
					 <form enctype="multipart/form-data" class="forms-sample" id="form" name="form" method="POST" action="">
					 <table class="table table-striped table-success">
					 <?php
					    include('dbcon.php');
                        $un=$_SESSION['admin'];
	                    $sql="SELECT * FROM tbladminreg where username='$un' ";
						$result=mysqli_query($con,$sql);
						echo"<table class=\"table table-striped table-success\">";
                        while($line=mysqli_fetch_array($result))
                        {	$id=$line['adminid'];
                            $name=$line['fullname'];
							$photo=$line['photo'];
							$username=$line['username'];
							$email=$line['emailid'];
							$mobile=$line['mobileno'];
							$regdate=$line['cdate'];
							
							echo"<tr>";
							echo"<tr><td colspan=\"2\">";
			                echo "<img src=\"$photo\" style=\"margin-left:100px;height:200px; width:200px;border-radius:200px;\"  />";
							echo"</td>";
							echo"</tr>";
							
							echo"<tr><td>id</td>";
			                echo"<td>";
			                echo $id;
			                echo"</td>";                    
			                echo"</tr>";

                            echo"<tr><td>Name</td>";
							echo"<td>";
							echo $line['fullname'];
                            echo"</td>";
							echo"</tr>";
							
							echo"<tr><td>User Name</td>";
			                echo"<td>";
			                echo $line['username'];
			                echo"</td>";
			                echo"</tr>";
							
							
							
							echo"<tr><td>Email id</td>";
							echo"<td>";
							echo $line['emailid'];
							echo"</td>";
							echo"</tr>";
							
							echo"<tr><td>Mobile No</td>";
							echo"<td>";
							echo $line['mobileno'];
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

						}
                        echo"</table>";
                       ?>	
                    </div>   
                </div>
            </div>  
        </div>            
                 <!-- /. ROW  -->
     <!-- /. WRAPPER  -->
    <!-- SCRIPTS -AT THE BOTOM TO REDUCE THE LOAD TIME-->
    <?php
        include('footer.php');
    ?>