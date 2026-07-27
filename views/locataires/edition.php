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

			<a href="<?=RACINE_2; ?>locataire/list" class="btn btn-success pull-right  "> <?=Validator::icon('list'); ?> Liste locataires</a>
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
            <form class="formEditLocataire">
              <input type="hidden" name="id_locataire" value="<?=$locataire['id_locataire']; ?>">
                    
                    <!-- Nom -->
                    <div class="form-group">
                        <label for="nom_locataire">Nom & Prenoms: </label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="nom_locataire" value="<?=$locataire['nom_locataire']; ?>" name="nom_locataire" placeholder="Entrez votre nom" >
                            <span class="input-group-addon"> <?=Validator::icon('user'); ?></span>
                        </div>
                        <div class="error-message" id="nom_locataireError"></div>
                    </div>

                    <!-- Téléphone -->
                    <div class="form-group">
                        <label for="tel_locataire">Numéro de Téléphone: </label>
                        <div class="input-group">
                            <input type="tel" class="form-control" id="tel_locataire" value="<?=$locataire['telephone_locataire']; ?>" name="tel_locataire" maxlength="10" placeholder="Entrez votre numéro">
                            <!-- <span class="input-group-text" id="networkLogo"></span> -->
                            <span class="input-group-addon"> <?=Validator::icon('phone'); ?></span>
                        </div>
                        <div class="error-message" id="tel_locataireError"></div>

                    </div>

                    <div class="form-group">
                        <label for="profession_locataire">Profession: </label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="profession_locataire" value="<?=$locataire['profession_locataire']; ?>" name="profession_locataire" placeholder="Entrez votre nom" >
                            <span class="input-group-addon"> <?=Validator::icon('user'); ?></span>
                        </div>
                        <div class="error-message" id="profession_locataireError"></div>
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
