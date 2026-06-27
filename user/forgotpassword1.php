<?php
    ob_start();
?>
<html>
	<head>
		<meta charset="utf-8">
	    <meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
		<link rel="stylesheet" type="text/css" href="css/style.css">
		<link href='https://fonts.googleapis.com/css?family=Merienda' rel='stylesheet'>
		<link href="https://cdn.rawgit.com/michalsnik/aos/2.1.1/dist/aos.css" rel="stylesheet">

    	<title>Forgot Password</title>
    	<link rel="icon" href="images/logo.png">
	</head>
	<body data-spy="scroll" data-target=".navbar" data-offset="50">
	  	<div id="Welcome">
	  		<!---Start navigation Bar -->
			<nav class="navbar navbar-expand-lg navbar fixed-top  navbar-light bg-light">
		 		<a class="navbar-brand" href="#Welcome">
    				<img src="images/logo.png" width="50" height="50" class="d-inline-block" alt=""> Restaurant
		 		</a>
		 		<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
		    		<span class="navbar-toggler-icon"></span>
		 		</button>
			</nav>
			<!--- End Navigation Bar -->
			<!--- Restaurant-->
		<div class="container">
		 	<div class="row" id="Restaurant">
	    		<div class="col navMenu">
	     		 	<h2 class="text-center" >~ Forgot Password ~</h2>
					<?php
	if(isset($_POST['btnsubmit']))
	{
	    if(empty($_POST['txtusername']))
		{			
		  echo "<h3 style=\"color:red;\">Please Enter your Username</h3>";
		}
		else if(empty($_POST['txtemail']))
		{			
		  echo "<h3 style=\"color:red;\">Please Enter your Email</h3>";
		}
		else
		{
			$un=$_POST['txtusername'];
			$em=$_POST['txtemail'];
			
			include('dbcon.php');
			
			$sql="select * from tbluser  where username='$un' and emailid='$em' ";
            
            $result=mysqli_query($con,$sql);
            
            $count=mysqli_num_rows($result);
            
            if($count==1)
            {
                while($line=mysqli_fetch_array($result))
                {
					echo "<p class=\"text-center alert alert-success\">Your Password is ";
					echo $line['password'];
                    echo "</p>";
				}
		
            }
            else
            {
                echo "<h3 style=\"color:red;\">Invalid Username and Email</h3>";							
            }

		}
	}					
?>
					<form id="form" name="form" action="" method="post">
                        <div class="mb-3">
                            <label for="txtusername" class="form-label">Username</label>
                            <input type="text" class="form-control" id="txtusername" name="txtusername" placeholder="Username">
                        </div>
                        <div class="mb-3">
                            <label for="txtemail" class="form-label">E-mail</label>
                            <input type="email" class="form-control" id="txtemail" name="txtemail" placeholder="E-mail">
                        </div>
                        <div class="mb-3">
                            <input  type="submit" id="btnsubmit" name="btnsubmit" class="btn btn-primary form-control" onclick="return validateForm();" value="submit" >
                        </div>
						<div class="mb-3">
							<a href="login.php" class="btn btn-warning ">Login</a>
							<a href="registration.php" class="btn btn-success ">Registration</a>
						</div>
                    </form>
	    		</div>
  			</div>
        </div>	
		<script src="js/jquery-3.3.1.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
		<script defer src="https://use.fontawesome.com/releases/v5.0.6/js/all.js"></script>
		<script type="text/javascript" src="js/map.js"></script>
		<script type="text/javascript" src="js/smooth-scroll.js"></script>
		<script src="https://cdn.rawgit.com/michalsnik/aos/2.1.1/dist/aos.js"></script>
		<script type="text/javascript" src="js/image-effect.js"></script>
		<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDFZjOV0KA68G2YAh-rn7I3qKqCQEh_Ja0&callback=myMap">
	    </script>
  	</body>
</html>