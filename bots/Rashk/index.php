<?php

date_default_timezone_set("UTC");
http_response_code(200);

//made by @A_5_5_B

require("../../int/lood.php");


$module = $conn->prepare("SELECT * FROM modules WHERE id=:id");
$module->execute(array(
            'id' => 8
        ));
$module = $module->fetch(PDO::FETCH_ASSOC);


if(isset($_POST["update"])){
  $update = json_decode($_POST["update"], TRUE);
}else{
  $update = file_get_contents('php://input');
  $update = json_decode($update, TRUE);
}
//$print = print_r($update);
if(!isset($update["callback_query"])){
  $callback_update = null;
  $chatId = @$update["message"]["chat"]["id"];
  $chatType = @$update["message"]["chat"]["type"];
  $userId = @$update["message"]["from"]["id"];
  $firstname = @$update["message"]["from"]["first_name"];
  $username = @$update["message"]["from"]["username"];
  $message = @$update["message"]["text"];
  $message_id = @$update["message"]["message_id"];
  $date = @$update["message"]["date"]."0000";
}
else{
  $callback_update = @$update["callback_query"];
  $chatId = @$callback_update["message"]["chat"]["id"];
  $chatType = @$callback_update["message"]["chat"]["type"];
  $userId = @$callback_update["from"]["id"];
  $firstname = @$callback_update["from"]["first_name"];
  $username = @$callback_update["from"]["username"];
  $message = @$callback_update["data"];
  $message_id = @$callback_update["message"]["message_id"];
  $date = @$callback_update["message"]["chat"]["date"]."0000";
}

if(!is_dir("data")){mkdir("data");}
if(!file_exists("data/settings.json")){file_put_contents("data/settings.json",json_encode(array("auto_reacts"=>0,"auto_views"=>0,"auto_reacts_vip"=>0), JSON_PRETTY_PRINT));}
if(!file_exists("data/users.json")){file_put_contents("data/users.json",json_encode(array(), JSON_PRETTY_PRINT));}
if(!file_exists("data/category.json")){file_put_contents("data/category.json",json_encode(array(), JSON_PRETTY_PRINT));}
if(!file_exists("data/services.json")){file_put_contents("data/services.json",json_encode(array(), JSON_PRETTY_PRINT));}
if(!file_exists("data/auto.json")){file_put_contents("data/auto.json",json_encode(array(), JSON_PRETTY_PRINT));}


$status = $settings["module_rashkbot"];
$token = $settings["module_rashkbot_token"];
$admin = $settings["module_rashkbot_id"];
$tele = new Telegram($token);
$users = json_decode(file_get_contents("data/users.json"),true);
$settings = json_decode(file_get_contents("data/settings.json"),true);
$category = json_decode(file_get_contents("data/category.json"),true);
$services = json_decode(file_get_contents("data/services.json"),true);
$auto = json_decode(file_get_contents("data/auto.json"),true);
$user = @$users[$userId];

