<?php
session_start();
if ($_SESSION['dcname']==''){header("Location:login.php");}else{
$username=$_SESSION['dcname'];
$branch=$_SESSION['dcbranch'];
}
include ("config.php");
	if(isset($_GET['delete'])){
		 
			$code = $_GET['delete'];
			mysqli_query($con,"Delete from bank_mst where code = '$code'") ;
			mysqli_query($con,"Delete from bank_ac where code = '$code'") ;
			header("location:bank_report.php");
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
									$type=$_POST['type'];
									$acno=$_POST['acno'];
									$opnbal=$_POST['opnbal'];
									$dt=$_POST['dt'];
   
        $qry="INSERT INTO `bank_mst`(`code`,`type`,`acno`,`opnbal`,`dt`) VALUES ('$code','$type','$acno','$opnbal','$dt')";
										//echo $qry;
									if(mysqli_query($con,$qry)){
									mysqli_query($con,"INSERT INTO `bank_ac`(`code`, `dt`, `invno`, `bankid`, `add`, `less`) VALUES ('$code','$dt','$code','$code','$opnbal','0')");
									}
									header("location:bank_report.php");
					}
			}


if($_POST['update']=="Update")		
{									
									$code=$_POST['code'];
									$type=$_POST['type'];
									$acno=$_POST['acno'];
									$opnbal=$_POST['opnbal'];
									$dt=$_POST['dt'];
									mysqli_query($con,"Delete from bank_mst where code = '$code'") ;
									mysqli_query($con,"Delete from bank_ac where code = '$code'") ;
                                      $qry="INSERT INTO `bank_mst`(`code`,`type`,`acno`,`opnbal`,`dt`) VALUES ('$code','$type','$acno','$opnbal','$dt')";
									if(mysqli_query($con,$qry)){
										mysqli_query($con,"INSERT INTO `bank_ac`(`code`, `dt`, `invno`, `bankid`, `add`, `less`) VALUES ('$code','$dt','$code','$code','$opnbal','0')");
									}
										header("location:bank_report.php");
					
}





					?>





