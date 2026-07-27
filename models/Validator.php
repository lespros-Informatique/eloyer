<?php

class Validator
{
    private $pdo; // private propriete de connexion a la database

    public function __construct() //ce contructer & la connexion a la database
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

    public function verif($table, $field, $value) // function veriviant l'existance d'une ligne par 1 element
    {
        $result = false;
        try {
            $sql = " SELECT * FROM $table WHERE $field=?";
            $query = $this->pdo->getCon()->prepare($sql);
            $query->execute([$value]);
            if ($query->rowCount() > 0) {
                $result = true;
            }
        } catch (Exception $e) {
            die($e->getMessage());
        }

        return $result;
    }

    public function _verif($table, $field, $value, $id, $id_val) // function veriviant l'existance d'une ligne par 1 element et id
    {
        $result = false;
        try {
            $sql = " SELECT * FROM $table WHERE $field=? AND $id != ?";
            $query = $this->pdo->getCon()->prepare($sql);
            $query->execute([$value, $id_val]);
            if ($query->rowCount() > 0) {
                $result = true;
            }
        } catch (Exception $e) {
            die($e->getMessage());
        }

        return $result;
    }

    public function verifs($table, $field1, $field2, $val1, $val2) // function veriviant l'existance d'une ligne par 2 element
    {
        $data = false;
        try {
            $sql = " SELECT * FROM $table WHERE $field1=? AND $field2=?";
            $query = $this->pdo->getCon()->prepare($sql);
            $query->execute([$val1, $val2]);
            if ($query->rowCount() > 0) {
                $data = true;
            }
        } catch (Exception $e) {
            die($e->getMessage());
        }

        return $data;
    }

    // function veriviant l'existance d'une ligne par 2 element
    public function _verifs($table, $field1, $field2, $val1, $val2, $session, $sess_val)
    {
        $data = false;
        try {
            $sql = " SELECT * FROM $table WHERE $field1=? AND $field2=? AND $session=?";
            $query = $this->pdo->getCon()->prepare($sql);
            $query->execute([$val1, $val2, $sess_val]);
            if ($query->rowCount() > 0) {
                $data = true;
            }
        } catch (Exception $e) {
            die($e->getMessage());
        }

        return $data;
    }

