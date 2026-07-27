<!-- header -->
<?php require_once '../public/inc/header.php'; ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Liste des Admins
        <small>Tableau Intelligent</small>
		<span>
			<button type="button" class="btn btn-success pull-right"  data-toggle="modal" data-target="#myModal"> <?=Validator::icon('user'); ?> Nouveau admin</button>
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
                  <th>NOM & PRENOMS</th>
                  <th>TELEPHONE</th>
                  <th>ROLE</th>
                  <th>EDIT</th>
                  <th>STATUS</th>
                  <th>ACTION</th>
                </tr>
                </thead>
                <tbody>
					<?php
                    $i = 0;
                    if (!empty($infos)) {
                        foreach ($infos as  $value) {
                            ++$i;
                            $status = Validator::viewStatus('unlock-alt', 'lock', $value['statut'], 1);
                            $cryptedParams = $this->validator->crypter($value['id_admin']); ?>
					                <tr style="background-color: <?=Validator::trColor($i); ?>">
                        
                  		<td><?=$i; ?></td>
                  		<td><?=$value['nom_admin']; ?></td>
                  		<td><?=$value['telephone_admin']; ?></td>
                  		<td><?=$value['libelle']; ?></td>
                      <td><a href="<?=RACINE_2?>admin/edition/<?=$cryptedParams?>" class="btn btn-primary btn-xs"><?=Validator::icon('edit'); ?></a></td>                  
                  		<td><?=$status; ?></td>
                          <td><button onclick=" changeById(<?=$value['id_admin']; ?>)" class="btn btn-success btn-xs"><?=Validator::icon('retweet fa-spi'); ?> Changer</button></td>                  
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
            <div class="modal-header text-light" <?=BG_COLOR_VERT?>>
                <h5 class="modal-title" id="modalTitle">Espace d'Enregistrement</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fermer">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <!-- Corps du modal -->
            <div class="modal-body">
                <form class="formAdmin">
                    
                    <!-- Nom -->
                    <div class="form-group">
                        <label for="nom_admin">Nom</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="nom_admin" value="Zomm" name="nom_admin" placeholder="Entrez votre nom" >
                            <span class="input-group-addon"> <?=Validator::icon('user'); ?></span>
                        </div>
                        <div class="error-message" id="nom_adminError"></div>
                    </div>

                    <!-- Téléphone -->
                    <div class="form-group">
                        <label for="tel_admin">Numéro de Téléphone</label>
                        <div class="input-group">
                            <input type="tel"  class="form-control" id="tel_admin" value="0566015510" name="tel_admin" maxlength="10" placeholder="Entrez votre numéro">
                            <!-- <span class="input-group-text" id="networkLogo"></span> -->
                            <span class="input-group-addon"> <?=Validator::icon('phone'); ?></span>
                        </div>
                        <div class="error-message" id="tel_adminError"></div>

                    </div>

                    <div class="form-group">
                    <label for="select-option ">Role</label>
                    <div class="input-group">

                    <select class="form-control" id="role" name="role_id">
                    <option value="default" class="text-center">... Selectionnez une role ...</option>
                        <?php
                        foreach ($roles as $role) { ?>
                        <option value=" <?= $role['id_role']; ?> "> <?= $role['libelle']; ?> </option>
                        
                         <?php  } ?>
                    </select>
                    <span class="input-group-addon"> <?=Validator::icon('user-secret'); ?></span>
                    </div>
                    <div class="error-message" id="roleError"></div>
                </div>

                    <!-- Mot de passe -->
                    <div class="form-group">
                        <label for="password_admin">Mot de passe</label>
                        <div class="input-group">
                            <input type="text" readonly value="ADMIN-01" class="form-control" id="password_admin" name="password_admin" placeholder="Entrez votre mot de passe" >
                            <span class="input-group-addon"><?=Validator::icon('lock'); ?></span>
                        </div>
                        <div class="error-message" id="password_adminError"></div>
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
