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
<style>
	
.select2-selection--single {
  height: 100% !important;
}
.select2-selection__rendered{
  word-wrap: break-word !important;
  text-overflow: inherit !important;
  white-space: normal !important;
	}</style>
<!----------SWEETALERT--------->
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
            <h1>Sales Entry</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
				<li class="breadcrumb-item"><a href="index.php" style="color:#007cbc">Home</a></li>
              <li class="breadcrumb-item" >Sales Entry</li>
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
				  <h3 class="card-title"><b>Sales Entry</b></h3>
              </div>
			<!-- /.card-header -->
              <!-- form start -->
              <form class="form-horizontal" method="post" action="salesinput.php" id="formfield">
				  <?php

				  
				  
include("config.php");
$curdt = date('Y-m-d');
/* Get last invoice number */
$query = mysqli_query($con, "
    SELECT MAX(CAST(SUBSTRING_INDEX(invno,'-',-1) AS UNSIGNED)) AS max_no 
    FROM salesentry
    WHERE invno LIKE 'I-%'
");

$result = mysqli_fetch_assoc($query);
$next_no = $result['max_no'] + 1;

/* If no record exists */
if($next_no == 1){
    $next_no = 1;
}

/* Format with 3 digit padding */
$invno = 'I-' . str_pad($next_no, 3, '0', STR_PAD_LEFT);


		date_default_timezone_set('Asia/Kolkata');
		 $ttl=0; $gttl=0; $roundoff=0;

		if(isset($_GET['edit'])){

    $code = mysqli_real_escape_string($con, $_GET['edit']);
    $update = true;

    $qry = "SELECT * FROM salesentry WHERE invno='$code'";
    $result = mysqli_query($con,$qry);

    if(mysqli_num_rows($result) == 1){

								$row=mysqli_fetch_array($result);
										$invno1=$row['invno'];
										$dt=$row['dt'];
										$cncode=$row['cnor'];
										$q1=mysqli_query($con,"select name,stcode from custmst where code='$cncode'");
										$r1=mysqli_fetch_array($q1);
										$cnor=$r1[0];
										$stcode=$r1[1];

                                        $customer=$row['customer'];
                                        $customeradrs=$row['customeradrs'];

										$ttl=$row['ttl'];
										$roundoff=$row['roundoff'];
										$gttl=$row['gttl'];
										$disc=$row['disc'];
										$othrch=$row['otherch'];
							            $loadch=$row['loadch'];
							            $tqty=$row['tqty'];
						}
		}
				  ?>
	
			<div class="card-body">
				<div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">Invoice No</label>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <input type="text" id="invno" name="invno" value="<?php if((isset($_GET['edit']))||(isset($_GET['view']))){ echo $invno1;}else{echo $invno;}  ?>" class="form-control">
                                                    
                                                </div>
											</div>
							
                                            <div class="row form-group"> 
    <div class="col col-md-3">
        <label for="hf-password" class="form-control-label">Invoice Date</label>
    </div>
    <div class="col-12 col-md-8">
        <input type="date" id="dt" name="dt" class="form-control" value="<?php echo isset($_GET['edit']) ? $dt : $curdt; ?>">
    </div>
</div>

<div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">Customer Name</label>
                                                </div>
                                                <div class="col-12 col-md-8">
                                                    <input type="text" id="customer" name="customer" value="<?php if((isset($_GET['edit']))||(isset($_GET['view']))){ echo $customer;}  ?>" class="form-control">
                                                    
                                                </div>
											</div>

                                            <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">Customer Address</label>
                                                </div>
                                                <div class="col-12 col-md-8">
                                                    <input type="text" id="customeradrs" name="customeradrs" value="<?php if((isset($_GET['edit']))||(isset($_GET['view']))){ echo $customeradrs;}  ?>" class="form-control">
                                                    
                                                </div>
											</div>

				 <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">Billing To</label>
                                                </div>
                                                <div class="col-12 col-md-8">
                                                
           <select  class="select2"   id="cnor" name="cnor" style="width:100%" >
             <?php if($cnor<>""){ ?> <option value="<?php echo $cncode; ?>"><?php echo $cnor; ?></option><?php } ?>
             <option value="">~~SELECT~~</option>
             <?php
             $sql = "SELECT `code`,`name` from `custmst` order by `code`";
             $que = mysqli_query($con,$sql);
             while($row = mysqli_fetch_array($que))
             {
              ?>
              <option value = "<?php echo $row['code']; ?>"><?php echo $row['name']; ?></option>
            <?php }
            ?>
          </select>
                                          </div>
                                            </div>
                                            <div class="row form-group">
    <div class="col col-md-3">
        <label class="form-control-label">Payment Method</label>
    </div>
    <div class="col-12 col-md-8">
        <select name="payment_method" class="select2 form-control">
            <option value="">~~SELECT~~</option>
            <option value="Cash" 
                <?php if(isset($payment_method) && $payment_method=='Cash') echo 'selected'; ?>>
                Cash
            </option>
            <option value="Online" 
                <?php if(isset($payment_method) && $payment_method=='Online') echo 'selected'; ?>>
                Online
            </option>
            <option value="On Credit" 
                <?php if(isset($payment_method) && $payment_method=='On Credit') echo 'selected'; ?>>
                On Credit
            </option>
        </select>
    </div>
</div>
				 <!--<div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="hf-password" class=" form-control-label">Delivery To</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                  <select  class="select2"   id="cnee" name="cnee" style="width:100%" >
             <?php if($cnee<>""){ ?> <option value="<?php echo $cneecode; ?>"><?php echo $cnee; ?></option><?php } ?>
             <option value="">~~SELECT~~</option>
             <?php
             $sql = "SELECT `code`,`name` from `custmst` order by `code`";
             $que = mysqli_query($con,$sql);
             while($row = mysqli_fetch_array($que))
             {
              ?>
              <option value = "<?php echo $row['code']; ?>"><?php echo $row['name']; ?></option>
            <?php }
            ?>
          </select>

												</div>
                                            </div>-->
					
				  						  </div>
<div class="col-md-12">
<div class="card">
<div class="card-header" style="background-color:#007cbc;color:white">
<h3 class="card-title"><b>ITEM DETAILS</b></h3>
</div>

<div class="card-body">
<?php
function getStock($con, $item)
{
    $q = mysqli_query($con,"
        SELECT 
        IFNULL(SUM(`add`),0) - IFNULL(SUM(`less`),0) as stock
        FROM prod_stk
        WHERE icode='$item'
    ");

    $r = mysqli_fetch_assoc($q);
    return $r['stock'];
}
?>
<table border="1" id="item_table" class="table table-bordered">
<thead>
<tr>
<th style="width:40px">Sr</th>
<th style="width:200px">Product</th>
<th style="width:100px">Packing</th>
<th style="width:80px">Strip</th>
<th style="width:80px">Loose</th>
<th style="width:100px">Purchase Rate</th>   <!-- Old Rate -->
<th style="width:90px">Batch</th>
<th style="width:100px">Exp</th>
<th style="width:90px">MRP</th>              <!-- Old Rate becomes MRP -->
<th style="width:70px">Disc %</th>
<th style="width:120px">Amount</th>
<th style="width:40px">
<button type="button" id="add_row" class="btn btn-default">
<i class="fa fa-plus"></i>
</button>
</th>
</tr>
</thead>

<tbody>

<?php
if(isset($_GET['edit'])){
$code=$_GET['edit'];
$sql="SELECT * FROM saleschild WHERE code='$code'";
$res=mysqli_query($con,$sql);
$x=1;
while($row=mysqli_fetch_array($res)){
?>

<tr id="row_<?php echo $x; ?>">
<td><?php echo $x; ?></td>

<td>
<select class="select2 form-control"
id="item_<?php echo $x; ?>"
name="item[]"
style="width:100%;">

<option value="">~~SELECT~~</option>

<?php
$itemsql = mysqli_query($con,"SELECT DISTINCT item FROM purchild ORDER BY item ASC");
while($it = mysqli_fetch_array($itemsql)){
?>
<option value="<?php echo $it['item']; ?>"
<?php if($row['item']==$it['item']) echo "selected"; ?>>
<?php echo $it['item']; ?>
</option>
<?php } ?>
</select>
</td>

<td>
<input type="text" name="packing[]" 
id="packing_<?php echo $x; ?>" 
value="<?php echo $row['packing']; ?>" 
class="form-control">
</td>

<input type="hidden"
id="stock_<?php echo $x; ?>"
value="<?php echo getStock($con, $row['item']); ?>">
<!-- STRIP -->
<td>
<input type="text" name="strip[]"
id="strip_<?php echo $x; ?>"
value="<?php echo $row['strip']; ?>"
onkeyup="subAmount()"
class="form-control">
</td>

<!-- LOOSE -->
<td>
<input type="text" name="loose[]"
id="loose_<?php echo $x; ?>"
value="<?php echo $row['loose']; ?>"
onkeyup="subAmount()"
class="form-control">
</td>


<!-- Purchase Rate -->
<td>
<input type="text" name="prate[]" 
id="prate_<?php echo $x; ?>" 
value="<?php echo $row['rate']; ?>" 
onkeyup="subAmount()" 
class="form-control">
</td>

<!-- Batch -->
<td>
<input type="text" name="batch[]" 
id="batch_<?php echo $x; ?>" 
value="<?php echo $row['batch']; ?>" 
class="form-control">
</td>

<!-- Exp MM/YY -->
<td>
<input type="text" 
name="exp[]" 
id="exp_<?php echo $x; ?>"
value="<?php echo ($row['exp']!='0000-00-00') ? date('m/y', strtotime($row['exp'])) : ''; ?>"
placeholder="MM/YY" 
maxlength="5"
class="form-control">
</td>

<!-- MRP -->
<td>
<input type="text" name="mrp[]" 
id="mrp_<?php echo $x; ?>" 
value="<?php echo $row['mrp']; ?>" 
class="form-control">
</td>

<!-- Discount -->
<td>
<input type="text" name="discper[]" 
id="discper_<?php echo $x; ?>" 
value="<?php echo $row['discper']; ?>" 
onkeyup="subAmount()" 
class="form-control">
</td>

<!-- Amount -->
<td>
<input type="text" name="amt[]" 
id="amt_<?php echo $x; ?>" 
value="<?php echo $row['amt']; ?>" 
readonly 
class="form-control">
</td>

<td>
<button type="button" class="btn btn-default" onclick="removeRow(<?php echo $x; ?>)">
<i class="fa fa-minus"></i>
</button>
</td>

</tr>

<?php $x++; } } ?>

</tbody>
</table>

</div>
</div>
</div>
				 <div class="row">
				<div class="col-md-6">
			  <div class="card-body">
					</div>
					</div>
			
		  <div class="col-md-6">
			  <div class="card-body float-right">

				  <div class="row form-group">
					<div class="col col-md-5">
              			<label for="hf-password" class=" form-control-label">Total</label>
					  </div>
					  <div class="col-12 col-md-7">
            				<input type="text" id="ttl" name="ttl" value="<?php echo $ttl; ?>"  class="form-control" readonly>
					 </div>
				  </div>
				  	
				  <div class="row form-group">
					  <div class="col col-md-5">
              			<label for="hf-password" class=" form-control-label">Round Off</label>
							</div>
							<div class="col-12 col-md-7">
            				<input type="text" id="roundoff" name="roundoff" value="<?php echo $roundoff; ?>"  class="form-control" readonly>
					 </div>
					</div>
				  <div class="row form-group">
					  <div class="col col-md-5">
              			<label for="hf-password" class=" form-control-label">Total Payable</label>
					  </div>
					  <div class="col-12 col-md-7">
            				<input type="text" id="gttl" name="gttl" value="<?php echo $gttl; ?>"  class="form-control" readonly>
					<!--	  <input type="text" id="gttl" name="gttl" value="<?php if(isset($_GET['edit'])){echo $gttl;} ?>"  class="form-control" readonly>-->
					 </div>
						</div>
			</div>
				</div>
		  </div>
				 
			 <!-----footer----->
<div class="card-footer">
   <?php if(isset($_GET['edit'])){ ?>
            <input type="submit" class="btn btn-primary float-left" id="updBtn" value="Update" name="upd" />
	<?php  }else{ ?>
   			<input type="submit" class="btn btn-success" id="submitBtn" value="Save" name="send" />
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
	$(function () {
    //Initialize Select2 Elements
    $('.select2').select2()
		  $('.select2').select2()
	
    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    }) 
	//$('#vehno').select2({tags:true})
	$('#shipfrom').select2({tags:true})
	$('#shipto').select2({tags:true})
	})
    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })  
