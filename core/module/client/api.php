<?php
use PHPMailer\PHPMailer\PHPMailer;

$mail = new PHPMailer;
 
if( route(1) == "v2" ):
    
header('Content-Type: application/json');

  function servicePackage($type){
    switch ($type) {
      case 1:
        $service_type = "Default";
      break;
      case 2:
        $service_type = "Package";
      break;
      case 3:
        $service_type = "Custom Comments";
      break;
      case 4:
        $service_type = "Custom Comments Package";
      break;
      default:
        $service_type = "Subscriptions";
      break;
    }
    return $service_type;
  }
  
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

  if( (empty($_POST) || !$_POST) && $_GET ):
      $_POST = $_GET; 
      $_POST["link"] = urldecode($_POST["link"]);
  endif; 

  $action           = htmlspecialchars($_POST["action"]);
  $key              = htmlspecialchars($_POST["key"]);
  $orderid          = htmlspecialchars($_POST["order"]);
  $refillid          = htmlspecialchars($_POST["refill"]);
  $serviceid        = htmlspecialchars($_POST["service"]);
  $quantity         = htmlspecialchars($_POST["quantity"]);
  $link             = htmlspecialchars($_POST["link"]);
  $username         = htmlspecialchars($_POST["username"]);
  $posts            = htmlspecialchars($_POST["posts"]);
  $delay            = htmlspecialchars($_POST["delay"]);
  $otoMin           = htmlspecialchars($_POST["min"]);
  $otoMax           = htmlspecialchars($_POST["max"]);
  $comments         = htmlspecialchars($_POST["comments"]);
  $runs             = htmlspecialchars($_POST["runs"]);
  $interval         = htmlspecialchars($_POST["interval"]);
  $expiry           = date("Y.m.d", strtotime($_POST["expiry"]));
  $subscriptions    = 0;


  $client = $conn->prepare("SELECT * FROM clients WHERE apikey=:key ");
  $client->execute(array("key"=>$key));
  $clientDetail = $client->fetch(PDO::FETCH_ASSOC);

  if ( empty( $action ) || empty( $key ) ):
    $output    = array('error'=>'Incorrect request');
  elseif ( !$client->rowCount() ):
    $output    = array('error'=>'API key wrong ','status'=>"102");
  elseif ( $clientDetail["client_type"] == 1 ):
    $output    = array('error'=>'User Passive ','status'=>"103");
  else:
    ## actionlar başla ##
      if( $action == "balance" ):
        $output    = array('balance'=>$clientDetail["balance"],'currency'=>abcus("id",$settings["site_currency"],"name"));
      elseif( $action == "status" ):
        $order        = $conn->prepare("SELECT * FROM orders WHERE order_id=:id && client_id=:client ");
        $order        -> execute(array("client"=>$clientDetail["client_id"],"id"=>$orderid ));
        $orderDetail  = $order->fetch(PDO::FETCH_ASSOC);
        if( $order->rowCount() ):
          if( $orderDetail["subscriptions_type"] == 2 ):
            $output    = array('status'=>ucwords($orderDetail["subscriptions_status"]),"posts"=>$orderDetail["subscriptions_posts"]);
          elseif( $orderDetail["dripfeed"] != 1 ):
            $output    = array('status'=>ucwords($orderDetail["subscriptions_status"]),"runs"=>$orderDetail["dripfeed_runs"]);
          else:
            $output    = array('charge'=>$orderDetail["order_charge"],"start_count"=>$orderDetail["order_start"],'status'=>ucfirst($orderDetail["order_status"]),"remains"=>$orderDetail["order_remains"],"currency"=>abcus("id",$settings["site_currency"],"name"));

          endif;
        else:
          $output    = array('error'=>'Order not found. ','status'=>"104");
        endif;
      elseif( $action == "refill_status" ):
        $order        = $conn->prepare("SELECT * FROM refill_status WHERE id=:id && client_id=:client ");
        $order        -> execute(array("client"=>$clientDetail["client_id"],"id"=>$refillid ));
        $orderDetail  = $order->fetch(PDO::FETCH_ASSOC);
        if( $order->rowCount() ):
            $output    = array( 'status'=>ucfirst($orderDetail["refill_status"]));
        else:
          $output    = array('error'=>'Order not found. ','status'=>"104");
        endif;
      elseif( $action == "refill" ):
        $order  = $conn->prepare("SELECT * FROM orders WHERE order_id=:id ");
        $order ->execute(array("id"=>$o_id));
        $order0  = $order->fetch(PDO::FETCH_ASSOC);
        $order0 = json_decode(json_encode($order0),true);
        $order  = $conn->prepare("SELECT * FROM orders INNER JOIN services ON services.service_id = orders.service_id INNER JOIN service_api ON services.service_api = service_api.id WHERE orders.order_id=:id ");
        $order ->execute(array("id"=>$o_id));
        $order  = $order->fetch(PDO::FETCH_ASSOC);
        $order = json_decode(json_encode($order),true);
        $order = array_merge($order,$order0);
        $services  = $conn->prepare("SELECT * FROM services WHERE service_id=:id ");
        $services ->execute(array("id"=>$order["service_id"]));
        $services  = $services->fetch(PDO::FETCH_ASSOC);
        $services = json_decode(json_encode($services),true);
        $order_create = strtotime($order["order_create"]);
        $refill_time = $services["refill_time"];
        $refill_placed_time = date("Y-m-d H:i:s");
        $refill_create = strtotime($refill_placed_time);
        $refill_end_time = strtotime($refill_placed_time) + 86400;
        $refill_end_time = date("Y-m-d H:i:s" , $refill_end_time);
        $diffInSeconds = abs($refill_create - $order_create);
        $days = $diffInSeconds / (60 * 60 * 24);
        $refill_order  = $conn->prepare("SELECT * FROM refill_status WHERE order_id=:order_id and client_id=:client_id and refill_status != 'Completed'");
        $refill_order->execute(array("client_id"=>$order["client_id"] , "order_id"=>$order["order_id"] ));
        $refill_order  = $refill_order->rowCount();
        if($refill_order){
            $output    = array('error'=>'Refill Rejected , There is an Refill in progress.  . ','status'=>"104");
            print_r(json_encode($output));
            die;
        }
        if($refill_time > 0 and $days > $refill_time){
            $output    = array('error'=>'Refill Rejected , Warranty period has expired . ','status'=>"104");
            print_r(json_encode($output));
            die;
        }
        if($services["service_api"] > 0){
            $smmapi   = new SMMApi();
            $get_refill = @$smmapi->action(array('key' => $order["api_key"],'action' =>'refill','order'=>$order["api_orderid"]),$order["api_url"]);
            $refill_id = @$get_refill->refill;
            $refill_placed_status = @$get_refill->status;
            $refill_error = @$get_refill->error;
        }else{
            $get_refill = true;
            $refill_id = 0;
            $refill_error = false;
            $refill_placed_status = "";
        }
        if($get_refill and !$refill_error){
            $update = $conn -> prepare("UPDATE orders SET last_check=:last_check WHERE order_id=:order_id");
            $update -> execute(array("order_id"=>$order["order_id"] , "last_check"=>$refill_placed_time));
            if(empty($refill_id)){
                $refill_id = "0";
            }
            $insert = $conn->prepare("INSERT INTO refill_status SET client_id=:client_id , order_id=:order_id , refill_apiid=:refill_apiid ,order_apiid=:order_apiid , refill_response=:refill_response , creation_date=:creation_date , ending_date=:ending_date ,  order_url=:order_url , service_name=:service_name ");
            $insert ->execute(array("client_id"=>$order["client_id"] , "order_id"=>$order["order_id"] , "refill_apiid"=> $refill_id , "order_apiid"=>$order["api_orderid"] , "refill_response"=>"Success" , "creation_date"=>$refill_placed_time , "ending_date" => $refill_end_time , "order_url"=>$order["order_url"] , "service_name"=>$order["service_name"]));
            if($insert){
                 $new_refill_id = $conn->insert_id;
                 $output    = array('refill'=>$new_refill_id);
                 if($services["service_api"] == 0){
                     if( $settings["alert_type"] == 3 ):   $sendmail = 1; $sendsms  = 1; elseif( $settings["alert_type"] == 2 ): $sendmail = 1; $sendsms=0; elseif( $settings["alert_type"] == 2 ): $sendmail=0; $sendsms  = 1; endif;
                     if( $sendsms ):
                         SMSUser($settings["admin_telephone"],"Manual Refill Order Id [".$order["order_id"]."] Refill Id [".$new_refill_id."]");
                     endif;
                     if( $sendmail ):
                         sendMail(["subject"=>"Manual Refill Order","body"=>"Manual Refill Order Id [".$order["order_id"]."] Refill Id [".$new_refill_id."]","mail"=>$settings["admin_mail"]]);
                     endif;
                 }
            }else{
                 $output    = array('error'=>'Order Refill Faild. ','status'=>"104");
            }
        }else{
            $output    = array('error'=>'Order Refill Rejected. ','status'=>"104");
        }
      
      elseif( $action == "services" ):
        $servicesRows = $conn->prepare("SELECT *, services.name_lang as name_lang FROM services INNER JOIN categories ON categories.category_id=services.category_id WHERE categories.category_type=:type2 && services.service_type=:type  ORDER BY categories.category_line,services.service_line ASC ");
        $servicesRows->execute(array("type"=>2,"type2"=>2));
        $servicesRows = $servicesRows->fetchAll(PDO::FETCH_ASSOC);

        $services = [];
          foreach ( $servicesRows as $serviceRow ) {
            $search = $conn->prepare("SELECT * FROM clients_service WHERE service_id=:service && client_id=:c_id ");
            $search->execute(array("service"=>$serviceRow["service_id"],"c_id"=>$clientDetail["client_id"]));
            $search2 = $conn->prepare("SELECT * FROM clients_category WHERE category_id=:category && client_id=:c_id ");
            $search2->execute(array("category"=>$serviceRow["category_id"],"c_id"=>$clientDetail["client_id"]));
            if( ( $serviceRow["service_secret"] == 2 || $search->rowCount() ) && ( $serviceRow["category_secret"] == 2 || $search2->rowCount() ) ):
                
                
                 $multiName   =  json_decode($serviceRow["name_lang"],true);
                $multiDesc   =  json_decode($serviceRow["description_lang"],true);
         
             $language   = $conn->prepare("SELECT * FROM languages WHERE default_language=:default");
        $language->execute(array("default"=>1));
        $language   = $language->fetch(PDO::FETCH_ASSOC);
        $default_lang =  $language_code['language_code'] ?? "ar";
         
             $name = $multiName[$default_lang];
            $desc = $multiDesc[$default_lang]; 
            
              if($serviceRow["refill_type"] == 2){$s_refill=true;}else{$s_refill=false;}
              if($serviceRow["cancel_type"] == 2){$s_cancel=true;}else{$s_cancel=false;}
            
              $s["rate"]    = client_price($serviceRow["service_id"],$clientDetail["client_id"]);
              $s['service'] = $serviceRow["service_id"];
              $s['category']= $serviceRow["category_name"];
              $s['name']    = $name ?? $serviceRow["service_name"];
              $s['desc']    = $desc ?? $serviceRow["service_description"];
              $s['type']    = servicePackage($serviceRow["service_package"]);
              $s['min']     = $serviceRow["service_min"];
              $s['max']     = $serviceRow["service_max"];
              $s['refill']     = $s_refill;
              $s['cancel']   = $s_cancel;
                array_push($services,$s);
            endif;
          }
          $output  = $services;
      elseif( $action == "add" ):
        $clientBalance = $clientDetail["balance"];
        $serviceDetail = $conn->prepare("SELECT * FROM services INNER JOIN categories ON categories.category_id=services.category_id LEFT JOIN service_api ON service_api.id=services.service_api WHERE services.service_id=:id ");
        $serviceDetail->execute(array("id"=>$serviceid));
        $serviceDetail = $serviceDetail->fetch(PDO::FETCH_ASSOC);

        $search = $conn->prepare("SELECT * FROM clients_service WHERE service_id=:service && client_id=:c_id ");
        $search->execute(array("service"=>$serviceid,"c_id"=>$clientDetail["client_id"]));
        $search2 = $conn->prepare("SELECT * FROM clients_category WHERE category_id=:category && client_id=:c_id ");
        $search2->execute(array("category"=>$serviceDetail["category_id"],"c_id"=>$clientDetail["client_id"]));

        $link = $_POST["link"];
        
        if (strpos($link, 'instagram.com') !== false) {
            $link = explode('?igsh=', $link)[0];
        }
            
        if( ( $serviceDetail["service_secret"] == 2 || $search->rowCount() ) && $serviceDetail["category_type"] == 2 && $serviceDetail["service_type"] == 2 && ( $serviceDetail["category_secret"] == 2 || $search2->rowCount() ) ):
          ## sipariş geç ##
          
             if( $serviceDetail["service_package"] == 2 ):
              $price = client_price($serviceDetail["service_id"],$clientDetail["client_id"]);
              $serviceDetail["service_min"] = 1;
              $serviceDetail["service_max"] = 1;
              $quantity = 1;
             elseif( $serviceDetail["service_package"] == 3 || $serviceDetail["service_package"] == 4 ):
              $comments = str_replace("\\n","\n",$comments);
              $quantity = count(explode("\n",$comments));// count custom comments
              $price    = client_price($serviceDetail["service_id"],$clientDetail["client_id"])/1000*$quantity;
              $extras   = json_encode(["comments"=>$comments]);
              $subscriptions_status = "active";
              $subscriptions = 1; 
            else:
              $price  = client_price($serviceDetail["service_id"],$clientDetail["client_id"])/1000*$quantity;
            endif;
      
          if( $runs && $interval  ):
            $dripfeed  = 2; $totalcharges  = $price*$runs; $totalquantity = $quantity*$runs; $price = $price*$runs;
          else:
            $dripfeed  = 1; $totalcharges  = ""; $totalquantity = "";
          endif;
          
          $price = abs($price);
          $repeat = $conn->prepare("SELECT * FROM orders WHERE service_id=:service AND client_id=:c_id AND order_url=:url AND order_status IN ('pending', 'processing', 'inprogress')");
          $repeat->execute(array(
            "service" => $serviceDetail["service_id"],
            "c_id" => $clientDetail["client_id"], 
            "url" => $link
          ));
          $repeat_rows = $repeat->rowCount();
          
          $sql = "
            SELECT *
            FROM orders
            WHERE client_id = :c_id
            AND LEFT(order_url, LENGTH(order_url) - 6) = LEFT(:link, LENGTH(:link) - 6)
            AND order_create >= NOW() - INTERVAL 1 MINUTE
            AND order_status IN ('pending', 'processing', 'inprogress')
            ORDER BY order_id DESC
            LIMIT 10
          ";
          $spam_orders = $conn->prepare($sql);
          $spam_orders->execute(array(
            "c_id" => $clientDetail["client_id"], 
            "link" => $link
          ));
          $spam_orders = $spam_orders->rowCount();

          if( ( $runs && empty( $interval ) ) || ( $interval && empty( $runs ) ) ):
            $output        = array('error'=>"You must fill in the required fields.",'status'=>107);
          elseif( $serviceDetail["service_package"] == 1 && ( empty($link) || empty($quantity) ) ):
            $output        = array('error'=>"You must fill in the required fields.",'status'=>107);
          elseif( $serviceDetail["service_package"] == 2 && empty($link) ):
            $output        = array('error'=>"You must fill in the required fields.",'status'=>107);
          elseif( ($serviceDetail["service_package"] == 14 || $serviceDetail["service_package"] == 15 ) && empty($link) ):
            $output        = array('error'=>"You must fill in the required fields.",'status'=>107);
          elseif( $serviceDetail["service_package"] == 3 && ( empty($link) || empty($comments) ) ):
            $output        = array('error'=>"You must fill in the required fields.",'status'=>107);
          elseif( $serviceDetail["service_package"] == 4 && ( empty($link) || empty($comments) ) ):
            $output        = array('error'=>"You must fill in the required fields.",'status'=>107);
          elseif( ( $serviceDetail["service_package"] != 11 && $serviceDetail["service_package"] != 12 && $serviceDetail["service_package"] != 13  ) && ( ( $dripfeed == 2 && $totalquantity < $serviceDetail["service_min"] ) || ( $dripfeed == 1 && $quantity < $serviceDetail["service_min"]  ) ) ):
            $output        = array('error'=>"You did not meet the minimum number.",'status'=>108);
          elseif( ( $serviceDetail["service_package"] != 11 && $serviceDetail["service_package"] != 12 && $serviceDetail["service_package"] != 13  ) && ( ( $dripfeed == 2 && $totalquantity > $serviceDetail["service_max"] ) || ( $dripfeed == 1 && $quantity > $serviceDetail["service_max"]  ) ) ):
            $output        = array('error'=>"Maximum number exceeded.",'status'=>109);
          elseif( ( $serviceDetail["service_package"] == 11 || $serviceDetail["service_package"] == 12 || $serviceDetail["service_package"] == 13  ) && empty($username) ):
            $output        = array('error'=>"You must fill in the required fields.",'status'=>107);
          elseif( ( $serviceDetail["service_package"] == 11 || $serviceDetail["service_package"] == 12 || $serviceDetail["service_package"] == 13  ) && empty($otoMin) ):
            $output        = array('error'=>"You must fill in the required fields.",'status'=>107);
          elseif( ( $serviceDetail["service_package"] == 11 || $serviceDetail["service_package"] == 12 || $serviceDetail["service_package"] == 13  ) && empty($otoMax) ):
            $output        = array('error'=>"You must fill in the required fields.",'status'=>107);
          elseif( ( $serviceDetail["service_package"] == 11 || $serviceDetail["service_package"] == 12 || $serviceDetail["service_package"] == 13  ) && empty($posts) ):
            $output        = array('error'=>"You must fill in the required fields.",'status'=>107);
          elseif( ( $serviceDetail["service_package"] == 11 || $serviceDetail["service_package"] == 12 || $serviceDetail["service_package"] == 13  ) && $otoMax < $otoMin ):
            $output        = array('error'=>"The minimum number cannot be greater than the maximum number.",'status'=>110);
          elseif( ( $serviceDetail["service_package"] == 11 || $serviceDetail["service_package"] == 12 || $serviceDetail["service_package"] == 13  ) && $otoMin < $serviceDetail["service_min"] ):
            $output        = array('error'=>"You did not meet the minimum number.",'status'=>111);
          elseif( ( $serviceDetail["service_package"] == 11 || $serviceDetail["service_package"] == 12 || $serviceDetail["service_package"] == 13  ) && $otoMax > $serviceDetail["service_max"] ):
            $output        = array('error'=>"Maximum number exceeded",'status'=>112);
          elseif( ( $price > $clientDetail["balance"] ) && $clientDetail["balance_type"] == 2 ):
            $output        = array('error'=>"You have insufficient balance",'status'=>113);
          elseif( ( $clientDetail["balance"] - $price < "-".$clientDetail["debit_limit"] ) && $clientDetail["balance_type"] == 1 ):
            $output        = array('error'=>"You have insufficient balance",'status'=>113);
          elseif( 0 > $price ):
            $output        = array('error'=>"You have insufficient balance",'status'=>114);
          elseif( strstr($price, "-") ):    
            $output        = array('error'=>"You have insufficient balance",'status'=>115);
          elseif($repeat_rows > 0 and $settings["orders_dublicate"] == 2):
            $output        = array('error'=>"Duplicate order, wait for it to finish first",'status'=>116);
          elseif($spam_orders >= 7 and $settings["spam_activity"] == 2):
            $output        = array('error'=>"Spam Activity Detected, You Are Blocked",'status'=>116);
            takeAction($conn,$clientDetail["client_id"],$settings["spam_activity_action"]);
            if( $settings["alert_type"] == 3 ):   $sendmail = 1; $sendsms  = 1; elseif( $settings["alert_type"] == 2 ): $sendmail = 1; $sendsms=0; elseif( $settings["alert_type"] == 2 ): $sendmail=0; $sendsms  = 1; endif;
            $users = $clientDetail["username"];
            if( $sendsms ):
              SMSUser($settings["admin_telephone"],"Spam Activity Take Action [".$settings["spam_activity_action"]."] To: \n".$users);
            endif;
            if( $sendmail ):
              sendMail(["subject"=>"Spam Activity.","body"=>"Spam Activity Take Action [".$settings["spam_activity_action"]."] To: \n".$users,"mail"=>$settings["admin_mail"]]);
            endif;
          else:
              if( !$runs ):  $runs = 1; endif;
              
              if ($runs < 1) {
                  $runs = 1;
              }

            if( $serviceDetail["service_package"] == 3 || $serviceDetail["service_package"] == 4 ):
              $comments = str_replace("\\n","\n",$comments);
              $quantity = count(explode("\n",$comments));// count custom comments
              $price    = client_price($serviceDetail["service_id"],$clientDetail["client_id"])/1000*$quantity;
              $extras   = json_encode(["comments"=>$comments]);
              $subscriptions_status = "active";
              $subscriptions = 1;
            elseif( $serviceDetail["service_package"] == 11 ||  $serviceDetail["service_package"] == 12 ||  $serviceDetail["service_package"] == 13 ):
              $quantity         = $otoMin."-".$otoMax; // Sipariş miktarı
              $price            = 0;
              $extras = json_encode([]);
              $subscriptions = 1;
            elseif( $serviceDetail["service_package"] == 14 ||  $serviceDetail["service_package"] == 15 ):
              $quantity         = $serviceDetail["service_min"];
              $price            = service_price($service["service_id"]);
              $posts            = $serviceDetail["service_autopost"];
              $delay            = 0;
              $time             = '+'.$serviceDetail["service_autotime"].' days';
              $expiry           = date('Y-m-d H:i:s', strtotime($time));
              $otoMin           = $serviceDetail["service_min"];
              $otoMax           = $serviceDetail["service_min"];
              $extras = json_encode([]);
            else:
              $posts            = 0;
              $delay            = 0;
              $expiry           = "1970-01-01";
              $extras = json_encode([]);
              $subscriptions_status = "active";
              $subscriptions = 1;
            endif;

              if( $serviceDetail["service_api"] == 0 ):
                /* manuel sipariş - başla */
                //$conn->beginTransaction();
             
                $insert = $conn->prepare("INSERT INTO orders SET order_where=:order_where, order_start=:count, order_profit=:profit, order_error=:error, client_id=:c_id, service_id=:s_id, order_extras=:extras,order_quantity=:quantity, order_charge=:price, order_url=:url, order_create=:create, last_check=:last ");
                $insert = $insert-> execute(array("order_where"=>"api","count"=>0,"c_id"=>$clientDetail["client_id"],"error"=>"-","s_id"=>$serviceDetail["service_id"],"extras"=>$extras,"quantity"=>$quantity,"price"=>$price,"profit"=>$price,"url"=>$link,"create"=>date("Y.m.d H:i:s"),"last"=>date("Y.m.d H:i:s")));
               
                if( $insert ): $last_id = $conn->lastInsertId(); endif;
          
                  $update = $conn->prepare("UPDATE clients SET balance=:balance, spent=:spent WHERE client_id=:id");
                $update = $update-> execute(array("balance"=>$clientDetail["balance"]-$price,"spent"=>$clientDetail["spent"]+$price,"id"=>$clientDetail["client_id"]));
             
                $insert2= $conn->prepare("INSERT INTO client_report SET client_id=:c_id, action=:action, report_ip=:ip, report_date=:date ");
                $insert2= $insert2->execute(array("c_id"=>$clientDetail["client_id"],"action"=>"via API ".$price." A new order amounting to TL has been placed.","ip"=>GetIP(),"date"=>date("Y-m-d H:i:s") ));
               
                if ( $insert && $update && $insert2 ):
                    //$conn->commit();
                    $output        = array('status'=>100,'order'=>$last_id );
                    if( $settings["alert_newmanuelservice"] == 2 ):
                      if( $settings["alert_type"] == 3 ):   $sendmail = 1; $sendsms  = 1; elseif( $settings["alert_type"] == 2 ): $sendmail = 1; $sendsms=0; elseif( $settings["alert_type"] == 1 ): $sendmail=0; $sendsms  = 1; endif;
                      if( $sendsms ):
                        SMSUser($settings["admin_telephone"],"your website #".$last_id." idli a new order is available.");
                      endif;
                      if( $sendmail ):
                        sendMail(["subject"=>"New order available.","body"=>"your website #".$last_id." idli a new order is available.","mail"=>$settings["admin_mail"]]);
                      endif;
                    endif;
                  else:
                    //$conn->rollBack();
                    $output        = array('error'=>"An error occurred while placing your order.",'status'=>114);
                  endif;
                /* manuel sipariş - bitir */
              else:
                /* api ile sipariş - başla */
                //$conn->beginTransaction();

                  $insert = $conn->prepare("INSERT INTO orders SET order_where=:order_where, order_error=:error, order_detail=:detail, client_id=:c_id,
                    service_id=:s_id, order_quantity=:quantity, order_charge=:price, order_url=:url, order_create=:create, order_extras=:extra, last_check=:last_check,
                    order_api=:api, api_serviceid=:api_serviceid, subscriptions_status=:s_status,
                    subscriptions_type=:subscriptions, subscriptions_username=:username, subscriptions_posts=:posts, subscriptions_delay=:delay, subscriptions_min=:min,
                    subscriptions_max=:max, subscriptions_expiry=:expiry
                    ");
                  $insert = $insert-> execute(array("order_where"=>"api","c_id"=>$clientDetail["client_id"],"detail"=>"cronpending","error"=>"-",
                    "s_id"=>$serviceDetail["service_id"],"quantity"=>$quantity,"price"=>$price / $runs,"url"=>$link,
                    "create"=>date("Y.m.d H:i:s"),"extra"=>$extras,"last_check"=>date("Y.m.d H:i:s"),"api"=>$serviceDetail["id"],
                    "api_serviceid"=>$serviceDetail["api_service"],"s_status"=>$subscriptions_status,"subscriptions"=>$subscriptions,"username"=>$username,
                    'posts'=>$posts,
                    "delay"=>$delay,"min"=>$otoMin,"max"=>$otoMax,"expiry"=>$expiry));
                    if( $insert ): $last_id = $conn->lastInsertId(); endif;
                   
                    $insert2		= 	$conn->prepare("INSERT INTO client_report SET client_id=:c_id, action=:action, report_ip=:ip, report_date=:date ");
                    $insert2		= 	$insert2->execute(array("c_id"=>$clientDetail["client_id"],"action"=>"via API ".$price." A new order amounting to TL has been placed #".$last_id." Old Balance: ".$clientBalance." / New Balance:".$clientDetail["balance"],"ip"=>GetIP(),"date"=>date("Y-m-d H:i:s") ));

                	$update_client	= 	$conn->prepare("UPDATE clients SET balance=:balance, spent=:spent WHERE client_id=:id");
                    $update_client	= 	$update_client-> execute(array("balance"=>$clientDetail["balance"]-$price,"spent"=>$clientDetail["spent"]+$price,"id"=>$clientDetail["client_id"]));
                    
                 
                    if ( $insert ):
                      //$conn->commit();
                      $output        = array('order'=>$last_id );
                    else:
                     // $conn->rollBack();
                      $output        = array('error'=>"An error occurred while placing your order.",'status'=>114);
                    endif;
                /* api ile sipariş - bitir */
              endif;
          endif;
          ## sipariş geç  bitti ##
        else:
          $output    = array('error'=>'Service is inactive or not found','status'=>"105");
        endif;
      endif;
    ## actionlar bitti ##
  endif;
   print_r(json_encode($output));
   die;
elseif( !route(1) ):
    
    if($_SESSION["neira_userlogin"] == 1 ):
        if($settings["sms_verify"] == 2 && $user["sms_verify"] != 2){
            header("Location:".site_url('verify/sms'));
        }
        if($settings["mail_verify"] == 2 && $user["mail_verify"] != 2 ){
            header("Location:".site_url('verify/mail')); 
        }
        endif;
  $title .= $languageArray["api.title"];
  $user["apikey"] = private_str($user["apikey"], 10, 12); 
else:
  header("Location:".site_url());
endif;
