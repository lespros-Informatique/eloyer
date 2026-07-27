<?php

class ModelHeberge
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = new Database();
    }

    public function beginTransaction()
    {
        return $this->pdo->getCon()->beginTransaction();
    }

    public function commit()
    {
        return $this->pdo->getCon()->commit();
    }

    public function rollBack()
    {
        return $this->pdo->getCon()->rollBack();
    }

    public function getLocationId($id_heberge) // returns un location d'un proprio
    {
        try {
            $sql = "SELECT *, date_format(l.date_created,'%d-%m-%Y à %H : %i :%s') AS date_location ,
             l.status AS statut ,date_format(l.date_created,'%d-%m-%Y à %H : %i :%s') date_sortie
            FROM location AS l INNER JOIN appart a ON l.id_location = l.appart_id WHERE l.heberge_id= ?
            GROUP BY l.id_location";

            $query = $this->pdo->getCon()->prepare($sql);

            $query->execute([$id_heberge]);

            if ($query->rowcount() > 0) {
                return $query->fetch( PDO::FETCH_ASSOC);
            } else {
                return null;
            }
        } catch (\Exception $e) {
            die('Erreur de recuperation'.$e->getMessage());
        }
    }

   
    public function addPaiement($data) // add a new client
    {
        try {
            $sql = ' INSERT INTO paiement (code_paiement,heberge_id,mode_paiement,montant_paiement,date_debut,date_fin) VALUES (?,?,?,?,?,?)';

            $query = $this->pdo->getCon()->prepare($sql);

            if ($query->execute($data)) {
                return $this->pdo->getCon()->lastInsertId();
            } else {
                return false;
            }
        } catch (\Exception $e) {
            die("Erreur d'insertion".$e->getMessage());
        }
    }


    public function addheberge($data) // add a new client
    {
        try {
            $sql = ' INSERT INTO heberge (code_heberge,pro_id,nom_heberge,telephone_heberge,profession_heberge,password_heberge,date_created) VALUES (?,?,?,?,?,?,?)';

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

    public function updateheberge($data) // update by element
    {
        try {
            $sql="UPDATE heberge SET nom_heberge=?, telephone_heberge=?, profession_heberge = ? WHERE id_heberge=?";
            $query= $this->pdo->getCon()->prepare($sql);
            if($query->execute($data)){
                return true;
            }
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }
}
