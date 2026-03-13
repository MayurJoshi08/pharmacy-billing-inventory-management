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
.select2-selection--single {
  height: 100% !important;
}
.select2-selection__rendered{
  word-wrap: break-word !important;
  text-overflow: inherit !important;
  white-space: normal !important;
	}</style>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Credit Note Entry</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
				<li class="breadcrumb-item"><a href="index.php" style="color:#007cbc">Home</a></li>
              <li class="breadcrumb-item">Credit Note Entry</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">
           
                      <!-- Horizontal Form -->
            <div class="card">
              <div class="card-header" style="background-color:#007cbc;color:white">
				  <h3 class="card-title"><b>Credit Note Entry</b></h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form class="form-horizontal" method="post" action="crninput.php" id="formfield">
	  <?php
		$curdt = date( 'Y-m-d', time ());
		$ctime=date("h:i:s A",time());		
		$cmonth=date('M',time());
		
		$query=mysqli_query($con,"SELECT MAX(cast(substr(icno,4) as decimal)) as code1 from `crnentry`");
		$results = mysqli_fetch_array($query);
		$code = $results['code1']+1;
		$pcode=$results['code1'];
				  
		$clen=strlen($code);
		if($clen=='4'){$ad='0';}
		if($clen=='3'){$ad='00';}
		if($clen=='2'){$ad='000';}
		if($clen=='1'){$ad='00000';}
		$icno='CN-'.$ad.$code;
		$prevcode='CN-'.$ad.$pcode;
		date_default_timezone_set('Asia/Kolkata');
		 
		if(isset($_GET['edit'])){
					$code=$_GET['edit'];
					//echo $code;
					$update= true;
					$qry="SELECT * FROM `crnentry` WHERE `icno` = '$code'";
					
	
						$result=mysqli_query($con,$qry);
						if(count($result == 1)){

								$row=mysqli_fetch_array($result);
										$icno1=$row['icno'];
										$dt=$row['dt'];
										$cncode=$row['cnor'];
										$q1=mysqli_query($con,"select name from custmst where code='$cncode'");
										$r1=mysqli_fetch_array($q1);
										$cnor=$r1[0];
										$cneecode=$row['cnee'];
										$q2=mysqli_query($con,"select name,stcode from custmst where code='$cneecode'");
										$r2=mysqli_fetch_array($q2);
										$cnee=$r2[0];
										$vehno=$row['vehno'];
							$amount=$row['amount'];
							$pvtnote=$row['pvtnote'];
							$nartion=$row['nartion'];
										
									
							}  
						}	 
			
				  ?>
<div style="max-width: 800px; margin: 20px; padding: 20px;">
    <style>
        .form-group {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        .form-group label {
            flex: 0 0 120px; /* Adjust label width as needed */
            margin-right: 10px;
            white-space: nowrap; /* Ensures the label text does not wrap */
        }
        .form-group input, .form-group select {
            flex: 1; /* Takes the rest of the space */
            padding: 10px;
            border: 1px solid #ccc;
            min-width: 0; /* Fixes flexbox issues where children might not shrink */
        }
        .select2-container { /* Ensure the select2 JS library adjusts properly */
            width: 100% !important; /* Forces the select2 to take up all available space */
        }
    </style>

    <div class="form-group">
        <label for="icno">Bill No.</label>
        <input type="text" id="icno" name="icno" value="<?php echo (isset($_GET['edit']) || isset($_GET['view'])) ? $icno1 : $icno; ?>" class="form-control">
    </div>

    <div class="form-group">
        <label for="dt">Date</label>
        <input type="date" id="dt" name="dt" class="form-control" value="<?php echo isset($_GET['edit']) ? $dt : $curdt; ?>">
    </div>

    <div class="form-group">
        <label for="cnor">Party Account</label>
        <select id="cnor" name="cnor" class="form-control select2">
            <?php if ($cnor != "") { ?>
                <option value="<?php echo $cncode; ?>"><?php echo $cnor; ?></option>
            <?php } ?>
            <option value="">~~SELECT~~</option>
            <?php
            $sql = "SELECT `code`,`name` FROM `custmst` ORDER BY `code`";
            $que = mysqli_query($con, $sql);
            while ($row = mysqli_fetch_array($que)) {
            ?>
                <option value="<?php echo $row['code']; ?>"><?php echo $row['name']; ?></option>
            <?php } ?>
        </select>
    </div>

    <div class="form-group">
        <label for="amount">Amount</label>
        <input type="text" name="amount" id="amount" value="<?php echo $amount; ?>" class="form-control">
    </div>

    <div class="form-group">
        <label for="pvtnote">Private Note</label>
        <input type="text" name="pvtnote" id="pvtnote" value="<?php echo $pvtnote; ?>" class="form-control">
    </div>

    <div class="form-group">
        <label for="nartion">Narration</label>
        <input type="text" name="nartion" id="nartion" value="<?php echo $nartion; ?>" class="form-control">
    </div>
</div>


		<!--</div>
	</div>-->
				 
				 
			 <!-----footer----->
                                <div class="card-footer">
								<?php if(isset($_GET['edit'])){ ?>
                                        <button type="submit" name="update" value="Update" id="update" class="btn btn-primary float-right" style="margin-left:6px">
											Update
										</button>
										<?php }else{
										?>	
                  <button type="submit" name="save" value="Save" class="btn btn-success float-right" style="margin-left:6px">Save</button>
									<?php } ?>
                  <a href="creditnotesearch.php"><button type="button" class="btn btn-danger float-right">Back</button></a>
                </div>
                 <a id="back-to-top" href="#" class="btn back-to-top" style="background-color:#007cbc" role="button" aria-label="Scroll to top">
      <i class="fas fa-chevron-up"></i>
    </a>
                <!-- /.card-footer -->
              </form>
		  </div>
		</div>
	
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
	
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <div class="float-right d-none d-sm-block">
      <!--<b>Version</b> 3.1.0-rc-->
    </div>
    <strong>Copyright &copy; 2022 <a href="https://www.mksoftservice.com" style="color:#007cbc">M.K.Softservice</a>.</strong> All rights reserved.
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- Page specific script -->

<script>
$(function () {
  bsCustomFileInput.init();
});
</script>
<script>
		   // $("#billto").select2().on('select2-focus',function(){ $(this).select2('open'); });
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

	   <script src="../admintemplate/plugins/select2/js/select2.full.min.js"></script>
	  <script>
	$(function () {
    //Initialize Select2 Elements
    $('.select2').select2()
	
    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })  
	
	$('#commodit').select2({
	  tags:true
	})	
	$('#po').select2({
		tags:true
	})	
	$('#po').select2({
		tags:true
	})	
	$('#des').select2({
		tags:true
	})	
	$('#lin').select2({
		tags:true
	})
	})
</script>

<script>
$( document ).ready(function() {
$("#entries").addClass("menu-open");
$("#entriesa").addClass("active");
$("#entriesa").css("background-color","#007cbc");
$("#accounts").addClass("menu-open");
$("#accounta").addClass("active");
$("#accounta").css("background-color","ofwhite");
$("#creditent").addClass("active");
});
</script>
<script>
    
</script>

</body>
</html>
