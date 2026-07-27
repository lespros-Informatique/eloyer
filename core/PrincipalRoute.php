<?php
require_once '../config/Database.php';
require_once '../models/Validator.php';
require_once '../models/Functions.php';
require_once '../core/Router.php';
require_once '../firebase_notification_sender.php';

require_once '../models/home/ModelHome.php';
require_once '../models/admins/ModelAdmin.php';
require_once '../models/pros/ModelPro.php';
require_once '../models/forfaits/ModelForfait.php';
require_once '../models/apparts/ModelAppart.php';
require_once '../models/locataires/ModelLocataire.php';
require_once '../models/heberges/ModelHeberge.php';

require_once '../controllers/apis/ApiControllerEloyerPro.php';
require_once '../controllers/apis/ApiControllerEloyer.php';
require_once '../controllers/apis/ApiControllerAdmin.php';
require_once '../controllers/forfaits/ForfaitController.php';
require_once '../controllers/admins/AdminController.php';
require_once '../controllers/home/AccueilController.php';
require_once '../controllers/pros/ProController.php';
require_once '../controllers/locataires/LocataireController.php';
require_once '../controllers/heberges/hebergeController.php';
require_once '../controllers/users/UserController.php';

