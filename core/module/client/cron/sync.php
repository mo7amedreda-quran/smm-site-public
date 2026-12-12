<?php

$service_api = $conn->prepare("SELECT * FROM service_api");
$service_api->execute();
$service_api = $service_api->fetchAll(PDO::FETCH_ASSOC);
$there_change=0;
foreach($service_api as $api){
    $smm  = new Api($api["api_url"], $api["api_key"]);
    $apiServices = $smm->services();
    $balance = $smm->balance();
    $services = $conn->prepare("SELECT * FROM services WHERE service_api=:service_api ORDER BY sync_lastcheck ASC LIMIT 10");
    $services->execute(array("service_api"=>$api["id"]));
    $services = $services->fetchAll(PDO::FETCH_ASSOC);
    $provider_currency=$balance->currency;
    foreach($services as $service){
        $there[$service["service_id"]] = 0;
        $apiService = json_decode(json_encode($smm->service($service["api_service"])),1);
        $extras = json_decode($service["api_detail"],true);
        if( isset($apiService["service"]) ){
            $there[$service["service_id"]] = 1;
            $detail["min"]=$apiService["min"];
            $detail["max"]=$apiService["max"];
            $detail["rate"]=$apiService["rate"];
            $detail["currency"]=$balance->currency;
            $detail=json_encode($detail);
            $change = false;
            if($service["sync_price"] == 1 || true){
                $realPrice = $extras['rate']; // First value (Real price)
                $profitPrice = $service["service_price"]; // Second value (Price with profit)
                $thirdValue = $apiService["rate"]; // Third value
                if( $service["sync_price"] == 1){
                    $profitPercentage = $service["sync_rate"];
                }else{
                    // Calculate profit percentage
                    $profitPercentage = (($profitPrice - $realPrice) / $realPrice) * 100;
                }
                // Calculate new price for the third value
                $thirdValueWithProfit = round($thirdValue + ($thirdValue * ($profitPercentage / 100)),8);
                if($profitPrice != $thirdValueWithProfit){
                    $update = $conn->prepare("UPDATE services SET service_price=:rate WHERE service_id=:service ");
                    $update->execute(array("service"=>$service["service_id"],"rate"=>$thirdValueWithProfit ));
                    $change = true;
                    $extra  = ["old"=>$extras["rate"],"new"=>$apiService["rate"] ];
                    $insert = $conn->prepare("INSERT INTO serviceapi_alert SET service_id=:service, serviceapi_alert=:alert, servicealert_date=:date, servicealert_extra=:extra ");
                    $insert->execute(array("service"=>$service["service_id"],"alert"=>"#".$service["service_id"]." numbered ".$service["service_name"]." The service price has been changed.","date"=>date("Y-m-d H:i:s"),"extra"=>json_encode($extra) ));
                    if( $insert ): $there_change = $there_change+1; endif;
                }
            }
            if($service["sync_min"] == 1){
                if( $apiService["min"] != $extras["min"] ){
                    $update = $conn->prepare("UPDATE services SET service_min=:min WHERE service_id=:service ");
                    $update->execute(array("service"=>$service["service_id"],"min"=>$apiService["min"] ));
                    $change = true;
                    $extra  = ["old"=>$extras["min"],"new"=>$apiService["min"] ];
                    $insert = $conn->prepare("INSERT INTO serviceapi_alert SET service_id=:service, serviceapi_alert=:alert, servicealert_date=:date, servicealert_extra=:extra ");
                    $insert->execute(array("service"=>$service["service_id"],"alert"=>"#".$service["service_id"]." numbered ".$service["service_name"]." The service minimum amount has been changed.","date"=>date("Y-m-d H:i:s"),"extra"=>json_encode($extra) ));
                    if( $insert ): $there_change = $there_change+1; endif;
                }
            }
            if($service["sync_max"] == 1){
                if( $apiService["max"] != $extras["max"] ){
                    $update = $conn->prepare("UPDATE services SET service_max=:max WHERE service_id=:service ");
                    $update->execute(array("service"=>$service["service_id"],"max"=>$apiService["max"] ));
                    $change = true;
                    $extra  = ["old"=>$extras["max"],"new"=>$apiService["max"] ];
                    $insert = $conn->prepare("INSERT INTO serviceapi_alert SET service_id=:service, serviceapi_alert=:alert, servicealert_date=:date, servicealert_extra=:extra ");
                    $insert->execute(array("service"=>$service["service_id"],"alert"=>"#".$service["service_id"]." numbered ".$service["service_name"]." The service maximum amount has been changed.","date"=>date("Y-m-d H:i:s"),"extra"=>json_encode($extra) ));
                    if( $insert ): $there_change = $there_change+1; endif;
                }
            }
            if( $service["api_servicetype"] == 1 ){
                $extra  = ["old"=>"Passive at Provider","new"=>"Active on Provider" ];
                if($settings["ser_sync"] == 1){
                    $update = $conn->prepare("UPDATE services SET api_servicetype=:type, service_type=:service_type WHERE service_id=:service ");
                    $update->execute(array("service"=>$service["service_id"],"type"=>2,"service_type"=>2 ));
                }else{    
                    $update = $conn->prepare("UPDATE services SET api_servicetype=:type WHERE service_id=:service ");
                    $update->execute(array("service"=>$service["service_id"],"type"=>2 ));
                }
                $insert = $conn->prepare("INSERT INTO serviceapi_alert SET service_id=:service, serviceapi_alert=:alert, servicealert_date=:date, servicealert_extra=:extra ");
                $insert->execute(array("service"=>$service["service_id"],"alert"=>"#".$service["service_id"]." numbered ".$service["service_name"]." It has been reactivated by the service provider named.","date"=>date("Y-m-d H:i:s"),"extra"=>json_encode($extra) ));
                if( $insert ): $there_change = $there_change+1; endif;
            }
            if($change){
                $update = $conn->prepare("UPDATE services SET api_detail=:detail WHERE service_id=:service ");
                $update->execute(array("service"=>$service["service_id"],"detail"=>$detail));
            }
            $detail = [];
        }else{
            if( $service["api_servicetype"] == 2 ){
                $extra  = ["old"=>"Active on Provider","new"=>"Passive at Provider" ];
                if($settings["ser_sync"] == 1){
                    $update = $conn->prepare("UPDATE services SET api_servicetype=:type, service_type=:service_type WHERE service_id=:service ");
                    $update->execute(array("service"=>$service["service_id"],"type"=>1,"service_type"=>1 ));
                }else{    
                    $update = $conn->prepare("UPDATE services SET api_servicetype=:type WHERE service_id=:service ");
                    $update->execute(array("service"=>$service["service_id"],"type"=>1 ));
                }
                $insert = $conn->prepare("INSERT INTO serviceapi_alert SET service_id=:service, serviceapi_alert=:alert, servicealert_date=:date, servicealert_extra=:extra ");
                $insert->execute(array("service"=>$service["service_id"],"alert"=>"#".$service["service_id"]." numbered ".$service["service_name"]." Removed by the service provider named.","date"=>date("Y-m-d H:i:s"),"extra"=>json_encode($extra) ));
                if( $update ): $there_change = $there_change+1; endif;
            }
        }
        $update   = $conn->prepare("UPDATE services SET sync_lastcheck=:check, provider_lastcheck=:check WHERE service_api=:service_api and service_id=:service ");
        $update  -> execute(array("service"=>$service["service_id"],"service_api"=>$api["id"],"check"=>date("Y-m-d H:i:s") ));
    }
    
}

if( $settings["alert_serviceapialert"] == 2 && $there_change ){
    if( $settings["alert_type"] == 3 ):   $sendmail = 1; $sendsms  = 1; elseif( $settings["alert_type"] == 2 ): $sendmail = 1; $sendsms=0; elseif( $settings["alert_type"] == 1 ): $sendmail=0; $sendsms  = 1; endif;
    if( $sendsms ):
        $rand = rand(1,99999);  
        SMSUser($settings["admin_telephone"],"You have services whose information is changed by the service provider.".$rand);
    endif;
    if( $sendmail ):
        sendMail(["subject"=>"Provider information.","body"=>"You have services whose information is changed by the service provider.","mail"=>$settings["admin_mail"]]);
    endif;
}

echo "services synced <br>";


?>