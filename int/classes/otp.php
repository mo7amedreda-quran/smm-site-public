<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sendMail($arr){
  global $conn,$settings;
  
  if($settings["telegram_bot"] == 2 && (in_array($settings["admin_mail"],$arr["mail"]) || $settings["admin_mail"] == $arr["mail"])){
      sendTelegram($arr);
  }

  try {
      $mail = new PHPMailer(true); 
      $mail->SMTPDebug = 0;
      //$mail->isSMTP();
      $mail->Timeout =   60;
      $mail->Host = $settings["smtp_server"];
      $mail->SMTPAuth = true;
      $mail->Username = $settings["smtp_user"];
      $mail->Password = $settings["smtp_pass"];
    if( $settings["smtp_protocol"] != 0 ):
      $mail->SMTPSecure = $settings["smtp_protocol"];
    endif;
      $mail->Port = $settings["smtp_port"];

      $mail->SetLanguage("en", "phpmailer/language");
      $mail->CharSet  ="utf-8";
      $mail->Encoding="base64";
      $mail->SMTPKeepAlive = true;
      $mail->setFrom($settings["smtp_user"], $settings["site_title"]);
      if( is_array($arr["mail"]) ):
        foreach ($arr["mail"] as $goMail) {
          $mail->ClearAddresses();
          $mail->addAddress($goMail);
          $mail->isHTML(true);
          $mail->Subject = $arr["subject"];
          $mail->Body    = $arr["body"];
          $mail->send();
        }
      else:
        $mail->addAddress($arr["mail"]);
        $mail->isHTML(true);
        $mail->Subject = $arr["subject"];
        $mail->Body    = $arr["body"];
        $mail->send();
      endif;
        
      return 1;
  } catch (Exception $ee) {
    try{
        if( is_array($arr["mail"]) ):
            foreach ($arr["mail"] as $goMail) {
                $to = $goMail.",";
            }
            $to = substr($to, 0, -1);
        else:
            $to = $arr["mail"];
        endif;
        $subject = $arr["subject"];
        
        $message = $arr["body"];
        
        // Always set content-type when sending HTML email
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        
        // More headers
        $headers .= 'From: <'.$settings["smtp_user"].'>' . "\r\n";
        //$headers .= 'Cc: '.$settings["smtp_user"].'' . "\r\n";
        
        mail($to,$subject,$message,$headers);
        return 1;
    } catch (Exception $e) {
        return 0;
    }
  }
  

}

function sendTelegram($arr){
  global $conn,$settings;
  
  try{
  
        $url = "https://api.telegram.org/bot".$settings["telegram_token"]."/sendMessage";
        $curld = curl_init();
        curl_setopt($curld, CURLOPT_POST, true);
        $data =
        array(
            'chat_id' => $settings["telegram_userid"],
            'text' => $arr["subject"]."\n\n".$arr["body"]
        );
        if($data != null){
            array_merge($data,array("parse_mode"=>"markdown","disable_web_page_preview"=>"true"));
            curl_setopt($curld, CURLOPT_POSTFIELDS, $data);
        }
        curl_setopt($curld, CURLOPT_URL, $url);
        curl_setopt($curld, CURLOPT_RETURNTRANSFER, true);
        $output = curl_exec($curld);
        curl_close($curld);
  } catch (Exception $ee) {
        file_get_contents("https://api.telegram.org/bot".$settings["telegram_token"]."/sendMessage?chat_id=".$settings["telegram_userid"]."&text=".$arr["body"]);
  }
}