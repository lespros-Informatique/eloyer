<?php

class ProController
{
    private $validator;
    private $appart;
    private $pro;

    // // constructeur pour initialiser le validator ici, pour pouvoir l'utiliser dans toutes les méthodes de la classe AccueilController
    public function __construct()
    {
        $this->validator = new Validator();
        $this->appart = new ModelAppart();
        $this->pro = new ModelPro();
    }

    public function list()  // cette methode include la vue d'accueil
    {
        $datas = $this->validator->getAllOder('proprietaire', 'id_pro');
        require_once '../views/pros/list.php'; // On inclut la vue d'accueil qui contient le code HTML
    }

    public function actif()  // cette methode include la vue d'accueil
    {
        $datas = $this->validator->getAllByElement('proprietaire', 'status', STATUS_PRO_ACTIF);
        require_once '../views/pros/actif.php'; // On inclut la vue d'accueil qui contient le code HTML
    }

    public function inactif()  // cette methode include la vue d'accueil
    {
        $datas = $this->validator->getAllByElement('proprietaire', 'status', STATUS_PRO_INACTIF);
        require_once '../views/pros/inactif.php'; // On inclut la vue d'accueil qui contient le code HTML
    }

    public function add() // add proprio
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fPost = Validator::sanitizeInput($_POST);
            $notEmpty = Validator::validateRequiredFields($fPost);
            // $ReqFile = Validator::validateRequiredFields($_FILES);
            if ($notEmpty === true) {
                if (Validator::validNumber($fPost['tel_pro'], 10)) {
                    if (!$this->validator->verif('proprietaire', 'telephone_pro', $fPost['tel_pro'])) {
                        if (!$this->validator->verif('proprietaire', 'piece_pro', $fPost['piece_pro'])) {
                            // Vérifie si le fichier photo_recto_pro est présent
                            if (isset($_FILES['photo_recto_pro']) && !empty($_FILES['photo_recto_pro']) && isset($_FILES['photo_verso_pro']) && !empty($_FILES['photo_verso_pro'])) {
                                // Appelle la fonction en précisant le répertoire où stocker les photos
                                $photo_recto = $this->validator->processUploadedFile($_FILES['photo_recto_pro'], 'assets/img/photo_recto', ['image/jpeg', 'image/png', 'image/jpg']);
                                $photo_verso = $this->validator->processUploadedFile($_FILES['photo_verso_pro'], 'assets/img/photo_verso', ['image/jpeg', 'image/png', 'image/jpg']);
                                $code = $this->validator->generateCode('proprietaire', 'code_pro', 'PRO-', 7);
                                $data = [$code, USER_ID, $fPost['nom_pro'], $fPost['tel_pro'], $fPost['password_pro'], $fPost['piece_pro'], $photo_recto, $photo_verso, Validator::dateActuelle()];
                                if ($this->pro->addPro($data)) {
                                    echo 1;
                                } else {
                                    echo "Erreur d'insertion";
                                }
                            }
                        } else {
                            echo 'Ce numéro de pièce existe !'; // Affiche les erreurs ❌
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
        $id_pro = $paramsArray[0] ?? null;
        $pro = $this->validator->getByElement('proprietaire', 'id_pro', $id_pro);
        $heberge = $this->pro->getHebergeForfId($id_pro);
        $apparts = $this->pro->getAppartTypeId($id_pro);
        $paiements = $this->validator->getAllByElement('paiement', 'heberge_id', $heberge['id_heberge']);
        require_once '../views/pros/detail.php';
    }

    public function appart_detail($details)
    {
        $params = $this->validator->decrypter($details);
        $paramsArray = explode('-', $params);
        $id_appart = $paramsArray[0] ?? null;
        $appart = $this->appart->getAppartLocId($id_appart);
        // var_dump($appart);return;
        // $apparts = $this->pro->getAppartTypeId($id_pro);
        require_once '../views/pros/appart_details.php';
    }

    public function editPhoto() // add proprio
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fPost = Validator::sanitizeInput($_POST);
            $notEmpty = Validator::validateRequiredFields($fPost);
            // $ReqFile = Validator::validateRequiredFields($_FILES);
            if ($notEmpty === true) {
                // Vérifie si le fichier photo_recto_pro est présent
                if (isset($_FILES['photo_recto_pro']) && !empty($_FILES['photo_recto_pro'])) {
                    // Appelle la fonction en précisant le répertoire où stocker les photos
                    $photo_recto = $this->validator->processUploadedFile($_FILES['photo_recto_pro'], 'assets/img/photo_recto', ['image/jpeg', 'image/png', 'image/jpg']);
                    $this->validator->updateByElement('proprietaire', 'photo_recto_pro', $photo_recto, 'id_pro', USER_ID);
                }
                if (isset($_FILES['photo_verso_pro']) && !empty($_FILES['photo_verso_pro'])) {
                    // Appelle la fonction en précisant le répertoire où stocker les photos
                    $photo_verso = $this->validator->processUploadedFile($_FILES['photo_verso_pro'], 'assets/img/photo_verso', ['image/jpeg', 'image/png', 'image/jpg']);
                    $this->validator->updateByElement('proprietaire', 'photo_verso_pro', $photo_verso, 'id_pro', USER_ID);
                }
                echo 1;
            } else {
                echo $notEmpty; // Affiche les erreurs ❌
            }
        }
    }
}
