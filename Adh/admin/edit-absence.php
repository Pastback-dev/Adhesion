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
        Edit Absence
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="absence.php">Absences</a></li>
        <li class="active">Edit Absence</li>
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
              <a href="absence.php" class="btn btn-primary btn-sm btn-flat"><i class="fa fa-arrow-left"></i> Back to Absences</a>
            </div>
            <div class="box-body">
              <?php
                if(isset($_GET['id'])){
                  $id = $_GET['id'];
                  $sql = "SELECT * FROM absence WHERE id = '$id'";
                  $query = $conn->query($sql);
                  $row = $query->fetch_assoc();
                }
              ?>
              <form action="" method="POST">
                <div class="form-group">
                  <label for="employee">Employee</label>
                  <select class="form-control" id="employee" name="employee_id" required>
                    <?php
                      $sql_employees = "SELECT * FROM employees";
                      $query_employees = $conn->query($sql_employees);
                      while($employee = $query_employees->fetch_assoc()){
                        echo "<option value='".$employee['id']."' ".($employee['id'] == $row['employee_id'] ? 'selected' : '').">".$employee['firstname']." ".$employee['lastname']."</option>";
                      }
                    ?>
                  </select>
                </div>
                <div class="form-group">
                  <label for="date">Absence Date</label>
                  <input type="date" class="form-control" id="date" name="date" value="<?php echo $row['date']; ?>" required>
                </div>
                <div class="form-group">
                  <button type="submit" name="update" class="btn btn-success btn-flat"><i class="fa fa-save"></i> Save Changes</button>
                </div>
                <input type="hidden" name="absence_id" value="<?php echo $row['id']; ?>">
              </form>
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

<?php
if(isset($_POST['update'])){
    $absence_id = $_POST['absence_id'];
    $employee_id = $_POST['employee_id'];
    $date = $_POST['date'];

    // Update absence
    $sql = "UPDATE absence SET employee_id = '$employee_id', date = '$date' WHERE id = '$absence_id'";
    if($conn->query($sql)){
        $_SESSION['success'] = 'Absence updated successfully';
    } else {
        $_SESSION['error'] = 'Failed to update absence';
    }

    // Redirect after saving
    header('location: edit-absence.php?id='.$absence_id);
}
?>
