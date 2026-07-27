<?php require_once 'config.php'; ?>

<?php

define('ROOT', $_SERVER['DOCUMENT_ROOT']);
// define('RACINE', "https://tontine.dndcorporations.com/");
define('RACINE', 'http://localhost/eloyer/');
// define('RACINE', 'https://eloyer.jetrouvtout.com/');

define('RACINE_2', '/eloyer/public/');

// define("ANNEE", $_SESSION['user']['campagne_id'] ?? null);
define('USER_NAME', $_SESSION['user']['nom_admin'] ?? $_SESSION['user']['nom_pro'] ?? null);
define('USER_PHONE', $_SESSION['user']['telephone_admin'] ?? $_SESSION['user']['telephone_pro'] ?? null);
define('USER_ID', $_SESSION['user']['id_admin'] ?? $_SESSION['user']['id_pro'] ?? null);
define('ROLE', $_SESSION['user']['statut_r'] ?? null);
define('LIB_ROLE', ROLE == 1 ? 'SUPER ADMIN' : 'ADMIN');
define('ADMIN_STATUS', ($_SESSION['user']['status'] ?? null) == STATUS_ADMIN ? '<i class="fa  fa-lock fa-lg text-danger"></i>' : '<i class="fa  fa-unlock-alt fa-lg text-success "></i>');
define('PRO_STATUS', ($_SESSION['user']['status'] ?? null) == STATUS_PRO_ACTIF ? '<i class="fa  fa-lock fa-lg text-danger"></i>' : '<i class="fa  fa-unlock-alt fa-lg text-success "></i>');
define('PRO_PIECE',  $_SESSION['user']['piece_pro'] ?? null);
define('PRO_RECTO',  $_SESSION['user']['photo_recto_pro'] ?? null);
define('PRO_VERSO',  $_SESSION['user']['photo_verso_pro'] ?? null);


define('USER_STATUS', (ROLE == ROLE_PRO) ? PRO_STATUS : ADMIN_STATUS);

define('E_LOGO', '<img src="'.RACINE.'/assets/img/logo/e-logo.png" alt="LOGO" style="position: relative; bottom:25px;" width="100" height="100">');
define('E_ICON', '<img src="'.RACINE.'/assets/img/logo/e-icon.png" alt="LOGO" style="position: relative; bottom:25px;" width="100" height="100">');
define('USER_ICON', '<p class="text-center"  ><i class="fa fa-user-circle fa-lg"></i></p>');

define('IMG_ICON', RACINE.'assets/img/logo/e-logo.png');
define('TITLE_ICON', 'DienDi Tontine');
