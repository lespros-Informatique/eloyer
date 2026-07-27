<?php

require_once '../models/Validator.php';
class AdminController
{
    private $validator;
    private $admin;
    private $pro;

    public function __construct() // constructeur
    {
        $this->validator = new Validator();
        $this->admin = new ModelAdmin();
        $this->pro = new ModelPro();
    }

    public function connexion() // connexion d'un user
    {
        // echo 'je suis la ';return;
        if (isset($_POST['tel']) && isset($_POST['password'])) {
            extract($_POST);
            // echo 'moi ici';return;
            // $m = sha1(md5("Mot123@"));
            if (!empty(htmlspecialchars($tel)) && !empty(htmlspecialchars($password))) {
                if (ctype_digit($tel) && strlen($tel) == 10) {
                    $mdp = sha1(md5($password)); // hash password

                    if ($this->validator->verifs('admin', 'telephone_admin', 'password_admin', $tel, $mdp)) {
                        $data = $this->admin->getAdminsByIdStatus($tel, $mdp, STATUS_ADMIN);
                        if ($data !== null) {
                            $_SESSION['user'] = $data;
                            // var_dump($_SESSION['user']);return;
                            if (!empty($_SESSION['user'])) {
                                echo 1;
                            } else {
                                echo 'Une erreur est survenue 1!';
                            }
                        } else {
                            echo 'Compte inactif 1!';
                        }
                    } elseif ($this->validator->verifs('proprietaire', 'telephone_pro', 'password_pro', $tel, $mdp)) {
                        $data = $this->pro->getProByIdStatus($tel, $mdp, STATUS_PRO_ACTIF);
                        if ($data !== null) {
                            $_SESSION['user'] = $data;
                            $_SESSION['user'] = array_merge($data, ['statut_r' => 'PRO']); // ajouter une ligne au tableau
                            if (!empty($_SESSION['user'])) {
                                echo 1;
                            } else {
                                echo 'Une erreur est survenue 2!';
                            }
                        } else {
                            echo 'Compte inactif 2!';
                        }
                    } else {
                        echo ' Téléphone ou mot de passe incorrect!';
                    }
                } else {
                    echo ' Numéro de téléphone invalide!';
                }
            } else {
                echo '  veuillez renseigner tous les champs!';
            }
        }
    }

    public function profil() // vue du profil
    {
        require_once '../views/admins/profil.php';
    }

    public function decon() // vue de deconnexion
    {
        require_once '../views/admins/decon.php';
    }

    public function editView() // vue de modification de mot de passe
    {
        require_once '../views/users/edit_password.php';
    }

    public function list() // la vue de la  connexion
    {
        $infos = $this->admin->getAdminsDifId(USER_ID);
        $roles = $this->validator->getAll('role');
        require_once '../views/admins/admin.php';
    }

    public function edition($details) // la vue de la  connexion
    {
        $params = $this->validator->decrypter($details);
        $paramsArray = explode('-', $params);
        $id_admin = $paramsArray[0] ?? null;

        $admin = $this->admin->getAdminsById($id_admin);
        $roles = $this->validator->getAll('role');
        require_once '../views/admins/edition.php';
    }

