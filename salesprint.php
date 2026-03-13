<?php
//error_reporting(0);
//ini_set('display_errors', 1);
require_once '../admintemplate/vendor3/autoload.php';
ob_start();
error_reporting(0); 
include('config.php');
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if ($_SESSION['dcname']==''){header("Location:login.php");}else{
$username=$_SESSION['dcname'];
$type=$_SESSION['dctype'];
	include('config.php');
}

$icno=$_GET['code'];


$sql = "SELECT `invno`, `dt`, `cnor`, `cnee`, `lrno`, `lrdt`, 
               `ttl`, `roundoff`, `gttl`, `disc`, 
               `otherch`, `tqty`, `loadch`, `payment_method`
        FROM `salesentry`
        WHERE invno = '$icno'";

$result = mysqli_query($con, $sql);

if($result && mysqli_num_rows($result) > 0){

    $row = mysqli_fetch_assoc($result);

    $invno  = $row['invno'];
    $dt     = $row['dt'];
    $date   = date("d-m-Y", strtotime($dt));

    /* GET CUSTOMER DETAILS USING CNOR (CUSTOMER CODE) */

$cncode = $row['cnor'];   // cnor from salesentry = customer code

$csql = "SELECT `code`, `name`, `adrs`, `city`, `pincode`, 
                `state`, `stcode`, `email`, `mobile`, 
                `opnbal`, `cinno`, `gstinno`
         FROM `custmst`
         WHERE code = '$cncode'";

$cresult = mysqli_query($con, $csql);

if($cresult && mysqli_num_rows($cresult) > 0){

    $crow = mysqli_fetch_assoc($cresult);

    $cnor       = $crow['name'];      // customer name
    $cnmobile   = $crow['mobile'];
    $cnadrs     = $crow['adrs'];
    $cncity     = $crow['city'];
    $cnstate    = $crow['state'];
    $cnstcode   = $crow['stcode'];
    $cngstinno  = $crow['gstinno'];

} else {

    $cnor = "Customer Not Found";
    $cnmobile = "";
    $cnadrs = "";
    $cncity = "";
    $cnstate = "";
    $cnstcode = "";
}

    $lrno   = $row['lrno'];
    $lrdt   = $row['lrdt'];

    $customer=$row['customer'];
    $customeradrs=$row['customeradrs'];

    $ttl        = $row['ttl'];
    $roundoff   = $row['roundoff'];
    $gttl       = $row['gttl'];
    $disc       = $row['disc'];
    $otherch    = $row['otherch'];
    $tqty       = $row['tqty'];
    $loadch     = $row['loadch'];
    $payment_method = $row['payment_method'];

} else {
    echo "No Record Found";
}


	$company='Mital Medical & Provision Store';
	$image = 'img/demo.webp';
	$gstin = '';
	$adress = 'Shop No 04, DC-5';
	$mcity= 'Adipur';
	$dlno='Gj 20BHU 117416 / GJ 21BHU 11417';
		$mail = '';

	

 


