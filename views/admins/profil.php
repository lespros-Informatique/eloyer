<!-- header -->
<?php require_once '../public/inc/header.php'; ?>
<!-- content  -->
<!-- pour super admin --->
<?php  if (ROLE == ROLE_ADMIN) {  ?>
	<?php  require_once 'profil_admin.php'; ?>
<?php } ?>
<!-- fin super admin -->
<!-- pour pro -->
<?php  if (ROLE == ROLE_PRO) { ?>
	<?php  require_once 'profil_pro.php'; ?>
<?php } ?>
<!-- fin pro -->
<!-- footer -->
<?php require_once '../public/inc/footer.php'; ?>
