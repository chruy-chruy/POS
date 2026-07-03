<?php
include '../db_conn.php';

$year = isset($_GET['year']) ? $_GET['year'] : date("Y");

$squery = mysqli_query($conn, "
    SELECT 
        MONTH(created_at) as month, 
        SUM(total) as total 
    FROM sale_transaction 
    WHERE YEAR(created_at) = '$year'
    GROUP BY MONTH(created_at)
    ORDER BY MONTH(created_at)
");

$result = [];

while ($row = mysqli_fetch_assoc($squery)) {
    $result[] = [
        'month' => (int)$row['month'],
        'total' => (float)$row['total']
    ];
}

echo json_encode($result);
?>