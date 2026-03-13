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
            <h1>Expense Entry</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
				<li class="breadcrumb-item"><a href="index.php" style="color:#007cbc">Home</a></li>
              <li class="breadcrumb-item">Expense Entry</li>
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
          <div class="col-md-9">
           
                      <!-- Horizontal Form -->
            <div class="card">
              <div class="card-header" style="background-color:#007cbc;color:white">
				  <h3 class="card-title"><b>Expense Entry</b></h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form class="form-horizontal" method="post" action="expinput.php">
				  <?php
				
		$query = mysqli_query($con,"Select Max(cast(MID(code,3) as decimal)) as code1 from expentry");
				
		$results = mysqli_fetch_array($query);
		$code = $results['code1']+1;
		//$clen=strlen($code);
		$code='E-'.$code;	
		date_default_timezone_set('Asia/Kolkata');
		$curdt = date( 'Y-m-d', time ());
		
			if(isset($_GET['edit'])){
					$code=$_GET['edit'];
					$update= true;
					$qry="SELECT * FROM `expentry` WHERE `code` = '$code'";
					$result=mysqli_query($con,$qry);
						if(count($result==1)){

								$row=mysqli_fetch_array($result);
									
									$code1=$row['code'];
									$dt=$row['dt'];
									$exp=$row['exp'];
									$desc=$row['desc'];
									$amt=$row['amt'];
									$tds=$row['tds'];
									$mode=$row['mode'];
									$rem=$row['rem'];


									$gttl=$row['gttl'];
									$etype=$row['etype'];
							}  
						}	 
		
				  ?>
	
			 <div class="card-body">
					<div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">Code</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input type="text" id="code" name="code" value="<?php if(isset($_GET['edit'])){ echo $code1;} else{ echo $code;} ?>" placeholder="code" class="form-control" readonly>
                                                    
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">Date</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input type="date" id="dt" name="dt" value="<?php if(isset($_GET['edit'])){echo $dt;} ?>" class="form-control" autofocus>
                                                    
                                                </div>
                                            </div>
				 							<div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label"><span style="color:red;font-weight:bold;font-size:20px">*</span>Entry Type</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                   <select name="etype" id="etype" class="form-control" required>
													   <?php if(isset($_GET['edit'])){?><option><?php echo $etype; ?></option><?php } ?>
													   <option value="">~~SELECT~~</option>
													   <option>BILL</option>
													   <option>PAYMENT</option>
												   </select>
                                                </div>
                                             </div>
				 	<div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">Expense</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input type="text" id="exp" name="exp" value="<?php if(isset($_GET['edit'])){echo $exp;} ?>" class="form-control">
                                                    
                                                </div>
                                            </div>
				 <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">Description</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <textarea id="desc" name="desc" class="form-control"><?php if(isset($_GET['edit'])){echo $desc;} ?></textarea>
                                                    
                                                </div>
                                            </div>
				
				 
				 <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">Amount</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input type="text" id="amt" name="amt" value="<?php if(isset($_GET['edit'])){echo $amt;} ?>" class="form-control">
                                                    
                                                </div>
                                            </div>
				
				 <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">TDS</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input type="text" id="tds" onkeyup="calc()" name="tds" value="<?php if(isset($_GET['edit'])){echo $tds;} ?>" class="form-control">
                                                    
                                                </div>
                                            </div>
				 <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">Grand Total</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input type="text" id="gttl" name="gttl" value="<?php if(isset($_GET['edit'])){echo $gttl;} ?>" class="form-control">
                                                    
                                                </div>
                                            </div>
				 							<div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">Mode</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                   <select name="mode" id="mode" class="form-control">
													   <?php if(isset($_GET['edit'])){?><option><?php echo $mode; ?></option><?php } ?>
													   <option value="">~~SELECT~~</option>
													   <option>CASH</option>
													   <option>CHEQUE</option>
													   <option>NEFT</option>
													</select>
                                                </div>
                                             </div>
				 
                                          <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">Remarks</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <textarea name="rem" class="form-control"><?php if(isset($_GET['edit'])){echo $rem;} ?></textarea> 
                                                    
                                                </div>
                                            </div>  
				 				  </div>
	
			 <!-----footer----->
                                <div class="card-footer">
								<?php if(isset($_GET['edit'])){ ?>
                                        <button type="submit" name="update" value="Update" class="btn btn-primary float-right" style="margin-left:6px">
											Update
										</button>
										<?php }if((!isset($_GET['view']))&&(!isset($_GET['edit']))){ ?>	
                  <button type="submit" name="save" value="Save" class="btn btn-success float-right" style="margin-left:6px">Save</button>
									<?php } ?>
                  <a href="expreport.php"><button type="button" class="btn btn-danger float-right">Back</button></a>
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
    <strong>Copyright &copy; 2026 <a href="https://www.fiverr.com/s/Eg7VYk8" style="color:#007cbc">Mayur Joshi</a>.</strong> All rights reserved.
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
	
	})
</script>
	
<script>
$( document ).ready(function() {
$("#entry").addClass("menu-open");
$("#entrya").addClass("active");
$("#entrya").css("background-color","#006699");
$("#expentry").addClass("active");
//$("#rcptentry").css("background-color","#006699");
});
	
	
function calc(){
var amt=$('#amt').val();
var tds=$('#tds').val();
var gttl=Number(amt)+Number(tds);
gttl=Math.round(gttl);
$('#gttl').val(gttl);
}	
</script>
</body>
</html>
