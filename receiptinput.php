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
			mysqli_query($con,"Delete from receipt where code = '$code'") ;
			mysqli_query($con,"Delete from cust_ac where code='$code'");
				header("location: receiptsearch.php");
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
									
									$code=$_POST['recptcode'];
									$dt=$_POST['dt'];
									$custnm=$_POST['custnm'];
									$recamt=$_POST['recamt'];
									$tds=$_POST['tds'];
									$disc=$_POST['disc'];
									$mode=$_POST['mode'];
									$bank=$_POST['bank'];
									$chqno=$_POST['chqno'];
									$ainv=$_POST['ainv'];
									$sql="INSERT INTO `receipt`(`code`,`dt`,`custnm`,`recamt`,`tds`,`disc`,`mode`,`bank`,`chqno`,`ainv`) VALUES ('$code','$dt','$custnm','$recamt','$tds','$disc','$mode','$bank','$chqno','$ainv')";
									//echo $sql;
									if(mysqli_query($con,$sql))
									{
									mysqli_query($con,"INSERT INTO `cust_ac`(`code`,`dt`,`invno`,`custid`,`add`,`less`,`other`,`tds`) VALUES ('$code','$dt','$ainv','$custnm','0','$recamt','$disc','$tds')");
									$qr1=mysqli_query($con,"select mobile,name from custmst where code='$custnm'");
									$r1=mysqli_fetch_array($qr1);
									$mobile=$r1[0];
									$cust=$r1[1];
									}
								header("location:receiptentry.php");
		
			
	}
}



if($_POST['update']=="Update")
{
	//ini_set("display_errors",1);
											//error_reporting(E_ALL);
					 				$code=$_POST['recptcode'];
									$dt=$_POST['dt'];
									$custnm=$_POST['custnm'];
									$recamt=$_POST['recamt'];
									$tds=$_POST['tds'];
									$disc=$_POST['disc'];
									$mode=$_POST['mode'];
									$bank=$_POST['bank'];
									$chqno=$_POST['chqno'];
									$ainv=$_POST['ainv'];								
	
									mysqli_query($con,"Delete from receipt where code = '$code'") ;
									mysqli_query($con,"Delete from cust_ac where code= '$code'");
	
				$sql="INSERT INTO `receipt`(`code`,`dt`,`custnm`,`recamt`,`tds`,`disc`,`mode`,`bank`,`chqno`,`ainv`) VALUES ('$code','$dt','$custnm','$recamt','$tds','$disc','$mode','$bank','$chqno','$ainv')";
									if(mysqli_query($con,$sql))
									{
									mysqli_query($con,"INSERT INTO `cust_ac`(`code`,`dt`,`invno`,`custid`,`add`,`less`,`other`,`tds`) VALUES ('$code','$dt','$ainv','$custnm','0','$recamt','$disc','$tds')");
									}
	
				header("location:receiptsearch.php");

}

					?>
