<?php
    ob_start();
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Create Menu - Restaurant Booking Admin Panel</title>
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
        if(txtname.value=="")
        {
            alert("please enter Food name");
            txtname.style.backgroundColor = 'pink';
            txtname.style.border = '2px solid red';
            txtname.focus();
            return false;
        }
        else if(txtitemcategoryid.value=="")
        {
            alert("please enter itemcategoryid");
            txtname.style.backgroundColor = 'white';
            txtname.style.border = '2px solid grey';
            txtitemcategoryid.backgroundColor = 'pink';
            txtitemcategoryid.style.border = '2px solid red';
            txtitemcategoryid.focus();
            return false;
        }
       else if(txtprice.value=="")
        {
            alert("please enter Food price");
            txtname.style.backgroundColor = 'white';
            txtname.style.border = '2px solid grey';
            txtitemcategoryid.backgroundColor = 'white';
            txtitemcategoryid.style.border = '2px solid grey';
            txtprice.style.backgroundColor='pink';
            txtprice.style.border='2px solid red';
            txtprice.focus();
            return false;
        }
        else if(file.value=="")
        {
            alert("please kip photo");
            txtname.style.backgroundColor = 'white';
            txtname.style.border = '2px solid grey';
            txtitemcategoryid.backgroundColor = 'white';
            txtitemcategoryid.style.border = '2px solid grey';
            txtprice.style.backgroundColor='white';
            txtprice.style.border='2px grey';
            file.style.backgroundColor='pink';
            file.style.border='2px solid red';
            file.focus();
            return false;
        }
        else if(txtdescription.value=="")
        {
            alert("plaese enter desc");
            txtname.style.backgroundColor = 'white';
            txtname.style.border = '2px solid grey';
            txtitemcategoryid.backgroundColor = 'white';
            txtitemcategoryid.style.border = '2px solid grey';
            txtprice.style.backgroundColor='white';
            txtprice.style.border='2px solid grey';
            file.style.backgroundColor='white';
            file.style.border='2px solid grey';
            txtdescription.style.backgroundColor='pink';
            txtdescription.style.border='2px solid red';
            txtdescription.focus();
            return false;
        }
        else
        {
            alert("item has added");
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
                        <h2>Create Menu</h2>   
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
		if(empty($_POST['txtname']))
		{			
		  echo "<h3 style=\"color:red;\">Please Enter your Fullname</h3>";
		}
		else if(empty($_POST['txtitemcategoryid']))
		{			
		  echo "<h3 style=\"color:red;\">Please Enter your itemcategory</h3>";
		}
		else if(empty($_POST['txtprice']))
		{			
		  echo "<h3 style=\"color:red;\">Please Enter your price</h3>";
		}
        else if(empty($_POST['txtdescription']))
		{			
		  echo "<h3 style=\"color:red;\">Please enter description</h3>";
		}
		else
		{
			$fn=$_POST['txtname'];
			$un=$_POST['txtitemcategoryid'];
			$pwd=$_POST['txtprice'];
			$mo=$_POST['txtdescription'];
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
                                    
                                $sql="insert into tblmenuitem values(NULL,'$fn','$un','$pwd','$path','$mo','$s', '$d')";
                                    
                                if(mysqli_query($con,$sql))
                                {				
                                    echo "<h1 style=\"color:green;\">Menu is Created Successfully</h1>";				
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
                        <div class="md-3">
                                <label for="txtname" class="form-label"> NAME</label>
                                <input type="text"id="txtname" class="form-control"  name="txtname" placeholder="FOOD NAME">
                            </div>
                            <div class="md-3">
                                <label for="txtitemcategoryid" class="form-label">ITEM CATEGORY</label>
                                <input type="text"id="txtitemcategoryid" class="form-control"  name="txtitemcategoryid" placeholder="ITEM CATEGORY">
                            </div>
                            <div class="md-3">
                                <label for="txtprice" class="form-label">PRICE</label>
                                <input type="number"id="txtprice" class="form-control"  name="txtprice" placeholder="FOOD PRICE">
                            </div>
                            <div class="md-3">
                                <label for="file" class="form-label"> PHOTO</label>
                                <input type="file"id="file" class="form-control"  name="file" >
                            </div>
                            <div class="md-3">
                                <label for="txtdescription" class="form-lable">DESCRIPTION</label>
                                <input type="text"id="txtdescription" class="form-control"  name="txtdescription"placeholder="DESCRIPTION"value="">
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