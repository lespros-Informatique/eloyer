<!-- header -->
<?php require_once '../public/inc/header.php'; ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Liste des locataire
        <small>Tableau Intelligent</small>
		<span>
			<button type="button" class="btn btn-success pull-right  "  data-toggle="modal" data-target="#myModal"> <?=Validator::icon('user'); ?> Nouveau locataire</button>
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
                  <th>CODE LOCATAIRE</th>
                  <th>NOM & PRENOMS</th>
                  <th>TELEPHONE</th>
                  <th>locataireFESSION</th>
                  <th>EDIT</th>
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
                            $status = Validator::viewStatus('unlock-alt', 'lock', $value['status'], STATUS_LOC_ACTIF);
                            $cryptedParams = $this->validator->crypter($value['id_locataire']); ?>
					        <tr style="background-color: <?=Validator::trColor($i); ?>">
                        
                  		<td><?=$i; ?></td>
                  		<td><?=$value['code_locataire']; ?></td>
                  		<td><?=$value['nom_locataire']; ?></td>
                  		<td><?=$value['telephone_locataire']; ?></td>
                  		<td><?=$value['profession_locataire']; ?></td>
                      <td><a href="<?=RACINE_2; ?>locataire/edition/<?=$cryptedParams; ?>" class="btn btn-primary btn-xs"><?=Validator::icon('edit'); ?> </a></td>                  
                  		<td><?=$status; ?></td>
                          <td><a href="<?=RACINE_2; ?>locataire/details/<?=$cryptedParams; ?>" class="btn btn-primary btn-xs"><?=Validator::icon('info-circle'); ?> Détail</a></td>                  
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
                <form class="formLocataire">
                    
                    <!-- Nom -->
                    <div class="form-group">
                        <label for="nom_locataire">Nom & Prenoms: </label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="nom_locataire" value="Andre Komagate" name="nom_locataire" placeholder="Entrez votre nom" >
                            <span class="input-group-addon"> <?=Validator::icon('user'); ?></span>
                        </div>
                        <div class="error-message" id="nom_locataireError"></div>
                    </div>

                    <!-- Téléphone -->
                    <div class="form-group">
                        <label for="tel_locataire">Numéro de Téléphone: </label>
                        <div class="input-group">
                            <input type="tel" class="form-control" id="tel_locataire" value="0566015510" name="tel_locataire" maxlength="10" placeholder="Entrez votre numéro">
                            <!-- <span class="input-group-text" id="networkLogo"></span> -->
                            <span class="input-group-addon"> <?=Validator::icon('phone'); ?></span>
                        </div>
                        <div class="error-message" id="tel_locataireError"></div>

                    </div>

                    <div class="form-group">
                        <label for="profession_locataire">Profession: </label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="profession_locataire" value="Informaticien" name="profession_locataire" placeholder="Entrez votre nom" >
                            <span class="input-group-addon"> <?=Validator::icon('briefcase'); ?></span>
                        </div>
                        <div class="error-message" id="profession_locataireError"></div>
                    </div>


                    <!-- Mot de passe -->
                    <div class="form-group">
                        <label for="password_locataire">Mot de passe: </label>
                        <div class="input-group">
                            <input type="text" readonly value="LOC-01" class="form-control" id="password_locataire" name="password_locataire" placeholder="Entrez votre mot de passe" >
                            <span class="input-group-addon"><?=Validator::icon('lock'); ?></span>
                        </div>
                        <div class="error-message" id="password_locataireError"></div>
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