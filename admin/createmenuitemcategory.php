<?php
    ob_start();
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Create Item Booking- Restaurant Booking Admin Panel</title>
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
        if(txtcategory.value=="")
        {
            alert("Please enter your categary.");
            txtcategory.style.backgroundColor = 'pink';
            txtcategory.style.border = '2px solid red';
            txtcategory.focus();
            return false;
        }

        else
            {
                alert("itemcategory has added");
                return true;
            }
    }
</script>
<body>
    <?php
        include('header.php');
    ?>   
        <!-- /. NAV SIDE  -->
        <div id="page-wrapper" >
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h2>Create item category</h2>   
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
                        <div class="panel-heading">
                            <?php
	                            if(isset($_POST['btnsubmit']))
	                            {
		                            if(empty($_POST['txtcname']))
                                    {
                                        echo "<h3 style=\"color:red;\">Please Enter your Fullname</h3>";
		                            }
		
		                            else
		                            {
			                            $cn=$_POST['txtcname'];
			                            $s=1;
			                            $timeZone = new DateTimeZone("Asia/Kolkata");
                            $date = new DateTime();
                            $date->setTimeZone($timeZone);
                            $d = $date->format('y-m-d h:i:s');
			
			                            include('dbcon.php');
			
			                            $sql="insert into tblitemcategory values(NULL,'$cn','$s', '$d')";
			
			                            if(mysqli_query($con,$sql))
			                            {				
				                            echo "<h1 style=\"color:green;\">New Category is Created Successfully</h1>";				
			                            }
			                            else
			                            {
				                            echo "<h1 style=\"color:red;\">error</h1>";
			                            }

		                            }
	                            }					
                            ?>
                        </div>
                        <form id="form" name="form" method="POST" action="">
                            <div class="md-3">
                                <label for="txtcname" class="form-label">CATEGORY NAME</label>
                                <input type="text"id="txtcname" class="form-control"  name="txtcname" placeholder="CATEGORY">
                            </div>
                            <div class="md-3">
                                <input type="submit" name="btnsubmit" id="btnsubmit" class="btn btn-primary form-control" onclick="return validateForm();"value="Submit">
                            </div>
                        </form>

                    </div>              
                 <!-- /. ROW  -->
     <!-- /. WRAPPER  -->
    <!-- SCRIPTS -AT THE BOTOM TO REDUCE THE LOAD TIME-->
    <?php
        include('footer.php');
    ?>
