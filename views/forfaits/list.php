<!-- header -->
<?php require_once '../public/inc/header.php'; ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Liste des forfaits
        <small>Tableau Intelligent</small>
		<span>
			<button type="button" class="btn btn-success pull-right  "  data-toggle="modal" data-target="#myModal"> <?=Validator::icon('gift'); ?> Nouveau forfait</button>
		</span>
      </h1>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->

          <div class="box">
            <div class="box-header">
            </div>
            <!-- /.box-header -->
            <div class="box-body table-responsive">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>N°</th>
                  <th>LIBELLE</th>
                  <th>PRIX</th>
                  <th>AVANTAGE</th>
                </tr>
                </thead>
                <tbody>
					<?php
                    $i = 0;
                    if (!empty($datas)) {
                        foreach ($datas as  $value) {
                            ++$i;
                            $cryptedParams = $this->validator->crypter($value['id_forfait']); ?>
					<tr style="background-color: <?=Validator::trColor($i); ?>">
                        
                  		<td><?=$i; ?></td>
                  		<td><?=$value['libelle_forfait']; ?></td>
                  		<td><?= number_format($value['prix_forfait'],0,"."," ") ?> F</td>
                  		<td><?=$value['avantage']; ?> Appartements </td>
                        <td><a href="<?=RACINE_2; ?>forfait/edition/<?=$cryptedParams; ?>" class="btn btn-primary btn-xs"><?=Validator::icon('edit'); ?> </a></td>                  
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
                <h5 class="modal-title" id="modalTitle">Espace d'Enregistrement</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fermer">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <!-- Corps du modal -->
            <div class="modal-body">
                <form class="formForfait">
                    
                    <!-- Libelle Forfait -->
                    <div class="form-group">
                        <label for="libelle_forfait">Libelle Forfait</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="libelle_forfait" value="" name="libelle_forfait" placeholder="Entrez votre nom" >
                            <span class="input-group-addon"> <?=Validator::icon('gift'); ?></span>
                        </div>
                        <div class="error-message" id="libelle_forfaitError"></div>
                    </div>

                    <!-- Téléphone -->
                    <div class="form-group">
                        <label for="prix_forfait">Prix</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="prix_forfait" value="30000" name="prix_forfait" placeholder="Entrez votre numéro">
                            <!-- <span class="input-group-text" id="networkLogo"></span> -->
                            <span class="input-group-addon"> <?=Validator::icon('tag'); ?></span>
                        </div>
                        <div class="error-message" id="prix_forfaitError"></div>

                    </div>
                    <!-- avantage -->
                    <div class="form-group">
                        <label for="avantage">Avantage</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="avantage" value="15" name="avantage" placeholder="Entrez votre numéro">
                            <span class="input-group-addon"> <?=Validator::icon('trophy'); ?></span>
                        </div>
                        <div class="error-message" id="avantageError"></div>

                    </div>
  				<!-- Pied de page -->
				<div class="modal-footer">
					<button type="submit" class="btn btn-primary btn_actions">Sauvegarder</button>
					<span type="button" class="btn btn-danger" data-dismiss="modal">Annuler</span>
				</div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- footer -->
<?php require_once '../public/inc/footer.php'; ?>