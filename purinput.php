<?php
include('config.php');
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if ($_SESSION['dcname'] == '') {
    header("Location: login.php");
    exit();
}

if(isset($_GET['delete'])){
    $code = $_GET['delete'];

    mysqli_query($con,"DELETE FROM purentry WHERE code='$code'");
    mysqli_query($con,"DELETE FROM purchild WHERE code='$code'");
    mysqli_query($con,"DELETE FROM sup_ac WHERE code='$code'");
    mysqli_query($con,"DELETE FROM prod_stk WHERE code='$code'");

    header("location: pursearch.php");
    exit();
}

if(isset($_POST['save']) || isset($_POST['update'])){

    $code      = $_POST['code'];
    $dt        = $_POST['dt'];
    $sup       = $_POST['sup'];
    $supinvno  = $_POST['supinvno'];
    $sidt      = $_POST['sidt'];
    $ttl       = $_POST['ttl'];
    $cgst      = $_POST['cgst'];
    $sgst      = $_POST['sgst'];
    $roundoff  = $_POST['roundoff'];
    $gttl      = $_POST['gttl'];

    // UPDATE MODE → DELETE OLD
    if(isset($_POST['update'])){
        mysqli_query($con,"DELETE FROM purentry WHERE code='$code'");
        mysqli_query($con,"DELETE FROM purchild WHERE code='$code'");
        mysqli_query($con,"DELETE FROM sup_ac WHERE code='$code'");
        mysqli_query($con,"DELETE FROM prod_stk WHERE code='$code'");
    }

    // INSERT HEADER
    mysqli_query($con,"INSERT INTO purentry
    (code,dt,sup,supinvno,sidt,ttl,cgst,sgst,roundoff,gttl)
    VALUES
    ('$code','$dt','$sup','$supinvno','$sidt',
     '$ttl','$cgst','$sgst','$roundoff','$gttl')");

    // CHILD LOOP
for($i=0; $i<count($_POST['item']); $i++){

    $srno    = $i+1;
    $item    = $_POST['item'][$i];
    $hsn     = $_POST['hsn'][$i];
    $packing = $_POST['packing'][$i];
    $qty     = $_POST['qty'][$i];
    $mrp     = $_POST['mrp'][$i];
    $batch   = $_POST['batch'][$i];
    $exp     = $_POST['exp'][$i]; // now varchar
    $rate    = $_POST['rate'][$i];
    $discper = $_POST['discper'][$i];
    $taxable = $_POST['taxable'][$i];
    $gst     = $_POST['gst'][$i];
    $amt     = $_POST['amt'][$i];
    $description = $_POST['description'][$i];

    if($item!='' && $qty>0){

        // 🔥 AUTO DETECT PRODUCT TYPE FROM PACKING
        // 🔥 AUTO DETECT PRODUCT TYPE FROM PACKING
$packing_lower = strtolower($packing);

if(
    strpos($packing_lower, 'x') !== false ||
    strpos($packing_lower, 'tab') !== false ||
    strpos($packing_lower, 'cap') !== false
){
    $ptype = "TAB";
} else {
    $ptype = "NORMAL";
}

        // SAVE PURCHASE CHILD (NOW WITH PTYPE & EXP AS VARCHAR)
         mysqli_query($con,"INSERT INTO purchild
        (code,srno,`description`,item,hsn,packing,qty,mrp,batch,exp,
         rate,discper,taxable,gst,amt,ptype)
        VALUES
        ('$code','$srno','$description','$item','$hsn','$packing',
         '$qty','$mrp','$batch','$exp',
         '$rate','$discper','$taxable','$gst','$amt','$ptype')");

        // 🔥 STOCK CALCULATION BASED ON TYPE
        if($ptype == "TAB"){

            $strip_qty = 1;

            if(preg_match('/x(\d+)/i', $packing, $match)){
                $strip_qty = $match[1];
            }

            $final_qty = $qty * $strip_qty;

        } else {

            $final_qty = $qty;
        }

        // INSERT STOCK
        mysqli_query($con,"INSERT INTO prod_stk
(code,dt,icode,ptype,`add`,`less`, `pkg`)
VALUES
('$code','$dt','$item','$ptype','$final_qty','0', '$packing')");
    }
}

    // SUPPLIER LEDGER
    mysqli_query($con,"INSERT INTO sup_ac
    (code,dt,invno,supid,`add`,`less`,`other`,`tds`)
    VALUES
    ('$code','$dt','$supinvno','$sup','$gttl','0','0','0')");

    if(isset($_POST['save'])){
        header("location: purentry.php");
    }else{
        header("location: pursearch.php");
    }

    exit();
}
?>