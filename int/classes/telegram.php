<?php


class Telegram
{
    public $token;
    public function __construct($token) {
        $this->token = $token;
    }
    
    
    public function getMe(){
        return $this->send('getMe');
    
    }
    
    
    public function setWebhook($url){
        return $this->send('setWebhook?url='.$url);
    
    }
    
    
    public function deleteWebhook(){
        return $this->send('deleteWebhook');
    
    }
    
    
    public function sendMessage($chatId,$text,$data=null){
        $parameters =
        array(
            'chat_id' => $chatId,
            'text' => $text
        );
        if($data != null){
            array_merge($parameters,$data);
        }
        return $this->send('sendMessage?disable_web_page_preview=true&parse_mode=markdown', $parameters);
    
    }
    
    
    public function sendDocument($chatId,$path,$data=null){
        $f = $path;
        $finfo = finfo_file(finfo_open(FILEINFO_MIME_TYPE), $f);
        $cFile = new CURLFile($f, $finfo);
        $parameters =
        array(
            'chat_id' => $chatId,
            'document' => $cFile
        );
        if($data != null){
            array_merge($parameters,$data);
        }
        return $this->send('sendDocument', $parameters);
    
    }
    
    
    public function sendPhoto($chatId,$path,$data=null){
        $f = $path;
        $finfo = finfo_file(finfo_open(FILEINFO_MIME_TYPE), $f);
        $cFile = new CURLFile($f, $finfo);
        $parameters =
        array(
            'chat_id' => $chatId,
            'photo' => $cFile
        );
        if($data != null){
            array_merge($parameters,$data);
        }
        return $this->send('sendPhoto', $parameters);
    
    }
    
    
    /*public function sendMessage($chatId,$text,$data=null){
        $parameters =
        array(
            'chat_id' => $chatId,
            'text' => $text
        );
        if($data != null){
            array_merge($parameters,$data);
        }
        return $this->send('sendMessage', $parameters);
    
    }*/
    
    
    
    public function send($method, $data=array()){
        $url = "https://api.telegram.org/bot".$this->token."/".$method;
        if (!$curld = curl_init()) {
          exit;
        }
        curl_setopt($curld, CURLOPT_POST, true);
        array_merge($data,array("parse_mode"=>"markdown","disable_web_page_preview"=>"true"));
        curl_setopt($curld, CURLOPT_POSTFIELDS, $data);
        curl_setopt($curld, CURLOPT_URL, $url);
        curl_setopt($curld, CURLOPT_RETURNTRANSFER, true);
        $output = curl_exec($curld);
        curl_close($curld);
        return json_decode($output,true);
    }
    
    
}




// bot developed by 𝗠𝗮𝗛𝗠𝗼𝘂𝗗 "🇪🇬" ~> @A_5_5_B









?>