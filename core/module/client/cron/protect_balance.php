<?php

$settings = $conn->prepare('SELECT * FROM settings WHERE id=:id');
$settings->execute(array('id'=>1));
$settings = $settings->fetch(PDO::FETCH_ASSOC);
if($settings["protect_balance"] == 2){

    $stmt = $conn->query("
        SELECT u.client_id, u.username, u.balance,
       (u.balance - (COALESCE(SUM(p.payment_amount),0) - COALESCE(SUM(o.order_charge),0))) AS suspicious_diff
FROM clients u
LEFT JOIN payments p ON p.client_id = u.client_id AND p.payment_status = 3
LEFT JOIN orders o   ON o.client_id = u.client_id
WHERE u.balance > 0 AND u.access IS NULL AND u.client_type = 2
GROUP BY u.client_id, u.username, u.balance
HAVING (u.balance) > (COALESCE(SUM(p.payment_amount),0) - COALESCE(SUM(o.order_charge),0) + 3);
    ");
    
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
 
    if ($results) {
        $users = "";
        foreach ($results as $row) {
            echo "username: " . $row['username'] . " -> Suspend , increase amount : " . $row["suspicious_diff"] . "$</br>";
            //suspend
            $suspend = $conn->prepare("UPDATE clients SET client_type=1 WHERE client_id=:id ");
            $suspend->execute(array("id"=>$row['client_id']));
            $users .= $row["username"] . " : " . $row["suspicious_diff"] . "$\n";
        }
        if( $settings["alert_type"] == 3 ):   $sendmail = 1; $sendsms  = 1; elseif( $settings["alert_type"] == 2 ): $sendmail = 1; $sendsms=0; elseif( $settings["alert_type"] == 2 ): $sendmail=0; $sendsms  = 1; endif;
        if( $sendsms ):
          SMSUser($settings["admin_telephone"],"Protect Balance : Account Suspend To: \n".$users);
        endif;
        if( $sendmail ):
          sendMail(["subject"=>"Protect Balance.","body"=>"Protect Balance : Account Suspend To: \n".$users,"mail"=>$settings["admin_mail"]]);
        endif;
    } else {
        echo "No Balance Cheat detected.</br>";
    }
}else{
    echo "protect_balance disabled </br>";
}


?>