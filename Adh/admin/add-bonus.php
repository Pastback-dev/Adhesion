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
        Ajouter Bonus
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="bonus_payment.php">Bonus </a></li>
        <li class="active">Ajouter Bonus</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <?php
        if (isset($_POST['save'])) {
          $employee_id = $_POST['employee_id'];
          $bonus_amount = $_POST['bonus_amount'];
          $bonus_reason = $_POST['bonus_reason'];
          $bonus_date = $_POST['bonus_date'];

          $sql = "INSERT INTO bonus_payment (employee_id, bonus_amount, bonus_reason, bonus_date) 
                  VALUES ('$employee_id', '$bonus_amount', '$bonus_reason', '$bonus_date')";
          if ($conn->query($sql)) {
            $_SESSION['success'] = 'Bonus payment added successfully';
          } else {
            $_SESSION['error'] = $conn->error;
          }
        }
      ?>

      <?php
        if (isset($_SESSION['error'])) {
          echo "
            <div class='alert alert-danger alert-dismissible'>
              <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
              <h4><i class='icon fa fa-warning'></i> Error!</h4>
              " . $_SESSION['error'] . "
            </div>
          ";
          unset($_SESSION['error']);
        }
        if (isset($_SESSION['success'])) {
          echo "
            <div class='alert alert-success alert-dismissible'>
              <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
              <h4><i class='icon fa fa-check'></i> Success!</h4>
              " . $_SESSION['success'] . "
            </div>
          ";
          unset($_SESSION['success']);
        }
      ?>

      <form method="POST">
        <div class="box box-primary">
          <div class="box-header with-border">
            <h3 class="box-title">Bonus  Details</h3>
          </div>
          <div class="box-body">
            <div class="form-group">
              <label for="employee_id">Employe</label>
              <select class="form-control" id="employee_id" name="employee_id" required>
                <?php
                  $sql = "SELECT id, firstname, lastname FROM employees ORDER BY firstname";
                  $query = $conn->query($sql);
                  while ($row = $query->fetch_assoc()) {
                    echo "<option value='" . $row['id'] . "'>" . $row['firstname'] . " " . $row['lastname'] . "</option>";
                  }
                ?>
              </select>
            </div>
            <div class="form-group">
              <label for="bonus_amount">Bonus Montant</label>
              <input type="number" class="form-control" id="bonus_amount" name="bonus_amount" placeholder="Enter Bonus Amount" required>
            </div>
            <div class="form-group">
              <label for="bonus_reason">Bonus Raison</label>
              <input type="text" class="form-control" id="bonus_reason" name="bonus_reason" placeholder="Enter Reason" required>
            </div>
            <div class="form-group">
              <label for="bonus_date">Bonus Date</label>
              <input type="date" class="form-control" id="bonus_date" name="bonus_date" required>
            </div>
          </div>
          <div class="box-footer">
            <button type="submit" name="save" class="btn btn-primary">Save Bonus</button>
            <a href="bonus_payment.php" class="btn btn-danger">Cancel</a>
          </div>
        </div>
      </form>
    </section>
  </div>

  <?php include 'includes/footer.php'; ?>

</div>
<?php include 'includes/scripts.php'; ?>
</body>
</html>
