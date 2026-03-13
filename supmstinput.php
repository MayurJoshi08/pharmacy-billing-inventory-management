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
$qry=mysqli_query($con,"SELECT count(*) as cnt FROM purentry where sup = '$code'");
$row=mysqli_fetch_assoc($qry);
$cnt=$row['cnt'];
if($cnt>0){
header("location: supmstreport.php?userExists=yes");
}else{
mysqli_query($con,"Delete from supmst where code = '$code'") ;
mysqli_query($con,"Delete from sup_ac where code = '$code'") ;
header("location: supmstreport.php");

}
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
									$name=$_POST['name'];
									$adrs=$_POST['adrs'];
									$city=$_POST['city'];
									$pincode=$_POST['pincode'];
									$state=$_POST['state'];
									$stcode=$_POST['stcode'];
									$email=$_POST['email'];
									$mobile=$_POST['mobile'];
									$opnbal=$_POST['opnbal'];
									//$cinno=$_POST['cinno'];
									//$gstinno=$_POST['gstinno'];
$qry="INSERT INTO `supmst`(`code`, `name`,`adrs`,`city`,`pincode`,`state`,`stcode`,`email`,`mobile`,`opnbal`,`cinno`,`gstinno`) VALUES ('$code','$name','$adrs','$city','$pincode','$state','$stcode','$email','$mobile','$opnbal','','')";
									if(mysqli_query($con,$qry)){
									mysqli_query($con,"INSERT INTO `sup_ac`(`code`,`dt`,`supid`,`add`,`less`,`other`,`tds`) VALUES ('$code','2022-04-01','$code','$opnbal','0','0','0')");
									}
									header("location:supmst.php");
					}
			}


if($_POST['update']=="Update")
{									
											
									$code=$_POST['code'];
									$name=$_POST['name'];
									$adrs=$_POST['adrs'];
									$city=$_POST['city'];
									$pincode=$_POST['pincode'];
									$state=$_POST['state'];
									$stcode=$_POST['stcode'];
									$email=$_POST['email'];
									$mobile=$_POST['mobile'];
									$opnbal=$_POST['opnbal'];
									//$cinno=$_POST['cinno'];
									//$gstinno=$_POST['gstinno'];
									mysqli_query($con,"Delete from supmst where code = '$code'") ;
									mysqli_query($con,"Delete from sup_ac where code = '$code'") ;
$qry="INSERT INTO `supmst`(`code`, `name`,`adrs`,`city`,`pincode`,`state`,`stcode`,`email`,`mobile`,`opnbal`,`cinno`,`gstinno`) VALUES ('$code','$name','$adrs','$city','$pincode','$state','$stcode','$email','$mobile','$opnbal','','')";
									if(mysqli_query($con,$qry)){
									mysqli_query($con,"INSERT INTO `sup_ac`(`code`,`dt`,`supid`,`add`,`less`,`other`,`tds`) VALUES ('$code','2022-04-01','$code','$opnbal','0','0','0')");
									}
									header("location:supmstreport.php");
}

					?>
