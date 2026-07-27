<?php

class ModelAdmin
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = new Database();
    }

    // public function getHebergeForfId($id_pro) // returns un hebergement d'un proprio
    // {
    //     try {
    //         $sql = "SELECT *, date_format(h.date_created,'%d-%m-%Y à %H : %i :%s') AS date_heberge , h.status AS statut FROM hebergement AS h INNER JOIN forfait f ON h.forfait_id = f.id_forfait WHERE h.pro_id= ?";

    //         $query = $this->pdo->getCon()->prepare($sql);

    //         $query->execute([$id_pro]);

    //         if ($query->rowcount() > 0) {
    //             return $query->fetch( PDO::FETCH_ASSOC);
    //         } else {
    //             return null;
    //         }
    //     } catch (\Exception $e) {
    //         die('Erreur de recuperation'.$e->getMessage());
    //     }
    // }

    public function getAdminsDifId($user_id) // returns des apparts d'un proprio
    {
        try {
            $sql = 'SELECT *,a.status AS statut FROM admin AS a INNER JOIN role r ON a.role_id = r.id_role WHERE id_admin != ?';

            $query = $this->pdo->getCon()->prepare($sql);

            $query->execute([$user_id]);

            if ($query->rowcount() > 0) {
                return $query->fetchAll( PDO::FETCH_ASSOC);
            } else {
                return null;
            }
        } catch (\Exception $e) {
            die('Erreur de recuperation'.$e->getMessage());
        }
    }

    public function getAdminsById($user_id) // returns des apparts d'un proprio
    {
        try {
            $sql = 'SELECT *,a.status AS statut FROM admin AS a INNER JOIN role r ON a.role_id = r.id_role WHERE id_admin = ?';

            $query = $this->pdo->getCon()->prepare($sql);

            $query->execute([$user_id]);

            if ($query->rowcount() > 0) {
                return $query->fetch( PDO::FETCH_ASSOC);
            } else {
                return null;
            }
        } catch (\Exception $e) {
            die('Erreur de recuperation'.$e->getMessage());
        }
    }

    public function getAdminsByIdStatus($telephone_admin,$password_admin,$status) // returns des apparts d'un proprio
    {
        try {
            $sql = 'SELECT r.*,a.*,a.status AS statut ,r.status AS statut_r FROM admin AS a INNER JOIN role r ON a.role_id = r.id_role 
            WHERE a.telephone_admin = ?  AND a.password_admin = ? AND a.status=?';

            $query = $this->pdo->getCon()->prepare($sql);

            $query->execute([$telephone_admin,$password_admin,$status]);

            if ($query->rowcount() > 0) {
                return $query->fetch( PDO::FETCH_ASSOC);
            } else {
                return null;
            }
        } catch (\Exception $e) {
            die('Erreur de recuperation'.$e->getMessage());
        }
    }

    public function addAdmin($data) // add a new client
    {
        try {
            $sql = ' INSERT INTO admin (admin_id,role_id ,nom_admin,telephone_admin,password_admin,date_created) VALUES (?,?,?,?,?,?)';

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

    public function updateAdmin($data) // update by element
    {
        try {
            $sql="UPDATE admin SET nom_admin=?, telephone_admin=?,role_id= ? WHERE id_admin=?";
            $query= $this->pdo->getCon()->prepare($sql);
            if($query->execute($data)){
                return true;
            }
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function updateProfilAdmin($data) // update by element
    {
        try {
            $sql="UPDATE admin SET nom_admin=?, telephone_admin=? WHERE id_admin=?";
            $query= $this->pdo->getCon()->prepare($sql);
            if($query->execute($data)){
                return true;
            }
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }
}