if(isset($_GET["disable"])){
    $tele->deleteWebhook();
}else{
    $tele->setWebhook(site_url("bots/Rashk/index.php"));
}
if($status == 1){$tele->deleteWebhook();die("ok");}
//made by @A_5_5_B
include("chat.php");
if($chatType == "private"){
    if(empty($user)){
        $user = array("id"=>$userId,"token"=>"none","cmd"=>"","ban"=>false);
        $users[$userId] = $user;
        file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
    }
    
    $smm = new Api(site_url("api/v2"),$user["token"]);
    
    if( (!empty($users[$userId]["cmd"])) && ((strpos($message, "/") === false) || (strpos($message, "https://")) === 0) ){
        $message = $users[$userId]["cmd"] . " " . str_replace(" ","_",$message);
    }

    $balance = $smm->balance();
    if((!isset($balance->balance)) && (empty($users[$userId]["cmd"]))){
        $message = "/token";
    }
    if($userId != $admin){
        $m = "
- الاسم : $firstname
- المستخدم : @$username
- الايدى : $userId
- الامر : $message
";
        $tele->sendMessage($admin,$m);
    }
    if($user["ban"]){die("ban");}
    include("admin.php");
    if (strpos($message, "/start") === 0){
        $users[$userId]["cmd"] = "";
        file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
        $response = "- مرحبا ".$firstname;
        $response = $response." ,🎉\n\n*- موقع التزويد ~>*\n - الرابط : ".site_url();
        $response = $response."\n - المفتاح : ".substr($smm->api_key, 0,-6)."••••••";;
        $response = $response."\n - رصيدك : ".$balance->balance." ".$balance->currency;
        $response = $response."\n\n- *أهلا بك فى بوت التزويد التلقائى، نورتنا بوجودك* .";
        $keyboard = [
        'resize_keyboard' => true,
        'selective' => true,
        'one_time_keyboard' => true,
        'inline_keyboard' => [
            [['text' => '👑 طـلـب خـدمـة جـديـدة 👑', 'callback_data' => '/order']],
            [['text' => '♻️ الـتـزويـد الـتـلـقـائـى ♻️', 'callback_data' => '/auto'],['text' => '🔄 تـغـيـر الـتـوكـن 🔄', 'callback_data' => '/token']],
            [['text' => '🔺 الـذهـاب لـمـوقـعـنـا 🔺', 'url' => site_url()]],
        ]];
        $encodedKeyboard = json_encode($keyboard);
        if(strpos($message,"edit") > 0){
            $parameters =
                array(
                    'chat_id' => $chatId,
                    'message_id' => $message_id,
                    'text' => $response,
                    'reply_markup' => $encodedKeyboard,
                    "parse_mode"=>"markdown",
                    "disable_web_page_preview"=>"true"
                );
            $tele->send('editMessageText', $parameters);
        }else{
            $parameters =
                array(
                    'chat_id' => $chatId,
                    'text' => $response,
                    'reply_markup' => $encodedKeyboard,
                    "parse_mode"=>"markdown",
                    "disable_web_page_preview"=>"true"
                );
            $tele->send('sendMessage', $parameters);
        }
    }
    //made by @A_5_5_B
    
    if (strpos($message, "/token") === 0){
        $cc = explode(" ",$message);
        if(count($cc) == 1){
            $response = "- مرحبا ".$firstname;
            $response = $response." ,🎉\n\n*- موقع التزويد ~>*\n - الرابط : ".site_url();
            $response = $response."\n\n- *الرجاء إرسال مفتاح api للاستمرار* .";
            $users[$userId]["cmd"] = "/token";
            file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
        }elseif (count($cc) == 2) {
            $tele->send("deletemessage",array("chat_id"=>$chatId, "message_id"=>$message_id));
            $token = $cc[1];
            $d = false;
            foreach($users as $key=>$value){
                if($value["token"] == $token and $key != $userId){
                    $d = true;
                    break;
                }
            }
            if($d){
                $response = '- تم حظرك بسبب ادخال توكن شخص اخر تواصل معنا اذا كان خطأ .';
                $tele->sendMessage($admin,"قام $userId بادخل توكن موجود بالفعل ولذلك تم حظره .");
                $users[$userId]["ban"] = true;
                file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
            }else{
                $users[$userId]["cmd"] = "";
                $users[$userId]["token"] = $token;
                file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
                $response = '- *تم التعديل بنجاح . اضغط /start للإستمرار* .';
            }
        }
        if($callback_update){
            $keyboard = [
            'resize_keyboard' => true,
            'selective' => true,
            'one_time_keyboard' => true,
            'inline_keyboard' => [
                [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/start edit']],
            ]];
            $encodedKeyboard = json_encode($keyboard);
            $parameters =
            array(
                'chat_id' => $chatId,
                'text' => $response,
                'message_id' => $message_id,
                "parse_mode"=>"markdown",
                'reply_markup' => $encodedKeyboard,
                "disable_web_page_preview"=>"true"
            );
            $tele->send('editMessageText', $parameters);
        }else{
            $parameters =
            array(
                'chat_id' => $chatId,
                'text' => $response,
                "parse_mode"=>"markdown",
                "disable_web_page_preview"=>"true"
            );
            $tele->send('sendMessage', $parameters);
        }
    }
    
    
    if (strpos($message, "/order") === 0){
        $cc = explode(" ",$message);
        if(count($cc) == 1){
            $users[$userId]["cmd"] = "";
            file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
            $response = "- مرحبا ".$firstname;
            $response = $response." ,🎉\n\n*- موقع التزويد ~>*\n - الرابط : ".site_url();
            $response = $response."\n\n- *قـم بـإخـتـيـار الـفـئـة الـمـطـلـوبـة* .";
            $keyb = array();
            $keys = array_keys($category);
            for ($i = 0; $i < count($keys); $i+=2) {
                $key = @$keys[$i];
                $value = @$category[$key];
                $c = array();
                array_push($c,['text' => '- '.$value["name"].' .', 'callback_data' => '/order '.$key]);
                $key = @$keys[$i+1];
                $value = @$category[$key];
                if($key){
                    array_push($c,['text' => '- '.$value["name"].' .', 'callback_data' => '/order '.$key]);
                }
                array_push($keyb,$c);
            }
            array_push($keyb,[['text' => '🔺 رجـوع 🔺', 'callback_data' => '/start edit']]);
            $keyboard = [
            'resize_keyboard' => true,
            'selective' => true,
            'one_time_keyboard' => true,
            'inline_keyboard' => $keyb];
        }elseif (count($cc) == 2) {
            $response = "- مرحبا ".$firstname;
            $response = $response." ,🎉\n\n*- موقع التزويد ~>*\n - الرابط : ".site_url();
            $response = $response."\n\n- *قـم بـإخـتـيـار الـخـدمـة الـمـطـلـوبـة* .";
            $keyb = array();
            foreach($services as $key=>$value){
                if($value["category"] == $cc[1]){
                    $c = array();
                    array_push($c,['text' => '- '.$value["name"].' .', 'callback_data' => $message.' '.$key]);
                    array_push($keyb,$c);
                }
            }
            array_push($keyb,[['text' => '🔺 رجـوع 🔺', 'callback_data' => '/order']]);
            $keyboard = [
            'resize_keyboard' => true,
            'selective' => true,
            'one_time_keyboard' => true,
            'inline_keyboard' => $keyb];
            $users[$userId]["cmd"] = "";
            file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
        }elseif (count($cc) == 3) {
            $service = $smm->service($cc[2]);
            if($service->refill){$s_refill="نعم";}else{$s_refill="لا";}
            $response = "- *شـرح الـخـدمـة الـمـطـلـوبـة *. 

- *رقـم الـخـدمـة* : ".$cc[2]." .
- *الإسـم* : ".$services[$cc[2]]['name']." .
- *الـفـئـة* : ".$category[$services[$cc[2]]['category']]["name"]." .
- *الـسـعـر* : ".$service->rate." ".$balance->currency." .
- *الـحـد الأدنـى* : ".$service->min." .
- *الـحـد الأقـصـى* : ".$service->max." .
- *ضـمـان يـدوى* : ".$s_refill." .

- *قـم بإرسـال الـعدد الـمـطـلـوبـة تـزويـده* .
";
            $keyboard = [
            'resize_keyboard' => true,
            'selective' => true,
            'one_time_keyboard' => true,
            'inline_keyboard' => [
                [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/order '.$cc[1]]],
            ]];
            $users[$userId]["cmd"] = $message;
            file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
        }elseif (count($cc) == 4) {
            if(intval($cc[3])){
                //$service = $smm->service($cc[2]);
                $response = "- شـرح الـخـدمـة الـمـطـلـوبـة . 

- الإسـم : ".$services[$cc[2]]['name']." .
- الـكـمـيـة : ".$cc[3]." .

- قـم بإرسـال رابـط الـحـسـاب أو الـمـنـشـور لـتـزويـده .
";
                $users[$userId]["cmd"] = $message;
                file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
            }else{
                $response = "- الـرجـاء إرسـال رقـم . ";
            }
            $keyboard = [
            'resize_keyboard' => true,
            'selective' => true,
            'one_time_keyboard' => true,
            'inline_keyboard' => [
                [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/order '.$cc[1]]],
            ]];
        }elseif (count($cc) == 5) {
//            if(strpos($cc[4], "https") >= 0){
                $order = $smm->order(array("service"=>$cc[2], "quantity"=>$cc[3], "link"=>$cc[4]));
                if(isset($order->order)){
                    $response = "- تـم تـنـفـيـذ طـلـبـك بـنـجـاح ✔️. 

- الـخـدمـة : ".$services[$cc[2]]['name']." .
- الـكـمـيـة : ".$cc[3]." .
- الـرابـط : `".$cc[4]."` .
- رقـم الـطـلـب : `".$order->order."` .

";
                }else{
                    $response = "- حـدث خـطـأ : تـأكـد مـن وجـود رصـيـد بـحـسـابـك . ";
                }
                $users[$userId]["cmd"] = "";
                file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
//            }else{
//                $response = "- الـرجـاء إرسـال رابـط صـحـيـح يـبـدأ بـ https:// . ";
//            }
            $keyboard = [
            'resize_keyboard' => true,
            'selective' => true,
            'one_time_keyboard' => true,
            'inline_keyboard' => [
                [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/order '.$cc[1]]],
            ]];
        }
        $encodedKeyboard = json_encode($keyboard);
        if($callback_update){
            $parameters =
            array(
                'chat_id' => $chatId,
                'text' => $response,
                'message_id' => $message_id,
                "parse_mode"=>"markdown",
                'reply_markup' => $encodedKeyboard,
                "disable_web_page_preview"=>"true"
            );
            $tele->send('editMessageText', $parameters);
        }else{
            $parameters =
            array(
                'chat_id' => $chatId,
                'text' => $response,
                "parse_mode"=>"markdown",
                'reply_markup' => $encodedKeyboard,
                "disable_web_page_preview"=>"true"
            );
            $tele->send('sendMessage', $parameters);
        }
    }
    //made by @A_5_5_B
    
    if (strpos($message, "/auto") === 0){
        $cc = explode(" ",$message);
        if(count($cc) == 1){
            $response = "- مرحبا ".$firstname;
            $response = $response." ,🎉\n\n*- موقع التزويد ~>*\n - الرابط : ".site_url();
            $response = $response."\n\n- *يمكنك رشق منشورات قناتك تلقائيا عند نشر منشور جديد* .";
            $keyboard = [
            'resize_keyboard' => true,
            'selective' => true,
            'one_time_keyboard' => true,
            'inline_keyboard' => [
                [['text' => '🔰 قـنـواتـى الـمـفـعـلـة 🔰', 'callback_data' => '/auto channels']],
                [['text' => '♻️ تـزويـد تـفـاعـلات بـريـمـيـم ♻️', 'callback_data' => '/auto reacts_vip']],
                [['text' => '♻️ تـزويـد مـشـاهـدات ♻️', 'callback_data' => '/auto views'],['text' => '♻️ تـزويـد تـفـاعـلات ♻️', 'callback_data' => '/auto reacts']],
                [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/start edit']],
            ]];
        }elseif (count($cc) == 2) {
            if($cc[1] == "channels"){
                $response = "- قـنـواتـى الـمـفـعـلـة لـلـتـزويـد الـتـلـقـائـى . ";
                $keyb = array();
                foreach($auto as $key=>$value){
                    if($value["user"] == $userId){
                        array_push($keyb,[['text' => '- '.$key.' .', 'callback_data' => '/auto channels '.$key],['text' => '- الـمـزيـد .', 'callback_data' => '/auto channels '.$key]]);
                    }
                }
                array_push($keyb,[['text' => '🔺 رجـوع 🔺', 'callback_data' => '/auto']]);
                if(count($keyb) == 1){
                    $response .= "\n *- لا يـوجـد قـنـوات مـفـعـلـة .*";
                }
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => $keyb];
            }elseif($cc[1] == "views"){
                if($settings["auto_views"]){
                    $response = "- قـم بـرفـع الـبـوت بـالـقـنـاة أولا . ";
                    $response = $response."\n\n*- أرسـل يـوزر الـقـنـاة ~>*";
                    $users[$userId]["cmd"] = $message;
                    file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
                }else{
                    $response = "- هـذه الـخـاصـيـة مـغـلـقـة الأن . ";
                }
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => [
                    [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/auto']],
                ]];
            }elseif($cc[1] == "reacts"){
                if($settings["auto_reacts"]){
                    $response = "- قـم بـرفـع الـبـوت بـالـقـنـاة أولا . ";
                    $response = $response."\n\n*- أرسـل يـوزر الـقـنـاة ~>*";
                    $users[$userId]["cmd"] = $message;
                    file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
                }else{
                    $response = "- هـذه الـخـاصـيـة مـغـلـقـة الأن . ";
                }
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => [
                    [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/auto']],
                ]];
            }elseif($cc[1] == "reacts_vip"){
                if($settings["auto_reacts_vip"]){
                    $response = "- قـم بـرفـع الـبـوت بـالـقـنـاة أولا . ";
                    $response = $response."\n\n*- أرسـل يـوزر الـقـنـاة ~>*";
                    $users[$userId]["cmd"] = $message;
                    file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
                }else{
                    if($settings["auto_reacts_vip"] == null){$settings["auto_reacts_vip"]=0;file_put_contents("data/settings.json",json_encode($settings, JSON_PRETTY_PRINT));}
                    $response = "- هـذه الـخـاصـيـة مـغـلـقـة الأن . ";
                }
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => [
                    [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/auto']],
                ]];
            }
        }elseif (count($cc) == 3) {
            if($cc[1] == "channels"){
                $response = "- قـنـواتـى الـمـفـعـلـة لـلـتـزويـد الـتـلـقـائـى . 

    - الـمـعـرف : `".$cc[2]."` .
    - عـدد الـمـشـاهـدات : ".$auto[$cc[2]]['auto_views']." .
    - عـدد الـتـفـاعـلات : ".$auto[$cc[2]]['auto_reacts']." .
    - عـدد الـتـفـاعـلات الـبـريـمـيـم : ".$auto[$cc[2]]['auto_reacts_vip']." .

- قـم بـضـغـط زر حـذف لإزالـة الـقـنـاة نـهـائـيـا .
";
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => [
                    [['text' => '⛔️ حـذف ⛔️', 'callback_data' => $message.' delete']],
                    [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/auto channels']]
                ]];
            }elseif($cc[1] == "views"){
                if($settings["auto_views"]){
                    $status = @$tele->send('getChatMember', array("chat_id"=>$cc[2], "user_id"=>$userId))["result"]["status"];
                    if($status){
                        if($status == "creator" || $status == "administrator"){
                            $response = "- قـنـاتـك : `".$cc[2]."` . ";
                            $response = $response."\n\n*- أرسـل عـدد الـمـشـاهـدات لـكـل مـنـشـور جـديـد ~>*";
                            $users[$userId]["cmd"] = $message;
                            file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
                        }else{
                            $response = "- يـجـب أن تـكـون أدمـن . ";
                        }
                    }else{
                        $response = "- قـم بـرفـع الـبـوت ادمـن بـالـقـنـاة أولا . ";
                    }
                }else{
                    $response = "- هـذه الـخـاصـيـة مـغـلـقـة الأن . ";
                }
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => [
                    [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/auto']],
                ]];
            }elseif($cc[1] == "reacts"){
                if($settings["auto_reacts"]){
                    $status = @$tele->send('getChatMember', array("chat_id"=>$cc[2], "user_id"=>$userId))["result"]["status"];
                    if($status){
                        if($status == "creator" || $status == "administrator"){
                            $response = "- قـنـاتـك : `".$cc[2]."` . ";
                            $response = $response."\n\n*- أرسـل عـدد الـتـفـاعـلات لـكـل مـنـشـور جـديـد ~>*";
                            $users[$userId]["cmd"] = $message;
                            file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
                        }else{
                            $response = "- يـجـب أن تـكـون أدمـن . ";
                        }
                    }else{
                        $response = "- قـم بـرفـع الـبـوت ادمـن بـالـقـنـاة أولا . ";
                    }
                }else{
                    $response = "- هـذه الـخـاصـيـة مـغـلـقـة الأن . ";
                }
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => [
                    [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/auto']],
                ]];
            }elseif($cc[1] == "reacts_vip"){
                if($settings["auto_reacts_vip"]){
                    $status = @$tele->send('getChatMember', array("chat_id"=>$cc[2], "user_id"=>$userId))["result"]["status"];
                    if($status){
                        if($status == "creator" || $status == "administrator"){
                            $response = "- قـنـاتـك : `".$cc[2]."` . ";
                            $response = $response."\n\n*- أرسـل عـدد الـتـفـاعـلات لـكـل مـنـشـور جـديـد ~>*";
                            $users[$userId]["cmd"] = $message;
                            file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
                        }else{
                            $response = "- يـجـب أن تـكـون أدمـن . ";
                        }
                    }else{
                        $response = "- قـم بـرفـع الـبـوت ادمـن بـالـقـنـاة أولا . ";
                    }
                }else{
                    $response = "- هـذه الـخـاصـيـة مـغـلـقـة الأن . ";
                }
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => [
                    [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/auto']],
                ]];
            }
        }elseif (count($cc) == 4) {
            if($cc[1] == "channels" && $cc[3] == "delete"){
                unset($auto[$cc[2]]);
                file_put_contents("data/auto.json",json_encode($auto, JSON_PRETTY_PRINT));
                $response = "- تـم حـذف الـقـنـاة بـنـجـاح . ";
            }elseif($cc[1] == "views"){
                if($settings["auto_views"]){
                    if(intval($cc[3])){
                        $users[$userId]["cmd"] = "";
                        file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
                        if(isset($auto[$cc[2]])){
                            if($auto[$cc[2]]["user"] == $userId){
                                $auto[$cc[2]]["auto_views"] = intval($cc[3]);
                                file_put_contents("data/auto.json",json_encode($auto, JSON_PRETTY_PRINT));
                                $response = "- تـم تـعـديـل عـدد الـمـشـاهـدات إلـى (".$cc[3].") .";
                            }else{
                                $response = "- تـم إضـافـة الـقـنـاة بـواسـطـة شـخـص آخـر .";
                            }
                        }else{
                            $c = array("channel"=>$cc[2], "auto_views"=>intval($cc[3]), "auto_reacts"=>0, "auto_reacts_vip"=>0, "user"=>$userId);
                            $auto[$cc[2]] = $c;
                            file_put_contents("data/auto.json",json_encode($auto, JSON_PRETTY_PRINT));
                            $response = "- تـم إضـافـة الـقـنـاة بـنـجـاح ، عـدد الـمـشـاهـدات (".$cc[3].") . ";
                        }
                    }else{
                        $response = "- الـرجـاء إرسـال رقـم . ";
                    }
                }else{
                    $response = "- هـذه الـخـاصـيـة مـغـلـقـة الأن . ";
                }
            }elseif($cc[1] == "reacts"){
                if($settings["auto_reacts"]){
                    if(intval($cc[3])){
                        $users[$userId]["cmd"] = "";
                        file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
                        if(isset($auto[$cc[2]])){
                            if($auto[$cc[2]]["user"] == $userId){
                                $auto[$cc[2]]["auto_reacts"] = intval($cc[3]);
                                file_put_contents("data/auto.json",json_encode($auto, JSON_PRETTY_PRINT));
                                $response = "- تـم تـعـديـل عـدد الـتـفـاعـلات إلـى (".$cc[3].") .";
                            }else{
                                $response = "- تـم إضـافـة الـقـنـاة بـواسـطـة شـخـص آخـر .";
                            }
                        }else{
                            $c = array("channel"=>$cc[2], "auto_views"=>0, "auto_reacts_vip"=>0, "auto_reacts"=>intval($cc[3]), "user"=>$userId);
                            $auto[$cc[2]] = $c;
                            file_put_contents("data/auto.json",json_encode($auto, JSON_PRETTY_PRINT));
                            $response = "- تـم إضـافـة الـقـنـاة بـنـجـاح ، عـدد الـتـفـاعـلات (".$cc[3].") . ";
                        }
                    }else{
                        $response = "- الـرجـاء إرسـال رقـم . ";
                    }
                }else{
                    $response = "- هـذه الـخـاصـيـة مـغـلـقـة الأن . ";
                }
            }elseif($cc[1] == "reacts_vip"){
                if($settings["auto_reacts_vip"]){
                    if(intval($cc[3])){
                        $users[$userId]["cmd"] = "";
                        file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
                        if(isset($auto[$cc[2]])){
                            if($auto[$cc[2]]["user"] == $userId){
                                $auto[$cc[2]]["auto_reacts_vip"] = intval($cc[3]);
                                file_put_contents("data/auto.json",json_encode($auto, JSON_PRETTY_PRINT));
                                $response = "- تـم تـعـديـل عـدد الـتـفـاعـلات إلـى (".$cc[3].") .";
                            }else{
                                $response = "- تـم إضـافـة الـقـنـاة بـواسـطـة شـخـص آخـر .";
                            }
                        }else{
                            $c = array("channel"=>$cc[2], "auto_views"=>0, "auto_reacts"=>0, "auto_reacts_vip"=>intval($cc[3]), "user"=>$userId);
                            $auto[$cc[2]] = $c;
                            file_put_contents("data/auto.json",json_encode($auto, JSON_PRETTY_PRINT));
                            $response = "- تـم إضـافـة الـقـنـاة بـنـجـاح ، عـدد الـتـفـاعـلات (".$cc[3].") . ";
                        }
                    }else{
                        $response = "- الـرجـاء إرسـال رقـم . ";
                    }
                }else{
                    $response = "- هـذه الـخـاصـيـة مـغـلـقـة الأن . ";
                }
            }
            $keyboard = [
            'resize_keyboard' => true,
            'selective' => true,
            'one_time_keyboard' => true,
            'inline_keyboard' => [
                [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/auto']],
            ]];
        }
        $encodedKeyboard = json_encode($keyboard);
        if($callback_update){
            $parameters =
            array(
                'chat_id' => $chatId,
                'text' => $response,
                'message_id' => $message_id,
                "parse_mode"=>"markdown",
                'reply_markup' => $encodedKeyboard,
                "disable_web_page_preview"=>"true"
            );
            $tele->send('editMessageText', $parameters);
        }else{
            $parameters =
            array(
                'chat_id' => $chatId,
                'text' => $response,
                "parse_mode"=>"markdown",
                'reply_markup' => $encodedKeyboard,
                "disable_web_page_preview"=>"true"
            );
            $tele->send('sendMessage', $parameters);
        }
    }
    
}
//made by @A_5_5_B


echo("done");


?>