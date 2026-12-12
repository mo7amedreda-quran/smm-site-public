<?php
if($userId == $admin){
    
    
    if (strpos($message, "/admin") === 0){
        $users[$userId]["cmd"] = "";
        file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
        $response = "- مرحبا ".$firstname;
        $response = $response." ,🎉\n\n*- موقع التزويد ~>*\n - الرابط : ".site_url();
        $response = $response."\n - المفتاح : ".$smm->api_key;
        $response = $response."\n - رصيدك : ".$balance->balance;
        $response = $response."\n\n- *أهلا بك فى لوحة تحكم بوت التزويد التلقائى* .";
        $keyboard = [
        'resize_keyboard' => true,
        'selective' => true,
        'one_time_keyboard' => true,
        'inline_keyboard' => [
            [['text' => '👑 الـتـحـكـم فـى الـفـئـات 👑', 'callback_data' => '/a_category'],['text' => '👑 الـتـحـكـم فـى الـخـدمـات 👑', 'callback_data' => '/a_services 0']],
            [['text' => '♻️ الـتـزويـد الـتـلـقـائـى ♻️', 'callback_data' => '/a_auto']],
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
    
    
    if (strpos($message, "/a_auto") === 0){
        $cc = explode(" ",$message);
        if(count($cc) == 1){
            $users[$userId]["cmd"] = "";
            file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
            $response = "- مرحبا ".$firstname;
            $response .= "\n\n - خـدمـة الـمـشـاهـدات : ".$settings["auto_views"]." .\n - خـدمـة الـتـفـاعـلات : ".$settings["auto_reacts"]." .\n - خـدمـة الـتـفـاعـلات الـبـريـمـيـم : ".$settings["auto_reacts_vip"]." .";
            $response = $response."\n\n- *الـتـحـكـم فـى الـتـزويـد الـتـلـقـائـى* .";
            $keyboard = [
            'resize_keyboard' => true,
            'selective' => true,
            'one_time_keyboard' => true,
            'inline_keyboard' => [
                [['text' => '♻️ تـغـيـر خـدمـة الـتـفـاعـلات الـبـريـمـيـم ♻️', 'callback_data' => $message." reacts_vip"]]
                [['text' => '♻️ تـغـيـر خـدمـة الـمـشـاهـدات ♻️', 'callback_data' => $message." views"],['text' => '♻️ تـغـيـر خـدمـة الـتـفـاعـلات ♻️', 'callback_data' => $message." reacts"]],
                [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/admin edit']]
            ]];
        }elseif(count($cc) == 2){
            if($cc[1] == "views"){
                $response = "- مرحبا ".$firstname;
                $response .= "\n\n - لإيقاف الخدمة قم بوضع رقم الخدمة 0 .\n\n *- قـم بإرسـال رقـم الـخـدمـة الـجـديـد . *";
                $users[$userId]["cmd"] = $message;
                file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
            }elseif($cc[1] == "reacts"){
                $response = "- مرحبا ".$firstname;
                $response .= "\n\n - لإيقاف الخدمة قم بوضع رقم الخدمة 0 .\n\n *- قـم بإرسـال رقـم الـخـدمـة الـجـديـد . *";
                $users[$userId]["cmd"] = $message;
                file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
            }elseif($cc[1] == "reacts_vip"){
                $response = "- مرحبا ".$firstname;
                $response .= "\n\n - لإيقاف الخدمة قم بوضع رقم الخدمة 0 .\n\n *- قـم بإرسـال رقـم الـخـدمـة الـجـديـد . *";
                $users[$userId]["cmd"] = $message;
                file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
            }
            $keyboard = [
            'resize_keyboard' => true,
            'selective' => true,
            'one_time_keyboard' => true,
            'inline_keyboard' => [
                [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/a_auto']]
            ]];
        }elseif(count($cc) == 3){
            if($cc[1] == "views"){
                $service = $smm->service($cc[2]);
                if($service){
                    $settings["auto_views"] = $cc[2];
                    file_put_contents("data/settings.json",json_encode($settings, JSON_PRETTY_PRINT));
                    $response .= "*- تـم تـعـديـل رقـم الـخـدمـة بـنـجـاح ✔️. *";
                    $users[$userId]["cmd"] = "";
                    file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
                }else{
                    $response = "*- لـم يـتـم إيـجـاد الـخـدمـة فـى الـسـيـرفـر .*";
                }
            }elseif($cc[1] == "reacts"){
                $service = $smm->service($cc[2]);
                if($service){
                    $settings["auto_reacts"] = $cc[2];
                    file_put_contents("data/settings.json",json_encode($settings, JSON_PRETTY_PRINT));
                    $response .= "*- تـم تـعـديـل رقـم الـخـدمـة بـنـجـاح ✔️. *";
                    $users[$userId]["cmd"] = "";
                    file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
                }else{
                    $response = "*- لـم يـتـم إيـجـاد الـخـدمـة فـى الـسـيـرفـر .*";
                }
            }elseif($cc[1] == "reacts_vip"){
                $service = $smm->service($cc[2]);
                if($service){
                    $settings["auto_reacts_vip"] = $cc[2];
                    file_put_contents("data/settings.json",json_encode($settings, JSON_PRETTY_PRINT));
                    $response .= "*- تـم تـعـديـل رقـم الـخـدمـة بـنـجـاح ✔️. *";
                    $users[$userId]["cmd"] = "";
                    file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
                }else{
                    $response = "*- لـم يـتـم إيـجـاد الـخـدمـة فـى الـسـيـرفـر .*";
                }
            }
            $keyboard = [
            'resize_keyboard' => true,
            'selective' => true,
            'one_time_keyboard' => true,
            'inline_keyboard' => [
                [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/a_auto']]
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
    
    
    if (strpos($message, "/a_category") === 0){
        $cc = explode(" ",$message);
        if(count($cc) == 1){
            $users[$userId]["cmd"] = "";
            file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
            $response = "- مرحبا ".$firstname;
            $response = $response."\n\n- *قـم بـإخـتـيـار الـفـئـة الـمـطـلـوبـة* .";
            $keyb = array();
            $keys = array_keys($category);
            for ($i = 0; $i < count($keys); $i+=2) {
                $key = @$keys[$i];
                $value = @$category[$key];
                $c = array();
                array_push($c,['text' => '- '.$value["name"].' .', 'callback_data' => '/a_category '.$key]);
                $key = @$keys[$i+1];
                $value = @$category[$key];
                if($key){
                    array_push($c,['text' => '- '.$value["name"].' .', 'callback_data' => '/a_category '.$key]);
                }
                array_push($keyb,$c);
            }
            array_push($keyb,[['text' => '⚜️ أضـف فـئـة ⚜️', 'callback_data' => '/a_category add']]);
            array_push($keyb,[['text' => '🔺 رجـوع 🔺', 'callback_data' => '/admin edit']]);
            $keyboard = [
            'resize_keyboard' => true,
            'selective' => true,
            'one_time_keyboard' => true,
            'inline_keyboard' => $keyb];
        }elseif (count($cc) == 2) {
            if($cc[1] == "add"){
                $response = "- مرحبا ".$firstname;
                $response .= "\n\n *- قـم بإرسـال اسـم الـفـئـة .*";
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => [
                    [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/a_category']]
                ]];
                $users[$userId]["cmd"] = $message;
                file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
            }else{
                $response = "- مرحبا ".$firstname;
                $response .= "\n\n *- الإسـم : ".$category[$cc[1]]["name"]." .*";
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => [
                    [['text' => '♻️ تـغـيـر اسـم الـفـئـة ♻️', 'callback_data' => $message." name"],['text' => '⛔️ حـذف الـفـئـة ⛔️', 'callback_data' => $message." delete"]],
                    [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/a_category']]
                ]];
            }
        }elseif (count($cc) == 3) {
            if($cc[1] == "add"){
                $response = "*- تم الإضـافـة بـنـجـاح ✔️.*";
                $users[$userId]["cmd"] = "";
                file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
                $category[time()] = array("name"=>trim(str_replace("_"," ",$cc[2])),"active"=>true);
                file_put_contents("data/category.json",json_encode($category, JSON_PRETTY_PRINT));
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => [
                    [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/a_category']]
                ]];
            }elseif($cc[2] == "name"){
                $response = "- مرحبا ".$firstname;
                $response .= "\n\n *- قـم بإرسـال اسـم الـفـئـة الـجـديـد . *";
                $users[$userId]["cmd"] = $message;
                file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => [
                    [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/a_category']]
                ]];
            }elseif($cc[2] == "delete"){
                $d = false;
                foreach($services as $key=>$value){
                    if($value["category"] == $cc[1]){
                        $d = true;
                        break;
                    }
                }
                if($d){
                    $response = "*-  لا يـمـكـنـك حـذف هـذه الـفـئـة : لأنـه يـوجـد خـدمـات مـرتـبـطـة بـهـا ✔️. *";
                }else{
                    unset($category[$cc[1]]);
                    file_put_contents("data/category.json",json_encode($category, JSON_PRETTY_PRINT));
                    $response = "*-  تم حـذف الـفـئـة بـنـجـاح ✔️. *";
                }
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => [
                    [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/a_category']]
                ]];
            }
        }elseif (count($cc) == 4) {
            if($cc[2] == "name"){
                $response = "*- تم تـغـيـر الاسـم بـنـجـاح ✔️. *";
                $category[$cc[1]]["name"] = trim(str_replace("_"," ",$cc[3]));
                file_put_contents("data/category.json",json_encode($category, JSON_PRETTY_PRINT));
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => [
                    [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/a_category']]
                ]];
            }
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
    
    
    if (strpos($message, "/a_services") === 0){
        $cc = explode(" ",$message);
        if((count($cc) == 1) || (count($cc) == 2)){
            if(count($cc) == 1){
                $i = 0;
                $l = 6;
            }else{
                $i = intval($cc[1]);
                if($i < 0){
                    $i = 0;
                }
                $l = $i + 6;
            }
            if($l >= count($services)){
                $l = count($services) - 1;
            }
            if($i >= count($services)){
                $i = count($services) - 1;
                if(count($services) < 7){
                    $i = 0;
                }
                if(count($services) > 6){
                    $i = count($services) - 6;
                }
            }
            $users[$userId]["cmd"] = "";
            file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
            $response = "- مرحبا ".$firstname;
            $response = $response."\n\n- *قـم بـإخـتـيـار الـخـدمـة الـمـطـلـوبـة* .";
            $keyb = array();
            foreach($services as $key=>$value){
                $c = array();
                array_push($c,['text' => '- '.$value["name"].' .', 'callback_data' => '/a_services 0 '.$key]);
                array_push($keyb,$c);
            }
            array_push($keyb,[['text' => '⬅️لـلـخـلـف', 'callback_data' => '/a_services '.($i-6)],['text' => 'الـتـالـى ➡️', 'callback_data' => '/a_services '.($l+1)]]);
            array_push($keyb,[['text' => '⚜️ أضـف خـدمـة ⚜️', 'callback_data' => '/a_services 0 add']]);
            array_push($keyb,[['text' => '🔺 رجـوع 🔺', 'callback_data' => '/admin edit']]);
            $keyboard = [
            'resize_keyboard' => true,
            'selective' => true,
            'one_time_keyboard' => true,
            'inline_keyboard' => $keyb];
        }elseif (count($cc) == 3) {
            if($cc[2] == "add"){
                $response = "- مرحبا ".$firstname;
                $response .= "\n\n *- قـم بـإخـتـيـار الـفـئـة .*";
                $keyb = array();
                $keys = array_keys($category);
                for ($i = 0; $i < count($keys); $i+=2) {
                    $key = @$keys[$i];
                    $value = @$category[$key];
                    $c = array();
                    array_push($c,['text' => '- '.$value["name"].' .', 'callback_data' => $message.' '.$key]);
                    $key = @$keys[$i+1];
                    $value = @$category[$key];
                    if($key){
                        array_push($c,['text' => '- '.$value["name"].' .', 'callback_data' => $message.' '.$key]);
                    }
                    array_push($keyb,$c);
                }
                array_push($keyb,[['text' => '🔺 رجـوع 🔺', 'callback_data' => '/a_services 0']]);
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => $keyb];
            }else{
                $service = $smm->service($cc[2]);
                if($service){
                    if($service->refill){$s_refill="نعم";}else{$s_refill="لا";}
                    $response = "- *شـرح الـخـدمـة الـمـطـلـوبـة* . 
    
    - *رقـم الـخـدمـة* : ".$cc[2]." .
    - *الإسـم* : ".$services[$cc[2]]['name']." .
    - *الـفـئـة* : ".$category[$services[$cc[2]]['category']]["name"]." .
    - *الـسـعـر* : ".$service->rate." ".$balance->currency." .
    - *الـحـد الأدنـى* : ".$service->min." .
    - *الـحـد الأقـصـى* : ".$service->max." .
    - *ضـمـان يـدوى* : ".$s_refill." .";
                    $keyboard = [
                    'resize_keyboard' => true,
                    'selective' => true,
                    'one_time_keyboard' => true,
                    'inline_keyboard' => [
                        [['text' => '♻️ تـغـيـر اسـم الـخـدمـة ♻️', 'callback_data' => $message." name"],['text' => '♻️ تـغـيـر فـئـة الـخـدمـة ♻️', 'callback_data' => $message." category"]],
                        [['text' => '♻️ تـغـيـر رقـم الـخـدمـة ♻️', 'callback_data' => $message." service"],['text' => '⛔️ حـذف الـخـدمـة ⛔️', 'callback_data' => $message." delete"]],
                        [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/a_services 0']]
                    ]];
                }else{
                    $response = "- لم يتم إيجاد الخدمة فى السيرفر .";
                    $keyboard = [
                    'resize_keyboard' => true,
                    'selective' => true,
                    'one_time_keyboard' => true,
                    'inline_keyboard' => [
                        [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/a_services 0']]
                    ]];
                }
            }
        }elseif (count($cc) == 4) {
            if($cc[2] == "add"){
                $response = "- مرحبا ".$firstname;
                $response .= "\n\n - الـفـئـة : ".$category[$cc[3]]["name"];
                $response .= "\n\n *- قـم بإرسـال رقـم الـخـدمـة .*";
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => [
                    [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/a_services 0']]
                ]];
                $users[$userId]["cmd"] = $message;
                file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
            }elseif($cc[3] == "name"){
                $response = "- مرحبا ".$firstname;
                $response .= "\n\n *- قـم بإرسـال اسـم الـخـدمـة الـجـديـد . *";
                $users[$userId]["cmd"] = $message;
                file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => [
                    [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/a_services 0 '.$cc[2]]]
                ]];
            }elseif($cc[3] == "service"){
                $response = "- مرحبا ".$firstname;
                $response .= "\n\n *- قـم بإرسـال رقـم الـخـدمـة الـجـديـد . *";
                $users[$userId]["cmd"] = $message;
                file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => [
                    [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/a_services 0 '.$cc[2]]]
                ]];
            }elseif($cc[3] == "category"){
                $response = "- مرحبا ".$firstname;
                $response .= "\n\n *- قـم بـإخـتـيـار الـفـئـة الـجـديـدة . *";
                $keyb = array();
                $keys = array_keys($category);
                for ($i = 0; $i < count($keys); $i+=2) {
                    $key = @$keys[$i];
                    $value = @$category[$key];
                    $c = array();
                    array_push($c,['text' => '- '.$value["name"].' .', 'callback_data' => $message.' '.$key]);
                    $key = @$keys[$i+1];
                    $value = @$category[$key];
                    if($key){
                        array_push($c,['text' => '- '.$value["name"].' .', 'callback_data' => $message.' '.$key]);
                    }
                    array_push($keyb,$c);
                }
                array_push($keyb,[['text' => '🔺 رجـوع 🔺', 'callback_data' => '/a_services 0 '.$cc[2]]]);
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => $keyb];
            }elseif($cc[3] == "delete"){
                $response = "- مرحبا ".$firstname;
                $response .= "\n\n *- هـل أنـت مـتـأكـد مـن حـذف هـذه الـخـدمـة ؟ *";
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => [
                    [['text' => '⛔️ حـذف ⛔️', 'callback_data' => $message.' yes']],
                    [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/a_services 0 '.$cc[2]]]
                ]];
            }
        }elseif (count($cc) == 5) {
            if($cc[2] == "add"){
                if(!isset($services[$cc[4]])){
                    $service = $smm->service($cc[4]);
                    if($service){
                        $response = "- مرحبا ".$firstname;
                        $response .= "\n\n - الـفـئـة : ".$category[$cc[3]]["name"];
                        $response .= "\n - رقـم الـخـدمـة : ".$cc[4];
                        $response .= "\n - اسـم الـخـدمـة : ".$service->name;
                        $response .= "\n\n *- قـم بإرسـال اسـم الـخـدمـة بـالـبـوت .*";
                        $users[$userId]["cmd"] = $message;
                        file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
                    }else{
                        $response = "*- لـم يـتـم إيـجـاد الـخـدمـة فـى الـسـيـرفـر .*";
                    }
                }else{
                    $response = "*- الـخـدمـة مـوجـودة بالـفـعـل مـن قـبـل .*";
                }
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => [
                    [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/a_services 0']]
                ]];
            }
            if($cc[3] == "name"){
                $response = "*- تم تـغـيـر الاسـم بـنـجـاح ✔️. *";
                $services[$cc[2]]["name"] = trim(str_replace("_"," ",$cc[4]));
                file_put_contents("data/services.json",json_encode($services, JSON_PRETTY_PRINT));
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => [
                    [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/a_services 0 '.$cc[2]]]
                ]];
            }
            if($cc[3] == "service"){
                $response = "*- تم تـغـيـر رقـم الـخـدمـة بـنـجـاح ✔️. *";
                $services[str_replace(" ","",$cc[4])] = $services[$cc[2]];
                unset($services[$cc[2]]);
                file_put_contents("data/services.json",json_encode($services, JSON_PRETTY_PRINT));
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => [
                    [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/a_services 0 '.$cc[2]]]
                ]];
            }
            if($cc[3] == "category"){
                $response = "*- تم تـغـيـر الـفـئـة بـنـجـاح ✔️. *";
                $services[$cc[2]]["category"] = trim($cc[4]);
                file_put_contents("data/services.json",json_encode($services, JSON_PRETTY_PRINT));
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => [
                    [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/a_services 0 '.$cc[2]]]
                ]];
            }
            if($cc[4] == "yes"){
                unset($services[$cc[2]]);
                file_put_contents("data/services.json",json_encode($services, JSON_PRETTY_PRINT));
                $response = "*-  تم حـذف الـخـدمـة بـنـجـاح ✔️. *";
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => [
                    [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/a_services 0 '.$cc[2]]]
                ]];
            }
        }elseif (count($cc) == 6) {
            if($cc[2] == "add"){
                $response = "*- تم الإضـافـة بـنـجـاح ✔️.*";
                $users[$userId]["cmd"] = "";
                file_put_contents("data/users.json",json_encode($users, JSON_PRETTY_PRINT));
                $services[$cc[4]] = array("name"=>trim(str_replace("_"," ",$cc[5])),"active"=>true,"category"=>$cc[3]);
                file_put_contents("data/services.json",json_encode($services, JSON_PRETTY_PRINT));
                $keyboard = [
                'resize_keyboard' => true,
                'selective' => true,
                'one_time_keyboard' => true,
                'inline_keyboard' => [
                    [['text' => '🔺 رجـوع 🔺', 'callback_data' => '/a_services 0']]
                ]];
            }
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


?>