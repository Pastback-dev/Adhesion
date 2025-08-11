<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel">
            <div class="pull-left image">
                <img src="<?php echo (!empty($user['photo'])) ? '../images/'.$user['photo'] : '../images/profile.jpg'; ?>" class="img-circle" alt="User Image">
            </div>
            <div class="pull-left info">
                <p><?php echo $user['firstname'].' '.$user['lastname']; ?></p>
                <a><i class="fa fa-circle text-success"></i> Online</a>
            </div>
        </div>
        <!-- sidebar menu: style can be found in sidebar.less -->
        <ul class="sidebar-menu" data-widget="tree">
            <!-- Reports Section -->
            <li class="header">REPORTS</li>
            <li><a href="home.php"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a></li>

            <!-- Manage Section -->
            <li class="header">Gérer</li>
            <li><a href="absence.php"><i class="fa fa-calendar"></i> <span>Absences</span></a></li>
            <li class="treeview">
                <a href="#">
                    <i class="fa fa-users"></i>
                    <span>Employés</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li><a href="employee.php"><i class="fa fa-circle-o"></i> Liste des employés</a></li>
                    
                    <li><a href="advance.php"><i class="fa fa-circle-o"></i> Avance de salaires</a></li>
                    
                    <li><a href="conge.php"><i class="fa fa-circle-o"></i> Congé</a></li>
                    <li><a href="bonus_payment.php"><i class="fa fa-circle-o"></i> Bonus</a></li>
                </ul>
            </li>
            <li><a href="facture.php"><i class="fa fa-file-text"></i> <span>Bulletins de paie</span></a></li>
            <li><a href="schedule.php"><i class="fa fa-file-text"></i> <span>Emploie du temps</span></a></li>
            <li><a href="position.php"><i class="fa fa-suitcase"></i> <span>Heure de travail</span></a></li>

            <!-- Printables Section -->
            <li class="header">PRINTABLES</li>
            <li><a href="finalsalarymonth.php"><i class="fa fa-files-o"></i> <span>registre du personnel</span></a></li>
            
        </ul>
    </section>
    <!-- /.sidebar -->
</aside>
