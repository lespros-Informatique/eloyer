<?php
require_once '../models/Validator.php';
require_once 'securite.php';

// $validator = new Validator();
// header('Content-Type: text/html; charset=utf-8');
// if(!(isset($_SESSION['user']))){
//   header('location: '.RACINE);
// }
// session_destroy(); // Ensure session is started to access session variables
// var_dump($_SESSION['user'] ?? 'Aucun utilisateur connecté'); // Debugging line to check session user
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>E-loyer</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="<?=RACINE; ?>bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?=RACINE; ?>bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="<?=RACINE; ?>bower_components/Ionicons/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?=RACINE; ?>dist/css/AdminLTE.min.css">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="<?=RACINE; ?>dist/css/skins/_all-skins.min.css">
  <!-- Morris chart -->
  <link rel="stylesheet" href="<?=RACINE; ?>bower_components/morris.js/morris.css">
  <!-- jvectormap -->
  <link rel="stylesheet" href="<?=RACINE; ?>bower_components/jvectormap/jquery-jvectormap.css">
  <!-- Date Picker -->
  <link rel="stylesheet" href="<?=RACINE; ?>bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="<?=RACINE; ?>bower_components/bootstrap-daterangepicker/daterangepicker.css">
  <!-- bootstrap wysihtml5 - text editor -->
  <link rel="stylesheet" href="<?=RACINE; ?>plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
  <link rel="stylesheet" href="<?=RACINE; ?>plugins/pace/pace.min.css">
  <link rel="stylesheet" href="<?=RACINE; ?>bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
  <link rel="stylesheet" href="<?=RACINE; ?>assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="<?=RACINE; ?>assets/js/core/jquery.3.2.1.min.js"></script>

</head>
<!-- <body > -->
	<!-- debut bande -->

	<!-- fin bande -->
<!-- pour super admin -->
<?php  if (ROLE == ROLE_ADMIN) { ?>
	<?php  require_once 'sub_header/super_admin.php'; ?>
<?php } ?>
<!-- fin super admin -->

<!-- pour pro -->
<?php  if (ROLE == ROLE_PRO) { ?>
	<?php  require_once 'sub_header/pro_admin.php'; ?>
<?php } ?>
<!-- fin pro -->
