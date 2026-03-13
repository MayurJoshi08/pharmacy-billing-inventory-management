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

if (isset($_GET['delete'])) {
    $code = $_GET['delete'];
    mysqli_query($con, "DELETE FROM crnentry WHERE icno = '$code'");
	mysqli_query($con, "DELETE FROM cust_ac WHERE code = '$icno'");
    header("location: debitsearch.php");
}

if ($_POST['save'] == "Save") {
    $icno = $_POST['icno'];
    $dt = $_POST['dt'];
    $amount = $_POST['amount'];
    $nartion = $_POST['nartion'];
    $pvtnote = $_POST['pvtnote'];
    $cnor = $_POST['cnor'];
     
    $sql = "INSERT INTO crnentry (`icno`, `dt`, `cnor`, `amount`, `pvtnote`, `nartion`) VALUES ('$icno', '$dt', '$cnor', '$amount', '$pvtnote', '$nartion')";
    if (mysqli_query($con, $sql)) {
        mysqli_query($con, "INSERT INTO `cust_ac` (`code`, `dt`, `invno`, `custid`, `add`, `less`, `other`, `tds`) VALUES ('$icno', '$dt', '$icno', '$cnor', '0', '$amount', '0', '0')");
    }
    header("location: creditnotesearch.php");
}

if ($_POST['update'] == "Update") {
    $icno = $_POST['icno'];
    $dt = $_POST['dt'];
    $amount = $_POST['amount'];
    $nartion = $_POST['nartion'];
    $pvtnote = $_POST['pvtnote'];
    $cnor = $_POST['cnor'];

    mysqli_query($con, "DELETE FROM crnentry WHERE icno = '$icno'");
	mysqli_query($con, "DELETE FROM cust_ac WHERE code = '$icno'");
    $sql = "INSERT INTO crnentry (`icno`, `dt`, `cnor`, `amount`, `pvtnote`, `nartion`) VALUES ('$icno', '$dt', '$cnor', '$amount', '$pvtnote', '$nartion')";
    if (mysqli_query($con, $sql)) {
       mysqli_query($con, "INSERT INTO `cust_ac` (`code`, `dt`, `invno`, `custid`, `add`, `less`, `other`, `tds`) VALUES ('$icno', '$dt', '$icno', '$cnor', '0', '$amount', '0', '0')");
    }
    header("location: creditnotesearch.php");
}
?>
