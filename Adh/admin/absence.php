<?php include 'includes/session.php'; ?>
<?php include 'includes/header.php'; ?>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php include 'includes/navbar.php'; ?>
  <?php include 'includes/menubar.php'; ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Absences
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Absences</li>
      </ol>
    </section>
    
    <!-- Main content -->
    <section class="content">
      <?php
        if(isset($_SESSION['error'])){
          echo "
            <div class='alert alert-danger alert-dismissible'>
              <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
              <h4><i class='icon fa fa-warning'></i> Error!</h4>
              ".$_SESSION['error']."
            </div>
          ";
          unset($_SESSION['error']);
        }
        if(isset($_SESSION['success'])){
          echo "
            <div class='alert alert-success alert-dismissible'>
              <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
              <h4><i class='icon fa fa-check'></i> Success!</h4>
              ".$_SESSION['success']."
            </div>
          ";
          unset($_SESSION['success']);
        }
      ?>

      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header with-border">
              <a href="new-absence.php" class="btn btn-primary btn-sm btn-flat"><i class="fa fa-plus"></i> Nouveau Absence</a>
            </div>
            <div class="box-body">
              <table id="example1" class="table table-bordered">
                <thead>
                  <th class="hidden"></th>
                  <th>Nom de l'employé</th>
                  <th>Date</th>
                  
                  
                  <th>Outils</th>
                </thead>
                <tbody>
                  <?php
                    // Modified query to join the absence and employees tables
                    $sql = "SELECT absence.id AS absence_id, absence.date, employees.id AS emp_id, employees.firstname, employees.lastname FROM absence 
                            JOIN employees ON employees.id = absence.employee_id
                            ORDER BY absence.date DESC";
                    $query = $conn->query($sql);
                    while($row = $query->fetch_assoc()){
                      echo "
                        <tr>
                          <td class='hidden'></td>
                          <td>".$row['firstname'].' '.$row['lastname']."</td>
                          <td>".date('M d, Y', strtotime($row['date']))."</td>
                          
                          
                          <td>
                            <a href='edit-absence.php?id=".$row['absence_id']."' class='btn btn-success btn-sm btn-flat'><i class='fa fa-edit'></i> Editer</a>
                            <a href='delete-absence.php?id=".$row['absence_id']."' class='btn btn-danger btn-sm btn-flat'><i class='fa fa-trash'></i> Supprimer</a>
                          </td>
                        </tr>
                      ";
                    }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>   
  </div>
  
  <?php include 'includes/footer.php'; ?>
  <?php include 'includes/scripts.php'; ?>
</div>
</body>
</html>
