<?php
include('config.php');

if(isset($_POST['supid'])){

    $supid = mysqli_real_escape_string($con,$_POST['supid']);

    $query = "
        SELECT invno,
        SUM(`add` + `other`) as total_add,
        SUM(`less` + `tds`) as total_less
        FROM sup_ac
        WHERE supid='$supid'
        GROUP BY invno
        HAVING (total_add - total_less) > 0
    ";

    $result = mysqli_query($con,$query);

    while($row=mysqli_fetch_assoc($result)){

        $balance = $row['total_add'] - $row['total_less'];

        echo '<option value="'.$row['invno'].'" data-balance="'.$balance.'">'
            .$row['invno'].' ('.number_format($balance,2).')</option>';
    }
}
?>