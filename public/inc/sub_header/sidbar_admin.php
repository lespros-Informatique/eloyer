  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel">
        <div class="pull-left image">
        <span class="fa-2x" <?=TEXT_COLOR_ORG?> ><?=USER_ICON; ?></span>

          <!-- <img src="dist/img/user2-160x160.jpg" class="img-circle" alt="User Image"> -->
        </div>
        <div class="pull-left info">
          <p><?=USER_NAME?></p>
          <a href="<?=RACINE_2?>admin/profil"><i class="fa fa-circle text-success"></i> Online</a>
        </div>
      </div>
      <!-- search form -->
      <form action="#" method="get" class="sidebar-form">
        <div class="input-group">
          <input type="text" name="q" class="form-control" placeholder="Search...">
          <span class="input-group-btn">
                <button type="submit" name="search" id="search-btn" class="btn btn-flat"><i class="fa fa-search"></i>
                </button>
              </span>
        </div>
      </form>
      <!-- /.search form -->
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu" data-widget="tree">
        <li class="header">MAIN NAVIGATION</li>
        <li class="active treeview">
          <a href="#">
          <?=Validator::icon('dashboard') ?> <span>Tableau de Bord</span>
            <span class="pull-right-container">
              <?=Validator::icon('angle-left pull-right') ?>

            </span>
          </a>
          <ul class="treeview-menu">
            <li class="active"><a href="<?=RACINE_2; ?>"><i class="fa fa-circle-o"></i> Accueil</a></li>
            <!-- <li><a href="index2.html"><i class="fa fa-circle-o"></i> Dashboard v2</a></li> -->
          </ul>
        </li>

        
        <li class="treeview">
          <a href="#">
            <?=Validator::icon('user-secret') ?>
            <span>Admins</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="<?=RACINE_2 ?>admin/list"><i class="fa fa-circle-o"></i> Liste</a></li>
           
          </ul>
        </li>

        <li class="treeview">
          <a href="#">
            <i class="fa fa-users"></i>
            <span>Propriétaires</span>
            <span class="pull-right-container">
              <?=Validator::icon('angle-left pull-right') ?>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="<?=RACINE_2 ?>pro/list"><i class="fa fa-circle-o"></i> Liste</a></li>
           
          </ul>
        </li>

        <li class="treeview">
          <a href="#">
          <?=Validator::icon('gift') ?>
            <span>Forfaits</span>
            <span class="pull-right-container">
              <?=Validator::icon('angle-left pull-right') ?>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="<?=RACINE_2 ?>forfait/list"><i class="fa fa-circle-o"></i> Liste</a></li>
           
          </ul>
        </li>
        
            <li>
              <button type="button" class="btn btn-success pull-right btn-block mt-3 search-btn"><i class="fa fa-credit-card"></i> Retirer mon argent
            </button>
          </li>
          </ul>
        </li>
        
      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>