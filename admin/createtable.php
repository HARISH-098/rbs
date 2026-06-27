<?php
    ob_start();
?>  
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Create Table- Restaurant Booking Admin Panel</title>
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
        if (txttable.value == "") 
            {
                alert("Please enter your Table No.");
                txttable.style.backgroundColor = 'pink';
                txttable.style.border = '2px solid red';
                txttable.focus();
                return false;
            }

            else if (txtperson.value == "")
            {
                alert("please enter your table capacity");
                txttable.style.backgroundColor = 'white';
                txttable.style.border = '2px solid grey';
                txtperson.style.backgroundColor = 'pink';
                txtperson.style.border = '2px solid red';
                txtperson.focus();
                return false;
            }

            else if (txtprice.value == "")
            {
                alert("please enter your table price");
                txttable.style.backgroundColor = 'white';
                txttable.style.border = '2px solid grey';
                txtperson.style.backgroundColor = 'white';
                txtperson.style.border = '2px solid grey';
                txtprice.style.backgroundColor = 'pink';
                txtprice.style.border = '2px solid red';
                txtprice.focus();
                return false;
            }

            else if (txtphoto.value == "")
            {
                alert("please seclect your table phoro");
                txttable.style.backgroundColor = 'white';
                txttable.style.border = '2px solid grey';
                txtperson.style.backgroundColor = 'white';
                txtperson.style.border = '2px solid grey';
                txtprice.style.backgroundColor = 'white';
                txtprice.style.border = '2px solid grey';
                txtphoto.style.backgroundColor = 'pink';
                txtphoto.style.border = '2px solid red';
                txtphoto.focus();
                return false;
            }

            else
            {
                alert('table has create');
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
                        <h2>Create Table</h2>   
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
                                if(empty($_POST['txtDescription']))
                                {
                                    echo "<h3 style=\"color:red;\">Please Enter your Description</h3>";
                                }
                                else if(empty($_POST['txtperson']))
                                {
                                    echo "<h3 style=\"color:red;\">Please Enter your Person</h3>";
                                }
                                else if(empty($_POST['txtprice']))
                                {
                                    echo "<h3 style=\"color:red;\">Please Enter your Price</h3>";
                                }
                                
                                else
                                {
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
                                            $description = $_POST['txtDescription'];
                                            $person = $_POST['txtperson'];
                                            $price = $_POST['txtprice'];
                                            $s=1;
                                            $timeZone = new DateTimeZone("Asia/Kolkata");
                            $date = new DateTime();
                            $date->setTimeZone($timeZone);
                            $d = $date->format('y-m-d h:i:s');
                                            $sql="insert into tbltable values(NULL,'$description','$person','$price','$path', '$d')";
                                            
                                            $result = mysqli_query($con,$sql);
                                            if($result)
                                            {
                                                echo "<h3 style=\"color:green;\">Table has create</h3>";
                                            }
                                            else
                                            {
                                                echo "<h3 style=\"color:red;\">Table has not create</h3>";
                                            }
                                    }
                                }
                            }
                        ?>
                        <form enctype="multipart/form-data" class="forms-sample" id="form" name="form" method="POST" action="">
                            <div class="md-3">
                                <label for="txtDescription" class="form-label">Description</label>
                                <input type="text"id="txtDescription" class="form-control"  name="txtDescription" placeholder="Description">
                            </div>
                            <div class="md-3">
                                <label for="txtperson" class="form-label">PERSON</label>
                                <input type="number"id="txtperson" class="form-control"  name="txtperson"placeholder="PERSON">
                            </div>
                            <div class="md-3">
                                <label for="txtprice" class="form-label"> Deposite Price.</label>
                                <input type="number"id="txtprice" class="form-control"  name="txtprice"placeholder="Deposite Price">
                            </div>
                            <div class="md-3">
                                <label for="txtphoto" class="form-label">Table photo</label>
                                <input type="file" id="file" class="form-control"  name="file">
                            </div>
                            <div class="md-3">  
                                <input class="btn btn-primary form-control"type="submit" id="btnsubmit" name="btnsubmit" value="Create Table" onclick="return validateForm();"/>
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