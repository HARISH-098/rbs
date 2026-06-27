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
        if(txtitemid.value =="")
        {
            alert("please enter itemid")
            txtitemid.style.backgroundColor = 'pink';
            txtitemid.style.border = '2px solid red';
            txtitemid.focus();
            return false;
        }

        else if (txtusername.value == "")
            {
                alert("please enter username");
                txtitemid.style.backgroundColor = 'white';
                txtitemid.style.border = '2px solid grey';
                txtusername.style.backgroundColor = 'pink';
                txtusername.style.border = '2px solid red';
                txtusername.focus();
                return false;
            }

        else if (txtindate.value == "")
            {
                alert("please select date");
                txtitemid.style.backgroundColor = 'white';
                txtitemid.style.border = '2px solid grey';
                txtusername.style.backgroundColor = 'white';
                txtusername.style.border = '2px solid grey';
                txtindate.style.backgroundColor = 'pink';
                txtindate.style.border = '2px solid red';
                txtindate.focus();
                return false;
            }   
            
        else if (txtbookingprice.value == "")
            {
                alert("please enter bookingprice");
                txtitemid.style.backgroundColor = 'white';
                txtitemid.style.border = '2px solid grey';
                txtusername.style.backgroundColor = 'white';
                txtusername.style.border = '2px solid grey';
                txtindate.style.backgroundColor = 'white';
                txtindate.style.border = '2px solid grey';
                txtbookingprice.style.backgroundColor = 'pink';
                txtbookingprice.style.border = '2px solid red';
                txtbookingprice.focus();
                return false;
            }   

        else
            {
                alert('item booked');
                return true;
            }
    }
</script>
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
                        <h2>Create item Booking</h2>   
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
                                    if(empty($_POST['txtitemid']))
                                    {
                                        echo "<h3 style=\"color:red\">Please enter itemid</h3>";
                                    }
                                    else if(empty($_POST['txtusername']))
                                    {
                                        echo "<h3 style=\"color:red\">Please enter username</h3>";
                                    }
                                    else if(empty($_POST['txtindate']))
                                    {
                                        echo "<h3 style=\"color:red\">Please select date</h3>";
                                    }
                                    else if(empty($_POST['txtbookingprice']))
                                    {
                                        echo "<h3 style=\"color:red\">Please enter bookingprice</h3>";
                                    }
                                    else
                                    {
                                        include('dbcon.php');
                                        $itemid=$_POST['txtitemid'];
                                        $username=$_POST['txtusername'];
                                        $indate=$_POST['txtindate'];
                                        $bookingprice=$_POST['txtbookingprice'];
                                        $s=1;
                                        $timeZone = new DateTimeZone("Asia/Kolkata");
                                        $date = new DateTime();
                                        $date->setTimeZone($timeZone);
                                        $d = $date->format('y-m-d h:i:s');                                        $sql="insert into tblmenuitembooking values(NULL,'$itemid','$username','$indate','$bookingprice','$s','$d')";
                                        if(mysqli_query($con,$sql))
                                        {
                                            echo "<h3 style=\"color:green\">Item Booked</h3>";
                                        }
                                        else
                                        {
                                            echo "<h3 style=\"color:red\">Item Not Booked</h3>";
                                        }
                                    }
                                }
                            ?>
                        </div>
                    </div>
                    <form id="form" name="form" method="POST" action="">    
                            <div class="md-3">
                                <label for="txtitemid" class="form-label">ITEM ID</label>
                                <input type="text"id="txtitemid" class="form-control"  name="txtitemid" placeholder="item id">
                            </div>
                            <div class="md-3">
                                <label for="txtusername" class="form-label"> USER NAME</label>
                                <input type="text"id="txtusername" class="form-control"  name="txtusername" placeholder="username">
                            </div>
                            <div class="md-3">
                                <label for="txtindate" class="form-label"> IN DATE</label>
                                <input type="date"id="txtindate" class="form-control"  name="txtindate"value="">
                            </div>
                            <div class="md-3">
                                <label for="txtbookingprice" class="form-lable">BOOKING PRICE</label>
                                <input type="number"id="txtbookingprice" class="form-control"  name="txtbookingprice"placeholder="bookingprice"value="">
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