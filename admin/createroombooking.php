<?php
    ob_start();
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Create Room Booking- Restaurant Booking Admin Panel</title>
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

                if (txtroomno.value == "") 
                {
                    alert("Please enter your Room No.");
                    txtroomno.style.backgroundColor = 'pink';
                    txtroomno.style.border = '2px solid red';
                    txtroomno.focus();
                    return false;
                }

                else if (txtusername.value == "")
                {
                    alert("please enter user name");
                    txtroomno.style.backgroundColor = 'white';
                    txtroomno.style.border = '2px solid grey';
                    txtusername.style.backgroundColor ='pink';
                    txtusername.style.border='2px solid red';
                    txtusername.focus();
                    return false;
                }

                else if(txtindate.value =="")
                {
                    alert("please select indate");
                    txtroomno.style.backgroundColor = 'white';
                    txtroomno.style.border = '2px solid grey';
                    txtusername.style.backgroundColor ='white';
                    txtusername.style.border='2px solid grey';
                    txtindate.style.backgroundColor ='pink';
                    txtindate.style.border='2px solid red';
                    txtindate.focus();
                    return false;
                }

                else if(txtdays.value =="")
                {
                    alert("please select indate");
                    txtroomno.style.backgroundColor = 'white';
                    txtroomno.style.border = '2px solid grey';
                    txtusername.style.backgroundColor ='white';
                    txtusername.style.border='2px solid grey';
                    txtindate.style.backgroundColor ='white';
                    txtindate.style.border='2px solid grey';
                    txtdays.style.backgroundColor ='pink';
                    txtdays.style.border='2px solid red';
                    txtdays.focus();
                    return false;
                }

                else if(txtroomprice.value =="")
                {
                    alert("please enter room price");
                    txtroomno.style.backgroundColor = 'white';
                    txtroomno.style.border = '2px solid grey';
                    txtusername.style.backgroundColor ='white';
                    txtusername.style.border='2px solid grey';
                    txtindate.style.backgroundColor ='white';
                    txtindate.style.border='2px solid grey';
                    txtdays.style.backgroundColor ='white';
                    txtdays.style.border='2px solid grey';
                    txtroomprice.style.backgroundColor ='pink';
                    txtroomprice.style.border='2px solid red';
                    txtroomprice.focus();
                    return false;
                }

                else if(txtfoodstatus.value =="")
                {
                    alert("please enter room price");
                    txtroomno.style.backgroundColor = 'white';
                    txtroomno.style.border = '2px solid grey';
                    txtusername.style.backgroundColor ='white';
                    txtusername.style.border='2px solid grey';
                    txtindate.style.backgroundColor ='white';
                    txtindate.style.border='2px solid grey';
                    txtdays.style.backgroundColor ='white';
                    txtdays.style.border='2px solid grey';
                    txtroomprice.style.backgroundColor ='white';
                    txtroomprice.style.border='2px solid grey';
                    txtfoodstatus.style.backgroundColor ='pink';
                    txtfoodstatus.style.border='2px solid red';
                    txtfoodstatus.focus();
                    return false;
                }
                

                else
                {
                    alert('room has book');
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
                        <h2>Create ROOM Booking</h2>   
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
                                if(empty($_POST['txtroomno']))
		                        {			
		                            echo "<h3 style=\"color:red;\">Please Enter your Room no</h3>";
		                        }  
                                else if(empty($_POST['txtusername']))
		                        {			
		                            echo "<h3 style=\"color:red;\">Please Enter your Username</h3>";
		                        } 
                                else if(empty($_POST['txtindate']))
                                {
                                    echo "<h3 style=\"color:red;\">Please Enter your Indate</h3>";
                                }
                                else if(empty($_POST['txtdays']))
                                {
                                    echo"<h3 style=\"color:red;\">Please Enter your Outdate</h3>";
                                }
                                else if (empty($_POST['txtbookingprice']))
                                {
                                    echo"<h3 style=\"color:red;\">Please Enter Your Roomprice</h3>";
                                }
                                

                                else
                                {
                                    include('dbcon.php');
                                    $txtroomno=$_POST['txtroomno'];
                                    $username=$_POST['txtusername'];
                                    $indate=$_POST['txtindate'];
                                    $days=$_POST['txtdays'];
                                    $roomprice=$_POST['txtbookingprice'];
                                    $s=1;
                                    $timeZone = new DateTimeZone("Asia/Kolkata");
                            $date = new DateTime();
                            $date->setTimeZone($timeZone);
                            $d = $date->format('y-m-d h:i:s');
                                    $sql="insert into tblroombooking values(NULL,'$txtroomno','$username','$indate','$days','$roomprice','$s','$d')";
                                    if(mysqli_query($con,$sql))
                                    {
                                        echo "<h3 style=\"color:green\">Room Booked</h3>";
                                    }
                                    else
                                    {
                                        echo "<h3 style=\"color:red\">Room Not Booked</h3>";
                                    }
                                }
                            }
                        ?>
                    </div>
                    <form id="form" name="form" method="POST" action="">
                        <div class="md-3">
                            <label for="txtroomno" class="form-label"> ROOM No.</label>
                            <input type="number"id="txtroomno" class="form-control"  name="txtroomno" placeholder="ROOM No">
                        </div>
                        <div class="md-3">
                            <label for="txtusername" class="form-label"> USER NAME</label>
                            <input type="text"id="txtusername" class="form-control"  name="txtusername" placeholder="USER NAME">
                        </div>
                        <div class="md-3">
                            <label for="txtindate" class="form-label"> IN DATE</label>
                            <input type="date"id="txtindate" class="form-control"  name="txtindate" placeholder="IN DAYS">
                        </div>
                        <div class="md-3">
                            <label for="txtdays" class="form-label">DAYS</label>
                            <input type="number"id="txtdays" class="form-control"  name="txtdays" placeholder="DAYS">
                        </div>
                        <div class="md-3">
                            <label for="txtbookingprice" class="form-label"> BOOKING PRICE</label>
                            <input type="number"id="txtbookingprice" class="form-control"  name="txtbookingprice"placeholder="BOOKING PRICE"value="">
                        </div>  
                        <div class="md-3">
                            <input type="submit" name="btnsubmit" id="btnsubmit" class="btn btn-primary form-control" onclick="return validateForm();"value="Submit">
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