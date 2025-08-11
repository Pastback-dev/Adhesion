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
         Gestion du congé
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Congé</li>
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
              <a href="add-conge.php" class="btn btn-primary btn-sm btn-flat"><i class="fa fa-plus"></i> Add Leave</a>
            </div>
            <div class="box-body">
              <table id="example1" class="table table-bordered">
                <thead>
                <th>ID Congé</th>
                <th>Nom de l'employé</th>
                <th>Type de congé</th>
                <th>Date de début</th>
                <th>Date de fin</th>
                <th>Nombre total de jours</th>
                <th>Outils</th>
                </thead>
                <tbody>
                  <?php
                    $sql = "SELECT conge.conge_id, conge.employee_id, conge.leave_type, conge.start_date, conge.end_date, conge.total_days, 
                                   employees.firstname, employees.lastname 
                            FROM conge 
                            LEFT JOIN employees ON employees.id = conge.employee_id 
                            ORDER BY conge.start_date DESC";
                    $query = $conn->query($sql);
                    while($row = $query->fetch_assoc()){
                      echo "
                        <tr>
                          <td class='hidden'></td>
                          <td>".$row['conge_id']."</td>
                          <td>".$row['firstname']." ". $row['lastname']."</td>
                          <td>".$row['leave_type']."</td>
                          <td>".date('M d, Y', strtotime($row['start_date']))."</td>
                          <td>".date('M d, Y', strtotime($row['end_date']))."</td>
                          <td>".$row['total_days']."</td>
                          <td>
                            <a href='edit-conge.php?id=".$row['conge_id']."' class='btn btn-success btn-sm btn-flat'><i class='fa fa-edit'></i> Edit</a>
                            <button class='btn btn-danger btn-sm btn-flat delete' data-id='".$row['conge_id']."'><i class='fa fa-trash'></i> Delete</button>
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
  
</div>
<?php include 'includes/scripts.php'; ?>
<script>
$(function(){
  $('.delete').click(function(e){
    e.preventDefault();
    var id = $(this).data('id');
    if(confirm('Are you sure you want to delete this leave record?')){
      window.location.href = 'delete-conge.php?id=' + id;
    }
  });
});
</script>
<?php include 'includes/datatable_initializer.php'; ?>
</body>
</html>
