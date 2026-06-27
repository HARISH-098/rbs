<?php
    ob_start();
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>show Menu - Restaurant Booking Admin Panel</title>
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
                        <h2>show Menu</h2>   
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
				
?>   
                        </div>
                        <div class="panel-body">
                            <?php
                                $sql="select * from tblmenuitem";
                                include('dbcon.php');
		$result=mysqli_query($con,$sql);
		$count=mysqli_num_rows($result);
		if($count==0)
        {
            echo "No Record Found";
        }
        else
        {
            echo "<h4 style=\"color:green\">Total $count Records Found</h4>";
            echo "<table class=\"table\">
                    <tr>
                        <th>ITEMID</th>
                        <th>ITEMNAME</th>
                        <th>PRICE</th>
                        <th>PHOTO</th>
                        <th>DESCRIPTION</th>
                        <th>STATUS</th>
                        <th>REGDATE</th>
                    </tr>";
 
            while($line=mysqli_fetch_array($result))
            {
                echo "<tr>";
                echo "<td>";
                echo $line['itemid'];
                echo "</td>";
                echo "<td>";
                echo $line['name'];
                echo "</td>";
                echo "<td>";
                echo $line['price'];
                echo "</td><td><img style=\"height:100px;width:120px;\" src=\"";
                echo $line['photo'];
                echo "\"></td><td>";
                echo $line['description'];
                echo "</td>";
                echo "<td>";
                echo $line['status'];
                echo "</td>";
                echo "<td>";
                echo $line['cdate'];
                echo "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
                            ?>
                        </div>
                            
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