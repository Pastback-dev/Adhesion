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
        Bonus Payment Management
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Bonus Payments</li>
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
              <a href="add-bonus.php" class="btn btn-primary btn-sm btn-flat"><i class="fa fa-plus"></i> Ajouter Bonus</a>
            </div>
            <div class="box-body">
              <table id="example1" class="table table-bordered">
                <thead>
                  <th>ID Bonus</th>
                  <th>Nom de l'employé</th>
                  <th>Montant du bonus</th>
                  <th>Raison du bonus</th>
                  <th>Date du bonus</th>
                  <th>Outils</th>
                </thead>
                <tbody>
                  <?php
                    $sql = "SELECT bonus_payment.bonus_id, bonus_payment.employee_id, bonus_payment.bonus_amount, bonus_payment.bonus_reason, 
                                   bonus_payment.bonus_date, employees.firstname, employees.lastname 
                            FROM bonus_payment 
                            LEFT JOIN employees ON employees.id = bonus_payment.employee_id 
                            ORDER BY bonus_payment.bonus_date DESC";
                    $query = $conn->query($sql);
                    while($row = $query->fetch_assoc()){
                      echo "
                        <tr>
                          <td class='hidden'></td>
                          <td>".$row['bonus_id']."</td>
                          <td>".$row['firstname']." ".$row['lastname']."</td>
                          <td>".$row['bonus_amount']."</td>
                          <td>".$row['bonus_reason']."</td>
                          <td>".date('M d, Y', strtotime($row['bonus_date']))."</td>
                          <td>
                            <a href='edit-bonus.php?id=".$row['bonus_id']."' class='btn btn-success btn-sm btn-flat'><i class='fa fa-edit'></i> Edit</a>
                            <button class='btn btn-danger btn-sm btn-flat delete' data-id='".$row['bonus_id']."'><i class='fa fa-trash'></i> Delete</button>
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
    if(confirm('Are you sure you want to delete this bonus payment record?')){
      window.location.href = 'delete-bonus.php?id=' + id;
    }
  });
});
</script>
<?php include 'includes/datatable_initializer.php'; ?>
</body>
</html>
