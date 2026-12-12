<?php
/* Configuration of the site */
define('PATH', realpath('.'));
    define('SUBFOLDER', false);
    define('URL', 'https://smmalmasry.xyz');
    ini_set('display_errors', 0);
    ini_set('log_errors',0);
    ini_set('display_startup_errors', 0);
    error_reporting(E_ALL);
    ini_set("precision", 8);
    date_default_timezone_set('Europe/Istanbul');
    return [
      'db' => [
        'name'    =>  'CHANGE_ME',
        'host'    =>  'CHANGE_ME',
        'user'    =>  'CHANGE_ME',
        'pass'    =>  'CHANGE_ME',
        'charset' =>  'utf8mb4' 
      ]
    ]; 