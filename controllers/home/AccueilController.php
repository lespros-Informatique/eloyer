<?php

class AccueilController
{
    private $validator;
    private $home;

    // // constructeur pour initialiser le validator ici, pour pouvoir l'utiliser dans toutes les méthodes de la classe AccueilController
    public function __construct()
    {
        $this->validator = new Validator();
        $this->home = new ModelHome();
    }

    // public function accueil()  // cette methode include la vue d'accueil
    // {
    //     $totalPro = $this->home->getCountPro();
    //     $totalMont = $this->home->getSumMontant();
    //     $proActif = $this->home->getCountProByStatus(STATUS_PRO_ACTIF);
    //     $proInactif = $this->home->getCountProByStatus(STATUS_PRO_INACTIF);
    //     var_dump($totalMont);return;
    //     require_once '../views/home/accueil.php'; // On inclut la vue d'accueil qui contient le code HTML
    // }

    
    public function index() // la vue de la  connexion 
    {
        if (isset($_SESSION['user']) && !empty($_SESSION['user'])) {
            $totalPro = $this->home->getCountPro();
            $totalMont = $this->home->getSumMontant();
            $proActif = $this->home->getCountProByStatus(STATUS_PRO_ACTIF);
            $proInactif = $this->home->getCountProByStatus(STATUS_PRO_INACTIF);
            require_once '../views/home/accueil.php'; // On inclut la vue d'accueil qui contient le code HTML
        } else {

            require_once '../views/admins/connexion.php';
        }
    }

    public function spaces()
    {
        // $spaces = $this->home->getSpaces();
        require_once '../views/home/spaces.php';
    }

    public function success()
    {
        require_once '../core/errors/success.php';
    }

    public function error()
    {
        require_once '../core/errors/error.php';
    }
}