</script>
<script>
	$('#cnor').change(function(){
		var cnor=$('#cnor').val();
		$.ajax({
        url: 'getcstcode.php',
        type: 'post',
        data: {cust : cnor},
        dataType: 'json',
        success:function(response) {
          $('#stcode').val(response[0].stcode);
		 
         } // /success
      });
	});
$("#add_row").off('click').on('click', function () {

    var count = $("#item_table tbody tr").length;
    var row_id = count + 1;



    $.ajax({
        url: 'getsaleitem.php',
        type: 'post',
        dataType: 'json',
        success: function (response) {

            var html = '<tr id="row_' + row_id + '">';

            // Sr No
            html += '<td style="width:40px;">' + row_id + '</td>';

            // Product
            html += '<td style="width:220px;">' +
                '<select class="select2 form-control" ' +
                'id="item_' + row_id + '" name="item[]" ' +
                'onchange="getItemData(' + row_id + ')" style="width:100%;">' +
                '<option value="">~~SELECT~~</option>';

            $.each(response, function (i, val) {
                html += '<option value="' + val.code + '">' + val.item + '</option>';
            });

            html += '</select>' +
                '<input type="hidden" id="stock_' + row_id + '" value="0">' +
                '</td>';

            html += '<input type="hidden" id="ptype_' + row_id + '" value="NORMAL">';

            // Packing '<input type="hidden" id="stripqty_' + row_id + '" value="1">' +
            html += '<td style="width:110px;">' +
                '<input type="text" name="packing[]" id="packing_' + row_id + '" class="form-control">' +
                '</td>';

            // Strip Qty
html += '<td style="width:80px;">' +
    '<input type="number" name="strip[]" id="strip_' + row_id + '" placeholder="Strip" ' +
    'onkeyup="subAmount()" class="form-control">' +
    '</td>';

// Loose Qty
html += '<td style="width:80px;">' +
    '<input type="number" name="loose[]" id="loose_' + row_id + '" placeholder="Loose" ' +
    'onkeyup="subAmount()" class="form-control">' +
    '</td>';

            // Purchase Rate
            html += '<td style="width:100px;">' +
                '<input type="text" name="prate[]" id="prate_' + row_id + '" class="form-control">' +
                '</td>';

            // Batch
            html += '<td style="width:90px;">' +
                '<input type="text" name="batch[]" id="batch_' + row_id + '" class="form-control">' +
                '</td>';

            // Expiry
            html += '<td style="width:100px;">' +
                '<input type="text" name="exp[]" id="exp_' + row_id + '" placeholder="MM/YY" maxlength="5" class="form-control">' +
                '</td>';

            // MRP
            html += '<td style="width:90px;">' +
                '<input type="number" name="mrp[]" id="mrp_' + row_id + '" class="form-control">' +
                '</td>';

            // Discount %
            html += '<td style="width:80px;">' +
                '<input type="number" name="discper[]" id="discper_' + row_id + '" ' +
                'onkeyup="subAmount()" class="form-control">' +
                '</td>';

            // Amount
            html += '<td style="width:120px;">' +
                '<input type="text" name="amt[]" id="amt_' + row_id + '" readonly class="form-control">' +
                '</td>';

            // Remove Button
            html += '<td style="width:50px; text-align:center;">' +
                '<button type="button" class="btn btn-danger btn-sm" onclick="removeRow(' + row_id + ')">' +
                '<i class="fa fa-minus"></i></button>' +
                '</td>';

            html += '</tr>';

            $("#item_table tbody").append(html);
            $(".select2").select2();
        }
    });

});

