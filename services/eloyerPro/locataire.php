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
            $resultData = $function->getLocatairePro($id);
            
            // Retourner la réponse sous forme de JSON
            echo json_encode(['success' => true, 'locataires' => $resultData]);
        } else {
            // Si l'ID du propriétaire est manquant
            echo json_encode(['success' => false, 'message' => 'ID du propriétaire manquant']);
        }
    }
        
}elseif(isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $datas = json_decode(file_get_contents("php://input"));
    
    $dataLocataire = [
        "code_locataire" => $function->generateCode("locataire", "code_locataire", "LOC-", 7),
        "pro_id" => $datas->pro_id,
        "nom_locataire" => $datas->nom,
        "telephone_locataire" => $datas->telephone,
        "profession_locataire" => $datas->profession,
        "password_locataire" => sha1(md5("LOC-2025")),
        "date_created" => date("Y-m-d H:i:s")
        ];
        
        if($function->verifs("locataire", "telephone_locataire", "pro_id", $datas->telephone, $datas->pro_id)){
            echo json_encode(['success' => false, 'message' => 'Ce locataire existe déjà chez vous !!!']);
        }elseif($function->verifs("appart", "id_appart", "status", $datas->appart_id, 1)){
            echo json_encode(['success' => false, 'message' => 'Ce bien est déjà occupé !!!']);
        }else{
            if($function->contientValeurVide($dataLocataire)){
                echo json_encode(['success' => false, 'message' => 'Données manquantes']);
            }elseif($locataireId = $function->insertWithLastId("locataire", $dataLocataire)){
                $dataLocation = [
                    "code_location" => $function->generateCode("location", "code_location", "LOCAT-", 5),
                    "appart_id" => $datas->appart_id,
                    "locataire_id" => $locataireId,
                    "caution_location" => $datas->caution,
                    "date_created" => date("Y-m-d H:i:s")
                    ];
                
                if($function->contientValeurVide($dataLocation)){
                    echo json_encode(['success' => false, 'message' => 'Données de location manquantes']);
                }elseif($locationId = $function->insertWithLastId("location", $dataLocation)){
                    // ici nous allons changer l'etat de la maison
                    $function->update("appart", [
                        "status" => 1,
                        "id_appart" => $datas->appart_id
                        ]);
                    
                    $montLoc = $function->getItem("appart", "prix_appart", "id_appart", $datas->appart_id);    
                    $dateFin = $function->calculerDateFin(date('Y-m-d'), $datas->avances);
                    // var_dump($dateFin);
                    $dataLoyer = [
                        "code_loyer" => $function->generateCode("paiement_loyer", "code_loyer", "LOY-", 7),
                        "location_id" => $locationId,
                        "montant_loyer" => ($montLoc * $datas->avances),
                        "nombre_mois" => $datas->avances,
                        "mode_paiement" => 2,
                        "date_debut" => date('Y-m-d'),
                        "date_fin" => $dateFin,
                        "status" => 1
                    ];
                
                    if($function->contientValeurVide($dataLoyer)){
                        echo json_encode(['success' => false, 'message' => 'Données de location manquantes']);
                    }elseif($function->insert("paiement_loyer", $dataLoyer)){
                        echo json_encode(['success' => true, 'message' => 'Locataire ajoutée avec succes !']);
                    }else{
                        echo json_encode(['success' => false, 'message' => 'Problème inconnu !!!']);
                    }
                    
                }
                
            }
        }
}else {
    // Si la méthode n'est pas GET
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    
}