<?php
include('config.php');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if ($_SESSION['dcname'] == '') {
    header("Location: login.php");
    exit;
}

/* ================= DELETE ================= */

if(isset($_GET['delete'])){
    $invno = $_GET['delete'];

    mysqli_query($con,"DELETE FROM salesentry WHERE invno='$invno'");
    mysqli_query($con,"DELETE FROM saleschild WHERE code='$invno'");
    mysqli_query($con,"DELETE FROM cust_ac WHERE code='$invno'");
    mysqli_query($con,"DELETE FROM prod_stk WHERE code='$invno'");

    header("location: salessearch.php");
    exit;
}


/* ================= COMMON FUNCTION ================= */

function saveSalesItems($con, $invno, $dt)
{
    for ($i=0; $i<count($_POST['item']); $i++)
    {
        if($_POST['item'][$i] != '')
        {
            $srno    = $i+1;
            $item    = $_POST['item'][$i];
            $packing = $_POST['packing'][$i];

            $strip = $_POST['strip'][$i] ?? 0;
            $loose = $_POST['loose'][$i] ?? 0;

            if($strip=='') $strip = 0;
            if($loose=='') $loose = 0;

            $rate    = $_POST['prate'][$i];
            $batch   = $_POST['batch'][$i];
            $mrp     = $_POST['mrp'][$i];
            $discper = $_POST['discper'][$i];
            $amt     = $_POST['amt'][$i];

            // 🔥 Get strip quantity from packing (example: 15TAB or 10x10)
            preg_match_all('/\d+/', $packing, $match);

$stripqty = 1;

if (!empty($match[0])) {
    $stripqty = (int) end($match[0]); // take LAST number
}

            // Total tablets
            $total_qty = ($strip * $stripqty) + $loose;


            // Insert saleschild
            mysqli_query($con,"INSERT INTO saleschild
            (srno, code, item, packing, strip, loose, total_qty, rate, batch, mrp, discper, amt)
            VALUES
            ('$srno','$invno','$item','$packing','$strip','$loose','$total_qty',
             '$rate','$batch','$mrp','$discper','$amt')");

            // Reduce stock (stock stored in total pieces)
            mysqli_query($con,"INSERT INTO prod_stk
            (code, dt, icode, `add`, `less`)
            VALUES
            ('$invno','$dt','$item','0','$total_qty')");
        }
    }
}


/* ================= SAVE ================= */

if(isset($_POST['send']) && $_POST['send']=="Save")
{
    $invno  = $_POST['invno'];
    $dt     = $_POST['dt'];
    $cnor   = $_POST['cnor'];
    $ttl    = $_POST['ttl'];
    $roundoff = $_POST['roundoff'];
    $gttl   = $_POST['gttl'];
    $payment_method = $_POST['payment_method'];
    $customer=$_POST['customer'];
    $customeradrs=$_POST['customeradrs'];

    mysqli_query($con,"INSERT INTO salesentry
    (invno, dt, cnor, ttl, roundoff, gttl, payment_method, customer, customeradrs)
    VALUES
    ('$invno','$dt','$cnor','$ttl','$roundoff','$gttl','$payment_method', '$customer', '$customeradrs')");

    saveSalesItems($con, $invno, $dt);

    if($payment_method == "On Credit")
    {
        mysqli_query($con,"INSERT INTO cust_ac
        (code, dt, invno, custid, `add`, `less`, other, tds)
        VALUES
        ('$invno','$dt','$invno','$cnor','$gttl','0','0','0')");
    }

    header("location:salessearch.php");
    exit;
}


/* ================= UPDATE ================= */

if(isset($_POST['upd']) && $_POST['upd']=="Update")
{
    $invno  = $_POST['invno'];
    $dt     = $_POST['dt'];
    $cnor   = $_POST['cnor'];
    $ttl    = $_POST['ttl'];
    $roundoff = $_POST['roundoff'];
    $gttl   = $_POST['gttl'];
    $payment_method = $_POST['payment_method'];
    $customer=$_POST['customer'];
    $customeradrs=$_POST['customeradrs'];

    // Delete old
    mysqli_query($con,"DELETE FROM salesentry WHERE invno='$invno'");
    mysqli_query($con,"DELETE FROM saleschild WHERE code='$invno'");
    mysqli_query($con,"DELETE FROM cust_ac WHERE code='$invno'");
    mysqli_query($con,"DELETE FROM prod_stk WHERE code='$invno'");

    // Insert again
    mysqli_query($con,"INSERT INTO salesentry
    (invno, dt, cnor, ttl, roundoff, gttl, payment_method, customer, customeradrs)
    VALUES
    ('$invno','$dt','$cnor','$ttl','$roundoff','$gttl','$payment_method', '$customer', '$customeradrs')");

    saveSalesItems($con, $invno, $dt);

    if($payment_method == "On Credit")
    {
        mysqli_query($con,"INSERT INTO cust_ac
        (code, dt, invno, custid, `add`, `less`, other, tds)
        VALUES
        ('$invno','$dt','$invno','$cnor','$gttl','0','0','0')");
    }

    header("location:salessearch.php");
    exit;
}
?>