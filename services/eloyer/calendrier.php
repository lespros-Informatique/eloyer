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
    
    // Verifier le lien qui vient maintenant
    if(isset($params) && !empty($params)){ // get biens of propretaire
    
        $param = $params;
        $year = explode("-", $param)[0];
        $locataireId = explode("-", $param)[1];
        $paiements = $function->getPaidMonthByLocataire($locataireId);
        $mois_payes = [];

        foreach ($paiements as $paiement) {
            $nb_mois = (int)$paiement['nombre_mois'];
            $date_debut = new DateTime($paiement['date_debut']);
        
            for ($i = 0; $i < $nb_mois; $i++) {
                $mois = clone $date_debut;
                $mois->modify("+$i month");
        
                if ($mois->format('Y') == $year) {
                    $mois_payes[] = $mois->format('m');
                }
            }
        }
        
        // Supprimer les doublons et trier
        $mois_payes = array_unique($mois_payes);
        sort($mois_payes);
        
        echo json_encode(["months" => $mois_payes]);

    }
        
}