<!-- header -->
<?php require_once '../public/inc/header.php'; ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Edition
        <small>Tableau Intelligent</small>
		<span>

			<a href="<?=RACINE_2; ?>admin/list" class="btn btn-success pull-right  "> <?=Validator::icon('list'); ?> Liste Admins</a>
		</span>
      </h1>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12 ">
          <!-- /.box -->

          <div class="box col-md-6">
            <div class="box-header">
            </div>
            <!-- /.box-header -->
            <form class="formEditAdmin">
              <input type="hidden" name="id_admin" value="<?=$admin['id_admin']; ?>">
            <!-- Nom -->
            <div class="form-group">
                <label for="nom_admin">Nom</label>
                <div class="input-group">
                    <input type="text" class="form-control" id="nom_admin" value="<?=$admin['nom_admin']; ?>" name="nom_admin" placeholder="Entrez votre nom" >
                    <span class="input-group-addon"> <?=Validator::icon('user'); ?></span>
                </div>
                <div class="error-message" id="nom_adminError"></div>
            </div>

            <!-- Téléphone -->
            <div class="form-group">
                <label for="tel_admin">Numéro de Téléphone</label>
                <div class="input-group">
                    <input type="tel"  class="form-control" id="tel_admin" value="<?=$admin['telephone_admin']; ?>" name="tel_admin" maxlength="10" placeholder="Entrez votre numéro">
                    <!-- <span class="input-group-text" id="networkLogo"></span> -->
                    <span class="input-group-addon"> <?=Validator::icon('phone'); ?></span>
                </div>
                <div class="error-message" id="tel_adminError"></div>

            </div>

            <div class="form-group">
            <label for="select-option ">Role</label>
            <div class="input-group">

            <select class="form-control" id="role" name="role_id">
            <option value=" <?= $admin['id_role']; ?> " class="text-center"> <?= $admin['libelle']?> </option>
                <?php
                foreach ($roles as $role) {
                    if ($role['id_role'] != $admin['id_role']) {
                        ?>

                <option value=" <?= $role['id_role']; ?> "> <?= $role['libelle']; ?> </option>
                
                  <?php
                    }
                }?>
            </select>
            <span class="input-group-addon"> <?=Validator::icon('user-secret'); ?></span>
            </div>
            <div class="error-message" id="roleError"></div>
        </div>

  				<!-- Pied de page -->
				<div class="modal-footer">
					<button type="submit" class="btn btn-primary btn_actions">Sauvegarder</button>
					<span type="button" class="btn btn-danger" data-dismiss="modal">Annuler</span>
				</div>
                </form>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
    <!-- /.content -->
<!-- footer -->
<?php require_once '../public/inc/footer.php'; ?>
