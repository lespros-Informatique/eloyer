<!-- header -->
<?php require_once '../public/inc/header.php'; ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Liste des heberge
        <small>Tableau Intelligent</small>
		<span>
			<button type="button" class="btn btn-success pull-right  "  data-toggle="modal" data-target="#myModal"> <?=Validator::icon('money'); ?> Payer Mon hebergement</button>
		</span>
      </h1>
    </section>

    <!-- Main content -->
    <section class="content">
    <div class="row ">
  <div class="col-md-4">
  <span>INFO HEBERGEMENT</span>

<div class="box box-success">
    <!-- <div class="box-body box-profile"> -->
    <ul class="list-group list-group-unbordered">
      <li class="list-group-item">
        <b>Type Hebergement:</b> &nbsp;  <span><?=$heberge['libelle_forfait']; ?>
      </li>
      <li class="list-group-item">
        <b>Prix:</b> &nbsp;  <span><?=$heberge['prix_forfait']; ?>
      </li>
    </ul>
    <!-- </div> -->
</div>
  </div>
  <div class="col-md-4">
  <span>INFO HEBERGEMENT</span>

<div class="box box-success">
    <!-- <div class="box-body box-profile"> -->
    <ul class="list-group list-group-unbordered">
      <li class="list-group-item">
        <b>Date Début:</b> &nbsp;  <span><?=$heberge['date_debut']; ?>
      </li>
      <li class="list-group-item">
        <b>Date Fin:</b> &nbsp;  <span><?=$heberge['avantage']; ?>
      </li>
    </ul>
    <!-- </div> -->
</div>
  </div>
  <div class="col-md-4">
  <span>INFO HEBERGEMENT</span>

<div class="box box-success">
    <!-- <div class="box-body box-profile"> -->
    <ul class="list-group list-group-unbordered">
      <li class="list-group-item">
        <b>Avantage:</b> &nbsp;  <span><?=$heberge['avantage']; ?>
      </li>
      <li class="list-group-item">
        <b>Status</b> <a class="pull-right"><?=Validator::viewStatus('unlock-alt', 'lock', $heberge['statut'] ?? 'Aucun', STATUS_APPART_OCCUPE); ?> </a>
      </li>

    </ul>
    <!-- </div> -->
</div>
  </div>
</div>
      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->
          <h3 class="text-center"><b>INFO PAIEMENT</b></h3>

          <div class="box">
            <div class="box-header">

            </div>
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
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
    <!-- /.content -->

<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="modalTitle" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
        
            <!-- En-tête -->
            <div class="modal-header  text-white" <?=BG_COLOR_VERT?>> 
                <h5 class="modal-title" id="modalTitle">Paiement Sécurisé</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fermer">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <!-- Corps du modal -->
            <div class="modal-body text-center">
                
                <!-- Icône animée -->
                <div class="payment-icon" <?=TEXT_COLOR_VERT?>>
                    <i class="fa fa-credit-card animate-icon"></i>
                </div>
                
                <h4 class="mt-3">Paiement sécurisé avec Wave Money</h4>
                <p>Veuillez confirmer votre paiement.</p>

                <form class="formPaiement">
                <!-- Montant -->
                <div class="form-group">
                    <label for="amount">Montant à payer :</label>
                    <div class="input-group justify-content-center">
                        <input type="number" class="form-control text-center w-50" value="30000" id="amount" name="amount" placeholder="Entrez le montant">
                        <span class="input-group-addon"><?=Validator::icon('money'); ?></span>
                    </div>
                    <div class="error-message" id="amountError"></div>

                </div>
                <!-- Pied de page -->
                <div class="modal-footer justify-content-center">
                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-check-circle"></i> Confirmer le paiement
                    </button>
                    <span type="button" class="btn btn-danger" data-dismiss="modal">Annuler</span>
                </div>
                </form>

            </div>
        </div>
    </div>
</div>

<style>

</style>

<!-- footer -->
<?php require_once '../public/inc/footer.php'; ?>