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
  <script>
	function ExportToExcel(){
       var htmltable= document.getElementById('tbl1');
       var html = htmltable.outerHTML;
		var htmltitle= document.getElementById('title');
       var title = htmltitle.outerHTML;
	  var a = document.createElement('a');
//getting data from our div that contains the HTML table
var data_type = 'data:application/vnd.ms-excel';
a.href = data_type + ', ' + encodeURIComponent(title) + encodeURIComponent(html);
//setting the file name
	
a.download = 'DEBTORS REPORT.xls';
//triggering the function
a.click();
//just in case, prevent default behaviour
//e.preventDefault();
return (a);
    }
</script>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Debtors Report</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
				<li class="breadcrumb-item"><a href="index.php" style="color:#007cbc;">Home</a></li>
              <li class="breadcrumb-item" >Debtors Details Report</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
     <?php  
				include('config.php');
				
				$debcode=$_GET['dd'];
				$sql= mysqli_query($con,"select `name` from custmst where code='$debcode'");
				
				$r=mysqli_fetch_array($sql);
				$name=$r['name'];
				?>
		<div class="col-12">
			<div class="card">
				<div class="card-header" style="background-color:#007cbc">
				  
                <h3 class="card-title" style="font-size:22px;font-weight:bold" id="title">Details Of : <?php echo $name; ?></h3>
				  
              </div>
              <!-- /.card-header -->
              <div class="card-body">
				  <?php 
				  
				 $name='';
				 $frmdt='';
				 $todt='';
				 if(isset($_POST['search'])){$frmdt=$_POST['frmdt'];$todt=$_POST['todt'];} ?>
				   <form action="" method="post">
				  <div class="row form-group">
					  				<div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label" style="margin-left:25px;margin-right:0px">From Date</label>
                                                
                                                   <input type="date" class="form-control" name="frmdt" style="margin-left:25px" value="<?php echo $frmdt; ?>">
                                                </div>
					  <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label" style="margin-left:25px;margin-right:0px">To Date</label>
                                                
                                                   <input type="date" name="todt" id="todt" class="form-control" style="margin-left:25px" value="<?php echo $todt; ?>">
                                                </div>
					  <div style="margin-top:30px">
					   <button type="submit" name="search" id="search" class="btn btn-primary" style="color:white;background-color:#007cbc;font-weight:bold;margin-left:25px">Search</button></div>
					  </div>
</form>
				</div>
			</div>
				<div class="card">
				
              <div class="card-header" style="background-color:#007cbc">
				  
                <h3 class="card-title" style="font-size:22px;font-weight:bold" id="title">Mital Medical & Provision Store<br>Details Of : <?php echo $name; ?></h3>
				  <div class="card-tools">
					<div class="input-group input-group-sm">
                   <button type="button" name="dwnld" id="dwnld" onclick="ExportToExcel()" class="btn btn-default" style="color:#007cbc;font-weight:bold">Download Excel</button>
					<a href="debtorsprint.php?dd=<?php echo $debcode; ?>&frmdt=<?php echo $frmdt; ?>&todt=<?php echo $todt; ?>" target="_blank"><button type="button" name="dwnldpdf" id="dwnldpdf"  class="btn btn-default" style="margin-left:8px;color:#007cbc;font-weight:bold">Download PDF</button></a>
					  </div>
                  </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">
               <?php
include('config.php');

$dbttl = 0;
$crttl = 0;

/* GET CUSTOMER ID SAFELY */
$dd = isset($_GET['dd']) ? intval($_GET['dd']) : 0;

/* DATE FILTER */
$frmdt = "";
$todt  = "";

if(isset($_POST['search'])){
    $frmdt = $_POST['frmdt'] ?? "";
    $todt  = $_POST['todt'] ?? "";
}

/* DEBUG CHECK (REMOVE AFTER TESTING) */
/*
echo "Customer ID : ".$dd;
*/

/* MAIN QUERY */
$sql = "SELECT dt, code, invno, custid, `add`, `less`, `other`, `tds`
        FROM cust_ac
        WHERE custid = $dd";

if(!empty($frmdt) && !empty($todt)){
    $sql .= " AND dt BETWEEN '$frmdt' AND '$todt'";
}

$sql .= " ORDER BY dt ASC";

$data = mysqli_query($con, $sql);

if(!$data){
    die("Query Failed : " . mysqli_error($con));
}
?>

<table class="table table-hover text-nowrap table-bordered" border="1">
<thead>
<tr>
    <th>Date</th>
    <th>Type</th>
    <th>Invoice No</th>
    <th style="text-align:right">Debit</th>
    <th style="text-align:right">Credit</th>
</tr>
</thead>
<tbody>

