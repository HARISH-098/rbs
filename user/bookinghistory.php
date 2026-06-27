<?php
    ob_start();
?>
<!DOCTYPE html> 
<html xmlns="http://www.w3.org/1999/xhtml">
<!---Start head-->
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>show Item Booking- Restaurant Booking Admin Panel</title>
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
<!---end head-->
<!---Start body-->
<body>
    <div id="wrapper">
        <!---Start header-->
    <?php
        include('header.php');
    ?>  
    <!---end header-->
        <!-- /. NAV SIDE  -->
        <div id="page-wrapper" >
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h2 style="margin-top:100px;">show item Booking</h2>   
                        <h5>Welcome</h5>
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
<?php
				
?>   
                        </div>
                        <div class="panel-body">
                            <?php
                                
                                include('dbcon.php');
                                $name=$_SESSION['user'];
                                $sql="SELECT `tblmenuitem`.`itemid` as `itemid`,`tblmenuitem`.`name` as `name`,`tblmenuitem`.`photo` as `photo`,`tblmenuitem`.`price` as `price`,`tbluser`.`address` as `uaddress`,`tbluser`.`pincode` as `upincode`,`tbluser`.`mobileno` as `umobileno`,`tblmenuitembooking`.`itembookingid` as `itembookingid`,`tblmenuitembooking`.`quantity` as `quantity`,`tblmenuitembooking`.`total` as `total`,`tblmenuitembooking`.`cdate` as `cdate`  FROM  `tbluser` inner join `tblmenuitem` inner join `tblmenuitembooking`   where `tblmenuitembooking`.`username`=`tbluser`.`username` and `tblmenuitembooking`.`itemid`=`tblmenuitem`.`itemid` and `tbluser`.`username`='$name' order by `tblmenuitembooking`.`itembookingid` desc ";
                                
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
                                                <th>Sr NO</th>
                                                <th>PHOTO</th>
                                                <th> NAME</th>
                                                <th>PRICE</th>
                                                <th>QUANTITY</th>
                                                <th>TOTAL</th>
                                                <th>CDATE</th>
                                            </tr>";
                                     
                                    while($line=mysqli_fetch_array($result))
                                    {
                                        echo "<tr>";
                                        echo "<td>";
                                        echo $line['itembookingid'];
                                        echo "</td>";
                                        echo "<td><img style=\"height:200px;width:300px;\" src=\"";
                                        echo $line['photo'];
                                        echo "\" /></td>";
                                        echo "<td>";
                                        echo $line['name'];
                                        echo "</td>";
                                        echo "<td>";
                                        echo $line['price'];
                                        echo "</td>";
                                        echo "<td>";
                                        echo $line['quantity'];
                                        echo "</td>";
                                        echo "<td>";
                                        echo $line['total'];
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