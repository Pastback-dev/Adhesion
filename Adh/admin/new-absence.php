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
        Nouveau Absence
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="absence.php">Absences</a></li>
        <li class="active">Nouveau Absence</li>
      </ol>
    </section>
    
    <!-- Main content -->
    <section class="content">
      <?php
        // Handling form submission for new absence
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
          if (isset($_POST['employee_id']) && isset($_POST['absence_date'])) {
              $employee_id = $_POST['employee_id'];
              $absence_date = $_POST['absence_date'];

              // Insert into the absence table
              // Assuming $conn is the established database connection
              $sql = "INSERT INTO absence (employee_id, date) VALUES ('$employee_id', '$absence_date')";
              if ($conn->query($sql)) {
                  $_SESSION['success'] = 'Absence recorded successfully';
              } else {
                  $_SESSION['error'] = 'Error recording absence: ' . $conn->error;
              }
          }
        }
      ?>

      <!-- Display Success or Error Messages -->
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

      <!-- Form for Adding New Absence -->
      <form method="POST">
        <div class="box box-primary">
          <div class="box-body">
            <div class="form-group">
              <label for="employee">Employé</label>
              <select class="form-control" name="employee_id" id="employee" required>
                <option value="">Selectionner Employé</option>
                <?php
                  // Fetch employees for the dropdown
                  $sql = "SELECT id, firstname, lastname FROM employees";
                  $query = $conn->query($sql);
                  while($row = $query->fetch_assoc()){
                    echo "<option value='".$row['id']."'>".$row['firstname']." ".$row['lastname']."</option>";
                  }
                ?>
              </select>
            </div>

            <div class="form-group">
              <label for="absence_date">Date d'Absence</label>
              <input type="date" class="form-control" id="absence_date" name="absence_date" required>
            </div>
          </div>
          <div class="box-footer">
            <button type="submit" class="btn btn-primary">Soumettre</button>
            <a href="absence.php" class="btn btn-default">Cancel</a>
          </div>
        </div>
      </form>
    </section>   
  </div>
    
  <?php include 'includes/footer.php'; ?>
  <?php include 'includes/scripts.php'; ?>
</div>
</body>
</html>