<?php
if(mysqli_num_rows($data) > 0){

while($row = mysqli_fetch_assoc($data)){

    $dt = date("d-m-Y", strtotime($row['dt']));
    $invno = $row['code'];

    $add  = floatval($row['add']);
    $less = floatval($row['less']);
    $disc = floatval($row['other']);
    $tds  = floatval($row['tds']);

    /* SALES (DEBIT) */
    if($add > 0){
        $dbttl += $add;
?>
<tr>
    <td><?php echo $dt; ?></td>
    <td>Sales</td>
    <td><?php echo $invno; ?></td>
    <td style="text-align:right"><?php echo number_format($add,2); ?></td>
    <td></td>
</tr>
<?php
    }

    /* RECEIPT / CREDIT */
    if($less > 0){
        $crttl += $less;
?>
<tr>
    <td><?php echo $dt; ?></td>
    <td>Receipt</td>
    <td><?php echo $invno; ?></td>
    <td></td>
    <td style="text-align:right"><?php echo number_format($less,2); ?></td>
</tr>
<?php
    }

    /* DISCOUNT */
    if($disc > 0){
        $crttl += $disc;
?>
<tr>
    <td><?php echo $dt; ?></td>
    <td>Discount</td>
    <td><?php echo $invno; ?></td>
    <td></td>
    <td style="text-align:right"><?php echo number_format($disc,2); ?></td>
</tr>
<?php
    }

    /* TDS */
    if($tds > 0){
        $crttl += $tds;
?>
<tr>
    <td><?php echo $dt; ?></td>
    <td>TDS</td>
    <td><?php echo $invno; ?></td>
    <td></td>
    <td style="text-align:right"><?php echo number_format($tds,2); ?></td>
</tr>
<?php
    }

} // while
} else {
?>
<tr>
    <td colspan="5" style="text-align:center;color:red;font-weight:bold;">
        No Records Found
    </td>
</tr>
<?php
}
?>

<?php
/* OPENING BALANCE */
$opnbal = 0;

if(!empty($frmdt)){
    $sqlopn = "SELECT SUM(`add` - `less` - `other` - `tds`) as opn
               FROM cust_ac
               WHERE custid = $dd
               AND dt < '$frmdt'";

    $res = mysqli_query($con,$sqlopn);
    $row = mysqli_fetch_assoc($res);
    $opnbal = floatval($row['opn']);
} else {
    $res = mysqli_query($con,"SELECT opnbal FROM custmst WHERE code = $dd");
    $row = mysqli_fetch_assoc($res);
    $opnbal = floatval($row['opnbal']);
}
?>

<tr>
    <td colspan="3" style="text-align:right;font-weight:bold;">Opening Balance</td>
    <td style="text-align:right;font-weight:bold;">
        <?php echo ($opnbal > 0) ? number_format($opnbal,2) : ''; ?>
    </td>
    <td style="text-align:right;font-weight:bold;">
        <?php echo ($opnbal < 0) ? number_format(abs($opnbal),2) : ''; ?>
    </td>
</tr>

<tr>
    <td colspan="3" style="text-align:right;font-weight:bold;">Current Total</td>
    <td style="text-align:right;font-weight:bold;"><?php echo number_format($dbttl,2); ?></td>
    <td style="text-align:right;font-weight:bold;"><?php echo number_format($crttl,2); ?></td>
</tr>

<?php
$closing = $opnbal + $dbttl - $crttl;
?>

<tr>
    <td colspan="3" style="text-align:right;font-weight:bold;">Closing Balance</td>
    <td style="text-align:right;font-weight:bold;">
        <?php echo ($closing > 0) ? number_format($closing,2) : ''; ?>
    </td>
    <td style="text-align:right;font-weight:bold;">
        <?php echo ($closing < 0) ? number_format(abs($closing),2) : ''; ?>
    </td>
</tr>

</tbody>
</table>
				 
				  <a id="back-to-top" href="#" class="btn  back-to-top" style="background-color:#007cbc" role="button" aria-label="Scroll to top">
      <i class="fas fa-chevron-up"></i>
    </a>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <div class="float-right d-none d-sm-block">
      <!--<b>Version</b> 3.1.0-rc-->
    </div>
    <strong>Copyright &copy; 2026 <a href="https://www.fiverr.com/s/Eg7VYk8" style="color:#007cbc">Mayur Joshi</a>.</strong> All rights reserved.
	
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<script>
$(function () {
  bsCustomFileInput.init();
});
</script>

<script>
$( document ).ready(function() {
$("#reportss").addClass("menu-open");
$("#reportaa").addClass("active");
$("#reportaa").css("background-color","#007cbc");
$("#accountss").addClass("menu-open");
$("#accountaa").addClass("active");
$("#accountaa").css("background-color","ofwhite");
$("#debtreport").addClass("active");

});
</script>	

</body>
</html>
