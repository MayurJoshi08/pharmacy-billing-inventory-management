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
<!----------SWEETALERT-->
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
            <h1>Bank Master</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
				<li class="breadcrumb-item"><a href="index.php" style="color:#007cbc">Home</a></li>
              <li class="breadcrumb-item">Bank Master</li>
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

              <div class="card-header" style="background-color:#007cbc;color:white;overflow-y: hidden;overflow-x: hidden;">
				  <h3 class="card-title"><b>Bank Master</b></h3>
              </div>
			<!-- /.card-header -->
              <!-- form start -->
              <form class="form-horizontal" method="post" action="bank_input.php">
				  <?php
          date_default_timezone_set('Asia/Kolkata');
		$curdt = date( 'Y-m-d', time ());
		$ctime=date("h:i:s A",time());		
		$cmonth=date('M',time());
		
	   $query=mysqli_query($con,"SELECT MAX(cast(substr(code,4) as decimal)) as code1 from bank_mst ");
                $results = mysqli_fetch_array($query);
                $code = $results['code1']+1;
                //$clen=strlen($code);
				//if($clen=='1'){$ad='0000';}
               // if($clen=='2'){$ad='000';}
               // if($clen=='3'){$ad='00';}
				//if($clen=='4'){$ad='0';}
                $code='BK-'.$code.'';

		
		 
		if(isset($_GET['edit'])){
					$code=$_GET['edit'];
					//echo $code;
					$update= true;
					$qry="SELECT * FROM `bank_mst` WHERE `code` = '$code'";
					//echo $qry;
	
						$result=mysqli_query($con,$qry);
						

								$row=mysqli_fetch_array($result);
										
                  $code1=$row['code'];
                  
                  $type=$row['type'];
                  $acno=$row['acno'];
                  $opnbal=$row['opnbal'];
			      $dt=$row['dt'];
                   
                  }
		
				  ?>
	
            <div class="card-body">
                 <div class="row form-group">
                  <div class="col col-md-3">
                    <label for="hf-password" class=" form-control-label">Code</label>
                  </div>
                  <div class="col-12 col-md-4">
                   <input type="text" id="code" name="code" value="<?php if(isset($_GET['edit'])){ echo $code1;} else{ echo $code;} ?>" class="form-control" readonly>
                 </div>


               </div>


               <div class="row form-group">
                <div class="col col-md-3">
                  <label for="hf-password" class=" form-control-label">Type</label>
                </div>
                <div class="col-12 col-md-9">
                    <select  class="select2"   id="type" name="type" style="width:100%" >
             <?php if(isset($_GET['edit'])){ ?> <option value="<?php echo $type; ?>"><?php echo $type; ?></option><?php } ?>
             <option value="">~~SELECT~~</option>
             <option >CASH</option>
			 <option >BANK</option>
          </select>
                </div>
              </div>

              <div class="row form-group">
                <div class="col col-md-3">
                  <label for="hf-password" class=" form-control-label">Account No. </label>
                </div>
                <div class="col-12 col-md-9">
                  <input type="text" id="acno" name="acno" value="<?php if(isset($_GET['edit'])){echo $acno;} ?>" class="form-control">
               </div>
                </div>
                <div class="row form-group">
                <div class="col col-md-3">
                  <label for="hf-password" class=" form-control-label">Opn.Balance</label>
                </div>
                <div class="col-12 col-md-9">
                  <input type="text" id="opnbal" name="opnbal" value="<?php if(isset($_GET['edit'])){echo $opnbal;} ?>" class="form-control">

                </div>
              </div>
				  <div class="row form-group">
              <div class="col col-md-3">
               <label for="hf-password" class=" form-control-label">Date</label>
             </div>
             <div class="col-12 col-md-9">
               <input type="date" id="dt" autofocus="autofocus" name="dt" value="<?php if(isset($_GET['edit'])){echo $dt;}else{echo $curdt;} ?>" class="form-control">
               
             </div>
           </div>

     <input type="hidden" name="stcode" id="stcode" value="<?php if(isset($_GET['edit'])){echo $stcode;} ?>" class="form-control">
   </div>
   <div class="col-md-12">
   </div>

				 
			 <!-----footer----->
                                <div class="card-footer">
								<?php if(isset($_GET['edit'])){ ?>
                                        <button type="submit" name="update" value="Update" class="btn btn-primary float-right" style="margin-left:0">
											Update
										</button>
										<?php }if((!isset($_GET['view']))&&(!isset($_GET['edit']))){ ?>
				<button type="submit" name="save" value="Save" class="btn btn-success float-right" style="margin-left:6px">Save</button>
                 <?php } ?>
                  <a href="salessearch.php"><button type="button" class="btn btn-danger float-right">Back</button></a>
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
 <script src="../admintemplate/plugins/select2/js/select2.full.min.js"></script>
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
<script>
$( document ).ready(function() {
$("#masters").addClass("menu-open");
$("#mastera").addClass("active");
$("#mastera").css("background-color","#006699");
$("#bankmst").addClass("active");

});
</script>
	  <script>
	$(function () {
    //Initialize Select2 Elements
    $('.select2').select2()
		  $('.select2').select2()
	
    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    }) 
	$('#vehno').select2({tags:true})
	$('#transporter').select2({tags:true})
	
    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })  
		})
