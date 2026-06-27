<?php
    ob_start();
?> 
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Create ROOM- Restaurant Booking Admin Panel</title>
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
        if(txtroomname.value=="")
        {
            alert("Please enter your room name.");
            txtroomname.style.backgroundColor = 'pink';
            txtroomname.style.border = '2px solid red';
            txtroomname.focus();
            return false;
        }

        else if(txtheight.value=="")
        {
            alert("please enter room height");
            txtroomname.style.backgroundColor = 'white';
            txtroomname.style.border = '2px solid grey';
            txtheight.style.backgroundColor = 'pink';
            txtheight.style.border = '2px solid red';
            txtheight.focus();
            return false;
        }
        else if(txtwidth.value=="")
        {
            alert("please enter room width");
            txtroomname.style.backgroundColor = 'white';
            txtroomname.style.border = '2px solid grey';
            txtheight.style.backgroundColor = 'white';
            txtheight.style.border = '2px solid grey';
            txtwidth.style.backgroundColor = 'pink';
            txtwidth.style.border = '2px solid red';
            txtwidth.focus();
            return false;
        }
        else if(txtdescription.value=="")
        {
            alert("please enter room description");
            txtroomname.style.backgroundColor = 'white';
            txtroomname.style.border = '2px solid grey';
            txtheight.style.backgroundColor = 'white';
            txtheight.style.border = '2px solid grey';
            txtwidth.style.backgroundColor = 'white';
            txtwidth.style.border = '2px solid grey';
            txtdescription.style.backgroundColor = 'pink';
            txtdescription.style.border = '2px solid red';
            txtdescription.focus();
            return false;
        }
        else if(txtphoto.value=="")
        {
            alert("please keep photo");
            txtroomname.style.backgroundColor = 'white';
            txtroomname.style.border = '2px solid grey';
            txtheight.style.backgroundColor = 'white';
            txtheight.style.border = '2px solid grey';
            txtwidth.style.backgroundColor = 'white';
            txtwidth.style.border = '2px solid grey';
            txtdescription.style.backgroundColor = 'white';
            txtdescription.style.border = '2px solid grey';
            txtphoto.style.backgroundColor = 'pink';
            txtphoto.style.border = '2px solid red';
            txtphoto.focus();
            return false;
        }
        else if(txtprice.value=="")
        {
            alert("please keep price");
            txtroomname.style.backgroundColor = 'white';
            txtroomname.style.border = '2px solid grey';
            txtheight.style.backgroundColor = 'white';
            txtheight.style.border = '2px solid grey';
            txtwidth.style.backgroundColor = 'white';
            txtwidth.style.border = '2px solid grey';
            txtdescription.style.backgroundColor = 'white';
            txtdescription.style.border = '2px solid grey';
            txtphoto.style.backgroundColor = 'white';
            txtphoto.style.border = '2px solid grey';
            txtprice.style.backgroundColor = 'pink';
            txtprice.style.border = '2px solid red';
            txtprice.focus();
            return false;
        }

        else
        {
            alert("room has added");
            return true;
        }
    }
</script>
<body>
    <div class="border border-primary p-4 m-4" id="wrapper">
    <?php
        include('header.php');
    ?>   
        <!-- /. NAV SIDE  -->
        <div id="page-wrapper" >
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h2>Create ROOM</h2>   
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
                                    if(empty($_POST['txtroomname']))
                                    {
                                        echo "<h3 style=\"color:red;\">Please Enter Your Roomname</h3>";
		                            }
                                    else if(empty($_POST['txtheight']))
                                    {
                                        echo"<h3 style=\"color:red;\">Please Enter Your Roomheight</h3>";
                                    }
                                    else if(empty($_POST['txtwidth']))
                                    {
                                        echo"<h3 style=\"color:red;\">Please Enter Your Roomwidth</h3>";
                                    }
                                    else if(empty($_POST['txtdescription']))
                                    {
                                        echo"<h3 style=\"color:red;\">Please Enter Your Description</h3>";
                                    }
                                    else if(empty($_POST['txtprice']))
                                    {
                                        echo"<h3 style=\"color:red;\">Please Enter Your Room Price</h3>";
                                    }
                                    else
                                    {
                                        $rn=$_POST['txtroomname'];
                                        $h=$_POST['txtheight'];
                                        $w=$_POST['txtwidth'];
                                        $de=$_POST['txtdescription'];
                                        $pr=$_POST['txtprice'];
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
                                        $sql="INSERT INTO `tblroom` (`roomid`, `roomname`, `height`, `width`, `description`, `price`,`photo`, `cdate`) VALUES (NULL, '$rn','$h','$w','$de','$pr','$path','$d')";
                                        if(mysqli_query($con,$sql))
                                        {				
                                            echo "<h1 style=\"color:green;\">Your Room is Created Successfully</h1>";				
                                        }
                                        else
                                        {
                                            echo "<h1 style=\"color:red;\">error</h1>";
                                        }
                                    }
                                    }
                                }
                            ?>
                        </div>
                        <form id="form" name="form" method="POST" enctype="multipart/form-data" action="">
                            <div class="md-3">
                                <label for="txtroomname" class="form-label"> ROOM NAME</label>
                                <input type="text"id="txtroomname" class="form-control"  name="txtroomname" placeholder="ROOM NAME"value="">
                            </div>
                            <div class="md-3">
                                <label for="txtheight" class="form-label"> ROOM Height:</label>
                                <input type="number"id="txtheight" class="form-control" name="txtheight"placeholder="ROOM Height"value="">
                            </div>
                            <div class="md-3">
                                <label for="txtwidth" class="form-label"> ROOM WIDTH</label>
                                <input type="text"id="txtwidth" class="form-control"  name="txtwidth"placeholder="ROOM WIDTH"value="">
                            </div>
                            <div class="md-3">
                                <label for="txtdescription" class="form-lable">ROOM Description</label>
                                <input type="text"id="txtdescription" class="form-control"  name="txtdescription"placeholder="ROOM Description"value="">
                            </div>   
                            <div class="md-3">
                            <label for="file" class="form-label">photo</label>
                            <input type="file" class="form-control" id="file" name="file" placeholder="">
                        </div>
                            <div class="md-3">
                                <label for="txtprice" class="form-lable">PRICE</label>
                                <input type="number" id="txtprice" class="form-control" name="txtprice"placeholder="PRICE"value="">
                            </div>
                            <div class="md-3">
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