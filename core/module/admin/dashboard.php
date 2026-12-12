<?php
$c_data = $conn->prepare("SELECT SUM(balance) AS balance, SUM(spent) AS spent, count(client_id) AS cnt FROM clients;");
$c_data->execute();
$c_data = $c_data->fetch(PDO::FETCH_ASSOC);
$o_data = $conn->prepare("SELECT count(CASE WHEN order_status = 'pending' THEN 1 END) AS pending, count(CASE WHEN order_status = 'inprogress' THEN 1 END) AS inprogress, count(CASE WHEN order_status = 'completed' THEN 1 END) AS completed, count(CASE WHEN order_status = 'partial' THEN 1 END) AS partial, count(CASE WHEN order_status = 'processing' THEN 1 END) AS processing, count(CASE WHEN order_status = 'canceled' THEN 1 END) AS canceled, count(order_id) AS cnt FROM orders;");
$o_data->execute();
$o_data = $o_data->fetch(PDO::FETCH_ASSOC);



require admin_view('dashboard');
?>