    public function updateByElement($table, $element, $element_val, $id, $id_val) // update by element
    {
        try {
            $sql = "UPDATE $table SET $element=? WHERE $id=?";
            $query = $this->pdo->getCon()->prepare($sql);
            if ($query->execute([$element_val, $id_val])) {
                return true;
            }
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }


    public function getByElement($table, $el, $val) // obtenir une ligne de données par un element
    {
        $data = '';
        try {
            $sql = " SELECT * FROM $table WHERE $el = ?
                ";
            $query = $this->pdo->getCon()->prepare($sql);
            $query->execute([$val]);
            if ($query->rowCount() > 0) {
                $data = $query->fetch(PDO::FETCH_ASSOC);
            }
        } catch (Exception $e) {
            die($e->getMessage());
        }

        return $data;
    }

    public function getByElements($table, $el1, $val1, $el2, $val2) // obtenir une ligne de données par un element
    {
        $data = '';
        try {
            $sql = " SELECT * FROM $table WHERE $el1 = ? AND $el2 = ?
                ";
            $query = $this->pdo->getCon()->prepare($sql);
            $query->execute([$val1, $val2]);
            if ($query->rowCount() > 0) {
                $data = $query->fetch(PDO::FETCH_ASSOC);
            }
        } catch (Exception $e) {
            die($e->getMessage());
        }

        return $data;
    }

    public function getAll($table) // obtenir toutes les données d'une table
    {
        $data = '';
        try {
            $sql = " SELECT * FROM $table 
                ";
            $query = $this->pdo->getCon()->prepare($sql);
            $query->execute();
            if ($query->rowCount() > 0) {
                $data = $query->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch (Exception $e) {
            die($e->getMessage());
        }

        return $data;
    }

    public function getAllOder($table, $el) // obtenir toutes les données d'une table par ordre croisant
    {
        $data = '';
        try {
            $sql = " SELECT * FROM $table  ORDER BY $el DESC";
            $query = $this->pdo->getCon()->prepare($sql);
            $query->execute();
            if ($query->rowCount() > 0) {
                $data = $query->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch (Exception $e) {
            die($e->getMessage());
        }

        return $data;
    }

    public function getTable($table) // obtenir toutes les données d'une table par ordre croisant
    {
        $data = '';
        try {
            $sql = " SELECT * FROM $table";
            $query = $this->pdo->getCon()->prepare($sql);
            $query->execute();
            if ($query->rowCount() > 0) {
                $data = $query->fetch(PDO::FETCH_ASSOC);
            }
        } catch (Exception $e) {
            die($e->getMessage());
        }

        return $data;
    }

    public function getAllByElement($table, $el, $val) // obtenir toutes les données d'une table
    {
        $data = [];
        try {
            $sql = " SELECT * FROM $table WHERE $el = ?
                ";
            $query = $this->pdo->getCon()->prepare($sql);
            $query->execute([$val]);
            if ($query->rowCount() > 0) {
                $data = $query->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch (Exception $e) {
            die($e->getMessage());
        }

        return $data;
    }
    
    public function getAppartementPro($val) // obtenir toutes les données d'appart a travers l'id du proprietaire
    {
        $data = [];
        try {
            $sql = " SELECT a.* FROM proprietaire p, appart a WHERE p.id_pro = a.pro_id AND p.id_pro = ? ORDER BY a.id_appart DESC
                ";
            $query = $this->pdo->getCon()->prepare($sql);
            $query->execute([$val]);
            if ($query->rowCount() > 0) {
                $data = $query->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch (Exception $e) {
            die($e->getMessage());
        }

        return $data;
    }
    
    public function getLocatairePro($val) // obtenir toutes les données d'un locataire, sa la locations et la maison a travers l'id du proprietaire
    {
        $data = [];
        try {
            $sql = "SELECT a.*, l.*, lo.* FROM locataire l, appart a, location lo WHERE a.id_appart = lo.appart_id AND l.id_locataire = lo.locataire_id AND l.pro_id = ? ORDER BY l.id_locataire DESC
                ";
            $query = $this->pdo->getCon()->prepare($sql);
            $query->execute([$val]);
            if ($query->rowCount() > 0) {
                $data = $query->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch (Exception $e) {
            die($e->getMessage());
        }

        return $data;
    }

    public static function validNumber($number, $limit) // return la date d'aujourd'hui
    {
        if (ctype_digit($number) && strlen($number) === $limit) {
            return true;
        } else {
            return false;
        }
    }

    public static function dateActuelle($waveDate = null)
    {
        if ($waveDate) {
            // Si une date est fournie, on la convertit
            try {
                $dateTimeWave = new \DateTime($waveDate, new \DateTimeZone('UTC')); // Convertir UTC en DateTime
                $dateTimeWave->setTimezone(new \DateTimeZone('Africa/Abidjan'));   // Convertir en heure de Côte d'Ivoire

                return $dateTimeWave->format('Y-m-d H:i:s');
            } catch (\Exception $e) {
                // En cas d'erreur de format de date
                return 'Invalid date: '.$waveDate;
            }
        } else {
            // Sinon, renvoyer la date actuelle en Côte d'Ivoire
            $date = new \DateTime('now', new \DateTimeZone('Africa/Abidjan'));

            return $date->format('Y-m-d H:i:s');
        }
    }

    public function generateCode($table, $field, $prefixe, $length) // $password = $this->validator->generateCode("proprietaire", "password_pro","@", 6 );
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $charactersLength = strlen($characters);
        $randomCode = '';
        for ($i = 0; $i < $length; ++$i) {
            $randomCode .= $characters[rand(0, $charactersLength - 1)];
        }
        if ($this->verif($table, $field, $randomCode)) {
            return $this->generateCode($table, $field, $prefixe, $length); // Si le code est déjà utilisé, on réessaye
        }

        return $prefixe.$randomCode;
    }

    private $secretKey = 'TaCleSecrete';

    public function decrypter($encryptedData)
    {
        $key = hash('sha256', $this->secretKey);
        $base64Data = urldecode($encryptedData);
        $base64Data .= str_repeat('=', strlen($base64Data) % 4);  // Ajouter les caractères de remplissage nécessaires
        list($encryptedData, $iv, $hmac) = explode('::', base64_decode($base64Data), 3);
        if (hash_hmac('sha256', $encryptedData, $key) !== $hmac) {
            throw new Exception('HMAC verification failed.');
        }

        return openssl_decrypt($encryptedData, 'AES-256-CBC', $key, 0, $iv);
    }

    /**
     * Fonction pour traiter l'upload des fichiers (photos).
     *
     * @param array  $file           Le tableau de fichier `$_FILES['file']`.
     * @param string $destinationDir Le répertoire où le fichier sera stocké.
     * @param array  $allowedTypes   Tableau des types de fichiers autorisés (extensions).
     * @param int    $maxSize        Taille maximale du fichier (en octets).
     *
     * @return mixed Retourne un tableau avec le nom du fichier et le chemin si succès, ou un message d'erreur si échoué.
     */
    public function processUploadedFile($file, $destinationDir, $allowedTypes = [], $maxSize = 5000000)
    {
        // Vérifier s'il y a des erreurs d'upload
        if ($file['error'] !== 0) {
            return "Erreur lors de l'upload du fichier. Code d'erreur : ".$file['error'];
        }

        // Vérifier la taille du fichier
        if ($file['size'] > $maxSize) {
            return 'Le fichier est trop volumineux. La taille maximale autorisée est de '.$maxSize / 1000000 .' MB.';
        }

        // Vérifier le type de fichier (MIME)
        if (!in_array($file['type'], $allowedTypes)) {
            return 'Type de fichier non autorisé. Les types acceptés sont : '.implode(', ', $allowedTypes);
        }

        // Obtenir l'extension du fichier
        $fileExt = pathinfo($file['name'], PATHINFO_EXTENSION);

        // Générer un nom unique pour le fichier (sans l'ancien nom)
        $fileName = uniqid().'.'.$fileExt;
        $filePath = $destinationDir.'/'.$fileName;

        // Vérifier si le répertoire existe, sinon le créer
        if (!file_exists($destinationDir)) {
            mkdir($destinationDir, 0777, true);
        }

        // Déplacer le fichier vers le répertoire de destination
        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            return $filePath; // Retourne uniquement le nouveau nom du fichier
        } else {
            return 'Erreur lors du déplacement du fichier.';
        }
    }

    public static function sanitizeInput($data)
    {
        if (is_array($data)) {
            return array_map([self::class, 'sanitizeInput'], $data);
        }

        // Supprimer les espaces inutiles
        $data = trim($data);

        // Supprimer les balises HTML
        $data = strip_tags($data);

        // Convertir les caractères spéciaux en entités HTML
        $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');

        // Supprimer les caractères spéciaux sauf lettres, chiffres, underscore, tiret, espace
        $data = preg_replace('/[^\w\s\-_]/u', '', $data);

        return $data;
    }

    public static function validateRequiredFields(array $data, array $optionalFields = [])
    {
        $errors = [];

        foreach ($data as $key => $value) {
            // Vérifier si le champ est obligatoire et vide
            if (!in_array($key, $optionalFields) && empty(trim($value))) {
                $errors[$key] = "Le champ '$key' est requis et ne peut pas être vide.";
            }
        }

        return empty($errors) ? true : $errors;
    }

    public static function trColor($i)
    {
        $color = ($i % 2 == 0) ? '#ffffff' : '#D8D2D2FF'; // Alternance blanc  gris

        return $color;
    }

    public static function viewStatus($icon1, $icon2, $status, $nb)
    {
        $isActive = $status == $nb;
        $statut = $isActive ? '<i class="fa  fa-'.$icon1.'"></i>' : '<i class="fa  fa-'.$icon2.'"></i>';

        // Choisir la couleur du badge (en fonction de l'état) et forcer la couleur avec CSS
        $bgColor = $isActive ? '#28a745' : '#dc3545'; // Vert pour Actif, Rouge pour Inactif

        // Retourner le badge avec le style intégré (couleur de fond forcée, texte en blanc, bords arrondis)
        return "<span class='badge' style='font-size:10px; background-color: $bgColor; color: white; padding: 5px 15px; border-radius: 20px; font-weight: bold; text-transform: uppercase;'>$statut</span>";
    }

    public static function icon($icon)
    {
        $result = '<i class="fa fa-'.$icon.'"></i>';

        return $result;
    }

    public static function truncateText($text, $length = 10)
    {
        $safeText = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
        if (strlen($text) > $length) {
            return '<td class="truncate-text" title="'.$safeText.'" onclick="showFullText(this)">'
                .htmlspecialchars(substr($text, 0, $length)).'...</td>';
        }

        return "<td>$safeText</td>";
    }

    public function updateByElements($table, $element1, $element_val1, $element2, $element_val2, $id, $id_val) // update by element1
    {
        try {
            $sql = "UPDATE $table SET $element1=? WHERE $element2=?  AND $id=?";
            $query = $this->pdo->getCon()->prepare($sql);
            if ($query->execute([$element_val1, $element_val2, $id_val])) {
                return true;
            }
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    // checkoutwave
    public function checkOutWave($montant)
    {
        $curl = curl_init();

        curl_setopt_array($curl, [
        CURLOPT_URL => 'https://api.wave.com/v1/checkout/sessions',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode([
            'amount' => $montant,
            'currency' => 'XOF',
            'error_url' => RACINE.'eloyer/home/error',
            'success_url' => RACINE.'eloyer/home/success',
        ]),
        CURLOPT_HTTPHEADER => [
            'Accept: application/json',
            'Authorization: Bearer wave_ci_prod_QPqtloWqepC-bbSz_GGTKlBm8vgopNcgBv7-r0hCW-9UlxYAHVECdTRU5TLweboyGdQ_ZS3G_0HYNiYEhIh9lRTs_I6JpZNXxg',
            'Content-Type: application/json; charset=UTF-8',
        ],
    ]);

        // Exécution de la requête cURL
        $response = curl_exec($curl);

        // Vérification des erreurs cURL
        if ($response === false) {
            // Affichage de l'erreur si cURL échoue
            // var_dump(curl_error($curl));
            curl_close($curl);

            return false;  // Retourner false en cas d'erreur cURL
        }

        // Fermeture de la session cURL
        curl_close($curl);

        // Décoder la réponse JSON de l'API
        $responseData = json_decode($response, true);

        // Vérifier si la réponse est valide
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo 'Erreur lors du décodage JSON: '.json_last_error_msg();

            return false;  // Retourner false si JSON est mal formé
        }

        // Retourner la réponse décodée (c'est ici que vous récupérez les données)
        return $responseData;
    }

    public function crypter($data)
    {
        $key = hash('sha256', $this->secretKey);
        $iv = substr(hash('sha256', openssl_random_pseudo_bytes(16)), 0, 16);
        $encryptedData = openssl_encrypt($data, 'AES-256-CBC', $key, 0, $iv);
        $hmac = hash_hmac('sha256', $encryptedData, $key);
        $base64Data = base64_encode($encryptedData.'::'.$iv.'::'.$hmac);

        return urlencode(rtrim($base64Data, '='));
    }

    public static function dateHier() // la date d'aujourd'hui
    {
        $date = date('Y-m-d');

        return date('Y-m-d', strtotime('-1 day', strtotime($date))); // Soustrait un jour
    }

    public static function dateActuelleCourt() // la date d'aujourd'hui
    {
        $date = new \DateTime();

        return $date->format('Y-m-d');
    }

    public static function dateToInteger($dateToconvert) // convert date to integer
    {
        $date = new DateTime($dateToconvert);

        return $date->getTimestamp();
    }

    public static function integerToDate($integerToconvert) // convert un entier en date
    {
        if ($integerToconvert) {
            // Convertir l'entier en objet DateTime
            $date = new DateTime();
            $date->setTimestamp((int) $integerToconvert);

            return $date->format('Y-m-d'); // returner la date sous le format souhaité
        }
    }

    public function isValidMoney($amount,$amountMax) // verifier amount
    {
        if (preg_match('/^[0-9]+$/', $amount) && intval($amount) >= $amountMax && intval($amount) % $amountMax === 0) {
            return true;
        } else {
            return false;
        }
    }
}
