<?php
    ob_start();
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title> Search Room - Restaurant Booking Admin Panel</title>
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
                        <h2>Search room </h2>   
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
                            <div class="table-responsive">
                                <form id="form1" name="form1" method="POST" action="">
                                    <div class="form-group">
                                        <label>Enter Serach term</labe>
                                        <input id="txtsearch" name="txtsearch" class="form-control" type="text" value="<?php if(isset($_POST['txtsearch'])) echo $_POST['txtsearch']; ?>" />
                                    </div>
                                    <input type="submit" id="btnsubmit" name="btnsubmit" class="btn btn-info form-control" value="SUBMIT" />
                                </form>
                                <?php
                                    $sql="select * from tblroom";
                                    if(isset($_POST['btnsubmit']))
                                    {
                                        $s=$_POST['txtsearch'];
                                        $s="%".$s."%";
                                        $sql="select * from tblroom where description like '$s'";
                                    }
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
                                            <th>ID</th>
                                            <th>DESCRIPTION</th>
                                            <th>PERSONS</th>
                                            <th>DEPOSITE</th>
                                            <th>PHOTO</th>
                                            <th>CDATE</th>
                                        </tr>";
                                        while($line=mysqli_fetch_array($result))
                                        {
                                            echo "<tr>";
                                            echo "<td>";
                                            echo $line['roomid'];
                                            echo "</td><td>";
                                            echo $line['roomname'];
                                            echo "</td><td>";
                                            echo $line['height'];
                                            echo "</td><td>";
                                            echo $line['width'];
                                            echo "</td><td>";
                                            echo $line['description'];
                                            echo "</td><td><img style=\"height:100px;width:120px;\" src=\"";
                                            echo $line['photo'];
                                            echo "\" /></td><td>";
                                            echo $line['price'];
                                            echo "</td><td>";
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