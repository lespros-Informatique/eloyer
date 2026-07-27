<!-- header -->
<?php require_once '../public/inc/header.php'; ?>
<!-- content  -->


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        INFO APPARTEMENT
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><?=Validator::icon('dashboard'); ?> Home</a></li>
        <li class="active">Détails Appartements</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">

      <div class="row">
        <div class="col-md-3">
          <!-- info pro -->
          <div class="box box-success">
            <div class="box-body box-profile">
              <ul class="list-group list-group-unbordered">
              <li class="list-group-item">
                  <b><?=$appart['code_appart'] ??'Aucun'; ?></b> <a class="pull-right"> <span class="text-sm" >Code</span>  <?=Validator::icon('credit-card'); ?></a>
                </li>
                <li class="list-group-item">
                  <b><?=$appart['libelle_appart'] ??'Aucun'; ?></b> <a class="pull-right"> <span class="text-sm" >Libelle</span> <?=Validator::icon('home'); ?></a>
                </li>
              <li class="list-group-item">
                  <b><?=$appart['situation_appart'] ??'Aucun'; ?></b> <a class="pull-right"> <span class="text-sm" >Situation</span> <?=Validator::icon('map-marker'); ?></a>
                </li>
                <li class="list-group-item">
                  <b><?= number_format($appart['prix_appart']??0, 0, '.', ' '); ?> F</b> <a class="pull-right"><span class="text-sm" >Prix</span>  <?=Validator::icon('money'); ?></a>
                </li>
              </ul>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- end info pro -->
          
        </div>
        
        <!-- /.col -->
        <div class="col-md-9">
          <div class="nav-tabs-custom box-success">
            <ul class="nav nav-tabs">
              <li class="active"><a href="#activity" data-toggle="tab"> <?=Validator::icon('info-circle') ?> PLUS D'INFOS</a></li>
              <li><a href="#timeline" data-toggle="tab"><?=Validator::icon('edit'); ?> MODIFIER</a></li>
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
                                    
                                <div class="col-md-6"><!-- info locataire -->
                                <span>INFO LOCATAIRE</span>

                                <div class="box box-success">
                                    <div class="box-body box-profile">
                                    <ul class="list-group list-group-unbordered">
                                    <li class="list-group-item">
                                        <b><?=$appart['nom_locataire'] ??'Aucun'; ?></b> <a class="pull-right"> <span class="text-sm">Nom & Prénoms</span> <?=Validator::icon('user'); ?></a>
                                        </li>
                                        <li class="list-group-item">
                                        <b><?=$appart['telephone_locataire'] ??'Aucun'; ?></b> <a class="pull-right"> <span class="text-sm">Téléphone</span> <?=Validator::icon('phone'); ?></a>
                                        </li>
                                    <li class="list-group-item">
                                        <b><?=$appart['profession_locataire'] ??'Aucun'; ?></b> <a class="pull-right">  <span class="text-sm" >Profession</span> <?=Validator::icon('briefcase'); ?></a>
                                        </li>
                                    </ul>
                                    </div>
                                </div>
                                
                                </div><!-- fin locataire -->
                                 
                                    <div class="col-md-6"><!-- location -->
                                <span>INFO LOCATION</span>

                                        <div class="box box-success">
                                            <div class="box-body box-profile">
                                            <ul class="list-group list-group-unbordered">
                                            <li class="list-group-item">
                                                <b><?= number_format($appart['caution_location']??0, 0, '.', ' '); ?> F</b> <a class="pull-right"><span class="text-sm">Montant</span>  <?=Validator::icon('money'); ?></a>
                                                </li>
                                                <li class="list-group-item">
                                                <b><?=$appart['date_created'] ??'Aucun'; ?></b> <a class="pull-right"> <span class="text-sm">Date début</span> <?=Validator::icon('calendar') ?></a>
                                                </li>
                                                <li class="list-group-item">
                                                <b><?=$appart['date_sortie']??'Aucune date pour l\'instant' ?></b>  <a class="pull-right"> <span class="text-sm">Date fin</span> <?=Validator::icon('calendar'); ?></a>
                                                </li>
                                            </ul>
                                            </div>
                                        </div>
                                        
                                        </div><!-- fin location -->
                                <a href="#" class="btn btn-danger"><b>  <?=Validator::icon('long-arrow-left fa-lg'); ?> &nbsp;&nbsp; Rétour</b></a>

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
              <!-- /.tab-pane -->
         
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
