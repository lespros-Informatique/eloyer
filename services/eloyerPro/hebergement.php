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
            $resultData = $function->getHebergements($id);
            $paiemantData = $function->getAllByElementWithORDER("paiement", "heberge_id", $resultData['id_heberge'], "id_paiement");
            
            // Retourner la réponse sous forme de JSON
            echo json_encode(['success' => true, 'hebergement' => $resultData, 'paiements' => $paiemantData]);
        } else {
            // Si l'ID du propriétaire est manquant
            echo json_encode(['success' => false, 'message' => 'ID du propriétaire manquant']);
        }
    }
        
}elseif(isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] == 'POST') {
    // $data doit contenir id_heberge, montant_heberge et le nombre d'année voulant payer
    $data = json_decode(file_get_contents("php://input"));
    
    $montant = $data->prix * $data->annee;
    
    $checkOut = $function->checkOutWave($montant);
    
    // $checkOut['id'];

    $nbreMois = $data->annee * 12;
    $insertData = [
        "code_paiement" => $checkOut['id'],
    	"heberge_id" => $data->id_heberge,
    	"mode_paiement" => 1,
    	"montant_paiement" => $checkOut['amount'],
    	"nombre_annee_payer" => $data->annee,
    	"date_debut" => $function->dateActuelle($checkOut['when_created']),
    	"date_fin" => $function->calculerDateFinWithHours($checkOut['when_created'], $nbreMois),
        ];;
    
    if(empty($data)){
        echo json_encode(['success' => false, 'message' => 'Aucune données reçues !']);
    }elseif($function->verif("paiement", "code_paiement", $checkOut['id'])){
        echo json_encode(['success' => false, 'message' => 'Problème de doublon de transaction !']);
    }elseif($checkOut['checkout_status'] == 'open' && $checkOut['payment_status'] == 'processing'){
        if($function->insert("paiement", $insertData)){
            echo json_encode(['success' => true, 'urlWave' => $checkOut['wave_launch_url']]);
        }else{
            echo json_encode(['success' => false, 'message' => 'Souscis lors de l\'enregistrement !']);
        }
        
    }else{
        echo json_encode(['success' => false, 'message' => 'Probleme inconnu, veuillez réessayer s\'il vous plait !']);
    }
}else {
    // Si la méthode n'est pas GET
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    
}