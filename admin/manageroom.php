<?php
    ob_start();
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ManageROOM- Restaurant Booking Admin Panel</title>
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
                        <h2>Manage ROOM</h2>   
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
                                $sql="select * from tblroom";
                                include('dbcon.php');
                                $result=mysqli_query($con,$sql);
                                $count=mysqli_num_rows($result);
                                if($count==0)
                                {
                                    echo "<h4 style=\"color:red\">No Record Found</h4>";
                                }
                                else
                                {
                                    echo "<h4 style=\"color:green\">Total $count Records Found</h4>";
                                    echo "<table class=\"table\">
                                        <tr>
                                            <th>UPDATE/DELETE</th>
                                            <th>ID</th>
                                            <th>NAME</th>
                                            <th>Hight</th>
                                            <th>Width</th>
                                            <th>Description</th>
                                            <th>Photo</th>
                                            <th>price</th>
                                            <th>cdate</th>
                                        </tr>";

                                    while($line=mysqli_fetch_array($result))
                                    {
                                      $id=$line['roomid'];
                                        echo "<tr>";
                                        echo "<td>";
                                        echo "<a href=\"editroom.php?id=$id;\"><img src=\"edit.png\" width=\"40px\" height=\"50px\" /> </a>
                                            <a href=\"deleteroom.php?id=$id;\"> <img src=\"delete.png\" width=\"40px\" height=\"50px\" /> </a>";
                                        echo "</td>";
                                        echo "<td>";
                                        echo $line['roomid'];
                                        echo "</td>";
                                        echo "<td>";
                                        echo $line['roomname'];
                                        echo "</td>";
                                        echo "<td>";
                                        echo $line['height'];
                                        echo "</td>";
                                        echo "<td>";
                                        echo $line['width'];
                                        echo "</td>";
                                        echo "<td>";
                                        echo $line['description'];
                                        echo "</td>";
                                        echo "<td>";
                                        echo "<img style=\"height:100px;width:120px;\" src=\"";
                                        echo $line['photo'];
                                        echo "\" /> </td>";
                                        echo "<td>";
                                        echo $line['price'];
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
                 <!-- /. ROW  -->
     <!-- /. WRAPPER  -->
    <!-- SCRIPTS -AT THE BOTOM TO REDUCE THE LOAD TIME-->
    <?php
        include('footer.php');
    ?>