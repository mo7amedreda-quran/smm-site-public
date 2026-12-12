<?php
use PHPMailer\PHPMailer\PHPMailer;

$mail = new PHPMailer;

function takeAction($conn,$id,$action){
    if( $action == "block" ){
        $delete = $conn->prepare("DELETE FROM client_report WHERE client_id=:id ");
        $delete->execute(array("id"=>$id));
        $update = $conn->prepare("UPDATE clients SET client_type=1 WHERE client_id=:id ");
        $update->execute(array("id"=>$id));
    }
    elseif( $action == "block-remove" ){
        $delete = $conn->prepare("DELETE FROM client_report WHERE client_id=:id ");
        $delete->execute(array("id"=>$id));
        $delete = $conn->prepare("DELETE FROM orders WHERE client_id=:id and order_status='pending' ");
        $delete->execute(array("id"=>$id));
        $update = $conn->prepare("UPDATE clients SET client_type=1 WHERE client_id=:id ");
        $update->execute(array("id"=>$id));
    }
    elseif( $action == "remove" ){
        $delete = $conn->prepare("DELETE FROM client_report WHERE client_id=:id ");
        $delete->execute(array("id"=>$id));
        $delete = $conn->prepare("DELETE FROM orders WHERE client_id=:id and order_status='pending' ");
        $delete->execute(array("id"=>$id));
    }
}


$settings = $conn->prepare('SELECT * FROM settings WHERE id=:id');
$settings->execute(array('id'=>1));
$settings = $settings->fetch(PDO::FETCH_ASSOC);
if($settings["spam_activity"] == 2){
    // استعلام لجلب عناوين IP التي أرسلت أكثر من 100 طلب في آخر 5 دقائق
    $stmt = $conn->query("
        SELECT c.username, c.client_id, cr.report_ip, COUNT(*) AS request_count, MAX(cr.report_date) AS last_request, c.first_name
        FROM client_report cr
        JOIN clients c ON cr.client_id = c.client_id
        WHERE cr.action LIKE '%new order%'
        AND cr.report_date >= NOW() - INTERVAL 1 MINUTE
        GROUP BY cr.report_ip, c.first_name
        HAVING request_count > 20
        ORDER BY request_count DESC
    ");
    
    // عرض النتائج
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
 
    if ($results) {
        $users = "";
        foreach ($results as $row) {
            echo "Client ID: ".$row['client_id'].", IP Address: " . $row['report_ip'] . " - Requests: " . $row['request_count'] . " - Last Request: " . $row['last_request'] . "</br>";
            takeAction($conn,$row['client_id'],$settings["spam_activity_action"]);
            $users .= $row["username"] . "\n";
        }
        if( $settings["alert_type"] == 3 ):   $sendmail = 1; $sendsms  = 1; elseif( $settings["alert_type"] == 2 ): $sendmail = 1; $sendsms=0; elseif( $settings["alert_type"] == 2 ): $sendmail=0; $sendsms  = 1; endif;
        if( $sendsms ):
          SMSUser($settings["admin_telephone"],"Spam Activity Take Action [".$settings["spam_activity_action"]."] To: \n".$users);
        endif;
        if( $sendmail ):
          sendMail(["subject"=>"Spam Activity.","body"=>"Spam Activity Take Action [".$settings["spam_activity_action"]."] To: \n".$users,"mail"=>$settings["admin_mail"]]);
        endif;
    } else {
        echo "No spam activity detected.</br>";
    }
}else{
    echo "spam_activity disabled </br>";
}


?>