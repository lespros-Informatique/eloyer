<!-- header -->
<?php require_once '../public/inc/header.php'; ?>
<!-- content  -->


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        INFO PROPRIETAIRE
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><?=Validator::icon('dashboard'); ?> Home</a></li>
        <li class="active">Détails Propriétaire</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">

      <div class="row">
        <div class="col-md-3">
          <!-- info pro -->
          <div class="box box-primary">
            <div class="box-body box-profile">
               <span><?=USER_ICON; ?></span>
              <h3 class="profile-username text-center"> <?=$pro['nom_pro']; ?></h3>

              <p class="text-muted text-center text-sm"><?='PRO'; ?></p>

              <ul class="list-group list-group-unbordered">
              <li class="list-group-item">
                  <b><?=$pro['code_pro']; ?></b> <a class="pull-right"> <?=Validator::icon('credit-card'); ?></a>
                </li>
                <li class="list-group-item">
                  <b>+225 <?=$pro['telephone_pro']; ?></b> <a class="pull-right"><?=Validator::icon('phone'); ?></a>
                </li>
                <li class="list-group-item">
                  <b> <?=$pro['piece_pro']; ?> :</b> <a class="pull-right"> <?=Validator::icon('id-card'); ?></a>
                </li>
                <li class="list-group-item">
                <b> PHOTO RECTO &nbsp;&nbsp;   <?=Validator::icon('long-arrow-right fa-lg'); ?></b> <a target="_blank" href="<?=RACINE.$pro['photo_recto_pro']; ?>" class="pull-right"><?=Validator::icon('image'); ?></a>
                </li>
                <li class="list-group-item">
                    
                  <b> PHOTO VERSO  &nbsp;&nbsp; <?=Validator::icon('long-arrow-right fa-lg'); ?> </b> <a target="_blank" href="<?=RACINE.$pro['photo_verso_pro']; ?>" class="pull-right"><?=Validator::icon('image'); ?></a>
                </li>
              </ul>
              <!-- info heberge -->
              <h4>INFO HEBERGEMENT</h4>
            <div class="box box-primary">
                <div class="box-body box-profile">
              <ul class="list-group list-group-unbordered">
              <li class="list-group-item">
                  <b><?=$heberge['date_heberge'] ?? 'Aucun'; ?></b> <a class="pull-right"><?=Validator::icon('calendar-minus-o'); ?></a>
                </li>
                <li class="list-group-item">
                  <b><?=$heberge['libelle_forfai'] ?? 'Aucun'; ?></b> <a class="pull-right"><?=Validator::icon('bank'); ?></a>
                </li>
                <li class="list-group-item">
                  <b><?= number_format($heberge['prix_forfait'], 0, '.', ' '); ?> F</b> <a class="pull-right"><?=Validator::icon('money'); ?></a>
                </li>
                <li class="list-group-item">
                  <b>Status</b> <a class="pull-right"><?=Validator::viewStatus('unlock-alt', 'lock', $heberge['statut'] ?? 'Aucun', STATUS_APPART_OCCUPE); ?> </a>
                </li>
              </ul>

              <a href="<?=RACINE_2; ?>pro/list" class="btn btn-danger btn-block"><b> <?=Validator::icon('long-arrow-left fa-lg'); ?> &nbsp;&nbsp; Rétour</b></a>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- end info heberge -->
            </div>
            <!-- /.box-body -->
          </div>
          <!-- end info pro -->
          
        </div>
        
        <!-- /.col -->
        <div class="col-md-9">
          <div class="nav-tabs-custom">
            <ul class="nav nav-tabs">
              <li class="active"><a href="#activity" data-toggle="tab"> <?=Validator::icon('home'); ?> APPARTEMENT</a></li>
              <li><a href="#timeline" data-toggle="tab"><?=Validator::icon('money'); ?> PAIEMENT</a></li>
              <li><a href="#settings" data-toggle="tab"><?=Validator::icon('lock'); ?> MOT DE PASSE</a></li>
            </ul>
            <div class="tab-content">
              <div class="active tab-pane" id="activity">
                    <!-- Main content -->
                    <section class="content">
                      <h4 class="text-sm" >LISTE DES DEPPARTEMENTS</h4>
                      <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body table-responsive">
                          <table id="example1" class="table table-bordered table-striped">
                            <thead>
                            <tr>
                              <th>N°</th>
                              <th>CODE APPART</th>
                              <th>TYPE APPART</th>
                              <th>LIBELLE</th>
                              <th>PRIX (mensuel)</th>
                              <th>SITUATION DEPPART</th>
                              <th>STATUS</th>
                              <th>DETAILS</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                                $i = 0;
                                if (!empty($apparts)) {
                                    foreach ($apparts as  $value) {
                                        ++$i;
                                        $status = Validator::viewStatus('unclock-alt', 'lock', $value['status'], STATUS_APPART_OCCUPE);
                                        $cryptedParams = $this->validator->crypter($value['id_appart']); ?>
                                      <tr style="background-color: <?=Validator::trColor($i); ?>">
                                        
                                        <td><?=$i; ?></td>
                                        <td><?=$value['code_appart']; ?></td>
                                        <td><?=$value['libelle_type']; ?></td>
                                        <?= Validator::truncateText($value['libelle_appart'], 10); ?>
                                        <td><?= number_format($value['prix_appart'], 0, '.', ' '); ?> F</td>
                                        <?= Validator::truncateText($value['situation_appart'], 10); ?>
                                        <td><?=$status; ?></td>
                                        <td><a href="<?=RACINE_2; ?>pro/appart_details/<?=$cryptedParams; ?>" class="btn btn-primary btn-xs"><?=Validator::icon('info-circle'); ?>  Détail</a></td>                  
                              </tr>
                              <?php
                                    }
                                } ?>
                            
                            </tbody>
                        
                          </table>
                        </div>
                        <!-- /.box-body -->
                      </div>
                    </section>
                   
                <!-- separateur -->
                <div class="post clearfix"></div>
                <!-- /.separateur -->
              </div>
              <!-- Heberge Paiement -->
              <div class="tab-pane" id="timeline">
                    <!-- Main content -->
                    <section class="content">
                      <h4 class="text-sm" >LISTE DES PAIEMENT D'ABONNEMENT</h4>
                      <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body table-responsive">
                          <table id="example1" class="table table-bordered table-striped">
                            <thead>
                            <tr>
                              <th>N°</th>
                              <th>CODE PAIEMENT</th>
                              <th>MODE PAIEMENT</th>
                              <th>MONTANT</th>
                              <th>DATE</th>
                              <th>STATUS</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                                $i = 0;
                                if (!empty($paiements)) {
                                    foreach ($paiements as  $value) {
                                        ++$i;
                                        $status = Validator::viewStatus('check-circle', 'times', $value['status'], STATUS_PAIEMENT_VALIDED); ?>
                                      <tr style="background-color: <?=Validator::trColor($i); ?>">
                                        
                                        <td><?=$i; ?></td>
                                        <td><?=$value['code_paiement']; ?></td>
                                        <td><?=$value['mode_paiement']; ?></td>
                                        <td><?= number_format($value['montant_paiement'], 0, '.', ' '); ?> F</td>
                                        <?= Validator::truncateText($value['date_debut'], 10); ?>
                                        <td><?=$status; ?></td>
                              </tr>
                              <?php
                                    }
                                } ?>
                            
                            </tbody>
                        
                          </table>
                        </div>
                        <!-- /.box-body -->
                      </div>
                    </section>
                   
                <!-- separateur -->
                <div class="post clearfix"></div>
                <!-- /.separateur -->
              </div>
              <!-- /.tab-pane -->
              <div class="tab-pane" id="settings">
              <h4 class="text-sm" >MODIFIER LE MOT DE PASSE </h4>

               <div class="box"></div>
                <form class="formPassword">
                     <!-- Mot de passe -->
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
                      <button type="submit" class="btn btn-danger">Submit <?=Validator::icon('long-arrow-right'); ?> </button>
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
