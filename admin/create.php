<?php
ob_start();
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Restaurant Booking Admin</title>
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
                        <h2>Create</h2>   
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
                        <div class="row">
                            <div class="col-md-4">
                                <a href="createuser.php"><img style="height:300px;width:320px;" src="createuser1.jpg"></a>
                            </div>
                            <div class="col-md-4">
                                <a href="createadmin.php"><img style="height:300px;width:320px;" src="createadmin1.jpg"></a>
                            </div>
                            <div class="col-md-4">
                                <a href="createtable.php"><img style="height:300px;width:320px;" src="createtablebooking (2).jpg"></a>
                            </div>
                        </div>   
                        <div class="row">
                            <div class="col-md-4">
                                <a href="createroom.php"><img style="height:300px;width:320px;" src="createroom5.jpg"></a>
                            </div>
                            <div class="col-md-4">
                                <a href="createmenu.php"><img style="height:300px;width:320px;" src="createmenu.jpg"></a>
                            </div>
                            <div class="col-md-4">
                                <a href="createmenuitemcategory.php"><img style="height:300px;width:320px;" src="createcategory(2).jpg"></a>
                            </div>
                        </div>   
                        <div class="row">
                            <div class="col-md-4">
                                <a href="createitembooking.php"><img style="height:300px;width:320px;" src="createmenu.jpg"></a>
                            </div>
                            <div class="col-md-4">
                                <a href="createtablebooking.php"><img style="height:300px;width:320px;" src="createtablebooking (2).jpg"></a>
                            </div>
                            <div class="col-md-4">
                                <a href="createroombooking.php"><img style="height:300px;width:320px;" src="createroombooking(2).png"></a>
                            </div>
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