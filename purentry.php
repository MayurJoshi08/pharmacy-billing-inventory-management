<?php
session_start();

if ($_SESSION['dcname'] == '') {
    header("Location:login.php");
} else {
    $username = $_SESSION['dcname'];
    $type = $_SESSION['dctype'];
    include('header.php');
    include('sidemenu.php');
    include('config.php');
}

?>
<style>
    .select2-selection--single {
        height: 100% !important;
    }

    .select2-selection__rendered {
        word-wrap: break-word !important;
        text-overflow: inherit !important;
        white-space: normal !important;
    }
</style>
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
                    <h1>Purchase Entry</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php" style="color:#007cbc">Home</a></li>
                        <li class="breadcrumb-item">Purchase Entry</li>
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
                            <h3 class="card-title"><b>Purchase Entry</b></h3>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form class="form-horizontal" method="post" action="purinput.php">
                            <?php
                            date_default_timezone_set('Asia/Kolkata');

                            $curdt = date('Y-m-d');

                            /* Default values */
                            $update = false;
                            $code = '';
                            $code1 = '';
                            $dt = $curdt;
                            $supcode = '';
                            $sup = '';
                            $stcode = '';
                            $supinvno = '';
                            $sidt = '';
                            $lrno = '';
                            $ttl = '';
                            $cgst = '';
                            $sgst = '';
                            $roundoff = '';
                            $gttl = '';

                            /* Auto Code Generate */
                            $query = mysqli_query($con, "SELECT MAX(CAST(SUBSTRING(code,4) AS UNSIGNED)) as code1 FROM purentry");
                            $results = mysqli_fetch_array($query);
                            $nextcode = ($results['code1'] ?? 0) + 1;

                            $ad = str_pad($nextcode, 3, "0", STR_PAD_LEFT);
                            $newcode = 'PR/' . $ad;

                            /* EDIT MODE */
                            if (isset($_GET['edit'])) {

                                $code = $_GET['edit'];
                                $update = true;

                                $qry = "SELECT * FROM purentry WHERE code='$code'";
                                $result = mysqli_query($con, $qry);

                                if (mysqli_num_rows($result) == 1) {

                                    $row = mysqli_fetch_array($result);

                                    $code1   = $row['code'] ?? '';
                                    $dt      = $row['dt'] ?? '';
                                    $supcode = $row['sup'] ?? '';
                                    $supinvno = $row['supinvno'] ?? '';
                                    $sidt    = $row['sidt'] ?? '';
                                    $lrno    = $row['lrno'] ?? '';
                                    $ttl     = $row['ttl'] ?? '';
                                    $cgst    = $row['cgst'] ?? '';
                                    $sgst    = $row['sgst'] ?? '';
                                    $roundoff = $row['roundoff'] ?? '';
                                    $gttl    = $row['gttl'] ?? '';

                                    if ($supcode != '') {
                                        $q1 = mysqli_query($con, "SELECT name,stcode FROM supmst WHERE code='$supcode'");
                                        $r1 = mysqli_fetch_array($q1);

                                        $sup = $r1['name'] ?? '';
                                        $stcode = $r1['stcode'] ?? '';
                                    }
                                }
                            }

                            /* If NOT edit → assign new code */
                            if (!$update) {
                                $code1 = $newcode;
                            }
                            ?>
                            <div class="card-body">
                                <div class="row form-group">
                                    <div class="col col-md-3">
                                        <label class="form-control-label">Code</label>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <input type="text"
                                            id="code"
                                            name="code"
                                            value="<?php echo $code1; ?>"
                                            class="form-control"
                                            readonly>
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <div class="col col-md-3">
                                        <label for="hf-password" class="form-control-label">Date</label>
                                    </div>
                                    <div class="col-12 col-md-9">
                                        <input type="date" id="dt" name="dt" class="form-control"
                                            value="<?php echo isset($_GET['edit']) ? $dt : $curdt; ?>">
                                    </div>
                                </div>


                                <div class="row form-group">
                                    <div class="col col-md-3">
                                        <label for="hf-password" class=" form-control-label">Supplier</label>
                                    </div>
                                    <div class="col-12 col-md-9">
                                        <select id="sup" name="sup" class="select2 form-control" style="width:100%">
                                            <option value="">~~SELECT~~</option>

                                            <?php
                                            $qr1 = mysqli_query($con, "select code,name from supmst");
                                            while ($row1 = mysqli_fetch_array($qr1)) {
                                            ?>
                                                <option value="<?php echo $row1['code']; ?>"
                                                    <?php if (isset($_GET['edit']) && $supcode == $row1['code']) echo "selected"; ?>>
                                                    <?php echo $row1['name']; ?>
                                                </option>
                                            <?php } ?>
                                        </select>

                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3">
                                        <label for="hf-password" class=" form-control-label">Sup Inv No</label>
                                    </div>
                                    <div class="col-12 col-md-9">
                                        <input type="text" id="supinvno" name="supinvno" class="form-control" value="<?php echo $supinvno; ?>">
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <div class="col col-md-3">
                                        <label for="hf-password" class="form-control-label">Sup Inv Date</label>
                                    </div>
                                    <div class="col-12 col-md-9">
                                        <input type="date" id="sidt" name="sidt" class="form-control"
                                            value="<?php echo isset($_GET['edit']) ? $sidt : $curdt; ?>">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-header" style="background-color:#007cbc;color:white">
                                            <h3 class="card-title"><b>ITEM DETAILS</b></h3>
                                        </div>

                                        <div class="card-body">

                                            <!-- IMPORTANT: table-responsive wrapper added -->
                                            <div class="table-responsive">

                                                <table id="item_table" class="table table-bordered table-sm">
                                                    <thead class="bg-light">
                                                        <tr>
                                                            <th>Sr</th>
                                                            <th>HSN</th>
                                                            <th>Description</th>
                                                            <th>Product</th>
                                                            <th>Packing</th>
                                                            <th>Qty</th>
                                                            <th>MRP</th>
                                                            <th>Batch</th>
                                                            <th>Exp</th>
                                                            <th>Rate</th>
                                                            <th>Disc %</th>
                                                            <th>Taxable</th>
                                                            <th>GST %</th>
                                                            <th>Amount</th>
                                                            <th>
                                                                <button type="button" id="add_row" class="btn btn-primary btn-sm">
                                                                    <i class="fa fa-plus"></i>
                                                                </button>
                                                            </th>
                                                        </tr>
                                                    </thead>

                                                    <tbody>

                                                        <?php
                                                        if (isset($_GET['edit'])) {
                                                            $code = $_GET['edit'];
                                                            $sql = "SELECT * FROM purchild WHERE code='$code'";
                                                            $res = mysqli_query($con, $sql);
                                                            $x = 1;
                                                            while ($row = mysqli_fetch_array($res)) {
                                                        ?>

                                                                <tr id="row_<?php echo $x; ?>">

                                                                    <td data-label="Sr"><?php echo $x; ?></td>

                                                                    <td data-label="HSN">
                                                                        <input type="text" name="hsn[]"
                                                                            id="hsn_<?php echo $x; ?>"
                                                                            value="<?php echo $row['hsn']; ?>"
                                                                            class="form-control">
                                                                    </td>

                                                                    <td data-label="Description">
    <textarea name="description[]"
        id="description_<?php echo $x; ?>"
        class="form-control"
        rows="2"
        placeholder="Enter description"><?php echo $row['description']; ?></textarea>
</td>

                                                                    <td data-label="Product">
                                                                        <select class="select2 form-control"
                                                                            id="item_<?php echo $x; ?>"
                                                                            name="item[]" style="width:100%;">
                                                                            <option value="">~~SELECT~~</option>
                                                                            <?php
                                                                            $itemsql = mysqli_query($con, "SELECT DISTINCT item FROM purchild ORDER BY item ASC");
                                                                            while ($it = mysqli_fetch_array($itemsql)) {
                                                                            ?>
                                                                                <option value="<?php echo $it['item']; ?>"
                                                                                    <?php if ($row['item'] == $it['item']) echo "selected"; ?>>
                                                                                    <?php echo $it['item']; ?>
                                                                                </option>
                                                                            <?php } ?>
                                                                        </select>
                                                                    </td>

                                                                    <td data-label="Packing">
                                                                        <input type="text" name="packing[]"
                                                                            id="packing_<?php echo $x; ?>"
                                                                            value="<?php echo $row['packing']; ?>"
                                                                            class="form-control">
                                                                    </td>

                                                                    <td data-label="Qty">
                                                                        <input type="number" step="0.01"
                                                                            name="qty[]"
                                                                            id="qty_<?php echo $x; ?>"
                                                                            value="<?php echo $row['qty']; ?>"
                                                                            onkeyup="subAmount()"
                                                                            class="form-control">
                                                                    </td>

                                                                    <td data-label="MRP">
                                                                        <input type="number" step="0.01"
                                                                            name="mrp[]"
                                                                            id="mrp_<?php echo $x; ?>"
                                                                            value="<?php echo $row['mrp']; ?>"
                                                                            class="form-control">
                                                                    </td>

                                                                    <td data-label="Batch">
                                                                        <input type="text"
                                                                            name="batch[]"
                                                                            id="batch_<?php echo $x; ?>"
                                                                            value="<?php echo $row['batch']; ?>"
                                                                            class="form-control">
                                                                    </td>

                                                                    <td data-label="Exp">
                                                                        <input type="text"
                                                                            name="exp[]"
                                                                            id="exp_<?php echo $x; ?>"
                                                                            value="<?php echo date('m/y', strtotime($row['exp'])); ?>"
                                                                            placeholder="MM/YY"
                                                                            maxlength="5"
                                                                            class="form-control">
                                                                    </td>

                                                                    <td data-label="Rate">
                                                                        <input type="number" step="0.01"
                                                                            name="rate[]"
                                                                            id="rate_<?php echo $x; ?>"
                                                                            value="<?php echo $row['rate']; ?>"
                                                                            onkeyup="subAmount()"
                                                                            class="form-control">
                                                                    </td>

                                                                    <td data-label="Disc %">
                                                                        <input type="number" step="0.01"
                                                                            name="discper[]"
                                                                            id="discper_<?php echo $x; ?>"
                                                                            value="<?php echo $row['discper']; ?>"
                                                                            onkeyup="subAmount()"
                                                                            class="form-control">
                                                                    </td>

                                                                    <td data-label="Taxable">
                                                                        <input type="text"
                                                                            name="taxable[]"
                                                                            id="taxable_<?php echo $x; ?>"
                                                                            value="<?php echo $row['taxable']; ?>"
                                                                            readonly
                                                                            class="form-control">
                                                                    </td>

                                                                    <td data-label="GST %">
                                                                        <input type="number" step="0.01"
                                                                            name="gst[]"
                                                                            id="gst_<?php echo $x; ?>"
                                                                            value="<?php echo $row['gst']; ?>"
                                                                            onkeyup="subAmount()"
                                                                            class="form-control">
                                                                    </td>

                                                                    <td data-label="Amount">
                                                                        <input type="text"
                                                                            name="amt[]"
                                                                            id="amt_<?php echo $x; ?>"
                                                                            value="<?php echo $row['amt']; ?>"
                                                                            readonly
                                                                            class="form-control">
                                                                    </td>

                                                                    <td data-label="Action">
                                                                        <button type="button" class="btn btn-danger btn-sm"
                                                                            onclick="removeRow(<?php echo $x; ?>)">
                                                                            <i class="fa fa-minus"></i>
                                                                        </button>
                                                                    </td>

                                                                </tr>
                                                        <?php $x++;
                                                            }
                                                        } ?>

                                                    </tbody>
                                                </table>

                                            </div> <!-- table-responsive -->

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

                                            <!-- Total -->
                                            <div class="row form-group">
                                                <div class="col-md-5">
                                                    <label class="form-control-label">Total</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input type="text" id="ttl" name="ttl"
                                                        value="<?php if (isset($_GET['edit'])) {
                                                                    echo $ttl;
                                                                } ?>"
                                                        class="form-control" readonly>
                                                </div>
                                            </div>

                                            <!-- CGST -->
                                            <div class="row form-group">
                                                <div class="col-md-5">
                                                    <label class="form-control-label">CGST</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input type="text" id="cgst" name="cgst"
                                                        value="<?php if (isset($_GET['edit'])) {
                                                                    echo $cgst;
                                                                } ?>"
                                                        class="form-control" readonly>
                                                </div>
                                            </div>

                                            <!-- SGST -->
                                            <div class="row form-group">
                                                <div class="col-md-5">
                                                    <label class="form-control-label">SGST</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input type="text" id="sgst" name="sgst"
                                                        value="<?php if (isset($_GET['edit'])) {
                                                                    echo $sgst;
                                                                } ?>"
                                                        class="form-control" readonly>
                                                </div>
                                            </div>

                                            <!-- Round Off -->
                                            <div class="row form-group">
                                                <div class="col-md-5">
                                                    <label class="form-control-label">Round Off</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input type="text" id="roundoff" name="roundoff"
                                                        value="<?php echo $roundoff; ?>"
                                                        class="form-control"
                                                        oninput="subAmount()">
                                                </div>
                                            </div>

                                            <!-- Grand Total -->
                                            <div class="row form-group">
                                                <div class="col-md-5">
                                                    <label class="form-control-label"><b>Grand Total</b></label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input type="text" id="gttl" name="gttl"
                                                        value="<?php if (isset($_GET['edit'])) {
                                                                    echo $gttl;
                                                                } ?>"
                                                        class="form-control font-weight-bold"
                                                        readonly>
                                                </div>
                                            </div>

                                            <input type="hidden" name="stcode" id="stcode"
                                                value="<?php echo $stcode; ?>">

                                        </div>
                                    </div>
                                </div>

                                <!-----footer----->
                                <div class="card-footer">
                                    <?php if (isset($_GET['edit'])) { ?>
                                        <button type="submit" name="update" value="Update" class="btn btn-primary float-right" style="margin-left:6px">
                                            Update
                                        </button>
                                        <a href="purinput.php?delete=<?php echo $code; ?>"><button class="btn btn-danger float-right" type="button" data-toggle="tooltip" data-placement="top" title="Delete" style="margin-left:6px;background-color:white" onclick="return confirm('Are you sure you want to delete this entry ?')">
                                                <i class="far fa-trash-alt" style="color:red"></i>
                                            </button></a>
                                    <?php }
                                    if ((!isset($_GET['view'])) && (!isset($_GET['edit']))) { ?>
                                        <!--  <input type="button"  class="btn btn-success " id="submitBtn" data-toggle="modal" data-target="#confirm-submit"  value="Save" name="send" />-->
                                        <button type="submit" name="save" value="Save" id="submitbtn" class="btn btn-success float-right" style="margin-left:6px">Save</button>
                                    <?php } ?>
                                    <a href="pursearch.php"><button type="button" class="btn btn-danger float-right">Back</button></a>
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
<script src="../admintemplate/plugins/select2/js/select2.full.min.js"></script>

