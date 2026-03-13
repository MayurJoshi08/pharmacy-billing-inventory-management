<?php


//error_reporting(E_ALL);
//ini_set('display_errors', 1);
require_once '../admintemplate/vendor3/autoload.php';
ob_start();
include('config.php');
session_start();

$username=$_SESSION['dcname'];
//$username="K R ROADLINES";
$dd=$_GET['dd'];
$frmdt=$_GET['frmdt'];
$todt=$_GET['todt'];
?>
<!DOCTYPE HTML>
<html lang="en">
	<style>
  
	.vertical-text {
	transform: rotate(270deg);
	transform-origin: left top 0;
}
table{
border-collapse:collapse;
border:1px solid;
}	
</style>
	
	<link href="//db.onlinewebfonts.com/c/cd0381aa3322dff4babd137f03829c8c?family=Tahoma" rel="stylesheet" type="text/css"/> 
	
	<body>
		<h2 style="text-align:center">Demo Trading Company</h2>
		<h3 style="text-align:center; font-size: 15px;">Address</h3>
		<br>
		  <div class="card">
				<?php  
				include('config.php');
				$debcode=$_GET['dd'];
				$sql= mysqli_query($con,"select `name` from custmst where code=$debcode");
				
				$r=mysqli_fetch_array($sql);
				$name=$r['name'];
				?>
              <div class="card-header" style="background-color:#007cbc">
                <h3 class="card-title" style="font-size:22px;font-weight:bold;color:white" id="title">Details Of : <?php echo $name; ?></h3>
				  <div class="card-tools">
					<div class="input-group input-group-sm" style="width:120px;">
                  
					  </div>
                  </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">
               <table class="table table-hover text-nowrap table-bordered" id="tbl1" border="1">
                  <thead>
                    <tr style="vertical-align:bottom">
												
												<th style="width:100px;height:20px;">DATE</th>
                                               	<th style="width:100px;height:20px">TYPE</th>
												<th style="width:240px">INVOICE NO</th>
												<th style="text-align:right;width:150px">DEBIT AMOUNT</th>
												<th style="text-align:right;width:150px">CREDIT AMOUNT</th>
                                                
                    </tr>
                  </thead>
                  <tbody>
                     <?php 
							//ini_set("display_errors",1);
							//error_reporting(E_ALL);
							
					  $dbttl=0;
					  $crttl=0;
					  $dd=$_GET['dd'];
					  $frmdt=$_GET['frmdt'];
					  $todt=$_GET['todt'];
					  $fyr=date('y',strtotime($frmdt));
				   	  $lyr=date('y',strtotime($todt));
				   	  $m=date('m',strtotime($frmdt));
							$sql="SELECT `dt`,`code`,`add`,`less`,`other`,`tds` from `cust_ac` where `custid`='$dd'";
					  		if($frmdt<>"" && $todt<>""){
								$sql=$sql." and `dt` between '$frmdt' and '$todt'";
									if($m>3){
				   	  					if($fyr==$lyr){
						  					$lyr=$lyr+1;
						  					$year=$fyr."-".$lyr;
					  					}
				   	  				else{$year=$fyr.'-'.$lyr;}
					  				}
				   					else{
										$fyr=$lyr-1;
										$year=$fyr.'-'.$lyr;
									}
				   					//echo $year;
				   					define('DB_SERVER','dbm.mksoftservice.com');
									define('DB_USER','rudraind');
									define('DB_PASS' ,'a8e9yseju');
									if($year=='23-24'){
									define('NDB_NAME', 'dbserver_rudraind');
									}
									else{
										define('NDB_NAME', 'dbserver_rudraind'.$year);
									}
									$con = mysqli_connect(DB_SERVER,DB_USER,DB_PASS,NDB_NAME);
							}
							$sql=$sql." order by `dt`";
						//echo $sql;
							if(mysqli_query($con,$sql)){
						$data =mysqli_query($con,$sql);
						while ($row = mysqli_fetch_array($data))
						{
							$dt=$row[0];
							$dt=date("d-m-Y",strtotime($dt));
						 $invno=$row[1];
							$add=$row[2];
							 $less=$row[3];
							$disc=$row[4];
							$tds=$row[5];
							//$dbttl=$dbttl+$row[2];
							$crttl=$crttl+$row[3];
						if($add<>0){
							$bill=substr($invno,0,2);
							if($bill=='LT'){
								$dbttl=$dbttl+$row[2];
					  ?>

											
											<tr style="color:black">
												<td style="color:black;"><?php echo $dt; ?></td>
												
												<td style="color:black"><?php echo "Sales";?></td>
												<td style="color:black"><?php echo $invno; ?></td>
												<td style="color:black;text-align:right"><?php echo $add; ?></td>
												<td style="color:black;text-align:right"><?php echo $less; ?></td>
												
											</tr>
					 
					  
					  <?php } }
							if($less<>0){
							?>
							<tr style="color:black">
												<td style="color:black"><?php echo $dt; ?></td>
												<?php
													$code2=$row['code'];
													//$code2=strlen($code2);
													if($code2=='RICN'){$text='Credit Note';}
													else{$text='Receipt';}
								
												?>
												<td style="color:black"><?php echo $text; ?></td>
												<td style="color:black"><?php echo $invno; ?></td>
												<td style="color:black;text-align:right"><?php echo $add; ?></td>
												<td style="color:black;text-align:right"><?php echo $less; ?></td>
												
											</tr>
							<?php
							
							
							}
							
					  if($disc<>0){
					  ?>
						<tr>
						  <td><?php echo $dt; ?></td>
						 
						  <td><?php echo "DISCOUNT"; ?></td>
						  <td><?php echo $invno; ?></td>
						  <td></td>
						  <td style="text-align:right"><?php echo $disc; ?></td>
					  </tr>
						
					<?php 
					 $crttl=$crttl+$disc;
					  }	
						if($tds<>0){
					  ?>
						<tr>
						  <td><?php echo $dt; ?></td>
						 
						  <td><?php echo "TDS"; ?></td>
						  <td><?php echo $invno; ?></td>
						  <td></td>
						  <td style="text-align:right"><?php echo $tds; ?></td>
					  </tr>
						
					<?php 
					 $crttl=$crttl+$tds;
					  }
						
						
						
						
						}} ?>	
					
					  <tr>
						  <td></td>
						  <td></td>
						 <td style="text-align:right;font-weight:bold">OPENING BALANCE</td>
						  <?php
							 $qr=mysqli_query($con,"select `opnbal` from custmst where code='$dd'");
								$rs=mysqli_fetch_array($qr);
							  $opnbal=$rs['opnbal'];
						  
						 if($frmdt<>""){
								$date1 = date_create($frmdt);
								date_sub($date1, date_interval_create_from_date_string('1 days'));
  								$frmdt1= date_format($date1, 'Y-m-d');
								$sqlfrmopn="select sum(cast(`add` as decimal)- cast(less as decimal)) as opn from cust_ac where custid = '$dd' and dt between '01-01-2015'  and  '$frmdt1' group by custid";
								
									$qr1=mysqli_query($con,$sqlfrmopn);
								$rs1=mysqli_fetch_array($qr1);
							  $opnbal=$rs1['opn'];
								
							}
						
						  
							 ?>
						  <td style="text-align:right;font-weight:bold"><?php if($opnbal>0){echo $opnbal;} ?></td>
						  <td style="text-align:right;font-weight:bold"><?php if($opnbal<0){echo $opnbal;} ?></td>
					  </tr>
						<tr>
							<td></td>
							<td></td>
						  <td style="text-align:right;font-weight:bold">CURRENT TOTAL</td>
							<td style="text-align:right;font-weight:bold"><?php echo $dbttl; ?></td>
						  <td style="text-align:right;font-weight:bold"><?php echo $crttl; ?></td>
					  </tr>			
					  <tr>
						  
						  <td></td>
						  <td></td>
						  <td style="text-align:right;font-weight:bold">CLOSING BALANCE</td>
						 <?php 
							  $clbal=$opnbal+$dbttl-$crttl;
							?>
						  <td style="text-align:right;font-weight:bold"><?php if($clbal>0){echo $clbal;} ?></td>
						  <td style="text-align:right;font-weight:bold"><?php if($clbal<0){echo $clbal;} ?></td>
					  </tr>

                  </tbody>
                </table>
				 
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->

	
		
	</body>
	
</html>

		<?php 

use Spipu\Html2Pdf\Html2Pdf;
use Spipu\Html2Pdf\Exception\Html2PdfException;
use Spipu\Html2Pdf\Exception\ExceptionFormatter;


    $content = ob_get_clean();
//for($i=1; $i>=4; $i++){
	try {
    $html2pdf = new Html2Pdf('P', 'A4', 'fr');
    $html2pdf->setDefaultFont('Arial');
    $html2pdf->writeHTML($content);
		//
	
    $html2pdf->output("Debtors-Details.pdf");
		//
	//header('location:lrentry.php');
} catch (Html2PdfException $e) {
    $html2pdf->clean();

    $formatter = new ExceptionFormatter($e);
    echo $formatter->getHtmlMessage();
		exit;
}
//}
?>
