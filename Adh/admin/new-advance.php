<?php
// Start output buffering at the beginning of the script
ob_start();

include 'includes/session.php';
include 'includes/header.php';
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
        Nouveau Avance
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="advance.php">Avances</a></li>
        <li class="active">Nouveau Avance</li>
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
          <h3 class="box-title">Ajouter nouveau Adance</h3>
        </div>

        <!-- Form Start -->
        <form method="POST">
          <div class="box-body">
            <div class="form-group">
              <label for="employee_id">Selectioner Employe</label>
              <select class="form-control" id="employee_id" name="employee_id" required>
                <option value="">Selectioner Employe</option>
                <?php
                  $sql = "SELECT id, firstname, lastname FROM employees ORDER BY firstname ASC";
                  $query = $conn->query($sql);
                  while ($row = $query->fetch_assoc()) {
                    echo "<option value='".$row['id']."'>".$row['firstname'].' '.$row['lastname']."</option>";
                  }
                ?>
              </select>
            </div>

            <div class="form-group">
              <label for="date">Date Avance</label>
              <input type="date" class="form-control" id="date" name="date" required>
            </div>

            <div class="form-group">
              <label for="amount">Montant</label>
              <input type="number" class="form-control" id="amount" name="amount" required>
            </div>

            <div class="form-group">
              <label for="cause">Cause</label>
              <input type="text" class="form-control" id="cause" name="cause" required>
            </div>

          </div>
          
          <div class="box-footer">
            <button type="submit" class="btn btn-primary">Sauvegarder Avance</button>
            <a href="advance.php" class="btn btn-default">Cancel</a>
          </div>
        </form>

        <?php
          if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Process the form
            if (isset($_POST['employee_id'], $_POST['date'], $_POST['amount'], $_POST['cause'])) {
              $employee_id = $_POST['employee_id'];
              $date = $_POST['date'];
              $amount = $_POST['amount'];
              $cause = $_POST['cause'];

              // Insert the new advance record
              $sql = "INSERT INTO advance (employee_id, date, amount, cause) VALUES ('$employee_id', '$date', '$amount', '$cause')";
              if ($conn->query($sql)) {
                $_SESSION['success'] = 'New advance added successfully';
              } else {
                $_SESSION['error'] = 'Something went wrong. Please try again.';
              }
            } else {
              $_SESSION['error'] = 'Please fill out all fields.';
            }

            // Redirect to the advances page
            header('location: advance.php');
            exit(); // Make sure to exit after header redirect
          }
        ?>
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
