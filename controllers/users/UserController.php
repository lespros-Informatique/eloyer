<?php
require_once '../models/Validator.php';
class UserController
{
    private $validator;

    public function __construct() // constructeur
    {

        $this->validator = new Validator();
    }

    public function index() // la vue de la  connexion 
    {
        if (isset($_SESSION['user']) && !empty($_SESSION['user'])) {
            require_once '../views/home/accueil.php'; // On inclut la vue d'accueil qui contient le code HTML
        } else {

            require_once '../views/users/connexion.php';
        }
    }

    // public function connexion() // connexion d'un user
    // {
    //     if (isset($_POST['tel']) && isset($_POST['password'])) {

    //         extract($_POST);
    //         // $m = sha1(md5("Mot123@"));
    //         if (!empty(htmlspecialchars($tel)) && !empty(htmlspecialchars($password))) {

    //             if (ctype_digit($tel) && strlen($tel) == 10) {

    //                 $mdp = sha1(md5($password)); // hash password

    //                 if ($this->validator->verifs('admin', "telephone_admin", "password_admin", $tel, $mdp)) {

    //                     // $annee = $this->validator->maxAnnee();

    //                     $data = $this->validator->getByElements('admin',"telephone_admin",$tel, 'password_admin',$mdp);


    //                     $_SESSION['user'] = $data;
    //                     // var_dump($_SESSION['user']);return;
    //                     if (!empty($_SESSION['user'])) {
    //                         echo 1;
    //                     } else {
    //                         echo 'Une erreur est survenue!';
    //                     }
    //                 } else {

    //                     echo ' Téléphone ou mot de passe incorrect!';
    //                 }
    //             } else {

    //                 echo ' Numéro de téléphone invalide!';
    //             }
    //         } else {

    //             echo '  veuillez renseigner tous les champs!';
    //         }
    //     }
    // }

    public function activeAnnee() // activée annee
    {
        if (isset($_POST["activeAnnee"]) && ($_POST['activeAnnee'] == true)) {

            extract($_POST);
            if (!empty(htmlspecialchars($id_campagne))) {

                if ($this->validator->verif('campagne', "id_campagne", $id_campagne)) {

                    $_SESSION['user']["campagne_id"] = $id_campagne;

                    echo 1;
                } else {

                    echo ' Année introuvable!';
                }
            } else {

                echo '  Année non trouvée!';
            }
        }
    }

    public function profil() // vue du profil 
    {
        require_once '../views/users/profil.php';
    }

    public function role() // vue du role 
    {
        require_once '../views/users/roles.php';
    }

    public function edit() // vue de modification de mot de passe 
    {
        require_once '../views/users/edit_password.php';
    }

    public function updatePassword()  // modifier un mot de passe 
    {
        if (isset($_POST['ancien_password']) && isset($_POST['nauveau_password'])) {
            

            extract($_POST);
            if (!empty(htmlspecialchars($ancien_password)) && !empty(htmlspecialchars($nauveau_password))) {

                $password = sha1(md5($ancien_password));

                if ($this->validator->verif('utilisateur', "password_utilisateur", $password)) {

                    $new_password = sha1(md5($nauveau_password));

                    if ($this->validator->updateByElement('utilisateur', "password_utilisateur", $new_password, "id_utilisateur", $_SESSION['user']['telephone_utilisateur'])) {
                        echo 1;
                    }
                } else {

                    echo 'Ancien mot de passe incorrect!';
                }
            } else {

                echo 'Veuillez renseigner tous les champs!';
            }
        } else {
            var_dump($_POST);
        }
    }

    public function decon() // vue de deconnexion
    {
        require_once '../views/users/decon.php';
    }
}
