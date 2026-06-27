		<meta charset="utf-8">
	    <meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
		<link rel="stylesheet" type="text/css" href="css/style.css">
		<link href='https://fonts.googleapis.com/css?family=Merienda' rel='stylesheet'>
		<link href="https://cdn.rawgit.com/michalsnik/aos/2.1.1/dist/aos.css" rel="stylesheet">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    	<link rel="icon" href="images/logo.png">
	<body data-spy="scroll" data-target=".navbar" data-offset="50">
	  	<div id="Welcome">
	  		<!---Start navigation Bar -->
	    	<nav class="navbar navbar-expand-lg navbar fixed-top  navbar-light bg-light">
		 		<a class="navbar-brand" href="#Welcome">
    				<img src="images/logo.png" width="50" height="50" class="d-inline-block" alt=""> Vinayak hotel
		 		</a>
		 		<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
		    		<span class="navbar-toggler-icon"></span>
		 		</button>
			  	<div class="collapse navbar-collapse" id="navbarText">
			    	<ul class="navbar-nav ml-auto">
			      		<li class="nav-item">
			        		<a class="nav-link" href="index.php">Home</a>
			      		</li>
						<li class="nav-item">
					    	<a class="nav-link" href="aboutus.php">About us</a>
					    </li>
					    <li class="nav-item">
					    	<a class="nav-link" href="search.php">search</a>
					    </li>
					    <li class="nav-item">
					    	<a class="nav-link" href="Menu.php">Menu</a>
					    </li>
						<li class="nav-item">
					    	<a class="nav-link" href="tablebooking.php">Table booking</a>
					    </li>
						<li class="nav-item">
					    	<a class="nav-link" href="roombooking.php">roombooking</a>
					    </li>
						<li class="nav-item">
							<a href="createorder.php"><i class="fa-solid fa-cart-shopping"><span class="badge badge-light top-0  rounded-pill  bg-danger">
								
							
					<?php
						session_start();
                		include('dbcon.php');
				if(!empty($_SESSION['user'])){
						
						$name=$_SESSION['user'];
											$sql="select * from tblcart where username='$name' and status=1";
						$result=mysqli_query($con,$sql);
						$count=mysqli_num_rows($result);
							echo $count;
						
                }
					else
					{
						header("Location: login.php");
					}
					?>
				
				</span></i></a>
					    </li>
						
						<li class="nav-item">
					    	<a class="nav-link" href="logout.php">logout</a>
					    </li>
				    </ul>
				</div>
			</nav>
			<!--- End Navigation Bar -->
			</div>