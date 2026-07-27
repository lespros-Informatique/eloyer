<?php

require_once '../core/PrincipalRoute.php';

$route = new Router();

// Instanciation des contrôleurs
$forfaitController = new ForfaitController();
$homeController = new AccueilController();
$proController = new ProController();
$adminController = new AdminController();
$locataireController = new LocataireController();
$hebergeController = new HebergeController();
$userController = new UserController();
$apiControllerEloyerPro = new ApiControllerEloyerPro();
$apiControllerEloyer = new ApiControllerEloyer();
$apiControllerAdmin = new ApiControllerAdmin();

// Ajout des routes

$route->addRoute('/', [$homeController, 'index']); // Page de connexion
$route->addRoute('/home/success', [$homeController, 'success']); // Vue d'accueil
$route->addRoute('/home/error', [$homeController, 'error']); // Vue d'accueil

$route->addRoute('/adminController/add', [$adminController, 'add']); // Backend ajout user
$route->addRoute('/adminController/changer', [$adminController, 'changer']); // Backend ajout user
$route->addRoute('/adminController/edit', [$adminController, 'edit']); // Backend ajout user
$route->addRoute('/adminController/editPassword', [$adminController, 'editPassword']); // Backend ajout user
$route->addRoute('/adminController/editProfil', [$adminController, 'editProfil']); // Backend ajout user
$route->addRoute('/admin/edition/{params}', [$adminController, 'edition']); // Vue d'accueil
$route->addRoute('/admin/list', [$adminController, 'list']); // Vue d'accueil
$route->addRoute('/admin/decon', [$adminController, 'decon']); // Vue & backend deconnexion
$route->addRoute('/admin/edit', [$adminController, 'editView']); // Vue édit password
$route->addRoute('/adminController/connexion', [$adminController, 'connexion']); // Backend ajout user
$route->addRoute('/admin/profil', [$adminController, 'profil']); // Vue de profil

$route->addRoute('/locataire/list', [$locataireController, 'list']); // Vue de profil
$route->addRoute('/locataire/details/{params}', [$locataireController, 'detail']); // Vue de profil
$route->addRoute('/locataireController/edit', [$locataireController, 'edit']); // Vue de profil
$route->addRoute('/locataire/edition/{params}', [$locataireController, 'edition']); // Vue de profil
$route->addRoute('/locataireController/add', [$locataireController, 'add']); // Backend active année

$route->addRoute('/heberge/list', [$hebergeController, 'list']); // Vue de profil
$route->addRoute('/paiement/webhook-wave', [$hebergeController, 'webhook']); // Vue paiement
$route->addRoute('/paiementControl/add', [$hebergeController, 'add']); // Vue de profil

// eloyerPro
$route->addRoute('/services/eloyerPro/auth/{params}', [$apiControllerEloyerPro, 'authentification']); // Vue de authentification
$route->addRoute('/services/eloyerPro/appartement/{params}', [$apiControllerEloyerPro, 'appartement']); // Vue de appartement
$route->addRoute('/services/eloyerPro/locataire/{params}', [$apiControllerEloyerPro, 'locataire']); // Vue de locataire
$route->addRoute('/services/eloyerPro/loyers/{params}', [$apiControllerEloyerPro, 'loyer']); // Vue de loyers
$route->addRoute('/services/eloyerPro/type_appart/{params}', [$apiControllerEloyerPro, 'type']); // Vue de type
$route->addRoute('/services/eloyerPro/hebergement/{params}', [$apiControllerEloyerPro, 'heberge']); // Vue de hebergement

// eloyer
$route->addRoute('/services/eloyer/auth/{params}', [$apiControllerEloyer, 'authentification']); // Vue de authentification
$route->addRoute('/services/eloyer/calendar/{params}', [$apiControllerEloyer, 'calendrier']); // Vue de calendar
$route->addRoute('/services/eloyer/location/{params}', [$apiControllerEloyer, 'location']); // Vue de location
$route->addRoute('/services/eloyer/passwords/{params}', [$apiControllerEloyer, 'passwordLocataire']); // Vue de password updating
$route->addRoute('/services/eloyer/chatService/{params}', [$apiControllerEloyer, 'message']); // Vue de messagerie
$route->addRoute('/services/eloyer/utils/{params}', [$apiControllerEloyer, 'utils']); // Vue de messagerie

//admin
$route->addRoute('/services/admin/auth/{params}', [$apiControllerAdmin, 'authentification']); // Vue de authentification
$route->addRoute('/services/admin/discussion/{params}', [$apiControllerAdmin, 'discussion']); // Vue de messagerie
$route->addRoute('/services/admin/chatService/{params}', [$apiControllerAdmin, 'message']); // Vue de messagerie
$route->addRoute('/services/admin/utils/{params}', [$apiControllerAdmin, 'utils']); // Vue de messagerie

$route->addRoute('/forfait/list', [$forfaitController, 'list']); // Backend active année
$route->addRoute('/forfaitController/add', [$forfaitController, 'add']); // Backend active année
$route->addRoute('/forfaitController/edit', [$forfaitController, 'edit']); // Backend active année
$route->addRoute('/forfait/edition/{params}', [$forfaitController, 'edition']); // Vue détail paiement

$route->addRoute('/pro/list', [$proController, 'list']); // Backend active année
$route->addRoute('/pro/actif', [$proController, 'actif']); // Backend active année
$route->addRoute('/pro/inactif', [$proController, 'inactif']); // Backend active année
$route->addRoute('/proController/add', [$proController, 'add']); // Backend ajout user
$route->addRoute('/proController/editPhoto', [$proController, 'editPhoto']); // Backend ajout user
$route->addRoute('/pro/details/{params}', [$proController, 'detail']); // Vue détail paiement
$route->addRoute('/pro/appart_details/{params}', [$proController, 'appart_detail']); // Vue détail paiement

$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (strpos($url, '/eloyer/public') === 0) {
    $url = str_replace('/eloyer/public', '', $url);
} elseif (strpos($url, '/eloyer') === 0) {
    $url = str_replace('/eloyer', '', $url);
}
// echo 'URL traitée : ' . $url . '<br>'; // Débogage pour vérifier l'URL après retrait du préfixe

$route->run($url);
