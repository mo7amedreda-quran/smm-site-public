<?php



$token =  file_get_contents($_SERVER['DOCUMENT_ROOT']."/LICENCE");

if($_GET['token'] == $token ){
    require __DIR__."/cron/protect_balance.php";
    require __DIR__."/cron/spam_activity.php";
    require __DIR__."/cron/refill.php";
    require __DIR__."/cron/dripfeed.php";
    require __DIR__."/cron/balance_alert.php";
    require __DIR__."/cron/api_orders.php";
    require __DIR__."/cron/site_orders.php";
    require __DIR__."/cron/sync.php";
    
    /*
    foreach ( glob(__DIR__.'/cron/*.php') as $cron ) {
      require $cron;
    }
    */
}