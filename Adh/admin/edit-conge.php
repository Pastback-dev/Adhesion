<?php include 'includes/session.php'; ?>
<?php include 'includes/header.php'; ?>

<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM conge WHERE conge_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    if (!$row) {
        $_SESSION['error'] = 'Record not found.';
        header('location: conge.php');
        exit();
    }
} else {
    $_SESSION['error'] = 'Select a record to edit.';
    header('location: conge.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $employee_id = $_POST['employee_id'];
    $leave_type = $_POST['leave_type'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    $sql = "UPDATE conge SET employee_id = ?, leave_type = ?, start_date = ?, end_date = ? WHERE conge_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('isssi', $employee_id, $leave_type, $start_date, $end_date, $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = 'Leave record updated successfully.';
        header('location: conge.php');
    } else {
        $_SESSION['error'] = 'Failed to update record.';
    }

    $stmt->close();
}
?>

<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php include 'includes/navbar.php'; ?>
  <?php include 'includes/menubar.php'; ?>

  <div class="content-wrapper">
    <section class="content-header">
      <h1>Edit Leave</h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="conge.php">Leaves</a></li>
        <li class="active">Edit Leave</li>
      </ol>
    </section>

    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-body">
              <form method="POST" action="">
                <div class="form-group">
                  <label for="employee_id">Selectionner Employe</label>
                  <select class="form-control" id="employee_id" name="employee_id" required>
                    <?php
                      $employee_sql = "SELECT id, firstname, lastname FROM employees ORDER BY firstname ASC";
                      $employee_query = $conn->query($employee_sql);
                      while ($employee = $employee_query->fetch_assoc()) {
                          $selected = $employee['id'] == $row['employee_id'] ? 'selected' : '';
                          echo "<option value='".$employee['id']."' $selected>".$employee['firstname']." ".$employee['lastname']."</option>";
                      }
                    ?>
                  </select>
                </div>
                <div class="form-group">
                  <label for="leave_type">Type Congé</label>
                  <input type="text" class="form-control" id="leave_type" name="leave_type" value="<?php echo $row['leave_type']; ?>" required>
                </div>
                <div class="form-group">
                  <label for="start_date">Date debut</label>
                  <input type="date" class="form-control" id="start_date" name="start_date" value="<?php echo $row['start_date']; ?>" required>
                </div>
                <div class="form-group">
                  <label for="end_date">Date fin</label>
                  <input type="date" class="form-control" id="end_date" name="end_date" value="<?php echo $row['end_date']; ?>" required>
                </div>
                <div class="form-group">
                  <button type="submit" class="btn btn-primary btn-flat">Update</button>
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
