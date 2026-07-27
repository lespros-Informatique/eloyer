<?php

class ModelPro
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = new Database();
    }

    public function getHebergeForfId($id_pro) // returns un hebergement d'un proprio
    {
        try {
            $sql = "SELECT *, date_format(h.date_debut,'%d-%m-%Y à %H : %i :%s') AS date_heberge , date_format(h.date_fin,'%d-%m-%Y à %H : %i :%s') AS date_fin ,h.status AS statut FROM hebergement AS h INNER JOIN forfait f ON h.forfait_id = f.id_forfait WHERE h.pro_id= ?";

            $query = $this->pdo->getCon()->prepare($sql);

            $query->execute([$id_pro]);

            if ($query->rowcount() > 0) {
                return $query->fetch(PDO::FETCH_ASSOC);
            } else {
                return null;
            }
        } catch (\Exception $e) {
            die('Erreur de recuperation'.$e->getMessage());
        }
    }

    public function getProByIdStatus($telephone_pro, $password_pro, $status) // returns des apparts d'un proprio
    {
        try {
            $sql = 'SELECT p.*,p.status AS statut FROM proprietaire AS p 
            WHERE p.telephone_pro = ?  AND p.password_pro = ? AND p.status=?';

            $query = $this->pdo->getCon()->prepare($sql);

            $query->execute([$telephone_pro, $password_pro, $status]);

            if ($query->rowcount() > 0) {
                return $query->fetch( PDO::FETCH_ASSOC);
            } else {
                return null;
            }
        } catch (\Exception $e) {
            die('Erreur de recuperation'.$e->getMessage());
        }
    }

    public function getAppartTypeId($id_pro) // returns des apparts d'un proprio
    {
        try {
            $sql = 'SELECT *, a.status AS statut FROM appart AS a INNER JOIN type_appart t ON a.type_appart_id = t.id_type WHERE a.pro_id = ?';

            $query = $this->pdo->getCon()->prepare($sql);

            $query->execute([$id_pro]);

            if ($query->rowcount() > 0) {
                return $query->fetchAll( PDO::FETCH_ASSOC);
            } else {
                return null;
            }
        } catch (\Exception $e) {
            die('Erreur de recuperation'.$e->getMessage());
        }
    }

    public function addPro($data) // add a new client
    {
        try {
            $sql = ' INSERT INTO proprietaire (code_pro,admin_id,nom_pro,telephone_pro,password_pro,piece_pro,photo_recto_pro,photo_verso_pro ,date_created) VALUES (?,?,?,?,?,?,?,?,?)';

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

    public function updateProfilPro($data) // update by element
    {
        try {
            $sql = 'UPDATE proprietaire SET nom_pro=?, telephone_pro=?, piece_pro = ? WHERE id_pro=?';
            $query = $this->pdo->getCon()->prepare($sql);
            if ($query->execute($data)) {
                return true;
            }
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }
}
