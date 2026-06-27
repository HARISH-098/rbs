<?php
    ob_start();
?> 
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Create Table Booking- Restaurant Booking Admin Panel</title>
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
        if(txttable.value=="")
        {
            alert("Please enter your Table No.");
            txttable.style.backgroundColor = 'pink';
            txttable.style.border = '2px solid red';
            txttable.focus();
            return false;
        }

        else if(txtuser.value=="")
        {
            alert("Please enter your USER NAME.");
            txttable.style.backgroundColor = 'white';
            txttable.style.border = '2px solid grey';
            txtuser.style.backgroundColor = 'pink';
            txtuser.style.border = '2px solid red';
            txtuser.focus();
            return false;
        }

        else if(txtdate.value=="")
        {
            alert("please select date");
            txttable.style.backgroundColor = 'white';
            txttable.style.border = '2px solid grey';
            txtuser.style.backgroundColor = 'white';
            txtuser.style.border = '2px solid grey';
            txtdate.style.backgroundColor = 'pink';
            txtdate.style.border='2px solid red';
            txtdate.focus();
            return false;
        }
        else if(txtprice.value=="")
        {
            alert("please enter price");
            txttable.style.backgroundColor = 'white';
            txttable.style.border = '2px solid grey';
            txtuser.style.backgroundColor = 'white';
            txtuser.style.border = '2px solid grey';
            txtdate.style.backgroundColor = 'white';
            txtdate.style.border='2px solid grey';
            txtprice.style.backgroundColor = 'pink';
            txtprice.style.border='2px solid red';
            txtprice.focus();
            return false;
        }
        
        else
            {
                alert('Congratulations!');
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
                        <h2>Create Table Booking</h2>   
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
                        <?php
                            if(isset($_POST['btnsubmit']))
                            {
                                $table=$_POST['txttable'];
                                $user=$_POST['txtuser'];
                                $price=$_POST['txtprice'];
                                $s=1;
			                    $timeZone = new DateTimeZone("Asia/Kolkata");
                            $date = new DateTime();
                            $date->setTimeZone($timeZone);
                            $d = $date->format('y-m-d h:i:s');
                                include('dbcon.php');

                                $sql="insert into tbltablebooking values(NULL,'$table','$user','$price','$s','$d')";
                                if(mysqli_query($con,$sql))
                                {
                                    echo "<h3 style=\"color:green;\">Table Booking Successfully</h3>";
                                }
                                else
                                {
                                    echo "<h3 style=\"color:red;\">Table Booking Not Successfully</h3>";
                                }
                            }
                        ?>
                        <form id="form" name="form" method="POST" action="">
                            <div class="md-3">
                                <label for="txttable" class="form-label">Table No.</label>
                                <input type="number"id="txttable" class="form-control"  name="txttable" placeholder="Table No">
                            </div>
                            <div class="md-3">
                                <label for="txtuser" class="form-label">USER NAME</label>
                                <input type="text"id="txtuser" class="form-control"  name="txtuser" placeholder="USERNAME">
                            </div>
                            <div class="md-3">
                                <label for="txtdate" class="form-label">In Date.</label>
                                <input type="date"id="txtdate" class="form-control"  name="txtdate"placeholder="in date">
                            </div>
                            <div class="md-3">
                                <label for="txtprice" class="form-label">price</label>
                                <input type="number"id="txtprice" class="form-control"  name="txtprice"placeholder="price">
                            </div>
                            <div class="md-3">  
                                <input class="btn btn-primary form-control"type="submit" id="btnsubmit" name="btnsubmit" value="Create Table Booking" onclick="return validateForm();"/>
                            </div>
                        </form>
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