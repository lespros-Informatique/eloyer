
<?php
class ApiControllerEloyer
{
    private $validator;

    public function __construct() // constructeur
    {

        $this->validator = new Validator();
    }

    public function authentification($params=null) // la vue de la  connexion 
    {
        
        require_once '../services/eloyer/authentification.php';
    }
    public function calendrier($params=null) // la vue de la  connexion 
    {
        
        require_once '../services/eloyer/calendrier.php';
    }
    public function location($params=null) // la vue de la  connexion 
    {
        
        require_once '../services/eloyer/location.php';
    }
    
    public function passwordLocataire($params=null) // la vue de la  connexion 
    {
        
        require_once '../services/eloyer/passwordUpdating.php';
    }
    
    public function message($params=null) // la vue de la  connexion 
    {
        
        require_once '../services/eloyer/messages.php';
    }
    
    public function utils($params=null) // la vue de la  connexion 
    {
        
        require_once '../services/eloyer/utils.php';
    }
    
   
}