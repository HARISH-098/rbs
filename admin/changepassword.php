<?php
ob_start();
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
    <!--head start-->
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>change password Restaurant Booking Admin panel</title>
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
    <!--head end>
    <!-script start-->
    <script>
    	
        function fun1()
			{
				if(txtusername.value=="")
				{
					alert("please enter your user name")
					txtusername.style.backgroundColor='red';
					txtusername.style.boder='2px solid red';
					txtusername.focus();
					return false;
				}
				else if(txtpassword.value=="")
				{
					alert("Please Enter your Password");
					txtusername.style.backgroundColor='white';
					txtusername.style.boder='2px solid grey';
					txtpassword.style.backgroundColor='red';
					txtpassword.style.border='1px solid red';
					txtpassword.focus();
					return false;
				}
                else if(txtnewpassword.value=="")
                {
                    alert("Please Enter your newPassword");
					txtusername.style.backgroundColor='white';
					txtusername.style.boder='2px solid grey';
                    txtpassword.style.backgroundColor='white';
					txtpassword.style.border='1px solid grey';
					txtnewpassword.style.backgroundColor='red';
					txtnewpassword.style.border='1px solid red';
					txtnewpassword.focus();
					return false;
                }
				else if(txtCnewpassword.value=="")
                {
                    alert("Please Enter your newPassword");
					txtusername.style.backgroundColor='white';
					txtusername.style.boder='2px solid grey';
                    txtpassword.style.backgroundColor='white';
					txtpassword.style.border='1px solid grey';
                    txtnewpassword.style.backgroundColor='white';
					txtnewpassword.style.border='1px solid grey';
					txtCnewpassword.style.backgroundColor='red';
					txtCnewpassword.style.border='1px solid red';
					txtCnewpassword.focus();
					return false;
                }
			}
		
    </script>
    <!--script end-->
    <!--body start-->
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
                            <h2>change Password</h2>   
                            <h5 style="color:green;">Welcome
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
                            </h5>
                            <?php
                                if(isset($_POST['btnsubmit']))
                                {
                                    if(empty($_POST['txtusername']))
		                            {			
		                                echo "<h3 style=\"color:red;\">Please Enter your Username</h3>";
		                            }
                                    else if(empty($_POST['txtpassword']))
		                            {			
		                                echo "<h3 style=\"color:red;\">Please Enter your password</h3>";
		                            }
                                    else if(empty($_POST['txtnewpassword']))
		                            {			
		                                echo "<h3 style=\"color:red;\">Please Enter your new password</h3>";
		                            }
                                    else if(empty($_POST['txtCnewpassword']))
		                            {			
		                                echo "<h3 style=\"color:red;\">Please Enter your conform new password</h3>";
		                            }
                                    else if($_POST['txtCnewpassword']!=$_POST['txtnewpassword'])
		                            {			
		                                echo "<h3 style=\"color:red;\">New paasword and confirm new password are not same</h3>";
		                            }
                                    else
                                    {
                                        $un=$_POST['txtusername'];  
                                        $p=$_POST['txtpassword'];
                                        $np=$_POST['txtnewpassword'];
                                        $cp=$_POST['txtCnewpassword'];

                                        include('dbcon.php');
                                                 $sql="update tbladminreg set password='$np' where password='$p' and username='$un'";
                                        if(mysqli_query($con,$sql))
                                        {
                                            echo"<h4 style=\"color:green; text-align:center;\">Password Update Successfully!</h4>";
                                        }								  
                                        else
                                        {
                                            echo"<h4 style=\"color:red; text-align:center;\">Error</h4>";
                                        }
                                    }
                                }
                            ?>

                            <form id="form" name="form" method="POST" action="">
                                <div class="md">
                                    UserName:       <input type="text"id="txtusername" class="form-control"  name="txtusername" placeholder="User Name"value=""><br>
                                    Old Password:       <input type="password"id="txtpassword" class="form-control"  name="txtpassword"placeholder="Password"value=""><br>
                                    New Password:       <input type="password"id="txtnewpassword" class="form-control"  name="txtnewpassword"placeholder="New Password"value=""><br>
                                    Confirm New Password:       <input type="confirmpassword"id="txtCnewpassword" class="form-control"   name="txtCnewpassword"placeholder="Confirm New Password"value=""><br>
                                            <input class="h form-control btn-primary"type="submit" id="btnsubmit" name="btnsubmit" value="SUBMIT" onclick="return fun1();"/>    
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