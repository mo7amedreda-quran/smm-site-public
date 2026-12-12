<?php
//made by @A_5_5_B
if(isset($update["channel_post"])){
    $callback_update = @$update["channel_post"];
    $chatId = @$callback_update["chat"]["id"];
    $chatType = @$callback_update["chat"]["type"];
    $chatUsername = @$callback_update["chat"]["username"];
    $message = @$callback_update["text"];
    $message_id = @$callback_update["message_id"];
    $date = @$callback_update["chat"]["date"]."0000";
    $d = @$auto["@".$chatUsername];
    if($chatUsername && ($chatType == "channel") && $d){
        $chatUsername = trim($chatUsername,"@");
        $link = "https://t.me/".$chatUsername."/".$message_id;
        $order = array();
        $order1 = array();
        $user = @$users[$d["user"]];
        $smm = new Api(site_url("api/v2"),$user["token"]);
        if($settings["auto_views"] && $d["auto_views"]){
            $order = $smm->order(array("service"=>$settings["auto_views"], "quantity"=>$d["auto_views"], "link"=>$link));
        }
        if($settings["auto_reacts"] && $d["auto_reacts"]){
            $order1 = $smm->order(array("service"=>$settings["auto_reacts"], "quantity"=>$d["auto_reacts"], "link"=>$link));
        }
        if($settings["auto_reacts_vip"] && $d["auto_reacts_vip"]){
            $order1 = $smm->order(array("service"=>$settings["auto_reacts_vip"], "quantity"=>$d["auto_reacts_vip"], "link"=>$link));
        }
        if(isset($order->order) || isset($order1->order)){
            $response = "- الـتـزويـد الـتـلـقـائـى : تـم تـنـفـيـذ طـلـبـك بـنـجـاح ✔️. [`".$order->order."`,`".$order1->order."`] ";
        }else{
            $response = "- الـتـزويـد الـتـلـقـائـى : تـأكـد مـن وجـود رصـيـد بـحـسـابـك . ";
        }
        $parameters =
        array(
            'chat_id' => $d["user"],
            'text' => $response,
            "parse_mode"=>"markdown",
            "disable_web_page_preview"=>"true"
        );
        $tele->send('sendMessage', $parameters);
        //made by @A_5_5_B
    }
    die("done");
}
?>