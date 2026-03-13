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
	
a.download = 'CREDITOR REPORT.xls';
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
            <h1>Creditors Report</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
				<li class="breadcrumb-item"><a href="index.php" style="color:#007cbc;">Home</a></li>
              <li class="breadcrumb-item" >Creditors Details Report</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
     <?php  
				include('config.php');
				$debcode=$_GET['cd'];
				$sql= mysqli_query($con,"select `name` from supmst where code='$debcode'");
				
				$r=mysqli_fetch_array($sql);
				$sname=$r['name'];
				?>
		<div class="col-12">
			<div class="card">
				<div class="card-header" style="background-color:#007cbc">
				  
                <h3 class="card-title" style="font-size:22px;font-weight:bold" id="title">Details Of : <?php echo $sname; ?></h3>
				  
              </div>
              <!-- /.card-header -->
              <div class="card-body">
				  <?php if(isset($_POST['search'])){$frmdt=$_POST['frmdt'];$todt=$_POST['todt'];$name=$_POST['name'];} ?>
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
				  
                <h3 class="card-title" style="font-size:22px;font-weight:bold" id="title">Laxmi Trading<br>Details Of : <?php echo $sname; ?></h3>
				  <div class="card-tools">
					<div class="input-group input-group-sm">
                   <button type="button" name="dwnld" id="dwnld" onclick="ExportToExcel()" class="btn btn-default" style="color:#007cbc;font-weight:bold">Download Excel</button>
					<a href="creditorsprint.php?cd=<?php echo $debcode; ?>&frmdt=<?php echo $frmdt; ?>&todt=<?php echo $todt; ?>" target="_blank"><button type="button" name="dwnldpdf" id="dwnldpdf"  class="btn btn-default" style="margin-left:8px;color:#007cbc;font-weight:bold">Download PDF</button></a>
					  </div>
                  </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">
<table class="table table-hover text-nowrap table-bordered" id="tbl1" border="1">
<thead>
<tr>
    <th style="width:200px;">Date</th>
    <th>Type</th>
    <th>Invoice No</th>
    <th style="text-align:right">Debit Amount</th>
    <th style="text-align:right">Credit Amount</th>
</tr>
</thead>

<tbody>

<?php
include('config.php');

$cd = $_GET['cd']; // supplier code

$dbttl = 0;
$crttl = 0;
$opnbal = 0;

$frmdt = $_POST['frmdt'] ?? '';
$todt  = $_POST['todt'] ?? '';

/* ================= OPENING BALANCE ================= */

// default opening from supmst
$qropn = mysqli_query($con,"SELECT opnbal FROM supmst WHERE code='$cd'");
$rsopn = mysqli_fetch_assoc($qropn);
$opnbal = $rsopn['opnbal'] ?? 0;

if(isset($_POST['search']) && $frmdt != ''){

    $date1 = date_create($frmdt);
    date_sub($date1, date_interval_create_from_date_string('1 days'));
    $frmdt1 = date_format($date1, 'Y-m-d');

    $sqlopn = "
        SELECT COALESCE(SUM(
            CAST(`add` AS DECIMAL(15,2)) -
            CAST(`less` AS DECIMAL(15,2)) -
            CAST(`other` AS DECIMAL(15,2)) -
            CAST(`tds` AS DECIMAL(15,2))
        ),0) AS opn
        FROM sup_ac
        WHERE supid='$cd'
        AND dt < '$frmdt'
    ";

    $rs1 = mysqli_fetch_assoc(mysqli_query($con,$sqlopn));
    $opnbal = $rs1['opn'];
}

/* ================= TRANSACTION QUERY ================= */

$sql = "SELECT * FROM sup_ac WHERE supid='$cd'";

if(isset($_POST['search']) && $frmdt != '' && $todt != ''){
    $sql .= " AND dt BETWEEN '$frmdt' AND '$todt'";
}

$sql .= " ORDER BY dt";

$data = mysqli_query($con,$sql);

