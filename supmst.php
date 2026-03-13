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
            <h1>Supplier Master</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
				<li class="breadcrumb-item"><a href="index.php" style="color:#007cbc">Home</a></li>
              <li class="breadcrumb-item" >Supplier Master</li>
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
				  <h3 class="card-title"><b>Supplier Master</b></h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form class="form-horizontal" method="post" action="supmstinput.php">
				  <?php
				
		$query = mysqli_query($con,"SELECT MAX(cast(code as decimal)) as code1 FROM supmst");
		$results = mysqli_fetch_array($query);
		$code = $results['code1']+1;
		
		date_default_timezone_set('Asia/Kolkata');
		$currentTime = date( 'Y-m-d', time ());
				 

    $name='';
									$adrs='';
									$city='';
									$pincode='';
									$state='';
									$stcode='';
									$email='';
									$mobile='';
									$opnbal='';
									$cinno='';
									$gstinno='';


			if(isset($_GET['edit'])){
					$code=$_GET['edit'];
					//echo $code;
					$update= true;
					$qry="SELECT * FROM `supmst` WHERE `code` = '$code'";
					//echo $qry;
	
						$result=mysqli_query($con,$qry);
						if(mysqli_num_rows($result) == 1){

								$row=mysqli_fetch_array($result);
									
									$code1=$row['code'];
									$name=$row['name'];
									$adrs=$row['adrs'];
									$city=$row['city'];
									$pincode=$row['pincode'];
									$state=$row['state'];
									$stcode=$row['stcode'];
									$email=$row['email'];
									$mobile=$row['mobile'];
									$opnbal=$row['opnbal'];
									$cinno=$row['cinno'];
									$gstinno=$row['gstinno'];
							}  
						}	 
		
				  ?>
	
			 <div class="card-body">
					<div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">Code</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input type="text" id="code" name="code" value="<?php if((isset($_GET['edit']))||(isset($_GET['view']))){ echo $code1;} else{ echo $code;} ?>" placeholder="code" class="form-control" readonly>
                                                    
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">Name</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input type="text" id="name" name="name" class="form-control" style="width:100%" value="<?php echo $name; ?>" autofocus required>
                                                </div>
                                            </div>
				 						<div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">Address</label>
                                                </div>
                                                <div class="col-12 col-md-9">
													<textarea name="adrs" id="adrs" class="form-control"><?php echo $adrs; ?></textarea>
                                                </div>
                                            </div>
				 						<div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">City</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                   <input type="text" name="city" id="city" class="form-control" value="<?php echo $city; ?>">
                                                </div>
                                            </div>
				 					<div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">Pin Code</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                   <input type="text" name="pincode" id="pincode" class="form-control" value="<?php echo $pincode; ?>">
                                                </div>
                                            </div>
				 <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">State</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                   <input type="text" name="state" id="state" class="form-control" value="<?php echo $state; ?>">
                                                </div>
                                            </div>
				 <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">St Code</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                   <input type="text" name="stcode" id="stcode" class="form-control" value="<?php echo $stcode; ?>">
                                                </div>
                                            </div>
				 <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">Email</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                   <input type="text" name="email" id="email" class="form-control" value="<?php echo $email; ?>">
                                                </div>
                                            </div>
				 <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">Mobile</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input type="text" id="mobile" name="mobile" value="<?php if(isset($_GET['edit'])){echo $mobile;} ?>" class="form-control">
                                                    
                                                </div>
                                            </div>
				 <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">Opening Balance</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                   <input type="text" name="opnbal" id="opnbal" class="form-control" value="<?php echo $opnbal; ?>">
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
                  <a href="supmstreport.php"><button type="button" class="btn btn-danger float-right">Back</button></a>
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
    <strong>Copyright &copy; 2026 <a href="https://www.fiverr.com/s/Eg7VP8Y" style="color:#007cbc">Mayur Joshi</a>.</strong> All rights reserved.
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
$("#masters").addClass("menu-open");
$("#mastera").addClass("active");
$("#mastera").css("background-color","#006699");
$("#supmst").addClass("active");
//$("#shiplinemst").css("background-color","#006699");
});
</script>
</body>
</html>