function removeRow(id) {
    $("#row_" + id).remove();
    subAmount();
}

function getItemData(row_id) {

    var item = $("#item_" + row_id).val();
    if (item == "") return;

    $.ajax({
        url: 'getitemdtl.php',
        type: 'post',
        data: { item: item },
        dataType: 'json',
        success: function (response) {

            $("#packing_" + row_id).val(response.packing);
            $("#prate_" + row_id).val(response.rate);
            $("#batch_" + row_id).val(response.batch);
            $("#mrp_" + row_id).val(response.mrp);
            $("#discper_" + row_id).val(response.discper);

            $("#stock_" + row_id).val(response.stock);
            $("#stripqty_" + row_id).val(response.stripqty);

            $("#ptype_" + row_id).val(response.ptype);

            $("#exp_" + row_id).val(response.exp);

            

            subAmount();
        }
    });
}
function subAmount() {

    let ttl = 0;

    $("#item_table tbody tr").each(function () {

        let row_id = $(this).attr("id").split("_")[1];

        let ptype = $("#ptype_" + row_id).val();

        let strip = parseFloat($("#strip_" + row_id).val()) || 0;
        let loose = parseFloat($("#loose_" + row_id).val()) || 0;

        let stock = parseFloat($("#stock_" + row_id).val()) || 0;
        let mrp = parseFloat($("#mrp_" + row_id).val()) || 0;
        let disc = parseFloat($("#discper_" + row_id).val()) || 0;

        let packing = $("#packing_" + row_id).val();

        let amount = 0;

        /* =========================
           NORMAL ITEM
        ==========================*/

        if (ptype == "NORMAL") {

            let qty = loose;

            if (qty > stock) {
                swal("Only " + stock + " Qty available!");
                $("#loose_" + row_id).val("");
                return false;
            }

            amount = qty * mrp;
        }

        /* =========================
           TABLET / CAPSULE
        ==========================*/

        else {

            // Extract LAST number from packing
            let stripqty = 1;

            let numbers = packing.match(/\d+/g);

            if (numbers && numbers.length > 0) {
                stripqty = parseFloat(numbers[numbers.length - 1]);
            }

            let totalTablet = (strip * stripqty) + loose;

            if (totalTablet > stock) {

                let availableStrip = Math.floor(stock / stripqty);
                let availableLoose = stock % stripqty;

                let msg = "Only " + stock + " Tablets Available (";
                msg += availableStrip + " Strip";

                if (availableLoose > 0) {
                    msg += " " + availableLoose + " Loose";
                }

                msg += ")";

                swal(msg);

                return false;
            }

            let ratePerTablet = mrp / stripqty;

            amount = totalTablet * ratePerTablet;
        }

        /* Discount */

        if (disc > 0) {
            amount = amount - (amount * disc / 100);
        }

        $("#amt_" + row_id).val(amount.toFixed(2));

        ttl += amount;

    });

    $("#ttl").val(ttl.toFixed(2));

    let round = Math.round(ttl);
    let roundoff = round - ttl;

    $("#gttl").val(round.toFixed(2));
    $("#roundoff").val(roundoff.toFixed(2));
}
function qtykeyup(tr_id)
  {
   // $("#product_info_table tbody tr#row_"+tr_id).remove();
    subAmount();
  }
 </script>	 

<script>
$( document ).ready(function() {
$("#entries").addClass("menu-open");
$("#entriesa").addClass("active");
$("#entriesa").css("background-color","#007cbc");
$("#sales").addClass("menu-open");
$("#salesa").addClass("active");
$("#salesa").css("background-color","ofwhite");
$("#invchallentry").addClass("active");

});
</script> 
</body>
</html>
