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
<script type="text/javascript">
function ExportToExcel() {
    // Get values from input fields
    var fromDate = document.getElementById('frmdt').value;
    var toDate = document.getElementById('todt').value;
    var itemName = document.getElementById('item').value;

    // Get table HTML
    var htmlTable = document.getElementById('tbl1').outerHTML;

    // Build header content
    var companyName = '<div style="font-weight:bold; font-size:18px; text-align:center;">Demo Trading Company</div>';
    var reportTitle = '<div style="font-weight:bold; font-size:16px; text-align:center;">STOCK REPORT</div>';
    var datePeriod = '<div style="text-align:center;">Date Period: ' + fromDate + ' TO ' + toDate + '</div>';
    var itemLine = '<div style="text-align:center;">Item Name: ' + itemName + '</div>';
    var blankLine = '<br>';

    // Combine all content
    var fullContent = companyName + reportTitle + datePeriod + itemLine + blankLine + htmlTable;

    // Create downloadable Excel file
    var data_type = 'data:application/vnd.ms-excel';
    var a = document.createElement('a');
    a.href = data_type + ', ' + encodeURIComponent(fullContent);
    a.download = 'STOCK REPORT.xls';
    a.click();

    return a;
}
</script>


<body class="hold-transition sidebar-mini">

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Stock Report</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
				<li class="breadcrumb-item"><a href="index.php" style="color:#007cbc;">Home</a></li>
              <li class="breadcrumb-item" >Stock Report</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>


    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        
        <div class="row">
			<form action="" method="post">
				<div class="row form-group">
			<?php if(isset($_POST['search'])){$frmdt=$_POST['frmdt'];$todt=$_POST['todt'];$item=$_POST['item'];$check=$_POST['check'];}else{$frmdt="";$item="";$todt="";$check="";}
					date_default_timezone_set('Asia/Kolkata');
					$currentTime = date( 'Y-m-d', time ());
			?>
			
					<div class="row form-group" style="margin-left:30px">
						<div class="row form-group">
												 <div class="col-6 col-md-12">
                                                    <label for="hf-password" class=" form-control-label">From Date</label>
                                                
                                                   <input type="date" class="form-control" name="frmdt" id="frmdt" value="<?php if(isset($_POST['search'])){echo $frmdt;} ?>">
                                                </div>
						</div>
						<div class="row form-group" style="margin-left:10px">
												 <div class="col-6 col-md-12">
                                                    <label for="hf-password" class=" form-control-label">To Date</label>
                                                
                                                   <input type="date" class="form-control" name="todt" id="todt" value="<?php if(isset($_POST['search'])){echo $todt;} ?>">
                                                </div>
						</div>
						<div class="row form-group" style="margin-left:10px;margin-right:10px">
												 <div class="col col-md-6">
                                                    <label for="hf-password" class=" form-control-label">Item Name</label>
                                                
                                                   <select  class="select2"   id="item" name="item" style="width:200px" >
													<?php if($item<>""){ ?> <option><?php echo $item; ?></option><?php } ?>
                    									<option value="">~SELECT~</option>
													 		<?php
                     											include('config.php');
                       											$res= mysqli_query($con,"select distinct `icode` from prod_stk order by `icode` asc");
													   			while($row= mysqli_fetch_array($res))
                       											{
                      											?>
                      											<option><?php echo $row[0]; ?></option>
                      											<?php
                      											}
                      											?>
                    							</select>
                                                </div>
						</div>
							<div class="row form-group" style="margin-left:10px;margin-right:10px">
												 <div class="col col-md-6">
													 <label for="hf-password" class=" form-control-label">Records</label>
                                                    <select  class="select2" id="check" name="check" style="width:200px">
													<?php if($check<>""){ ?> <option><?php echo $check; ?></option><?php } ?>
                    									<option value="">~SELECT~</option>
														<option>Show All</option>	
                    							</select>
                                                </div>
						</div>
						<div style="margin-top:30px;margin-left:10px">
					   <button type="submit" name="search" id="search" class="btn btn-primary" style="color:white;background-color:#007cbc;font-weight:bold">Search</button>
						</div>
						<div style="margin-top:30px;margin-left:20px">
					   <!--<button type="submit" name="stkbtn" id="stkbtn" class="btn btn-primary " style="color:white;background-color:rgba(16,66,157,1);font-weight:bold;">Update Next Year Stock</button>-->
						</div>
	</div>
					
				</div>
			</form>
			
          <div class="col-12">
<div class="card">
<div class="card-header" style="background-color:#007cbc;">
    <h3 class="card-title" style="color:white;font-weight:bold">STOCK REPORT</h3>
    <div class="card-tools">
        <button type="button" onclick="ExportToExcel()" 
            class="btn btn-default" 
            style="color:#007cbc;font-weight:bold">
            Download
        </button>
    </div>
</div>

