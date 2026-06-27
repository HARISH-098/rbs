<?php
    ob_start();
?>
<html>
	<head>
	<title>Restaurant</title>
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
	     		 	<h2 class="text-center" >~ Home ~</h2>
					  <h3 style="color:green;">Welcome, 
                            <?php
                                if(!isset($_SESSION['user']))
                                {
                                    header('location:login.php');
                                }
                                else
                                {
                                    echo $_SESSION['user'];
                                }
                            ?>                    
                        </h3>
                  
	    		</div>
  			</div>
		 	<div class="row" id="Restaurant">
	    		<div class="col navMenu">
	     		</div>
				<div class="panel-body">
                            <?php
                                $sql="select * from tblmenuitem";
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
				$id=$line['itemid'];

				echo $line['name'];
				echo "</h3><a href=\"view.php?id=$id\" >";
                echo "<img style=\"height:300px;width:360px;\" src=\"";
                echo $line['photo'];
                echo "\"></a><br><br>";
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
            echo "</tr></table>";
        }
                            ?>
                        </div>
  			</div>
			 
        </div>
		<?php
			include('footer.php');
		?>