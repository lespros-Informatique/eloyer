<?php

class ForfaitController
{
    private $validator;
    private $appart;
    private $forfait;

    // // constructeur pour initialiser le validator ici, pour pouvoir l'utiliser dans toutes les méthodes de la classe AccueilController
    public function __construct()
    {
        $this->validator = new Validator();
        $this->appart = new ModelAppart();
        $this->forfait = new ModelForfait();
    }

    public function list()  // cette methode include la vue d'accueil
    {
        $datas = $this->validator->getAllOder("forfait",'id_forfait');
        require_once '../views/forfaits/list.php'; // On inclut la vue d'accueil qui contient le code HTML
    }

    public function add() // add forfaitprio
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fPost = Validator::sanitizeInput($_POST);
            $notEmpty = Validator::validateRequiredFields($fPost);
            if ($notEmpty === true) {
                extract($fPost);
                if (ctype_digit($prix_forfait) ) {
                    if (ctype_digit($avantage)) {
                        if (!$this->validator->verif('forfait', 'prix_forfait', $prix_forfait)) {
                                $data = [$libelle_forfait, $prix_forfait, $avantage];
                                if ($this->forfait->addForfait($data)) {
                                    echo 1;
                                } else {
                                    echo "Erreur d'insertion";
                                }
                        } else {
                            echo 'Ce prix forfait existe déjà!'; // Affiche les erreurs ❌
                        }
                    } else {
                        echo 'Veuillez entrer un avantage valide (entre 1 et 999).'; // Affiche les erreurs ❌
                    }
                } else {
                    echo 'Veuillez entrer un prix valide .'; // Affiche les erreurs ❌
                }
            } else {
                echo $notEmpty; // Affiche les erreurs ❌
            }
        }
    }
     public function edition($details)
    {
        $params = $this->validator->decrypter($details);
        $paramsArray = explode('-', $params);
        $id_forfait = $paramsArray[0] ?? null;
        $forfait = $this->validator->getByElement("forfait","id_forfait",$id_forfait);
        require_once '../views/forfaits/edition.php';
    }
    public function edit() // add forfaitprio
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fPost = Validator::sanitizeInput($_POST);
            $notEmpty = Validator::validateRequiredFields($fPost);
            if ($notEmpty === true) {
                extract($fPost);
                if (ctype_digit($prix_forfait) ) {
                    if (ctype_digit($avantage)) {
                            if (!$this->validator->_verif('forfait', 'prix_forfait', $prix_forfait, 'id_forfait', $id_forfait)) {
                                $data = [$libelle_forfait, $prix_forfait, $avantage,$id_forfait];
                                if ($this->forfait->updateforfait($data)) {
                                    echo 1;
                                } else {
                                    echo "Erreur d'insertion";
                                }
                        } else {
                            echo 'Ce prix forfait existe déjà!'; // Affiche les erreurs ❌
                        }
                    } else {
                        echo 'Veuillez entrer un avantage valide (entre 1 et 999).'; // Affiche les erreurs ❌
                    }
                } else {
                    echo 'Veuillez entrer un prix valide .'; // Affiche les erreurs ❌
                }
            } else {
                echo $notEmpty; // Affiche les erreurs ❌
            }
        }
    }
}
