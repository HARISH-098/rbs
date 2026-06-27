<?php
    ob_start();
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Create User - Restaurant Booking Admin Panel</title>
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

            if (txtfullname.value=="")
            {   
                alert("Please enter your fullname");
                txtfullname.style.backgroundColor = 'pink';
                txtfullname.style.border = '2px solid red';
                txtfullname.focus();
                return false;
            }

            else if (txtusername.value == "")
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

            else if (txtgender.value =="")
            {
                alert("Please seclect your gender");
                txtfullname.style.backgroundColor = 'white';
                txtfullname.style.border = '2px solid grey';
                txtusername.style.backgroundColor = 'white';
                txtusername.style.border = '2px solid grey';
                txtpassword.style.backgroundColor = 'white';
                txtpassword.style.border = '1px solid grey';
                txtcpassword.style.backgroundColor = 'white';
                txtcpassword.style.border = '1px solid grey';
                txtgender.style.backgroundColor = 'pink';
                txtgender.style.border = '1px solid red';
                txtgender.focus()
                return false;
            }

            else if (txtfile.value =="")
            {
                alert("Please seclect your photo");
                txtfullname.style.backgroundColor = 'white';
                txtfullname.style.border = '2px solid grey';
                txtusername.style.backgroundColor = 'white';
                txtusername.style.border = '2px solid grey';
                txtpassword.style.backgroundColor = 'white';
                txtpassword.style.border = '1px solid grey';
                txtcpassword.style.backgroundColor = 'white';
                txtcpassword.style.border = '1px solid grey';
                txtgender.style.backgroundColor = 'white';
                txtgender.style.border = '1px solid grey';
                txtfile.style.backgroundColor = 'pink';
                txtfile.style.border = '1px solid red';
                txtfile.focus()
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
                        <h2 class="text-center">Create New User</h2>   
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
			else if(empty($_POST['txtemail']))
			{			
			echo "<h3 style=\"color:red;\">Please Enter your Email</h3>";
			}
			else if(empty($_POST['txtmobileno']))
			{			
			echo "<h3 style=\"color:red;\">Please Enter your Mobile No</h3>";
			}

			else
			{
				$fn=$_POST['txtfullname'];
				$un=$_POST['txtusername'];
				$pwd=$_POST['txtpassword'];
				$gen=$_POST['txtgender'];
				$bd=$_POST['txtbirthdate'];
				$ad=$_POST['txtaddress'];
				$ct=$_POST['txtcity'];
				$pc=$_POST['txtpincode'];
				$em=$_POST['txtemail'];
				$mo=$_POST['txtmobileno'];
				
				$s=1;
			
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
					
					$timeZone = new DateTimeZone("Asia/Kolkata");
                            $date = new DateTime();
                            $date->setTimeZone($timeZone);
                            $d = $date->format('y-m-d h:i:s');
		
					include('dbcon.php');
					
					$sql="insert into tblUser values(NULL,'$fn','$un','$pwd','$gen','$bd','$ad','$ct','$pc','$em','$mo','$path','$s','$d')";
			
					if(mysqli_query($con,$sql))
					{				
						echo "<h1 style=\"color:green;\">New User is Created Successfully</h1>";				
					}
					else
					{
						echo "<h1 style=\"color:red;\">error</h1>";
					}
				}
			}
			}
		}					
	?>  
                        <form id="form" name="form" action="" method="post" enctype="multipart/form-data">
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
                                <label for="txtgender" class="form-label">Gender</label>
                                <input type="radio" id="txtgender" name="txtgender" checked value="male"><b>male</b>
                                <input type="radio" id="txtgender" name="txtgender" value="female"><b>female</b>
                            </div>
                            <div class="mb-3">
                                <label for="txtbirthdate" class="form-label">Birthdate</label>
                                <input type="date" class="form-control" id="txtbirthdate" name="txtbirthdate" placeholder="birthdate">
                            </div>
                            <div class="mb-3">
                                <label for="txtaddress" class="form-label">Address</label>
                                <input type="text" class="form-control" id="txtaddress" name="txtaddress" placeholder="Address">
                            </div>
                            <div class="mb-3">
                                <label for="txtcity" class="form-label">City</label>
                                <input type="text" class="form-control" id="txtcity" name="txtcity" placeholder="City">
                            </div>
                            <div class="mb-3">
                                <label for="txtpincode" class="form-label">PinCode</label>
                                <input type="number" class="form-control" id="txtpincode" name="txtpincode" placeholder="pincode">
                            </div>
                            <div class="mb-3">
                                <label for="txtemail" class="form-label">E-mail</label>
                                <input type="email" class="form-control" id="txtemail" name="txtemail" placeholder="E-mail">
                            </div>
                            <div class="mb-3">
                                <label for="txtmobileno" class="form-label">mobileno</label>
                                <input type="number" class="form-control" id="txtmobileno" name="txtmobileno" placeholder="mobileno">
                            </div>
                            <div class="mb-3">
                                <label for="txtfile" class="form-label">photo</label>
                                <input type="file" class="form-control" id="file" name="file" placeholder="">
                            </div>
                            <div class="mb-3">
                                <input type="submit" name="btnsubmit" id="btnsubmit" class="btn btn-primary form-control" onclick="return validateForm();"value="Submit">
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