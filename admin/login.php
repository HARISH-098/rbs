<?php 
    ob_start();
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login- Restaurant Booking Admin Panel</title>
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
<script>
    function validateForm() 
    {
        if(txtusername.value=="")
        {
            alert("Please enter your username");
            txtusername.style.backgroundColor = 'white';
            txtusername.style.border = '1px solid grey';
            txtusername.focus();
            return false;
        }

        else if (txtpassword.value == "")
        {
            alert("Please enter your password");
            txtusername.style.backgroundColor = 'white';
            txtusername.style.border = '2px solid grey';
            txtpassword.style.backgroundColor = 'pink';
            txtpassword.style.border = '1px solid red';
            txtpassword.focus();
            return false;
        }
    }
</script>
<body>
<div id="wrapper">
    
<!-- /. NAV SIDE  -->
        <div id="page-wrapper" >
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h2>Login Page</h2>   
                        
                        <?php 
	if(isset($_POST['btnsubmit']))
	{
	    if(empty($_POST['txtusername']))
		{			
		  echo "<h3 style=\"color:red;\">Please Enter your Username</h3>";                                 
		}
		else if(empty($_POST['txtpassword']))
		{			
		  echo "<h3 style=\"color:red;\">Please Enter your Password</h3>";
		}
		else
		{
			$un=$_POST['txtusername'];
			$pwd=$_POST['txtpassword'];
			
			include('dbcon.php');
			
			$sql="select * from tbladminreg  where username='$un' and password='$pwd' and status=1";
            
            $result=mysqli_query($con,$sql);
            
            $count=mysqli_num_rows($result);
            
            if($count==1)
            {
                session_start();
                $_SESSION['admin']=$un;
                header('location:index.php');
            }
            else
            {
                echo "<h3 style=\"color:red;\">Invalid Username and Password</h3>";
            }

		}
	}					
?>

                    <form id="form" name="form" action="" method="post">
                        <div class="mb-3">
                            <label for="txtusername" class="form-label">Username</label>
                            <input type="text" class="form-control" id="txtusername" name="txtusername" placeholder="Username">
                        </div>
                        <div class="mb-3">
                            <label for="txtpassword" class="form-label">Password</label>
                            <input type="password" class="form-control" id="txtpassword" name="txtpassword" placeholder="Password">
                        </div>
                        <div class="mb-3">
                            <input  type="submit" id="btnsubmit" name="btnsubmit" class="btn btn-primary form-control" onclick="return validateForm();" value="Login" >
                        </div>
                        <div class="mb-3">
                            <a href="registration.php" class="btn btn-primary form-control">Registration</a>
                        </div>
                        <div class="mb-3">
							<a href="forgotpassword.php" class="btn btn-primary form-control">Forgot Password</a>
						</div>
                    </form>
                </div> 
            </div>
        </div>             
                 <!-- /. ROW  -->
     <!-- /. WRAPPER  -->
    <!-- SCRIPTS -AT THE BOTOM TO REDUCE THE LOAD TIME-->
  <?php
        include('footer.php');
  ?>