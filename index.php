<?php

session_start(); 

if ($_SESSION['dcname']==''){header("Location:login.php");}else{
$username=$_SESSION['dcname'];
$type=$_SESSION['dctype'];
include('header.php');
	include('sidemenu.php');
	include('config.php');
}


//error_reporting(E_ALL);
//ini_set('display_errors', 1);
?>
<style>
	.disabled{
		pointer-events:none;
	}
</style>
<!----------SWEETALERT--------->
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@7.12.15/dist/sweetalert2.all.min.js"></script>
	<link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@7.12.15/dist/sweetalert2.min.css'> 
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>DASHBOARD</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
				<li class="breadcrumb-item"><a href="index.php" style="color:#007cbc">Home</a></li>
              <li class="breadcrumb-item" >DASHBOARD</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
	
    <!-- Main content -->
    <section class="content">
			  <a id="back-to-top" href="#" class="btn  back-to-top" style="background-color:#007cbc" role="button" aria-label="Scroll to top">
			  	<i class="fas fa-chevron-up"></i>
				</a>
      </section>
<?php
include('config.php');
date_default_timezone_set('Asia/Kolkata');
$curdt = date('Y-m-d');

// Count entries
$purchaseCount = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(code) FROM purentry"))[0];
$salesCount = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(invno) FROM salesentry"))[0];
$paymentCount = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(code) FROM payment"))[0];
$receiptCount = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(code) FROM receipt"))[0];
?>


<section class="content">
  <div class="container-fluid">
    <!-- Row 1: Entries -->
    <div class="row">
      <!-- Purchase Entry -->
      <div class="col-lg-3 col-6">
		  <div class="small-box" style="height: 160px; background-color: #ffe0b2;">
			<div class="inner">
			  <h4 style="color:#bf360c;">Purchase Entry</h4>
			  <p style="color:#bf360c;font-weight:bold;font-size:30px;"><?= $purchaseCount ?></p>
			</div>
			<div class="icon">
			  <i class="fas fa-file-invoice-dollar"></i>
			</div>
			<a href="purentry.php" class="small-box-footer">Go to Entry <i class="fas fa-arrow-circle-right"></i></a>
		  </div>
		</div>


      <!-- Sales Entry -->
      <div class="col-lg-3 col-6">
		  <div class="small-box" style="height: 160px; background-color: #dcedc8;">
			<div class="inner">
			  <h4 style="color:#33691e;">Sales Entry</h4>
			  <p style="color:#33691e;font-weight:bold;font-size:30px;"><?= $salesCount ?></p>
			</div>
			<div class="icon">
			  <i class="fas fa-file-signature"></i>
			</div>
			<a href="salesentry.php" class="small-box-footer">Go to Entry <i class="fas fa-arrow-circle-right"></i></a>
		  </div>
		</div>

      <!-- Payment Entry -->
      <div class="col-lg-3 col-6">
		  <div class="small-box" style="height: 160px; background-color: #fdd835;">
			<div class="inner">
			  <h4 style="color:#795548;">Payment Entry</h4>
			  <p style="color:#795548;font-weight:bold;font-size:30px;"><?= $paymentCount ?></p>
			</div>
			<div class="icon">
			  <i class="fas fa-credit-card"></i>
			</div>
			<a href="payment.php" class="small-box-footer">Go to Entry <i class="fas fa-arrow-circle-right"></i></a>
		  </div>
		</div>


      <!-- Receipt Entry -->
      <div class="col-lg-3 col-6">
		  <div class="small-box" style="height: 160px; background-color: #b3e5fc;">
			<div class="inner">
			  <h4 style="color:#0277bd;">Receipt Entry</h4>
			  <p style="color:#0277bd;font-weight:bold;font-size:30px;"><?= $receiptCount ?></p>
			</div>
			<div class="icon">
			  <i class="fas fa-receipt"></i>
			</div>
			<a href="receiptentry.php" class="small-box-footer">Go to Entry <i class="fas fa-arrow-circle-right"></i></a>
		  </div>
		</div>
    </div>

    <!-- Row 2: Reports -->
    <div class="row">
      <!-- Purchase Report -->
      <div class="col-lg-3 col-6">
        <div class="small-box" style="height: 160px; background-color: #ffe082;">
          <div class="inner">
            <h4 style="color:#ff6f00;">Purchase Report</h4>
            <p style="color:#ff6f00;">View Purchase History</p>
          </div>
          <div class="icon">
            <i class="fas fa-shopping-cart"></i>
          </div>
          <a href="pursearch.php" class="small-box-footer">More Info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>

      <!-- Sales Report -->
      <div class="col-lg-3 col-6">
        <div class="small-box" style="height: 160px; background-color: #b2ebf2;">
          <div class="inner">
            <h4 style="color:#006064;">Sales Report</h4>
            <p style="color:#006064;">View Sales History</p>
          </div>
          <div class="icon">
            <i class="fas fa-chart-line"></i>
          </div>
          <a href="salessearch.php" class="small-box-footer">More Info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>

      <!-- Payment Report -->
      <div class="col-lg-3 col-6">
        <div class="small-box" style="height: 160px; background-color: #ffe57f;">
          <div class="inner">
            <h4 style="color:#6d4c41;">Payment Report</h4>
            <p style="color:#6d4c41;">View Payment History</p>
          </div>
          <div class="icon">
            <i class="fas fa-money-bill-wave"></i>
          </div>
          <a href="paymentsearch.php" class="small-box-footer">More Info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>

      <!-- Receipt Report -->
      <div class="col-lg-3 col-6">
        <div class="small-box" style="height: 160px; background-color: #e1bee7;">
          <div class="inner">
            <h4 style="color:#6a1b9a;">Receipt Report</h4>
            <p style="color:#6a1b9a;">View Receipt History</p>
          </div>
          <div class="icon">
            <i class="fas fa-file-alt"></i>
          </div>
          <a href="receiptsearch.php" class="small-box-footer">More Info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>
    </div>

    <!-- Row 3: Additional Reports -->
    <div class="row">
		
		 <!-- Creditors -->
      <div class="col-lg-3 col-6">
        <div class="small-box" style="height: 160px; background-color: #c5cae9;">
          <div class="inner">
            <h4 style="color:#283593;">Creditors</h4>
            <p style="color:#283593;">Outstanding Payables</p>
          </div>
          <div class="icon">
            <i class="fas fa-user-minus"></i>
          </div>
          <a href="creditors.php" class="small-box-footer">View Creditors <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>
		
      <!-- Debtors -->
      <div class="col-lg-3 col-6">
        <div class="small-box" style="height: 160px; background-color: #f8bbd0;">
          <div class="inner">
            <h4 style="color:#880e4f;">Debtors</h4>
            <p style="color:#880e4f;">Outstanding Receivables</p>
          </div>
          <div class="icon">
            <i class="fas fa-user-clock"></i>
          </div>
          <a href="debtors.php" class="small-box-footer">View Debtors <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>

      <!-- Expense Report -->
      <div class="col-lg-3 col-6">
        <div class="small-box" style="height: 160px; background-color: #b7b2ff;">
          <div class="inner">
            <h4 style="color:#9d0cbf;">Expense Report</h4>
            <p style="color:#9d0cbf;">View Expense History</p>
          </div>
          <div class="icon">
            <i class="fas fa-file-invoice-dollar"></i>
          </div>
          <a href="expreport.php" class="small-box-footer">More Info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>

      <!-- Stock Report -->
      <div class="col-lg-3 col-6">
        <div class="small-box" style="height: 160px; background-color: #89e7ba;">
          <div class="inner">
            <h4 style="color:#33691e;">Stock Report</h4>
            <p style="color:#33691e;">View Stock Report</p>
          </div>
          <div class="icon">
            <i class="fas fa-file-signature"></i>
          </div>
          <a href="stockreport.php" class="small-box-footer">More Info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>


    <!-- /.content -->
	  <style>
		  /* Custom CSS for the table */
