<!-- header -->
<?php require_once '../public/inc/header.php'; ?>
<!-- content  -->


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Mon Profil
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Mon Profil</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">

      <div class="row">
        <div class="col-md-3">
          <div class="box box-primary">
            <div class="box-body box-profile">
            <span><?=USER_ICON; ?></span>

              <h3 class="profile-username text-center"> <?=USER_NAME; ?></h3>

              <p class="text-muted text-center"><?=LIB_ROLE; ?></p>

              <ul class="list-group list-group-unbordered">
                <li class="list-group-item">
                  <b>+225 <?=USER_PHONE; ?></b> <a class="pull-right"><i class="fa fa-phone"></i></a>
                </li>
                <li class="list-group-item">
                  <b>Status</b> <a class="pull-right"><?=USER_STATUS; ?> </a>
                </li>
              </ul>

              <a href="<?=RACINE_2; ?>" class="btn btn-danger btn-block"><b>  <?=Validator::icon('long-arrow-left fa-lg'); ?> &nbsp;&nbsp; Rétour</b></a>
            </div>
            <!-- /.box-body -->
          </div>
        </div>
        <!-- /.col -->
        <div class="col-md-9">
          <div class="nav-tabs-custom">
            <ul class="nav nav-tabs">
              <li class="active"><a href="#activity" data-toggle="tab"><?=Validator::icon('lock'); ?> Mot de passe</a></li>
              <li><a href="#settings" data-toggle="tab"><?=Validator::icon('edit'); ?> Edit Profil</a></li>
            </ul>
            <div class="tab-content">
              <div class="active tab-pane" id="activity">

              <h4 class="text-sm" >MODIFIER LE MOT DE PASSE </h4>

                <div class="box"></div>
                <form class="formEditPasswordAdmin form-horizontal">
                      <!-- Mot de passe -->
                      <input type="hidden" class="form-control" name="role" value="<?=ROLE; ?>" placeholder="Entrez votre mot de passe" >

                      <div class="form-group">
                        <label for="an_password_pro">Ancien Mot de passe</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="an_password_pro" name="an_password_pro" placeholder="Entrez votre mot de passe" >
                            <span class="input-group-addon"><?=Validator::icon('lock'); ?></span>
                        </div>
                        <div class="error-message" id="an_password_proError"></div>
                    </div>

                      <!-- Mot de passe -->
                      <div class="form-group">
                        <label for="n_password_pro">Nouveau Mot de passe</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="n_password_pro" name="n_password_pro" placeholder="Entrez votre mot de passe" >
                            <span class="input-group-addon"><?=Validator::icon('lock'); ?></span>
                        </div>
                        <div class="error-message" id="n_password_proError"></div>
                    </div>
                    
                    <div class="form-group">
                    <div class="col-sm-offset-2 col-sm-10">
                    <button type="submit" class="btn btn-primary btn_action">Sauvegarder</button>
                    </div>
                  </div>
                </form>
              </div>
            

              <div class="tab-pane" id="settings">
                <form class="formEditProfil form-horizontal">
                <input type="hidden" class="form-control" id="piece_pro" value="00992HZHHA" name="piece_pro">

                <input type="hidden" class="form-control" name="role" value="<?=ROLE; ?>" placeholder="Entrez votre mot de passe" >
                    <!-- Nom -->
                    <div class="form-group">
                        <label for="nom_admin">Nom & Prénoms</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="nom_admin" value="<?=USER_NAME; ?>" name="nom_admin" placeholder="Entrez votre nom" >
                            <span class="input-group-addon"> <?=Validator::icon('user'); ?></span>
                        </div>
                        <div class="error-message" id="nom_adminError"></div>
                    </div>

                    <!-- Téléphone -->
                    <div class="form-group">
                        <label for="tel_admin">Numéro de Téléphone</label>
                        <div class="input-group">
                            <input type="tel"  class="form-control" id="tel_admin" value="<?=USER_PHONE; ?>" name="tel_admin" maxlength="10" placeholder="Entrez votre numéro">
                            <!-- <span class="input-group-text" id="networkLogo"></span> -->
                            <span class="input-group-addon"> <?=Validator::icon('phone'); ?></span>
                        </div>
                        <div class="error-message" id="tel_adminError"></div>

                    </div>
                 
                  <div class="form-group">
                    <div class="col-sm-offset-2 col-sm-10">
                    <button type="submit" class="btn btn-primary btn_action">Sauvegarder</button>
                    </div>
                  </div>
                </form>
              </div>
              <!-- /.tab-pane -->
            </div>
            <!-- /.tab-content -->
          </div>
          <!-- /.nav-tabs-custom -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
 

<!-- footer -->
<?php require_once '../public/inc/footer.php'; ?>
