<!-- header -->
<?php require_once '../public/inc/header.php'; ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Liste des Propriétaires
        <small>Tableau Intelligent</small>
		<span>
			<button type="button" class="btn btn-success pull-right  "  data-toggle="modal" data-target="#myModal"> <?=Validator::icon('user'); ?> Nouveau propriétaire</button>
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
                  <th>CODE PROPRIO</th>
                  <th>NOM & PRENOMS</th>
                  <th>TELEPHONE</th>
                  <th>PIECE</th>
                  <th>HERBER</th>
                  <th>STATUS</th>
                  <th>DETAILS</th>
                </tr>
                </thead>
                <tbody>
					<?php
                    $i = 0;
                    if (!empty($datas)) {
                        foreach ($datas as  $value) {
                            ++$i;
                            $status = Validator::viewStatus('unlock-alt', 'lock', $value['status'], STATUS_PRO_ACTIF);
                            $cryptedParams = $this->validator->crypter($value['id_pro']); ?>
					<tr style="background-color: <?=Validator::trColor($i); ?>">
                        
                  		<td><?=$i; ?></td>
                  		<td><?=$value['code_pro']; ?></td>
                  		<td><?=$value['nom_pro']; ?></td>
                  		<td><?=$value['telephone_pro']; ?></td>
                  		<td><?=$value['piece_pro']; ?></td>
                        <td><?=$status; ?></td>
                  		<td><?=$status; ?></td>
                          <td><a href="<?=RACINE_2; ?>pro/details/<?=$cryptedParams; ?>" class="btn btn-primary btn-xs"><?=Validator::icon('info-circle'); ?> Détail</a></td>                  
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
            <div class="modal-header text-white" <?=BG_COLOR_VERT?>>
                <h5 class="modal-title" id="modalTitle">Espace d'Enregistrement</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fermer">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <!-- Corps du modal -->
            <div class="modal-body">
                <form class="formPro" enctype="multipart/form-data">
                    
                    <!-- Nom -->
                    <div class="form-group">
                        <label for="nom_pro">Nom</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="nom_pro" value="Zomm" name="nom_pro" placeholder="Entrez votre nom" >
                            <span class="input-group-addon"> <?=Validator::icon('user'); ?></span>
                        </div>
                        <div class="error-message" id="nom_proError"></div>
                    </div>

                    <!-- Téléphone -->
                    <div class="form-group">
                        <label for="tel_pro">Numéro de Téléphone</label>
                        <div class="input-group">
                            <input type="tel" class="form-control" id="tel_pro" value="0566015510" name="tel_pro" maxlength="10" placeholder="Entrez votre numéro">
                            <!-- <span class="input-group-text" id="networkLogo"></span> -->
                            <span class="input-group-addon"> <?=Validator::icon('phone'); ?></span>
                        </div>
                        <div class="error-message" id="tel_proError"></div>

                    </div>

                    <!-- Mot de passe -->
                    <div class="form-group">
                        <label for="password_pro">Mot de passe</label>
                        <div class="input-group">
                            <input type="text" readonly value="PRO-01" class="form-control" id="password_pro" name="password_pro" placeholder="Entrez votre mot de passe" >
                            <span class="input-group-addon"><?=Validator::icon('lock'); ?></span>
                        </div>
                        <div class="error-message" id="password_proError"></div>
                    </div>

                    <!-- Pièce d'identité -->
                    <div class="form-group">
                        <label for="piece_pro">Pièce d'identité</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="piece_pro" value="00992HZHHA" name="piece_pro">
                            <span class="input-group-addon"><?=Validator::icon('id-card'); ?></span>
                        </div>
                        <div class="error-message" id="piece_proError"></div>
                    </div>

                    <!-- Photo recto -->
                    <div class="form-group">
                        <label for="photo_recto_pro">Photo Recto</label>
                        <div class="input-group">
                            <input type="file" class="form-control" id="photo_recto_pro" value="response" name="photo_recto_pro" accept=".jpg, .png" >
                            <span class="input-group-addon"><?=Validator::icon('image'); ?></span>
                        </div>
                        <div class="error-message" id="photo_recto_proError"></div>
                    </div>

                    <!-- Photo verso -->
                    <div class="form-group">
                        <label for="photo_verso_pro">Photo Verso</label>
                        <div class="input-group">
                            <input type="file" class="form-control" id="photo_verso_pro" value="response" name="photo_verso_pro" accept=".jpg, .png" >
                            <span class="input-group-addon">  <?=Validator::icon('image'); ?></span>
                        </div>
                        <div class="error-message" id="photo_verso_proError"></div>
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