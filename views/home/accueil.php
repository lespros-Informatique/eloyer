<!-- header -->

<?php require_once '../public/inc/header.php'; ?>

<!-- pour super admin --->
<?php  if (ROLE == ROLE_ADMIN) {  ?>
	<?php  require_once '../public/inc/sub_home/super_admin.php'; ?>
<?php } ?>
<!-- fin super admin -->
<!-- pour pro -->
<?php  if (ROLE == ROLE_PRO) { ?>
	<?php  require_once '../public/inc/sub_home/pro_admin.php'; ?>
<?php } ?>
<!-- fin pro -->
<!-- footer -->
<?php require_once '../public/inc/footer.php'; ?>