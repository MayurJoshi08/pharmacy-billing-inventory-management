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
function ExportToExcel() {
    var htmltable = document.getElementById('tbl1');
    var tableHTML = htmltable.outerHTML;

    // Company name and report title (center aligned)
    var companyName = '<div style="font-weight:bold; font-size:18px; text-align:center;">Demo Trading Company</div>';
    var reportTitle = '<div style="font-weight:bold; font-size:16px; text-align:center;">DEBTORS REPORT</div>';
    var blankLine = '<br>';

    // Combine all content
    var fullContent = companyName + reportTitle + blankLine + tableHTML;

    // Create downloadable Excel link
    var data_type = 'data:application/vnd.ms-excel';
    var a = document.createElement('a');
    a.href = data_type + ', ' + encodeURIComponent(fullContent);
    a.download = 'DEBTORS REPORT.xls';

    // Trigger download
    a.click();
    return a;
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
				<li class="breadcrumb-item"><a href="index.html" style="color:#007cbc;">Home</a></li>
              <li class="breadcrumb-item" >Debtors Report</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
     <?php if(isset($_POST['search'])){$name=$_POST['name'];} ?>
				   <form action="" method="post">
				  
					  <div class="row form-group">
                                                <div class="col col-md-3" style="margin-left:25px">
                                                    <label for="hf-password" class=" form-control-label" style="margin-right:0px">Billto</label>
                                                
                                                   <select id="name" name="name"  class="select2" style="width:100%;margin-left:25px">
													   <?php if($name<>''){ ?><option><?php echo $name; ?></option><?php } ?>
														<option value="">~~SELECT~~</option>
														<?php $sql2=mysqli_query($con,"select distinct name from custmst order by name");
														while($res2=mysqli_fetch_array($sql2)){
														?>
														<option><?php echo $res2['name']; ?></option>
														<?php } ?>
													</select>
                                                </div>
					   <div style="margin-top:30px">
					   <button type="submit" name="search" id="search" class="btn btn-primary" style="color:white;background-color:#007cbc;font-weight:bold;margin-left:25px">Search</button>
						   <button type="submit" name="custbtn" id="custbtn" class="btn btn-primary " style="color:white;background-color:#007cbc;font-weight:bold;">Update Next Year Account</button></div>
                                            </div>
				  </form>

		<div class="col-12">
            <div class="card">
              <div class="card-header" style="background-color:#007cbc">
                <h3 class="card-title" style="font-weight:bold">Debtors Report</h3>
				  <div class="card-tools">
					<div class="input-group input-group-sm" style="width:120px;">
                   <button type="submit" name="dwnld" id="dwnld" onclick="ExportToExcel()" class="btn btn-default" style="color:#007cbc;font-weight:bold">Download</button>
						<!--<button id="pdf" class="btn btn-info">TO PDF</button> -->
					  </div>
                  </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap" id="tbl1" border="1">
                  <thead>
                    <tr>
                     						    <th>Sr No</th>
                                                <th>Customer Name</th>
												<th>Mobile No</th>
                                                <th>Amount</th>
												<th style="text-align:center">View</th>
                                                
                    </tr>
                  </thead>
           <tbody>
<?php
include('config.php');

$srno = 0;
$total = 0;
$srchflag = false;
$custflag = false;

$sql = "SELECT * FROM custmst WHERE 1=1";

if (isset($_POST['search'])) {
    $srchflag = true;
    $name = $_POST['name'];
    if ($name != "") {
        $sql .= " AND name = '$name'";
    }
}

$sql .= " ORDER BY name ASC";

if (isset($_POST['custbtn'])) {
    $custflag = true;
}

$result = mysqli_query($con, $sql);

while ($row = mysqli_fetch_array($result)) {

    $bcode = $row['code'];

    $sql2 = "SELECT 
            SUM(CAST(`add` AS DECIMAL(10,2)) 
            - CAST(`less` AS DECIMAL(10,2)) 
            - CAST(`other` AS DECIMAL(10,2)) 
            - CAST(`tds` AS DECIMAL(10,2))) AS balance
            FROM cust_ac 
            WHERE custid='$bcode'";

    $result2 = mysqli_query($con, $sql2);
    $row2 = mysqli_fetch_array($result2);
    $amount = $row2['balance'];

    if ($srchflag || $amount != 0) {

        $srno++;
        ?>
        <tr>
            <td><?php echo $srno; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['mobile']; ?></td>
            <td><?php echo number_format($amount,2); ?></td>
            <td style="text-align:center">
                <a href="debtor_detail.php?dd=<?php echo $bcode; ?>">
                    <button class="btn btn-default btn-sm" type="button">
                        <i class="fas fa-eye"></i>
                    </button>
                </a>
            </td>
        </tr>
        <?php

        $total += $amount;

        // Opening balance update (same DB)
        if ($custflag) {

            mysqli_query($con, "UPDATE custmst SET opnbal='$amount' WHERE code='$bcode'");

            mysqli_query($con, "DELETE FROM cust_ac WHERE code='$bcode'");

            mysqli_query($con, "INSERT INTO cust_ac 
                (code, dt, invno, custid, `add`, `less`, `other`, `tds`) 
                VALUES 
                ('$bcode', '2023-04-01', '', '$bcode', '$amount', '0', '0', '0')");
        }
    }
}
?>
<tr>
    <td></td>
    <td></td>
    <td><strong>Total</strong></td>
    <td><strong><?php echo number_format($total,2); ?></strong></td>
    <td></td>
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

<!-- ./wrapper -->
<script>
$(function () {
  bsCustomFileInput.init();
});
</script>
	<script src="../admintemplate/plugins/select2/js/select2.full.min.js"></script>
	  <script>
	$(function () {
    //Initialize Select2 Elements
    $('.select2').select2()
	})
    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })  
			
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