</script>
<script>
	$('#cust').change(function(){
		var cust=$('#cust').val();
	$.ajax({
        url: 'getcstcode.php',
        type: 'post',
        data: {cust : cust},
        dataType: 'json',
        success:function(response) {
          $('#stcode').val(response[0].stcode);
		 
         } // /success
      });
	});
	
		  $("#add_row").unbind('click').bind('click', function() {
      var table = $("#item_table");
      var count_table_tbody_tr = $("#item_table tbody tr").length;
      var row_id = count_table_tbody_tr + 1;
	  var cust=$('#cust').val();
		if(cust==''){
			swal('Please Select The Customer..!');
		}
		else{
      $.ajax({
          url: 'getitemmst.php',
          type: 'post',
          dataType: 'json',
          success:function(response) {
            
               var html = '<tr id="row_'+row_id+'">'+
				     '<td style="width: 10px">'+row_id+'</td>'+
                   '<td style="width:250px">'+ 
                    '<select  class="select2 form-control item" id="item_'+row_id+'" name="item[]" style="width:100%;" onchange="getItemData('+row_id+')">'+
                        '<option value="">~~SELECT~~</option>';
                        $.each(response, function(index, value) {
                          html += '<option value="'+value.code+'">'+value.item+'</option>'; 
						 });
                        
                      html += '</select>'+
                    '</td>'+ 
					'<td style="width:80px">'+ 
                    '<select  class="select2 form-control size" id="size_'+row_id+'" name="size[]" style="width:100%;">'+
                        '<option value="">~~SELECT~~</option>';
			  			
					  html += '</select>'+
                    '</td>'+
					'<td style="width:100px"><input type="text" name="hsn[]" id="hsn_'+row_id+'" class="form-control"><input type="hidden" name="itemnm" id="itemnm_'+row_id+'"></td>'+
					'<td style="width:80px"><input type="text" name="unit[]" id="unit_'+row_id+'" class="form-control"></td>'+
					'<td style="width:80px"><input type="text" name="qty[]" onkeyup="qtykeyup('+row_id+')" id="qty_'+row_id+'" class="form-control"></td>'+
					'<td style="width:140px"><input type="text" name="rate[]" onkeyup="qtykeyup('+row_id+')" id="rate_'+row_id+'" class="form-control"></td>'+
					'<td style="width:60px"><input type="text" name="tax[]" id="tax_'+row_id+'" class="form-control"></td>'+
					'<td style="width:150px"><input type="text" name="amt[]"  id="amt_'+row_id+'" class="form-control"></td>'+
                    '<td><button type="button" class="btn btn-default" onclick="removeRow(\''+row_id+'\')"><i class="fa fa-minus"></i></button></td>'+
                    '</tr>';

                if(count_table_tbody_tr >= 1) {
                $("#item_table tbody tr:last").after(html);  
              }
              else {
                $("#item_table tbody").html(html);
              }

              $(".item").select2();
			  $(".size").select2();
          }
        });
		}
      return false;
    });

