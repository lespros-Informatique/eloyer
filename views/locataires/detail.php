<!-- header -->
<?php require_once '../public/inc/header.php'; ?>
<!-- content  -->


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        INFO LOCATAIRE
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><?=Validator::icon('dashboard'); ?> Home</a></li>
        <li class="active">Détails Locataire</li>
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
              <h3 class="profile-username text-center"> <?=$locataire['nom_locataire']; ?></h3>

              <p class="text-muted text-center text-sm"><?='Locataire'; ?></p>

              <ul class="list-group list-group-unbordered">
              <li class="list-group-item">
                  <b><?=$locataire['code_locataire']; ?></b> <a class="pull-right"> <?=Validator::icon('credit-card'); ?></a>
                </li>
                <li class="list-group-item">
                  <b>+225 <?=$locataire['telephone_locataire']; ?></b> <a class="pull-right"><?=Validator::icon('phone'); ?></a>
                </li>
                <li class="list-group-item">
                  <b> <?=$locataire['profession_locataire']; ?></b> <a class="pull-right"><?=Validator::icon('briefcase'); ?></a>
                </li>
              </ul>
              <a href="<?=RACINE_2; ?>locataire/list" class="btn btn-danger btn-block"><b> <?=Validator::icon('long-arrow-left fa-lg'); ?> &nbsp;&nbsp; Rétour</b></a>
            
          <!-- end info location -->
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
              <li><a href="#timeline" data-toggle="tab"><?=Validator::icon('money'); ?> PAIEMENT LOYER</a></li>
            </ul>
            <div class="tab-content">
              <div class="active tab-pane" id="activity">
                 <!-- Main content -->
                 <section class="content">
                      <h4 class="text-sm" ></h4>
                      <div class="box ">
                        <!-- /.box-header -->
                             <!-- Default box -->
                            <div class="box">
                                <div class="box-header with-border">
                                <div class="box-tools pull-right">
                                    <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Ferme & Ouvrir">
                                     <?=Validator::icon('minus'); ?> </button>
                                    <button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Fermeture temporaire">
                                     <?=Validator::icon('times'); ?> </button>
                                </div>
                                </div>
                                <div class="box-body">
                                <div class="row">
                                <div class="col-md-6"><!-- location -->
                                      <span>INFO LOCATION</span>

                                        <div class="box box-success">
                                            <div class="box-body box-profile">
                                            <ul class="list-group list-group-unbordered">
                                            <li class="list-group-item">
                                            <b><?=$location['date_location'] ?? 'Aucun'; ?></b> <a class="pull-right"><span class="text-sm" >Entrée</span> <?=Validator::icon('calendar-minus-o'); ?></a>
                                                </li>
                                                <li class="list-group-item">
                                                <b><?=$location['date_sortie'] ?? 'Aucun'; ?></b> <a class="pull-right"><span class="text-sm" >Sortie</span> <?=Validator::icon('calendar-minus-o'); ?></a>
                                                </li>
                                                <li class="list-group-item">
                                                <b><?= number_format($location['caution_location'], 0, '.', ' '); ?> F</b> <a class="pull-right"><span class="text-sm" >Caution</span>  <?=Validator::icon('money'); ?></a>
                                              </li>
                                              <li class="list-group-item">
                                                <b>Status</b> <a class="pull-right"><?=Validator::viewStatus('check-circle', 'times', $location['statut'] ?? 'Aucun', STATUS_APPART_OCCUPE); ?> </a>
                                              </li>
                                            </ul>
                                            </div>
                                        </div>
                                        
                                        </div><!-- fin location -->

                                <div class="col-md-6"><!-- info appartement -->
                                <span>INFO APPARTEMENT</span>

                                <div class="box box-success">
                                    <div class="box-body box-profile">
                                    <ul class="list-group list-group-unbordered">
                                    <li class="list-group-item">
                                        <b><?=$location['libelle_appart']; ?></b> <a class="pull-right"> <span class="text-sm">Nom & Prénoms</span> <?=Validator::icon('user'); ?></a>
                                        </li>
                                        <li class="list-group-item">
                                        <b><?=$location['prix_appart']; ?></b> <a class="pull-right"> <span class="text-sm">Téléphone</span> <?=Validator::icon('phone'); ?></a>
                                        </li>
                                    <li class="list-group-item">
                                        <b><?=$location['situation_appart']; ?></b> <a class="pull-right">  <span class="text-sm" >Profession</span> <?=Validator::icon('briefcase'); ?></a>
                                        </li>
                                        <li class="list-group-item">
                                                <b>Status</b> <a class="pull-right"><?=Validator::viewStatus('check-circle', 'times', $location['statut'] ?? 'Aucun', STATUS_APPART_OCCUPE); ?> </a>
                                              </li>
                                    </ul>
                                    </div>
                                </div>
                                
                                </div><!-- fin locataire -->
                                 
                                    
                                    </div>
                                </div>

                            </div>
                        <!-- /.box-body -->
                      </div>
                    </section>
                   
                <!-- separateur -->
                <div class="post clearfix"></div>
                <!-- /.separateur -->
              </div>
              <!-- location Paiement -->
              <div class="tab-pane" id="timeline">
                    <!-- Main content -->
                    <section class="content">
                      <h4 class="text-sm" >LISTE DES PAIEMENT DU LOYER</h4>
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
                                        <td><?=$value['code_loyer']; ?></td>
                                        <td><?=$value['mode_paiement']; ?></td>
                                        <td><?= number_format($value['montant_loyer'], 0, '.', ' '); ?> F</td>
                                        <?= Validator::truncateText($value['date_created'], 10); ?>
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
