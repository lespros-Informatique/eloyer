
<?php
class ApiControllerAdmin
{
    private $validator;

    public function __construct() // constructeur
    {

        $this->validator = new Validator();
    }

    public function authentification($params=null) // la vue de la  connexion 
    {
        
        require_once '../services/admin/authentification.php';
    }
    public function discussion($params=null) // la vue de la  connexion 
    {
        
        require_once '../services/admin/discussion.php';
    }
    
    public function message($params=null) // la vue de la  connexion 
    {
        
        require_once '../services/admin/messages.php';
    }
    
    public function utils($params=null) // la vue de la  connexion 
    {
        
        require_once '../services/admin/utils.php';
    }
    
   
}