    public function add() // add proprio
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fPost = Validator::sanitizeInput($_POST);
            $notEmpty = Validator::validateRequiredFields($fPost);
            if ($notEmpty === true) {
                if (Validator::validNumber($fPost['tel_admin'], 10)) {
                    if (!$this->validator->verif('admin', 'telephone_admin', $fPost['tel_admin'])) {
                        $data = [USER_ID, $fPost['role_id'], $fPost['nom_admin'], $fPost['tel_admin'], $fPost['password_admin'], Validator::dateActuelle()];
                        // var_dump("colman",$data);return;
                        if ($this->admin->addAdmin($data)) {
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
                echo 'Veuillez renseigner tous les champs!'; // Affiche les erreurs ❌
            }
        }
    }

    public function edit() // edit
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fPost = Validator::sanitizeInput($_POST);
            $notEmpty = Validator::validateRequiredFields($fPost);
            extract($fPost);
            if ($notEmpty === true) {
                if (Validator::validNumber($tel_admin, 10)) {
                    if (!$this->validator->_verif('admin', 'telephone_admin', $tel_admin, 'id_admin', $id_admin)) {
                        $data = [$nom_admin, $tel_admin, $role_id, $id_admin];
                        // var_dump("colman",$data);return;
                        if ($this->admin->updateAdmin($data)) {
                            echo 1;
                        } else {
                            echo 'Erreur de modification';
                        }
                    } else {
                        echo 'Ce numéro de téléphone existe déjà !'; // Affiche les erreurs ❌
                    }
                } else {
                    echo 'Numéro de téléphone invalide! '.$fPost['tel_pro']; // Affiche les erreurs ❌
                }
            } else {
                echo 'Veuillez renseigner tous les champs!'; // Affiche les erreurs ❌
            }
        }
    }

    public function editProfil() // add proprio
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fPost = Validator::sanitizeInput($_POST);
            $notEmpty = Validator::validateRequiredFields($fPost);
            if ($notEmpty === true) {
                extract($fPost);
                if (Validator::validNumber($tel_admin, 10)) {
                    if ($role === ROLE_PRO) {
                        if (!$this->validator->_verif('proprietaire', 'telephone_pro', $tel_admin, 'id_pro', USER_ID)) {
                            $data = [$nom_admin, $tel_admin,$piece_pro, USER_ID];
                            // var_dump("colman",$data);return;
                            if ($this->pro->updateProfilPro($data)) {
                                $data = $this->validator->getByElement('proprietaire', 'id_pro', USER_ID);
                                $_SESSION['user'] = $data;
                                $_SESSION['user'] = array_merge($data, ['statut_r' => 'PRO']); // ajouter une ligne au tableau

                                echo 1;
                            } else {
                                echo 'Erreur de modification';
                            }
                        } else {
                            echo 'Ce numéro de téléphone existe déjà !'; // Affiche les erreurs ❌
                        }
                    } else {
                        if (!$this->validator->_verif('admin', 'telephone_admin', $tel_admin, 'id_admin', USER_ID)) {
                            $data = [$nom_admin, $tel_admin, USER_ID];
                            // var_dump("colman",$data);return;
                            if ($this->admin->updateProfilAdmin($data)) {
                                $data = $this->validator->getByElement('admin', 'id_admin', USER_ID);
                                $_SESSION['user'] = $data;
                                echo 1;
                            } else {
                                echo 'Erreur de modification';
                            }
                        } else {
                            echo 'Ce numéro de téléphone existe déjà !'; // Affiche les erreurs ❌
                        }
                    }
                } else {
                    echo 'Numéro de téléphone invalide! '.$fPost['tel_pro']; // Affiche les erreurs ❌
                }
            } else {
                echo 'Veuillez renseigner tous les champs!'; // Affiche les erreurs ❌
            }
        }
    }

    public function editPassword() // add proprio
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $notEmpty = Validator::validateRequiredFields($_POST);
            extract($_POST);
            // var_dump($fPost);return;
            if ($notEmpty === true) {
                $an_mdp = sha1(md5($an_password_pro)); // hash password
                $new_mdp = sha1(md5($n_password_pro)); // hash password
                if ($role === ROLE_PRO) {

                if ($this->validator->verifs('proprietaire', 'password_pro', 'id_pro', $an_mdp, USER_ID)) {
                    if ($this->validator->updateByElement('proprietaire', 'password_pro', $new_mdp, 'id_pro', USER_ID)) {
                        echo 1;
                    } else {
                        echo 'Erreur de modification';
                    }
                } else {
                    echo 'Ancien mot de passe incorrect !'; // Affiche les erreurs ❌
                }
            }else{
                
                if ($this->validator->verifs('admin', 'password_admin', 'id_admin', $an_mdp, USER_ID)) {
                    if ($this->validator->updateByElement('admin', 'password_admin', $new_mdp, 'id_admin', USER_ID)) {
                        echo 1;
                    } else {
                        echo 'Erreur de modification';
                    }
                } else {
                    echo 'Ancien mot de passe incorrect !'; // Affiche les erreurs ❌
                }
            }
            } else {
                echo 'Veuillez renseigner tous les champs!'; // Affiche les erreurs ❌
            }
        }
    }

    public function changer() // add proprio
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            extract($_POST);
            if ($btn_changer === '1') {
                if ($this->validator->verif('admin', 'id_admin', $id_admin)) {
                    // $data = [USER_ID, $fPost['role_id'], $fPost['nom_admin'], $fPost['tel_admin'], $fPost['password_admin'], Validator::dateActuelle()];
                    if ($this->validator->verifs('admin', 'status', 'id_admin', STATUS_ADMIN, $id_admin)) {
                        $this->validator->updateByElement('admin', 'status', STATUS_ADMIN_DISABLED, 'id_admin', $id_admin);
                    } else {
                        $this->validator->updateByElement('admin', 'status', STATUS_ADMIN, 'id_admin', $id_admin);
                    }
                    echo '1#'.$id_admin;
                } else {
                    echo 'Admin introuvable!';
                }
            } else {
                echo 'Une erreur est survenue! '; // Affiche les erreurs ❌
            }
        }
    }
}
