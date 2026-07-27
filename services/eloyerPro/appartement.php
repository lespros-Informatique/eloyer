<?php
$function = new Functions();
// Clé secret
$secret_key = "eLoyer-f868d7dc-610c-45f1-a5ae-8f8788c61fd0";
if($_SERVER['REQUEST_METHOD'] == 'GET'){
        // Récupérer les en-tête de la requête
    $headers = getallheaders();
    
    // Vérifier la clé secrète dans l'en-tête
    if(!$function->verify_secret_key($headers, $secret_key)){
        echo json_encode(['success'=> false, 'message' => 'Clé secrète invalide']);
        exit();
    }
    
    // Verifier le lien qui vient maintenant
    if(isset($params) && !empty($params)){ // get biens of propretaire
    
        $id = $params;
        
        if(!empty($id)){
                    
            $resultData = $function->getAppartementPro($id);
            
            // Retourner la réponse sous forme de JSON
            echo json_encode(['success' => true, 'appartements' => $resultData]);
        } else {
            // Si l'ID du propriétaire est manquant
            echo json_encode(['success' => false, 'message' => 'ID du propriétaire manquant']);
        }
    }
        
}elseif(isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents("php://input"));
    
    $insertData = [
        "code_appart" => $function->generateCode("appart", "code_appart", "APP-", 7),
    	"pro_id" => $data->pro_id,
        "type_appart_id" => $data->type,
        "libelle_appart" => $data->libelle,
        "prix_appart" => $data->prix,
        "situation_appart" => $data->situation,
        "description_appart" => $data->description
        ];
        
    if(empty($data)){
        echo json_encode(['success' => false, 'message' => 'Aucune données reçues !']);
    }elseif($function->verifs("appart", "libelle_appart", "type_appart_id", $data->libelle, $data->type)){
        echo json_encode(['success' => false, 'message' => 'Ce bien à déjà été ajouté !']);
    }elseif($function->insert("appart", $insertData)){
        echo json_encode(['success' => true, 'message' => 'Votre bien a été ajouté avec succes !']);
    }else{
        echo json_encode(['success' => false, 'message' => 'Probleme inconnu, veuillez reprendre !']);
    }
}else {
    // Si la méthode n'est pas GET
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    
}