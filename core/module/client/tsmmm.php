<?php
$dbh = $conn;

$sql = "SHOW TABLE STATUS LIKE 'orders'";
$result = $dbh->query($sql);

if (!$result) {
    echo "Error fetching table status";
    exit;
}

$row = $result->fetch(PDO::FETCH_ASSOC);
$current_auto_increment_value = $row['Auto_increment'];

if($settings["fake_order_service_enabled"] == 2){
    $min_orders = intval($settings["min"]);
    $max_orders = intval($settings["fake_order_max"]);
    if(is_numeric($min_orders) && is_numeric($max_orders)){
        $random_orders = rand($min_orders, $max_orders);
        $next_order_id = $current_auto_increment_value + $random_orders;
        $sql = "ALTER TABLE orders AUTO_INCREMENT = :next_order_id";
        $stmt = $dbh->prepare($sql);
        $stmt->bindParam(':next_order_id', $next_order_id, PDO::PARAM_INT);
        if ($stmt->execute()) {
            echo "AUTO_INCREMENT value updated successfully";
        } else {
            echo "Error updating AUTO_INCREMENT value";
            print_r($stmt->errorInfo()); 
        }

        $dbh = null;
    } else {
        echo "Invalid min or max values in settings";
    }
} else {
    echo "Fake order service is disabled";
}
exit;
?>
