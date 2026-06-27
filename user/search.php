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
			<?php
				include('header.php');	
			?>
			<!--- Restaurant-->
		<div class="container">
		 	<div class="row" id="Restaurant">
	    		<div class="col navMenu">
	     		 	<h2 class="text-center" >~ Search ~</h2>
	    		</div>
  			</div>
			  <div class="panel-body">
                            <form id="form1" name="form1" method="POST" action="">
                                <div class="form-group">
                                    <label>Enter Serach term</labe>
                                    <input id="txtsearch" name="txtsearch" class="form-control" type="text" value="<?php if(isset($_POST['txtsearch'])) echo $_POST['txtsearch']; ?>" />
                                </div>
                    
                                <input type="submit" id="btnsubmit" name="btnsubmit" class="btn btn-info form-control" value="SEARCH" />
                            </form>
                           <?php
                                $sql="select * from tblmenuitem";
                               if(isset($_POST['btnsubmit']))
                                {
                                    $s=$_POST['txtsearch'];
                                    $s="%".$s."%";
                                    $sql="select * from tblmenuitem where name like '$s'";
                                }

                                include('dbcon.php');
                                $result=mysqli_query($con,$sql);
                                $count=mysqli_num_rows($result);
                             
                                if($count==0)
                                {
                                    echo "<h4 style=\"color:red\">No Record Found</h4>";
                                }
                                else
                                {
									echo "<table class=\"table\">
										<tr>";
 									$counter=1;
									while($line=mysqli_fetch_array($result))
									{
										echo "<td>";
										echo "<h3 style=\"color:green;font-family:algerian\"> ";
										$id=$line['itemid'];
										echo $line['name'];
										echo "</h3>";
										echo "<img style=\"height:300px;width:360px;\" src=\"";
										echo $line['photo'];
										echo "\"><br><br>";
										echo "<h3 style=\"color:red\">Price: ";
										echo $line['price'];
										echo "<a href=\"view.php?id=$id\" style=\"margin-left:100px;\" class=\"btn btn-success\">Add to cart</a>";
										echo "</td>";
										if($counter%3==0)
										{
											echo "</tr><tr>";
										}
										$counter=$counter+1;
									}
									while($line=$result->fetch_assoc())
                                	{
                                    	echo "<tr>";
                                   		echo "<td>";
                                    	echo $line['itemid'];
                                    	echo "</td><td>";
                                    	echo $line['name'];
                                    	echo "</td><td>";
                                    	echo $line['price'];
                                    	echo "</td><td>";
                                    	echo $line['description'];
                                    	echo "</td><td><img style=\"height:100px;width:120px;\" src=\"";
                                    	echo $line['photo'];
                                    	echo "\" /></td>";
                                    	if($counter%3==0)
										{
											echo "</tr><tr>";
										}
										$counter=$counter+1;
                                	}
										echo "</tr>";			
								}
                                echo "</table>";                           
                           ?>
                        </div>

        </div>
			<?php 
				include('footer.php');
			?>