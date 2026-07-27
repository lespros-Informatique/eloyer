<?php

class ModelLocataire
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = new Database();
    }

    public function getLocationId($id_locataire) // returns un location d'un proprio
    {
        try {
            $sql = "SELECT *, date_format(l.date_created,'%d-%m-%Y à %H : %i :%s') AS date_location ,
             l.status AS statut ,date_format(l.date_created,'%d-%m-%Y à %H : %i :%s') date_sortie
            FROM location AS l INNER JOIN appart a ON l.id_location = l.appart_id WHERE l.locataire_id= ?
            GROUP BY l.id_location";

            $query = $this->pdo->getCon()->prepare($sql);

            $query->execute([$id_locataire]);

            if ($query->rowcount() > 0) {
                return $query->fetch( PDO::FETCH_ASSOC);
            } else {
                return null;
            }
        } catch (\Exception $e) {
            die('Erreur de recuperation'.$e->getMessage());
        }
    }

    // public function getProByIdStatus($telephone_pro, $password_pro, $status) // returns des apparts d'un proprio
    // {
    //     try {
    //         $sql = 'SELECT p.*,p.status AS statut FROM proprietaire AS p 
    //         WHERE p.telephone_pro = ?  AND p.password_pro = ? AND p.status=?';

    //         $query = $this->pdo->getCon()->prepare($sql);

    //         $query->execute([$telephone_pro, $password_pro, $status]);

    //         if ($query->rowcount() > 0) {
    //             return $query->fetch( PDO::FETCH_ASSOC);
    //         } else {
    //             return null;
    //         }
    //     } catch (\Exception $e) {
    //         die('Erreur de recuperation'.$e->getMessage());
    //     }
    // }

    // public function getAppartTypeId($id_locataire) // returns des apparts d'un proprio
    // {
    //     try {
    //         $sql = 'SELECT *, a.status AS statut FROM appart AS a INNER JOIN type_appart t ON a.type_appart_id = t.id_type WHERE a.pro_id = ?';

    //         $query = $this->pdo->getCon()->prepare($sql);

    //         $query->execute([$id_locataire]);

    //         if ($query->rowcount() > 0) {
    //             return $query->fetchAll( PDO::FETCH_ASSOC);
    //         } else {
    //             return null;
    //         }
    //     } catch (\Exception $e) {
    //         die('Erreur de recuperation'.$e->getMessage());
    //     }
    // }

    public function addLocataire($data) // add a new client
    {
        try {
            $sql = ' INSERT INTO locataire (code_locataire,pro_id,nom_locataire,telephone_locataire,profession_locataire,password_locataire,date_created) VALUES (?,?,?,?,?,?,?)';

            $query = $this->pdo->getCon()->prepare($sql);

            if ($query->execute($data)) {
                return true;
            } else {
                return false;
            }
        } catch (\Exception $e) {
            die("Erreur d'insertion".$e->getMessage());
        }
    }

    public function updateLocataire($data) // update by element
    {
        try {
            $sql="UPDATE locataire SET nom_locataire=?, telephone_locataire=?, profession_locataire = ? WHERE id_locataire=?";
            $query= $this->pdo->getCon()->prepare($sql);
            if($query->execute($data)){
                return true;
            }
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }
}
