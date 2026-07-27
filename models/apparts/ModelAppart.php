<?php

class ModelAppart
{
    private $pdo;
    public function __construct()
    {
        $this->pdo = new Database();
    }

    public function getAppartLocId($id_appart) // returns un hebergement d'un proprio
    {
        try {

            $sql = "SELECT * FROM appart a INNER JOIN location l ON a.id_appart = l.appart_id
                    INNER JOIN locataire lo ON l.locataire_id = lo.id_locataire  WHERE a.id_appart= ?";

            $query = $this->pdo->getCon()->prepare($sql);

            $query->execute([$id_appart]);

            if ($query->rowcount() > 0) {

                return $query->fetch( PDO::FETCH_ASSOC);
            } else {
                return null;
            }
        } catch (\Exception $e) {

            die("Erreur de recuperation" . $e->getMessage());
        }
    }

    public function getAppartTypeId($id_pro) // returns des apparts d'un proprio
    {
        try {

            $sql = "SELECT *, a.status AS statut FROM appart AS a INNER JOIN type_appart t ON a.type_appart_id = t.id_type WHERE a.pro_id = ?";

            $query = $this->pdo->getCon()->prepare($sql);

            $query->execute([$id_pro]);

            if ($query->rowcount() > 0) {

                return $query->fetchAll( PDO::FETCH_ASSOC);
            } else {
                return null;
            }
        } catch (\Exception $e) {

            die("Erreur de recuperation" . $e->getMessage());
        }
    }
    
}
