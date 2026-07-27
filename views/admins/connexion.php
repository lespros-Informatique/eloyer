<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Connexion - E-loyer</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="<?=RACINE; ?>bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?=RACINE; ?>bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?=RACINE; ?>dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="<?=RACINE; ?>dist/css/custom.css">
    <link rel="stylesheet" href="<?=RACINE; ?>assets/css/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body class="body-con">
    <div class="login-box">
        <div class="login-logo">
            <img src="<?= RACINE; ?>assets/img/logo/e-logo.png" alt="Logo" height="50" width="150">
            <!-- <h3>Connexion à E-loyer</h3> -->
        </div>
        <div class="login-box-body">
            <form class="connexionForm" method="POST">
                <div class="form-group">
                    <!-- <label for="tel">Numéro de Téléphone</label> -->
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-phone"></i></span>
                        <input type="tel" autocomplete="off" class="form-control"  name="tel" value="0566015510" id="tel" oninput="validatePhoneNumber('tel', 'telError', 'networkLogo')" maxlength="10" placeholder="Entrez votre numéro de téléphone">
                        <span class="input-group-addon input-group-text" id="networkLogo"></span>
                    </div>
                    <div class="error-message" id="telError" style="color: red; font-size: 14px;"></div>

                </div>
                <div class="form-group">
                    <!-- <label for="password">Mot de passe</label> -->
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                        <input type="password" class="form-control" name="password" value="ADMIN-01" id="password" placeholder="Entrez votre mot de passe">
                        <span class="input-group-addon input-group-text" onclick="togglePassword()"><i class="fa fa-eye" id="togglePasswordIcon"></i></span>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-block btnConnexion">Se connecter <i class="fa fa-sign-in"></i></button>
            </form>
        </div>
    </div>
    <footer class="footer">
        <p>&copy; 2024 E-loyer. Tous droits réservés.</p>
    </footer>
    <script src="assets/js/core/jquery.3.2.1.min.js"></script>
    <script src="json/func.js"></script>
    <script src="json/ajax.js"></script>
</body>
</html>