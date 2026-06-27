<?php
    ob_start();
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Create admin- Restaurant Booking Admin Panel</title>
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
        if(txtfullname.value=="")
        {
            alert("Please enter your fullname");
            txtfullname.style.backgroundColor = 'pink';
            txtfullname.style.border = '2px solid red';
            txtfullname.focus();
            return false;
        }

        else if(txtusername.value=="")
        {
            alert("Please enter your username");
            txtfullname.style.backgroundColor = 'white';
            txtfullname.style.border = '2px solid grey';
            txtusername.style.backgroundColor = 'pink';
            txtusername.style.border = '1px solid red';
            txtusername.focus();
            return false;
        }

        else if (txtpassword.value == "")
        {
            alert("Please enter your password");
            txtfullname.style.backgroundColor = 'white';
            txtfullname.style.border = '2px solid grey';
            txtusername.style.backgroundColor = 'white';
            txtusername.style.border = '2px solid grey';
            txtpassword.style.backgroundColor = 'pink';
            txtpassword.style.border = '1px solid red';
            txtpassword.focus();
            return false;
        }
        
        else if (txtcpassword.value == "")
        {
            alert("Please enter your conform password");
            txtfullname.style.backgroundColor = 'white';
            txtfullname.style.border = '2px solid grey';
            txtusername.style.backgroundColor = 'white';
            txtusername.style.border = '2px solid grey';
            txtpassword.style.backgroundColor = 'white';
            txtpassword.style.border = '1px solid grey';
            txtcpassword.style.backgroundColor = 'pink';
            txtcpassword.style.border = '1px solid red';
            txtcpassword.focus();
            return false;
        }

        else if (txtemail.value == "")
        {
            alert("Please enter your email");
            txtfullname.style.backgroundColor = 'white';
            txtfullname.style.border = '2px solid grey';
            txtusername.style.backgroundColor = 'white';
            txtusername.style.border = '2px solid grey';
            txtpassword.style.backgroundColor = 'white';
            txtpassword.style.border = '1px solid grey';
            txtcpassword.style.backgroundColor = 'white';
            txtcpassword.style.border = '1px solid grey';
            txtemail.style.backgroundColor = 'pink';
            txtemail.style.border = '1px solid red';
            txtemail.focus();
            return false;
        }

        else if(txtmobileno.value =="")
        {
            alert("Please enter your mobileno");
            txtfullname.style.backgroundColor = 'white';
            txtfullname.style.border = '2px solid grey';
            txtusername.style.backgroundColor = 'white';
            txtusername.style.border = '2px solid grey';
            txtpassword.style.backgroundColor = 'white';
            txtpassword.style.border = '1px solid grey';
            txtcpassword.style.backgroundColor = 'white';
            txtcpassword.style.border = '1px solid grey';
            txtemail.style.backgroundColor = 'white';
            txtemail.style.border = '1px solid grey';
            txtmobileno.style.backgroundColor = 'pink';
            txtmobileno.style.border = '1px solid red';
            txtmobileno.focus();
            return false;
        }
    
        else if(txtfile.value =="")
        {
            alert("please keep file")
            txtfullname.style.backgroundColor = 'white';
            txtfullname.style.border = '2px solid grey';
            txtusername.style.backgroundColor = 'white';
            txtusername.style.border = '2px solid grey';
            txtpassword.style.backgroundColor = 'white';
            txtpassword.style.border = '1px solid grey';
            txtcpassword.style.backgroundColor = 'white';
            txtcpassword.style.border = '1px solid grey';
            txtemail.style.backgroundColor = 'white';
            txtemail.style.border = '1px solid grey';
            txtmobileno.style.backgroundColor = 'white';
            txtmobileno.style.border = '1px solid grey';
            txtfile.style.backgroundColor = 'pink';
            txtfile.style.border = '1px solid red';
            txtfile.focus();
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
<div id="wrapper">
    <?php
        include('header.php');
    ?>  
<!-- /. NAV SIDE  -->
        <div id="page-wrapper" >
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h2>Create admin</h2>   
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
                        if(empty($_POST['txtfullname']))
                        {			
                            echo "<h3 style=\"color:red;\">Please Enter your Fullname</h3>";
                        }
                        else if(empty($_POST['txtusername']))
                        {			
                        echo "<h3 style=\"color:red;\">Please Enter your Username</h3>";
                        }
                        else if(empty($_POST['txtpassword']))
                        {			
                        echo "<h3 style=\"color:red;\">Please Enter your Password</h3>";
                        }
                        else if(empty($_POST['txtcpassword']))
                        {			
                        echo "<h3 style=\"color:red;\">Please Enter your Confirm Password</h3>";
                        }
                        else if($_POST['txtcpassword']!=$_POST['txtpassword'])
                        {			
                        echo "<h3 style=\"color:red;\"> Confirm Password and Password are not same</h3>";
                        }

                        else
                        {
                            $fn=$_POST['txtfullname'];
                            $un=$_POST['txtusername'];
                            $pwd=$_POST['txtpassword'];
                            $em=$_POST['txtemail'];
                            $mo=$_POST['txtmobileno'];
                            $s=1;
                            $timeZone = new DateTimeZone("Asia/Kolkata");
                            $date = new DateTime();
                            $date->setTimeZone($timeZone);
                            $d = $date->format('y-m-d h:i:s');
                            
                            $path="1";
						  
					        $path="../image/".$_FILES['file']['name'];
							if(file_exists("../image/".$_FILES['file']['name']))
                            {
                                echo"<p style=\"color:red; text-align:center; font-weight:bold\">File is not selected or Name Already Exits Please Rename the File and Try Again.</p>";
                            }
                            else    
                            {
                                $allowed=array('gif','png','jpg','jpeg','JPG','PNG','GIF','JPEG');
                                $filename=$_FILES['file']['name'];
                                $ext=pathinfo($filename,PATHINFO_EXTENSION);
                                if(!in_array($ext,$allowed))
                                {
                                    echo"<p style=\"color:red; text-align:center; font-weight:bold;\">Not Compatible Format.Please Upload Only Image File.</p>";
                                }
                                
                                    
                                else
                                {
                                  move_uploaded_file($_FILES['file']['tmp_name'],"../image/".$_FILES['file']['name']);  
                                }
                               
                                include('dbcon.php');
                                
                                $sql="insert into tbladminreg values(NULL,'$fn','$un','$pwd','$em','$mo','$path','$s', '$d')";
                                
                                if(mysqli_query($con,$sql))
                                {				
                                    echo "<h1 style=\"color:green;\">New Admin is Created Successfully</h1>";				
                                }
                                else
                                {
                                    echo "<h1 style=\"color:red;\">error</h1>";
                                }
                             }
		}
	}					