<div class="card-body table-responsive p-0" style="height:470px;">
<table class="table table-head-fixed table-hover text-nowrap" id="tbl1" border="1">
<thead>
<tr>
    <th style="width:10px">Sr No</th>
    <th>Description</th>
    <th>Item Name</th>
    <th>Opn.</th>
    <th>Purch.</th>
    <th>Sales</th>
    <th>Clos.</th>
</tr>
</thead>

<tbody>

<?php
include('config.php');

$srno = 0;
$topn = 0;
$tpur = 0;
$tsale = 0;
$tcl = 0;

$frmdt = $_POST['frmdt'] ?? '';
$todt  = $_POST['todt'] ?? '';
$check = $_POST['check'] ?? 'Show All';

if(isset($_POST['search'])){

    /* ---------- Get Distinct Items ---------- */
    $sql = "
SELECT DISTINCT ps.icode, pc.description 
FROM prod_stk ps
LEFT JOIN purchild pc ON ps.icode = pc.item
ORDER BY ps.icode
";
    $data = mysqli_query($con,$sql);

    while($row = mysqli_fetch_assoc($data)){

        $icode = $row['icode'];  // this is item name
        $description = $row['description'] ?? '';

        /* ---------- OPENING STOCK ---------- */
        $opnbl = 0;

        if($frmdt != ''){
            $pdate = date_create($frmdt);
            date_sub($pdate,date_interval_create_from_date_string("1 days"));
            $outdt = date_format($pdate,"Y-m-d");

            $q1 = mysqli_query($con,"
                SELECT 
                    COALESCE(SUM(`add`),0) as addqty,
                    COALESCE(SUM(`less`),0) as lessqty
                FROM prod_stk 
                WHERE icode='$icode' 
                AND dt <= '$outdt'
            ");

            $r1 = mysqli_fetch_assoc($q1);
            $opnbl = (float)$r1['addqty'] - (float)$r1['lessqty'];
        }

        /* ---------- CURRENT PERIOD ---------- */
        $pur = 0;
        $sale = 0;

        if($frmdt != '' && $todt != ''){
            $q2 = mysqli_query($con,"
                SELECT 
                    COALESCE(SUM(`add`),0) as purqty,
                    COALESCE(SUM(`less`),0) as saleqty
                FROM prod_stk 
                WHERE icode='$icode'
                AND dt BETWEEN '$frmdt' AND '$todt'
            ");

            $r2 = mysqli_fetch_assoc($q2);

            $pur  = (float)$r2['purqty'];
            $sale = (float)$r2['saleqty'];
        }

        $cl = $opnbl + $pur - $sale;

        /* ---------- Hide Negative If Needed ---------- */
        if($check != 'Show All' && $cl < 0){
            continue;
        }

        $srno++;

        $topn  += $opnbl;
        $tpur  += $pur;
        $tsale += $sale;
        $tcl   += $cl;
?>

<tr>
    <td><?php echo $srno; ?></td>
    <td><?php echo $description; ?></td>
    <td><?php echo $icode; ?></td>
    <td><?php echo number_format($opnbl,2); ?></td>
    <td><?php echo number_format($pur,2); ?></td>
    <td><?php echo number_format($sale,2); ?></td>
    <td><?php echo number_format($cl,2); ?></td>
</tr>

<?php
    } // end while
}
?>

<tr style="font-weight:bold">
    <td></td>
    <td>Total</td>
    <td><?php echo number_format($topn,2); ?></td>
    <td><?php echo number_format($tpur,2); ?></td>
    <td><?php echo number_format($tsale,2); ?></td>
    <td><?php echo number_format($tcl,2); ?></td>
</tr>

</tbody>
</table>
</div>
</div>
</div>
		  
</div>
		  <a id="back-to-top" href="#" class="btn  back-to-top" style="background-color:rgba(16,66,157,1);" role="button" aria-label="Scroll to top">
      <i class="fas fa-chevron-up"></i>
    </a>
            

        </div>
        <!-- /.row -->
		
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <div class="float-right d-none d-sm-block">
      
    </div>
     <strong>Copyright &copy; 2026 <a href="https://www.fiverr.com/s/Eg7VP8Y" style="color:#007cbc">Mayur Joshi</a>.</strong> All rights reserved.
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->

	<script>

	 var tabPressed = false;

    $(document).keydown(function (e) {
        // Listening tab button.
        if (e.which == 9) {
            tabPressed = true;
        }
    });

    $(document).on('focus', '.select2', function() {
        if (tabPressed) {
            tabPressed = false;
            $(this).siblings('select').select2('open');
        }
    });
	
</script>
<!-- Page specific script -->
<script>
  $(function () {
    //Initialize Select2 Elements
    $('.select2').select2()

    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })
  })
</script>
<script>
$( document ).ready(function() {
$("#reports").addClass("menu-open");
$("#reportsa").addClass("active");
$("#reportsa").css("background-color","#007cbc");
$("#stkreport").addClass("active");
//$("#fgstk").css("background-color","rgba(255,255,255,.1)");
//$("#fgstk").css("color","white");
});
</script>
</body>
</html>
