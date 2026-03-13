<?php
include("config.php");

$sql = "
SELECT icode,
SUM(`add`) - SUM(`less`) AS stock
FROM prod_stk
GROUP BY icode
HAVING stock > 0
ORDER BY icode ASC
";

$result = mysqli_query($con, $sql);

$response = array();

while($row = mysqli_fetch_assoc($result)){
    $response[] = array(
        "code" => $row['icode'],   // value for option
        "item" => $row['icode']    // text for option
    );
}

echo json_encode($response);
?>