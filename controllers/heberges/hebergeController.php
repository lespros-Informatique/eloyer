<?php

class HebergeController
{
    private $validator;
    private $pro;
    private $heberge;

    // // constructeur pour initialiser le validator ici, pour pouvoir l'utiliser dans toutes les méthodes de la classe AccueilController
    public function __construct()
    {
        $this->validator = new Validator();
        $this->pro = new ModelPro();
        $this->heberge = new ModelHeberge();
    }

    public function list()  // cette methode include la vue d'accueil
    {
        $heberge = $this->pro->getHebergeForfId(USER_ID);
        // var_dump($heberge);die();
        $paiements = $this->validator->getAllByElement('paiement', 'heberge_id', $heberge['id_heberge']);
        require_once '../views/heberges/list.php'; // On inclut la vue d'accueil qui contient le code HTML
    }

    public function edition($details)
    {
        $params = $this->validator->decrypter($details);
        $paramsArray = explode('-', $params);
        $id_heberge = $paramsArray[0] ?? null;
        $heberge = $this->validator->getByElement('heberge', 'id_heberge', $id_heberge);
        require_once '../views/heberges/edition.php';
    }

    // public function actif()  // cette methode include la vue d'accueil
    // {
    //     $datas = $this->validator->getAllByElement('proprietaire', 'status', STATUS_PRO_ACTIF);
    //     require_once '../views/pros/actif.php'; // On inclut la vue d'accueil qui contient le code HTML
    // }

    // public function inactif()  // cette methode include la vue d'accueil
    // {
    //     $datas = $this->validator->getAllByElement('proprietaire', 'status', STATUS_PRO_INACTIF);
    //     require_once '../views/pros/inactif.php'; // On inclut la vue d'accueil qui contient le code HTML
    // }

    public function add() // add paiement
    {
        $msg = "";
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fPost = Validator::sanitizeInput($_POST);
            $notEmpty = Validator::validateRequiredFields($fPost);
            extract($fPost);
            // var_dump($amount);

            // return;

            if ($notEmpty === true) {
                $heberge = $this->pro->getHebergeForfId(USER_ID);
                $prix = $heberge['prix_forfait'];
                $heberge_id= $heberge['id_heberge'];
                if (ctype_digit($amount)) {
                    if ($this->validator->isValidMoney($amount,$prix)) {
                        
                        
                        try {
                            $this->heberge->beginTransaction(); // Démarrer une transaction
                                            $prix =1;

                            $datawave = $this->validator->checkOutWave((int)$prix);

                            if ($datawave) {
                                
                             // Vérifier si la réponse de l'API a été reçue correctement
                            if($datawave['payment_status'] === "processing"){
                                
                            $data = [$datawave['id'], $heberge_id, MODE_WAVE,$amount,Validator::dateActuelle($datawave['when_created']), Validator::dateActuelle($datawave['when_expires'])];
                            
                                if($this->heberge->addPaiement($data)){

                                    $this->heberge->commit(); // Valider la transaction
                                    
                                    $msg = ["msg"=>$datawave["wave_launch_url"],"status"=>1,"success"=>$datawave['success_url']];
                                    
                                }else {
    
                                $this->heberge->rollBack(); // Annuler la transaction en cas d'exception
                                $msg = ["msg"=>"Paiement echoué 2"];
                            }
                                    
                            
                        } else {
                                $this->heberge->rollBack(); // Annuler la transaction en cas d'exception
                                $msg = ["msg"=>"Paiement Annulé."];
    
                                }
                        } else {
                                $this->heberge->rollBack(); // Annuler la transaction en cas d'exception
                                $msg = ["success"=>2,"msg"=>"Erreur lors de la création de la session de paiement."];
    
                                }
                                
                                
                        } catch (Exception $e) {
    
                            // $this->heberge->rollBack(); // Annuler la transaction en cas d'exception
                            $msg = ["success"=>2,"msg"=>"Erreur : " . $e->getMessage()];
    
                        } // fin session wave
                        
                    
                    } else {
                        $msg= ["success"=>2,"msg"=>"Le montant doit être au moins $prix F et valide (un multiple de $prix) !"]; // Affiche les erreurs ❌
                    }
                } else {
                    $msg= ["success"=>2,"msg"=>'Saisissez un nombre entier positif supérieur à 0']; // Affiche les erreurs ❌
                }
            } else {
                $msg= ["success"=>2,"msg"=>'Veullez renseigner le champ!']; // Affiche les erreurs ❌
            }
            echo json_encode($msg);
        }
    }

    public function detail($details)
    {
        $params = $this->validator->decrypter($details);
        $paramsArray = explode('-', $params);
        $id_heberge = $paramsArray[0] ?? null;
        $heberge = $this->validator->getByElement('heberge', 'id_heberge', $id_heberge);
        $location = $this->heberge->getLocationId($id_heberge);
        // $apparts = $this->heberge->getAppartTypeId($id_heberge);
        $paiements = $this->validator->getAllByElement('paiement_loyer', 'location_id', $location['id_location']);
        require_once '../views/heberges/detail.php';
    }

    // public function appart_detail($details)
    // {
    //     $params = $this->validator->decrypter($details);
    //     $paramsArray = explode('-', $params);
    //     $id_appart = $paramsArray[0] ?? null;
    //     $appart = $this->appart->getAppartLocId($id_appart);
    //     // var_dump($appart);return;
    //     // $apparts = $this->pro->getAppartTypeId($id_pro);
    //     require_once '../views/pros/appart_details.php';
    // }

    public function edit() // add proprio
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fPost = Validator::sanitizeInput($_POST);
            $notEmpty = Validator::validateRequiredFields($fPost);
            if ($notEmpty === true) {
                extract($fPost);
                if (Validator::validNumber($tel_heberge, 10)) {
                    if (!$this->validator->_verif('heberge', 'telephone_heberge', $tel_heberge, 'id_heberge', $id_heberge)) {
                        $data = [$nom_heberge, $tel_heberge, $profession_heberge, $id_heberge];
                        if ($this->heberge->updateheberge($data)) {
                            echo 1;
                        } else {
                            echo "Erreur d'insertion";
                        }
                    } else {
                        echo 'Ce Numéro de téléphone existe déjà!'; // Affiche les erreurs ❌
                    }
                } else {
                    echo 'Numéro de téléphone invalide !'; // Affiche les erreurs ❌
                }
            } else {
                echo 'Veuillez renseigner tous les champs !'; // Affiche les erreurs ❌
            }
        }
    }
    
    public function webhook()  // vue des inscription pour un paiement
    {

        require_once '../views/heberges/webhook.php';
    }
}
