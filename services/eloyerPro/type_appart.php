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


if(isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] == 'GET'){
        // Récupérer les en-tête de la requête

    
    // Verifier le lien qui vient maintenant
    if(isset($params) && !empty($params)){ // get biens of propretaire
    
        $id = $params;
        if(!empty($id)){
            // echo 'coool';
            $resultData = $function->getAllByElement("type_appart","pro_id",$id);
            
            // Retourner la réponse sous forme de JSON
            echo json_encode(['success' => true, 'type' => $resultData]);
        } else {
            // Si l'ID du propriétaire est manquant
            echo json_encode(['success' => false, 'message' => 'ID du propriétaire manquant']);
        }
    }
        
}elseif(isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents("php://input"));
    
    $insertData = [
        "libelle_type" => $data->type,
    	"pro_id" => $data->pro_id,
        ];
        
    if(empty($data)){
        echo json_encode(['success' => false, 'message' => 'Aucune données reçues !']);
    }elseif($function->verif("type_appart", "libelle_appart", $data->type)){
        echo json_encode(['success' => false, 'message' => 'Ce type a déjà été ajouté !']);
    }elseif($function->insert("type_appart", $insertData)){
        echo json_encode(['success' => true, 'message' => 'Type ajouté avec succes !']);
    }else{
        echo json_encode(['success' => false, 'message' => 'Probleme inconnu, veuillez réessayer s\'il vous plait !']);
    }
}else {
    // Si la méthode n'est pas GET
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    
}