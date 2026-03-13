<?php
include("config.php");

$item = mysqli_real_escape_string($con, $_POST['item']);

/* Get Latest Purchase Details */
$sql1 = "SELECT packing, rate, mrp, batch, discper, exp
         FROM purchild
         WHERE item='$item'
         ORDER BY id DESC
         LIMIT 1";

$res1 = mysqli_query($con, $sql1);
$row1 = mysqli_fetch_assoc($res1);

/* Extract strip qty from packing (example 1x10T) */
$packing = isset($row1['packing']) ? $row1['packing'] : "";
$strip_qty = 1;

if(preg_match('/x(\d+)/', $packing, $match)){
    $strip_qty = $match[1];
}

/* Get Available Stock (TOTAL STOCK) */
$sql2 = "SELECT 
            SUM(`add`) AS total_add,
            SUM(`less`) AS total_less
         FROM prod_stk
         WHERE icode='$item'";

$res2 = mysqli_query($con, $sql2);
$row2 = mysqli_fetch_assoc($res2);

$total_add  = isset($row2['total_add']) ? $row2['total_add'] : 0;
$total_less = isset($row2['total_less']) ? $row2['total_less'] : 0;

$stock = $total_add - $total_less;

/* Get Product Type */
$sql3 = "SELECT ptype 
         FROM prod_stk
         WHERE icode='$item'
         LIMIT 1";

$res3 = mysqli_query($con, $sql3);
$row3 = mysqli_fetch_assoc($res3);

$ptype = isset($row3['ptype']) ? $row3['ptype'] : 'NORMAL';

/* Final Response */
$response = array(
    "packing"  => $packing,
    "rate"     => isset($row1['rate']) ? $row1['rate'] : 0,
    "mrp"      => isset($row1['mrp']) ? $row1['mrp'] : 0,
    "batch"    => isset($row1['batch']) ? $row1['batch'] : "",
    "discper"  => isset($row1['discper']) ? $row1['discper'] : 0,
    "exp"      => isset($row1['exp']) ? $row1['exp'] : "",
    "stock"    => $stock,
    "stripqty" => $strip_qty,
    "ptype"    => $ptype
);

echo json_encode($response);
?>