.custom-table {
	margin-left: 25px;
    width: 60%;
    background-color: whitesmoke;
	  border: 1px solid black; /* Add a border */
    padding: 10px; /* Add padding for better spacing */
}
.custom-table th,
.custom-table td {
    color: white; /* Text color */
}

	  </style>
<aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
		  </div>                     <!-- /.container-fluid -->
 
    <!-- /.content -->
 
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <strong>Copyright &copy; 2026 <a href="https://www.fiverr.com/s/Eg7VYk8" style="color:#007cbc">Mayur Joshi</a>.</strong> All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      
    </div>
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->
<!-- ChartJS -->
<script src="../admintemplate/plugins/chart.js/Chart.min.js"></script>
	<link rel="stylesheet" href="../admintemplate/plugins/chart.js/Chart.min.css">
	<link rel="stylesheet" href="../admintemplate/plugins/chart.js/Chart.css">

<script>
$(function () {
  bsCustomFileInput.init();
});
</script>

	
<script>
$( document ).ready(function() {
$("#index").addClass("active");
$("#index").css("background-color","#006699");
});
</script>
<?php if(isset($_GET['msg'])){
	$days=$_GET['days'];
	$msg='Your AMC Subscription Will Expire In '.$days.' Days..!';
	?>
	<script>
	$(document).ready(function() {
            		 swal('<?php echo $msg; ?>');
			});
      
</script>
<?php 
include('config.php');
date_default_timezone_set("Asia/Kolkata");
$curdt=date('Y-m-d',time());
//$curdt='2023-10-25';
$q1=mysqli_query($con,"select dt from amctbl where dt='$curdt'");
$r1=mysqli_fetch_array($q1);
$dt=$r1[0];
	if($dt==$curdt){}
	else{
		mysqli_query($con,"insert into amctbl (`dt`)VALUES('$curdt')");
		include('../admintemplate/PHPMailer/PHPMailerAutoload.php');
		$subject3 ="AMC Subscription Expiry Alert For ~ Billingdemo.";
		$message3 = $_REQUEST['message'];
//echo "Mailer..";
		$mail3 = new PHPMailer;
		// echo !extension_loaded('openssl')?"Not Available":"Available";
		$mail3->isSMTP();               // Set mailer to use SMTP
		//$mail->SMTPDebug = 1;
		//$mail->Host = 'mail.suprementerprise.com'; //'smtp.gmail.com';
		$mail3->Host = 'ssl://smtp.gmail.com'; //'smtp.gmail.com';
		$mail3->SMTPAuth = true;   // Enable SMTP authentication
		$mail3->Username = 'info@mksoftservice.com';
		$mail3->Password = 'ajwusstvddhavwck'; // SMTP password

		$mail3->SMTPSecure = 'ssl';         // Enable TLS encryption, `ssl` al
		$mail3->Port = 465;                 // TCP port to connect to

		$mail3->setFrom('info@mksoftservice.com', 'M.K.Softservice');
		$mail3->addAddress('kuldeep@mksoftservice.com');
		$mail3->isHTML(true);  // Set email format to HTML
		$message3 = "AMC Subscription For Billingdemo Will Expire In ".$days." Days..!!";
			
		$mail3->Body = $message3." ";
		$mail3->Subject =$subject3." ";
		if(!$mail3->send()) {
			$resp3 = $mail3->ErrorInfo;
			} else {
			$resp3 = "Email Sent";
			}

	}
} ?>

	
</body>
</html>
