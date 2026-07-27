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
if ($_SERVER['REQUEST_METHOD'] == 'POST'){

    $data = json_decode(file_get_contents("php://input"));
    
    if(isset($data->telephone) && isset($data->password)){
        $tel = $data->telephone;
        $mdp = sha1(md5($data->password));
        // var_dump($tel);
        // Vérification si les données ne sont pas vides
        if(!empty($tel) && !empty($mdp)){
            $dataPro = $function->getByElement('locataire', 'telephone_locataire', $tel);
            // var_dump($dataPro);
            if (!empty($dataPro)) {
                // Vérifier si le mot de passe correspond
                if ($dataPro['password_locataire'] == $mdp) {
                    echo json_encode(['success' => true, 'message' => 'Authentification réussie', 'locataire' => $dataPro]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Mot de passe incorrect !']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Numéro de telephone incorrect !']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Numéro de téléphone ou mot de passe manquant']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Données manquantes']);
    }
}elseif($_SERVER['REQUEST_METHOD'] == 'PUT'){
    
    if(isset($params) && !empty($params)){
        $id = $params;
        
        $data = json_decode(file_get_contents("php://input"));
        $dataModif = [
            "nom_locataire" => $data->name,
            "telephone_locataire" => $data->tel,
            "profession_locataire" => $data->profession,
            "id_locataire" => $id
        ];
        if(empty($data->name) || empty($data->tel) || empty($data->profession)){
            echo json_encode(['success' => false, 'message' => 'Données manquantes !!!']);
        }else{
            if($function->update("locataire", $dataModif)){
                echo json_encode(['success' => true, 'message' => 'Modification effectuée avec succes']);
            }else{
                echo json_encode(['success' => false, 'message' => 'Problème inconnu !!!']);
            }
        }   
        // echo json_encode($dataModif);
    }
    
}else{
    http_response_code(400);
    echo json_encode(['error' => 'Mauvaise method de requette']);
    exit;
}
?>
