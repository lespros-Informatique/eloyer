<?php
// echo "ok";return;
$webhooksecret = 'wave_ci_WHS_3k2zc5ts1z2v48ttthy04j1ffd5xzt3pvs6jq77106gdc1c3sssg';
// $data contient maintenant les données brutes de la requête
$headers = getallheaders();
$waveHeaders = $headers['Authorization'];
$secret = explode(" ", $waveHeaders)[1];
$postData = file_get_contents('php://input');
if($secret === $webhooksecret){
    http_response_code(200);
    $waveResponse = json_decode($postData, true);
    $type = $waveResponse['type'];
    $data = $waveResponse['data'];
    if($type === 'checkout.session.completed' ){
        $up_pay = $this->validator->updateByElement("paiement","status",1,"code_paiement",$data['id']);
        if($up_pay){
                        var_dump($data);return;

            // echo 'ok j\'aime la programmation1';
        }else{
            echo 'id paiement invalide!!!1';
        }
    }else{
        $this->validator->updateByElement("paiement","status",2,"code_paiement",$data['id']);
        echo 'id paiement invalide!!!2';
    }
}else{
    echo 'webhook invalide';
}

?>

