<?php
// Start output buffering
ob_start();

// Include session and header
include 'includes/session.php';
include 'includes/header.php';

// Check if the form has been submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  // Get the form values
  $id = $_POST['id'];
  $employee_id = $_POST['employee_id'];
  $date = $_POST['date'];
  $amount = $_POST['amount'];
  $cause = $_POST['cause']; // Get the cause value

  // Update the advance in the database
  $sql = "UPDATE advance SET employee_id='$employee_id', date='$date', amount='$amount', cause='$cause' WHERE id='$id'";
  if ($conn->query($sql)) {
    $_SESSION['success'] = 'Advance updated successfully';
  } else {
    $_SESSION['error'] = 'Something went wrong. Please try again.';
  }

  // Redirect to the advance page
  header('Location: advance.php');
  exit(); // Make sure to stop further execution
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
        Editer Avance
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="advance.php">Avances</a></li>
        <li class="active">Editer Avance</li>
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

      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">Editer Avance</h3>
        </div>

        <!-- Form Start -->
        <?php
          // Fetch the current advance data
          $id = $_GET['id']; // Get the advance ID from the URL
          $sql = "SELECT * FROM advance WHERE id='$id'";
          $query = $conn->query($sql);
          $advance = $query->fetch_assoc();
        ?>

        <form method="POST">
          <input type="hidden" name="id" value="<?php echo $advance['id']; ?>">

          <div class="box-body">
            <div class="form-group">
              <label for="employee_id">Selectionner Employe</label>
              <select class="form-control" id="employee_id" name="employee_id" required>
                <option value="">Selectionner Employe</option>
                <?php
                  $sql = "SELECT id, firstname, lastname FROM employees ORDER BY firstname ASC";
                  $query = $conn->query($sql);
                  while ($row = $query->fetch_assoc()) {
                    // If employee_id matches the current advance, mark it as selected
                    $selected = ($row['id'] == $advance['employee_id']) ? 'selected' : '';
                    echo "<option value='".$row['id']."' $selected>".$row['firstname'].' '.$row['lastname']."</option>";
                  }
                ?>
              </select>
            </div>

            <div class="form-group">
              <label for="date">Date Avance </label>
              <input type="date" class="form-control" id="date" name="date" value="<?php echo $advance['date']; ?>" required>
            </div>

            <div class="form-group">
              <label for="amount">Montant</label>
              <input type="number" class="form-control" id="amount" name="amount" value="<?php echo $advance['amount']; ?>" required>
            </div>

            <div class="form-group">
              <label for="cause">Cause</label>
              <input type="text" class="form-control" id="cause" name="cause" value="<?php echo $advance['cause']; ?>" required>
            </div>

          </div>
          
          <div class="box-footer">
            <button type="submit" class="btn btn-primary">Update Advance</button>
            <a href="advance.php" class="btn btn-default">Cancel</a>
          </div>
        </form>

      </div>
    </section>   
  </div>

  <?php include 'includes/footer.php'; ?>
</div>
<?php include 'includes/scripts.php'; ?>
</body>
</html>

<?php
// End output buffering and flush the output
ob_end_flush();
?>