while ($row = mysqli_fetch_assoc($data)) {

    $dt = date("d-m-Y",strtotime($row['dt']));
    $invno = $row['invno'];
    $add   = (float)$row['add'];
    $less  = (float)$row['less'];
    $disc  = (float)$row['other'];
    $tds   = (float)$row['tds'];

    /* ================= PURCHASE (DEBIT) ================= */
    if($add > 0){

        $dbttl += $add;
?>
<tr>
    <td><?php echo $dt; ?></td>
    <td>Purchase</td>
    <td>
        <a href="purentry.php?edit=<?php echo $invno;?>" target="_blank">
            <button class="btn btn-default btn-sm">
                <i class="fas fa-eye"></i>
            </button>
        </a>
        <?php echo $invno; ?>
    </td>
    <td style="text-align:right"><?php echo number_format($add,2); ?></td>
    <td style="text-align:right">0.00</td>
</tr>
<?php
    }

    /* ================= PAYMENT (CREDIT) ================= */
    if($less > 0){

        $crttl += $less;
?>
<tr>
    <td><?php echo $dt; ?></td>
    <td>Payment</td>
    <td>
        <a href="payment.php?edit=<?php echo $invno;?>" target="_blank">
            <button class="btn btn-default btn-sm">
                <i class="fas fa-eye"></i>
            </button>
        </a>
        <?php echo $invno; ?>
    </td>
    <td style="text-align:right">0.00</td>
    <td style="text-align:right"><?php echo number_format($less,2); ?></td>
</tr>
<?php
    }

    /* ================= DISCOUNT ================= */
    if($disc > 0){
        $crttl += $disc;
?>
<tr>
    <td><?php echo $dt; ?></td>
    <td>Discount</td>
    <td><?php echo $invno; ?></td>
    <td style="text-align:right">0.00</td>
    <td style="text-align:right"><?php echo number_format($disc,2); ?></td>
</tr>
<?php
    }

    /* ================= TDS ================= */
    if($tds > 0){
        $crttl += $tds;
?>
<tr>
    <td><?php echo $dt; ?></td>
    <td>TDS</td>
    <td><?php echo $invno; ?></td>
    <td style="text-align:right">0.00</td>
    <td style="text-align:right"><?php echo number_format($tds,2); ?></td>
</tr>
<?php
    }

} // end while

/* ================= CLOSING ================= */

$opnbal = (float)$opnbal;
$dbttl  = (float)$dbttl;
$crttl  = (float)$crttl;

$clbal = $opnbal + $dbttl - $crttl;
?>

<!-- OPENING -->
<tr style="font-weight:bold">
    <td></td>
    <td></td>
    <td style="text-align:right">OPENING BALANCE</td>
    <td style="text-align:right"><?php echo ($opnbal>0)?number_format($opnbal,2):''; ?></td>
    <td style="text-align:right"><?php echo ($opnbal<0)?number_format(abs($opnbal),2):''; ?></td>
</tr>

<!-- CURRENT TOTAL -->
<tr style="font-weight:bold">
    <td></td>
    <td></td>
    <td style="text-align:right">CURRENT TOTAL</td>
    <td style="text-align:right"><?php echo number_format($dbttl,2); ?></td>
    <td style="text-align:right"><?php echo number_format($crttl,2); ?></td>
</tr>

<!-- CLOSING -->
<tr style="font-weight:bold">
    <td></td>
    <td></td>
    <td style="text-align:right">CLOSING BALANCE</td>
    <td style="text-align:right"><?php echo ($clbal>0)?number_format($clbal,2):''; ?></td>
    <td style="text-align:right"><?php echo ($clbal<0)?number_format(abs($clbal),2):''; ?></td>
</tr>

</tbody>
</table>

<a id="back-to-top" href="#" class="btn back-to-top"
   style="background-color:#007cbc" role="button">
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
$("#creditreport").addClass("active");

});
</script>	

</body>
</html>
