<?php
include('config.php');

if(isset($_POST['supid'])){

    $supid = mysqli_real_escape_string($con, $_POST['supid']);

    $query = "
        SELECT 
            IFNULL(SUM(`add`),0) as total_add,
            IFNULL(SUM(`less`),0) as total_less
        FROM sup_ac
        WHERE supid='$supid'
    ";

    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);

    $balance = $row['total_add'] - $row['total_less'];

    echo number_format($balance,2);
}
?>