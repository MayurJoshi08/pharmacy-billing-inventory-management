<?php
// error_reporting(0); 
include('config.php');
session_start(); 
if ($_SESSION['dcname'] == '') {
    header("Location: login.php");
} else {
    $username = $_SESSION['dcname'];
    $type = $_SESSION['dctype'];
}
if(isset($_GET['delete'])){
		 
			$code = $_GET['delete'];
			mysqli_query($con,"Delete from payment where code = '$code'") ;
			mysqli_query($con,"Delete from sup_ac where code='$code'");
				header("location: paymentsearch.php");
}

if($_POST['save']=="Save")
{
    $code   = $_POST['code'];
    $dt     = $_POST['dt'];
    $supnm  = $_POST['supnm'];
    $paidamt= (float)$_POST['paidamt'];
    $tds    = (float)$_POST['tds'];
    $disc   = (float)$_POST['disc'];
    $mode   = $_POST['mode'];
    $bank   = $_POST['bank'];
    $chqno  = $_POST['chqno'];
    $ainv   = $_POST['invno'];   // IMPORTANT (array)

    if(!empty($ainv))
    {
        mysqli_begin_transaction($con);

        try {

            // Insert main payment
            mysqli_query($con,"INSERT INTO payment
            (`code`,`dt`,`supnm`,`paidamt`,`tds`,`disc`,`mode`,`bank`,`chqno`,`ainv`)
            VALUES
            ('$code','$dt','$supnm','$paidamt','$tds','$disc','$mode','$bank','$chqno','".implode(',',$ainv)."')");

            $remaining = $paidamt;

            foreach($ainv as $inv)
            {
                // Get invoice balance
                $qry = mysqli_query($con,"
                    SELECT 
                    IFNULL(SUM(`add`+`other`),0) as total_add,
                    IFNULL(SUM(`less`+`tds`),0) as total_less
                    FROM sup_ac
                    WHERE supid='$supnm' AND invno='$inv'
                ");

                $r = mysqli_fetch_assoc($qry);
                $balance = $r['total_add'] - $r['total_less'];

                if($balance <= 0) continue;

                $pay_now = min($remaining, $balance);

                mysqli_query($con,"INSERT INTO sup_ac
                (`code`,`dt`,`invno`,`supid`,`add`,`less`,`other`,`tds`)
                VALUES
                ('$code','$dt','$inv','$supnm','0','$pay_now','$disc','$tds')");

                $remaining -= $pay_now;

                if($remaining <= 0) break;
            }

            mysqli_commit($con);

        } catch(Exception $e) {
            mysqli_rollback($con);
        }
    }

    header("location:payment.php");
}
if($_POST['update']=="Update")
{
    $code = $_POST['code'];

    mysqli_query($con,"DELETE FROM payment WHERE code='$code'");
    mysqli_query($con,"DELETE FROM sup_ac WHERE code='$code'");

    $_POST['save']="Save";
    include(__FILE__);
}

					?>
