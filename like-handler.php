<?php

//Директория connectors/like
require_once dirname(__DIR__).'/config.core.php';
require_once MODX_CORE_PATH . 'model/modx/modx.class.php';

$modx = new modX();
$modx->initialize('web');
$modx->getService('error', 'error.modError', '', '');

$state = isset($_SESSION['like']) && $_SESSION['like']? 1:0;
$resource_id = intval($_REQUEST["resource_id"]);

$resource = $modx->getObject("modResource", $resource_id);
if(!$resource){
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        "error" => "Resource not found."    
    ], JSON_UNESCAPED_UNICODE);
    
    exit;
}

$like = intval($resource->getTVvalue("like"));

if(!$state){
    $like += 1;
    $resource->setTVvalue("like", $like);
    $resource->save();
    $_SESSION['like'] = 1;
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    "count" => $like    
], JSON_UNESCAPED_UNICODE);
exit;