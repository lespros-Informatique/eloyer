<?php

class Functions
{
    private $pdo; // private propriete de connexion a la database

    public function __construct() //ce contructer & la connexion a la database
    {
        $this->pdo = new Database();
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
    
    
    public function sendNotificationToOnseSignal($onesignalAppId, $onesignalRestApiKey, $playerId, $title, $body) {
    
        // Vérifie si playerId est bien passé
        if (empty($playerId)) {
            echo "Player ID est vide !";
            return;
        }
    
        $fields = array(
            'app_id' => $onesignalAppId,
            'include_player_ids' => array($playerId),
            'headings' => array("en" => $title),
            'contents' => array("en" => $body),
        );
    
        // Conversion du tableau en JSON
        $fields = json_encode($fields);
    
        // Initialisation de CURL pour faire une requête POST à l'API OneSignal
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://onesignal.com/api/v1/notifications');
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Authorization: Basic ' . $onesignalRestApiKey,
        ));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
    
        // Exécution de la requête
        $response = curl_exec($ch);
        curl_close($ch);
    
        // Retourner la réponse pour débogage
        return $response;
    }

    
    
    public function sendPushNotification($fcm_token, $titre, $message) {
        $url = "https://fcm.googleapis.com/fcm/send";
    
        $headers = [
            'Authorization: key=TON_CLE_FCM',
            'Content-Type: application/json',
        ];
    
        $data = [
            "to" => $fcm_token,
            "notification" => [
                "title" => $titre,
                "body" => $message,
                "sound" => "default"
            ],
            "priority" => "high"
        ];
    
        $ch = curl_init();
    
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    
        $result = curl_exec($ch);
    
        if ($result === FALSE) {
            die('Erreur FCM : ' . curl_error($ch));
        }
    
        curl_close($ch);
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

   
    
    public function verify_secret_key($header, $secret_key)
    {
    if(isset($header['Authorization']) && $header['Authorization'] == $secret_key){
        return true;
    }
    return false;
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
    
    public function getConnexionAdmin($val) // obtenir une ligne de données par un element
    {
        $data = '';
        try {
            $sql = "SELECT a.*, r.libelle AS role_admin FROM `admin` a, role_eloyer r WHERE r.id_role = a.role_id AND a.telephone_admin = ?";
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
    
    public function getHebergements($val) // obtenir une ligne de données par un element
    {
        $data = '';
        try {
            $sql = " SELECT h.*, f.*, (SELECT p.date_fin FROM paiement p WHERE h.id_heberge = p.heberge_id AND p.status = 1 ORDER BY p.id_paiement DESC LIMIT 1) as dateFin FROM hebergement h, forfait f WHERE f.id_forfait = h.forfait_id AND h.pro_id = ?";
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
    
    
    public function getLocations($val) // obtenir une ligne de données par un element
    {
        $data = '';
        try {
            $sql = " SELECT l.*, a.prix_appart as montant, (SELECT p.date_fin FROM paiement_loyer p WHERE l.id_location = p.location_id AND p.status = 1 ORDER BY p.id_loyer DESC LIMIT 1) as dateFin FROM location l, appart a WHERE a.id_appart = l.appart_id AND l.locataire_id = ?";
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
    
    
    public function getDateEndOfLoyers($val) // obtenir une ligne de données par un element
    {
        $data = '';
        try {
            $sql = " SELECT p.date_fin FROM paiement_loyer p WHERE p.location_id = ? AND p.status = 1 ORDER BY p.id_loyer DESC LIMIT 1 ";
            $query = $this->pdo->getCon()->prepare($sql);
            $query->execute([$val]);
            if ($query->rowCount() > 0) {
                $data = $query->fetch(PDO::FETCH_ASSOC);
            }
        } catch (Exception $e) {
            die($e->getMessage());
        }

        return $data['date_fin'];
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
    
    
    public function getAllDiscussion($idagent) // obtenir toutes les données d'une table
    {
        $data = [];
        try {
            $sql = " SELECT 
                    IF(m.sender = $idagent, m.receiver, m.sender) AS client_phone,
                    m.is_read,
                    l.nom_locataire,
                    MAX(m.created_at) AS last_message_time,
                    (
                        SELECT message 
                        FROM messages 
                        WHERE 
                            (sender = IF(m.sender = $idagent, m.receiver, m.sender) AND receiver = $idagent) OR 
                            (sender = $idagent AND receiver = IF(m.sender = $idagent, m.receiver, m.sender))
                        ORDER BY created_at DESC 
                        LIMIT 1
                    ) AS last_message
                    FROM messages m
                    JOIN locataire l ON l.telephone_locataire = IF(m.sender = $idagent, m.receiver, m.sender)
                    WHERE m.sender = $idagent OR m.receiver = $idagent
                    GROUP BY client_phone
                    ORDER BY last_message_time DESC;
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
    
    public function getMessageByReceiver($lastId, $number) // obtenir toutes les données d'une table
    {
        $data = [];
        try {
            $sql = " SELECT * FROM `messages` WHERE id > ? AND (`sender` = $number OR `receiver` = $number);
                ";
            $query = $this->pdo->getCon()->prepare($sql);
            $query->execute([$lastId]);
            if ($query->rowCount() > 0) {
                $data = $query->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch (Exception $e) {
            die($e->getMessage());
        }

        return $data;
    }
    
    public function getPaidMonthByLocataire($val) // obtenir toutes les données d'une table
    {
        $data = [];
        try {
            $sql = " SELECT nombre_mois, date_debut FROM paiement_loyer WHERE location_id = ? AND status = 1 ";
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
    
    
    public function getAllByElementWithORDER($table, $el, $val, $id) // obtenir toutes les données d'une table
    {
        $data = [];
        try {
            $sql = " SELECT * FROM $table WHERE $el = ? AND status = 1 ORDER BY $id DESC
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
    
    public function calculerDateFin(string $dateDebut, int $nbMois): string {
    // Convertir la date de début en objet DateTime
    $date = new DateTime($dateDebut);

    // Ajouter le nombre de mois
    $date->modify("+$nbMois month");

    // Retourner la date au format 'Y-m-d'
    return $date->format('Y-m-d');
    }
    
    public function calculerDateFinWithHours(string $dateDebut, int $nbMois): string {
    // Convertir la date de début en objet DateTime
    $date = new DateTime($dateDebut);

    // Ajouter le nombre de mois
    $date->modify("+$nbMois month");

    // Retourner la date au format 'Y-m-d'
    return $date->format('Y-m-d H:i:s');
    }
    
    public function getItem($table, $libelle, $ref, $value)
    {

        $sql = "SELECT $libelle FROM $table WHERE $ref = ? ";
        $query = $this->pdo->getCon()->prepare($sql);
        $query->execute(array($value));
        $data = $query->fetch();
        $query->closeCursor();
        return $data[$libelle];
    }
    
    public function getAppartementPro($val) // obtenir toutes les données d'appart a travers l'id du proprietaire
    {
        $data = [];
        try {
            $sql = " SELECT a.*, t.libelle_type FROM proprietaire p, appart a, type_appart t WHERE p.id_pro = a.pro_id AND t.id_type = a.type_appart_id AND p.id_pro = ? ORDER BY a.id_appart DESC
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
            $sql = "SELECT (SELECT pl.date_fin FROM locataire loc, location lo, paiement_loyer pl WHERE loc.id_locataire = lo.locataire_id AND lo.id_location = pl.location_id AND loc.id_locataire = l.id_locataire AND pl.status = 1 ORDER BY pl.id_loyer DESC LIMIT 1) as date_fin, a.*, l.*, lo.*, t.libelle_type FROM locataire l, appart a, location lo, type_appart t WHERE a.id_appart = lo.appart_id AND l.id_locataire = lo.locataire_id AND t.id_type = a.type_appart_id AND l.pro_id = 1 ORDER BY l.id_locataire DESC;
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
    
    public function getLocataireLoyers($val) // obtenir toutes les données d'un locataire, sa la locations et la maison a travers l'id du proprietaire
    {
        $data = [];
        try {
            $sql = "SELECT l.nom_locataire, l.telephone_locataire, pl.* FROM locataire l, location lo, paiement_loyer pl WHERE l.id_locataire = lo.locataire_id AND lo.id_location = pl.location_id AND l.pro_id = ? AND pl.status = 1 ORDER BY pl.id_loyer DESC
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
    
    public function getSoldLocataire($val) // obtenir toutes les données d'un locataire, sa la locations et la maison a travers l'id du proprietaire
    {
        $data = [];
        try {
            $sql = "SELECT SUM(pl.montant_loyer) as montant FROM locataire l, location lo, paiement_loyer pl WHERE l.id_locataire = lo.locataire_id AND lo.id_location = pl.location_id AND l.pro_id = ? AND pl.status = 1 AND pl.mode_paiement = 1
                ";
            $query = $this->pdo->getCon()->prepare($sql);
            $query->execute([$val]);
            if ($query->rowCount() > 0) {
                $data = $query->fetch(PDO::FETCH_ASSOC);
            }
        } catch (Exception $e) {
            die($e->getMessage());
        }

        return $data['montant'];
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
            'Authorization: Bearer wave_ci_prod_QPqtloWqepC-bbSz_GGTKlBm8vgopNcgBv7-r0hCW-9UlxYAHVECdTRU5TLweboyGdQ_ZS3G_0HYNiYEhIh9lRTs_I6JpZNXxg', //Bearer + apiKey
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
    
    
    public function insert($table, array $data) {
        $sql = "INSERT INTO $table (";
        $a = 0;
        foreach ($data as $key) {
            $a++;
        }

        $n = 0;
        foreach ($data as $key => $value) {
            $n++;
            if ($a == $n)
                $sql .= $key;
            else
                $sql .= $key . ",";
        }
        $sql .= ") VALUES(";
        for ($i = 1; $i <= $n; $i++) {
            if ($i == $n)
                $sql .= "?";
            else
                $sql .= "?,";
        }
        $sql .= ")";
        $tableau = array();

        $x = 0;
        foreach ($data as $key => $value) {
            $tableau[$x] = $value;
            $x++;
        }

    try {
        $query = $this->pdo->getCon()->prepare($sql);
        if ($query->execute($tableau)){ 
        // $this->$lastId = $this->getConnexion()->lastInsertId();
            return true;
        }else
            return false;
    } catch (Exception $e) {
        die('erreur d\'insertion '.$e->getMessage());
    }
    }
    
    
    public function insertWithLastId($table, array $data) {
        $sql = "INSERT INTO $table (";
        $a = 0;
        foreach ($data as $key) {
            $a++;
        }

        $n = 0;
        foreach ($data as $key => $value) {
            $n++;
            if ($a == $n)
                $sql .= $key;
            else
                $sql .= $key . ",";
        }
        $sql .= ") VALUES(";
        for ($i = 1; $i <= $n; $i++) {
            if ($i == $n)
                $sql .= "?";
            else
                $sql .= "?,";
        }
        $sql .= ")";
        $tableau = array();

        $x = 0;
        foreach ($data as $key => $value) {
            $tableau[$x] = $value;
            $x++;
        }

    try {
        $query = $this->pdo->getCon()->prepare($sql);
        if ($query->execute($tableau)){ 
        return $this->pdo->getCon()->lastInsertId();
        }else
            return false;
    } catch (Exception $e) {
        die('erreur d\'insertion '.$e->getMessage());
    }
    }

    public function update($table, array $data)
    {
        $sql = "UPDATE $table SET ";
        $a = count($data);

        $n = 0;
        $ref = "";
        foreach ($data as $key => $value) {
            $n++;
            if ($n == ($a - 1))
                $sql .= $key . " = ? ";
            elseif ($n == $a)
                $ref = $key;
            else
                $sql .= $key . " = ?,";
        }
        $sql .= "WHERE $ref = ?";

        $tableau = array();
        $x = 0;
        foreach ($data as $key => $value) {
            $tableau[$x] = $value;
            $x++;
        }

        $query = $this->pdo->getCon()->prepare($sql);

        if ($query->execute($tableau))
            return true;
        else
            return false;
    }

    public function delete($table, array $data)
    {
        $sql = "DELETE FROM $table ";

        $n = 0;
        $ref = "";
        foreach ($data as $key => $value) {
            $ref = $key;
        }
        $sql .= "WHERE $ref = ?";

        $tableau = array();
        $x = 0;
        foreach ($data as $key => $value) {
            $tableau[$x] = $value;
            $x++;
        }
        //var_dump($tableau);
        $query = $this->pdo->getCon()->prepare($sql);

        if ($query->execute($tableau))
            return true;
        else
            return false;
    }
    
    public function contientValeurVide(array $tableau): bool {
        foreach ($tableau as $cle => $valeur) {
            if (empty($valeur) && $valeur !== 0 && $valeur !== '0') {
                return true;
            }
        }
        return false;
    }
    
    
    
    
    
    
    
}