<script>
    // $("#billto").select2().on('select2-focus',function(){ $(this).select2('open'); });
    var tabPressed = false;

    $(document).keydown(function(e) {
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
    $(function() {
        //Initialize Select2 Elements
        $('.select2').select2()
        $('.select2').select2()

        //Initialize Select2 Elements
        $('.select2bs4').select2({
            theme: 'bootstrap4'
        })
        $('#vehno').select2({
            tags: true
        })
        $('#transporter').select2({
            tags: true
        })
    })
    //Initialize Select2 Elements
    $('.select2bs4').select2({
        theme: 'bootstrap4'
    })
</script>
<script>
    $('#sup').change(function() {
        var sup = $('#sup').val();
        $.ajax({
            url: 'getstcode.php',
            type: 'post',
            data: {
                sup: sup
            },
            dataType: 'json',
            success: function(response) {
                $('#stcode').val(response[0].stcode);

            } // /success
        });
    });



    $("#add_row").unbind('click').bind('click', function() {

        var sup = $('#sup').val();
        if (sup == '') {
            swal('Please Select The Supplier..!');
            return false;
        }

        var row_id = $("#item_table tbody tr").length + 1;

        $.ajax({
            url: 'getitemmst.php',
            type: 'post',
            dataType: 'json',
            success: function(response) {

                var html = '<tr id="row_' + row_id + '">';

                html += '<td data-label="Sr">' + row_id + '</td>';

                html += '<td data-label="HSN"><input type="text" name="hsn[]" id="hsn_' + row_id + '" class="form-control"></td>';

                html += '<td data-label="Description">';
                html += '<textarea name="description[]" id="description_' + row_id + '" class="form-control" rows="2" placeholder="Enter description"></textarea>';
                html += '</td>';

                html += '<td data-label="Product">';
                html += '<select class="select2 form-control" id="item_' + row_id + '" name="item[]" style="width:100%;">';
                html += '<option value="">~~SELECT~~</option>';

                $.each(response, function(index, value) {
                    html += '<option value="' + value.item + '">' + value.item + '</option>';
                });

                html += '</select></td>';

                html += '<td data-label="Packing"><input type="text" name="packing[]" id="packing_' + row_id + '" class="form-control"></td>';

                html += '<td data-label="Qty"><input type="text" name="qty[]" id="qty_' + row_id + '" onkeyup="subAmount()" class="form-control"></td>';

                html += '<td data-label="MRP"><input type="text" name="mrp[]" id="mrp_' + row_id + '" class="form-control"></td>';

                html += '<td data-label="Batch"><input type="text" name="batch[]" id="batch_' + row_id + '" class="form-control"></td>';

                html += '<td data-label="Exp"><input type="text" placeholder="MM/YY" maxlength="5" name="exp[]" id="exp_' + row_id + '" class="form-control" pattern="(0[1-9]|1[0-2])\/\\d{2}"></td>';

                html += '<td data-label="Rate"><input type="text" name="rate[]" id="rate_' + row_id + '" onkeyup="subAmount()" class="form-control"></td>';

                html += '<td data-label="Disc %"><input type="text" name="discper[]" id="discper_' + row_id + '" onkeyup="subAmount()" class="form-control"></td>';

                html += '<td data-label="Taxable"><input type="text" name="taxable[]" id="taxable_' + row_id + '" readonly class="form-control"></td>';

                html += '<td data-label="GST %"><input type="text" name="gst[]" id="gst_' + row_id + '" onkeyup="subAmount()" class="form-control"></td>';

                html += '<td data-label="Amount"><input type="text" name="amt[]" id="amt_' + row_id + '" readonly class="form-control"></td>';

                html += '<td data-label="Action">';
                html += '<button type="button" class="btn btn-danger btn-sm" onclick="removeRow(' + row_id + ')">';
                html += '<i class="fa fa-minus"></i>';
                html += '</button></td>';

                html += '</tr>';

                $("#item_table tbody").append(html);

                $(".select2").select2();

                $('#item_' + row_id).select2({
                    tags: true,
                    placeholder: "Select or type item",
                    allowClear: true
                });

            }
        });

        return false;
    });

    function removeRow(id) {
        $("#row_" + id).remove();
        subAmount();
    }

    function subAmount() {

        var taxableTotal = 0;
        var gstTotal = 0;

        $("#item_table tbody tr").each(function() {

            var id = $(this).attr("id").split("_")[1];

            var qty = parseFloat($("#qty_" + id).val()) || 0;
            var rate = parseFloat($("#rate_" + id).val()) || 0;
            var disc = parseFloat($("#discper_" + id).val()) || 0;
            var gst = parseFloat($("#gst_" + id).val()) || 0;

            var basic = qty * rate;
            var discamt = (basic * disc) / 100;
            var taxable = basic - discamt;
            var gstamt = (taxable * gst) / 100;
            var finalamt = taxable + gstamt;

            $("#taxable_" + id).val(taxable.toFixed(2));
            $("#amt_" + id).val(finalamt.toFixed(2));

            taxableTotal += taxable;
            gstTotal += gstamt;

        });

        $("#ttl").val(taxableTotal.toFixed(2));

        var cgst = gstTotal / 2;
        var sgst = gstTotal / 2;

        $("#cgst").val(cgst.toFixed(2));
        $("#sgst").val(sgst.toFixed(2));

        var totalWithGST = taxableTotal + gstTotal;
        var roundedTotal = Math.round(totalWithGST);
        var roundoff = roundedTotal - totalWithGST;

        $("#roundoff").val(roundoff.toFixed(2));
        $("#gttl").val(roundedTotal.toFixed(2));
    }

    function qtykeyup(tr_id) {
        // $("#product_info_table tbody tr#row_"+tr_id).remove();
        subAmount();
    }
</script>

<style>
    @media (max-width: 768px) {

        /* Hide table header only */
        #item_table thead {
            display: none;
        }

        /* Make each row a card */
        #item_table tbody tr {
            display: block;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px;
            background: #fff;
        }

        /* Each cell block */
        #item_table tbody tr td {
            display: block;
            width: 100%;
            border: none !important;
            padding: 6px 0;
        }

        /* Label before field */
        #item_table tbody tr td:before {
            content: attr(data-label);
            font-weight: bold;
            display: block;
            margin-bottom: 3px;
            font-size: 13px;
            color: #444;
        }

        /* Bigger input */
        #item_table input,
        #item_table select {
            height: 38px !important;
            font-size: 14px !important;
        }

    }
</style>

<script>
    $(document).ready(function() {
        $("#entries").addClass("menu-open");
        $("#entriesa").addClass("active");
        $("#entriesa").css("background-color", "#007cbc");
        $("#purchs").addClass("menu-open");
        $("#purcha").addClass("active");
        $("#purcha").css("background-color", "ofwhite");
        $("#purchenty").addClass("active");

    });
</script>
</body>

</html>