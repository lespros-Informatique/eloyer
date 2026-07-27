<?php
// var_dump($_SERVER['REQUEST_METHOD']);

// echo "On est là , Authentification";
$function = new Functions();
// clé secret à verifier dans l'entête de la requette
$secret_key = "eLoyer-f868d7dc-610c-45f1-a5ae-8f8788c61fd0";

// Récupérer les en-tête de la requête
$headers = getallheaders();

// Vérifier la clé secrète dans l'en-tête
if(!$function->verify_secret_key($headers, $secret_key)){
    echo json_encode(['success'=> false, 'message' => 'Clé secrète invalide']);
    exit();
}


if($_SERVER['REQUEST_METHOD'] == 'GET'){
    
    if(isset($params) && !empty($params)){ // get biens of propretaire
        
        if(empty($params)){
            echo json_encode(['success'=> false, 'message'=> 'Donnée manquante !!!']);
        }else{
            $data = $function->getAllDiscussion($params);
            echo json_encode(['success'=> true, 'discussions'=> $data]);
        }
    }
}else{
    http_response_code(400);
    echo json_encode(['error' => 'Mauvaise method de requette']);
    exit;
}