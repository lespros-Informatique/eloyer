<?php

class LocataireController
{
    private $validator;
    private $appart;
    private $locataire;

    // // constructeur pour initialiser le validator ici, pour pouvoir l'utiliser dans toutes les méthodes de la classe AccueilController
    public function __construct()
    {
        $this->validator = new Validator();
        $this->appart = new ModelAppart();
        $this->locataire = new ModelLocataire();
    }

    public function list()  // cette methode include la vue d'accueil
    {
        $datas = $this->validator->getAllOder('locataire', 'id_locataire');
        require_once '../views/locataires/list.php'; // On inclut la vue d'accueil qui contient le code HTML
    }

    public function edition($details)
    {
        $params = $this->validator->decrypter($details);
        $paramsArray = explode('-', $params);
        $id_locataire = $paramsArray[0] ?? null;
        $locataire = $this->validator->getByElement('locataire', 'id_locataire', $id_locataire);
        require_once '../views/locataires/edition.php';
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

    public function add() // add proprio
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // echo "john Hiul";die();
            $fPost = Validator::sanitizeInput($_POST);
            $notEmpty = Validator::validateRequiredFields($fPost);
            extract($fPost);

            if ($notEmpty === true) {
                if (Validator::validNumber($tel_locataire, 10)) {
                    if (!$this->validator->verif('locataire', 'telephone_locataire', $tel_locataire)) {
                        $code = $this->validator->generateCode('locataire', 'code_locataire', 'LOC-', 7);
                        $data = [$code, USER_ID, $nom_locataire, $tel_locataire, $profession_locataire, $password_locataire,  Validator::dateActuelle()];
                        if ($this->locataire->addLocataire($data)) {
                            echo 1;
                        } else {
                            echo "Erreur d'insertion";
                        }
                    } else {
                        echo 'Ce numéro de téléphone existe !'; // Affiche les erreurs ❌
                    }
                } else {
                    echo 'Numéro de téléphone invalide! '.$fPost['tel_pro']; // Affiche les erreurs ❌
                }
            } else {
                echo $notEmpty; // Affiche les erreurs ❌
            }
        }
    }

    public function detail($details)
    {
        $params = $this->validator->decrypter($details);
        $paramsArray = explode('-', $params);
        $id_locataire = $paramsArray[0] ?? null;
        $locataire = $this->validator->getByElement('locataire', 'id_locataire', $id_locataire);
        $location = $this->locataire->getLocationId($id_locataire);
        // $apparts = $this->locataire->getAppartTypeId($id_locataire);
        $paiements = $this->validator->getAllByElement('paiement_loyer', 'location_id', $location['id_location']);
        require_once '../views/locataires/detail.php';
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
                if (Validator::validNumber($tel_locataire, 10)) {

                if (!$this->validator->_verif('locataire', 'telephone_locataire', $tel_locataire, 'id_locataire', $id_locataire)) {
                    $data = [ $nom_locataire, $tel_locataire, $profession_locataire,$id_locataire];
                    if ($this->locataire->updateLocataire($data)) {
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
                echo "Veuillez renseigner tous les champs !" ;// Affiche les erreurs ❌
            }
        }
    }
}
