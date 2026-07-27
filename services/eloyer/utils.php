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

// Vérification des données d'authentification
if ($_SERVER['REQUEST_METHOD'] == 'PUT'){

    $data = json_decode(file_get_contents("php://input"));
    
    if(isset($params) && !empty($params)){
        $dataMessage = [
            "OneSignalId"=>$data->token,
            "id_locataire"=>$params,
        ];
        
        if($function->update("locataire", $dataMessage)){
            echo json_encode(['success'=> true, 'message' => 'OneSignal Id mis à jour']);
        }else{
            echo json_encode(['success'=> false, 'message' => 'Problème inconnu, Veuillez réessayer !']);
        }
    }else{
        echo json_encode(['success'=> false, 'message'=> 'Donnée manquante !!!']);
    }
}