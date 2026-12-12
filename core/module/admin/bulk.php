<?php


  if( $user["access"]["child_panels"] != 1  ):
    header("Location:".site_url("admin"));
    exit();
  endif;


  if( $_SESSION["client"]["data"] ):
    $data = $_SESSION["client"]["data"];
    foreach ($data as $key => $value) {
      $$key = $value;
    }
    unset($_SESSION["client"]);
  endif;

      $language       = $conn->prepare("SELECT * FROM languages where default_language=:defualt") ;
    $language       -> execute(array('defualt'=> 1));
    $language       = $language->fetch(PDO::FETCH_ASSOC);

   $default_language_code = $language['language_code'];


    $services       = $conn->prepare("SELECT * FROM services ") ;
    $services       -> execute(array());
    $services_f       = $services->fetchAll(PDO::FETCH_ASSOC);


$services=[];
foreach($services_f as $service){
	
	
	$description_lang = json_decode($service['description_lang'],true);
	$service['service_description'] = trim($description_lang[$default_language_code])?:$service['service_description'] ;
	
	$name_lang = json_decode($service['name_lang'],true);
	$service['service_name'] = trim($name_lang[$default_language_code])?:$service['service_name'] ;
	$services[] = $service;
}
    
    require admin_view('bulk');


  if( $_POST) :

        
    $services = $_POST["service"];

        foreach ($services as $id => $value):


    $current_service       = $conn->prepare("SELECT * FROM services where service_id=:id") ;
    $current_service       -> execute(array('id'=>$id));
    $current_service       = $current_service->fetch(PDO::FETCH_ASSOC);
	
$current_description_lang = json_decode($current_service['description_lang'],true);
$current_description_lang[$default_language_code] = $_POST["desc-$id"] ;

$current_name_lang = json_decode($current_service['name_lang'],true);
$current_name_lang[$default_language_code] = $_POST["name-$id"] ;

$new_description_lang = json_encode($current_description_lang);

$new_name_lang = json_encode($current_name_lang);

            $update = $conn->prepare("UPDATE services SET name_lang=:name_lang, service_min=:min, service_max=:max, service_price=:price , description_lang=:description_lang WHERE service_id=:id ");
            $update->execute(array("description_lang" => $new_description_lang, "price" => $_POST["price-$id"], "max" =>$_POST["max-$id"], "min" => $_POST["min-$id"] , "name_lang" => $new_name_lang, "id" => $id ));

echo  $_POST["name-$id"] ;
if( $update ):
                header("Location:" . site_url("admin/bulk"));
                    $_SESSION["client"]["data"]["success"] = 1;
                    $_SESSION["client"]["data"]["successText"] = "Successful";
              else:
                $errorText  = "Failed";
                $error      = 1;
	header("Location:" . site_url("admin/bulk"));	

	            endif;


endforeach;
        
endif;





$max  = "$max-$id";
$min  = "$min-$id";
$price  = "$price-$id";
$desc  = "$desc-$id";
$name = "$name-$id";