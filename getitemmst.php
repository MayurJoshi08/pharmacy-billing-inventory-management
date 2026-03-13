<?php
include("config.php");

$qry = "SELECT DISTINCT item FROM purchild ORDER BY item ASC";
$data = mysqli_query($con, $qry);

$response = array();

while($row = mysqli_fetch_array($data)){
    $response[] = array(
        "item" => $row['item']
    );
}

echo json_encode($response);
?>