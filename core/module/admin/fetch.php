<?php

if($_POST){
$api_id = $_POST['id'];


       $languages   = $conn->prepare("SELECT * FROM languages");
        $languages->execute(array("default"=>1));
        $languages   = $languages->fetchAll(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("SELECT * FROM service_api WHERE id = :id");
$stmt->execute(array(':id' => $api_id));
$api_details = $stmt->fetch(PDO::FETCH_ASSOC);

$api_url_base = explode("/api", $api_details["api_url"])[0];

if($api_url_base == 'https://venro.ru'){
	$services_page_url = "$api_url_base/shop";
}
else{
$services_page_url = "$api_url_base/services";
}


$response = HTTP_REQUEST($services_page_url,"",array(""),"GET",0);


//$response = file_get_contents($services_page_url);


// PERFECT PANEL 
$panel_type_1_regex = '!service-description-id-[0-9]+-(.*?)"(\s+|\s|)>([\s\S]*?)<\/div>!';

// SUPER RENTAL
$panel_type_2_regex = '!<tr\s+class="servicetable"[^>]+>\s+<td>(.*?)<\/td>[\s\S]*?(?=pdesc)pdesc="([\s\S]*?(?="))!';

// AIRSMM.COM TYPE PANEL
$panel_type_3_regex = '!data-filter-table-service-id="(.*?)">[\s\S]*?(?:service-description">)([\s\S]*?(?=<\/td>))!';

//  smmxboost.com TYPE PANEL
$panel_type_4_regex = '!id="sDet(.*?)"[\s\S]*?(?:<p>)([\s\S]*?(?=<\/p>))!';

// VINASMM.COM TYPE PANEL
$panel_type_5_regex = '!aria-labelledby="serNo(.*?)Label[\s\S]*?(?:class="modal-body">)([\s\S]*?)<\/div>!';

// RENTAL PANEL
$panel_type_6_regex = '!id="open_details_(.*?)"[\s\S]*?(?:class="modal-body">)([\s\S]*?)<\/div>!';

// SECSERS.COM TYPE PANEL
$panel_type_7_regex = '!id="exampleModal(.*?)"[\s\S]*?(?:class="modal-body">)([\s\S]*?)<\/div>!';

$panel_type_8_regex = '!id="service_desc-(.*?)"[\s\S]*?(?:class="modal-body">)([\s\S]*?)<\/div>!';

$panel_type_9_regex = '!id="serviceDetail(.*?)"[\s\S]*?(?:class="modal-desc")([\s\S]*?>)([\s\S]*?)<\/div>!';

$panel_type_10_regex = '!id="serviceDetail(.*?)"[\s\S]*?(?:id="serviceModalText")([\s\S]*?>)([\s\S]*?)<\/div>!';

// Venro 
$panel_type_11_regex = '!<tr>\s+<td><b>(.*?)<\/b><\/td>\s+<td>(.*?)<\/td>\s+<td>([^"]*?)<\/td>!';



if(preg_match($panel_type_1_regex,$response)){
preg_match_all($panel_type_1_regex,$response,$match);
$array_of_service_ids = $match[1];
$array_of_service_descriptions = $match[3];

$array_of_service_ids_and_descriptions = array();
if(count($array_of_service_ids) == count($array_of_service_descriptions)){
    
for($i = 0;$i < count($array_of_service_ids);$i++){
$array_of_service_ids_and_descriptions[$array_of_service_ids[$i]] = $array_of_service_descriptions[$i];
}
}
}

elseif(preg_match($panel_type_2_regex,$response)){
	

preg_match_all($panel_type_2_regex,$response,$match);

$array_of_service_ids = $match[1];
$array_of_service_descriptions = $match[2];

if(count($array_of_service_ids) == count($array_of_service_descriptions)){

$array_of_service_ids_and_descriptions = array();
for($i = 0;$i < count($array_of_service_ids);$i++){
$array_of_service_ids_and_descriptions[$array_of_service_ids[$i]] = $array_of_service_descriptions[$i];
}
}
}

elseif(preg_match($panel_type_3_regex,$response)){

preg_match_all($panel_type_3_regex,$response,$match);

$array_of_service_ids = $match[1];
$array_of_service_descriptions = $match[2];

if(count($array_of_service_ids) == count($array_of_service_descriptions)){

$array_of_service_ids_and_descriptions = array();
for($i = 0;$i < count($array_of_service_ids);$i++){
$array_of_service_ids_and_descriptions[$array_of_service_ids[$i]] = $array_of_service_descriptions[$i];
}
}
}

elseif(preg_match($panel_type_4_regex,$response)){

	preg_match_all($panel_type_4_regex,$response,$match);
$array_of_service_ids = $match[1];
$array_of_service_descriptions = $match[2];
if(count($array_of_service_ids) == count($array_of_service_descriptions)){

$array_of_service_ids_and_descriptions = array();
for($i = 0;$i < count($array_of_service_ids);$i++){
$array_of_service_ids_and_descriptions[$array_of_service_ids[$i]] = $array_of_service_descriptions[$i];
}
}
}

elseif(preg_match($panel_type_5_regex,$response)){


preg_match_all($panel_type_5_regex,$response,$match);
$array_of_service_ids = $match[1];
$array_of_service_descriptions = $match[2];
if(count($array_of_service_ids) == count($array_of_service_descriptions)){

$array_of_service_ids_and_descriptions = array();
for($i = 0;$i < count($array_of_service_ids);$i++){
$array_of_service_ids_and_descriptions[$array_of_service_ids[$i]] = $array_of_service_descriptions[$i];
}
}
}
elseif(preg_match($panel_type_6_regex,$response)){

preg_match_all($panel_type_6_regex,$response,$match);
$array_of_service_ids = $match[1];
$array_of_service_descriptions = $match[2];
if(count($array_of_service_ids) == count($array_of_service_descriptions)){

$array_of_service_ids_and_descriptions = array();
for($i = 0;$i < count($array_of_service_ids);$i++){
$array_of_service_ids_and_descriptions[$array_of_service_ids[$i]] = $array_of_service_descriptions[$i];
}
}
}

elseif(preg_match($panel_type_7_regex,$response)){


preg_match_all($panel_type_7_regex,$response,$match);
$array_of_service_ids = $match[1];
$array_of_service_descriptions = $match[2];
if(count($array_of_service_ids) == count($array_of_service_descriptions)){

$array_of_service_ids_and_descriptions = array();
for($i = 0;$i < count($array_of_service_ids);$i++){
$array_of_service_ids_and_descriptions[$array_of_service_ids[$i]] = $array_of_service_descriptions[$i];
}
}
}

elseif(preg_match($panel_type_8_regex,$response)){

preg_match_all($panel_type_8_regex,$response,$match);
$array_of_service_ids = $match[1];
$array_of_service_descriptions = $match[2];
if(count($array_of_service_ids) == count($array_of_service_descriptions)){

$array_of_service_ids_and_descriptions = array();
for($i = 0;$i < count($array_of_service_ids);$i++){
$array_of_service_ids_and_descriptions[$array_of_service_ids[$i]] = $array_of_service_descriptions[$i];
}
}
}

elseif(preg_match($panel_type_9_regex,$response)){
preg_match_all($panel_type_9_regex,$response,$match);
$array_of_service_ids = $match[1];
$array_of_service_descriptions = $match[3];
if(count($array_of_service_ids) == count($array_of_service_descriptions)){

$array_of_service_ids_and_descriptions = array();
for($i = 0;$i < count($array_of_service_ids);$i++){
$array_of_service_ids_and_descriptions[$array_of_service_ids[$i]] = $array_of_service_descriptions[$i];
}
}
}

elseif(preg_match($panel_type_10_regex,$response)){
preg_match_all($panel_type_10_regex,$response,$match);
$array_of_service_ids = $match[1];
$array_of_service_descriptions = $match[3];
if(count($array_of_service_ids) == count($array_of_service_descriptions)){

$array_of_service_ids_and_descriptions = array();
for($i = 0;$i < count($array_of_service_ids);$i++){
$array_of_service_ids_and_descriptions[$array_of_service_ids[$i]] = $array_of_service_descriptions[$i];
}
}
}

elseif(preg_match($panel_type_11_regex,$response)){
preg_match_all($panel_type_11_regex,$response,$match);
	
$array_of_service_ids = $match[1];
$array_of_service_descriptions = $match[3];
if(count($array_of_service_ids) == count($array_of_service_descriptions)){

$array_of_service_ids_and_descriptions = array();
for($i = 0;$i < count($array_of_service_ids);$i++){
$array_of_service_ids_and_descriptions[$array_of_service_ids[$i]] = $array_of_service_descriptions[$i];
}
}
}




$services = $conn->prepare("SELECT service_id,api_service FROM services WHERE service_api=:api");
$services->execute(array(
"api" => $api_id
));
$services = $services->fetchAll(PDO::FETCH_ASSOC);
$services = array_group_by($services,"service_id");


foreach($services as $service_id => $service){
$api_service_id = $services[$service_id][0]["api_service"];
$service_description = $array_of_service_ids_and_descriptions[$api_service_id];

if (strpos($service_description, '<div class="modal-body">') !== false) {
    $service_description = explode('<div class="modal-body">', $service_description)[1];
    $service_description = explode('</div>', $service_description)[0];
}

$update = $conn->prepare("UPDATE services SET service_description=:description,description_lang=:description_lang WHERE service_id=:service_id");
$multiDesc = [];

 foreach($languages as $langg){
          $multiDesc[$langg['language_code']] = trim($service_description);
    }

$update->execute(array(
   "service_id" => $service_id,
   "description" => trim($service_description),
   "description_lang"=> json_encode($multiDesc)
));

}


echo 'success';

}