?>


    <form enctype="multipart/form-data" class="forms-sample" id="form" name="form" method="POST" action="">
                            <div class="mb-3">
                            <label for="txtfullname" class="form-label">Fullname</label>
                            <input type="text" class="form-control" id="txtfullname" name="txtfullname" placeholder="Fullname">
                        </div>
                        <div class="mb-3">
                            <label for="txtusername" class="form-label">Username</label>
                            <input type="text" class="form-control" id="txtusername" name="txtusername" placeholder="Username">
                        </div>
                        <div class="mb-3">
                            <label for="txtpassword" class="form-label">Password</label>
                            <input type="password" class="form-control" id="txtpassword" name="txtpassword" placeholder="Password">
                        </div>
                        <div class="mb-3">
                            <label for="txtcpassword" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="txtcpassword" name="txtcpassword" placeholder="Confirm Password">
                        </div>
                        <div class="mb-3">
                            <label for="txtemail" class="form-label">E-mail</label>
                            <input type="email" class="form-control" id="txtemail" name="txtemail" pl aceholder="E-mail">
                        </div>
                        <div class="mb-3">
                            <label for="txtmobileno" class="form-label">mobileno</label>
                            <input type="number" class="form-control" id="txtmobileno" name="txtmobileno" placeholder="mobileno">
                        </div>
                        <div class="mb-3">
                            <label for="file" class="form-label">photo</label>
                            <input type="file" class="form-control" id="file" name="file" placeholder="">
                        </div>
                        <div class="mb-3">
                            <input  type="submit" id="btnsubmit" name="btnsubmit" class="btn btn-primary form-control" onclick="return validateForm();" value="CREATEADMIN" >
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