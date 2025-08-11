<?php include 'includes/session.php'; ?>
<?php include 'includes/header.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $employee_id = $_POST['employee_id'];
    $leave_type = $_POST['leave_type'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    // Insert into the database
    if (!empty($employee_id) && !empty($leave_type) && !empty($start_date) && !empty($end_date)) {
        $sql = "INSERT INTO conge (employee_id, leave_type, start_date, end_date) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('isss', $employee_id, $leave_type, $start_date, $end_date);

        if ($stmt->execute()) {
            $_SESSION['success'] = 'Leave added successfully.';
        } else {
            $_SESSION['error'] = 'Failed to add leave.';
        }
        $stmt->close();
    } else {
        $_SESSION['error'] = 'Please fill out all fields.';
    }
}
?>

<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php include 'includes/navbar.php'; ?>
  <?php include 'includes/menubar.php'; ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
      Ajouter Congé
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="conge.php">Congé</a></li>
        <li class="active">Ajouter Congé</li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Ajouter Congé</h3>
            </div>
            <div class="box-body">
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
              <form method="POST" action="">
                <div class="form-group">
                  <label for="employee_id">Selectionner Employe</label>
                  <select class="form-control" id="employee_id" name="employee_id" required>
                    <option value="" disabled selected>-- Selectionner Employe --</option>
                    <?php
                      $sql = "SELECT id, firstname, lastname FROM employees ORDER BY firstname ASC";
                      $query = $conn->query($sql);
                      while($row = $query->fetch_assoc()){
                        echo "<option value='".$row['id']."'>".$row['firstname']." ".$row['lastname']."</option>";
                      }
                    ?>
                  </select>
                </div>
                <div class="form-group">
                  <label for="leave_type">Type Congé </label>
                  <input type="text" class="form-control" id="leave_type" name="leave_type" placeholder="e.g., Annual, Sick" required>
                </div>
                <div class="form-group">
                  <label for="start_date"> Date debut</label>
                  <input type="date" class="form-control" id="start_date" name="start_date" required>
                </div>
                <div class="form-group">
                  <label for="end_date">Date fin</label>
                  <input type="date" class="form-control" id="end_date" name="end_date" required>
                </div>
                <div class="form-group">
                  <button type="submit" class="btn btn-primary btn-flat">Save</button>
                  <a href="conge.php" class="btn btn-default btn-flat">Cancel</a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <?php include 'includes/footer.php'; ?>

</div>
<?php include 'includes/scripts.php'; ?>
</body>
</html>
