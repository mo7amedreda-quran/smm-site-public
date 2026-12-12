<?php

  if( $user["access"]["logs"] != 1  ):
    header("Location:".site_url("admin"));
    exit();
  endif;


if( route(2) && is_numeric(route(2)) ):
  $page = route(2);
else:
  $page = 1;
endif;
/*
if( $_GET["search_type"] == "username" && $_GET["search"] ):
  $search_where = $_GET["search_type"];
  $search_word  = urldecode($_GET["search"]);
  $clients      = $conn->prepare("SELECT client_id FROM clients WHERE username LIKE '%".$search_word."%' ");
  $clients     -> execute(array());
  $clients      = $clients->fetchAll(PDO::FETCH_ASSOC);
  $id=  "("; foreach ($clients as $client) { $id.=$client["client_id"].","; } if( substr($id,-1) == "," ):  $id = substr($id,0,-1); endif; $id.=")";
  $search       = " client_report.client_id IN ".$id;
  $count        = $conn->prepare("SELECT * FROM client_report INNER JOIN clients ON clients.client_id=client_report.client_id WHERE {$search} ");
  $count        -> execute(array());
  $count        = $count->rowCount();
  $search       = "WHERE {$search} ";
  $search_link  = "?search=".$search_word."&search_type=".$search_where;
elseif( $_GET["search_type"] == "action" && $_GET["search"] ):
  $search_where = $_GET["search_type"];
  
  $search_word  = urldecode($_GET["search"]);
  $count        = $conn->prepare("SELECT * FROM client_report INNER JOIN clients ON clients.client_id=client_report.client_id WHERE client_report.action LIKE '%".$search_word."%' ");
  $count        -> execute(array());
  $count        = $count->rowCount();
  $search       = "WHERE client_report.action LIKE '%".$search_word."%' ";
  $search_link  = "?search=".$search_word."&search_type=".$search_where;
else:
  $count          = $conn->prepare("SELECT * FROM client_report INNER JOIN clients ON clients.client_id=client_report.client_id ");
  $count        ->execute(array());
  $count          = $count->rowCount();
  $search         = "";
endif;

  $to             = 50;
  $pageCount      = ceil($count/$to); if( $page > $pageCount ): $page = 1; endif;
  $where          = ($page*$to)-$to;
  $paginationArr  = ["count"=>$pageCount,"current"=>$page,"next"=>$page+1,"previous"=>$page-1];
  $spam_activity = $conn->prepare("SELECT * FROM client_report INNER JOIN clients ON clients.client_id=client_report.client_id $search ORDER BY client_report.id DESC LIMIT $where,$to ");
  $spam_activity->execute(array());
  $spam_activity = $spam_activity->fetchAll(PDO::FETCH_ASSOC);
*/
  if( route(2) == "multi-action" ):
    $spam_activity     = $_POST["log"];
    $action   = $_POST["bulkStatus"];
    foreach ($spam_activity as $id => $value):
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
    endforeach;
    header("Location:".site_url("admin/spam_activity"));
  endif;



try {
    // استعلام لجلب عناوين IP التي أرسلت أكثر من 100 طلب في آخر 5 دقائق
    $stmt = $conn->query("
        SELECT c.username, c.client_id, cr.report_ip, COUNT(*) AS request_count, MAX(cr.report_date) AS last_request, c.first_name
        FROM client_report cr
        JOIN clients c ON cr.client_id = c.client_id
        WHERE cr.action LIKE '%new order%'
        AND cr.report_date >= NOW() - INTERVAL 5 MINUTE
        GROUP BY cr.report_ip, c.first_name
        HAVING request_count > 10
        ORDER BY request_count DESC
    ");
    
    // عرض النتائج
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
 /*   
    if ($results) {
        foreach ($results as $row) {
            echo "Client ID: ".$row['client_id'].", IP Address: " . $row['report_ip'] . " - Requests: " . $row['request_count'] . " - Last Request: " . $row['last_request'];
        }
    } else {
        echo "No spam activity detected.";
    }
 */
 require admin_view('spam_activity');
}
catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}


