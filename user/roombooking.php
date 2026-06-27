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
	     		 	<h2 class="text-center" >~ ROOM BOOKING ~</h2>
	    		</div>
  			</div>
		 	<div class="row" id="Restaurant">
	    		<div class="col navMenu">
	     		</div>
				<div class="panel-body">
                            <?php
                                $sql="select * from tblroom";
                                include('dbcon.php');
		$result=mysqli_query($con,$sql);
		$count=mysqli_num_rows($result);
		if($count==0)
        {
            echo "No Record Found";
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
				$id=$line['roomid'];
				echo $line['roomname'];
				echo "</h3>";
				echo $line['height'];
				echo "</h3>";
                echo "<img style=\"height:300px;width:360px;\" src=\"";
                echo $line['photo'];
                echo "\"><br><br>";
				echo $line['description'];
				echo "</h3>";
				echo "<h3 style=\"color:red\">Price: ";
				echo $line['price'];
				echo "<a href=\"bookroom.php?id=$id\" style=\"margin-left:100px;\" class=\"btn btn-success\">book room</a>";
				echo "</td>";
				if($counter%3==0)
				{
					echo "</tr><tr>";
				}
				$counter=$counter+1;
            }
            echo "</tr></table>";
        }
                            ?>
                        </div>
  			</div>
			 
        </div>
		<?php
			include('footer.php');
		?>