function getIndianCurrency($number)
{
    $decimal = round($number - ($no = floor($number)), 2) * 100;
    $hundred = null;
    $digits_length = strlen($no);
    $i = 0;
    $str = array();
    $words = array(0 => '', 1 => 'One', 2 => 'Two',
        3 => 'Three', 4 => 'Four', 5 => 'Five', 6 => 'Six',
        7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
        10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve',
        13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',
        16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
        19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',
        40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',
        70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety');
    $digits = array('', 'Hundred','Thousand','Lakh', 'Crore');
    while( $i < $digits_length ) {
        $divider = ($i == 2) ? 10 : 100;
        $number = floor($no % $divider);
        $no = floor($no / $divider);
        $i += $divider == 10 ? 1 : 2;
        if ($number) {
            $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
            $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
            $str [] = ($number < 21) ? $words[$number].' '. $digits[$counter]. $plural.' '.$hundred:$words[floor($number / 10) * 10].' '.$words[$number % 10]. ' '.$digits[$counter].$plural.' '.$hundred;
        } else $str[] = null;
    }
    $Rupees = implode('', array_reverse($str));
    $paise = ($decimal > 0) ? "." . ($words[$decimal / 10] . " " . $words[$decimal % 10]) . ' Paise' : '';
    return ($Rupees ? 'Rs ' . $Rupees . 'Only ' : '') . $paise;
}


//echo numberTowords(500000);
//echo getIndianCurrency(50000);
	?>
<!DOCTYPE HTML>
<html lang="en">
	<style>
  table{
	  
   	  height: 100%;
        width:550px;
        border:1px solid black;
	    border-collapse:collapse;
	 
  }
		
	.vertical-text {
	transform: rotate(270deg);
	transform-origin: left top 0;
}


</style>
	
	<link href="//db.onlinewebfonts.com/c/cd0381aa3322dff4babd137f03829c8c?family=Tahoma" rel="stylesheet" type="text/css"/> 
	<!--<head>
		<!-- Fontfaces CSS
    <link href="css/font-face.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">

	</head>-->
	<head>
    <style>
    /* Page margins are defined using CSS */
    @page {
      margin: 1cm;
      margin-top:2.5cm;
      margin-bottom: 2.5cm;

    /* Header frame starts within margin-top of @page */
      @frame header {
      -pdf-frame-content: headerContent; /* headerContent is the #id of the element */
      top: 1cm;
      margin-left: 2cm;
      margin-right:2cm;
      height:1cm;
      }

    /* Footer frame starts outside margin-bottom of @page */
      @frame footer {
        -pdf-frame-content: footerContent;
        bottom: 2cm;
        margin-left: 1cm;
        margin-right: 1cm;
        height: 1cm;
      }
    }
    </style>
    </head>
<body>

<?php for($i=0;$i<1;$i++){ 
if($i==0){$label='Original';}
?>

<!-- ================= HEADER ================= -->
<table style="width:676px;border:1.5px solid #000;border-collapse:collapse;margin-top:0px;">


<tr>
<td colspan="2" style="width:676px;border:1px solid #000;padding:0px;">

    <table style="width:676px;border-collapse:collapse;">
        <tr>
            <td style="width:338px;font-weight:bold;font-size:13px;padding:5px;text-align:left;">
                TAX INVOICE
            </td>

            <td style="width:338px;font-weight:bold;font-size:13px;padding:5px;text-align:right;">
                <?php echo $label; ?>
            </td>
        </tr>
    </table>

</td>
</tr>


<tr>

<td style="width:338px;border:1px solid #000;padding:5px;vertical-align:top;">
<b>Invoice No :</b> <?php echo $icno; ?>
</td>

<td style="width:338px;border:1px solid #000;padding:5px;vertical-align:top;">
<b>Date :</b> <?php echo $date; ?>
</td>

</tr>


<tr>


<td style="width:338px;border:1px solid #000;padding:5px;vertical-align:top;">
<b style="font-size: 15px;"><?php echo $company; ?></b><br><br>
<b>Address :</b> <?php echo $adress; ?><br>
<b>City :</b> <?php echo $mcity; ?><br>
<b>Dl No :</b> <?php echo $dlno; ?><br>

</td>

<td style="width:338px;border:1px solid #000;padding:5px;vertical-align:top;">
<b>BILLING TO:</b><br><br>

<?php if($customer != '') { ?>

<b>M/s :</b> <?php echo $customer; ?><br>
<b>Address :</b> <?php echo $customeradrs; ?><br>

<?php } else { ?>

<b>M/s :</b> <?php echo $cnor; ?><br>
<b>Mobile :</b> <?php echo $cnmobile; ?><br>
<b>Address :</b> <?php echo $cnadrs; ?><br>
<b>City :</b> <?php echo $cncity; ?><br>
<b>State :</b> <?php echo $cnstate; ?>
<b>Code :</b> <?php echo $cnstcode; ?>

<?php } ?>

</td>


</tr>




</table>





<!-- ================= ITEMS TABLE ================= -->
<table style="width:650px;border-collapse:collapse;margin-top:5px;">

<tr style="background:#b7d7e8;font-weight:bold;text-align:center;">
<td style="width:20px;border:1px solid #000;">Sr</td>
<td style="width:200px;border:1px solid #000;">Item</td>
<td style="width:80px;border:1px solid #000;">PKG</td>
<td style="width:100px;border:1px solid #000;">Qty</td>
<td style="width:130px;border:1px solid #000;">Rate</td>
<td style="width:150px;border:1px solid #000;">Amount</td>
</tr>

<?php
$srno = 0;
$totalamt = 0;

$childsql = "SELECT * FROM saleschild WHERE code='$invno'";
$childresult = mysqli_query($con, $childsql);

while($row = mysqli_fetch_assoc($childresult)){

    $itemname  = trim($row['item']);
    $strip     = (int)$row['strip'];
    $loose     = (int)$row['loose'];
    $total_qty = (float)$row['total_qty'];   // for non-tab items

    // Get ptype
    $ptype = '';
    $ptype_query = mysqli_query($con,
        "SELECT ptype FROM purchild WHERE item='$itemname' LIMIT 1");

    if($ptype_row = mysqli_fetch_assoc($ptype_query)){
        $ptype = strtoupper(trim($ptype_row['ptype']));
    }

    // 🔹 Default display
    $qty_display = number_format($total_qty,2);

    // 🔹 If Tablet
    if($ptype == 'TAB'){

        if($strip > 0 && $loose > 0){
            $qty_display = $strip . " Strip " . $loose . " Loose";
        }
        elseif($strip > 0){
            $qty_display = $strip . " Strip";
        }
        elseif($loose > 0){
            $qty_display = $loose . " Loose";
        }
        else{
            $qty_display = "0";
        }
    }

?>

<tr>
<td style="border:1px solid;text-align:center;">
<?php echo ++$srno; ?>
</td>

<td style="border:1px solid;">
<?php
echo $row['item']."<br>";
if(!empty($row['batch'])) echo "Batch: ".$row['batch']."<br>";
if(!empty($row['exp'])) echo "Exp: ".$row['exp']."<br>";
?>
</td>

<td style="border:1px solid;text-align:center;">
<?php echo $row['packing']; ?>
</td>

<td style="border:1px solid;text-align:center;">
<?php echo $qty_display; ?>
</td>

<td style="border:1px solid;text-align:center;">
<?php echo number_format($row['mrp'],2); ?>
</td>

<td style="border:1px solid;text-align:right;">
<?php echo number_format($row['amt'],2); ?>
</td>

</tr>

<?php
$totalamt += $row['amt'];
}
?>

<!-- TOTAL ROW -->
<tr nobr="true">
<td colspan="3" style="border:1px solid;text-align:right;" ></td>
<td colspan="2" style="border:1px solid;text-align:right;">
<b>Total Amount :</b>
</td>

<td style="border:1px solid;text-align:right;">
<b><?php echo number_format($totalamt,2); ?></b>
</td>
</tr>

<!-- Round OFF ROW -->
<tr nobr="true">
<td colspan="3" style="border:1px solid;text-align:right;" ></td>
<td colspan="2" style="border:1px solid;text-align:right;">
<b>Round Off :</b>
</td>

<td style="border:1px solid;text-align:right;">
<b><?php echo number_format($roundoff,2); ?></b>
</td>
</tr>

<!-- TOTAL ROW -->
<tr nobr="true">
<td colspan="3" style="border:1px solid;text-align:right;" ></td>
<td colspan="2" style="border:1px solid;text-align:right;">
<b>Paybel Amount :</b>
</td>

<td style="border:1px solid;text-align:right;">
<b><?php echo number_format($gttl,2); ?></b>
</td>
</tr>

</table>	


<!-- ================= FOOTER ================= -->
<table style="width:650px;border-collapse:collapse;margin-top:5px;">

<tr nobr="true">

<td style="width:338px;border:1px solid #000;padding:5px;vertical-align:top;">
<b>Company Bank Details :</b><br><br>
Bank Name : HDFC Bank<br>
A/C No : 50200086637981<br>
IFSC : HDFC0007494
</td>

<td style="width:338px;border:1px solid #000;padding:5px;text-align:right;vertical-align:top;">
For <?php echo $company; ?><br><br><br><br>
Authorized Signatory
</td>

</tr>

</table>

<?php } ?>

</body>
	
</html>

		<?php 

use Spipu\Html2Pdf\Html2Pdf;
use Spipu\Html2Pdf\Exception\Html2PdfException;
use Spipu\Html2Pdf\Exception\ExceptionFormatter;


    $content = ob_get_clean();
//for($i=1; $i>=4; $i++){
	try {
    $html2pdf = new Html2Pdf('L', 'A5', 'fr',10,10,10,10);
    $html2pdf->setDefaultFont('Arial');
    $html2pdf->writeHTML($content);
		//
	
    $html2pdf->output("Invoice.pdf");
		//
	//header('location:lrentry.php');
} catch (Html2PdfException $e) {
    $html2pdf->clean();

    $formatter = new ExceptionFormatter($e);
    echo $formatter->getHtmlMessage();
		exit;
}
//}
?>
