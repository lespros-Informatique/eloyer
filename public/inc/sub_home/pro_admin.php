
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Dashboard
        <small>Control panel</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?=RACINE_2; ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Dashboard</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <!-- Small boxes (Stat box) -->
      <div class="row">
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
            <div class="inner">
              <h3 class="stat-box" data-target="<?=$totalPro; ?>"><?=$totalPro; ?></h3>

              <p>Total propriétaire</p>
            </div>
            <div class="icon">
              <?=Validator::icon('users'); ?>
            </div>
            <a href="<?=RACINE_2; ?>pro/list" class="small-box-footer">Plus d'info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-green">
            <div class="inner">
              <h3 class="stat-box" data-target="<?=$proActif; ?>"><?=$proActif; ?></h3>

              <p>Total actif</p>
            </div>
            <div class="icon">
              <?=Validator::icon('unlock-alt'); ?>
            </div>
            <a href="<?=RACINE_2; ?>pro/actif" class="small-box-footer">Plus  d'info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
              <h3 class="stat-box" data-target="<?=$proInactif; ?>"><?=$proInactif; ?></h3>

              <p>Propriétaire Inactif</p>
            </div>
            <div class="icon">
            <?=Validator::icon('lock'); ?>
            </div>
            <a href="<?=RACINE_2; ?>pro/inactif" class="small-box-footer">Plus  d'info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-yellow">
            <div class="inner">
              <h3 class="stat-box" data-target="<?=number_format($totalMont ??0, 0, '.', ' '); ?>"><?=number_format($totalMont.'00', 0, '.', ' '); ?> <sup style="font-size: 20px">F</sup></h3>

              <p>Montant payé</p>
            </div>
            <div class="icon">
            <?=Validator::icon('money'); ?>
            </div>
            <a href="<?=RACINE_2; ?>" class="small-box-footer">Plus  d'info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
      </div>
      <!-- /.row -->

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->