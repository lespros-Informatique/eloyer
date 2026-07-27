<?php
class ApiControllerEloyerPro
{
    private $validator;

    public function __construct() // constructeur
    {

        $this->validator = new Validator();
    }

    public function authentification($params=null) // la vue de la  connexion 
    {
        
        require_once '../services/eloyerPro/authentification.php';
    }
    
    public function appartement($params=null) // la vue de la  connexion 
    {
     
        require_once '../services/eloyerPro/appartement.php';
    }
    
    public function locataire($params=null) // la vue de la  connexion 
    {
     
        require_once '../services/eloyerPro/locataire.php';
    }
    
    public function loyer($params=null) // la vue de la  connexion 
    {
     
        require_once '../services/eloyerPro/loyers.php';
    }
    
    public function type($params=null) // la vue de la  connexion 
    {
     
        require_once '../services/eloyerPro/type_appart.php';
    }
    
    public function heberge($params=null) // la vue de la  connexion 
    {
     
        require_once '../services/eloyerPro/hebergement.php';
    }
}