<?php

class ModelForfait
{
    private $pdo;
    public function __construct()
    {
        $this->pdo = new Database();
    }
    public function addForfait ($data) // add a new client
    {
        try {

            $sql=" INSERT INTO forfait (libelle_forfait,prix_forfait,avantage) VALUES (?,?,?)";

            $query = $this->pdo->getCon()->prepare($sql);

            if($query->execute($data)){

                return true;

            }else{
                return false;
            }

        } catch ( \Exception $e ) {

            die("Erreur d'insertion".$e->getMessage());
        }
    }
    public function updateforfait($data) // update by element
    {
        try {
            $sql="UPDATE forfait SET libelle_forfait = ?, prix_forfait = ?,avantage= ? WHERE id_forfait = ?";
            $query= $this->pdo->getCon()->prepare($sql);
            if($query->execute($data)){
                return true;
            }
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }
}
