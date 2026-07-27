<?php
$function = new Functions();
// Clé secret
$secret_key = "eLoyer-f868d7dc-610c-45f1-a5ae-8f8788c61fd0";
// Vérifier la clé secrète dans l'en-tête
$headers = getallheaders();
if(!$function->verify_secret_key($headers, $secret_key)){
    echo json_encode(['success'=> false, 'message' => 'Clé secrète invalide']);
    exit();
}


if(isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] == 'PUT'){
    
        if(isset($params) && !empty($params)){
        $id = $params;
        
        $data = json_decode(file_get_contents("php://input"));
        $dataPasswordModif = [
            "password_locataire" => sha1(md5($data->newPassword)),
            "id_locataire" => $id
        ];
        if(empty($data->oldPassword) || empty($data->newPassword) || empty($id)){
            echo json_encode(['success' => false, 'message' => 'Données manquantes !!!']);
        }else{
            if(!$function->verif("locataire", "password_locataire", sha1(md5($data->oldPassword)))){
                echo json_encode(['success' => false, 'message' => 'Ancien mot de passe incorrect !!!']);
            }elseif($function->update("locataire", $dataPasswordModif)){
                echo json_encode(['success' => true, 'message' => 'Modification effectuée avec succes']);
            }else{
                echo json_encode(['success' => false, 'message' => 'Problème inconnu !!!']);
            }
        }   
        // echo json_encode($dataModif);
    }
        
}