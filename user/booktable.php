<?php
ob_start();
?>
<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
	    <meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
		<link rel="stylesheet" type="text/css" href="css/style.css">
		<link href='https://fonts.googleapis.com/css?family=Merienda' rel='stylesheet'>
		<link href="https://cdn.rawgit.com/michalsnik/aos/2.1.1/dist/aos.css" rel="stylesheet">

    	<title>Restaurant</title>
    	<link rel="icon" href="images/logo.png">
	</head>
	<script>
		function validateForm()
        {
            if (txtdate.value == "")
			{
				alert("Please enter indate");
				txtdate.style.backgroundColor = 'pink';
				txtdate.style.border = '2px solid red';
				txtdate.focus();
				return false;
			}
            else if(txtbp.value=="")
            {
                alert("Please Enter Booking Price to conform Table");
                txtdate.style.backgroundColor = 'white';
                txtdate.style.border = '2px solid grey';
                txtbp.style.backgroundColor = 'pink';
                txtbp.style.border = '2px solid red';
                txtbp.focus();
                return false;
            }
            else
            {
                alert("Table Booked Successfully");
                return true;
            }
        }
	</script>
		<?php
			include('header.php');
		?>
		<?php
			include('carousel.php');
		?>
			<!--- Restaurant-->
		<div class="container">
			<div class="row" id="Restaurant">
	    		<div class="col navMenu">
	     		 	<h2 class="text-center" >~ TABLE BOOKING ~</h2>
                    <?php
                        if(isset($_POST['btnsubmit']))
                        {
                            if(empty($_POST['txtdate']))
                            {
                                echo "<h3 style=\"color:red;\">Please Select Date to stay </h3>"; 
                            }
                           
                            else if(empty($_POST['txtbp']))
                            {
                                echo "<h3 style=\"color:red;\">Please Enter Booking Price to conform room</h3>";
                            }
                            else
                            {
                             
                                    include('dbcon.php');
                                    $txttableno=$_GET['id'];
                                    $username=$_SESSION['user'];
                                    $indate=$_POST['txtdate'];
                                    $tableprice=$_POST['txtbp'];
                                    $s=1;
                                    $timeZone = new DateTimeZone("Asia/Kolkata");
                            $date = new DateTime();
                            $date->setTimeZone($timeZone);
                            $d = $date->format('y-m-d h:i:s');
                                    $sql="insert into tbltablebooking values(NULL,'$txttableno','$username','$indate','$tableprice','$s','$d')";
                                    if(mysqli_query($con,$sql))
                                    {
                                        echo "<h3 style=\"color:green\">TableBooked</h3>";
                                    }
                                    else
                                    {
                                        echo "<h3 style=\"color:red\">Table Not Booked</h3>";
                                    }
                                }
                            }
                    
                    ?>
	    		</div>
  			</div>
		 	<div class="row" id="Restaurant">
	    		<div class="col navMenu">
	     		</div>
				<div class="panel-body">
					<form id="form" name="form" action="" method="post">
						<div class="form-group">
                            <label for="room">IN Date:</label>
                            <input type="date" class="form-control" id="txtdate" name="txtdate"placeholder="DATE">
                            <label for="room">Booking Price</label>
                            <input type="number" class="form-control" id="txtbp" name="txtbp"placeholder="Booking Price">
                            <button type="submit" name="btnsubmit" id="btnsubmit" class="btn btn-primary form-control" onclick="return validateForm();">Table Book</button>
						</div>
					</form>
                </div>
  			</div>
			 
        </div>
		<?php
			include('footer.php');
		?>