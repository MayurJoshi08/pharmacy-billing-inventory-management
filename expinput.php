<?php
// error_reporting(0); 
include('config.php');
session_start(); 
if ($_SESSION['dcname'] == '') {
    header("Location: login.php");
} else {
    $username = $_SESSION['dcname'];
    $type = $_SESSION['dctype'];
}

	if(isset($_GET['delete'])){
		 
			$code = $_GET['delete'];
			mysqli_query($con,"Delete from expentry where code = '$code'") ;
			header("location: expreport.php");
}

if($_POST['save']=="Save")
			  {
								ini_set("display_errors",1);
								error_reporting(E_ALL);				

								//echo"connected...";	
	
								if (!$con)
								{
									
										echo"connection unsuccessfull";}
								else{
									
									$code=$_POST['code'];
									$dt=$_POST['dt'];
									$exp=$_POST['exp'];
									$desc=$_POST['desc'];
									$amt=$_POST['amt'];
									$tds=$_POST['tds'];
									$mode=$_POST['mode'];
									$rem=$_POST['rem'];
									$gttl=$_POST['gttl'];
									$etype=$_POST['etype'];
							$qry="INSERT INTO `expentry` VALUES ('$code','$dt','$exp','$desc','$amt','$tds','$mode','$rem','$gttl','$etype')";
									mysqli_query($con,$qry);
									header("location:expentry.php");
					}
			}


if($_POST['update']=="Update")
{									
											
									
									$code=$_POST['code'];
									$dt=$_POST['dt'];
									$exp=$_POST['exp'];
									$desc=$_POST['desc'];
									$amt=$_POST['amt'];
									$tds=$_POST['tds'];
									$mode=$_POST['mode'];
									$rem=$_POST['rem'];
									$gttl=$_POST['gttl'];
									$etype=$_POST['etype'];
			mysqli_query($con,"Delete from expentry where code = '$code'") ;
			$qry="INSERT INTO `expentry` VALUES ('$code','$dt','$exp','$desc','$amt','$tds','$mode','$rem','$gttl','$etype')";
									mysqli_query($con,$qry);
									
									header("location:expreport.php");
}

					?>