function removeRow(tr_id)
  {
    $("#item_table tbody tr#row_"+tr_id).remove();
    subAmount();
  }
	function getItemData(row_id)
  {
    var item = $("#item_"+row_id).val();    
	if(item == "") {
      $("#hsn_"+row_id).val("");
	   $("#unit_"+row_id).val("");
     } else {
      $.ajax({
        url: 'getitemdtl.php',
        type: 'post',
        data: {item : item},
        dataType: 'json',
        success:function(response) {
          $("#hsn_"+row_id).val(response[0].hsn);
		  $("#itemnm_"+row_id).val(response[0].itemnm);
		  $("#unit_"+row_id).val(response[0].unit);
		  $("#tax_"+row_id).val(response[0].igst);
 		 var stcode=$('#stcode').val();
		 if(stcode=='24'){
		 	$('#cgst').val(response[0].cgst);
			$('#sgst').val(response[0].sgst);
			$('#igst').val(0);
		 }
		 else{
			 $('#cgst').val(0);
			 $('#sgst').val(0);
			$('#igst').val(response[0].igst);
		 }	
         } // /success
      }); // /ajax function to fetch the product data 
	$.ajax({
        url: 'getsize.php',
        type: 'post',
		data: {item : item},
		dataType: 'json',
        success:function(response) {
          var size=response.length;
				
				$('#size_'+row_id+' option').remove();
				$('#size_'+row_id).append('<option value="">~~SELECT~~</option>');
				for (var i=0;i<size;i++){
				$('#size_'+row_id).append('<option>'+response[i].size+'</option>');
				}
         } // /success
      });
    }
  }
function subAmount() {
  var tableProductLength = $("#item_table tbody tr").length;
    var ttl=0;
	var ttlcess=0;
    for(x = 0; x < tableProductLength; x++) {
      var tr = $("#item_table tbody tr")[x];
      var count = $(tr).attr('id');
      count = count.substring(4);
		var rt=$("#rate_"+count).val();
		var qty=$("#qty_"+count).val();
		if(rt==''){rt=0;}
		if(qty==''){qty=0;}
		var amt=parseFloat(qty)*parseFloat(rt);
		amt=amt.toFixed(2);
		$("#amt_"+count).val(amt);
		
		ttl=parseFloat(ttl)+parseFloat(amt);
		
		var item=$('#itemnm_'+count).val();
		if(item=='COAL'){
		var cess=parseFloat(qty)*400.00;
		ttlcess=ttlcess+cess;
		
		}
    } // /for	
$('#cess').val(ttlcess.toFixed(2));
$("#ttl").val(ttl.toFixed(2));
 var cgst=$('#cgst').val();
var sgst=$('#sgst').val();
var igst=$('#igst').val();
var netamt=$('#ttl').val();
var camt=(parseFloat(netamt)*parseFloat(cgst)/100).toFixed(2);
var samt=(parseFloat(netamt)*parseFloat(sgst)/100).toFixed(2);
var iamt=(parseFloat(netamt)*parseFloat(igst)/100).toFixed(2);
$('#camt').val(camt);
$('#samt').val(samt);
$('#iamt').val(iamt);
var gttl=parseFloat(netamt)+parseFloat(camt)+parseFloat(samt)+parseFloat(iamt)+parseFloat(ttlcess);
var round=Math.round(gttl);
var roundoff=round-gttl;
$('#gttl').val(round.toFixed(2));
$('#roundoff').val(roundoff.toFixed(2));
  }
function qtykeyup(tr_id)
  {
   // $("#product_info_table tbody tr#row_"+tr_id).remove();
    subAmount();
  }

function calctcs(){
var ttl=$('#ttl').val();
var tcs=$('#tcsper').val();
if(tcs==''){tcs=0;}
var tcsamt=(parseFloat(ttl)*parseFloat(tcs)/100).toFixed(2);
$('#tcs').val(tcsamt);
//var gttl=$('#gttl').val();
var camt=$('#camt').val();
var samt=$('#samt').val();
var iamt=$('#iamt').val();
var ttlcess=$('#cess').val();
var gttl=parseFloat(ttl)+parseFloat(camt)+parseFloat(samt)+parseFloat(iamt)+parseFloat(ttlcess)+parseFloat(tcsamt);
var round=Math.round(gttl);
var roundoff=round-gttl;
$('#gttl').val(round.toFixed(2));
$('#roundoff').val(roundoff.toFixed(2));
/*gttl=parseFloat(gttl)+parseFloat(tcsamt);
var round=Math.round(gttl);
var roundoff=round-gttl;
$('#gttl').val(round.toFixed(2));
$('#roundoff').val(roundoff.toFixed(2));*/
}
	 </script>	 
<script>

	$('#girn').click(function(){
	//$('#ewaydiv').removeAttr('style');
	document.getElementById("ewaydiv").scrollIntoView({ behavior: "smooth" });
	});  
	$('#einv').click(function(){
	alert('Updating');
	$('#formfield').attr('action','girn.php');
    $('#formfield').submit();
	
});

</script>
</body>
</html>
