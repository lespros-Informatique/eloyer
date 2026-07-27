<?php

class ModelHome
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = new Database();
    }

    public function getCountProByStatus($status) // returns le nbr de client
    {
        $result = 0;
        try {
            $sql = '  SELECT COUNT(*) total FROM proprietaire p WHERE p.status = ? ';

            $query = $this->pdo->getCon()->prepare($sql);

            $query->execute([$status]);

            if ($query->rowcount() > 0) {
                $result = $query->fetch(PDO::FETCH_ASSOC);

                return $result['total'];
            } else {
                return null;
            }
        } catch (\Exception $e) {
            die('Erreur de recuperation'.$e->getMessage());
        }
    }

    public function getCountPro() // returns le nbr de client
    {
        $result = 0;
        try {
            $sql = '  SELECT COUNT(*) total FROM proprietaire';

            $query = $this->pdo->getCon()->prepare($sql);

            $query->execute();

            if ($query->rowcount() > 0) {
                $result = $query->fetch(PDO::FETCH_ASSOC);

                return $result['total'];
            } else {
                return null;
            }
        } catch (\Exception $e) {
            die('Erreur de recuperation'.$e->getMessage());
        }
    }

    public function getSumMontant() // returns le nombre inscription
    {
        $result = 0;
        try {
            $sql = '  SELECT SUM(pa.montant_paiement) AS total FROM paiement pa';

            $query = $this->pdo->getCon()->prepare($sql);

            $query->execute();

            if ($query->rowcount() > 0) {
                $result = $query->fetch(PDO::FETCH_ASSOC);

                return $result['total'];
            } else {
                return null;
            }
        } catch (\Exception $e) {
            die('Erreur de recuperation'.$e->getMessage());
        }
    }

}
