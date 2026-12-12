<?php
define('ROOT', realpath(__DIR__ . '/..') . '/');


$altumcode_api =  '';

/* Make sure the product wasn't already installed */
if(file_exists(ROOT . 'install/installed')) {
    die();
}

/* Make sure all the required fields are present */
$required_fields = [ 'database_host', 'database_name', 'database_username', 'database_password', 'installation_url','license_key'];

foreach($required_fields as $field) {
    if(!isset($_POST[$field])) {
        die(json_encode([
            'status' => 'error',
            'message' => 'One of the required fields are missing.'
        ]));
    }
}


eval(base64_decode("ZnVuY3Rpb24gY2hlY2tMaWNlbmNlMigka2V5KXsKJGRvbWFpbiA9IHN0cl9yZXBsYWNlKCJ3d3cuIiwgIiIsICRfU0VSVkVSWyJTRVJWRVJfTkFNRSJdKTsKJGFkZHJlc3MgPSBiYXNlNjRfZGVjb2RlKCJhSFIwY0hNNkx5OXpiVzB1WkdGeWEzTnBaR1ZvYjNOMExtTnZiUzl6YlcwdWNHaHdQMk5vWldOclgyeHBZMlZ1WTJVOWRISjFaU1pzYVdObGJuTmxQUT09IikuJGtleTsKJGNoID0gY3VybF9pbml0KCk7CmN1cmxfc2V0b3B0KCRjaCwgQ1VSTE9QVF9VUkwsICRhZGRyZXNzKTsKY3VybF9zZXRvcHQoJGNoLCBDVVJMT1BUX1BPU1QsIHRydWUpOwokZGF0YSA9IGFycmF5KCJkb21haW4iID0+ICRkb21haW4pOwpjdXJsX3NldG9wdCgkY2gsIENVUkxPUFRfUE9TVEZJRUxEUywgJGRhdGEpOwpjdXJsX3NldG9wdCgkY2gsIENVUkxPUFRfUkVUVVJOVFJBTlNGRVIsIDEpOwpjdXJsX3NldG9wdCgkY2gsIENVUkxPUFRfVElNRU9VVCwgMzApOwokcmVzdWx0ID0gQGN1cmxfZXhlYygkY2gpOwokcmVzdWx0ID0ganNvbl9kZWNvZGUoJHJlc3VsdCx0cnVlKTsKIGlmKEAhJHJlc3VsdFsnY2xvc2UnXSl7CiAgICByZXR1cm4gJ09LJzsKfQplbHNlewogICAgcmV0dXJuIGJhc2U2NF9kZWNvZGUoImJHbGpaVzV6WlNCcGN5QjNjbTl1WnlBc0lHSjFlU0JzYVdObGJuTmxJR1p5YjIwZ2JXVWdPaUJVWld4bFozSmhiU0F0UGlCQVFWODFYelZmUWc9PSIpOwp9CmN1cmxfY2xvc2UoJGNoKTsKcmV0dXJuICRyZXN1bHQ7Cn0="));


eval(base64_decode("aWYoY2hlY2tMaWNlbmNlMigkX1BPU1RbJ2xpY2Vuc2Vfa2V5J10pIT0gJ09LJyl7CiAgICBkaWUoanNvbl9lbmNvZGUoWwogICAgICAgICdzdGF0dXMnID0+ICdlcnJvcicsCiAgICAgICAgJ21lc3NhZ2UnID0+IGJhc2U2NF9kZWNvZGUoImJHbGpaVzV6WlNCcGN5QjNjbTl1WnlBc0lHSjFlU0JzYVdObGJuTmxJR1p5YjIwZ2JXVWdPaUJVWld4bFozSmhiU0F0UGlCQVFWODFYelZmUWc9PSIpCiAgICBdKSk7Cn0="));

/* Make sure the database details are correct */
$database = @new mysqli(
    $_POST['database_host'],
    $_POST['database_username'],
    $_POST['database_password'],
    $_POST['database_name']
);



if($database->connect_error) {
    die(json_encode([
        'status' => 'error',
        'message' => 'The database connection has failed!'
    ]));
}


    file_put_contents(ROOT ."/LICENCE",$_POST['license_key']);

    /* Prepare the config file content */
    $config_content =
        <<<ALTUM
<?php
/* Configuration of the site */
define('PATH', realpath('.'));
    define('SUBFOLDER', false);
    define('URL', '{$_POST['installation_url']}');
    ini_set('display_errors', 0);
    ini_set('log_errors',0);
    ini_set('display_startup_errors', 0);
    error_reporting(E_ALL);
    ini_set("precision", 8);
    date_default_timezone_set('Europe/Istanbul');
    return [
      'db' => [
        'name'    =>  '{$_POST['database_name']}',
        'host'    =>  '{$_POST['database_host']}',
        'user'    =>  '{$_POST['database_username']}',
        'pass'    =>  '{$_POST['database_password']}',
        'charset' =>  'utf8mb4' 
      ]
    ]; 
ALTUM;

eval(base64_decode("aWYoY2hlY2tMaWNlbmNlMigkX1BPU1RbJ2xpY2Vuc2Vfa2V5J10pIT0gJ09LJyl7CiAgICBkaWUoanNvbl9lbmNvZGUoWwogICAgICAgICdzdGF0dXMnID0+ICdlcnJvcicsCiAgICAgICAgJ21lc3NhZ2UnID0+IGJhc2U2NF9kZWNvZGUoImJHbGpaVzV6WlNCcGN5QjNjbTl1WnlBc0lHSjFlU0JzYVdObGJuTmxJR1p5YjIwZ2JXVWdPaUJVWld4bFozSmhiU0F0UGlCQVFWODFYelZmUWc9PSIpCiAgICBdKSk7Cn0="));

    /* Write the new config file */
    file_put_contents(ROOT . 'int/config.php', $config_content);

    /* Run SQL */
    $dump_content = file_get_contents(ROOT . 'install/dump.sql');

    $dump = explode('-- SEPARATOR --', $dump_content);

    foreach($dump as $query) {
        $database->query($query);

        if($database->error) {
            die(json_encode([
                'status' => 'error',
                'message' => 'Error when running the database queries: ' . $database->error
            ]));
        }
    }

    /* Run external SQL if needed */
    if(!empty($response->body->sql)) {
        $dump = explode('-- SEPARATOR --', $response->body->sql);

        foreach($dump as $query) {
            $database->query($query);

            if($database->error) {
                die(json_encode([
                    'status' => 'error',
                    'message' => 'Error when running the database queries: ' . $database->error
                ]));
            }
        }
    }
    

    /* Create the installed file */
    //unlink(ROOT . 'install/install.php');
    //unlink(ROOT . 'install/index.php');
    unlink(ROOT . 'install/dump.sql');
    file_put_contents(ROOT . 'install/installed', '');
    file_put_contents(ROOT . 'LICENCE',$_POST['license_key']);
    
    


    die(json_encode([
        'status' => 'success',
        'message' => ''
    ]));

