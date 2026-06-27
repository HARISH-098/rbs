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
   <style>
    .one
    {
        height:240px;
        width:350px;
        border-radius: 20px;
    }
    .one:hover
    {
        border:10px solid silver;
    }
   </style>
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
                        <marquee><h1><b> Welcome to Restaurant Booking</b></h1></marquee>
                        <h2>Home</h2>   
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
                                <a href="create.php" ><img class="one"  src="c.png"></a>
                            </div>
                            <div class="col-md-4">
                                <a href="manage.php"><img class="one" src="m.png"></a>
                            </div>
                            <div class="col-md-4">
                                <a href="show.php"><img class="one" src="s.png"></a>
                            </div>
                        </div>   
                        <div class="row" style="margin-top:20px">
                                <div class="col-md-4">
                                    <a href="block.php"><img class="one" src="b.png"></a>
                                </div>
                                <div class="col-md-4">
                                    <a href="myprofile.php"><img class="one" src="mp.png" /></a>
                                </div>
                                <div class="col-md-4">
                                    <a href="search.php"><img class="one" src="se.png"></a>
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