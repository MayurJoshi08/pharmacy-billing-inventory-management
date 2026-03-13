<?php
session_start(); 

if ($_SESSION['dcname']==''){header("Location:login.php");}else{
$username=$_SESSION['dcname'];
$type=$_SESSION['dctype'];
include('header.php');
	include('sidemenu.php');
	include('config.php');
}
?>
<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Receipt Entry</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
				<li class="breadcrumb-item"><a href="index.php" style="color:#17a2b8;">Home</a></li>
              <li class="breadcrumb-item" >Receipt Entry</li>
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
				  <h3 class="card-title"><b>Receipt Entry</b></h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form class="form-horizontal" method="post" id="formfield" action="receiptinput.php">
				  <?php
											include('config.php');
										
						$query = mysqli_query($con,"SELECT MAX( cast( substr(code,3) as decimal)) as code1 FROM receipt");
	$results = mysqli_fetch_array($query);
	$cur_auto_id1 = $results['code1'] + 1;		
				  //echo $cur_auto_id1;
				  $clen=strlen($cur_auto_id1);
				  //echo $clen;
				  if($clen=='1'){
				  $ad='00';
				  }
				  if($clen=='2'){
				  $ad='0';
				  }
				  if($clen=='3'){
				  $ad='';
				  }
				  $cur_auto_id1='R-'.$ad.$cur_auto_id1;
					date_default_timezone_set('Asia/Kolkata');
					$currentTime = date( 'Y-m-d', time ());
		
			$update= false;
			if(isset($_GET['edit'])){
						
								include('config.php');
								//$con = mysqli_connect($servername,$username,$password,$db);

	$code=$_GET['edit'];
					//echo $code;
	$update= true;
	$qry="SELECT * FROM `receipt` WHERE `code` = '$code'";
					//echo $qry;
	
	$result=mysqli_query($con,$qry);
	if(mysqli_num_rows($result) == 1){
		
										$row=mysqli_fetch_array($result);
		
										$code=$row['code'];
										$dt=$row['dt'];
										$custcode=$row['custnm'];
										$qr=mysqli_query($con,"select name from custmst where code='$custcode'");
										$rs=mysqli_fetch_array($qr);
										$custnm=$rs['name'];
										$recamt=$row['recamt'];
										$tds=$row['tds'];
										$disc=$row['disc'];
										$mode=$row['mode'];
										$bank=$row['bank'];
										$chqno=$row['chqno'];
										$ainv=$row['ainv'];
				}

			 }  
	  ?>
	
											
                            		  
				  
				  
				  
                <div class="card-body">
					<div class="row form-group">
                                <div class="col col-md-3">
                                 <label for="hf-password" class=" form-control-label">Receipt Code</label>
									</div>
								<div class="col-12 col-md-4">
										<input type="text" id="recptcode" name="recptcode" value="<?php if(isset($_GET['edit'])){ echo $code;} else{ echo $cur_auto_id1;} ?>" placeholder="code" class="form-control" readonly>
                                                    
                            </div>
					</div>
					<div class="row form-group">
                              <div class="col col-md-3">
                                 <label for="hf-password" class=" form-control-label">Date</label>
						</div>
						<div class="col-12 col-md-4">
								     <input type="date" id="dt" autofocus="autofocus" name="dt" value="<?php if(isset($_GET['edit'])){echo $dt;} ?>" class="form-control">
                                                    
                           </div>
                        </div>
						<div class="row form-group">
                                <div class="col col-md-3">
                                   <label for="hf-password" class=" form-control-label">Customer Name</label>
							</div>
							<div class="col-12 col-md-4">
									<select  class="select2"   id="custnm" name="custnm" style="width:100%" >
													<?php if(isset($_GET['edit'])){ ?> <option value="<?php echo $custcode; ?>"><?php echo $custnm; ?></option><?php } ?>
                    									<option value="">~~SELECT~~</option>
													 		<?php
                     											$res= mysqli_query($con,"select distinct code,name from custmst order by name asc");
																while($row= mysqli_fetch_array($res))
                       											{
                      										?>
                      											<option value="<?php echo $row['code']; ?>"><?php echo $row["name"]; ?></option>
                      										<?php
                      											}
                      										?>
                    							</select>
                               </div>
						</div>
						<div class="row form-group">
                                <div class="col col-md-3">
                                   <label for="hf-password" class=" form-control-label">Against Invoice No</label>
							</div>
							<div class="col-12 col-md-4">
									<select  class="select2"   id="ainv" name="ainv" style="width:100%" >
													<?php if(isset($_GET['edit'])){ ?> <option><?php echo $ainv; ?></option><?php } ?>
                    									<option value="">~~SELECT~~</option>
									</select>
                               </div>
						</div>
                                     <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">Received Amount</label>
										 </div>
										 <div class="col-12 col-md-4">
                                                    <input type="text" id="recamt" name="recamt" value="<?php if(isset($_GET['edit'])){echo $recamt;}?>" placeholder="Received Amount" class="form-control">
                                                    
                                                </div>
                                            </div>
					<div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">TDS</label>
										 </div>
										 <div class="col-12 col-md-4">
                                                    <input type="text" id="tds" name="tds" value="<?php if(isset($_GET['edit'])){echo $tds;}?>" placeholder="TDS" class="form-control">
                                                    
                                                </div>
                                            </div>
					<div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">Discount</label>
										 </div>
										 <div class="col-12 col-md-4">
                                                    <input type="text" id="disc" name="disc" value="<?php if(isset($_GET['edit'])){echo $disc;}?>" placeholder="Discount" class="form-control">
                                                    
                                                </div>
                                            </div>
					<div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">Mode/Terms of Payment</label>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <select type="text" id="mode" name="mode"  class="form-control">
														<?php if(isset($_GET['edit'])){?><option><?php echo $mode; ?></option><?php } ?>
														<option>~~SELECT~~</option>
														<option>Cash</option>
														<option>Bank</option>
														<option>Credit</option>
													</select>
                                                    
                                                </div>
                                            </div>
					<div class="row form-group">
                                <div class="col col-md-3">
                                   <label for="hf-password" class=" form-control-label">Bank Name</label>
							</div>
							<div class="col-12 col-md-4">
								
                                     		 <select  class="select2"   id="bank" name="bank" style="width:100%" >
													<?php if(isset($_GET['edit'])){ ?> <option><?php echo $bank; ?></option><?php } ?>
                    									<option value="">~~SELECT~~</option>
													 		<?php
                     											$res= mysqli_query($con,"select distinct bank from receipt order by bank asc");
																while($row= mysqli_fetch_array($res))
                       											{
                      										?>
                      											<option><?php echo $row["bank"]; ?></option>
                      										<?php
                      											}
                      										?>
                    							</select>
                               </div>
						</div>
					
					<div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">Cheque No</label>
                                                </div>
                                                <div class="col-12 col-md-4">
													<textarea id="chqno" name="chqno" placeholder="Cheque Number" class="form-control"><?php echo $chqno; ?></textarea>
                                                </div>
                                            </div>
					 
					
					
					
			</div>
				 <!-----footer----->
                                <div class="card-footer">
								<?php if($update=="true"): ?>
                                        <button type="submit" name="update" value="Update" id="update" class="btn btn-primary">
											Update
										</button>
									
										<?php else : ?>	
						   <input type="submit"  class="btn btn-success " id="submitBtn" value="Save" name="send" />
     <input type="hidden" name="save" value="Save" id="save">
                 <!-- <button type="submit" name="save" value="Save"  class="btn btn-success">Save</button>-->
									<?php endif; ?>
                  <a href="receiptsearch.php"><button type="button" class="btn btn-danger float-right">Quit</button></a>
                </div>
                 <a id="back-to-top" href="#" class="btn back-to-top" style="background-color:#007cbc" role="button" aria-label="Scroll to top">
      <i class="fas fa-chevron-up"></i>
    </a>
                <!-- /.card-footer -->
              </form>
            </div>
            <!-- /.card -->
			
			</div>  
		 </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
		
		
		
  <footer class="main-footer">
   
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
		$('#custnm').change(function(){
		var cust=$('#custnm').val();
		$.ajax({
        url: 'getcustac.php',
        type: 'post',
        data: {cust : cust},
        dataType: 'json',
        success:function(response) {
          var ainv=response.length;
				//$('#size_'+row_id+' option').remove();
				$('#ainv option').remove();
				$('#ainv').append('<option value="">~~SELECT~~</option>');
				for (var i=0;i<ainv;i++){
				$('#ainv').append('<option>'+response[i].ainv+'</option>');
				}
         } // /success
      });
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
<!-- jQuery -->
<!--<script src="plugins/jquery/jquery.min.js"></script>-->
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- Select2 -->
<script src="plugins/select2/js/select2.full.min.js"></script>
<!-- Bootstrap4 Duallistbox -->
<script src="plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js"></script>
<!-- InputMask -->
<script src="plugins/moment/moment.min.js"></script>
<script src="plugins/inputmask/jquery.inputmask.min.js"></script>
<!-- date-range-picker -->
<script src="plugins/daterangepicker/daterangepicker.js"></script>
<!-- bootstrap color picker -->
<script src="plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Bootstrap Switch -->
<script src="plugins/bootstrap-switch/js/bootstrap-switch.min.js"></script>
<!-- BS-Stepper -->
<script src="plugins/bs-stepper/js/bs-stepper.min.js"></script>
<!-- dropzonejs -->
<script src="plugins/dropzone/min/dropzone.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
<!-- Page specific script -->
<script>
  $(function () {
    //Initialize Select2 Elements
    $('.select2').select2()

    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })
	$('#bank').select2({tags:true})
    //Datemask dd/mm/yyyy
    $('#datemask').inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' })
    //Datemask2 mm/dd/yyyy
    $('#datemask2').inputmask('mm/dd/yyyy', { 'placeholder': 'mm/dd/yyyy' })
    //Money Euro
    $('[data-mask]').inputmask()

    //Date range picker
    $('#reservationdate').datetimepicker({
        format: 'L'
    });
    //Date range picker
    $('#reservation').daterangepicker()
    //Date range picker with time picker
    $('#reservationtime').daterangepicker({
      timePicker: true,
      timePickerIncrement: 30,
      locale: {
        format: 'MM/DD/YYYY hh:mm A'
      }
    })
    //Date range as a button
    $('#daterange-btn').daterangepicker(
      {
        ranges   : {
          'Today'       : [moment(), moment()],
          'Yesterday'   : [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days' : [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month'  : [moment().startOf('month'), moment().endOf('month')],
          'Last Month'  : [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        },
        startDate: moment().subtract(29, 'days'),
        endDate  : moment()
      },
      function (start, end) {
        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'))
      }
    )

    //Timepicker
    $('#timepicker').datetimepicker({
      format: 'LT'
    })

    //Bootstrap Duallistbox
    $('.duallistbox').bootstrapDualListbox()

    //Colorpicker
    $('.my-colorpicker1').colorpicker()
    //color picker with addon
    $('.my-colorpicker2').colorpicker()

    $('.my-colorpicker2').on('colorpickerChange', function(event) {
      $('.my-colorpicker2 .fa-square').css('color', event.color.toString());
    });

    $("input[data-bootstrap-switch]").each(function(){
      $(this).bootstrapSwitch('state', $(this).prop('checked'));
    });

  })
  // BS-Stepper Init
  document.addEventListener('DOMContentLoaded', function () {
    window.stepper = new Stepper(document.querySelector('.bs-stepper'))
  });

  // DropzoneJS Demo Code Start
  Dropzone.autoDiscover = false;

  // Get the template HTML and remove it from the doumenthe template HTML and remove it from the doument
  var previewNode = document.querySelector("#template");
  previewNode.id = "";
  var previewTemplate = previewNode.parentNode.innerHTML;
  previewNode.parentNode.removeChild(previewNode);

  var myDropzone = new Dropzone(document.body, { // Make the whole body a dropzone
    url: "/target-url", // Set the url
    thumbnailWidth: 80,
    thumbnailHeight: 80,
    parallelUploads: 20,
    previewTemplate: previewTemplate,
    autoQueue: false, // Make sure the files aren't queued until manually added
    previewsContainer: "#previews", // Define the container to display the previews
    clickable: ".fileinput-button" // Define the element that should be used as click trigger to select files.
  });

  myDropzone.on("addedfile", function(file) {
    // Hookup the start button
    file.previewElement.querySelector(".start").onclick = function() { myDropzone.enqueueFile(file); };
  });

  // Update the total progress bar
  myDropzone.on("totaluploadprogress", function(progress) {
    document.querySelector("#total-progress .progress-bar").style.width = progress + "%";
  });

  myDropzone.on("sending", function(file) {
    // Show the total progress bar when upload starts
    document.querySelector("#total-progress").style.opacity = "1";
    // And disable the start button
    file.previewElement.querySelector(".start").setAttribute("disabled", "disabled");
  });

  // Hide the total progress bar when nothing's uploading anymore
  myDropzone.on("queuecomplete", function(progress) {
    document.querySelector("#total-progress").style.opacity = "0";
  });

  // Setup the buttons for all transfers
  // The "add files" button doesn't need to be setup because the config
  // `clickable` has already been specified.
  document.querySelector("#actions .start").onclick = function() {
    myDropzone.enqueueFiles(myDropzone.getFilesWithStatus(Dropzone.ADDED));
  };
  document.querySelector("#actions .cancel").onclick = function() {
    myDropzone.removeAllFiles(true);
  };
  // DropzoneJS Demo Code End
</script>
	  
  <script>
$( document ).ready(function() {
$("#entries").addClass("menu-open");
$("#entriesa").addClass("active");
$("#entriesa").css("background-color","#007cbc");
$("#accounts").addClass("menu-open");
$("#accounta").addClass("active");
$("#accounta").css("background-color","ofwhite");
$("#rcptentry").addClass("active");

});
</script>  
</body>
</html>
