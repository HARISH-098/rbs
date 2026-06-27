<?php
    ob_start();
?>
<htm>
	<head>

    <title>View Item</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1 ">
		
        
        <?php
			include('header.php');
		?>
			<!--- Restaurant-->
		<div class="container">
		 	<div class="row" id="Restaurant">
	    		<div class="col navMenu">
	     		</div>
				<div class="panel-body">
                <h3 style="margin-top:80px">
                <h3 style="color:green;font-family:algerian">
                <h3 style="color:green;margin-top:1
                0px">Welcome, 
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
                  

                <?php
                            
                    if(isset($_POST['btnadd2']))
					 {
						$timeZone=new DateTimeZone("Asia/Kolkata");
						$date=new DateTime();
						$date->setTimeZone($timeZone);
						$d=$date->format('y-m-d h:i:s');
						$itemid=$_GET['id'];
                        include('dbcon.php');
            		
						$name=$_SESSION['user'];
								$sql="INSERT INTO tblcart (id, username, itemid, cdate, status) VALUES (NULL, '$name','$itemid','$d',1)";
							if(mysqli_query($con,$sql))
							{
								echo "record inserted";
						    $itemid=$_GET['id'];
							
								header("Location:view.php?id=$itemid");
							}
							else
							{
								echo "<p style=\"color:red; text-align:center;\">Error</p>";
							}
					}
				?>
                <form id="form1" name="form1" action="" method="POST">

                          <?php
                            $id=$_GET['id'];
                                $sql="select * from tblmenuitem where itemid=$id";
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
            
			while($line=mysqli_fetch_array($result))
            {
                echo "<td>";
                echo "<h3 style=\"margin-top:20px;color:green;font-family:algerian\"> ";
				$id=$line['itemid'];
				echo $line['name'];
				echo "</h3>";
                echo "<img style=\"height:400px;width:960px;\" src=\"";
                echo $line['photo'];
                echo "\"><br><br>";
				echo "<h3 style=\"color:red\">Price: ";
				echo $line['price']; 
                echo "</h3>";
                echo "<button class=\"btn btn-success\" type=\"sumbit\" name=\"btnadd2\" id=\"btnadd2\"> <i class=\"fa fa-shopping-cart\"></i> Add to cart</button>";
				echo "</h3>";
                echo "<h3 style=\"color:red\">Description: ";
				echo $line['description'];
				echo "</h3>";
               echo "</td>";
				
            }
            echo "</tr></table>";
        }
                            ?>
                        </div>
  			</div>
			 
        </div>
    </form>
		<?php
			include('footer.php');
		?>